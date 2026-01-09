@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card p-4 p-md-5">

        {{-- JUDUL --}}
        <h2 class="mb-4 d-flex align-items-center gap-2">
            <span class="fs-3">ℹ️</span> Tentang Proyek
        </h2>

        {{-- DESKRIPSI UTAMA --}}
        <p class="text-muted">
            <strong>VoiceCaster</strong> adalah aplikasi web interaktif yang dirancang
            untuk membantu pembuatan voice-over dan pengolahan audio secara efisien.
            Aplikasi ini mengintegrasikan teknologi <em>Text-to-Speech (TTS)</em> dan
            <em>Speech-to-Text (STT)</em> dalam satu platform yang modern dan mudah digunakan.
        </p>

        <hr class="my-4">

        {{-- GAMBARAN UMUM --}}
        <h5 class="mb-3">📌 Gambaran Umum</h5>
        <p>
            VoiceCaster memungkinkan pengguna mengubah teks menjadi suara otomatis
            serta mengonversi suara menjadi teks dengan cepat. Selain itu, aplikasi ini
            dilengkapi dengan sistem manajemen hasil konversi berbasis waktu untuk
            menyimpan, menampilkan, memperbarui, dan menghapus data audio maupun teks.
        </p>

        {{-- FITUR UTAMA --}}
        <h5 class="mt-4 mb-3">🚀 Fitur Utama</h5>
        <ul class="ps-3">
            <li>Text-to-Speech (TTS) untuk menghasilkan suara dari teks</li>
            <li>Speech-to-Text (STT) untuk transkripsi suara menjadi teks</li>
            <li>Manajemen hasil konversi audio dan teks (CRUD)</li>
            <li>Pemutar audio custom dengan kontrol interaktif</li>
            <li>Penyimpanan terstruktur menggunakan Laravel Storage</li>
            <li>Tampilan modern, responsif, serta mendukung dark & light mode</li>
        </ul>

        {{-- TUJUAN --}}
        <h5 class="mt-4 mb-3">🎯 Tujuan Aplikasi</h5>
        <p>
            Aplikasi ini dibuat untuk menjadi solusi terintegrasi bagi pembuat konten,
            pelajar, dan pengguna umum yang membutuhkan pembuatan voice-over,
            transkripsi suara, serta pengelolaan hasil konversi audio dan teks secara
            praktis dalam satu platform.
        </p>

        {{-- TIM PENGEMBANG --}}
        <h5 class="mt-4 mb-3">👥 Tim Pengembang</h5>
        <p class="mb-0">
            Wida Aulia Rahmawati, Kamilah Fathin, Yudha Pradithya Akbar, dan M. Faiz Raihan.
        </p>


        {{-- PENUTUP --}}
        <div class="mt-4 p-3 rounded-3 about-footer">
            <small>
                Proyek ini dikembangkan sebagai bagian dari
                <strong>Proyek Web Interaktif</strong> dengan fokus pada pengalaman
                pengguna, fungsionalitas, dan pengelolaan data yang terstruktur.
            </small>
        </div>

    </div>
</div>
@endsection
