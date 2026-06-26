<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuratUpdateRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'pengajuan_id' => ['required', 'exists:pengajuans,id'],
            'keperluan' => ['nullable', 'max:255', 'string'],
            'nama_usaha' => ['nullable', 'max:255', 'string'],
            'rincian' => ['nullable', 'max:255', 'string'],
            'keterangan' => ['nullable', 'max:255', 'string'],
            'nama_pejabat' => ['nullable', 'max:255', 'string'],
            'jabatan' => ['nullable', 'max:255', 'string'],
            'status' => ['nullable', 'in:menunggu,disetujui,ditolak'],
            'no_kk' => ['nullable', 'max:255', 'string'],
            'kepala_keluarga' => ['nullable', 'max:255', 'string'],
            'tanggungan' => ['nullable', 'array'],

            'tanggungan.*.nik' => ['nullable', 'string'],
            'tanggungan.*.nama' => ['nullable', 'string'],
            'tanggungan.*.gender' => ['nullable', 'string'],
            'tanggungan.*.shdk' => ['nullable', 'string'],
            'tanggungan.*.ttl' => ['nullable', 'string'],
        ];
    }
}
