<?php

namespace App\Providers;

use App\Events\AssignmentCreated;
use App\Listeners\NotifyStudentsOnAssignment;
use App\Models\Course;
use App\Models\Submission;
use App\Policies\CoursePolicy;
use App\Policies\SubmissionPolicy;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {

        // Event → Listener bindings
        Event::listen(AssignmentCreated::class, NotifyStudentsOnAssignment::class);

        // Policy registrations
        Gate::policy(Course::class, CoursePolicy::class);
        Gate::policy(Submission::class, SubmissionPolicy::class);
    }
}
