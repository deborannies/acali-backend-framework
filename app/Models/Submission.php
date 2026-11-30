<?php

namespace App\Models;

use App\Observers\SubmissionObserver;
use Database\Factories\SubmissionFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy([SubmissionObserver::class])]
class Submission extends Model
{

    use HasFactory;

    protected $fillable = [
        'activity_id',
        'student_id',
        'file_url',
        'original_name',
        'mime_type',
        'file_size',
        'notes',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'file_size' => 'integer',
        ];
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function formattedSize(): string
    {
        if ($this->file_size >= 1048576) {
            return number_format($this->file_size / 1048576, 2, ',', '.') . ' MB';
        }

        return number_format(max($this->file_size / 1024, 1), 1, ',', '.') . ' KB';
    }
}
