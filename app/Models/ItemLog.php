<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemLog extends Model
{
    protected $fillable = [
        'item_id',
        'user_id',
        'action_type',
        'from_condition',
        'to_condition',
        'from_location_id',
        'to_location_id',
        'notes',
        'photo_path',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fromLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'from_location_id');
    }

    public function toLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'to_location_id');
    }

    public function actionLabel(): string
    {
        return match ($this->action_type) {
            'created' => 'Pencatatan Awal',
            'condition_updated' => 'Perubahan Kondisi',
            'moved' => 'Mutasi Ruangan',
            'updated' => 'Pembaruan Data',
            default => ucfirst((string) $this->action_type),
        };
    }
}
