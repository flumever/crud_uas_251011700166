@extends('layouts.publik')
@section('content')
<section class="hero"><img src="{{ asset('assets/images/22.jpg') }}" alt="Vintage organ">
<div><h1>Old soul, loud voice.</h1><p class="sub">Vintage instruments for people who still listen closely.</p><a class="btn btn-soft px-4 py-2" href="{{ route('katalog') }}">View the selection</a></div></section>
<div class="text-center mt-5 mb-4"><h2 class="mb-1">Latest arrivals</h2><a class="link-u" href="{{ route('katalog') }}">View all</a></div>
<div class="row cards">@forelse($terbaru as $a) @include('partials.card') @empty <p>No instruments yet.</p> @endforelse</div>
@endsection
