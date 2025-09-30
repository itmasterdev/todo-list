<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'due_date',
    ];

    protected $casts = [
        'status'   => TaskStatus::class,
        'priority' => TaskPriority::class,
        'due_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeOwnedBy(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['status'] ?? null, fn (Builder $qq, $v) => $qq->where('status', $v))
            ->when($filters['priority'] ?? null, fn (Builder $qq, $v) => $qq->where('priority', $v))
            ->when($filters['due_from'] ?? null, fn (Builder $qq, $v) => $qq->whereDate('due_date', '>=', $v))
            ->when($filters['due_to'] ?? null, fn (Builder $qq, $v) => $qq->whereDate('due_date', '<=', $v));
    }

    public function scopeSort(Builder $query, ?string $field, ?string $dir): Builder
    {
        $field = in_array($field, ['created_at', 'due_date', 'title'], true)
            ? $field
            : 'created_at';

        $dir = in_array(strtolower((string) $dir), ['asc', 'desc'], true)
            ? $dir
            : 'desc';

        return $query->orderBy($field, $dir);
    }
}
