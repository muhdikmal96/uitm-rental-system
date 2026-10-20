<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LifestyleProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'property_id',
        'gender',
        'course_code',
        'part_number',
        'roommates_needed',
        'target_unit',
        'sleeping_routine',
        'cleanliness_level',
        'smoking_vaping',
        'guest_policy',
        'study_environment',
        'transport_mode',
        'cooking_habit',
        'ac_usage',
    ];

    /**
     * The student user owning this profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The targeted rental property.
     */
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
