<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    /**
     * Tampilkan daftar semua rekaman (TTS & STT) dengan pagination
     */
    public function index()
    {
        $records = collect();

        foreach (['tts', 'stt'] as $type) {
            foreach (Storage::disk('public')->files($type) as $file) {
                $name = basename($file);

                // Ambil timestamp dari nama file jika format sesuai
                preg_match('/(\d{4}-\d{2}-\d{2})_(\d{2}-\d{2}-\d{2})/', $name, $m);

                $date = $m
                    ? Carbon::createFromFormat(
                        'Y-m-d H-i-s',
                        $m[1] . ' ' . $m[2],
                        'Asia/Jakarta'
                    )
                    : Carbon::createFromTimestamp(
                        Storage::disk('public')->lastModified($file)
                    );

                $records->push([
                    'name' => $name,
                    'url'  => asset('storage/' . $file),
                    'type' => $type,
                    'time' => $date->timestamp,
                ]);
            }
        }

        // Urutkan terbaru di atas
        $recordsAll = $records->sortByDesc('time')->values();

        // Pagination manual
        $page = request()->get('page', 1);
        $perPage = 6;
        $items = $recordsAll->slice(($page - 1) * $perPage, $perPage)->values();

        $records = new LengthAwarePaginator(
            $items,
            $recordsAll->count(),
            $perPage,
            $page,
            ['path' => request()->url()]
        );

        return view('records', compact('records'));
    }

    /**
     * Tampilkan detail rekaman TTS atau STT
     */
    public function show($name)
    {
        // Cek TTS
        if (Storage::disk('public')->exists('tts/' . $name)) {
            return view('record-detail', [
                'type' => 'tts',
                'name' => $name,
                'url'  => asset('storage/tts/' . $name),
            ]);
        }

        // Cek STT
        if (Storage::disk('public')->exists('stt/' . $name)) {
            return view('record-detail', [
                'type' => 'stt',
                'name' => $name,
                'text' => Storage::disk('public')->get('stt/' . $name),
            ]);
        }

        abort(404);
    }

    /**
     * Hapus rekaman TTS atau STT
     */
    public function destroy($name)
    {
        try {
            Storage::delete('public/tts/' . $name);
            Storage::delete('public/stt/' . $name);

            // Redirect ke halaman list
            return redirect()->route('records.index')
                            ->with('success', 'Rekaman berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('records.index')
                            ->with('error', 'Gagal menghapus rekaman.');
        }
    }

    // Untuk record list AJAX
    public function destroyAjax($name) {
        try {
            Storage::delete('public/tts/' . $name);
            Storage::delete('public/stt/' . $name);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Rename rekaman (opsional)
     */
    public function rename(Request $request, $filename)
    {
        $newName = $request->input('new_name');

        $paths = ['tts/' . $filename, 'stt/' . $filename];
        $renamed = false;

        foreach ($paths as $path) {
            if (Storage::disk('public')->exists($path)) {
                $ext = pathinfo($path, PATHINFO_EXTENSION);
                $newPath = dirname($path) . '/' . $newName . '.' . $ext;
                Storage::disk('public')->move($path, $newPath);
                $renamed = true;
                break; // rename cuma di satu folder
            }
        }

        if ($renamed) {
            return redirect('/records')->with('success', 'Nama file berhasil diubah!');
        }

        return back()->with('error', 'Gagal merename file.');
    }


}
