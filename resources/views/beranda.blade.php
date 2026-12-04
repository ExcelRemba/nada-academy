@extends('kerangka.tata-letak')

@section('title', 'Beranda')

@section('content')

<section class="hero">
    <video class="hero-background" autoplay muted loop playsinline preload="metadata" aria-hidden="true">
        <source src="{{ asset('videos/video-latar-beranda.mp4') }}" type="video/mp4">
    </video>
    <div class="container hero-content">

        <div>
            <span class="tagline">Kursus musik tatap muka</span>

            <h1>
                Temukan Irama,
                <span>Ciptakan Harmoni.</span>
            </h1>

            <p>
                Wujudkan impian bermusik bersama Nada Academy.
                Belajar berbagai alat musik dengan pengajar
                berpengalaman dalam pembelajaran tatap muka.
            </p>

            <a href="{{ route('courses.index') }}" class="button">
                Jelajahi Kursus
            </a>
        </div>

        <div class="hero-art">
            <div class="hero-record" aria-hidden="true"><span>♫</span></div>

        </div>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="section-heading">
            <span class="tagline">TENTANG KAMI</span>
            <h2>Kursus Musik Pilihan</h2>
            <p class="academy-intro">
                Nada Academy adalah tempat belajar musik tatap muka di Yogyakarta. Kami membantu pemula maupun
                pelajar tingkat menengah mengembangkan kemampuan bermusik melalui pilihan kursus alat musik,
                materi yang terarah, dan bimbingan instruktur.
            </p>
        </div>

        @include('kursus.kartu-kursus', ['featured' => true])

        <div class="center">
            <a href="{{ route('courses.index') }}" class="button">
                Lihat Semua Kursus
            </a>
        </div>

        <section class="interest-panel" aria-labelledby="interest-heading">
            <div class="interest-heading">
                <div>
                    <span class="tagline">DATA PENDAFTARAN</span>
                    <h2 id="interest-heading">Peminat Kursus</h2>
                    <p>Grafik ini menunjukkan jumlah pendaftaran yang tercatat untuk setiap kursus.</p>
                </div>
                <div class="interest-total">
                    <strong>{{ number_format($totalPendaftar, 0, ',', '.') }}</strong>
                    <span>Total pendaftar</span>
                </div>
            </div>

            @if ($totalPendaftar > 0 && $daftarPeminatKursus->isNotEmpty())
                <div class="interest-chart" role="list" aria-label="Jumlah pendaftar per kursus">
                    @foreach ($daftarPeminatKursus as $course)
                        @php
                            $percentage = (int) round(($course->registrations_total / $totalPendaftar) * 100);
                        @endphp
                        <div class="interest-row" role="listitem">
                            <div class="interest-label">
                                <span>{{ $course->name }}</span>
                                <strong>{{ number_format($course->registrations_total, 0, ',', '.') }} pendaftar · {{ $percentage }}%</strong>
                            </div>
                            <div class="interest-track" role="meter" aria-label="Peminat {{ $course->name }}"
                                aria-valuemin="0" aria-valuemax="{{ $totalPendaftar }}"
                                aria-valuenow="{{ $course->registrations_total }}">
                                <span style="width: {{ $percentage }}%"></span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="interest-empty">Grafik akan menampilkan data setelah pendaftaran kursus pertama tercatat.</p>
            @endif
        </section>

    </div>
</section>

@endsection
