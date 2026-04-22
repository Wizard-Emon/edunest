<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function index(int $courseId): JsonResponse
    {
        $messages = Message::with('sender:id,name,avatar')
            ->where('course_id', $courseId)
            ->latest()
            ->take(50)
            ->get()
            ->reverse()
            ->values();

        return response()->json(['success' => true, 'data' => $messages]);
    }

    public function send(Request $request, int $courseId): JsonResponse
    {
        $course = Course::findOrFail($courseId);

        $request->validate([
            'message' => 'nullable|string|max:5000',
            'file' => 'nullable|file|max:5120|mimes:jpg,png,pdf,doc,docx',
        ]);

        $data = [
            'course_id' => $courseId,
            'sender_id' => auth()->id(),
            'message' => $request->message ?? '',
            'type' => 'text',
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $safeFilename = Str::random(16) . '.' . $file->getClientOriginalExtension();
            $data['file_path'] = $file->storeAs('chat-files', $safeFilename, 'public');
            $data['type'] = str_starts_with($file->getMimeType(), 'image/') ? 'image' : 'file';
            $data['message'] = $data['message'] ?: $file->getClientOriginalName();
        }

        $message = Message::create($data);
        $message->load('sender:id,name,avatar');

        event(new MessageSent($message));

        return response()->json(['success' => true, 'data' => $message]);
    }
}
