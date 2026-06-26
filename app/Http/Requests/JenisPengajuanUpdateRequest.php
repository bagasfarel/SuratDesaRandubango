<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class JenisPengajuanUpdateRequest extends FormRequest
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
            'kode' => [
                'required',
                Rule::unique('jenis_pengajuans', 'kode')->ignore(
                    $this->jenisPengajuan
                ),
                'max:10',
                'string',
            ],
            'nama_pengajuan' => ['required', 'max:100', 'string'],
            'persyaratan' => ['required', 'max:255', 'string'],
        ];
    }
}
