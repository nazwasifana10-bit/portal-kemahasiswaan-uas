<?php

namespace App\Http\Requests\Admin;

use App\Models\ClubEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ClubEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (blank($this->input('slug')) && filled($this->input('title'))) {
            $this->merge(['slug' => Str::slug((string) $this->input('title'))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $event = $this->route('clubEvent');
        $ignoreId = $event instanceof ClubEvent ? $event->getKey() : null;

        return [
            'club_id' => ['required', 'integer', 'exists:clubs,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('club_events', 'slug')->ignore($ignoreId)],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'club_id' => 'UKM',
            'title' => 'nama kegiatan',
            'slug' => 'slug',
            'description' => 'deskripsi',
            'location' => 'lokasi',
            'starts_at' => 'waktu mulai',
            'ends_at' => 'waktu selesai',
        ];
    }
}
