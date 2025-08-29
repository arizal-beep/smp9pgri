<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'gurus';
    protected $primaryKey = 'id'; // default id, kalau beda ubah sesuai DB kamu

    protected $fillable = [
        'nomor_induk',
        'nama',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'no_hp',
        'foto',
        // kalau nanti ada field email, tinggal tambahin disini
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];
}
