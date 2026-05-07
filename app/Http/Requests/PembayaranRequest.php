<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PembayaranRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'hutang_id' => 'required|exists:hutangs,id',
            'tgl_bayar' => 'required|date',
            'nominal' => 'required|numeric|min:1',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'hutang_id.required' => 'ID Hutang wajib diisi.',
            'hutang_id.exists' => 'ID Hutang tidak valid.',
            'tgl_bayar.required' => 'Tanggal bayar wajib diisi.',
            'tgl_bayar.date' => 'Format tanggal bayar tidak valid.',
            'nominal.required' => 'Nominal pembayaran wajib diisi.',
            'nominal.numeric' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal minimal Rp 1.',
        ];
    }
}
