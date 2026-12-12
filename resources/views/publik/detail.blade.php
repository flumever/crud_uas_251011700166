@extends('layouts.publik')
@section('content')
<a class="link-u" href="{{ route('katalog',['jenis'=>$alat->jenis]) }}">Back to {{ \App\Models\Alat::en($alat->jenis) }}</a>
<div class="row g-5 mt-0"><div class="col-md-5"><img class="photo big" src="{{ $alat->gambar_url ?? asset('assets/fallback.svg') }}" alt="{{ $alat->nama_alat }}"></div>
<div class="col-md-7 align-self-center"><span class="badge-a">{{ \App\Models\Alat::en($alat->status) }}</span><h1 class="display-5 mt-2">{{ $alat->nama_alat }}</h1><p class="sub">{{ $alat->merk }}</p><h2 style="color:var(--amber)">{{ $alat->rupiah }}</h2>
<div class="row g-3 my-2 spec">@foreach(['Item ID'=>$alat->kode,'Type'=>\App\Models\Alat::en($alat->jenis),'Condition'=>\App\Models\Alat::en($alat->kondisi),'Year'=>$alat->tahun_beli ?: '-'] as $k=>$v)<div class="col-6 col-lg-3"><small>{{ $k }}</small><b>{{ $v }}</b></div>@endforeach</div><p class="fs-5">{{ $alat->deskripsi }}</p><a class="btn btn-main px-4 py-2" href="#ask">Ask about this piece</a></div></div>
<div class="band" id="ask">@include('partials.form-pesan')</div>
@if($serupa->count())<h2 class="text-center mb-4">You may also like</h2><div class="row cards justify-content-center">@foreach($serupa as $a) @include('partials.card') @endforeach</div>@endif
@endsection
