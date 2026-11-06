<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'room_id',
        'student_id',
        'landlord_id',
        'check_in_date',
        'check_out_date',
        'is_private',
        'message',
        'contract_terms',
        'house_rules',
        'deposit_amount',
        'deposit_status',
        'deposit_receipt',
        'deposit_paid_at',
        'deposit_verified_at',
        'student_agreed_at',
        'student_agreed_ip',
        'student_signature_name',
        'status',
        'landlord_notes',
    ];

    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
        'is_private' => 'boolean',
        'deposit_amount' => 'decimal:2',
        'deposit_paid_at' => 'datetime',
        'deposit_verified_at' => 'datetime',
        'student_agreed_at' => 'datetime',
    ];

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isContractOffered(): bool
    {
        return $this->status === 'contract_offered';
    }

    public function isAwaitingDeposit(): bool
    {
        return $this->status === 'awaiting_deposit';
    }

    public function isPaymentSubmitted(): bool
    {
        return $this->status === 'payment_submitted';
    }

    public function isApproved(): bool
    {
        return in_array($this->status, ['approved', 'active']);
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Generate standard legal digital tenancy agreement text tailored to this application.
     */
    public function generateDefaultContract(): string
    {
        $landlordName = $this->landlord?->name ?? 'Landlord';
        $studentName = $this->student?->name ?? 'Tenant';
        $studentId = $this->student?->student_id ?? 'UiTM Student';
        $propertyTitle = $this->property?->title ?? 'Off-Campus Accommodation';
        $propertyAddress = $this->property?->address ?? '-';
        $roomName = $this->room?->room_name ?? 'Designated Room';
        $checkIn = $this->check_in_date ? $this->check_in_date->format('d F Y') : '-';
        $checkOut = $this->check_out_date ? $this->check_out_date->format('d F Y') : '-';
        
        $capacitySum = $this->property?->rooms?->sum('capacity') ?? 0;
        $roomSharePrice = $capacitySum > 0 
            ? round($this->property->monthly_rent / $capacitySum) 
            : round($this->property->monthly_rent / max(1, $this->property->room_count * 2));
            
        $monthlyRentNum = $this->is_private ? ($roomSharePrice * ($this->room?->capacity ?? 2)) : $roomSharePrice;
        $rent = number_format($monthlyRentNum, 2);
        $depositNum = $this->deposit_amount > 0 ? $this->deposit_amount : $monthlyRentNum;
        $deposit = number_format($depositNum, 2);

        $rules = $this->house_rules ?: ($this->property?->house_rules ?: "- Quiet hours strictly observed from 11:00 PM to 7:00 AM daily.\n- Strictly no smoking, vaping, or illicit substances inside the house.\n- Visitors of the opposite gender are strictly prohibited inside bedrooms at all times.\n- Tenants are collectively responsible for maintaining kitchen, bathroom, and common area cleanliness.\n- Main gate, security grills, and windows must be locked when leaving the premises.\n- Electricity and water bills exceeding normal usage limits shall be shared equally among tenants.");

        return "DIGITAL RESIDENTIAL ROOM TENANCY AGREEMENT\n\n"
            . "1. THE PARTIES\n"
            . "This Agreement is made between the Landlord, {$landlordName}, and the Tenant, {$studentName} (Student ID: {$studentId}), for the rental of off-campus student accommodation.\n\n"
            . "2. DEMISED PREMISES & ALLOCATED ROOM\n"
            . "The Landlord agrees to let and the Tenant agrees to rent the accommodation situated at:\n"
            . "Property: {$propertyTitle}\n"
            . "Address: {$propertyAddress}\n"
            . "Allocated Room: {$roomName} (" . ($this->is_private ? "Private Room - Full Occupancy" : "Shared Room Slot") . ")\n\n"
            . "3. DURATION OF TENANCY\n"
            . "The tenancy shall commence on {$checkIn} and expire on {$checkOut}.\n\n"
            . "4. RENTAL & DUE DATE\n"
            . "The monthly rent is RM {$rent}, payable in advance by the 5th day of each calendar month via online bank transfer.\n\n"
            . "5. SECURITY DEPOSIT & FORFEITURE CONDITIONS\n"
            . "The Tenant shall pay a Security Deposit of RM {$deposit} prior to key handover. The deposit is held as security for the due performance of this Agreement. It shall be refunded within 14 days after tenancy expiry, subject to deductions for damages or unpaid utilities.\n\n"
            . "EARLY TERMINATION CLAUSE:\n"
            . "If the Tenant vacates or terminates this tenancy prior to {$checkOut} without a minimum of 30 days written notice, or fails to provide an approved replacement UiTM student tenant, the Security Deposit shall be forfeited in full to compensate the Landlord for unserved lease loss.\n\n"
            . "6. HOUSE RULES & TENANT COVENANTS\n"
            . "{$rules}\n\n"
            . "7. ELECTRONIC ACCEPTANCE & LEGAL VALIDITY\n"
            . "Both parties agree that electronic acceptance via the UiTM Accommodation Portal constitutes a valid, legally binding agreement under the Malaysian Electronic Commerce Act 2006 and Digital Signature Act 1997.";
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }
}
