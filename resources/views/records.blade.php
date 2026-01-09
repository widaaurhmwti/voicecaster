@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card p-4">
        <h2 class="mb-4">Hasil Konversi</h2>

        {{-- EMPTY STATE --}}
        @if($records->isEmpty())
            <div class="alert alert-info text-center">
                <p class="mb-0">Belum ada rekaman tersimpan.</p>
                <small class="text-muted">
                    Gunakan fitur Text-to-Speech atau Speech-to-Text untuk membuat rekaman.
                </small>
            </div>
        @else
            <div class="row">

                @foreach($records as $index => $r)
                <div class="col-lg-6 col-md-12 mb-4" id="record-{{ $r['name'] }}" data-name="{{ $r['name'] }}">
                    <div class="card p-3 shadow-sm h-100 record-card">

        @php
            $date = isset($r['time'])
                ? \Carbon\Carbon::createFromTimestamp($r['time'])
                    ->timezone('Asia/Jakarta')
                : null;
        @endphp

            {{-- ================= JUDUL ================= --}}
            <div class="mb-2">
                <div class="fw-semibold file-name" data-name="{{ $r['name'] }}">
                    {{ $r['name'] }}
                </div>

                <div class="text-muted small">
                    {{ $date?->format('H:i') }} WIB
                </div>
            </div>

                        {{-- ================= TTS AUDIO ================= --}}
                        @if(($r['type'] ?? '') === 'tts')

                            <audio id="audio-{{ $index }}" src="{{ $r['url'] }}" class="d-none"></audio>

                            <div class="custom-audio-player" data-index="{{ $index }}">
                                <button class="player-btn play-pause-btn btn btn-primary"
                                        data-index="{{ $index }}">
                                    <i class="fas fa-play"></i>
                                </button>

                                <input type="range"
                                       class="seek-slider form-range mx-2"
                                       value="0"
                                       min="0"
                                       max="100"
                                       data-index="{{ $index }}">

                                <div class="time-display text-muted">
                                    0:00 / 0:00
                                </div>
                            </div>

                        {{-- ================= STT TEXT ================= --}}
                        @else
                            <div class="border rounded p-3 bg-light small stt-box">
                                <strong>📝 Speech-to-Text</strong>
                                <pre class="mt-2 mb-0" style="white-space: pre-wrap;">
                        {{ \Illuminate\Support\Facades\Storage::get('public/stt/' . $r['name']) }}
                                </pre>
                            </div>
                        @endif

                        {{-- ================= ACTION ================= --}}
                        <div class="d-flex justify-content-end mt-3">
                            {{-- Tombol Detail untuk TTS --}}
                            @if(($r['type'] ?? '') === 'tts')
                                <a href="/record/{{ $r['name'] }}"
                                class="btn btn-info btn-sm me-2">
                                Detail
                                </a>
                            @endif

                            {{-- Tombol Detail untuk STT --}}
                            @if(($r['type'] ?? '') === 'stt')
                                <a href="/record/{{ $r['name'] }}"
                                class="btn btn-success btn-sm me-2">
                                Detail
                                </a>
                            @endif

                            {{-- Tombol Hapus --}}
                            <button type="button"
                                class="btn btn-danger btn-sm"
                                onclick="event.stopPropagation(); hapus(this, '{{ $r['name'] }}')">
                                Hapus
                            </button>
                        </div>

                    </div>
                </div>
                @endforeach

            </div>

            {{-- PAGINATION --}}
@if ($records->hasPages())
<div class="d-flex justify-content-center mt-4">

    @php
        $start = max(1, $records->currentPage() - 2);
        $end   = min($records->lastPage(), $records->currentPage() + 2);
    @endphp

    <nav>
        <ul class="pagination pagination-sm shadow-sm mb-0">

            {{-- FIRST --}}
            <li class="page-item {{ $records->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $records->url(1) }}">«</a>
            </li>

            {{-- PREVIOUS --}}
            <li class="page-item {{ $records->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $records->previousPageUrl() }}">‹</a>
            </li>

            {{-- PAGE RANGE --}}
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $records->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $records->url($page) }}">
                        {{ $page }}
                    </a>
                </li>
            @endfor

            {{-- NEXT --}}
            <li class="page-item {{ !$records->hasMorePages() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $records->nextPageUrl() }}">›</a>
            </li>

            {{-- LAST --}}
            <li class="page-item {{ !$records->hasMorePages() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $records->url($records->lastPage()) }}">»</a>
            </li>

        </ul>
    </nav>

</div>
@endif

        @endif
    </div>
</div>
@endsection


@section('scripts')
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.custom-audio-player {
    display: flex;
    align-items: center;
    width: 100%;
    background: #f8f9fa;
    border-radius: 12px;
    padding: 8px 14px;
}

.dark-mode .custom-audio-player {
    background: #382c57;
}

.player-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
}

.seek-slider {
    flex-grow: 1;
}

.time-display {
    font-size: 0.85rem;
    margin-left: 10px;
}

