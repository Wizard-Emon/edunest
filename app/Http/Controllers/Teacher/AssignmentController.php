<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Submission;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    private function courseIds(): \Illuminate\Support\Collection
    {
        return Course::where('teacher_id', auth()->id())->pluck('id');
    }

    public function index()
    {
        $assignments = Assignment::whereIn('course_id', $this->courseIds())
            ->with('course:id,title')
            ->withCount('submissions')
            ->orderByDesc('created_at')
            ->get();

        return view('teacher.assignments.index', compact('assignments'));
    }

    public function create()
    {
        $courses = Course::where('teacher_id', auth()->id())->orderBy('title')->get();
        return view('teacher.assignments.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id'   => 'required|in:' . $this->courseIds()->implode(','),
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date'    => 'nullable|date',
            'total_marks' => 'required|integer|min:1',
            'allow_late'  => 'boolean',
        ]);
        $data['allow_late'] = $request->boolean('allow_late');
        Assignment::create($data);
        return redirect()->route('teacher.assignments')->with('success', 'Assignment created.');
    }

    public function edit(Assignment $assignment)
    {
        abort_unless($this->courseIds()->contains($assignment->course_id), 403);
        $courses = Course::where('teacher_id', auth()->id())->orderBy('title')->get();
        return view('teacher.assignments.edit', compact('assignment', 'courses'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        abort_unless($this->courseIds()->contains($assignment->course_id), 403);
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date'    => 'nullable|date',
            'total_marks' => 'required|integer|min:1',
            'allow_late'  => 'boolean',
        ]);
        $data['allow_late'] = $request->boolean('allow_late');
        $assignment->update($data);
        return redirect()->route('teacher.assignments')->with('success', 'Assignment updated.');
    }

    public function submissions(Assignment $assignment)
    {
        abort_unless($this->courseIds()->contains($assignment->course_id), 403);
        $submissions = $assignment->submissions()
            ->with('student:id,name,email', 'grade')
            ->latest('submitted_at')
            ->get();
        return view('teacher.assignments.submissions', compact('assignment', 'submissions'));
    }

    public function grade(Request $request, Assignment $assignment, Submission $submission)
    {
        abort_unless($this->courseIds()->contains($assignment->course_id), 403);
        $data = $request->validate([
            'marks'    => 'required|numeric|min:0|max:' . $assignment->total_marks,
            'feedback' => 'nullable|string|max:1000',
        ]);
        Grade::updateOrCreate(
            ['submission_id' => $submission->id],
            ['teacher_id' => auth()->id(), 'marks' => $data['marks'], 'feedback' => $data['feedback'] ?? null, 'graded_at' => now()]
        );
        $submission->update(['status' => 'graded']);
        return back()->with('success', 'Submission graded.');
    }
}
