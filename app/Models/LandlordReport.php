<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class LandlordReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'reporter_id',
        'landlord_id',
        'property_id',
        'category',
        'incident_description',
        'status',
        'assigned_admin_id',
        'resolution_action',
        'resolution_reason',
        'submitted_at',
        'reviewed_at',
        'resolved_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->reference)) {
                $model->reference = (string) Str::uuid();
            }
            if (empty($model->submitted_at)) {
                $model->submitted_at = now();
            }
        });
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function landlord(): BelongsTo
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function assignedAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_admin_id');
    }

    public function evidence(): HasMany
    {
        return $this->hasMany(LandlordReportEvidence::class, 'report_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(LandlordAuditLog::class, 'report_id');
    }
}
