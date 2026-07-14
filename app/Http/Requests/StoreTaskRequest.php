<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'project_id' => ['required', 'exists:projects,id'],
            'assigned_to' => ['required', 'exists:users,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'attachment' => ['nullable', 'file', 'mimes:pdf', 'min:100', 'max:500'], // 100KB - 500KB
            'deadline' => ['required', 'date', 'after_or_equal:today'],
            'completed' => ['nullable', 'boolean'],
            'metadata' => ['nullable', 'array'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'project_id.required' => 'Project is required',
            'project_id.exists' => 'Selected project does not exist',
            'assigned_to.required' => 'Assigned user is required',
            'assigned_to.exists' => 'Selected user does not exist',
            'title.required' => 'Task title is required',
            'title.max' => 'Task title must not exceed 150 characters',
            'attachment.mimes' => 'Attachment must be a PDF file',
            'attachment.min' => 'Attachment size must be at least 100 KB',
            'attachment.max' => 'Attachment size must not exceed 500 KB',
            'deadline.required' => 'Deadline is required',
            'deadline.after_or_equal' => 'Deadline must be today or in the future',
        ];
    }
}
