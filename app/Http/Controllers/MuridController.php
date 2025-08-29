<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\Kelas;
use Illuminate\Http\Request;

class MuridController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $murids = Murid::with('kelas') // ambil relasi kelas
            ->when($q, function ($builder) use ($q) {
                $builder->where(function ($w) use ($q) {
                    $w->where('nama', 'like', "%{$q}%")
                      ->orWhere('nis', 'like', "%{$q}%")
                      ->orWhere('alamat', 'like', "%{$q}%")
                      ->orWhere('no_hp', 'like', "%{$q}%");
                });
            })
            ->orderBy('nama')
            ->paginate(8)
            ->withQueryString();

        return view('home.murid', compact('murids', 'q'));
    }

    public function dashboard()
    {
        return view('murid.dashboard.home');
    }

    public function profile()
    {
        $murid = auth()->user()->load('kelas'); // murid login + relasi kelas
        $kelas = Kelas::all(); // buat pilihan dropdown update kelas
        return view('murid.profile.profile', compact('murid', 'kelas'));
    }

    public function updateProfile(Request $request)
    {
        $murid = auth()->user(); // murid yang login

        $request->validate([
            'nis'           => 'required',
            'nama'          => 'required|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|string',
            'alamat'        => 'nullable|string',
            'no_hp'         => 'nullable|string',
            'kelas_id'      => 'nullable|exists:kelas,id',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'nis', 'nama', 'tanggal_lahir',
            'jenis_kelamin', 'alamat', 'no_hp', 'kelas_id'
        ]);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoName = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/foto_profile'), $fotoName);
            $data['foto'] = $fotoName;
        }

        $murid->update($data);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function update(Request $request, $id)
    {
        $murid = Murid::findOrFail($id);

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $file = $request->file('foto');
            $filename = time().'_'.$file->getClientOriginalName();

            // Simpan di storage/app/public/uploads/foto_profile
            $file->storeAs('public/uploads/foto_profile', $filename);

            // Hapus foto lama
            if ($murid->foto && \Storage::exists('public/uploads/foto_profile/'.$murid->foto)) {
                \Storage::delete('public/uploads/foto_profile/'.$murid->foto);
            }

            $murid->foto = $filename;
            $murid->save();
        } else {
            return redirect()->back()->with('error', 'File tidak valid atau tidak dipilih.');
        }

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui!');
    }
}
