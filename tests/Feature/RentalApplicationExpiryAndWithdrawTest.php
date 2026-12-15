<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RentalApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RentalApplicationExpiryAndWithdrawTest extends TestCase
{
    use RefreshDatabase;

    private function createScenario(): array
    {
        Notification::fake();

        $landlord = User::factory()->create([
            'role' => 'landlord',
            'email_verified_at' => now(),
            'identity_verified_at' => now(),
        ]);

        $student = User::factory()->create([
            'role' => 'student',
            'gender' => 'Male',
            'email_verified_at' => now(),
        ]);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Taman Seri Mendapat Test House',
            'address' => 'No. 1, Jalan Test, Merlimau',
            'monthly_rent' => 1200,
            'distance_km' => 1.5,
            'room_count' => 2,
            'gender_preference' => 'Male Only',
            'status' => 'verified',
            'allowed_tenancy_durations' => [6, 12],
        ]);

        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Master Bedroom',
            'capacity' => 2,
            'is_private' => false,
        ]);

        return [$landlord, $student, $property, $room];
    }

    public function test_application_sets_72h_deadline_and_blocks_duplicate_active_applications(): void
    {
        [, $student, , $room] = $this->createScenario();

        $this->actingAs($student)->post(route('rental.applications.store'), [
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'term_months' => 6,
        ])->assertRedirect();

        $app = RentalApplication::firstOrFail();
        $this->assertSame('pending', $app->status);
        $this->assertNotNull($app->expires_at);
        $this->assertTrue($app->expires_at->greaterThan(now()->addHours(70)));

        // Move to awaiting_deposit and confirm duplicate apply for same room is blocked
        $app->update(['status' => 'awaiting_deposit', 'expires_at' => now()->addHours(48)]);

        $this->actingAs($student)->post(route('rental.applications.store'), [
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'term_months' => 6,
        ])->assertSessionHas('error');

        $this->assertSame(1, RentalApplication::count());
    }

    public function test_stale_awaiting_deposit_auto_expires_and_allows_reapply(): void
    {
        [, $student, , $room] = $this->createScenario();

        $app = RentalApplication::create([
            'room_id' => $room->id,
            'student_id' => $student->id,
            'check_in_date' => now()->addDays(10)->toDateString(),
            'check_out_date' => now()->addMonths(6)->toDateString(),
            'term_months' => 6,
            'status' => 'awaiting_deposit',
            'deposit_status' => 'pending',
            'expires_at' => now()->subMinute(),
        ]);

        // Visiting student accommodation triggers lazy expiration
        $this->actingAs($student)->get(route('student.accommodation'))->assertOk();

        $app->refresh();
        $this->assertSame('expired', $app->status);
        $this->assertNull($app->expires_at);
        $this->assertStringContainsString('48 hours', (string) $app->landlord_notes);

        // Student can now re-apply cleanly
        $this->actingAs($student)->post(route('rental.applications.store'), [
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(10)->toDateString(),
            'term_months' => 6,
        ])->assertSessionHas('success');

        $this->assertSame(2, RentalApplication::count());
    }

    public function test_payment_submitted_is_never_auto_expired_and_flags_overdue(): void
    {
        Storage::fake('public');
        Storage::fake(private_storage_disk());
        [, $student, , $room] = $this->createScenario();

        $app = RentalApplication::create([
            'room_id' => $room->id,
            'student_id' => $student->id,
            'check_in_date' => now()->addDays(10)->toDateString(),
            'check_out_date' => now()->addMonths(6)->toDateString(),
            'term_months' => 6,
            'status' => 'awaiting_deposit',
            'deposit_status' => 'pending',
            'expires_at' => now()->addHours(10),
            'student_signature_name' => $student->name,
            'student_agreed_at' => now(),
            'contract_terms' => 'Accepted offer',
            'deposit_amount' => 100,
        ]);

        $this->actingAs($student)->post(route('rental.applications.submit_deposit', $app->id), [
            'deposit_receipt' => UploadedFile::fake()->create('receipt.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('student.accommodation'));

        $app->refresh();
        $this->assertSame('payment_submitted', $app->status);
        $this->assertNull($app->expires_at);

        // Simulate 50 hours elapsed without landlord verification
        $app->update(['deposit_paid_at' => now()->subHours(50)]);
        RentalApplication::expireStale(studentId: $student->id);

        $app->refresh();
        $this->assertSame('payment_submitted', $app->status);
        $this->assertTrue($app->isVerificationOverdue());
    }

    public function test_student_can_withdraw_before_deposit_but_not_after_payment_submitted(): void
    {
        [, $student, , $room] = $this->createScenario();
        $otherStudent = User::factory()->create([
            'role' => 'student',
            'gender' => 'Male',
            'email_verified_at' => now(),
        ]);

        $app = RentalApplication::create([
            'room_id' => $room->id,
            'student_id' => $student->id,
            'check_in_date' => now()->addDays(10)->toDateString(),
            'check_out_date' => now()->addMonths(6)->toDateString(),
            'term_months' => 6,
            'status' => 'awaiting_deposit',
            'deposit_status' => 'pending',
            'expires_at' => now()->addHours(24),
        ]);

        // Another student cannot withdraw it (IDOR check)
        $this->actingAs($otherStudent)
            ->post(route('rental.applications.withdraw', $app->id))
            ->assertForbidden();

        // Owner student withdraws cleanly
        $this->actingAs($student)
            ->post(route('rental.applications.withdraw', $app->id))
            ->assertRedirect(route('student.accommodation'));

        $app->refresh();
        $this->assertSame('withdrawn', $app->status);
        $this->assertNull($app->expires_at);

        // Paid application cannot be withdrawn by student
        $paidApp = RentalApplication::create([
            'room_id' => $room->id,
            'student_id' => $student->id,
            'check_in_date' => now()->addDays(10)->toDateString(),
            'check_out_date' => now()->addMonths(6)->toDateString(),
            'term_months' => 6,
            'status' => 'payment_submitted',
            'deposit_status' => 'submitted',
        ]);

        $this->actingAs($student)
            ->post(route('rental.applications.withdraw', $paidApp->id))
            ->assertSessionHas('error');

        $paidApp->refresh();
        $this->assertSame('payment_submitted', $paidApp->status);
    }
}
