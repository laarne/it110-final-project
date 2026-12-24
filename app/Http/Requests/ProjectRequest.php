<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Checks the form data for both adding and editing a project.
 */
class ProjectRequest extends FormRequest
{
    /**
     * Only the owner may send this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('manage-projects') ?? false;
    }

    /**
     * If any rule fails, Laravel returns 422 and the controller never runs.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:2000'],
            'category' => ['required', Rule::in(Project::CATEGORIES)],
            'project_url' => ['nullable', 'string', 'max:255', 'url:http,https'],
        ];
    }

    /**
     * Friendlier names used inside the error messages.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['project_url' => 'project link'];
    }
}
