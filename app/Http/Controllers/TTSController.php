<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class TTSController extends Controller
{
    /* ============================
       HALAMAN TTS
    ============================= */
    public function index()
    {
        return view('tts');
    }


    /* ============================
       SIMPAN AUDIO ke STORAGE
    ============================= */
    public function store(Request $request)
    {

        try {
            if (!$request->hasFile('audio')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Audio tidak ditemukan'
                ], 400);
            }

            $file = $request->file('audio');

            // nama file
            $timestamp = Carbon::now()->format('Y-m-d_H-i-s'); // WIB

            $filename = $timestamp . '.webm';

            $file->storeAs('tts', $filename, 'public');

            // path untuk browser
            $publicPath = '/storage/tts/' . $filename;

            return response()->json([
                'success' => true,
                'file_path' => $publicPath
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage(),
                'line' => $e->getLine()
            ], 500);
        }
    }
    

    /* ============================
       HALAMAN DETAIL REKAMAN (R)
    ============================= */
    public function show($filename)
    {
    $path = 'public/tts/' . $filename;

    if (!Storage::exists($path)) {
        abort(404, "File tidak ditemukan");
    }

    $url = '/storage/tts/' . $filename;

    return view('record-detail', [
        'name' => $filename,
        'url'  => $url
    ]);
    }



    /* ============================
       DELETE rekaman (D)
    ============================= */
    public function destroy(Request $request, $filename)
    {
        $path = 'public/tts/' . $filename;

        if (Storage::exists($path)) {
            Storage::delete($path);
        }

        // JIKA REQUEST DARI AJAX
        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        // JIKA REQUEST DARI FORM (HALAMAN DETAIL)
        return redirect('/record')
            ->with('success', 'Rekaman berhasil dihapus');
    }


    public function rename(Request $request, $oldName)
    {
    $newName = $request->new_name;

    if (!$newName) {
        return back()->with('error', 'Nama baru tidak boleh kosong.');
    }

    if (!str_ends_with($newName, '.webm')) {
        $newName .= '.webm';
    }

    $oldPath = 'public/tts/' . $oldName;
    $newPath = 'public/tts/' . $newName;

    if (!Storage::exists($oldPath)) {
        return back()->with('error', 'File tidak ditemukan.');
    }

    if (Storage::exists($newPath)) {
        return back()->with('error', 'Nama file sudah digunakan.');
    }

    Storage::move($oldPath, $newPath);

    return redirect('/record/' . $newName)->with('success', 'Nama file berhasil diganti!');
    }


} 