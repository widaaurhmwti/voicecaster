@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Daftar Rekaman</h2>

    <table class="table mt-3 table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Keywords</th>
                <th>Audio</th>
                <th style="width: 150px">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($records as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>{{ $r->title }}</td>
                <td>{{ $r->keywords }}</td>

                <td>
                    {{-- Audio Player --}}
                    @if($r->filename_mp3 && file_exists(public_path($r->filename_mp3)))
                        <audio controls src="{{ asset($r->filename_mp3) }}" class="w-100"></audio>

                    @elseif($r->filename && file_exists(public_path($r->filename)))
                        <audio controls src="{{ asset($r->filename) }}" class="w-100"></audio>

                    @else
                        <span class="text-danger small">Audio tidak ditemukan</span>
                    @endif
                </td>

                <td>
                    <a href="/record/{{ $r->id }}" class="btn btn-info btn-sm w-100 mb-1">Detail</a>

                    <button class="btn btn-danger btn-sm w-100"
                        onclick="del({{ $r->id }})">Hapus</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $records->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>
</div>

<script>
function del(id){
    if(!confirm('Yakin ingin menghapus rekaman ini?')) return;

    fetch('/record/' + id, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(r => r.json())
    .then(j => {
        if(j.success){
            alert("Rekaman berhasil dihapus!");
            location.reload();
        } else {
            alert("Gagal menghapus!");
        }
    });
}
</script>
@endsection
