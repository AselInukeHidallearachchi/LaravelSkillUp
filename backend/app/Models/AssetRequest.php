<?php

namespace App\Models;

use App\Enums\AssetPriority;
use App\Enums\AssetRequestStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AssetRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'public_id',
        'requester_id',
        'reviewer_id',
        'asset_category_id',
        'title',
        'description',
        'priority',
        'quantity',
        'expected_date',
        'status',
        'submitted_at',
        'reviewed_at',
        'fulfilled_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'priority' => AssetPriority::class,
            'status' => AssetRequestStatus::class,
            'expected_date' => 'date',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'fulfilled_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (AssetRequest $assetRequest): void {
            if (blank($assetRequest->public_id)) {
                $assetRequest->public_id = (string) Str::uuid();
            }
        });
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class, 'asset_category_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(AssetRequestAttachment::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(AssetRequestStatusLog::class);
    }
}
