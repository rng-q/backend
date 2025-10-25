<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Komentar;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    /**
     * Login Mahasiswa
     */
    public function login(Request $request)
    {
        $request->validate([
            'nim' => 'required|string',
            'password' => 'required|string',
        ]);

        $mahasiswa = Mahasiswa::where('nim', $request->nim)->first();

        if (!$mahasiswa || !Hash::check($request->password, $mahasiswa->password)) {
            return response()->json([
                'status' => false,
                'message' => 'NIM atau password salah',
            ], 401);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'id' => $mahasiswa->id,
                'nim' => $mahasiswa->nim,
                'nama' => $mahasiswa->nama,
            ],
        ]);
    }

    /**
     * Registrasi Mahasiswa Baru
     */
    public function register(Request $request)
    {
        $request->validate([
            'nim' => 'required|string|unique:mahasiswa,nim',
            'nama' => 'required|string',
            'prodi' => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        $mahasiswa = Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'prodi' => $request->prodi,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Registrasi berhasil',
            'data' => [
                'id' => $mahasiswa->id,
                'nim' => $mahasiswa->nim,
                'nama' => $mahasiswa->nama,
            ],
        ]);
    }

    /**
     * Menampilkan semua komentar milik mahasiswa tertentu
     */
    public function komentarList(Request $request)
    {
        $mahasiswa_id = $request->query('mahasiswa_id');
        if (!$mahasiswa_id) {
            return response()->json([
                'status' => false,
                'message' => 'Parameter mahasiswa_id dibutuhkan'
            ], 400);
        }

        $komentar = Komentar::where('mahasiswa_id', $mahasiswa_id)
            ->with(['mahasiswa', 'analisisSentimen'])
            ->latest('tanggal')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $komentar,
        ]);
    }

}
