<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'status',
        'is_completed',
        'order',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($task) {
            if (is_null($task->order)) {
                $task->order = static::where('user_id', $task->user_id)->max('order') + 1;
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class)->withDefault(['name' => 'Geen categorie']);
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(Subtask::class);
    }

    public function subtaskProgressPercent(): int
    {
        $total = $this->subtasks()->count();
        if ($total === 0) {
            return 0;
        }

        $completed = $this->subtasks()->where('is_completed', true)->count();

        return (int) round(($completed / $total) * 100);
    }
}
