<?php

namespace App\Listeners;

use App\Events\AssignmentCreated;
use App\Notifications\NewAssignmentNotification;
use Illuminate\Support\Facades\Notification;

class NotifyStudentsOnAssignment
{
    public function handle(AssignmentCreated $event): void
    {
        $students = $event->assignment->course->students;
        Notification::send($students, new NewAssignmentNotification($event->assignment));
    }
}