.card {
    position: relative;
    z-index: 1;
}

.custom-audio-player,
.player-btn,
.seek-slider,
button {
    position: relative;
    z-index: 10;
}

a.btn {
    position: relative;
    z-index: 20;
}

/* ===== SAMAKAN TINGGI CARD ===== */
.record-card {
    display: flex;
    flex-direction: column;
}

/* konten utama fleksibel */
.record-card > :not(.d-flex) {
    flex-grow: 1;
}

/* tombol selalu di bawah */
.record-card .d-flex.justify-content-end {
    margin-top: auto;
}

.stt-box {
    max-height: 130px;
    overflow-y: auto;
}

/* =======================
   DARK MODE GLOBAL
======================= */
.dark-mode {
    background: #120c1f;
    color: #f1f1f1;
}

/* Card */
.dark-mode .card {
    background: linear-gradient(
        180deg,
        #2d2150,
        #241a3f
    );
    border: 1px solid rgba(255,255,255,0.06);
    box-shadow: 0 10px 30px rgba(0,0,0,0.45);
}

/* Judul & teks */
.dark-mode h1,
.dark-mode h2,
.dark-mode h3,
.dark-mode .fw-semibold {
    color: #ffffff;
}

/* text-muted */
.dark-mode .text-muted {
    color: #b8b8d1 !important;
}

/* bg-light (STT box) */
.dark-mode .bg-light {
    background: #2a2146 !important;
    color: #f1f1f1;
}

/* border */
.dark-mode .border {
    border-color: rgba(255,255,255,0.15) !important;
}

/* audio player */
.dark-mode .custom-audio-player {
    background: #2a2146;
}

/* pre (STT text) */
.dark-mode pre {
    color: #eaeaff;
}

/* button warna aman */
.dark-mode .btn-info {
    background: #0dcaf0;
    color: #000;
}

.dark-mode .btn-success {
    background: #198754;
}

.dark-mode .btn-danger {
    background: #dc3545;
}

.dark-mode .audio-player,
.dark-mode textarea,
.dark-mode .stt-box {
    background: #1f1636;
    border: 1px solid rgba(255,255,255,0.08);
}

</style>

<script>
let activeAudio = null;
let activeIndex = null;

function formatTime(sec){
    if(isNaN(sec)) return '0:00';
    let m = Math.floor(sec / 60);
    let s = Math.floor(sec % 60);
    return `${m}:${s < 10 ? '0' : ''}${s}`;
}

function initPlayer(index){
    const audio = document.getElementById(`audio-${index}`);
    if(!audio) return;

    const btn   = document.querySelector(`.play-pause-btn[data-index="${index}"]`);
    const seek  = document.querySelector(`.seek-slider[data-index="${index}"]`);
    const time  = document.querySelector(`.custom-audio-player[data-index="${index}"] .time-display`);

    audio.addEventListener('loadedmetadata', () => {
        seek.max = audio.duration;
        time.textContent = `0:00 / ${formatTime(audio.duration)}`;
    });

    btn.onclick = (e) => {
        e.stopPropagation();
        e.preventDefault();

        if(audio.paused){
            if(activeAudio && activeAudio !== audio){
                activeAudio.pause();
                document.querySelector(
                    `.play-pause-btn[data-index="${activeIndex}"] i`
                ).className = 'fas fa-play';
            }

            audio.play();
            btn.querySelector('i').className = 'fas fa-pause';
            activeAudio = audio;
            activeIndex = index;
        } else {
            audio.pause();
            btn.querySelector('i').className = 'fas fa-play';
            activeAudio = null;
        }
    };

    audio.ontimeupdate = () => {
        seek.value = audio.currentTime;
        time.textContent = `${formatTime(audio.currentTime)} / ${formatTime(audio.duration)}`;
    };

    seek.oninput = (e) => {
        e.stopPropagation();
        audio.currentTime = seek.value;
    };
}

function hapus(btn, name){
    if(!confirm("Yakin ingin menghapus " + name + "?")) return;

    fetch('/record/ajax/' + encodeURIComponent(name), {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(j => {
        if(j.success){
            // hapus card dari UI
            btn.closest('.col-lg-6').remove();
        } else {
            alert('Gagal menghapus: ' + (j.message || 'Error'));
        }
    })
    .catch(err => {
        console.error(err);
        alert('Error koneksi/server');
    });
}


// ========================
// UPDATE NAMA REKAMAN DARI HALAMAN DETAIL
// ========================
function updateRecordName(oldName, newName) {
    const elems = document.querySelectorAll(`.file-name[data-name="${oldName}"]`);
    elems.forEach(el => {
        // Ganti langsung dengan nama baru tanpa tambahan apapun
        el.textContent = newName;
        el.dataset.name = newName;
    });
}

window.onload = () => {
    document.querySelectorAll('.custom-audio-player').forEach(p => {
        initPlayer(p.dataset.index);
    });
};
</script>
@endsection
