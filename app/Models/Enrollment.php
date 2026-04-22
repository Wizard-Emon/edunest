<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'course_id', 'progress', 'is_completed', 'enrolled_at', 'completed_at',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'progress' => 'decimal:2',
        'enrolled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function calculateProgress(): float
    {
        $lessonIds = $this->course->lessons()->pluck('id');
        $total = $lessonIds->count();
        if ($total === 0) return 0.0;

        $completed = LessonCompletion::where('student_id', $this->student_id)
            ->whereIn('lesson_id', $lessonIds)
            ->count();

        return round(($completed / $total) * 100, 2);
    }
}
