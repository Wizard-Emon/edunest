<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CertificateController extends Controller
{
    public function index(): JsonResponse
    {
        $certificates = Certificate::with('course:id,title,slug')
            ->where('student_id', auth()->id())
            ->latest('issued_at')
            ->get();

        return response()->json(['success' => true, 'data' => $certificates]);
    }

    public function download(int $id): StreamedResponse|JsonResponse
    {
        $certificate = Certificate::where('student_id', auth()->id())->findOrFail($id);

        if (!$certificate->pdf_path || !Storage::disk('public')->exists($certificate->pdf_path)) {
            return response()->json(['success' => false, 'message' => 'Certificate PDF not available yet.'], 404);
        }

        return Storage::disk('public')->download(
            $certificate->pdf_path,
            "EduNest-Certificate-{$certificate->certificate_no}.pdf"
        );
    }
}
