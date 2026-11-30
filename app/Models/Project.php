<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Project extends Model
{

    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'professor_id',
        'start_date',
        'end_date',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function professor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'professor_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_user')
            ->withPivot('joined_at')
            ->withTimestamps();
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function submissions(): HasManyThrough
    {
        return $this->hasManyThrough(Submission::class, Activity::class);
    }

    public function progressPercentage(): int
    {
        if ($this->status === 'finished') {
            return 100;
        }

        $total = $this->activities()->count();
        if ($total === 0) {
            return 0;
        }

        $completedOrDelivered = $this->activities()
            ->whereIn('status', ['completed', 'delivered'])
            ->count();

        return (int) round(($completedOrDelivered / $total) * 100);
    }

    public function hasParticipant(User $user): bool
    {
        if ($this->professor_id === $user->id) {
            return true;
        }

        return $this->members()->where('users.id', $user->id)->exists();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'finished' => 'Finalizado',
            default => 'Ativo',
        };
    }
}
