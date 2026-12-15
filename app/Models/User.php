<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    private const LOCAL_PASSWORD_ROLES = ['landlord', 'admin'];

    public function canManageLocalPassword(): bool
    {
        return in_array($this->role, self::LOCAL_PASSWORD_ROLES, true) && filled($this->password);
    }

    public static function recoveryCredentials(string $email): array
    {
        return [
            'email' => $email,
            'eligible' => fn ($query) => $query->whereIn('role', self::LOCAL_PASSWORD_ROLES)
                ->whereRaw("TRIM(password) <> ''"),
        ];
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'email_verified_at',
        'password',
        'google_id',
        'avatar',
        'role',
        'status',
        'suspension_reason',
        'suspended_at',
        'phone_number',
        'student_id',
        'gender',
        'notification_preferences',
        'verification_code',
        'verification_code_expires_at',
        'is_identity_verified',
        'identity_verified_at',
        'identity_score',
        'mykad_name',
        'mykad_number',
        'verification_method',
        'verification_status',
        'identity_selfie_path',
        'identity_mykad_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'verification_code',
        'mykad_number',
        'identity_selfie_path',
        'identity_mykad_path',
        'google_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'notification_preferences' => 'array',
            'verification_code_expires_at' => 'datetime',
            'is_identity_verified' => 'boolean',
            'identity_verified_at' => 'datetime',
            'identity_score' => 'float',
            'suspended_at' => 'datetime',
            'last_seen_at' => 'datetime',
        ];
    }

    public function isActive(): bool
    {
        return ($this->status ?? 'active') === 'active';
    }

    public function isOnline(): bool
    {
        return $this->last_seen_at !== null && $this->last_seen_at->gte(now()->subMinutes(2));
    }

    public function lastSeenLabel(): string
    {
        if ($this->isOnline()) {
            return 'Online';
        }

        return $this->last_seen_at
            ? 'Last seen ' . $this->last_seen_at->diffForHumans()
            : 'Offline';
    }

    public function isSuspended(): bool
    {
        return ($this->status ?? '') === 'suspended';
    }

    /**
     * Check if the landlord user is biometrically verified.
     */
    public function isIdentityVerified(): bool
    {
        return (bool) $this->is_identity_verified;
    }

    /**
     * Get student ID, extracting numeric digits from email if student_id is not explicitly stored.
     */
    public function getStudentIdAttribute($value): ?string
    {
        if (!empty($value)) {
            return (string) $value;
        }

        if (!empty($this->email)) {
            $prefix = strstr($this->email, '@', true) ?: $this->email;
            preg_match('/\d+/', $prefix, $matches);
            if (!empty($matches[0])) {
                return $matches[0];
            }
        }

        return $this->role === 'student' ? 'UiTM Student' : null;
    }

    /**
     * Determine if the user has opted-in to receive email for a specific notification type.
     */
    public function wantsEmailFor(string $key): bool
    {
        $prefs = $this->notification_preferences ?? [];
        return array_key_exists($key, $prefs) ? (bool) $prefs[$key] : true; // Default ON
    }
    /**
     * Get all properties listed by this user (if landlord).
     */
    public function properties(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Property::class, 'user_id');
    }

    /**
     * Get the active room tenancy record for this user (if student).
     */
    public function roomTenant(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(RoomTenant::class, 'user_id')->where('status', 'active');
    }

    /**
     * Explicit alias for the active room tenancy record.
     */
    public function activeRoomTenant(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(RoomTenant::class, 'user_id')->where('status', 'active');
    }

    /**
     * Get all room tenancy records for this user (schema allows multiple assignments).
     */
    public function roomTenants(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(RoomTenant::class, 'user_id');
    }

    /**
     * Get the lifestyle profile for this user (if student).
     */
    public function lifestyleProfile(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(LifestyleProfile::class, 'user_id');
    }

    /**
     * Get all lifestyle profiles associated with this user.
     */
    public function lifestyleProfiles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LifestyleProfile::class, 'user_id');
    }

    /**
     * Get all landlord reports submitted by this user (student).
     */
    public function submittedLandlordReports(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LandlordReport::class, 'reporter_id');
    }

    /**
     * Get all reports filed against this landlord.
     */
    public function landlordReports(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LandlordReport::class, 'landlord_id');
    }
}
