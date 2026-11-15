<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonthlyRentRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_tenant_id',
        'property_id',
        'user_id',
        'billing_month',
        'amount',
        'status',
        'payment_method',
        'receipt_slip',
        'student_notes',
        'landlord_notes',
        'submitted_at',
        'verified_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'submitted_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function roomTenant(): BelongsTo
    {
        return $this->belongsTo(RoomTenant::class, 'room_tenant_id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isUnpaid(): bool
    {
        return $this->status === 'unpaid';
    }

    public function getFormattedMonthAttribute(): string
    {
        try {
            return \Carbon\Carbon::createFromFormat('Y-m', $this->billing_month)->format('F Y');
        } catch (\Throwable $e) {
            return $this->billing_month;
        }
    }
}
