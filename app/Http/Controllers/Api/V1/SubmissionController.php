<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitAssignmentRequest;
use App\Models\Assignment;
use App\Models\Submission;
use App\Services\GradingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubmissionController extends Controller
{
    public function submit(SubmitAssignmentRequest $request, int $assignmentId): JsonResponse
    {
        $assignment = Assignment::findOrFail($assignmentId);
        $student = auth()->user();

        $isLate = now()->isAfter($assignment->due_date);
        if ($isLate && !$assignment->allow_late) {
            return response()->json(['success' => false, 'message' => 'Submission deadline has passed.'], 422);
        }

        $data = [
            'assignment_id' => $assignmentId,
            'student_id' => $student->id,
            'content' => $request->content,
            'is_late' => $isLate,
            'submitted_at' => now(),
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $safeFilename = Str::random(16) . '.' . $file->getClientOriginalExtension();
            $data['file_path'] = $file->storeAs('submissions', $safeFilename, 'private-submissions');
            $data['file_name'] = $file->getClientOriginalName();
        }

        $submission = Submission::updateOrCreate(
            ['assignment_id' => $assignmentId, 'student_id' => $student->id],
            array_merge($data, ['status' => 'submitted'])
        );

        return response()->json([
            'success' => true,
            'message' => 'Assignment submitted successfully.',
            'data' => ['submission_id' => $submission->id, 'submitted_at' => $submission->submitted_at],
        ]);
    }

    public function grade(Request $request, int $submissionId, GradingService $service): JsonResponse
    {
        $submission = Submission::with('assignment.course')->findOrFail($submissionId);
        $this->authorize('grade', $submission);

        $request->validate([
            'marks' => 'required|numeric|min:0|max:' . $submission->assignment->total_marks,
            'feedback' => 'nullable|string|max:5000',
        ]);

        $grade = $service->grade($submission, $request->marks, $request->feedback, auth()->user());
        $letterGrade = $service->getLetterGrade($grade->marks, $submission->assignment->total_marks);

        return response()->json([
            'success' => true,
            'message' => 'Submission graded.',
            'data' => array_merge($grade->toArray(), ['letter_grade' => $letterGrade]),
        ]);
    }
}
