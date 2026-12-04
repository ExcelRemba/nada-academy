<?php

namespace App\Http\Controllers;

use App\Models\Kursus;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengendaliPendaftaran extends Controller
{
    public function store(Request $request, Kursus $course): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'name' => 'nama lengkap',
            'email' => 'email',
            'phone' => 'nomor telepon',
            'address' => 'alamat',
        ]);

        DB::transaction(function () use ($data, $course) {
            $participant = new Peserta;
            $participant->name = $data['name'];
            $participant->email = $data['email'];
            $participant->phone = $data['phone'];
            $participant->address = $data['address'] ?? null;
            $participant->save();

            $registration = new Pendaftaran;
            $registration->participant_id = $participant->id;
            $registration->course_id = $course->id;
            $registration->status = 'pending';
            $registration->save();
        });

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Pendaftaran berhasil. Status pendaftaranmu masih menunggu konfirmasi.');
    }
}
