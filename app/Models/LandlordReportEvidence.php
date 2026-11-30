<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LandlordReportEvidence extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'landlord_report_evidence';

    protected $fillable = [
        'report_id',
        'original_name',
        'storage_path',
        'mime_type',
        'size_bytes',
        'sha256',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->created_at)) {
                $model->created_at = now();
            }
        });
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(LandlordReport::class, 'report_id');
    }
}
