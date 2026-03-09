<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title ?? 'Kampus Akademik' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app" data-theme="light">
    <div class="bg-shapes" aria-hidden="true"></div>

    <header class="site-header">
        <div class="container header-grid">
            <a href="{{ route('home') }}" class="brand">
                <div class="brand__logo" aria-hidden="true"></div>
                <span class="brand__text">Kampus<span class="brand__accent">App</span></span>
            </a>

            <nav class="nav" aria-label="Main navigation">
                <a href="{{ route('home') }}" class="nav__link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('mahasiswa.index') }}" class="nav__link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">Mahasiswa</a>
                <a href="{{ route('dosen.index') }}" class="nav__link {{ request()->routeIs('dosen.*') ? 'active' : '' }}">Dosen</a>
                <a href="{{ route('matkul.index') }}" class="nav__link {{ request()->routeIs('matkul.*') ? 'active' : '' }}">Mata Kuliah</a>
            </nav>

            <button id="themeToggle" class="btn icon-btn" aria-label="Toggle theme" type="button">
                <span class="icon">🌙</span>
                <span class="sr-only">Toggle theme</span>
            </button>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="alert alert--success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert--error">
                <strong>Perhatian:</strong>
                <ul class="alert__list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <strong>KampusApp</strong>
                <p class="small">Sistem sederhana untuk mengelola akademik.</p>
            </div>
            <div class="small">© {{ date('Y') }} KampusApp • Dibangun dengan Laravel</div>
        </div>
    </footer>
</body>
</html>
