<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\FotoKegiatanKursus;
use App\Models\Kursus;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class PengendaliKursus extends Controller
{
    public function index(): View
    {
        $courses = Kursus::latest('id')->paginate(10);

        return view('pengelola.kursus.daftar-kursus', compact('courses'));
    }

    public function create(): View
    {
        return view('pengelola.kursus.formulir-kursus', ['course' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $course = $this->saveKursus($request, new Kursus);

        return redirect()
            ->route('admin.courses.create')
            ->with('success', "Kursus {$course->name} berhasil ditambahkan.");
    }

    public function edit(Kursus $course): View
    {
        return view('pengelola.kursus.formulir-kursus', compact('course'));
    }

    public function update(Request $request, Kursus $course): RedirectResponse
    {
        $course = $this->saveKursus($request, $course);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', "Kursus {$course->name} berhasil diperbarui.");
    }

    public function deleteActivityPhoto(Kursus $course, FotoKegiatanKursus $photo): RedirectResponse
    {
        abort_unless($photo->course_id === $course->id, 404);

        $path = $photo->image_path;
        $photo->delete();
        $this->deletePhoto($path);

        return redirect()
            ->route('admin.courses.edit', $course)
            ->with('success', 'Foto kegiatan berhasil dihapus.');
    }

    public function destroy(Kursus $course): RedirectResponse
    {
        $activityPhotoPaths = $course->activityPhotos()->pluck('image_path');
        $deleted = DB::transaction(function () use ($course): ?Kursus {
            $lockedKursus = Kursus::query()->lockForUpdate()->findOrFail($course->id);

            if (Pendaftaran::query()->where('course_id', $lockedKursus->id)->exists()) {
                return null;
            }

            $lockedKursus->delete();

            return $lockedKursus;
        });

        if (! $deleted) {
            return redirect()
                ->route('admin.courses.index')
                ->with('error', 'Kursus tidak bisa dihapus karena sudah memiliki pendaftaran.');
        }

        $this->deletePhoto($deleted->image_path);
        foreach ($activityPhotoPaths as $path) {
            $this->deletePhoto($path);
        }

        return redirect()
            ->route('admin.courses.index')
            ->with('success', "Kursus {$deleted->name} berhasil dihapus.");
    }

    private function saveKursus(Request $request, Kursus $course): Kursus
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'instructor' => ['required', 'string', 'max:255'],
            'level' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'integer', 'min:1', 'max:600'],
            'price' => ['required', 'integer', 'min:0', 'max:9999999'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'activity_photos' => ['nullable', 'array', 'max:10'],
            'activity_photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [], [
            'photo' => 'foto kursus',
            'activity_photos.*' => 'foto kegiatan',
        ]);

        $upload = $data['photo'] ?? null;
        $activityUploads = $data['activity_photos'] ?? [];
        unset($data['photo']);
        unset($data['activity_photos']);
        $newPhoto = $upload?->store('', 'course_photos');

        try {
            [$course, $previousPhoto] = DB::transaction(function () use ($course, $data, $newPhoto): array {
                if ($course->exists) {
                    $course = Kursus::query()->lockForUpdate()->findOrFail($course->id);
                }

                $previousPhoto = $course->image_path;
                $course->fill($data);

                if ($newPhoto !== null) {
                    $course->image_path = $newPhoto;
                }

                $course->save();

                return [$course, $previousPhoto];
            });
        } catch (Throwable $exception) {
            $this->deletePhoto($newPhoto);
            throw $exception;
        }

        if ($newPhoto !== null) {
            $this->deletePhoto($previousPhoto);
        }

        foreach ($activityUploads as $activityUpload) {
            $path = $activityUpload->store('', 'course_photos');

            try {
                $course->activityPhotos()->create(['image_path' => $path]);
            } catch (Throwable $exception) {
                $this->deletePhoto($path);
                throw $exception;
            }
        }

        return $course;
    }

    private function deletePhoto(?string $path): void
    {
        if ($path === null) {
            return;
        }

        try {
            Storage::disk('course_photos')->delete($path);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
