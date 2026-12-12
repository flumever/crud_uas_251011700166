@extends('layouts.publik')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3"><h1 class="m-0">The collection <small class="fs-6">{{ $alat->total() }} results</small></h1>
<form class="d-flex gap-2"><input type="hidden" name="q" value="{{ request('q') }}"><input type="hidden" name="jenis" value="{{ request('jenis') }}"><select class="form-select" name="status" aria-label="Availability" onchange="this.form.submit()"><option value="">All availability</option>@foreach(\App\Models\Alat::STATUS as $s)<option value="{{ $s }}" @selected(request('status')==$s)>{{ \App\Models\Alat::en($s) }}</option>@endforeach</select></form></div>
<div class="row cards mb-4">@forelse($alat as $a) @include('partials.card') @empty <p>Nothing matches. Try another search.</p> @endforelse</div>{{ $alat->links() }}
@endsection
