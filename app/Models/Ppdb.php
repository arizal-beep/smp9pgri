<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ppdb extends Model
{
    protected $table = 'ppdb';
    protected $fillable = [
        'nama', 'email_murid', 'nisn', 'asal_sekolah', 'tempat_lahir', 'tgl_lahir',
        'jk', 'agama', 'alamat', 'nama_ayah', 'pekerjaan_ayah', 'nama_ibu', 'pekerjaan_ibu',
        'no_hp', 'email_ortu', 'foto', 'rapor'
    ];
}
