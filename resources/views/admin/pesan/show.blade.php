@extends('layouts.admin')

@section('content')
    <h1>Pesan dari {{ $pesan->nama }}</h1>

    <div class="panel">
        <p>
            {{ $pesan->email }}<br>
            {{ $pesan->telepon ?: 'Telepon tidak diisi' }}<br>
            Alat: {{ $pesan->alat->nama_alat ?? 'Umum' }}<br>
            Status: {{ $pesan->status }}
        </p>

        <p style="white-space: pre-line;">{{ $pesan->isi }}</p>

        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-main" href="mailto:{{ $pesan->email }}">Balas lewat email</a>

            <form method="post" action="{{ route('admin.pesan.update', $pesan) }}">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-soft">Tandai dibalas</button>
            </form>

            <form method="post"
                  action="{{ route('admin.pesan.destroy', $pesan) }}"
                  onsubmit="return confirm('Hapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>

            <a class="btn btn-soft" href="{{ route('admin.pesan.index') }}">Kembali</a>
        </div>
    </div>
@endsection