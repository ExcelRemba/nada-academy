<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengendaliPendaftaran extends Controller
{
    private const STATUSES = [
        'pending' => 'Menunggu',
        'accepted' => 'Diterima',
        'rejected' => 'Ditolak',
    ];

    public function index(): View
    {
        $registrations = Pendaftaran::with(['participant', 'course'])
            ->latest('id')
            ->paginate(10);

        return view('pengelola.dasbor', [
            'registrations' => $registrations,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, Pendaftaran $registration): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
        ], [
            'status.required' => 'Pilih status pendaftaran.',
            'status.in' => 'Status pendaftaran tidak valid.',
        ]);

        $registration->status = $data['status'];
        $registration->save();

        return back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}
