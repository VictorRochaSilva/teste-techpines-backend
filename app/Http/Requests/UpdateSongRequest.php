<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSongRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Only authenticated users can update songs
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $songId = $this->route('song');
        
        return [
            'title' => 'sometimes|string|max:255',
            'youtube_id' => [
                'sometimes',
                'string',
                Rule::unique('songs', 'youtube_id')->ignore($songId)
            ],
            'views' => 'sometimes|integer|min:0',
            'thumbnail' => 'sometimes|url',
            'status' => 'sometimes|in:pending,approved,rejected',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.max' => 'O título não pode ter mais de 255 caracteres.',
            'youtube_id.unique' => 'Esta música já foi cadastrada.',
            'views.integer' => 'O número de visualizações deve ser um número inteiro.',
            'views.min' => 'O número de visualizações deve ser maior ou igual a zero.',
            'thumbnail.url' => 'A thumbnail deve ser uma URL válida.',
            'status.in' => 'O status deve ser: pending, approved ou rejected.',
        ];
    }
}
