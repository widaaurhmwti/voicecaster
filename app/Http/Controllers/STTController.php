<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class STTController extends Controller
{
    /* ============================
       HALAMAN STT
    ============================ */
    public function index()
    {
        return view('stt');
    }

    /* ============================
       SIMPAN HASIL STT
       (ke storage/public/stt)
    ============================ */
    public function store(Request $request)
    {
        $text = $request->input('text');
        $keywords = $request->input('keywords');

        if (!$text) {
            return response()->json([
                'success' => false,
                'message' => 'Teks hasil STT kosong'
            ], 400);
        }

        // nama file
        $timestamp = now()->format('Y-m-d_H-i-s');
        $filename = $timestamp . '.txt';

        // isi file hanya teks STT
        $content = $text;

        // simpan
        Storage::put('public/stt/' . $filename, $content);

        return response()->json([
            'success'  => true,
            'filename' => $filename
        ]);

    }

    /* ============================
       LIST FILE STT
       (untuk digabung ke Records)
    ============================ */
    public function list()
    {
        return collect(Storage::files('public/stt'))
            ->map(function ($file) {
                return [
                    'name' => basename($file),
                    'url'  => '/storage/stt/' . basename($file),
                    'type' => 'stt'
                ];
            });
    }
}
