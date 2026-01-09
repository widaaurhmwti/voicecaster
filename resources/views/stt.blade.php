@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">Speech-to-Text</h2>

    <div id="alertBox" class="alert d-none"></div>

    <div class="card p-4">
        
        <p class="text-muted mb-4">
            Tekan tombol **Mulai Merekam** lalu mulai berbicara. Pastikan Anda memberikan izin akses mikrofon.
        </p>

        <div class="d-flex gap-3 mb-4">
            <button id="startRecBtn" class="btn btn-primary btn-lg d-flex align-items-center" onclick="startRecognition()">
                <i class="fas fa-microphone me-2"></i> Mulai Merekam
            </button>
            <button id="stopRecBtn" class="btn btn-danger btn-lg d-flex align-items-center" disabled onclick="stopRecognition()">
                <i class="fas fa-stop-circle me-2"></i> Stop Recording
            </button>
        </div>

        <label class="fw-bold">Hasil Transkripsi Suara</label>
        <textarea id="sttTextarea" class="form-control mb-4" rows="8" placeholder="Hasil transkripsi akan muncul di sini..." readonly></textarea>

        <button id="saveBtn" class="btn btn-success" disabled onclick="saveTranscription()">
            Simpan Hasil STT
        </button>

        <p class="mt-4" id="statusMessage">
            Status: Menunggu aksi...
        </p>
    </div>
</div>
@endsection


@section('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script>
// Panggil fungsi alertBox yang ada di layout utama
function alertBox(msg, type='success'){
    const box = document.getElementById('alertBox');
    box.textContent = msg;
    box.className = 'alert alert-' + type + ' mt-3';
    box.classList.remove('d-none');
    setTimeout(()=> box.classList.add('d-none'), 3500);
}

// ===============================================
// WEB SPEECH API IMPLEMENTATION
// ===============================================

// Cek kompatibilitas browser
if (!('webkitSpeechRecognition' in window)) {
    document.getElementById('statusMessage').innerHTML = '<strong>Browser Anda tidak mendukung Web Speech API!</strong> Silakan gunakan Chrome atau Edge.';
    document.getElementById('startRecBtn').disabled = true;
    document.getElementById('startRecBtn').classList.remove('btn-primary');
    document.getElementById('startRecBtn').classList.add('btn-secondary');
} else {
    // Inisialisasi SpeechRecognition
    const recognition = new webkitSpeechRecognition();
    const sttTextarea = document.getElementById('sttTextarea');
    const startBtn = document.getElementById('startRecBtn');
    const stopBtn = document.getElementById('stopRecBtn');
    const saveBtn = document.getElementById('saveBtn');
    const statusMsg = document.getElementById('statusMessage');

    // 1. Konfigurasi
    recognition.continuous = true; // Terus mendengarkan
    recognition.interimResults = true; // Menampilkan hasil sementara
    recognition.lang = 'id-ID'; // Bahasa Indonesia

    // 2. Event: Hasil Transkripsi Diterima
    recognition.onresult = function(event) {
        let interimTranscript = '';
        let finalTranscript = '';
        
        for (let i = event.resultIndex; i < event.results.length; ++i) {
            const transcript = event.results[i][0].transcript;
            if (event.results[i].isFinal) {
                finalTranscript += transcript + ' ';
            } else {
                interimTranscript += transcript;
            }
        }
        
        // Menambahkan hasil final ke textarea, dan hasil interim di baris baru (visual)
        if (finalTranscript) {
            sttTextarea.value += finalTranscript.trim() + ' ';
            saveBtn.disabled = false;
        }
        // Tampilkan hasil sementara (Interim)
        statusMsg.textContent = 'Status: Merekam... ' + interimTranscript;
    };

    // 3. Event: Mulai Merekam
    recognition.onstart = function() {
        startBtn.disabled = true;
        stopBtn.disabled = false;
        saveBtn.disabled = true; // Nonaktifkan simpan saat merekam
        statusMsg.textContent = 'Status: Mikrofon Aktif. Silakan Berbicara...';
        startBtn.innerHTML = '<i class="fas fa-microphone me-2"></i> Merekam...';
    };

    // 4. Event: Berhenti Merekam
    recognition.onend = function() {
        startBtn.disabled = false;
        stopBtn.disabled = true;
        startBtn.innerHTML = '<i class="fas fa-microphone me-2"></i> Mulai Merekam';
        
        // Cek jika textarea terisi (jika ada rekaman)
        if (sttTextarea.value.trim()) {
            saveBtn.disabled = false;
            statusMsg.textContent = 'Status: Proses Selesai. Hasil transkripsi siap disimpan.';
        } else {
            statusMsg.textContent = 'Status: Proses Selesai. Tidak ada suara terdeteksi.';
        }
        alertBox('Rekaman berhenti. Hasil siap.', 'info');
    };

    // 5. Event: Error
    recognition.onerror = function(event) {
        startBtn.disabled = false;
        stopBtn.disabled = true;
        startBtn.innerHTML = '<i class="fas fa-microphone me-2"></i> Mulai Merekam';
        statusMsg.textContent = 'Status: Terjadi Kesalahan: ' + event.error;
        alertBox('Kesalahan: ' + event.error, 'danger');

        // Handling kesalahan umum
        if (event.error === 'not-allowed') {
            alertBox('Akses mikrofon ditolak! Izinkan akses di browser Anda.', 'danger');
        } else if (event.error === 'no-speech') {
             alertBox('Tidak ada ucapan terdeteksi. Silakan coba lagi.', 'warning');
        }
    };

    // FUNGSI UTAMA: Mulai/Stop
    window.startRecognition = function() {
        sttTextarea.value = ''; // Kosongkan hasil sebelumnya
        recognition.start();
    };

    window.stopRecognition = function() {
        recognition.stop();
    };

    // FUNGSI UTAMA: Simpan
    window.saveTranscription = function() {
    const text = sttTextarea.value.trim();
    if (!text) {
        return alertBox('Tidak ada teks untuk disimpan!', 'danger');
    }

    const dataToSave = { text: text };

    statusMsg.textContent = 'Status: Menyimpan ke server...';
    saveBtn.disabled = true;

    fetch('/stt/store', { 
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .content 
        },
        body: JSON.stringify(dataToSave)
    })
    .then(res => res.json())
    .then(json => {
        if (json.success) {
            alertBox('Hasil transkripsi berhasil disimpan!', 'success');
            statusMsg.textContent = 'Status: Berhasil disimpan.';
            setTimeout(() => location.href = '/records', 1500);
        } else {
            alertBox(json.message || 'Gagal menyimpan', 'danger');
            saveBtn.disabled = false;
        }
    })
    .catch(err => {
        console.error(err);
        alertBox('Error koneksi/server', 'danger');
        saveBtn.disabled = false;
    });
};

}

</script>
@endsection