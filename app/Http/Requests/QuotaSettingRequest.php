<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuotaSettingRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'tahun' => 'required|integer|min:2000|max:2100',
            'jenis_cuti_kode' => 'required|exists:jenis_cuti,kode',
            'quota' => 'required|integer|min:0',
            'jenis_kepegawaian' => 'nullable|in:PNS,PPPK,Kontrak',
            'jabatan' => 'nullable|string|max:100',
            'is_default' => 'required|boolean',
        ];
    }

    public function messages()
    {
        return [
            'tahun.required' => 'Tahun harus diisi.',
            'tahun.min' => 'Tahun minimal 2000.',
            'tahun.max' => 'Tahun maksimal 2100.',
            'jenis_cuti_kode.required' => 'Jenis cuti harus dipilih.',
            'jenis_cuti_kode.exists' => 'Jenis cuti tidak valid.',
            'quota.required' => 'Quota harus diisi.',
            'quota.min' => 'Quota minimal 0.',
            'jenis_kepegawaian.in' => 'Jenis kepegawaian tidak valid.',
            'is_default.required' => 'Field default harus dipilih.',
        ];
    }
}
