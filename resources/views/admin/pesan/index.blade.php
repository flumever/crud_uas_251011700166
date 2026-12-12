@extends('layouts.admin')
@section('content')
<h1>Pesan masuk</h1><div class="panel table-responsive"><table class="table align-middle"><tr><th>Pengirim</th><th>Alat terkait</th><th>Status</th><th>Waktu</th><th></th></tr>
@forelse($pesan as $p)<tr><td>{{ $p->nama }}</td><td>{{ $p->alat->nama_alat ?? 'Umum' }}</td><td><span class="{{ $p->status=='Baru'?'badge-a':'' }}">{{ $p->status }}</span></td><td>{{ $p->created_at->format('d/m/Y H:i') }}</td><td><a class="btn btn-sm btn-soft" href="{{ route('admin.pesan.show',$p) }}">Buka</a></td></tr>@empty<tr><td colspan="5">Belum ada pesan.</td></tr>@endforelse</table>{{ $pesan->links() }}</div>
@endsection
