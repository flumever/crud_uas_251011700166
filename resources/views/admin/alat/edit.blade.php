@extends('layouts.admin')
@section('content')

<h1>Edit alat</h1><form class="panel" method="post" enctype="multipart/form-data" action="{{ route('admin.alat.update',$alat) }}">@csrf @method('PUT')

@include('admin.alat.form')</form>

@endsection
