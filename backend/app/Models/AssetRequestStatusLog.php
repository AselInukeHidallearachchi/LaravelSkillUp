<?php

namespace App\Models;

use App\Enums\AssetRequestStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class AssetRequestStatusLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_request_id',
        'changed_by',
        'from_status',
        'to_status',
        'note',
        'changed_at',
    ];

    protected function casts(): array
    {
        return [
            'from_status' => AssetRequestStatus::class,
            'to_status' => AssetRequestStatus::class,
            'changed_at' => 'datetime',
        ];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(AssetRequest::class, 'asset_request_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
