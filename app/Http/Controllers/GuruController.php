<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $gurus = Guru::query()
            ->when($q, function ($builder) use ($q) {
                $builder->where(function ($w) use ($q) {
                    $w->where('nama', 'like', "%{$q}%")
                      ->orWhere('nomor_induk', 'like', "%{$q}%")
                      ->orWhere('alamat', 'like', "%{$q}%")
                      ->orWhere('no_hp', 'like', "%{$q}%");
                });
            })
            ->orderBy('nama')
            ->paginate(8)
            ->withQueryString();

        return view('home.guru', compact('gurus', 'q'));
    }
      public function dashboard()
    {
        return view('guru.dashboard.home');
    }
    public function profile()
    {
        $guru = auth()->user(); // guru yang login
        return view('guru.profile.profile', compact('guru'));
    }

    
    public function updateProfile(Request $request)
    {
        $guru = auth()->user(); // user yang login

        $request->validate([
            'nomor_induk'   => 'required',
            'nama'          => 'required|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|string',
            'alamat'        => 'nullable|string',
            'no_hp'         => 'nullable|string',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'nomor_induk', 'nama', 'tanggal_lahir',
            'jenis_kelamin', 'alamat', 'no_hp'
        ]);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoName = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('public/uploads/foto_profile'), $fotoName);
            $data['foto'] = $fotoName;
        }

        $guru->update($data);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }
    public function update(Request $request, $id)
{
    $guru = Guru::findOrFail($id);

    if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
        $file = $request->file('foto');
        $filename = time().'_'.$file->getClientOriginalName();

        // Simpan di storage/app/public/uploads/foto_profile
        $file->storeAs('public/uploads/foto_profile', $filename);

        // Hapus foto lama
        if ($guru->foto && \Storage::exists('public/uploads/foto_profile/'.$guru->foto)) {
            \Storage::delete('public/uploads/foto_profile/'.$guru->foto);
        }

        $guru->foto = $filename;
        $guru->save(); // Simpan ke database
    } else {
        return redirect()->back()->with('error', 'File tidak valid atau tidak dipilih.');
    }

    return redirect()->back()->with('success', 'Foto profil berhasil diperbarui!');
}


}