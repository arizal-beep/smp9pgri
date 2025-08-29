<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = strtolower($request->input('query'));

        if (str_contains($query, 'about us') || str_contains($query, 'tentang')) {
            return redirect()->route('aboutus');
        } elseif (str_contains($query, 'struktur')) {
            return redirect()->route('struktur');
        } elseif (str_contains($query, 'ekstra') || str_contains($query, 'ekstrakulikuler')) {
            return redirect()->route('ekstrakulikuler');
        } elseif (str_contains($query, 'berita') || str_contains($query, 'berita')) {
            return redirect()->route('berita');
        }

        // Jika tidak ada kata kunci yang cocok, kembali ke halaman utama
        return redirect()->route('welcome')->with('error', 'Halaman tidak ditemukan.');
    }
}