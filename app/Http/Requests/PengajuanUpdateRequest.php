<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengajuanUpdateRequest extends FormRequest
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
            'jenis_pengajuan_id' => ['required', 'exists:jenis_pengajuans,id'],
            'keperluan' => ['required', 'max:255', 'string'],
            'data' => ['image', 'max:1024', 'required'],
        ];
    }
}
