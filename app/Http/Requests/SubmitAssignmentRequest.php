<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitAssignmentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'content' => 'nullable|string|max:10000',
            'file' => 'nullable|file|max:10240|mimes:pdf,doc,docx,zip,png,jpg,jpeg',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if (!$this->filled('content') && !$this->hasFile('file')) {
                $v->errors()->add('content', 'Please provide either text content or a file.');
            }
        });
    }
}
