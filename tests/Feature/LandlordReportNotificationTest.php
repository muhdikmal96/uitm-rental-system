<?php

namespace Tests\Feature;

use App\Models\LandlordReport;
use App\Models\User;
use App\Notifications\LandlordReportSubmittedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LandlordReportNotificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Regression test for UC027: submitting a valid report dispatches database
     * notifications with payload and deep links to all URHP Admins, and never to non-admins.
     */
    public function test_landlord_report_submission_dispatches_notification_to_all_admins(): void
    {
        Notification::fake();

        $admin1 = User::factory()->create([
            'role' => 'admin',
            'name' => 'URHP Admin One',
            'email' => 'admin1@uitm.edu.my',
        ]);
        $admin2 = User::factory()->create([
            'role' => 'admin',
            'name' => 'URHP Admin Two',
            'email' => 'admin2@uitm.edu.my',
        ]);
        $student = User::factory()->create([
            'role' => 'student',
            'gender' => 'Male',
            'name' => 'Ahmad Student',
            'email' => 'ahmad@student.uitm.edu.my',
        ]);
        $landlord = User::factory()->create([
            'role' => 'landlord',
            'status' => 'active',
            'name' => 'Pak Abu Landlord',
            'email' => 'pakabu@landlord.com',
        ]);
        $otherStudent = User::factory()->create([
            'role' => 'student',
            'gender' => 'Female',
            'name' => 'Siti Student',
            'email' => 'siti@student.uitm.edu.my',
        ]);

        $payload = [
            'landlord_id' => $landlord->id,
            'category' => 'safety_concern',
            'incident_description' => 'The landlord entered the premises without prior notice and refused to fix broken lock.',
        ];

        $response = $this->actingAs($student)->post(route('landlord-reports.store'), $payload);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $report = LandlordReport::where('reporter_id', $student->id)
            ->where('landlord_id', $landlord->id)
            ->first();

        $this->assertNotNull($report, 'Report must be created in the database.');
        $response->assertRedirect(route('landlord-reports.show', $report));

        // Assert notification was dispatched to all admin users with proper payload
        Notification::assertSentTo(
            [$admin1, $admin2],
            LandlordReportSubmittedNotification::class,
            function ($notification, $channels, $notifiable) use ($report, $landlord) {
                $data = $notification->toArray($notifiable);

                return in_array('database', $channels)
                    && $notification->report->id === $report->id
                    && $notification->report->landlord_id === $landlord->id
                    && $data['report_id'] === $report->id
                    && $data['report_reference'] === $report->reference
                    && !empty($data['action_url'])
                    && str_contains($data['action_url'], (string) $report->id);
            }
        );

        // Assert notification was NOT sent to non-admin users
        Notification::assertNotSentTo(
            [$student, $landlord, $otherStudent],
            LandlordReportSubmittedNotification::class
        );

        $url = route('admin.landlord-reports.status', $report);
        $this->actingAs($admin1)->patch($url, ['status' => 'resolved', 'resolution_reason' => 'Reviewed'])
            ->assertSessionHas('success');
        $this->assertNotNull($report->refresh()->resolved_at);
        $this->actingAs($admin2)->patch($url, ['status' => 'under_review'])->assertSessionHas('success');
        $this->assertNull($report->refresh()->resolved_at);
        $this->assertNull($report->resolution_reason);
        $this->assertSame(2, $report->auditLogs()->count());
        Notification::assertSentTo($student, \App\Notifications\ReportStatusChanged::class);
        Notification::assertNotSentTo($landlord, \App\Notifications\ReportStatusChanged::class);
        $this->get(route('admin.landlord-reports.show', $report))->assertOk()->assertSee('Review history');
    }

    public function test_evidence_rollback_cleans_the_configured_private_disk(): void
    {
        config(['filesystems.disks.public.driver' => 's3', 'filesystems.disks.s3.bucket' => 'test-only']);
        Storage::fake('s3');
        Storage::fake('local');
        $this->assertSame('s3', private_storage_disk());
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male']);
        $landlord = User::factory()->create(['role' => 'landlord']);
        $written = false;
        \App\Models\LandlordReportEvidence::creating(function ($evidence) use (&$written) {
            $written = Storage::disk('s3')->exists($evidence->storage_path);
            throw new \RuntimeException('Simulate a failed evidence insert.');
        });

        $this->actingAs($student)->post(route('landlord-reports.store'), [
            'landlord_id' => $landlord->id,
            'category' => 'safety_concern',
            'incident_description' => 'The entrance door lock is broken.',
            'evidence' => [\Illuminate\Http\UploadedFile::fake()->createWithContent('evidence.pdf', "%PDF-1.4\nTest")],
        ])->assertSessionHas('error');
        $this->assertTrue($written);
        $this->assertSame([], Storage::disk('s3')->allFiles());
        $this->assertDatabaseCount('landlord_reports', 0);
    }
}
