<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JenisCutiRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $jenisCutiId = $this->route('id');
        
        return [
            'kode' => 'required|string|max:10|unique:jenis_cuti,kode,' . $jenisCutiId,
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:500',
            'max_hari' => 'nullable|integer|min:1',
            'memotong_cuti' => 'required|boolean',
            'perlu_persetujuan_atasan' => 'required|boolean',
            'perlu_persetujuan_pejabat' => 'required|boolean',
        ];
    }

    public function messages()
    {
        return [
            'kode.required' => 'Kode jenis cuti harus diisi.',
            'kode.unique' => 'Kode jenis cuti sudah ada.',
            'nama.required' => 'Nama jenis cuti harus diisi.',
            'max_hari.min' => 'Maksimal hari minimal 1.',
            'memotong_cuti.required' => 'Field memotong cuti harus dipilih.',
            'perlu_persetujuan_atasan.required' => 'Field persetujuan atasan harus dipilih.',
            'perlu_persetujuan_pejabat.required' => 'Field persetujuan pejabat harus dipilih.',
        ];
    }
}
