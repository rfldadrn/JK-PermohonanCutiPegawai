<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApprovalRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'catatan' => 'nullable|string|max:500',
            'alasan_penolakan' => 'required_if:action,reject|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'alasan_penolakan.required_if' => 'Alasan penolakan harus diisi jika menolak permohonan.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
            'alasan_penolakan.max' => 'Alasan penolakan maksimal 500 karakter.',
        ];
    }
}
