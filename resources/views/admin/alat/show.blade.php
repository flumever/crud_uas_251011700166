@extends('layouts.admin')
@section('content')
<h1>{{ $alat->nama_alat }}</h1><div class="panel row g-4 m-0"><div class="col-md-4">@include('partials.foto',['a'=>$alat])</div><div class="col-md-8">@include('partials.info')
<a class="btn btn-main" href="{{ route('admin.alat.edit',$alat) }}">Edit</a> <a class="btn btn-soft" href="{{ route('admin.alat.index') }}">Kembali</a></div></div>
@endsection
