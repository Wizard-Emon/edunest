<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

// Laravel default user notifications channel
Broadcast::channel('App.Models.User.{id}', function (User $user, int $id) {
    return (int) $user->id === $id;
});

// Private notification channel per user
Broadcast::channel('user.{userId}', function (User $user, int $userId) {
    return (int) $user->id === $userId;
});

// Course presence channel (chat + online users)
Broadcast::channel('course.{courseId}', function (User $user, int $courseId) {
    $isEnrolled = $user->enrolledCourses()->where('course_id', $courseId)->exists();
    $isTeacher = Course::where('id', $courseId)->where('teacher_id', $user->id)->exists();

    if ($isEnrolled || $isTeacher || $user->isAdmin()) {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'avatar' => $user->avatar,
            'role' => $user->role,
        ];
    }

    return false;
});
