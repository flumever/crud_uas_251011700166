@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <h1>Data alat musik</h1>
        <div>
            <a class="btn btn-soft" target="_blank" href="{{ route('admin.alat.pdf') }}">Export PDF</a>
            <a class="btn btn-main" href="{{ route('admin.alat.create') }}">Tambah alat</a>
        </div>
    </div>

    <div class="panel table-responsive">
        <table id="tabel" class="table align-middle">
            <thead>
                <tr>
                    @foreach (['ID Alat', 'Gambar', 'Nama Alat', 'Jenis', 'Kondisi', 'Status', 'Merk', 'Harga', 'Aksi'] as $heading)
                        <th>{{ $heading }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($alat as $item)
                    <tr>
                        <td>{{ $item->kode }}</td>
                        <td>
                            <div class="thumb">
                                @include('partials.foto', ['a' => $item])
                            </div>
                        </td>
                        <td>{{ $item->nama_alat }}</td>
                        <td>{{ $item->jenis }}</td>
                        <td>{{ $item->kondisi }}</td>
                        <td>{{ $item->status }}</td>
                        <td>{{ $item->merk }}</td>
                        <td data-order="{{ $item->harga }}">{{ $item->rupiah }}</td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-soft" href="{{ route('admin.alat.show', $item) }}">Lihat</a>
                            <a class="btn btn-sm btn-main" href="{{ route('admin.alat.edit', $item) }}">Edit</a>
                            <form class="d-inline"
                                  method="post"
                                  action="{{ route('admin.alat.destroy', $item) }}"
                                  onsubmit="event.preventDefault(); hapus.f = this; hapus.showModal();">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <dialog id="hapus">
        <h2>Hapus alat ini?</h2>
        <p>Data yang dihapus tidak bisa dikembalikan.</p>
        <button type="button" class="btn btn-soft" onclick="hapus.close()">Batal</button>
        <button type="button" class="btn btn-danger" onclick="hapus.f.submit()">Ya, hapus</button>
    </dialog>
@endsection

