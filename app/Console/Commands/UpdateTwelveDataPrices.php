<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Instrument;

class UpdateTwelveDataPrices extends Command
{
    protected $signature = 'update:twelvedata {--type= : Only update a specific type (stock, forex, commodity, bond)}';
    protected $description = 'Update stocks, forex, commodities, and bonds from Twelve Data API';

    // DB symbol => Twelve Data symbol (only verified working mappings)
    protected $symbolMap = [
        // Gold (forex-style pair, available on free tier)
        'XAUUSD' => 'XAU/USD',
    ];

    public function handle()
    {
        $apiKey = config('services.twelvedata.key');
        if (empty($apiKey)) {
            $this->error('Twelve Data API key not configured. Set it in Admin Settings → Market Data.');
            return 1;
        }

        $query = Instrument::whereIn('type', ['stock', 'forex', 'commodity', 'bond']);
        if ($type = $this->option('type')) {
            $query->where('type', $type);
        }
        $instruments = $query->get();

        if ($instruments->isEmpty()) {
            $this->warn('No instruments found to update.');
            return 0;
        }

        $this->info("Updating {$instruments->count()} instruments via Twelve Data...");

        $batches = $instruments->chunk(8);
        $successCount = 0;
        $errorCount = 0;

        foreach ($batches as $batchIndex => $batch) {
            $symbolMapping = [];
            $apiSymbols = [];

            foreach ($batch as $instrument) {
                $apiSymbol = $this->mapSymbol($instrument->symbol, $instrument->type);
                $symbolMapping[$apiSymbol] = $instrument;
                $apiSymbols[] = $apiSymbol;
            }

            $symbolString = implode(',', $apiSymbols);
            $this->line("Batch " . ($batchIndex + 1) . "/" . $batches->count() . ": {$symbolString}");

            $result = $this->fetchBatch($apiKey, $symbolString, $apiSymbols, $symbolMapping);
            $successCount += $result['success'];
            $errorCount += $result['errors'];

            // Free tier: 8 credits/minute. Each symbol = 1 credit.
            // One batch of 8 exhausts the entire minute, so wait 62s.
            if ($batchIndex < $batches->count() - 1) {
                $this->line("  Waiting 62 seconds for rate limit...");
                sleep(62);
            }
        }

        $this->info("Done. Success: {$successCount}, Errors: {$errorCount}");
        return $errorCount > 0 && $successCount === 0 ? 1 : 0;
    }

    protected function fetchBatch(string $apiKey, string $symbolString, array $apiSymbols, array $symbolMapping, int $attempt = 1): array
    {
        $success = 0;
        $errors = 0;

        try {
            $response = Http::timeout(15)->get('https://api.twelvedata.com/quote', [
                'symbol' => $symbolString,
                'apikey' => $apiKey,
            ]);

            if ($response->failed()) {
                $this->error("HTTP error: " . $response->status());
                return ['success' => 0, 'errors' => count($apiSymbols)];
            }

            $data = $response->json();

            // Handle rate limit — wait and retry once
            if (isset($data['code']) && $data['code'] == 429) {
                if ($attempt < 2) {
                    $this->warn('Rate limit hit. Waiting 62 seconds before retry...');
                    sleep(62);
                    return $this->fetchBatch($apiKey, $symbolString, $apiSymbols, $symbolMapping, $attempt + 1);
                }
                $this->error('Rate limit hit twice, skipping batch.');
                return ['success' => 0, 'errors' => count($apiSymbols)];
            }

            // Single symbol returns flat object, multiple returns keyed by symbol
            if (count($apiSymbols) === 1) {
                $data = [$apiSymbols[0] => $data];
            }

            foreach ($symbolMapping as $apiSymbol => $instrument) {
                $quote = $data[$apiSymbol] ?? null;

                if (!$quote || isset($quote['code'])) {
                    $errorMsg = $quote['message'] ?? 'No data returned';
                    $this->warn("  Skip {$instrument->symbol}: {$errorMsg}");
                    $errors++;
                    continue;
                }

                $close = $this->toFloat($quote['close'] ?? null);

                if ($close <= 0) {
                    $this->warn("  Skip {$instrument->symbol}: zero/null price");
                    $errors++;
                    continue;
                }

                $updateData = [
                    'price' => $close,
                    'open'  => $this->toFloat($quote['open'] ?? null) ?: $close,
                    'high'  => $this->toFloat($quote['high'] ?? null) ?: $close,
                    'low'   => $this->toFloat($quote['low'] ?? null) ?: $close,
                    'close' => $close,
                    'change' => $this->toFloat($quote['change'] ?? null),
                    'percent_change_24h' => $this->toFloat($quote['percent_change'] ?? null),
                    'volume' => $this->toFloat($quote['volume'] ?? null),
                ];

                $instrument->update($updateData);
                $success++;
                $this->info("  Updated {$instrument->symbol}: \${$close}");
            }

        } catch (\Exception $e) {
            $this->error("Batch error: " . $e->getMessage());
            Log::error("TwelveData batch error", ['error' => $e->getMessage(), 'symbols' => $symbolString]);
            $errors = count($apiSymbols);
        }

        return ['success' => $success, 'errors' => $errors];
    }

    protected function mapSymbol(string $dbSymbol, string $type): string
    {
        if (isset($this->symbolMap[$dbSymbol])) {
            return $this->symbolMap[$dbSymbol];
        }

        // Forex: EURUSD → EUR/USD
        if ($type === 'forex') {
            if (strlen($dbSymbol) === 6 && !str_contains($dbSymbol, '/')) {
                return substr($dbSymbol, 0, 3) . '/' . substr($dbSymbol, 3);
            }
        }

        return $dbSymbol;
    }

    protected function toFloat($value): float
    {
        if ($value === null || $value === '' || $value === 'N/A') {
            return 0.0;
        }
        return (float) $value;
    }
}
