<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PermohonanCutiRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Bisa tambahkan logic authorization di sini
    }

    public function rules()
    {
        return [
            'jenis_cuti_id' => 'required|exists:jenis_cuti,id',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alamat_cuti' => 'required|string|max:500',
            'no_telp_cuti' => 'required|string|max:20',
            'keperluan' => 'required|string|max:1000',
            'dokumen_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'jenis_cuti_id.required' => 'Jenis cuti harus dipilih.',
            'jenis_cuti_id.exists' => 'Jenis cuti tidak valid.',
            'tanggal_mulai.required' => 'Tanggal mulai harus diisi.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh kurang dari hari ini.',
            'tanggal_selesai.required' => 'Tanggal selesai harus diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
            'alamat_cuti.required' => 'Alamat selama cuti harus diisi.',
            'no_telp_cuti.required' => 'No. telepon selama cuti harus diisi.',
            'keperluan.required' => 'Keperluan/alasan cuti harus diisi.',
            'dokumen_pendukung.mimes' => 'Dokumen hanya boleh format PDF, JPG, JPEG, atau PNG.',
            'dokumen_pendukung.max' => 'Ukuran dokumen maksimal 2MB.',
        ];
    }
}
