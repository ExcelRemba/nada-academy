@extends('kerangka.tata-letak')

@section('title', $course->name)

@section('content')
    <section class="page-header">
        <div class="container">
            <span class="tagline">{{ $course->category }}</span>
            <h1>{{ $course->name }}</h1>
            <p>{{ $course->description }}</p>
        </div>
    </section>

    <section class="section course-enrollment-section">
        <div class="container">
            <div class="course-enrollment-grid">
                <section class="course-card course-summary-card" aria-labelledby="course-info-heading">
                    <header class="detail-card-heading">
                        <span class="detail-icon" aria-hidden="true">♫</span>
                        <div>
                            <span class="tagline">RINGKASAN PROGRAM</span>
                            <h2 id="course-info-heading">Informasi Kursus</h2>
                        </div>
                    </header>

                    <dl class="course-summary-list">
                        <div>
                            <dt>Pengajar</dt>
                            <dd>{{ $course->instructor }}</dd>
                        </div>
                        <div>
                            <dt>Tingkat</dt>
                            <dd><span class="course-level-badge">{{ $course->level }}</span></dd>
                        </div>
                        <div>
                            <dt>Durasi</dt>
                            <dd>{{ $course->duration }} menit per sesi</dd>
                        </div>
                    </dl>

                    <div class="course-summary-price">
                        <span>Biaya kursus</span>
                        <strong>Rp{{ number_format($course->price, 0, ',', '.') }}</strong>
                    </div>

                    <a href="{{ route('courses.index') }}" class="button course-summary-cta">Kembali ke katalog kursus</a>
                </section>

                <section class="course-card enrollment-card" id="form-pendaftaran" aria-labelledby="registration-heading">
                    <header class="detail-card-heading enrollment-heading">
                        <span class="tagline">MULAI BELAJAR MUSIK</span>
                        <h2 id="registration-heading">Daftar {{ $course->name }}</h2>
                        <p>Isi data berikut. Tim Nada Academy akan menerima informasi pendaftaran Anda.</p>
                    </header>

                    @if (session('success'))
                        <p class="registration-notice" role="status">{{ session('success') }}</p>
                    @endif

                    <form class="registration-form registration-form-grid" method="POST"
                        action="{{ route('registrations.store', $course) }}">
                        @csrf

                        <div>
                            <label for="name">Nama lengkap</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}"
                                autocomplete="name" maxlength="255" placeholder="Contoh: Nama Anda" required>
                            @error('name')
                                <p class="form-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}"
                                autocomplete="email" maxlength="255" placeholder="nama@email.com" required>
                            @error('email')
                                <p class="form-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone">Nomor telepon</label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}"
                                autocomplete="tel" maxlength="30" placeholder="08xxxxxxxxxx" required>
                            @error('phone')
                                <p class="form-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="address">Alamat <span>(opsional)</span></label>
                            <textarea id="address" name="address" rows="3" maxlength="1000"
                                autocomplete="street-address" placeholder="Kota atau alamat tempat tinggal">{{ old('address') }}</textarea>
                            @error('address')
                                <p class="form-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="button registration-submit">Kirim Pendaftaran</button>
                        <p class="registration-footnote">Dengan mengirim formulir, data Anda akan diteruskan kepada admin untuk ditindaklanjuti.</p>
                    </form>
                </section>
            </div>
        </div>
    </section>

    <section class="section activity-gallery-section" aria-labelledby="activity-gallery-heading">
        <div class="container">
            <header class="section-heading">
                <span class="tagline">SUASANA BELAJAR</span>
                <h2 id="activity-gallery-heading">Kegiatan Les {{ $course->name }}</h2>
                <p>Lihat beberapa momen kegiatan belajar bersama instruktur Nada Academy.</p>
            </header>

            @if ($course->activityPhotos->isNotEmpty())
                <div class="activity-gallery">
                    @foreach ($course->activityPhotos as $index => $activityPhoto)
                        <figure class="activity-photo">
                            <img src="{{ $activityPhoto->imageUrl() }}"
                                alt="Kegiatan les {{ $course->name }} di Nada Academy, foto {{ $index + 1 }}"
                                loading="lazy">
                            <figcaption>Sesi belajar {{ $course->name }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            @else
                <p class="activity-gallery-empty">Foto kegiatan untuk kursus ini akan ditampilkan di sini setelah diunggah oleh admin.</p>
            @endif
        </div>
    </section>
    
@endsection
