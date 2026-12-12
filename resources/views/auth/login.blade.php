<!doctype html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="d-grid min-vh-100 p-3" style="place-items: center; background: var(--soft);">
    <form method="post"
          action="{{ route('login.proses') }}"
          class="panel p-4 p-md-5 text-center"
          style="width: min(420px, 100%); border-radius: 32px;">
        @csrf

        <div class="brand">THE RESONANCE</div>
        <p class="mb-4" style="color: var(--gold);">Masuk untuk mengelola koleksi</p>

        @if ($errors->any())
            <div class="alert alert-danger text-start" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="mb-3 text-start">
            <label for="username" class="visually-hidden">Username</label>
            <input id="username"
                   type="text"
                   name="username"
                   class="form-control @error('username') is-invalid @enderror"
                   placeholder="Username"
                   value="{{ old('username') }}"
                   autocomplete="username"
                   required
                   autofocus>
        </div>

        <div class="mb-3 text-start">
            <label for="password" class="visually-hidden">Password</label>
            <input id="password"
                   type="password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Password"
                   autocomplete="current-password"
                   required>
        </div>

        <div class="form-check text-start mb-4">
            <input id="ingat"
                   type="checkbox"
                   name="ingat"
                   class="form-check-input"
                   {{ old('ingat') ? 'checked' : '' }}>
            <label for="ingat" class="form-check-label">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn btn-main w-100 mb-3">
            Masuk
        </button>

        <a href="{{ route('beranda') }}">Kembali ke website</a>
    </form>

    @if (\Illuminate\Support\Facades\View::exists('partials.toast'))
        @include('partials.toast')
    @endif
</body>
</html>