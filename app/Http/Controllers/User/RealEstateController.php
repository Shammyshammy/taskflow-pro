<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\NewNotification;
use App\Models\Admin;
use App\Models\RealEstateInvestment;
use App\Models\RealEstateProperty;
use App\Models\Settings;
use App\Models\Tp_Transaction;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class RealEstateController extends Controller
{
    protected NotificationService $notifier;

    public function __construct(NotificationService $notifier)
    {
        $this->notifier = $notifier;
    }

    // ── Property Listing ──────────────────────────────────────────────────

    public function index()
    {
        $properties = RealEstateProperty::active()->latest()->get();
        $settings   = Settings::find(1);

        $myInvestmentsCount = RealEstateInvestment::where('user_id', Auth::id())
            ->where('status', 'active')
            ->count();

        $title = 'Real Estate Properties';

        return view('user.real-estate.index', compact('properties', 'settings', 'myInvestmentsCount', 'title'));
    }

    // ── My Investments ────────────────────────────────────────────────────

    public function myInvestments()
    {
        $investments = RealEstateInvestment::where('user_id', Auth::id())
            ->with('property')
            ->latest()
            ->get();

        $settings = Settings::find(1);

        $totalInvested = $investments->sum('amount');
        $totalProfit   = $investments->sum('profit_earned');
        $activeCount   = $investments->where('status', 'active')->count();

        $title = 'My Real Estate Investments';

        return view('user.real-estate.my-investments',
            compact('investments', 'settings', 'totalInvested', 'totalProfit', 'activeCount', 'title'));
    }

    // ── Invest ────────────────────────────────────────────────────────────

    public function invest(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:real_estate_properties,id',
            'amount'      => 'required|numeric|min:1',
        ]);

        $settings = Settings::find(1);

        try {
            DB::beginTransaction();

            $property = RealEstateProperty::active()->lockForUpdate()->findOrFail($request->property_id);

            // Amount constraints
            if ($request->amount < $property->min_investment) {
                return redirect()->back()->with('message',
                    "Minimum investment is {$settings->currency}{$property->min_investment}.");
            }

            if ($request->amount > $property->max_investment) {
                return redirect()->back()->with('message',
                    "Maximum investment is {$settings->currency}{$property->max_investment}.");
            }

            // Lock user row
            $user = User::lockForUpdate()->findOrFail(Auth::id());

            if ($user->account_bal < $request->amount) {
                return redirect()->route('deposits')
                    ->with('message', 'Insufficient balance. Please make a deposit.');
            }

            // Calculate tokens
            if ($property->token_price <= 0) {
                return redirect()->back()->with('message', 'This property is not available for investment at the moment.');
            }

            $tokens = (int) floor($request->amount / $property->token_price);

            if ($tokens < 1) {
                return redirect()->back()->with('message', 'Investment amount is too small to acquire any tokens.');
            }

            if ($property->available_tokens < $tokens) {
                return redirect()->back()->with('message',
                    "Only {$property->available_tokens} tokens available for this property.");
            }

            // Debit user
            $user->decrement('account_bal', $request->amount);

            // Increment tokens sold
            $property->increment('tokens_sold', $tokens);

            $now        = Carbon::now();
            $expireDate = $now->copy()->addDays($property->expiration_days);

            // Create investment
            $investment = RealEstateInvestment::create([
                'user_id'      => $user->id,
                'property_id'  => $property->id,
                'amount'       => $request->amount,
                'tokens'       => $tokens,
                'profit_earned'=> 0,
                'status'       => 'active',
                'activated_at' => $now,
                'expire_date'  => $expireDate,
                'last_growth'  => $now,
            ]);

            // Transaction log
            Tp_Transaction::create([
                'user'        => $user->id,
                'plan'        => $property->name,
                'amount'      => $request->amount,
                'type'        => 'Real Estate Investment',
                'user_plan_id'=> $investment->id,
            ]);

            DB::commit();

            // Notifications (outside transaction — non-critical)
            try {
                $this->notifier->createUserNotification(
                    $user->id,
                    'Real Estate Investment',
                    "You have invested {$settings->currency}{$request->amount} in {$property->name}. Your {$tokens} tokens expire on " . $expireDate->toDateString() . '.',
                    'investment',
                    $investment->id,
                    'App\\Models\\RealEstateInvestment'
                );

                if ($settings->contact_email) {
                    $body    = "User {$user->name} ({$user->email}) invested {$settings->currency}{$request->amount} in {$property->name}.";
                    $subject = "{$user->name} — Real Estate Investment";
                    Mail::to($settings->contact_email)->send(new NewNotification($body, $subject, 'Admin'));
                }
            } catch (\Exception $e) {
                Log::error('Real estate invest notification failed: ' . $e->getMessage());
            }

            return redirect()->route('myrealestate')
                ->with('success', "You have successfully invested in {$property->name}.");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Real estate invest error: ' . $e->getMessage());
            return redirect()->back()->with('message', 'Investment failed. Please try again.');
        }
    }

    // ── Cancel Investment ─────────────────────────────────────────────────

    public function cancel($id)
    {
        $investment = RealEstateInvestment::where('user_id', Auth::id())
            ->where('status', 'active')
            ->findOrFail($id);

        $settings = Settings::find(1);
        $property = $investment->property;
        $user     = User::find(Auth::id());

        DB::transaction(function () use ($investment, $property, $user, $settings) {
            $investment->update(['status' => 'cancelled']);

            // Refund
            $user->increment('account_bal', $investment->amount);

            // Return tokens
            if ($property) {
                $property->decrement('tokens_sold', $investment->tokens);
            }

            Tp_Transaction::create([
                'user'        => $user->id,
                'plan'        => $property ? $property->name : 'Real Estate',
                'amount'      => $investment->amount,
                'type'        => 'Real Estate Capital Returned',
                'user_plan_id'=> $investment->id,
            ]);
        });

        // Notifications
        try {
            $propertyName = $property ? $property->name : 'Real Estate';

            $this->notifier->createUserNotification(
                $user->id,
                'Real Estate Investment Cancelled',
                "Your investment of {$settings->currency}{$investment->amount} in {$propertyName} has been cancelled and refunded.",
                'info',
                $investment->id,
                'App\\Models\\RealEstateInvestment'
            );

            if ($settings->contact_email) {
                $body    = "User {$user->name} cancelled their investment of {$settings->currency}{$investment->amount} in {$propertyName}.";
                $subject = "{$user->name} — Real Estate Investment Cancelled";
                Mail::to($user->email)->send(new NewNotification($body, $subject, $user->name));
            }
        } catch (\Exception $e) {
            Log::error('Real estate cancel notification failed: ' . $e->getMessage());
        }

        return redirect()->route('myrealestate')
            ->with('success', 'Investment cancelled and amount refunded to your account.');
    }
}
