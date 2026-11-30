<?php

namespace App\Observers;

use App\Models\Submission;
use Illuminate\Support\Facades\Storage;

class SubmissionObserver
{

    public function deleting(Submission $submission): void
    {
        if ($submission->file_url && Storage::disk('public')->exists($submission->file_url)) {
            Storage::disk('public')->delete($submission->file_url);
        }
    }
}
