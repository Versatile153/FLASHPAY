<?php
namespace App\Console\Commands;

use App\Models\Investment;
use Illuminate\Console\Command;

class UpdateDailyEarnings extends Command
{
    protected $signature = 'earnings:update';
    protected $description = 'Update daily_earning and total for active investments and mark completed after duration';

    public function handle()
    {
        \Log::info('Earnings update started at: ' . now()->toDateTimeString());

        $packageDetails = [
            'basic' => ['rate' => 0.1],
            'starter' => ['rate' => 0.1],
            'standard' => ['rate' => 0.1],
            'advanced' => ['rate' => 0.1],
            'premium' => ['rate' => 0.1],
            'pro' => ['rate' => 0.1],
            'business' => ['rate' => 0.1],
            'elite' => ['rate' => 0.10],
        ];

        // Fetch all active investments (ignore end_date filter for now)
        $investments = Investment::where('status', 'active')->get();

        \Log::info('Found ' . $investments->count() . ' active investments.');

        foreach ($investments as $investment) {
            $daysPassed = now()->diffInDays($investment->start_date);
            $isPastEndDate = now()->greaterThanOrEqualTo($investment->end_date);

            // Initialize daily_earning after 24 hours if not set
            if ($daysPassed >= 1 && $investment->daily_earning == 0 && !$isPastEndDate) {
                $rate = $packageDetails[$investment->package]['rate'];
                $investment->daily_earning = $investment->investment_amount * $rate;
                \Log::info("ID: {$investment->id} initialized daily_earning to {$investment->daily_earning}");
            }

            // Update total with daily_earning if within duration
            if ($investment->daily_earning > 0 && !$isPastEndDate) {
                $investment->total += $investment->daily_earning;
                \Log::info("ID: {$investment->id} updated. Daily Earning: {$investment->daily_earning}, New Total: {$investment->total}");
            }

            // Mark as completed if end_date is reached or exceeded
            if ($isPastEndDate) {
                $investment->status = 'completed';
                $investment->save();
                \Log::info("ID: {$investment->id} marked as completed. End date: {$investment->end_date}");
            } else {
                $investment->save();
            }
        }

        \Log::info('Earnings update completed at: ' . now()->toDateTimeString());
        $this->info('Totals and daily earnings updated successfully.');
    }
}