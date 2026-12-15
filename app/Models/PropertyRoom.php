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
        'archived_at',
    ];

    protected $casts = [
        'is_private' => 'boolean',
        'archived_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->whereNull($this->qualifyColumn('archived_at'));
    }

    public function scopeArchived($query)
    {
        return $query->whereNotNull($this->qualifyColumn('archived_at'));
    }

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    public function isActive(): bool
    {
        return $this->archived_at === null;
    }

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

    public function applications()
    {
        return $this->hasMany(RentalApplication::class, 'room_id');
    }

    public function lifestyleProfiles()
    {
        return $this->hasMany(LifestyleProfile::class, 'property_room_id');
    }

    // Helper: Check whether this room has available vacancies
    public function getVacanciesCountAttribute()
    {
        if ($this->isArchived()) {
            return 0;
        }
        if ($this->is_private) {
            return $this->activeTenants()->count() > 0 ? 0 : 1;
        }
        return max(0, $this->capacity - $this->activeTenants()->count());
    }

    /**
     * Check whether this room has any dependent history (tenancies, applications, or lifestyle links).
     */
    public function hasDependentHistory(): bool
    {
        $hasTenants = $this->tenants_count !== null
            ? $this->tenants_count > 0
            : $this->tenants()->exists();

        $hasApps = $this->applications_count !== null
            ? $this->applications_count > 0
            : $this->applications()->exists();

        $hasProfiles = $this->lifestyle_profiles_count !== null
            ? $this->lifestyle_profiles_count > 0
            : $this->lifestyleProfiles()->exists();

        return $hasTenants || $hasApps || $hasProfiles;
    }

    /**
     * Return an actionable blocker reason if this room cannot be archived or deleted, or null if eligible.
     */
    public function getRemovalBlocker(): ?string
    {
        if ($this->activeTenants()->exists()) {
            return "Cannot remove '{$this->room_name}': Active occupant(s) are currently residing in this room. Please conclude active tenancies first.";
        }

        $inProgressApp = $this->applications()
            ->whereIn('status', ['pending', 'contract_offered', 'awaiting_deposit', 'payment_submitted'])
            ->first();

        if ($inProgressApp) {
            $statusLabel = str_replace('_', ' ', $inProgressApp->status);
            return "Cannot remove '{$this->room_name}': An unresolved rental application ({$statusLabel}) is still in progress. Wait for completion, expiration, or decline it first.";
        }

        $ambiguousAppExists = $this->applications()
            ->whereNotIn('status', ['approved', 'rejected', 'expired', 'withdrawn'])
            ->exists();

        if ($ambiguousAppExists) {
            return "Cannot remove '{$this->room_name}': An application in an unresolved state exists for this room.";
        }

        $approvedApps = $this->applications()
            ->where('status', 'approved')
            ->orderBy('id')
            ->get();

        if ($approvedApps->isNotEmpty()) {
            $concludedTenancies = $this->tenants()
                ->where('status', 'concluded')
                ->orderBy('id')
                ->get();

            $usedTenancyIds = [];
            foreach ($approvedApps as $app) {
                if (!$app->check_in_date || !$app->check_out_date) {
                    return "Cannot remove '{$this->room_name}': Approved application #{$app->id} lacks complete tenancy dates.";
                }

                $matches = $concludedTenancies->filter(function ($tenancy) use ($app, $usedTenancyIds) {
                    if (in_array($tenancy->id, $usedTenancyIds, true)) {
                        return false;
                    }
                    if ((int) $tenancy->user_id !== (int) $app->student_id) {
                        return false;
                    }
                    if (!$tenancy->start_date || !$tenancy->end_date) {
                        return false;
                    }
                    return $tenancy->start_date->toDateString() === $app->check_in_date->toDateString()
                        && $tenancy->end_date->toDateString() === $app->check_out_date->toDateString();
                });

                if ($matches->count() === 0) {
                    return "Cannot remove '{$this->room_name}': Approved application #{$app->id} lacks a matching concluded tenancy record.";
                }

                if ($matches->count() > 1) {
                    return "Cannot remove '{$this->room_name}': Approved application #{$app->id} has multiple ambiguous concluded tenancy records.";
                }

                $usedTenancyIds[] = $matches->first()->id;
            }
        }

        return null;
    }

    public function availabilitySummary(): array
    {
        $occupied = $this->activeTenants->count();

        return [
            'id' => $this->id,
            'room_name' => $this->room_name,
            'capacity' => $this->capacity,
            'is_private' => $this->is_private,
            'occupied_count' => $occupied,
            'vacancies_count' => $this->vacancies_count,
        ];
    }

    public function hasPrivateCommitment(): bool
    {
        return ($this->is_private && $this->activeTenants()->exists())
            || $this->applications()->where('is_private', true)
                ->whereIn('status', ['contract_offered', 'awaiting_deposit', 'payment_submitted'])->exists();
    }
}
