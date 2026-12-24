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

    // Helper: Check whether this room has available vacancies
    public function getVacanciesCountAttribute()
    {
        if ($this->is_private) {
            return 0; // If private room, 0 vacancies available
        }
        return max(0, $this->capacity - $this->tenants()->count());
    }
}
