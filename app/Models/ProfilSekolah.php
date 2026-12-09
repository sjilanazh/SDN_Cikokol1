<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilSekolah extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_sekolah',
        'npsn',
        'akreditasi',
        'kepala_sekolah',
        'deskripsi',
        'visi',
        'misi',
        'alamat',
        'telepon',
        'email',
        'logo',
    ];
}
