<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isAdmin = $this->user()?->role === 'admin';

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'photo' => ['nullable', 'image', 'max:2048'],
            'nim' => [$isAdmin ? 'nullable' : 'required', 'string', 'max:100'],
            'jenjang' => [$isAdmin ? 'nullable' : 'required', 'in:SMK,D3,D4,S1'],
            'jurusan' => [$isAdmin ? 'nullable' : 'required', 'string', 'max:255'],
            'semester' => ['nullable', 'integer', 'min:1', 'max:20'],
            'asal_kampus' => [$isAdmin ? 'nullable' : 'required', 'string', 'max:255'],
            'phone' => [$isAdmin ? 'nullable' : 'required', 'string', 'max:50'],
            'divisi_magang' => [$isAdmin ? 'nullable' : 'required', 'string', 'max:255'],
        ];
    }
}
