<?php

namespace App\Notifications;

use App\Models\QuizAttempt;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class QuizResultNotification extends Notification
{
    use Queueable;

    public function __construct(public QuizAttempt $attempt) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'message' => "Quiz '{$this->attempt->quiz->title}' result: {$this->attempt->score}/{$this->attempt->total_marks}",
            'quiz_id' => $this->attempt->quiz_id,
            'score' => $this->attempt->score,
            'total_marks' => $this->attempt->total_marks,
            'is_passed' => $this->attempt->is_passed,
        ];
    }
}
