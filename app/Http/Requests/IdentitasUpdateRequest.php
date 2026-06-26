<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class IdentitasUpdateRequest extends FormRequest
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
            'nik' => [
                'required',
                Rule::unique('identitas', 'nik')->ignore($this->identitas),
                'max:16',
                'string',
            ],
            'gender' => ['required', 'in:male,female,other'],
            'nama' => ['required', 'max:100', 'string'],
            'agama' => ['required', 'max:255', 'string'],
            'pekerjaan' => ['required', 'max:255', 'string'],
            'tempat_lahir' => ['required', 'max:50', 'string'],
            'tanggal_lahir' => ['required', 'date'],
            'kewarganegaraan' => ['required', 'in:WNI,WNA'],
            'status' => ['required', 'in:belum kawin,kawin'],
            'alamat' => ['required', 'max:255', 'string'],
        ];
    }
}
