<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'token',
        'user_id',
        'platform',
        'model',
        'brand',
        'version',
        'registered_at',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
    ];

    /**
     * Get the user who owns this device token.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

