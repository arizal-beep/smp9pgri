@extends('layouts.app-dashboard-layout')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-lg border-b-4 border-blue-500 lg:col-span-2">
            <h4 class="text-xl font-bold text-gray-800">Selamat Datang, {{ Auth::user()->name }} 👋</h4>
            <p class="text-sm text-gray-500 mt-2">Senang melihat Anda kembali di portal informasi sekolah.</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg border-b-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Jadwal Hari Ini</p>
                    <p class="text-3xl font-extrabold text-gray-800 mt-1">1</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-400 opacity-25" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" /></svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg border-b-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Pengumuman Baru</p>
                    <p class="text-3xl font-extrabold text-gray-800 mt-1">3</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-yellow-400 opacity-25" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5L6.67 10H13.5a.5.5 0 010 1H6.67l-1.536 2.45a1 1 0 001.334 1.334l2.45-1.536A1 1 0 0010 13.5V7z" clip-rule="evenodd" /></svg>
            </div>
        </div>
    </div>
    
    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-lg md:col-span-1 lg:col-span-2">
            <h4 class="text-lg font-bold text-gray-800">Agenda Hari Ini</h4>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full bg-gray-50 rounded-md overflow-hidden">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="py-2 px-4 text-left text-xs font-semibold text-gray-600">WAKTU</th>
                            <th class="py-2 px-4 text-left text-xs font-semibold text-gray-600">KEGIATAN</th>
                            <th class="py-2 px-4 text-left text-xs font-semibold text-gray-600">LOKASI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-200">
                            <td class="py-3 px-4 text-sm text-gray-800">07:00 - 08:30</td>
                            <td class="py-3 px-4 text-sm text-gray-800">Upacara Bendera</td>
                            <td class="py-3 px-4 text-sm text-gray-800">Lapangan Sekolah</td>
                        </tr>
                        <tr class="border-b border-gray-200">
                            <td class="py-3 px-4 text-sm text-gray-800">08:30 - 10:00</td>
                            <td class="py-3 px-4 text-sm text-gray-800">Pelajaran Matematika</td>
                            <td class="py-3 px-4 text-sm text-gray-800">Ruang Kelas A</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 text-sm text-gray-800">10:00 - 11:30</td>
                            <td class="py-3 px-4 text-sm text-gray-800">Pelajaran IPA</td>
                            <td class="py-3 px-4 text-sm text-gray-800">Lab IPA</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h4 class="text-lg font-bold text-gray-800">Pengumuman</h4>
            <div class="mt-4 space-y-4">
                <div class="p-4 bg-gray-50 rounded-md border border-gray-200">
                    <p class="text-sm font-semibold text-gray-800">Libur Nasional</p>
                    <p class="text-xs text-gray-500 mt-1">Pengumuman libur sekolah pada tanggal 17 Agustus.</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-md border border-gray-200">
                    <p class="text-sm font-semibold text-gray-800">Ujian Semester</p>
                    <p class="text-xs text-gray-500 mt-1">Jadwal ujian semester akan diumumkan minggu depan.</p>
                </div>
            </div>
        </div>
    </div>
@endsection