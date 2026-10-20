<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'address',
        'monthly_rent',
        'distance_km',
        'latitude',
        'longitude',
        'room_count',
        'furnishing',
        'amenities',
        'verification_document',
        'property_image',
        'property_images',
        'property_video',
        'status',
        'rejection_reason',
    ];

    protected $casts = [
        'amenities' => 'array',
        'monthly_rent' => 'decimal:2',
        'distance_km' => 'decimal:1',
        'property_images' => 'array',
    ];

    public function landlord(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function rooms()
    {
        return $this->hasMany(PropertyRoom::class);
    }

    public function allTenants()
    {
        return $this->hasMany(RoomTenant::class);
    }
}
