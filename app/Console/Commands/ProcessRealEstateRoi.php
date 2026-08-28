<?php

namespace App\Console\Commands;

use App\Mail\NewNotification;
use App\Models\RealEstateInvestment;
use App\Models\Settings;
use App\Models\Tp_Transaction;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ProcessRealEstateRoi extends Command
{
    protected $signature   = 'realestate:process-roi';
    protected $description = 'Process ROI accrual and expiry for tokenized real estate investments';

    public function handle(): int
    {
        $this->info('Processing real estate ROI...');

        $settings = Settings::find(1);

        if (!$settings) {
            $this->warn('Settings not found — skipping.');
            return self::SUCCESS;
        }

        // Module guard
        if (!($settings->modules['real_estate'] ?? false)) {
            $this->info('Real estate module disabled — skipping.');
            return self::SUCCESS;
        }

        $notifier = app(NotificationService::class);

        $investments = RealEstateInvestment::where('status', 'active')
            ->with(['property', 'user'])
            ->get();

        $this->info("Found {$investments->count()} active investments.");

        foreach ($investments as $inv) {
            $this->processInvestment($inv, $settings, $notifier);
        }

        $this->info('Real estate ROI processing complete.');
        return self::SUCCESS;
    }

    private function processInvestment(RealEstateInvestment $inv, Settings $settings, NotificationService $notifier): void
    {
        try {
            $property = $inv->property;
            $user     = $inv->user;

            if (!$property || !$user) {
                return;
            }

            $now        = Carbon::now();
            $lastGrowth = $inv->last_growth ?? $inv->activated_at ?? $now;
            $expireDate = $inv->expire_date;

            $isExpired = $expireDate && $now->gt($expireDate);

            if ($isExpired) {
                $this->expireInvestment($inv, $property, $user, $settings, $notifier);
                return;
            }

            // Calculate next drop time
            $nextDrop = $this->nextDropTime($lastGrowth, $property->increment_interval);

            // User trade-mode check
            if (($user->trade_mode ?? 'on') !== 'on') {
                return;
            }

            // Weekend check
            $isWeekend = $now->isWeekend();
            if ($isWeekend && ($settings->weekend_trade ?? 'on') !== 'on') {
                // Advance last_growth without paying out
                if ($now->gte($nextDrop)) {
                    $inv->update(['last_growth' => $nextDrop]);
                }
                return;
            }

            // Not yet time
            if ($now->lt($nextDrop)) {
                return;
            }

            // Calculate increment
            if ($property->increment_type === 'Percentage') {
                $increment = ($inv->amount * $property->increment_amount) / 100;
            } else {
                $increment = (float) $property->increment_amount;
            }

            if ($increment <= 0) {
                $inv->update(['last_growth' => $nextDrop]);
                return;
            }

            DB::transaction(function () use ($inv, $user, $property, $increment, $nextDrop, $settings, $notifier) {
                $user->increment('roi', $increment);
                $user->increment('account_bal', $increment);

                $inv->update([
                    'last_growth'   => $nextDrop,
                    'profit_earned' => $inv->profit_earned + $increment,
                ]);

                Tp_Transaction::create([
                    'user'        => $user->id,
                    'plan'        => $property->name,
                    'amount'      => $increment,
                    'type'        => 'Real Estate ROI',
                    'user_plan_id'=> $inv->id,
                ]);
            });

            // Notify user
            try {
                $notifier->createUserNotification(
                    $user->id,
                    'Real Estate ROI Received',
                    "You received {$settings->currency}{$increment} ROI from your investment in {$property->name}.",
                    'success',
                    $inv->id,
                    'App\\Models\\RealEstateInvestment'
                );
            } catch (\Exception $e) {
                Log::error("Real estate ROI notification failed (inv #{$inv->id}): " . $e->getMessage());
            }

        } catch (\Exception $e) {
            Log::error("Real estate ROI error for investment #{$inv->id}: " . $e->getMessage());
        }
    }

    private function expireInvestment(
        RealEstateInvestment $inv,
        $property,
        $user,
        Settings $settings,
        NotificationService $notifier
    ): void {
        try {
            DB::transaction(function () use ($inv, $property, $user, $settings) {
                if ($settings->return_capital) {
                    $user->increment('account_bal', $inv->amount);

                    Tp_Transaction::create([
                        'user'        => $user->id,
                        'plan'        => $property->name,
                        'amount'      => $inv->amount,
                        'type'        => 'Real Estate Capital Returned',
                        'user_plan_id'=> $inv->id,
                    ]);
                }

                $inv->update(['status' => 'expired']);

                // Return tokens to property pool
                $property->decrement('tokens_sold', $inv->tokens);
            });

            // Notify user
            try {
                $notifier->createUserNotification(
                    $user->id,
                    'Real Estate Investment Matured',
                    "Your investment in {$property->name} has matured." .
                        ($settings->return_capital ? " Your capital of {$settings->currency}{$inv->amount} has been returned." : ''),
                    'info',
                    $inv->id,
                    'App\\Models\\RealEstateInvestment'
                );

                if ($user->email) {
                    $body    = "Your real estate investment in {$property->name} has matured." .
                        ($settings->return_capital ? " Capital of {$settings->currency}{$inv->amount} returned." : '');
                    $subject = 'Real Estate Investment Matured';
                    Mail::to($user->email)->send(new NewNotification($body, $subject, $user->name));
                }
            } catch (\Exception $e) {
                Log::error("Real estate expiry notification failed (inv #{$inv->id}): " . $e->getMessage());
            }

        } catch (\Exception $e) {
            Log::error("Real estate expiry processing failed (inv #{$inv->id}): " . $e->getMessage());
        }
    }

    private function nextDropTime(Carbon $lastGrowth, string $interval): Carbon
    {
        return match ($interval) {
            'Hourly'  => $lastGrowth->copy()->addHour(),
            'Weekly'  => $lastGrowth->copy()->addWeek(),
            'Monthly' => $lastGrowth->copy()->addDays(30),
            default   => $lastGrowth->copy()->addDay(), // Daily
        };
    }
}
