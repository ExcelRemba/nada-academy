@extends('kerangka.tata-letak')

@section('title', 'Kelola Kursus')

@section('content')
    <section class="section">
        <div class="container admin-dashboard">
            <header class="dashboard-header">
                <div>
                    <h1>Kelola Kursus</h1>
                    <p>{{ $courses->total() }} kursus di katalog</p>
                </div>

                <div class="dashboard-actions">
                    <a href="{{ route('admin.dashboard') }}" class="button dashboard-secondary">
                        Kembali ke Dashboard
                    </a>
                    <a href="{{ route('admin.courses.create') }}" class="button">Tambah Kursus</a>
                </div>
            </header>

            <section class="course-card dashboard-panel" aria-labelledby="course-list-heading">
                <h2 id="course-list-heading">Daftar Kursus</h2>

                @if (session('success'))
                    <p class="dashboard-message" role="status">{{ session('success') }}</p>
                @endif

                @if (session('error'))
                    <p class="dashboard-message" role="alert">{{ session('error') }}</p>
                @endif

                @forelse ($courses as $course)
                    <article class="dashboard-row">
                        <div class="admin-course-details">
                            <img src="{{ $course->imageUrl() }}"
                                alt="" width="80" height="52" loading="lazy">
                            <div>
                                <h3>{{ $course->name }}</h3>
                                <p>{{ $course->instructor }}</p>
                            </div>
                        </div>

                        <div class="dashboard-actions">
                            <a href="{{ route('admin.courses.edit', $course) }}"
                                class="button dashboard-secondary" aria-label="Edit {{ $course->name }}">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.courses.destroy', $course) }}"
                                onsubmit="return confirm('Hapus kursus ini dari katalog?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="button dashboard-delete"
                                    aria-label="Hapus {{ $course->name }}">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="dashboard-message">Belum ada kursus.</p>
                @endforelse

                @if ($courses->hasPages())
                    <nav class="dashboard-pagination" aria-label="Halaman daftar kursus">
                        @if ($courses->previousPageUrl())
                            <a href="{{ $courses->previousPageUrl() }}">Sebelumnya</a>
                        @endif
                        <span>{{ $courses->currentPage() }} / {{ $courses->lastPage() }}</span>
                        @if ($courses->nextPageUrl())
                            <a href="{{ $courses->nextPageUrl() }}">Berikutnya</a>
                        @endif
                    </nav>
                @endif
            </section>
        </div>
    </section>
@endsection
