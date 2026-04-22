<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    public function grade(User $user, Submission $submission): bool
    {
        return $user->id === $submission->assignment->course->teacher_id;
    }

    public function view(User $user, Submission $submission): bool
    {
        return $user->id === $submission->student_id
            || $user->id === $submission->assignment->course->teacher_id
            || $user->isAdmin();
    }
}
