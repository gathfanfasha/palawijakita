<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StokKeluarRequest extends FormRequest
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
            'barang_id' => 'required|exists:barangs,id',
            'bobot_keluar' => 'required|numeric|min:0.01',
            'total_harga' => 'required|numeric|min:0',
            'nota_penerimaan' => 'required|image|max:2048',
            'catatan' => 'nullable|string',
            'foto_bukti' => 'required|image|max:2048',
        ];
    }
}
