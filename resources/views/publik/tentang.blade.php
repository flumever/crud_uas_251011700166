@extends('layouts.publik')
@section('content')
<h1 class="mb-4">Cara membeli</h1><div class="row g-3">@foreach(['Pilih instrumen'=>'Jelajahi koleksi dan saring menurut jenis atau status.','Periksa kondisinya'=>'Buka Lihat detail untuk kondisi, merk, dan tahun.','Datang dan coba'=>'Kunjungi toko untuk mencoba alat sebelum membeli.'] as $j=>$t)<div class="col-md-4"><div class="panel h-100"><h2>{{ $j }}</h2><p class="m-0">{{ $t }}</p></div></div>@endforeach</div>
@endsection
