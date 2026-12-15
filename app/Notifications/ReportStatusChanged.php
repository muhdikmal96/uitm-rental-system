<?php

namespace App\Notifications;

use App\Models\LandlordReport;
use Illuminate\Notifications\Notification;

class ReportStatusChanged extends Notification
{
    public function __construct(private LandlordReport $report) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'report_status',
            'title' => 'Incident report updated',
            'message' => 'Your report is now '.str_replace('_', ' ', $this->report->status).'.',
            'action_url' => route('landlord-reports.show', $this->report),
        ];
    }
}
