<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MuridController extends Controller
{
    public function dashboard()
    {
        return view('murid.dashboard.home');
    }

    public function profile()
    {
        // Ambil murid yang login + kelas
        $murid = auth()->user()->murid()->with('kelas')->first();
        $kelas = Kelas::all(); // buat dropdown

        return view('murid.profile.profile', compact('murid', 'kelas'));
    }

    public function updateFoto(Request $request, $id)
    {
        $murid = Murid::findOrFail($id);

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $file = $request->file('foto');
            $filename = time().'_'.$file->getClientOriginalName();

            // Simpan di storage/app/public/uploads/foto_profile
            $file->storeAs('public/uploads/foto_profile', $filename);

            // Hapus foto lama
            if ($murid->foto && Storage::exists('public/uploads/foto_profile/'.$murid->foto)) {
                Storage::delete('public/uploads/foto_profile/'.$murid->foto);
            }

            $murid->foto = $filename;
            $murid->save();
        }

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui!');
    }

    public function updateProfile(Request $request)
    {
        $murid = auth()->user()->murid; // murid yang login

        $request->validate([
            'nis'           => 'required|string|max:50',
            'nama'          => 'required|string|max:255',
            'alamat'        => 'nullable|string',
            'no_hp'         => 'nullable|string',
            'kelas_id'      => 'nullable|exists:kelas,id',
        ]);

        $murid->update($request->only(['nis','nama','alamat','no_hp','kelas_id']));

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }
}
