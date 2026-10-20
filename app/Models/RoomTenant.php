<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomTenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_room_id',
        'property_id',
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
        return $this->belongsTo(Property::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
