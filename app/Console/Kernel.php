<?php

namespace App\Console;

use Carbon\Carbon;
use App\Models\Overdue;
use App\Models\Transaction;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            $now = Carbon::now();
            $trans = Transaction::where('end_date', '<', $now)->where('status', 'In Book')->first();
            $trans->status = str('Overdue');
            $trans->update();
            $overdue = new Overdue;
            $overdue->user_id = $trans->user_id;
            $overdue->transaction_id = $trans->id;
            $fine = $trans->price * 0.1;
            $overdue->price = $trans->price + $fine;
            $overdue->status = str('Pending');
            $overdue->save();
        })->everyMinute();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
