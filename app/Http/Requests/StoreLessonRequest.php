<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'section_title' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'video_url' => 'nullable|string|max:500',
            'video_type' => 'required|in:youtube,upload,vimeo',
            'duration' => 'required|integer|min:0',
            'order_index' => 'nullable|integer|min:0',
            'is_preview' => 'boolean',
            'is_published' => 'boolean',
            'attachments.*' => 'nullable|file|max:51200|mimes:pdf,doc,docx,ppt,pptx,zip,mp4',
        ];
    }
}
