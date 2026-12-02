<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('courses', 'code')->ignore($course),
            ],
            'name'        => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'fee'         => ['required', 'integer', 'min:0'],
            'quota'       => ['required', 'integer', 'between:1,500'],
            'start_date'  => ['required', 'date'],
            // ✅ PERBAIKAN: PascalCase + tambahkan 'Active'
            'status'      => ['required', 'in:Open,Closed,Draft,Active'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required'   => 'Kode course wajib diisi.',
            'code.unique'     => 'Kode course sudah digunakan.',
            'name.required'   => 'Nama course wajib diisi.',
            'name.min'        => 'Nama course minimal 3 karakter.',
            'fee.required'    => 'Biaya wajib diisi.',
            'fee.integer'     => 'Biaya harus berupa angka bulat.',
            'fee.min'         => 'Biaya tidak boleh negatif.',
            'quota.required'  => 'Kuota wajib diisi.',
            'quota.between'   => 'Kuota harus antara 1 sampai 500.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date'     => 'Format tanggal tidak valid.',
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status harus Open, Closed, Draft, atau Active.',
        ];
    }
}