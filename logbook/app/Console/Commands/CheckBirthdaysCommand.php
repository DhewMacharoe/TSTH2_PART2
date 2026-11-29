<?php

namespace App\Console\Commands;

use App\Services\BirthdayNotificationService;
use Illuminate\Console\Command;

class CheckBirthdaysCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:birthday';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check today birthdays and dispatch notifications to users';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Checking for employees with birthdays today...');
        $count = BirthdayNotificationService::checkAndDispatchTodayBirthdays();
        $this->info("Dispatched {$count} birthday notification(s).");

        return Command::SUCCESS;
    }
}
