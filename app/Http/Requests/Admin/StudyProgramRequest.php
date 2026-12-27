<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (blank($this->input('slug')) && filled($this->input('name'))) {
            $this->merge(['slug' => Str::slug((string) $this->input('name'))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $program = $this->route('studyProgram');
        $ignoreId = $program instanceof StudyProgram ? $program->getKey() : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('study_programs', 'slug')->ignore($ignoreId)],
            'degree' => ['required', 'string', 'max:20'],
            'description' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama program studi',
            'slug' => 'slug',
            'degree' => 'jenjang',
            'description' => 'deskripsi',
            'icon' => 'ikon',
            'accreditation' => 'akreditasi',
            'sort_order' => 'urutan',
        ];
    }
}
