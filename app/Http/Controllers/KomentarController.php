<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Komentar;
use App\Models\AnalisisSentimen;

class KomentarController extends Controller
{
    /**
     * Mahasiswa menambah komentar baru

     * (otomatis dianalisis sentimennya)
     */
    

        protected $appends = ['created_at'];

        public function store(Request $request)
    {
        $data = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswa,id',
            'komentar' => 'required|string|max:255',
        ]);

        // Simpan komentar
        $komentar = Komentar::create([
            'mahasiswa_id' => $data['mahasiswa_id'],
            'komentar' => $data['komentar'],
            'tanggal' => now(),
        ]);

        // Analisis sentimen otomatis
        $analisis = $this->analisisSentimenDenganSkor($komentar->komentar);

        // Simpan hasil analisis ke tabel analisis_sentimen
        $komentar->analisisSentimen()->create([
            'kategori' => ucfirst(strtolower($analisis['kategori'])),
            'skor' => $analisis['skor'],
        ]);

        // Load relasi mahasiswa dan analisis
        $komentar->load(['mahasiswa', 'analisisSentimen']);

        return response()->json([
            'status' => true,
            'message' => 'Komentar berhasil disimpan dan dianalisis',
            'data' => $komentar,
        ]);
    }


    /**
     * Admin melihat semua komentar (lengkap dengan analisis & mahasiswa)
     */
    public function indexAdmin()
    {
        $komentar = Komentar::with(['mahasiswa', 'analisisSentimen'])
            ->orderBy('tanggal', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $komentar,
        ]);
    }

        public function getCreatedAtAttribute()
    {
        return $this->attributes['tanggal'];
    }


    /**
     * Admin menghapus komentar (beserta hasil analisisnya)
     */
    public function destroy($id)
    {
        $komentar = Komentar::find($id);
        if (!$komentar) {
            return response()->json([
                'status' => false,
                'message' => 'Komentar tidak ditemukan'
            ], 404);
        }

        $komentar->analisisSentimen()->delete();
        $komentar->delete();

        return response()->json([
            'status' => true,
            'message' => 'Komentar berhasil dihapus'
        ]);
    }

    /**
     * Logika analisis sentimen sederhana berbasis skor
     */
    private function analisisSentimenDenganSkor($teks)
    {
        $teks = strtolower($teks);

        $positif = [
            'bagus' => 0.8, 'baik' => 0.6, 'hebat' => 1.0, 'mantap' => 0.9,
            'suka' => 0.7, 'top' => 1.0, 'keren' => 0.8, 'puas' => 0.7, 'luar biasa' => 1.0
        ];

        $negatif = [
            'jelek' => -0.8, 'buruk' => -0.6, 'parah' => -0.9,
            'kecewa' => -1.0, 'tidak bagus' => -0.7, 'jelek banget' => -1.0,
            'kurang' => -0.5, 'mengecewakan' => -0.8
        ];

        $totalSkor = 0;
        $jumlahKata = 0;

        foreach ($positif as $kata => $nilai) {
            if (str_contains($teks, $kata)) {
                $totalSkor += $nilai;
                $jumlahKata++;
            }
        }

        foreach ($negatif as $kata => $nilai) {
            if (str_contains($teks, $kata)) {
                $totalSkor += $nilai;
                $jumlahKata++;
            }
        }

        if ($jumlahKata === 0) {
            return ['kategori' => 'Netral', 'skor' => 0];
        }

        $rataSkor = $totalSkor / $jumlahKata;

        if ($rataSkor > 0.2) {
            $kategori = 'Positif';
        } elseif ($rataSkor < -0.2) {
            $kategori = 'Negatif';
        } else {
            $kategori = 'Netral';
        }

        return [
            'kategori' => $kategori,
            'skor' => round($rataSkor, 2),
        ];
    }
}
