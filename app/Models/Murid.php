<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    use HasFactory;

    // Nama tabel (default: 'murids')
    protected $table = 'murids';

    // Kolom yang bisa diisi (mass assignment)
    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'email',
        'alamat',
        'telepon',
        'tanggal_lahir',
        'jenis_kelamin'
    ];
}

