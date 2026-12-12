@extends('layouts.admin')

@section('content')
    <h1>Tambah alat</h1>

    <form class="panel" method="post" enctype="multipart/form-data" action="{{ route('admin.alat.store') }}">
        @csrf
        @include('admin.alat.form')
    </form>
@endsection