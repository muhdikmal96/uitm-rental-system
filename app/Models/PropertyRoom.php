<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'room_name',
        'capacity',
        'is_private',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function tenants()
    {
        return $this->hasMany(RoomTenant::class, 'property_room_id');
    }

    public function activeTenants()
    {
        return $this->hasMany(RoomTenant::class, 'property_room_id')->where('status', 'active');
    }

    // Helper: Check whether this room has available vacancies
    public function getVacanciesCountAttribute()
    {
        if ($this->is_private) {
            return $this->activeTenants()->count() > 0 ? 0 : 1;
        }
        return max(0, $this->capacity - $this->activeTenants()->count());
    }
}
