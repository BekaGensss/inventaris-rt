<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class Item extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'category_id',
        'location_id',
        'quantity',
        'unit',
        'condition',
        'photo_path',
        'description',
        'ai_detected',
        'ai_raw_response',
        'recorded_at',
        'created_by',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('dashboard_stats_v2'));
        static::deleted(fn () => Cache::forget('dashboard_stats_v2'));
    }

    protected function casts(): array
    {
        return [
            'ai_detected' => 'boolean',
            'ai_raw_response' => 'array',
            'recorded_at' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ItemLog::class)->latest();
    }

    /**
     * Generate the next sequential inventory code for a category, e.g. RT-ELK-0001.
     */
    public static function generateNextCode(Category $category): string
    {
        $prefix = 'RT-' . strtoupper($category->code) . '-';
        $latest = static::withTrashed()
            ->where('code', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('code');

        $nextNumber = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        $candidate = $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
        while (static::withTrashed()->where('code', $candidate)->exists()) {
            $nextNumber++;
            $candidate = $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }

    public function conditionLabel(): string
    {
        return match ($this->condition) {
            'baik' => 'Baik',
            'perlu_servis' => 'Perlu Servis',
            'rusak_berat' => 'Rusak Berat',
            default => ucfirst((string) $this->condition),
        };
    }

    public function conditionBadgeClass(): string
    {
        return match ($this->condition) {
            'baik' => 'bg-emerald-300 text-zinc-950',
            'perlu_servis' => 'bg-amber-300 text-zinc-950',
            'rusak_berat' => 'bg-rose-400 text-zinc-950',
            default => 'bg-zinc-200 text-zinc-950',
        };
    }

    public function photoUrl(): string
    {
        if (str_starts_with($this->photo_path, 'images/')) {
            return asset($this->photo_path);
        }

        if (file_exists(public_path('uploads/' . $this->photo_path))) {
            return asset('uploads/' . $this->photo_path);
        }

        return route('media.show', ['path' => $this->photo_path]);
    }
}
