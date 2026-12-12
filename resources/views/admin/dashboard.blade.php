@extends('layouts.admin')

@section('content')
    <div class="frame d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1>Halo, {{ auth()->user()->name }}</h1>
            <span>Ringkasan koleksi hari ini.</span>
        </div>
        <a class="btn btn-main" href="{{ route('admin.alat.create') }}">Tambah alat</a>
    </div>

    <div class="row g-3 my-2">
        @php
            $stats = [
                'Total alat' => $total,
                'Tersedia'   => $perStatus['Tersedia'] ?? 0,
                'Dipesan'    => $perStatus['Dipesan'] ?? 0,
                'Perawatan'  => $perStatus['Perawatan'] ?? 0,
            ];
        @endphp

        @foreach ($stats as $label => $value)
            <div class="col-6 col-lg-3">
                <div class="panel stat">
                    {{ $label }}
                    <b>{{ $value }}</b>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        @php
            $breakdowns = [
                'Kondisi barang' => $perKondisi,
                'Jenis alat'     => $perJenis,
            ];
        @endphp

        @foreach ($breakdowns as $heading => $items)
            <div class="col-lg-6">
                <div class="panel h-100">
                    <h2>{{ $heading }}</h2>
                    @foreach ($items as $label => $count)
                        <div class="d-flex justify-content-between mt-2">
                            <span>{{ $label }}</span>
                            <span>{{ $count }}</span>
                        </div>
                        <div class="bar">
                            <i style="width: {{ ($count / max($total, 1)) * 100 }}%;"></i>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="panel mt-3">
        <h2>Baru ditambahkan</h2>
        <div class="table-responsive">
            <table class="table align-middle m-0">
                <tbody>
                    @foreach ($terbaru as $item)
                        <tr>
                            <td class="thumb">@include('partials.foto', ['a' => $item])</td>
                            <td>{{ $item->nama_alat }}</td>
                            <td>{{ $item->merk }}</td>
                            <td>{{ $item->status }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-soft" href="{{ route('admin.alat.show', $item) }}">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

