<?php

namespace App\Notifications;

use App\Models\Grade;
use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AssignmentGradedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Submission $submission,
        public Grade $grade,
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'message' => "Your assignment '{$this->submission->assignment->title}' has been graded.",
            'marks' => $this->grade->marks,
            'feedback' => $this->grade->feedback,
            'course_title' => $this->submission->assignment->course->title,
            'assignment_id' => $this->submission->assignment_id,
        ];
    }
}
