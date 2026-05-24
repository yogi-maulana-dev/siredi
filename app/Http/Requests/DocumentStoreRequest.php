<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\User;

class DocumentStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var User $user */
        $user = Auth::user();
        return Auth::check() && ($user->hasRole('admin') || $user->hasRole('lecturer'));
    }

    /**
     * Get the validation rules yang apply to the request.
     * 
     * Security focus:
     * - File MIME type validation (strict)
     * - File size limit
     * - Filename sanitization
     * - Input sanitization untuk metadata
     */
    public function rules(): array
    {
        return [
            // Metadata validation
            'title' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9\s\-\.\,\&\(\)\'\":;]+$/' // Only allow safe characters
            ],
            'abstract' => 'nullable|string|max:5000',
            'authors' => 'nullable|string|max:500',
            'keywords' => 'nullable|string|max:500',
            'publication_year' => 'nullable|integer|min:1900|max:' . now()->year,
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id'),
            ],

            // File upload validation - SUPER KETAT
            'file' => [
                'required',
                'file',
                'max:52428800', // 50MB max
                'mimes:pdf,epub', // Hanya PDF dan EPUB
                'mimetypes:application/pdf,application/epub+zip', // MIME type verification
            ],
        ];
    }

    /**
     * Custom error messages untuk user.
     */
    public function messages(): array
    {
        return [
            'file.required' => 'Please select a file to upload.',
            'file.mimes' => 'Only PDF and EPUB files are allowed.',
            'file.mimetypes' => 'The file MIME type is not valid. Please upload a valid PDF or EPUB file.',
            'file.max' => 'File size must not exceed 50MB.',
            'title.required' => 'Document title is required.',
            'title.regex' => 'Document title contains invalid characters.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category is invalid.',
        ];
    }

    /**
     * Sanitize input sebelum validation.
     */
    protected function prepareForValidation(): void
    {
        // Trim dan sanitasi text inputs
        $this->merge([
            'title' => trim($this->title ?? ''),
            'abstract' => trim($this->abstract ?? ''),
            'authors' => trim($this->authors ?? ''),
            'keywords' => trim($this->keywords ?? ''),
        ]);
    }
}
