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
     * Calculate symmetric 8-dimension weighted lifestyle compatibility percentage (0 - 100) with another profile.
     * Averages directional weighted scores (A -> B and B -> A) with ordinal partial-credit similarity.
     */
    public function calculateMatchWith(?LifestyleProfile $other): ?int
    {
        if (!$other) {
            return null;
        }

        $scoreAtoB = $this->directionalCompatibilityWith($other);
        $scoreBtoA = $other->directionalCompatibilityWith($this);

        return (int) round((($scoreAtoB + $scoreBtoA) / 2) * 100);
    }

    /**
     * Compute directional weighted compatibility (0.0 - 1.0) from $this to $other.
     */
    protected function directionalCompatibilityWith(LifestyleProfile $other): float
    {
        $priorities = [
            'sleeping'    => max(1, (int) ($this->weight_sleeping ?? 2)),
            'cleanliness' => max(1, (int) ($this->weight_cleanliness ?? 2)),
            'smoking'     => max(1, (int) ($this->weight_smoking ?? 2)),
            'study'       => max(1, (int) ($this->weight_study ?? 2)),
            'ac'          => max(1, (int) ($this->weight_ac ?? 2)),
            'guest'       => max(1, (int) ($this->weight_guest ?? 2)),
            'cooking'     => max(1, (int) ($this->weight_cooking ?? 2)),
            'transport'   => max(1, (int) ($this->weight_transport ?? 2)),
        ];

        $totalPriority = array_sum($priorities) ?: 16;

        $similarities = [
            'sleeping'    => self::ordinalSimilarity($this->sleeping_routine, $other->sleeping_routine, ['early_bird', 'flexible', 'night_owl']),
            'cleanliness' => self::ordinalSimilarity($this->cleanliness_level, $other->cleanliness_level, ['strict', 'moderate', 'relaxed']),
            'smoking'     => self::ordinalSimilarity($this->smoking_vaping, $other->smoking_vaping, ['strictly_no', 'occasional', 'yes']),
            'study'       => self::ordinalSimilarity($this->study_environment, $other->study_environment, ['silent', 'moderate', 'group']),
            'ac'          => self::ordinalSimilarity($this->ac_usage, $other->ac_usage, ['fan_minimal', 'moderate', 'aircond_shared']),
            'guest'       => self::ordinalSimilarity($this->guest_policy, $other->guest_policy, ['no_guests', 'same_gender', 'open']),
            'cooking'     => self::ordinalSimilarity($this->cooking_habit, $other->cooking_habit, ['light_dining_out', 'moderate', 'frequent']),
            'transport'   => ($this->transport_mode === 'own_transport' || $other->transport_mode === 'own_transport')
                ? 1.0
                : 0.0,
        ];

        $score = 0.0;
        foreach ($priorities as $key => $weight) {
            $score += ($weight / $totalPriority) * $similarities[$key];
        }

        return $score;
    }

    /**
     * Ordinal similarity on a 3-point scale: exact match = 1.0, adjacent = 0.5, opposite = 0.0.
     */
    protected static function ordinalSimilarity(?string $a, ?string $b, array $scale): float
    {
        if (empty($a) || empty($b)) {
            return 0.0;
        }

        if ($a === $b) {
            return 1.0;
        }

        $posA = array_search($a, $scale, true);
        $posB = array_search($b, $scale, true);

        if ($posA !== false && $posB !== false && abs($posA - $posB) === 1) {
            return 0.5;
        }

        return 0.0;
    }
}
