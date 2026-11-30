<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
{
    /**
     * Otorisasi sudah dijaga oleh middleware 'admin' pada route.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi.
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string', 'min:10', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // maksimal 2 MB
            'remove_image' => ['nullable', 'boolean'],
            'video_url' => [
                'nullable',
                'string',
                'max:255',
                'regex:~^https?://(www\.)?(youtube\.com/(watch\?v=|embed/|shorts/)|youtu\.be/)[A-Za-z0-9_-]{11}~',
            ],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ];
    }

    /**
     * Pesan error khusus.
     */
    public function messages(): array
    {
        return [
            'content.min' => 'Isi pengumuman minimal 10 karakter.',
            'image.image' => 'Berkas yang diunggah harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'video_url.regex' => 'Tautan video harus berupa tautan YouTube yang valid.',
        ];
    }
}
