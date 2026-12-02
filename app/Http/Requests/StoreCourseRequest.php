<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code'        => 'required|string|unique:courses,code|max:20',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            // ✅ PENTING: pakai nama kolom database yang benar
            'fee'         => 'required|numeric|min:0',
            'quota'       => 'required|integer|min:1',
            'start_date'  => 'required|date',
            'status'      => 'required|in:Open,Closed,Draft,Active',
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'Kode kursus sudah digunakan.',
            'fee.required' => 'Biaya wajib diisi.',
            'fee.numeric' => 'Biaya harus berupa angka.',
            'quota.required' => 'Kuota wajib diisi.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
        ];
    }
}