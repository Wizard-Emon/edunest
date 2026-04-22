<?php

namespace App\Services;

use App\Jobs\IssueCertificateJob;
use App\Jobs\SendEnrollmentEmailJob;
use App\Models\ActivityLog;
use App\Models\Enrollment;
use App\Models\LessonCompletion;
use App\Models\User;
use App\Models\Course;
use App\Notifications\CourseEnrolledNotification;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    public function enroll(User $student, Course $course): Enrollment
    {
        if ($this->isEnrolled($student->id, $course->id)) {
            throw new \Exception('Already enrolled in this course.', 409);
        }

        $enrollment = DB::transaction(function () use ($student, $course) {
            $enrollment = Enrollment::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'progress' => 0,
                'enrolled_at' => now(),
            ]);

            $student->notify(new CourseEnrolledNotification($course));
            dispatch(new SendEnrollmentEmailJob($student, $course));
            ActivityLog::log($student->id, 'enrolled', 'Course', $course->id, "Enrolled in: {$course->title}");

            return $enrollment;
        });

        return $enrollment;
    }

    public function isEnrolled(int $studentId, int $courseId): bool
    {
        return Enrollment::where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->exists();
    }

    public function updateProgress(int $studentId, int $courseId): Enrollment
    {
        $enrollment = Enrollment::where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->firstOrFail();

        $progress = $enrollment->calculateProgress();
        $enrollment->update(['progress' => $progress]);

        if ($progress >= 100 && !$enrollment->is_completed) {
            $enrollment->update(['is_completed' => true, 'completed_at' => now()]);
            dispatch(new IssueCertificateJob($studentId, $courseId));
        }

        return $enrollment->fresh();
    }
}
