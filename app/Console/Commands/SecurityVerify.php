<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SecurityVerify extends Command
{
    /**
     * The name and signature of the console command.
     * Usage:
     *   php artisan security:verify          — compare against saved baseline
     *   php artisan security:verify --save   — create/overwrite baseline
     */
    protected $signature = 'security:verify {--save : Save current state as the trusted baseline}';

    protected $description = 'Verify critical files have not been tampered with since the baseline was taken';

    /**
     * Files and directories to monitor.
     * Paths are relative to base_path().
     */
    protected array $watchPaths = [
        // Core Laravel bootstrap
        'bootstrap/app.php',

        // All route files
        'routes/web.php',
        'routes/api.php',
        'routes/console.php',
        'routes/channels.php',
        'routes/botman.php',

        // Composer manifests
        'composer.json',
        'composer.lock',

        // Environment (hashed, never stored in plaintext)
        '.env',

        // Middleware
        'app/Http/Middleware/VerifyCsrfToken.php',
        'app/Http/Middleware/IsAdmin.php',

        // Upload controllers (previously had vulnerabilities)
        'app/Http/Controllers/User/DepositController.php',
        'app/Http/Controllers/User/UserPlanController.php',
        'app/Http/Controllers/User/VerifyController.php',
        'app/Http/Controllers/Admin/HomeController.php',
        'app/Http/Controllers/Admin/CopyTradingAdminController.php',
        'app/Http/Controllers/Admin/Copytradingcontroller.php',
        'app/Http/Controllers/Admin/BotController.php',
        'app/Http/Controllers/Admin/ManageUsersController.php',

        // Theme upload (Zip Slip was fixed here)
        'app/Http/Livewire/Admin/ThemeDisplay.php',

        // Upload directory PHP-execution blocks
        'storage/app/public/uploads/.htaccess',
        'storage/app/public/payment_proofs/.htaccess',

        // Service providers (common backdoor injection point)
        'app/Providers/AppServiceProvider.php',
        'app/Providers/RouteServiceProvider.php',
        'app/Providers/AuthServiceProvider.php',
    ];

    /** Path inside storage/app where the baseline JSON is kept */
    protected string $baselineFile = 'security_baseline.json';

    public function handle(): int
    {
        if ($this->option('save')) {
            return $this->saveBaseline();
        }

        return $this->verifyBaseline();
    }

    // -------------------------------------------------------------------------

    protected function saveBaseline(): int
    {
        $baseline = $this->buildHashes();

        Storage::disk('local')->put(
            $this->baselineFile,
            json_encode($baseline, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        $this->info('Baseline saved to storage/app/' . $this->baselineFile);
        $this->line('  Files hashed: ' . count($baseline['hashes']));
        $this->line('  Saved at:     ' . $baseline['created_at']);
        $this->newLine();
        $this->warn('Keep this file in a safe location (e.g. version control or offline backup).');

        return self::SUCCESS;
    }

    protected function verifyBaseline(): int
    {
        if (! Storage::disk('local')->exists($this->baselineFile)) {
            $this->error('No baseline found. Run with --save first: php artisan security:verify --save');
            return self::FAILURE;
        }

        $baseline = json_decode(
            Storage::disk('local')->get($this->baselineFile),
            true
        );

        if (! is_array($baseline) || empty($baseline['hashes'])) {
            $this->error('Baseline file is corrupt or empty.');
            return self::FAILURE;
        }

        $current = $this->buildHashes();
        $issues  = [];

        // Check every file that was in the baseline
        foreach ($baseline['hashes'] as $path => $savedHash) {
            if (! array_key_exists($path, $current['hashes'])) {
                $issues[] = ['status' => 'MISSING',   'path' => $path];
            } elseif ($current['hashes'][$path] !== $savedHash) {
                $issues[] = ['status' => 'MODIFIED',  'path' => $path];
            }
        }

        // Check for new files that weren't there at baseline time
        foreach ($current['hashes'] as $path => $hash) {
            if (! array_key_exists($path, $baseline['hashes'])) {
                $issues[] = ['status' => 'NEW FILE',  'path' => $path];
            }
        }

        if (empty($issues)) {
            $this->info('✔  All ' . count($baseline['hashes']) . ' monitored files match the baseline.');
            $this->line('   Baseline created: ' . $baseline['created_at']);
            return self::SUCCESS;
        }

        $this->error('⚠  Tamper detection: ' . count($issues) . ' issue(s) found!');
        $this->newLine();

        $rows = array_map(fn ($i) => [$i['status'], $i['path']], $issues);
        $this->table(['Status', 'File'], $rows);

        $this->newLine();
        $this->warn('Action required:');
        $this->line('  1. Review each changed file immediately.');
        $this->line('  2. If the change was intentional, re-run: php artisan security:verify --save');
        $this->line('  3. If the change is unexplained, treat as a breach.');

        return self::FAILURE;
    }

    // -------------------------------------------------------------------------

    protected function buildHashes(): array
    {
        $hashes = [];

        foreach ($this->watchPaths as $relativePath) {
            $absolutePath = base_path($relativePath);

            if (! file_exists($absolutePath)) {
                // Record absence so we can detect if the file later disappears
                $hashes[$relativePath] = '__MISSING__';
                continue;
            }

            $hashes[$relativePath] = hash_file('sha256', $absolutePath);
        }

        return [
            'created_at' => now()->toIso8601String(),
            'hashes'     => $hashes,
        ];
    }
}
