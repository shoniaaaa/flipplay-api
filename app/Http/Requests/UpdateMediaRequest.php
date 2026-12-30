<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mediaId = $this->route('medium') ?? $this->route('media');

        return [
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('media', 'title')->ignore($mediaId),
            ],
            'type' => 'sometimes|required|string',
            'genre' => 'nullable|string',
            'synopsis' => 'nullable|string',
            'cover_url' => 'nullable|url',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'release_year' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.unique' => 'Judul media sudah digunakan. Silakan gunakan judul lain.',
            'title.string' => 'Judul media harus berupa teks.',
            'title.max' => 'Judul media maksimal 255 karakter.',
            'cover_image.image' => 'File thumbnail harus berupa gambar.',
            'cover_image.mimes' => 'Thumbnail hanya boleh JPG, JPEG, atau PNG.',
            'cover_image.max' => 'Ukuran thumbnail maksimal 2 MB.',
        ];
    }
}
