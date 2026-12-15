<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomTenant extends Model
{
    use HasFactory;

    public const CONCLUSION_MANUAL = 'manual';
    public const CONCLUSION_AUTOMATIC = 'automatic';

    protected $fillable = [
        'property_room_id',
        'user_id',
        'share_count',
        'status',
        'term_months',
        'start_date',
        'end_date',
        'concluded_at',
        'conclusion_type',
        'conclusion_reason',
        'concluded_by',
        'joined_at',
    ];

    protected $casts = [
        'term_months' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'concluded_at' => 'datetime',
        'concluded_by' => 'integer',
        'joined_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isConcluded(): bool
    {
        return $this->status === 'concluded';
    }

    public function concludedBy()
    {
        return $this->belongsTo(User::class, 'concluded_by');
    }

    public function room()
    {
        return $this->belongsTo(PropertyRoom::class, 'property_room_id');
    }

    public function property()
    {
        return $this->hasOneThrough(Property::class, PropertyRoom::class, 'id', 'id', 'property_room_id', 'property_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rentRecords()
    {
        return $this->hasMany(MonthlyRentRecord::class, 'room_tenant_id')->orderBy('billing_month', 'desc');
    }

    public function rentRecordForMonth(string $month)
    {
        return $this->rentRecords()->where('billing_month', $month)->first();
    }
}
