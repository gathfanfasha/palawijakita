<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StokMasukRequest extends FormRequest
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
            'petani_id' => 'required|exists:petanis,id',
            'barang_id' => 'required|exists:barangs,id',
            'qty_awal' => 'required|integer|min:1',
            'bobot_awal' => 'required|numeric|min:0.01',
            'status_bayar' => 'required|in:lunas,hutang',
            'foto_bukti' => 'required|image|max:2048',
            'tanggal_kadaluarsa' => 'nullable|date',
            'total_tagihan' => 'required_if:status_bayar,hutang|nullable|numeric|min:0',
            'jatuh_tempo' => 'required_if:status_bayar,hutang|nullable|date',
            'total_bayar' => 'required_if:status_bayar,lunas|nullable|numeric|min:0',
            'nota_bayar' => 'required_if:status_bayar,lunas|nullable|image|max:2048',
        ];
    }
}
