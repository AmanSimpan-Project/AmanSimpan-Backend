<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserManagementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Pencarian
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],

            // Filter role
            'role' => [
                'sometimes',
                'nullable',
                Rule::in(['user', 'admin']),
            ],

            // Filter status
            'status' => [
                'sometimes',
                'nullable',
                Rule::in(['active', 'blocked']),
            ],

            // Filter tanggal bergabung
            'date_from' => [
                'sometimes',
                'nullable',
                'date',
            ],

            'date_to' => [
                'sometimes',
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],

            // Perubahan status akun
            'new_status' => [
                'sometimes',
                'required',
                Rule::in(['active', 'blocked']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'search.string' => 'Pencarian harus berupa teks.',
            'search.max' => 'Pencarian maksimal 100 karakter.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'status.in' => 'Status yang dipilih tidak valid.',
            'date_from.date' => 'Tanggal awal tidak valid.',
            'date_to.date' => 'Tanggal akhir tidak valid.',
            'date_to.after_or_equal' => 'Tanggal akhir harus setelah atau sama dengan tanggal awal.',
            'new_status.required' => 'Status baru wajib diisi.',
            'new_status.in' => 'Status akun hanya boleh active atau blocked.',
        ];
    }
}
