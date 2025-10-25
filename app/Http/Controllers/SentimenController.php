<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnalisisSentimen;
use App\Models\Komentar;

class SentimenController extends Controller
{
        // Endpoint untuk analisis komentar real-time
        public function analisis(Request $request)
    {
        $komentar_id = $request->input('komentar_id');
        $text = strtolower($request->input('teks', ''));

        if(!$komentar_id) {
            return response()->json(['status'=>false, 'message'=>'komentar_id tidak ada'], 400);
        }

        // Analisis dummy
        $kategori = 'netral';
        if(str_contains($text, 'bagus') || str_contains($text, 'hebat')) $kategori = 'positif';
        if(str_contains($text, 'buruk') || str_contains($text, 'jelek')) $kategori = 'negatif';

        // Simpan ke DB
        $analisis = AnalisisSentimen::updateOrCreate(
            ['komentar_id' => $komentar_id],
            ['kategori' => $kategori, 'skor' => null]
        );

        return response()->json([
            'status' => true,
            'hasil' => $kategori,
            'data' => $analisis
        ]);
    }

}
