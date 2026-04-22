<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAnswer extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'attempt_id', 'question_id', 'option_id', 'text_answer', 'is_correct', 'marks_awarded',
    ];

    protected $casts = ['is_correct' => 'boolean', 'marks_awarded' => 'decimal:2'];

    public function attempt()
    {
        return $this->belongsTo(QuizAttempt::class, 'attempt_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function option()
    {
        return $this->belongsTo(Option::class);
    }
}
