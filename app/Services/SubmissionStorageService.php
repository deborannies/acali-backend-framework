<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\UploadedFile;

class SubmissionStorageService
{

    public function storeSubmission(Activity $activity, User $student, UploadedFile $file, ?string $notes = null): Submission
    {
        $hashName = $file->hashName();
        $directory = "submissions/project_{$activity->project_id}";
        $storedPath = $file->storeAs($directory, $hashName, 'public');

        $submission = Submission::create([
            'activity_id' => $activity->id,
            'student_id' => $student->id,
            'file_url' => $storedPath,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'notes' => $notes,
            'submitted_at' => now(),
        ]);

        $activity->update([
            'status' => 'delivered',
        ]);

        return $submission;
    }
}
