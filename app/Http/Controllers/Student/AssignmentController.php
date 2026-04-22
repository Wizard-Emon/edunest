<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $courseIds = $user->enrollments()->pluck('course_id');

        $assignments = Assignment::whereIn('course_id', $courseIds)
            ->with('course:id,title,slug')
            ->orderBy('due_date')
            ->get()
            ->map(function ($a) use ($user) {
                $a->my_submission = Submission::where('assignment_id', $a->id)
                    ->where('student_id', $user->id)
                    ->first();
                return $a;
            });

        return view('student.assignments', compact('assignments'));
    }

    public function submit(Request $request, Assignment $assignment)
    {
        $user = auth()->user();

        // Ensure student is enrolled in the course
        $enrolled = $user->enrollments()->where('course_id', $assignment->course_id)->exists();
        if (!$enrolled) {
            return back()->with('error', 'You are not enrolled in this course.');
        }

        $isPast = $assignment->due_date && $assignment->due_date->isPast();
        if ($isPast && !$assignment->allow_late) {
            return back()->with('error', 'The deadline has passed and late submissions are not allowed.');
        }

        $request->validate([
            'content'  => 'nullable|string|max:5000',
            'file'     => 'nullable|file|max:10240|mimes:pdf,doc,docx,zip,txt,png,jpg,jpeg',
        ]);

        $filePath = null;
        $fileName = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store('submissions', 'public');
        }

        $existing = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', $user->id)
            ->first();

        if ($existing) {
            // Resubmit — update existing
            $existing->update([
                'content'      => $request->content,
                'file_path'    => $filePath ?? $existing->file_path,
                'file_name'    => $fileName ?? $existing->file_name,
                'submitted_at' => now(),
                'is_late'      => $isPast,
                'status'       => 'submitted',
            ]);
        } else {
            Submission::create([
                'assignment_id' => $assignment->id,
                'student_id'    => $user->id,
                'content'       => $request->content,
                'file_path'     => $filePath,
                'file_name'     => $fileName,
                'submitted_at'  => now(),
                'is_late'       => $isPast,
                'status'        => 'submitted',
            ]);
        }

        return back()->with('success', 'Assignment submitted successfully!');
    }
}
