@extends('kerangka.tata-letak')

@section('title', $course ? 'Edit Kursus' : 'Tambah Kursus')

@section('content')
    <section class="section">
        <div class="container admin-dashboard">
            <header class="dashboard-header">
                <div>
                    <h1>{{ $course ? 'Edit Kursus' : 'Tambah Kursus' }}</h1>
                    @if ($course)
                        <p>{{ $course->name }}</p>
                    @endif
                </div>
                <a href="{{ route('admin.courses.index') }}" class="button dashboard-secondary">
                    Kembali ke Kelola Kursus
                </a>
            </header>

            <div class="course-card">
                @if (session('success'))
                    <p role="status">{{ session('success') }}</p>
                    <p><a href="{{ route('courses.index') }}">Lihat Katalog Kursus</a></p>
                @endif

                <form class="admin-course-form" method="POST" enctype="multipart/form-data"
                    action="{{ $course ? route('admin.courses.update', $course) : route('admin.courses.store') }}">
                    @csrf
                    @if ($course)
                        @method('PATCH')
                    @endif

                    <div class="admin-course-fields">
                        @foreach ([
                            'name' => 'Nama kursus',
                            'category' => 'Kategori',
                            'instructor' => 'Nama pengajar',
                            'level' => 'Tingkat',
                        ] as $field => $label)
                            <div>
                                <label for="{{ $field }}">{{ $label }}</label>
                                <input id="{{ $field }}" name="{{ $field }}" type="text"
                                    value="{{ old($field, $course?->{$field}) }}" maxlength="255" required>
                                @error($field)
                                    <p role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach

                        <div class="admin-course-description">
                            <label for="description">Deskripsi</label>
                            <textarea id="description" name="description" rows="4"
                                maxlength="5000" required>{{ old('description', $course?->description) }}</textarea>
                            @error('description')
                                <p role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="duration">Durasi (menit)</label>
                            <input id="duration" name="duration" type="number"
                                value="{{ old('duration', $course?->duration) }}" min="1" max="600" required>
                            @error('duration')
                                <p role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="price">Biaya (rupiah)</label>
                            <input id="price" name="price" type="number"
                                value="{{ old('price', $course ? (int) $course->price : '') }}" min="0" max="9999999" required>
                            @error('price')
                                <p role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="admin-course-photo">
                        @if ($course)
                            <p>Foto saat ini</p>
                            <img src="{{ $course->imageUrl() }}" alt="Foto kursus {{ $course->name }}" width="720" height="270">
                        @endif
                        <label for="photo">{{ $course ? 'Ganti foto kursus' : 'Unggah foto kursus' }}</label>
                        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"
                            aria-describedby="photo-help">
                        <p id="photo-help">Opsional. Gunakan JPG, PNG, atau WebP hingga 2 MB.</p>
                        @error('photo')
                            <p role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <section class="admin-activity-photos admin-course-description" aria-labelledby="activity-photos-heading">
                        <div>
                            <h2 id="activity-photos-heading">Foto Kegiatan Les</h2>
                            <p>Unggah foto suasana belajar untuk kursus {{ $course?->name ?? 'ini' }}. Foto akan tampil di halaman detail kursus.</p>
                        </div>

                        <label for="activity_photos">Tambah foto kegiatan</label>
                        <input id="activity_photos" name="activity_photos[]" type="file"
                            accept="image/jpeg,image/png,image/webp" multiple
                            aria-describedby="activity-photos-help">
                        <p id="activity-photos-help">Pilih satu atau beberapa foto sekaligus. JPG, PNG, atau WebP, maksimal 2 MB per foto dan 10 foto sekali unggah.</p>
                        @error('activity_photos')
                            <p role="alert">{{ $message }}</p>
                        @enderror
                        @error('activity_photos.*')
                            <p role="alert">{{ $message }}</p>
                        @enderror

                        @if ($course && $course->activityPhotos->isNotEmpty())
                            <div class="admin-activity-grid">
                                @foreach ($course->activityPhotos as $activityPhoto)
                                    <article class="admin-activity-item">
                                        <img src="{{ $activityPhoto->imageUrl() }}"
                                            alt="Foto kegiatan kursus {{ $course->name }}">
                                        <div class="admin-activity-actions">
                                            <button type="submit" form="hapus-foto-kegiatan-{{ $activityPhoto->id }}"
                                                class="button dashboard-delete">Hapus foto</button>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <p class="activity-empty">Belum ada foto kegiatan untuk kursus ini.</p>
                        @endif
                    </section>

                    <div class="dashboard-actions admin-course-description">
                        <button type="submit" class="button">{{ $course ? 'Simpan Perubahan' : 'Simpan Kursus' }}</button>
                        <a href="{{ route('admin.courses.index') }}" class="button dashboard-secondary">Batal</a>
                    </div>
                </form>

                @if ($course)
                    @foreach ($course->activityPhotos as $activityPhoto)
                        <form id="hapus-foto-kegiatan-{{ $activityPhoto->id }}" method="POST"
                            action="{{ route('admin.courses.activity-photos.destroy', [$course, $activityPhoto]) }}"
                            onsubmit="return confirm('Hapus foto kegiatan ini?')">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endforeach
                @endif
            </div>
        </div>
    </section>
@endsection
