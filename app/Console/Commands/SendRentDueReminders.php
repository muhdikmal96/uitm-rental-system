<?php

namespace App\Console\Commands;

use App\Models\MonthlyRentRecord;
use App\Notifications\RentDueReminderNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendRentDueReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rent:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send monthly rent due reminders to active tenants with unpaid rent for the current billing cycle';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $currentMonth = now('Asia/Kuala_Lumpur')->format('Y-m');

        $unpaidRecords = MonthlyRentRecord::with(['roomTenant.student', 'roomTenant.room.property'])
            ->where('billing_month', $currentMonth)
            ->where('status', 'unpaid')
            ->whereHas('roomTenant', fn ($q) => $q->where('status', 'active'))
            ->get();

        $sentCount = 0;

        foreach ($unpaidRecords as $record) {
            $student = $record->roomTenant?->student;
            if (!$student) {
                continue;
            }

            // Idempotency check against existing database notifications (cross-DB safe)
            $alreadySent = $student->notifications()
                ->where('type', RentDueReminderNotification::class)
                ->get(['id', 'data'])
                ->contains(fn ($notification) => ($notification->data['billing_month'] ?? null) === $currentMonth);

            if ($alreadySent) {
                continue;
            }

            try {
                $student->notify(new RentDueReminderNotification($record));
                $sentCount++;
            } catch (\Throwable $e) {
                Log::warning('Rent due reminder dispatch failed', [
                    'student_id' => $student->id,
                    'record_id' => $record->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $this->info("Sent {$sentCount} rent due reminder(s) for {$currentMonth}.");

        return self::SUCCESS;
    }
}
