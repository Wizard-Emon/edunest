<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\Submission;
use App\Models\User;
use App\Notifications\AssignmentGradedNotification;

class GradingService
{
    public function grade(Submission $submission, float $marks, ?string $feedback, User $teacher): Grade
    {
        $grade = Grade::updateOrCreate(
            ['submission_id' => $submission->id],
            [
                'teacher_id' => $teacher->id,
                'marks' => $marks,
                'feedback' => $feedback,
                'graded_at' => now(),
            ]
        );

        $submission->update(['status' => 'graded']);
        $submission->student->notify(new AssignmentGradedNotification($submission, $grade));

        return $grade;
    }

    public function getLetterGrade(float $marks, float $total): string
    {
        $pct = ($total > 0) ? ($marks / $total) * 100 : 0;
        return match (true) {
            $pct >= 90 => 'A+',
            $pct >= 80 => 'A',
            $pct >= 70 => 'B+',
            $pct >= 60 => 'B',
            $pct >= 50 => 'C',
            default => 'F',
        };
    }
}
