<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    // 1. Mengisi kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'nama',
        'nim',
        'jurusan',
        'fakultas',
        'foto_profil',
    ];

    // 2. Accessor buat generate URL foto otomatis
    protected function fotoProfil(): Attribute
    {
        return Attribute::make(
            get: fn ($image) => url('/storage/foto_profil/' . $image),
        );
    }
}