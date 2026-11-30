<?php

namespace App\Models;

use Database\Factories\ActivityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{

    use HasFactory;

    protected $fillable = [
        'project_id',
        'assigned_to',
        'title',
        'category',
        'description',
        'deadline',
        'status',
        'feedback',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class)->latest('submitted_at');
    }

    public function isOverdue(): bool
    {
        return $this->deadline->isPast() && ! in_array($this->status, ['delivered', 'completed'], true);
    }

    public function progressPercentage(): int
    {
        return match ($this->status) {
            'completed' => 100,
            'delivered' => 90,
            'in_review' => 75,
            'in_progress' => 50,
            default => 0,
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'in_progress' => 'Em andamento',
            'delivered' => 'Entregue',
            'in_review' => 'Em revisão',
            'completed' => 'Concluído',
            default => 'A fazer',
        };
    }
}
