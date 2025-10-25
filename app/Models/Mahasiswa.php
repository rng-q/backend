<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa'; // sesuaikan nama tabel
    protected $fillable = ['nim', 'nama', 'prodi', 'password'];
    const UPDATED_AT = null;

    public function komentar()
    {
        return $this->hasMany(Komentar::class, 'mahasiswa_id');
    }

}
