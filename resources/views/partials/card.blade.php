<div class="col-6 col-lg-3"><a class="card-a h-100 d-flex flex-column" href="{{ route('katalog.detail',$a) }}">@include('partials.foto')
<h3 class="card-name">{{ $a->nama_alat }}</h3><div class="mb-2">{{ $a->merk }}</div><div class="card-price mb-2">{{ $a->rupiah }}</div>
<div class="d-flex justify-content-between flex-wrap gap-2 mt-auto"><span>{{ \App\Models\Alat::en($a->status) }}</span><span class="link-u">Details</span></div></a></div>
