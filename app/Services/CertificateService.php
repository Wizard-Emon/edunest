<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class CertificateService
{
    public function generate(int $studentId, int $courseId): Certificate
    {
        $student = User::findOrFail($studentId);
        $course = Course::with('teacher')->findOrFail($courseId);

        $certificateNo = 'EDN-' . strtoupper(Str::random(4)) . '-' . now()->format('Ymd') . '-' . $studentId;

        $certificate = Certificate::firstOrCreate(
            ['student_id' => $studentId, 'course_id' => $courseId],
            ['certificate_no' => $certificateNo]
        );

        $pdf = Pdf::loadView('certificates.template', [
            'student' => $student,
            'course' => $course,
            'certificate' => $certificate,
            'issued_at' => $certificate->issued_at,
        ])->setPaper('a4', 'landscape');

        $path = "certificates/{$certificateNo}.pdf";
        \Storage::disk('public')->put($path, $pdf->output());

        $certificate->update(['pdf_path' => $path]);

        return $certificate;
    }
}
