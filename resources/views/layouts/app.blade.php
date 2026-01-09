<!DOCTYPE html>
<html>
<head>
    <title>VoiceCaster</title>

    <!-- CSRF -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f2e9ff;
            font-family: "Poppins", sans-serif;
            transition: 0.3s;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: linear-gradient(180deg, #4b2cff, #8b5cf6);
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px 15px;
            color: white;
            box-shadow: 2px 0 15px rgba(0,0,0,0.12);
        }

        .sidebar h3 {
            font-weight: 700;
            font-size: 1.6rem;
            color: #fff;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            padding: 12px 15px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 10px;
            color: #ede9ff;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
        }

        /* Main content */
        .main-content {
            margin-left: 260px;
            padding: 25px;
        }

        .card {
            border: none;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 8px 25px rgba(120, 56, 255, 0.15);
        }

        /* Dark mode */
        .dark-mode {
            background: #1a132b;
            color: #e5d9ff;
        }

        .dark-mode .sidebar {
            background: linear-gradient(180deg, #2a176a, #4c1d95);
            box-shadow: none;
        }

        .dark-mode .sidebar a {
            color: #dcd3ff;
        }

        .dark-mode .sidebar a:hover,
        .dark-mode .sidebar a.active {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
        }

        .dark-mode .card {
            background: #261b3f;
            color: #fff;
            box-shadow: none;
        }

        /* =========================
        DARK MODE TEXT FIX
        ========================= */
        .dark-mode .card p,
        .dark-mode .card li,
        .dark-mode .card span,
        .dark-mode .card small,
        .dark-mode .card strong {
            color: #e9e3ff;
        }

        .dark-mode .card h1,
        .dark-mode .card h2,
        .dark-mode .card h3,
        .dark-mode .card h4,
        .dark-mode .card h5 {
            color: #ffffff;
        }


        footer {
            margin-top: 40px;
            padding: 20px 0;
            background: #eadcff;
            text-align: center;
            font-weight: 500;
            color: #5b4a87;
        }

        .dark-mode footer {
            background: #1e1533;
            color: #cab7ff;
        }

        .dark-toggle-btn {
            background: #7c3aed;
            border: none;
            color: white;
            border-radius: 50px;
            padding: 8px 18px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: 0.2s;
        }

        .dark-toggle-btn:hover {
            background: #6d28d9;
        }

        .dark-toggle-btn {
            transition: background 0.2s, transform 0.15s;
        }

        .dark-toggle-btn:active {
            transform: scale(0.95);
        }

        /* Dark mode text fix */
        .dark-mode .text-muted {
            color: #d6ccff !important;
        }

        /* About footer */
        .about-footer {
            background: #f3edff;
            color: #4b3a77;
        }

        .dark-mode .about-footer {
            background: rgba(255, 255, 255, 0.06);
            color: #e6dcff;
        }


    </style>
</head>

<body>
    <div class="sidebar">
        <h3>VoiceCaster</h3>
        <a href="/tts" class="{{ request()->is('tts') ? 'active' : '' }}">🎙 Text-to-Speech</a>
        <a href="/stt" class="{{ request()->is('stt') ? 'active' : '' }}">📝 Speech-to-Text</a>
        <a href="/records" class="{{ request()->is('records') ? 'active' : '' }}">📁 Outputs</a>
        <a href="/about" class="{{ request()->is('about') ? 'active' : '' }}">ℹ About Project</a>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-end mb-3">
            <button id="darkToggleBtn" class="dark-toggle-btn" onclick="toggleDarkMode()">🌙 Dark Mode</button>
        </div>

        @yield('content')

        <footer class="mt-5">
            VoiceCaster © {{ date('Y') }} — Multimedia Voice Project
        </footer>
    </div>


    <!-- ============================== -->
    <!--        SCRIPT FINAL TTS        -->
    <!-- ============================== -->
    <script>
        /* =====================================================
           FUNGSI: Memuat daftar suara TTS ke dalam <select>
        ===================================================== */
        function loadVoices() {
            const voiceSelect = document.getElementById("voiceSelect");
            if (!voiceSelect) return; // jika halaman bukan TTS

            const voices = speechSynthesis.getVoices();

            // Chrome bug: jika voice belum muncul
            if (!voices.length) {
                return setTimeout(loadVoices, 150);
            }

            // Reset isi dropdown
            voiceSelect.innerHTML = '<option value="">Default Voice</option>';

            // Tambahkan setiap voice
            voices.forEach(v => {
                const opt = document.createElement("option");
                opt.value = v.name;
                opt.textContent = `${v.name} (${v.lang})`;
                voiceSelect.appendChild(opt);
            });
        }

        /* =====================================================
           EVENT: browser memuat daftar suara (Chrome)
        ===================================================== */
        speechSynthesis.onvoiceschanged = loadVoices;

        /* =====================================================
           EVENT: halaman selesai load
        ===================================================== */
        window.addEventListener("load", () => {
            setTimeout(loadVoices, 200);
        });

        /* =====================================================
           DARK MODE
        ===================================================== */
        function toggleDarkMode() {
            document.body.classList.toggle("dark-mode");

            if (document.body.classList.contains("dark-mode")) {
                localStorage.setItem("theme", "dark");
            } else {
                localStorage.setItem("theme", "light");
            }

            updateDarkButton();
            setTimeout(loadVoices, 220);
        }

        function updateDarkButton() {
            const btn = document.getElementById("darkToggleBtn");
            if (!btn) return;

            if (document.body.classList.contains("dark-mode")) {
                btn.textContent = "🌙 Dark Mode";
            } else {
                btn.textContent = "☀️ Light Mode";
            }
        }

        document.addEventListener("DOMContentLoaded", () => {
            const theme = localStorage.getItem("theme");

            if (theme === "dark") {
                document.body.classList.add("dark-mode");
            }

            updateDarkButton();
        });

    </script>

    @yield('scripts')

</body>
</html>
