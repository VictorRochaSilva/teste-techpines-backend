<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateSongRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Only authenticated users can create songs
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'youtube_id' => 'required|string|unique:songs,youtube_id',
            'views' => 'required|integer|min:0',
            'thumbnail' => 'required|url',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'O título é obrigatório.',
            'title.max' => 'O título não pode ter mais de 255 caracteres.',
            'youtube_id.required' => 'O ID do YouTube é obrigatório.',
            'youtube_id.unique' => 'Esta música já foi cadastrada.',
            'views.required' => 'O número de visualizações é obrigatório.',
            'views.integer' => 'O número de visualizações deve ser um número inteiro.',
            'views.min' => 'O número de visualizações deve ser maior ou igual a zero.',
            'thumbnail.required' => 'A thumbnail é obrigatória.',
            'thumbnail.url' => 'A thumbnail deve ser uma URL válida.',
        ];
    }
}
