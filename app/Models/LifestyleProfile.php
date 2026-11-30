<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LifestyleProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'property_room_id',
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
        'weight_sleeping',
        'weight_cleanliness',
        'weight_smoking',
        'weight_study',
        'weight_ac',
        'weight_guest',
        'weight_cooking',
        'weight_transport',
    ];

    protected $casts = [
        'weight_sleeping' => 'integer',
        'weight_cleanliness' => 'integer',
        'weight_smoking' => 'integer',
        'weight_study' => 'integer',
        'weight_ac' => 'integer',
        'weight_guest' => 'integer',
        'weight_cooking' => 'integer',
        'weight_transport' => 'integer',
    ];

    /**
     * The student user owning this profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The targeted rental property (navigated strictly through allocated room in 3NF).
     */
    public function property()
    {
        return $this->hasOneThrough(Property::class, PropertyRoom::class, 'id', 'id', 'property_room_id', 'property_id');
    }

    /**
     * The allocated or target room within the property.
     */
    public function room()
    {
        return $this->belongsTo(PropertyRoom::class, 'property_room_id');
    }

    /**
     * Calculate 8-dimension weighted lifestyle compatibility percentage (0 - 100) with another profile.
     */
    public function calculateMatchWith(?LifestyleProfile $other): ?int
    {
        if (!$other) {
            return null;
        }

        $priorities = [
            'sleeping'    => (int) ($this->weight_sleeping ?? 2),
            'cleanliness' => (int) ($this->weight_cleanliness ?? 2),
            'smoking'     => (int) ($this->weight_smoking ?? 2),
            'study'       => (int) ($this->weight_study ?? 2),
            'ac'          => (int) ($this->weight_ac ?? 2),
            'guest'       => (int) ($this->weight_guest ?? 2),
            'cooking'     => (int) ($this->weight_cooking ?? 2),
            'transport'   => (int) ($this->weight_transport ?? 2),
        ];

        $totalPriority = array_sum($priorities) ?: 16;
        $score = 0;

        $matches = [
            'sleeping'    => ($this->sleeping_routine === $other->sleeping_routine) ? 1 : 0,
            'cleanliness' => ($this->cleanliness_level === $other->cleanliness_level) ? 1 : 0,
            'smoking'     => ($this->smoking_vaping === $other->smoking_vaping) ? 1 : 0,
            'study'       => ($this->study_environment === $other->study_environment) ? 1 : 0,
            'ac'          => ($this->ac_usage === $other->ac_usage) ? 1 : 0,
            'guest'       => ($this->guest_policy === $other->guest_policy) ? 1 : 0,
            'cooking'     => ($this->cooking_habit === $other->cooking_habit) ? 1 : 0,
            'transport'   => ($this->transport_mode === 'own_transport' || $other->transport_mode === 'own_transport') ? 1 : 0,
        ];

        foreach ($priorities as $key => $weight) {
            $normalizedWeight = $weight / $totalPriority;
            $score += ($normalizedWeight * $matches[$key]);
        }

        return (int) round($score * 100);
    }
}
