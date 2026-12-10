<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Note extends Model
{
    use HasFactory, SoftDeletes;

    public const COLORS = [
        'default' => ['label' => 'White', 'bg' => '#ffffff', 'border' => '#e2e8f0', 'dot' => '#94a3b8'],
        'amber'   => ['label' => 'Warm Amber', 'bg' => '#fffbeb', 'border' => '#fde68a', 'dot' => '#f59e0b'],
        'emerald' => ['label' => 'Soft Mint', 'bg' => '#ecfdf5', 'border' => '#a7f3d0', 'dot' => '#10b981'],
        'sky'     => ['label' => 'Sky Blue', 'bg' => '#f0f9ff', 'border' => '#bae6fd', 'dot' => '#0ea5e9'],
        'violet'  => ['label' => 'Lavender', 'bg' => '#f5f3ff', 'border' => '#ddd6fe', 'dot' => '#8b5cf6'],
        'rose'    => ['label' => 'Blush Rose', 'bg' => '#fff1f2', 'border' => '#fecdd3', 'dot' => '#f43f5e'],
        'slate'   => ['label' => 'Cool Slate', 'bg' => '#f8fafc', 'border' => '#cbd5e1', 'dot' => '#64748b'],
    ];

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'content',
        'color',
        'is_pinned',
        'is_favorite',
        'is_archived',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'is_favorite' => 'boolean',
            'is_archived' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function scopeOwnedBy(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (!empty($filters['search'])) {
            $term = trim((string) $filters['search']);
            $query->where(function (Builder $q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('content', 'like', "%{$term}%");
            });
        }

        if (!empty($filters['category'])) {
            if ($filters['category'] === 'uncategorized') {
                $query->whereNull('category_id');
            } else {
                $query->where('category_id', (int) $filters['category']);
            }
        }

        if (!empty($filters['tag'])) {
            $tagId = (int) $filters['tag'];
            $query->whereHas('tags', fn (Builder $q) => $q->where('tags.id', $tagId));
        }

        if (!empty($filters['favorite'])) {
            $query->where('is_favorite', true);
        }

        if (!empty($filters['pinned'])) {
            $query->where('is_pinned', true);
        }

        return match ($filters['sort'] ?? 'newest') {
            'oldest' => $query->orderBy('created_at', 'asc'),
            'updated' => $query->orderBy('updated_at', 'desc'),
            default => $query->orderBy('created_at', 'desc'),
        };
    }

    public function colorStyle(): array
    {
        return self::COLORS[$this->color] ?? self::COLORS['default'];
    }
}
