<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = \App\Models\Pegawai::all();
        return \view('admin.pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        $opd = \App\Models\Opd::all();
        $unitKerja = \App\Models\UnitKerja::all();
        $pegawai = \App\Models\Pegawai::where('is_active', true)->get();
        
        return \view('admin.pegawai.create', compact('opd', 'unitKerja', 'pegawai'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:pegawai|max:18',
            'nama' => 'required|max:150',
            'jenis_kelamin' => 'required|in:L,P',
            'jenis_kepegawaian' => 'required|in:PNS,PPPK',
            'email' => 'nullable|email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:super-admin,admin,pejabat,atasan,pegawai',
        ]);
        
        $data = $request->except(['password_confirmation', 'role']);
        if ($request->password) {
            $data['password'] = bcrypt($request->password);
        }
        
        $pegawai = \App\Models\Pegawai::create($data);
        
        // Assign role
        if ($request->role) {
            $pegawai->assignRole($request->role);
        }
        
        return \redirect()->route('admin.pegawai.index')->with('status', 'Pegawai berhasil ditambahkan dengan role: ' . $request->role);
    }

    public function edit($nip)
    {
        $pegawai = \App\Models\Pegawai::where('nip', $nip)->firstOrFail();
        $opd = \App\Models\Opd::all();
        $unitKerja = \App\Models\UnitKerja::all();
        $allPegawai = \App\Models\Pegawai::where('is_active', true)->where('nip', '!=', $nip)->get();
        
        return \view('admin.pegawai.edit', compact('pegawai', 'opd', 'unitKerja', 'allPegawai'));
    }

    public function update(Request $request, $nip)
    {
        $pegawai = \App\Models\Pegawai::where('nip', $nip)->firstOrFail();
        $request->validate([
            'nama' => 'required|max:150',
            'jenis_kelamin' => 'required|in:L,P',
            'jenis_kepegawaian' => 'required|in:PNS,PPPK',
            'email' => 'nullable|email',
            'password' => 'nullable|min:8|confirmed',
            'role' => 'required|in:super-admin,admin,pejabat,atasan,pegawai',
        ]);
        
        $data = $request->except(['password', 'password_confirmation', 'nip', 'role']);
        if ($request->password) {
            $data['password'] = bcrypt($request->password);
        }
        
        $pegawai->update($data);
        
        // Sync role - remove old roles and assign new one
        if ($request->role) {
            $pegawai->syncRoles([$request->role]);
        }
        
        return \redirect()->route('admin.pegawai.index')->with('status', 'Pegawai berhasil diperbarui dengan role: ' . $request->role);
    }

    public function destroy($nip)
    {
        $pegawai = \App\Models\Pegawai::where('nip', $nip)->firstOrFail();
        $pegawai->delete();
        return \redirect()->route('admin.pegawai.index')->with('status', 'Pegawai berhasil dihapus.');
    }
}
