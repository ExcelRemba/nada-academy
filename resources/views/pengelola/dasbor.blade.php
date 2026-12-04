@extends('kerangka.tata-letak')

@section('title', 'Dashboard Admin')

@section('content')
    <section class="section">
        <div class="container admin-dashboard">
            <header class="dashboard-header">
                <div>
                    <h1>Dashboard Admin</h1>
                    <p>Selamat datang, {{ auth()->user()->name }}.</p>
                </div>

                <div class="dashboard-actions">
                    <a href="{{ route('admin.courses.index') }}" class="button">Kelola Kursus</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="button dashboard-secondary">Keluar</button>
                    </form>
                </div>
            </header>

            <section class="course-card dashboard-panel" aria-labelledby="registration-heading">
                <h2 id="registration-heading">Daftar Pendaftaran</h2>

                @if (session('success'))
                    <p class="dashboard-message" role="status">{{ session('success') }}</p>
                @endif

                @error('status')
                    <p class="dashboard-message" role="alert">{{ $message }}</p>
                @enderror

                @forelse ($registrations as $registration)
                    <article class="dashboard-row">
                        <div>
                            <h3>{{ $registration->participant->name }}</h3>
                            <p>{{ $registration->course->name }} · #{{ $registration->id }}</p>
                            <span class="dashboard-status" data-status="{{ $registration->status }}">
                                {{ $statuses[$registration->status] ?? $registration->status }}
                            </span>
                        </div>

                        <form class="dashboard-status-form" method="POST"
                            action="{{ route('admin.registrations.update', $registration) }}">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="status-{{ $registration->id }}">Ubah status <span class="dashboard-reference">#{{ $registration->id }}</span></label>
                                <select id="status-{{ $registration->id }}" name="status" required>
                                    @foreach ($statuses as $value => $label)
                                        <option value="{{ $value }}" @selected($registration->status === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="button">Simpan Status</button>
                        </form>
                    </article>
                @empty
                    <p class="dashboard-message">Belum ada pendaftaran kursus.</p>
                @endforelse

                @if ($registrations->hasPages())
                    <nav class="dashboard-pagination" aria-label="Halaman pendaftaran">
                        @if ($registrations->previousPageUrl())
                            <a href="{{ $registrations->previousPageUrl() }}">Sebelumnya</a>
                        @endif
                        <span>{{ $registrations->currentPage() }} / {{ $registrations->lastPage() }}</span>
                        @if ($registrations->nextPageUrl())
                            <a href="{{ $registrations->nextPageUrl() }}">Berikutnya</a>
                        @endif
                    </nav>
                @endif
            </section>
        </div>
    </section>
@endsection
