<?php

namespace App\Notifications;

use App\Models\Assignment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewAssignmentNotification extends Notification
{
    use Queueable;

    public function __construct(public Assignment $assignment) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'message' => "New assignment posted: {$this->assignment->title}",
            'assignment_id' => $this->assignment->id,
            'course_title' => $this->assignment->course->title,
            'due_date' => $this->assignment->due_date->format('M d, Y'),
        ];
    }
}
