<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomTenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_room_id',
        'user_id',
        'share_count',
        'joined_at',
    ];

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
