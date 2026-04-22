<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Enrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Auto-issue certificates for newly completed enrollments that don't have one yet
        $completedEnrollments = Enrollment::where('student_id', $user->id)
            ->where('is_completed', true)
            ->with('course:id,title')
            ->get();

        foreach ($completedEnrollments as $enrollment) {
            Certificate::firstOrCreate(
                ['student_id' => $user->id, 'course_id' => $enrollment->course_id],
                [
                    'certificate_no' => 'EDU-' . strtoupper(Str::random(4)) . '-' . date('Y') . '-' . $user->id . $enrollment->course_id,
                    'issued_at'      => $enrollment->completed_at ?? now(),
                ]
            );
        }

        $certificates = Certificate::where('student_id', $user->id)
            ->with('course:id,title,slug')
            ->latest('issued_at')
            ->get();

        return view('student.certificates', compact('certificates'));
    }

    public function download(Certificate $certificate)
    {
        if ($certificate->student_id !== auth()->id()) {
            abort(403);
        }

        $certificate->load('student', 'course.teacher:id,name');

        $pdf = Pdf::loadView('pdf.certificate', compact('certificate'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('certificate-' . $certificate->certificate_no . '.pdf');
    }

    public function view(Certificate $certificate)
    {
        if ($certificate->student_id !== auth()->id()) {
            abort(403);
        }

        $certificate->load('student', 'course.teacher:id,name');

        $pdf = Pdf::loadView('pdf.certificate', compact('certificate'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('certificate-' . $certificate->certificate_no . '.pdf');
    }
}
