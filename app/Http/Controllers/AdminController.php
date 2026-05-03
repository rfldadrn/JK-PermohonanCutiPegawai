<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisCuti;
use App\Models\CutiQuotaSetting;
use App\Models\HariLibur;

class AdminController extends Controller
{
    // Jenis Cuti Management
    public function jenisCutiIndex()
    {
        $jenisCuti = JenisCuti::all();
        return view('admin.jenis-cuti.index', compact('jenisCuti'));
    }

    public function jenisCutiCreate()
    {
        return view('admin.jenis-cuti.create');
    }

    public function jenisCutiStore(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:jenis_cuti',
            'nama' => 'required',
        ]);
        JenisCuti::create($request->all());
        return redirect()->route('admin.jenis-cuti.index')->with('status', 'Jenis cuti berhasil ditambahkan.');
    }

    public function jenisCutiEdit($id)
    {
        $jenisCuti = JenisCuti::findOrFail($id);
        return view('admin.jenis-cuti.edit', compact('jenisCuti'));
    }

    public function jenisCutiUpdate(Request $request, $id)
    {
        $jenisCuti = JenisCuti::findOrFail($id);
        $request->validate(['nama' => 'required']);
        $jenisCuti->update($request->all());
        return redirect()->route('admin.jenis-cuti.index')->with('status', 'Jenis cuti berhasil diupdate.');
    }

    public function jenisCutiDestroy($id)
    {
        JenisCuti::findOrFail($id)->delete();
        return redirect()->route('admin.jenis-cuti.index')->with('status', 'Jenis cuti berhasil dihapus.');
    }

    // Quota Setting Management
    public function quotaIndex()
    {
        $quota = CutiQuotaSetting::all();
        return view('admin.quota-cuti.index', compact('quota'));
    }

    public function quotaCreate()
    {
        $jenisCuti = JenisCuti::all();
        return view('admin.quota-cuti.create', compact('jenisCuti'));
    }

    public function quotaStore(Request $request)
    {
        CutiQuotaSetting::create($request->all());
        return redirect()->route('admin.quota-cuti.index')->with('status', 'Quota berhasil ditambahkan.');
    }

    public function quotaEdit($id)
    {
        $quota = CutiQuotaSetting::findOrFail($id);
        $jenisCuti = JenisCuti::all();
        return view('admin.quota-cuti.edit', compact('quota', 'jenisCuti'));
    }

    public function quotaUpdate(Request $request, $id)
    {
        $quota = CutiQuotaSetting::findOrFail($id);
        $quota->update($request->all());
        return redirect()->route('admin.quota-cuti.index')->with('status', 'Quota berhasil diupdate.');
    }

    public function quotaDestroy($id)
    {
        CutiQuotaSetting::findOrFail($id)->delete();
        return redirect()->route('admin.quota-cuti.index')->with('status', 'Quota berhasil dihapus.');
    }

    // Hari Libur Management
    public function hariLiburIndex()
    {
        $hariLibur = HariLibur::orderBy('tanggal', 'desc')->get();
        return view('admin.hari-libur.index', compact('hariLibur'));
    }

    public function hariLiburCreate()
    {
        return view('admin.hari-libur.create');
    }

    public function hariLiburStore(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama' => 'required',
        ]);
        HariLibur::create($request->all());
        return redirect()->route('admin.hari-libur.index')->with('status', 'Hari libur berhasil ditambahkan.');
    }

    public function hariLiburEdit($id)
    {
        $hariLibur = HariLibur::findOrFail($id);
        return view('admin.hari-libur.edit', compact('hariLibur'));
    }

    public function hariLiburUpdate(Request $request, $id)
    {
        $hariLibur = HariLibur::findOrFail($id);
        $request->validate([
            'tanggal' => 'required|date',
            'nama' => 'required',
        ]);
        $hariLibur->update($request->all());
        return redirect()->route('admin.hari-libur.index')->with('status', 'Hari libur berhasil diupdate.');
    }

    public function hariLiburDestroy($id)
    {
        HariLibur::findOrFail($id)->delete();
        return redirect()->route('admin.hari-libur.index')->with('status', 'Hari libur berhasil dihapus.');
    }
}
