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
        'gender_preference',
        'furnishing',
        'amenities',
        'verification_document',
        'authorized_at',
        'property_image',
        'property_images',
        'property_video',
        'status',
        'archived_at',
        'rejection_reason',
        'house_rules',
        'deposit_amount',
        'allowed_tenancy_durations',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
        'duitnow_qr',
    ];

    protected $casts = [
        'amenities' => 'array',
        'allowed_tenancy_durations' => 'array',
        'monthly_rent' => 'decimal:2',
        'distance_km' => 'decimal:1',
        'property_images' => 'array',
        'archived_at' => 'datetime',
    ];

    /**
     * Normalized list of allowed tenancy durations (months), defaulting to [6, 12].
     *
     * @return array<int>
     */
    public function getAllowedTenancyDurationsListAttribute(): array
    {
        $raw = $this->allowed_tenancy_durations;
        if (!is_array($raw) || empty($raw)) {
            return [6, 12];
        }
        $clean = array_values(array_unique(array_filter(
            array_map('intval', $raw),
            fn($m) => in_array($m, [3, 4, 6, 12], true)
        )));
        sort($clean);
        return !empty($clean) ? $clean : [6, 12];
    }

    public function isArchived(): bool
    {
        return !is_null($this->archived_at);
    }

    public function archive(): bool
    {
        return $this->update(['archived_at' => now()]);
    }

    public function restore(): bool
    {
        return $this->update(['archived_at' => null]);
    }

    public function reviewToken(): string
    {
        return hash('sha256', json_encode([$this->id, $this->address, $this->latitude, $this->longitude, $this->verification_document]));
    }

    public function scopeDiscoverable($query)
    {
        return $query->where('status', 'verified')
            ->whereNull('archived_at')
            ->whereHas('landlord', fn($q) => $q->where('status', 'active'));
    }

    public function landlord(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function rooms()
    {
        return $this->hasMany(PropertyRoom::class);
    }

    public function activeRooms()
    {
        return $this->hasMany(PropertyRoom::class)->whereNull('archived_at');
    }

    public function archivedRooms()
    {
        return $this->hasMany(PropertyRoom::class)->whereNotNull('archived_at');
    }

    public function allTenants()
    {
        return $this->hasManyThrough(RoomTenant::class, PropertyRoom::class, 'property_id', 'property_room_id');
    }

    public function activeTenants()
    {
        return $this->hasManyThrough(RoomTenant::class, PropertyRoom::class, 'property_id', 'property_room_id')
            ->where('room_tenants.status', 'active');
    }

    public function rentalApplications()
    {
        return $this->hasManyThrough(RentalApplication::class, PropertyRoom::class, 'property_id', 'room_id');
    }

    /**
     * Scope properties visible to a specific student gender.
     * Dynamic gender locking for 'Any / Mixed' listings:
     * - If active female tenant(s) exist -> dynamically treated as 'Female Only' (hidden from male).
     * - If active male tenant(s) exist -> dynamically treated as 'Male Only' (hidden from female).
     * - If completely vacant (0 active tenants) -> visible to both genders.
     */
    public function scopeForStudentGender($query, ?string $gender)
    {
        if (empty($gender)) {
            return $query;
        }

        $normalized = strtolower(trim($gender));
        $isPgsql = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql';

        $femaleNameRegex = $isPgsql
            ? "u.name ~* '\\y(BINTI|BT|BTE|A/P|D/O)\\y'"
            : "(u.name LIKE '%BINTI%' OR u.name LIKE '% BT %' OR u.name LIKE '% BTE %' OR u.name LIKE '% A/P %' OR u.name LIKE '% D/O %')";

        $maleNameRegex = $isPgsql
            ? "u.name ~* '\\y(BIN|B|A/L|S/O)\\y'"
            : "(u.name LIKE '%BIN %' OR u.name LIKE '% BIN' OR u.name LIKE '% A/L %' OR u.name LIKE '% S/O %')";

        if ($normalized === 'male') {
            return $query->where(function ($q) use ($femaleNameRegex) {
                // Explicitly Male Only
                $q->where('gender_preference', 'Male Only')
                  // Or Any/Mixed without any active Female occupants
                  ->orWhere(function ($sub) {
                      $sub->whereNotIn('gender_preference', ['Female Only', 'Male Only'])
                          ->orWhereNull('gender_preference');
                  })->whereRaw("NOT EXISTS (
                      SELECT 1 FROM room_tenants rt
                      JOIN property_rooms pr ON pr.id = rt.property_room_id
                      JOIN users u ON u.id = rt.user_id
                      LEFT JOIN lifestyle_profiles lp ON lp.user_id = u.id
                      WHERE pr.property_id = properties.id
                      AND rt.status = 'active'
                      AND (
                          LOWER(COALESCE(u.gender, '')) = 'female'
                          OR LOWER(COALESCE(lp.gender, '')) = 'female'
                          OR {$femaleNameRegex}
                      )
                  )");
            });
        }

        if ($normalized === 'female') {
            return $query->where(function ($q) use ($maleNameRegex) {
                // Explicitly Female Only
                $q->where('gender_preference', 'Female Only')
                  // Or Any/Mixed without any active Male occupants
                  ->orWhere(function ($sub) {
                      $sub->whereNotIn('gender_preference', ['Female Only', 'Male Only'])
                          ->orWhereNull('gender_preference');
                  })->whereRaw("NOT EXISTS (
                      SELECT 1 FROM room_tenants rt
                      JOIN property_rooms pr ON pr.id = rt.property_room_id
                      JOIN users u ON u.id = rt.user_id
                      LEFT JOIN lifestyle_profiles lp ON lp.user_id = u.id
                      WHERE pr.property_id = properties.id
                      AND rt.status = 'active'
                      AND (
                          LOWER(COALESCE(u.gender, '')) = 'male'
                          OR LOWER(COALESCE(lp.gender, '')) = 'male'
                          OR {$maleNameRegex}
                      )
                  )");
            });
        }

        return $query;
    }

    /**
     * Compute dynamic effective gender preference taking into account active residents.
     */
    public function getEffectiveGenderPreferenceAttribute(): string
    {
        $pref = $this->gender_preference ?? 'Any / Mixed';
        if (in_array($pref, ['Male Only', 'Female Only'])) {
            return $pref;
        }

        $tenants = $this->relationLoaded('activeTenants')
            ? $this->activeTenants
            : $this->activeTenants()->with(['student'])->get();

        if ($tenants->isEmpty()) {
            return 'Any / Mixed';
        }

        $hasFemale = false;
        $hasMale = false;

        foreach ($tenants as $tenant) {
            $student = $tenant->student;
            if ($student) {
                $g = strtolower($student->gender ?? '');
                if (empty($g)) {
                    $g = strtolower(\App\Http\Controllers\Auth\AuthController::detectGenderFromName($student->name) ?? '');
                }
                if ($g === 'female') {
                    $hasFemale = true;
                } elseif ($g === 'male') {
                    $hasMale = true;
                }
            }
        }

        if ($hasFemale) {
            return 'Female Only';
        }

        if ($hasMale) {
            return 'Male Only';
        }

        return 'Any / Mixed';
    }

    /**
     * Check if the property's gender preference was dynamically locked by resident tenancy.
     */
    public function isLockedByTenants(): bool
    {
        $base = $this->gender_preference ?? 'Any / Mixed';
        if (in_array($base, ['Male Only', 'Female Only'])) {
            return false;
        }
        return $this->effective_gender_preference !== 'Any / Mixed';
    }
}
