<!doctype html>
<html lang="id">
<head>
    @include('partials.head')
    <link href="{{ asset('assets/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-cream text-espresso">
<div class="d-md-flex min-vh-100">
    <aside class="side d-flex flex-column flex-shrink-0 p-3">
        <div class="brand fs-4 mb-3">THE RESONANCE</div>

        @php
            $menus = [
                'admin.dashboard'    => 'Dashboard',
                'admin.alat.index'   => 'Data alat musik',
                'admin.alat.create'  => 'Tambah alat',
                'admin.pesan.index'  => 'Pesan masuk',
            ];
            $jumlahPesanBaru = $jumlahPesanBaru ?? \App\Models\Pesan::where('status', 'Baru')->count();
        @endphp

        <nav class="d-flex flex-column gap-2">
            @foreach ($menus as $routeName => $label)
                <a class="btn text-start d-flex justify-content-between align-items-center {{ request()->routeIs($routeName) ? 'btn-main' : 'btn-soft' }}"
                   href="{{ route($routeName) }}">
                    <span>{{ $label }}</span>
                    @if ($routeName === 'admin.pesan.index' && $jumlahPesanBaru > 0)
                        <span class="badge-a">{{ $jumlahPesanBaru }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="mt-auto pt-4 d-flex flex-column gap-2">
            <a class="btn btn-soft text-start" href="{{ route('beranda') }}">Kembali ke website</a>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-logout w-100">Logout</button>
            </form>
        </div>
    </aside>

    <main class="flex-grow-1 p-4" style="min-width: 0;">
        @yield('content')
    </main>
</div>

@foreach (['jquery.min', 'jquery.dataTables.min', 'dataTables.bootstrap5.min'] as $js)
    <script src="{{ asset("assets/{$js}.js") }}"></script>
@endforeach

<script>
    $(function () {
        if ($('#tabel').length && $.fn.DataTable) {
            $('#tabel').DataTable({
                pageLength: 6,
                lengthChange: false,
                language: {
                    search: 'Cari:',
                    info: '_START_ sampai _END_ dari _TOTAL_ alat',
                    zeroRecords: 'Alat tidak ditemukan',
                    paginate: {
                        previous: 'Sebelumnya',
                        next: 'Berikutnya'
                    }
                }
            });
        }
    });
</script>

@stack('scripts')
@include('partials.toast')
</body>
</html>