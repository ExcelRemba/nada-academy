<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Nada Academy</title>

    <link rel="stylesheet" href="{{ asset('css/gaya.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="container nav-content">

            <a href="{{ route('home') }}" class="logo">
                <span class="logo-mark" aria-hidden="true">♪</span>
                <span class="logo-wordmark">Nada <strong>Academy</strong></span>
            </a>

            <nav class="nav-links" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                <a href="{{ route('courses.index') }}" @if (request()->routeIs('courses.*')) aria-current="page" @endif>Kursus</a>
            </nav>

            @can('access-admin')
                <a href="{{ route('admin.dashboard') }}" class="nav-button"
                    @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                    Dashboard Admin
                </a>
            @else
                <a href="{{ route('login') }}" class="nav-button"
                    @if (request()->routeIs('login')) aria-current="page" @endif>
                    Login Admin
                </a>
            @endcan

        </div>
    </header>

    <main tabindex="-1">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h2 class="footer-brand"><span class="logo-mark" aria-hidden="true">♪</span> Nada Academy</h2>
                    <p>Kursus musik tatap muka untuk belajar dan mengembangkan keterampilan bermusik.</p>
                </div>

                <nav class="footer-links" aria-label="Navigasi footer">
                    <h2>Jelajahi</h2>
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('courses.index') }}">Katalog Kursus</a>
                </nav>

                @php
                    $address = config('academy.address');
                    $phone = config('academy.phone');
                    $email = config('academy.email');
                @endphp

                <section class="footer-contact" aria-labelledby="footer-contact-heading">
                    <h2 id="footer-contact-heading">Hubungi Kami</h2>
                    <address>
                        <dl>
                            <div>
                                <dt>Email</dt>
                                <dd>
                                    @if ($email)
                                        <a href="mailto:{{ $email }}">{{ $email }}</a>
                                    @else
                                        <span>Belum dicantumkan</span>
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt>Nomor HP</dt>
                                <dd>
                                    @if ($phone)
                                        <a href="tel:{{ preg_replace('/[^+0-9]/', '', $phone) }}">{{ $phone }}</a>
                                    @else
                                        <span>Belum dicantumkan</span>
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt>Alamat studio</dt>
                                <dd>{{ $address ?: 'Belum dicantumkan' }}</dd>
                            </div>
                        </dl>
                    </address>
                    @if ($address)
                        <details class="footer-map">
                            <summary>Lihat peta lokasi</summary>
                            <div class="footer-map-content">
                                <iframe
                                    title="Peta lokasi Nada Academy di {{ $address }}"
                                    src="https://www.google.com/maps?q={{ rawurlencode($address) }}&amp;output=embed"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen>
                                </iframe>
                                <a href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($address) }}"
                                    target="_blank" rel="noopener noreferrer">
                                    Buka di Google Maps
                                </a>
                            </div>
                        </details>
                    @endif
                </section>
            </div>
            <p class="footer-copyright">&copy; {{ date('Y') }} Nada Academy.</p>
        </div>
    </footer>

    @if (is_file(public_path('audio/sampai-jadi-debu.mp3')))
        <div class="music-player" hidden>
            <audio id="background-music" loop preload="none"
                src="{{ asset('audio/sampai-jadi-debu.mp3') }}"></audio>
            <button id="music-toggle" type="button" aria-label="Putar Sampai Jadi Debu">
                <span class="music-icon" aria-hidden="true"></span>
                <span>Sampai Jadi Debu</span>
            </button>
        </div>
        <script src="{{ asset('js/pemutar-musik.js') }}" defer></script>
    @endif

</body>
</html>
