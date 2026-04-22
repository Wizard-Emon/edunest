<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssignmentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date|after:now',
            'total_marks' => 'required|integer|min:1|max:1000',
            'allow_late' => 'boolean',
            'attachment' => 'nullable|file|max:10240|mimes:pdf,doc,docx,zip',
        ];
    }
}
