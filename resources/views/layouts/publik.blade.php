<!doctype html>
<html lang="en">
<head>
    @include('partials.head')
    @stack('styles')
</head>
<body>
    <header style="background: var(--card); border-bottom: 1px solid var(--wood);">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3 py-3">
            <a class="brand" href="{{ route('beranda') }}">THE RESONANCE</a>

            <nav class="d-flex flex-wrap gap-4 align-items-center" aria-label="Primary navigation">
                @php
                    $navLinks = [
                        'beranda' => 'Home',
                        'katalog' => 'Collection',
                        'kontak'  => 'Contact',
                    ];
                @endphp

                @foreach ($navLinks as $routeName => $label)
                    <a class="nav-a {{ request()->routeIs($routeName . '*') ? 'on' : '' }}"
                       href="{{ route($routeName) }}">
                        {{ $label }}
                    </a>
                @endforeach

                <a class="btn btn-soft btn-sm" href="{{ route('login') }}">Login</a>
            </nav>
        </div>
    </header>

    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        @php
            $categories = ['Gitar', 'Keyboard', 'Drum', 'Amplifier', 'Mikrofon'];
        @endphp

        <div class="d-flex flex-wrap gap-2" role="group" aria-label="Instrument categories">
            @foreach ($categories as $jenis)
                <a class="chip {{ request('jenis') === $jenis ? 'on' : '' }}"
                   href="{{ route('katalog', ['jenis' => $jenis]) }}">
                    {{ \App\Models\Alat::en($jenis) }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('katalog') }}" method="get" class="d-flex gap-2">
            <label for="search-instruments" class="visually-hidden">Search instruments</label>
            <input id="search-instruments"
                   type="text"
                   name="q"
                   class="form-control"
                   value="{{ request('q') }}"
                   placeholder="Search instruments">
            <button type="submit" class="btn btn-main">Search</button>
        </form>
    </div>

    <main class="container py-3">
        @yield('content')
    </main>

    <footer class="text-center py-4 mt-4">
        <em>The Resonance. Old soul, loud voice.</em>
    </footer>

    <script src="{{ asset('assets/jquery.min.js') }}"></script>
    @stack('scripts')

    @if (\Illuminate\Support\Facades\View::exists('partials.toast'))
        @include('partials.toast')
    @endif
</body>
</html>