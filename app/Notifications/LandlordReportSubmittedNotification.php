<?php

namespace App\Notifications;

use App\Models\LandlordReport;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class LandlordReportSubmittedNotification extends Notification
{
    use Queueable;

    public LandlordReport $report;

    /**
     * Create a new notification instance.
     */
    public function __construct(LandlordReport $report)
    {
        $this->report = $report;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        $categoryName = ucwords(str_replace('_', ' ', $this->report->category));
        $landlordName = $this->report->landlord->name ?? 'Landlord';

        return [
            'type' => 'landlord_report_submitted',
            'report_id' => $this->report->id,
            'report_reference' => $this->report->reference,
            'title' => "New Incident Report: {$categoryName}",
            'message' => "A new confidential student report was lodged against {$landlordName}.",
            'action_url' => route('admin.landlord-reports.show', $this->report),
            'icon' => 'exclamation-triangle',
        ];
    }
}
