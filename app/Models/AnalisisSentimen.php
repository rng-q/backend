<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnalisisSentimen extends Model
{
    use HasFactory;

    protected $table = 'analisis_sentimen';

    protected $fillable = [
        'komentar_id',
        'kategori',
        'skor',
    ];

    public $timestamps = false;

    // Relasi ke komentar
    public function komentar()
    {
        return $this->belongsTo(Komentar::class, 'komentar_id');
    }
}
