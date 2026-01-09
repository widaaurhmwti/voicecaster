<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Rekaman</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }

        /* Hover underline saat ingin rename */
        .editable:hover { text-decoration: underline; cursor: pointer; }
    </style>
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-purple-600 to-blue-500 py-6 shadow-lg">
        <div class="max-w-4xl mx-auto px-6 flex items-center gap-4">
            <a href="/records"
               class="inline-flex items-center justify-center w-10 h-10 bg-white/20 rounded-full hover:bg-white/30 transition">
               <span class="text-xl font-bold text-white">←</span>
            </a>

            <div>
                <h1 class="text-3xl font-bold text-white">
                    @if($type === 'stt')
                        Detail Teks
                    @else
                        Detail Rekaman
                    @endif
                </h1>

                <p class="text-white/80 text-sm">Lihat informasi lengkap rekaman kamu</p>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto mt-10 bg-white shadow-lg rounded-2xl p-8">

        <!-- Alert -->
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 mb-4 rounded">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-3 mb-4 rounded">{{ session('error') }}</div>
        @endif

        <!-- NAMA FILE dengan inline edit -->
        <div class="pb-4 mb-6 border-b">
            <p class="text-gray-600 text-sm font-semibold uppercase">Nama File</p>

            <!-- Tampilan nama -->
            <p id="fileNameDisplay" 
                class="text-xl font-bold text-gray-900 mt-1 editable"
                onclick="startRename()">
                {{ $name }}
            </p>


            <!-- Input rename -->
            <div id="renameBox" class="hidden mt-3 flex gap-3">
                <input id="renameInput"
                       type="text"
                       class="border rounded-xl px-4 py-2 flex-1"
                       value="{{ pathinfo($name, PATHINFO_FILENAME) }}"> <!-- tanpa .webm -->

                <button onclick="submitRename()" 
                    class="bg-blue-600 text-white px-4 py-2 rounded-xl hover:bg-blue-700">
                    Simpan
                </button>

                <button onclick="cancelRename()" 
                    class="bg-gray-300 text-gray-900 px-4 py-2 rounded-xl hover:bg-gray-400">
                    Batal
                </button>
            </div>
        </div>

        <!-- Audio Player hanya untuk TTS -->
        @if($type === 'tts')
        <div class="mb-6">
            <p class="font-semibold text-gray-700 mb-2">Preview Audio</p>
            <audio controls class="w-full rounded-xl shadow-sm">
                <source src="{{ $url }}" type="audio/webm">
                Browser kamu tidak mendukung audio player.
            </audio>
        </div>
        @endif

        @if($type === 'stt')
        <div class="mb-6">
            <p class="font-semibold text-gray-700 mb-2">Teks Hasil Rekaman</p>

            <!-- wrapper relative untuk textarea + tombol -->
            <div class="relative">
                <!-- Textarea -->
                <textarea id="sttText"
                        class="form-control w-full border rounded-xl p-4 pr-12 mb-3 bg-gray-100 text-gray-900 resize-none"
                        rows="10"
                        readonly>{{ $text }}</textarea>

                <!-- tombol tiga titik di pojok kanan atas textarea -->
                <button type="button"
                        class="absolute top-2 right-2 inline-flex justify-center items-center rounded-full border border-gray-300 shadow-sm w-8 h-8 bg-white text-gray-700 hover:bg-gray-50 focus:outline-none"
                        id="menu-button-stt" aria-expanded="true" aria-haspopup="true">
                    ⋮
                </button>

                <!-- Dropdown menu -->
                <div class="absolute right-2 top-10 w-36 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden z-50"
                    id="dropdown-menu-stt">
                    <div class="py-1" role="none">
                        <!-- tombol download profesional -->
                        <a href="{{ asset('storage/stt/' . $name) }}" download
                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 font-medium">
                        ⬇️ Download
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <script>
            const menuButtonStt = document.getElementById('menu-button-stt');
            const dropdownStt = document.getElementById('dropdown-menu-stt');

            menuButtonStt.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdownStt.classList.toggle('hidden');
            });

            document.addEventListener('click', (e) => {
                if (!menuButtonStt.contains(e.target) && !dropdownStt.contains(e.target)) {
                    dropdownStt.classList.add('hidden');
                }
            });
        </script>
        @endif

        <!-- DELETE BUTTON -->
        <form method="POST"
            action="{{ route('record.destroy', ['name' => $name]) }}"
            onsubmit="return confirm('Yakin ingin menghapus rekaman ini?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="w-full bg-red-500 hover:bg-red-600 transition
                        text-white font-semibold px-6 py-3 rounded-xl shadow">
                🗑️ Hapus Rekaman
            </button>
        </form>

    </div>

    <script>
        function startRename() {
            document.getElementById("fileNameDisplay").classList.add("hidden");
            document.getElementById("renameBox").classList.remove("hidden");
            document.getElementById("renameInput").focus();
        }

        function cancelRename() {
            document.getElementById("fileNameDisplay").classList.remove("hidden");
            document.getElementById("renameBox").classList.add("hidden");
        }

        function submitRename() {
            let newName = document.getElementById('renameInput').value.trim();

            if (!newName) {
                alert("Nama tidak boleh kosong.");
                return;
            }

            // Buat form POST dinamis
            let form = document.createElement('form');
            form.method = 'POST';
            form.action = '/record/rename/{{ $name }}';

            // CSRF token
            let csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';

            // Method POST
            let method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'POST';

            // Nama baru
            let input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'new_name';
            input.value = newName;

            // Append semua
            form.appendChild(csrf);
            form.appendChild(method);
            form.appendChild(input);
            document.body.appendChild(form);

            // Submit form → otomatis rename dan reload list
            form.submit();
        }

        // Setelah submit form rename sukses
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            fetch(this.action, {
                method: 'POST',
                body: new FormData(this)
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    alert('Nama berhasil diubah!');
                    // Update list jika list ada di halaman ini (opsional)
                    if(window.opener) {
                        window.opener.updateRecordName('{{ $name }}', data.new_name);
                    }
                    // Redirect ke list agar user lihat update
                    window.location.href = '/records';
                } else {
                    alert('Rename gagal: ' + data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Error koneksi/server saat rename');
            });
        });


        document.getElementById('deleteForm').addEventListener('submit', function(e){
            if (!confirm("Yakin ingin menghapus rekaman ini?")) e.preventDefault();
        });
    </script>

</body>
</html>
