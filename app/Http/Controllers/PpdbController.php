<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ppdb;

class PpdbController extends Controller
{   
    public function index()
    {
    $pendaftar = \App\Models\Ppdb::latest()->get();
    return view('admin.ppdb.index', compact('pendaftar'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email_murid' => 'required|email',
            'nisn' => 'required|unique:ppdb,nisn',
            'asal_sekolah' => 'required',
            'tempat_lahir' => 'required',
            'tgl_lahir' => 'required|date',
            'jk' => 'required',
            'agama' => 'required',
            'alamat' => 'required',
            'nama_ayah' => 'required',
            'pekerjaan_ayah' => 'required',
            'nama_ibu' => 'required',
            'pekerjaan_ibu' => 'required',
            'no_hp' => 'required',
            'email_ortu' => 'required|email',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:1024',
            'rapor' => 'required|mimes:pdf|max:2048'
        ]);

        // Upload Foto
        if ($request->hasFile('foto')) {
            $fotoName = time() . '_foto.' . $request->foto->extension();
            $request->foto->move(public_path('uploads/foto_ppdb'), $fotoName);
            $validated['foto'] = $fotoName;
        }

        // Upload Rapor
        if ($request->hasFile('rapor')) {
            $raporName = time() . '_rapor.' . $request->rapor->extension();
            $request->rapor->move(public_path('uploads/rapor_ppdb'), $raporName);
            $validated['rapor'] = $raporName;
        }

        Ppdb::create($validated);

        return redirect('/ppdb/daftar')->with('success', 'Pendaftaran berhasil dikirim!');
    }
}
