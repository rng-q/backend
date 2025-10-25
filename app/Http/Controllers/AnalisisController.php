<?php

namespace App\Http\Controllers;

use App\Models\AnalisisSentimen;
use Illuminate\Support\Facades\DB;

class AnalisisController extends Controller
{
    public function statistikSentimen()
    {
        $data = AnalisisSentimen::select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->get();
        return response()->json($data);
    }
}
