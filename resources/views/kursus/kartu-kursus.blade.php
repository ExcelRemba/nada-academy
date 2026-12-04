<div class="course-grid catalog-grid">

    @forelse ($courses as $course)

        <article class="course-card">

            <img class="course-image"
                src="{{ $course->imageUrl() }}"
                alt="" width="720" height="270" loading="lazy" decoding="async">

            <span class="course-category">
                {{ $course->category }}
            </span>

            @if ($featured)
                <h3>{{ $course->name }}</h3>
            @else
                <h2>{{ $course->name }}</h2>
            @endif

            <p class="catalog-description">{{ $course->description }}</p>

            <div class="catalog-meta">
                <div class="course-info">
                    <span>{{ $course->level }}</span>
                    <span>{{ $course->duration }} menit</span>
                </div>
                <p><strong>Pengajar</strong> {{ $course->instructor }}</p>
            </div>

            <div class="catalog-actions">
                <div class="course-price">
                    Rp{{ number_format($course->price, 0, ',', '.') }}
                </div>
                <a href="{{ route('courses.show', $course) }}" class="button"
                    aria-label="Lihat detail {{ $course->name }}">
                    Lihat Detail
                </a>
            </div>
        </article>

    @empty

        <p>Belum ada kursus yang tersedia.</p>

    @endforelse

</div>
