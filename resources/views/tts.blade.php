@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">Text-to-Speech</h2>

    <div id="alertBox" class="alert d-none"></div>

    <div class="card p-4">
        <label class="fw-bold">Teks untuk diubah menjadi suara</label>
        <textarea id="ttsText" class="form-control mb-3" rows="4" placeholder="Masukkan teks..."></textarea>

        <label class="fw-bold">Pilih Suara</label>
        <select id="voiceSelect" class="form-select mb-3"></select>

        <div class="d-flex gap-2 mb-3">
            <button id="convertBtn" class="btn btn-primary">Convert</button>
            <button id="pauseBtn" class="btn btn-warning" disabled>Pause</button>
            <button id="resumeBtn" class="btn btn-info" disabled>Resume</button>
            <button id="stopBtn" class="btn btn-danger" disabled>Stop</button>
            <button id="saveBtn" class="btn btn-success ms-auto" disabled>Save</button>
        </div>

        <label class="fw-bold">Waveform</label>
        <canvas id="waveCanvas" height="120" class="w-100 mb-3" style="border-radius:10px;background:#0f0816"></canvas>

        <label class="fw-bold">Hasil Audio</label>
        <audio id="audioPreview" class="w-100 mt-2 d-none" controls></audio>
    </div>
</div>
@endsection


@section('scripts')
<script>
function alertBox(msg, type='success'){
    const box = document.getElementById('alertBox');
    box.textContent = msg;
    box.className = 'alert alert-' + type;
    box.classList.remove('d-none');
    setTimeout(()=> box.classList.add('d-none'), 2500);
}

/* LOAD VOICES */
let voices = [];
function loadVoices() {
    voices = speechSynthesis.getVoices();
    const vSel = document.getElementById('voiceSelect');
    vSel.innerHTML = '';
    voices.forEach((v,i)=>{
        let o = document.createElement('option');
        o.value = i;
        o.text = `${v.name} (${v.lang})`;
        vSel.appendChild(o);
    });
}
speechSynthesis.onvoiceschanged = loadVoices;
loadVoices();

/* VISUALIZER MIC */
const canvas = document.getElementById('waveCanvas');
const ctx = canvas.getContext('2d');
let audioCtx, analyser, dataArray, rafId, micStream;

function initVisualizer(stream){
    audioCtx = new AudioContext();
    analyser = audioCtx.createAnalyser();
    analyser.fftSize = 256;
    dataArray = new Uint8Array(analyser.frequencyBinCount);

    const src = audioCtx.createMediaStreamSource(stream);
    src.connect(analyser);

    draw();
}
function draw(){
    rafId = requestAnimationFrame(draw);
    analyser.getByteFrequencyData(dataArray);

    ctx.fillStyle = '#0f0816';
    ctx.fillRect(0,0,canvas.width,canvas.height);

    const bars = 50;
    const barWidth = canvas.width / bars;

    for(let i=0;i<bars;i++){
        const v = dataArray[i]/255;
        const h = v * canvas.height;
        const x = i * barWidth;

        const grad = ctx.createLinearGradient(0,0,canvas.width,0);
        grad.addColorStop(0,'#00f6ff');
        grad.addColorStop(0.5,'#7c3aed');
        grad.addColorStop(1,'#ff4da6');
        ctx.fillStyle = grad;

        ctx.fillRect(x+2, canvas.height - h, barWidth-4, h);
    }
}

/* RECORD MIC */
let recorder;
let recordedChunks = [];
let finalBlob = null;

async function startMic(){
    micStream = await navigator.mediaDevices.getUserMedia({audio:true});
    initVisualizer(micStream);

    recordedChunks = [];
    recorder = new MediaRecorder(micStream);

    recorder.ondataavailable = e => recordedChunks.push(e.data);
    recorder.start();
}

function stopMic(){
    return new Promise(resolve=>{
        recorder.onstop = ()=>{
            micStream.getTracks().forEach(t=>t.stop());
            cancelAnimationFrame(rafId);

            finalBlob = new Blob(recordedChunks, {type:'audio/webm'});
            resolve(finalBlob);
        };
        recorder.stop();
    });
}

/* TTS */
document.getElementById('convertBtn').addEventListener('click', async ()=>{

    const text = document.getElementById('ttsText').value.trim();
    if (!text) return alertBox('Teks kosong!', 'danger');

    try { await startMic(); } catch(e){ console.log(e); }

    const utter = new SpeechSynthesisUtterance(text);
    const vIndex = document.getElementById('voiceSelect').value;
    if (voices[vIndex]) utter.voice = voices[vIndex];

    utter.onstart = ()=>{
        document.getElementById('pauseBtn').disabled = false;
        document.getElementById('stopBtn').disabled = false;
        alertBox('Memutar suara...', 'info');
    };

    utter.onend = async ()=>{
        const blob = await stopMic();
        const audio = document.getElementById('audioPreview');
        audio.src = URL.createObjectURL(blob);
        audio.classList.remove('d-none');
        document.getElementById('saveBtn').disabled = false;
        alertBox('Selesai! Audio siap disimpan.');
    };

    speechSynthesis.speak(utter);
});

/* SAVE TO SERVER */
document.getElementById('saveBtn').addEventListener('click', ()=>{

    if (!finalBlob) return alertBox('Tidak ada audio!', 'danger');

    const fd = new FormData();
    fd.append('audio', finalBlob);
    fd.append('title', 'TTS '+new Date().toLocaleString());
    fd.append('command_text', document.getElementById('ttsText').value);
    fd.append('duration', 0);

    fetch('/tts/store',{
        method:'POST',
        headers:{ 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body:fd
    })
    
    .then(async r=>{
        console.log("STATUS:", r.status);
        let text = await r.text();
        console.log("RESPONSE RAW:", text);
        try {
            let json = JSON.parse(text);
            console.log("RESPONSE JSON:", json);
            if (json.success) {
                alertBox('Rekaman disimpan!', 'success');
                setTimeout(()=> location.href='/records', 800);
            } else {
                alertBox(json.message || "Server error", "danger");
            }
        } catch(e){
            console.error("JSON PARSE ERROR", e);
            alertBox("Server mengirim response tidak valid!", "danger");
        }
    })
    .catch(err=>{
        console.error("FETCH ERROR:", err);
        alertBox('Fetch gagal!', 'danger');
    });

});
</script>
@endsection
