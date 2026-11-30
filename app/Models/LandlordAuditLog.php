<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LandlordAuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'landlord_id',
        'report_id',
        'action',
        'reason',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(LandlordReport::class, 'report_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function landlord(): BelongsTo
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }
}
