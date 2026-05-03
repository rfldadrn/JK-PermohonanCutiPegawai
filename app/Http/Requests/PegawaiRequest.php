<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PegawaiRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $pegawaiId = $this->route('pegawai');
        
        return [
            'nip' => 'required|string|max:18|unique:pegawai,nip,' . $pegawaiId,
            'nama_depan' => 'required|string|max:100',
            'nama_belakang' => 'nullable|string|max:100',
            'email' => 'required|email|unique:pegawai,email,' . $pegawaiId,
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'jenis_kepegawaian' => 'required|in:PNS,PPPK,Kontrak',
            'jabatan' => 'nullable|string|max:100',
            'golongan' => 'nullable|string|max:10',
            'opd_id' => 'required|exists:opd,id',
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'atasan_id' => 'nullable|exists:pegawai,id',
            'pejabat_berwenang_id' => 'nullable|exists:pegawai,id',
            'password' => $this->isMethod('post') ? 'required|min:8' : 'nullable|min:8',
        ];
    }

    public function messages()
    {
        return [
            'nip.required' => 'NIP harus diisi.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'nama_depan.required' => 'Nama depan harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'jenis_kelamin.required' => 'Jenis kelamin harus dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin tidak valid.',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi.',
            'jenis_kepegawaian.required' => 'Jenis kepegawaian harus dipilih.',
            'opd_id.required' => 'OPD harus dipilih.',
            'unit_kerja_id.required' => 'Unit kerja harus dipilih.',
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ];
    }
}
