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
        return $this->hasMany(RoomTenant::class);
    }

    // Helper: Cek adakah bilik ini mempunyai kekosongan
    public function getVacanciesCountAttribute()
    {
        if ($this->is_private) {
            return 0; // Kalau bilik private, terus 0 kekosongan
        }
        return max(0, $this->capacity - $this->tenants()->count());
    }
}
