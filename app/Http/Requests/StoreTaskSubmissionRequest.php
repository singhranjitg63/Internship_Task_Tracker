<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'submission_note' => 'required|string|max:1000',

            'submission_file' => 'required|file|mimes:zip,pdf,doc,docx,jpg,jpeg,png|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'submission_note.required' => 'Submission note is required.',

            'submission_file.required' => 'Please upload a file.',

            'submission_file.mimes' => 'Allowed files: zip, pdf, doc, docx, jpg, jpeg, png.',

            'submission_file.max' => 'File size must not exceed 5MB.',
        ];
    }
}