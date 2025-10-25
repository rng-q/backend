<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
class Komentar extends Model
{
    use HasFactory;

    protected $table = 'komentar';

    protected $fillable = [
        'mahasiswa_id',
        'komentar',
        'tanggal',
    ];

    public $timestamps = false;

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    // Relasi ke analisis sentimen
    public function analisisSentimen()
    {
        return $this->hasOne(AnalisisSentimen::class, 'komentar_id');
    }

    
}
