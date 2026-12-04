<?php

namespace App\Http\Controllers;

use App\Models\Kursus;
use App\Models\Pendaftaran;

class PengendaliKursus extends Controller
{
    public function home()
    {
        $courses = Kursus::latest()->take(3)->get();
        $jumlahPendaftarPerKursus = Pendaftaran::query()
            ->selectRaw('course_id, COUNT(*) as total')
            ->groupBy('course_id')
            ->pluck('total', 'course_id');
        $daftarPeminatKursus = Kursus::query()
            ->orderBy('name')
            ->get()
            ->map(function (Kursus $course) use ($jumlahPendaftarPerKursus) {
                $course->registrations_total = (int) $jumlahPendaftarPerKursus->get($course->id, 0);

                return $course;
            })
            ->sortByDesc('registrations_total')
            ->values();
        $totalPendaftar = (int) $jumlahPendaftarPerKursus->sum();

        return view('beranda', compact('courses', 'daftarPeminatKursus', 'totalPendaftar'));
    }

    public function index()
    {
        $courses = Kursus::latest()->get();

        return view('kursus.katalog-kursus', compact('courses'));
    }

    public function show(Kursus $course)
    {
        $course->load('activityPhotos');

        return view('kursus.detail-kursus', compact('course'));
    }
}
