<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        // Daftar status: kode di database => tulisan yang tampil
        $statuses = [
            'waiting' => 'Menunggu',
            'done' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];

        // Eager loading: pasien dan dokter diambil sekaligus (hindari N+1)
        $query = Registration::with(['patient', 'doctor']);

        // 1. SEARCH: nama pasien (kolom ada di tabel relasi, jadi pakai whereHas)
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // 2. FILTER dokter
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        // 3. FILTER status (hanya status yang dikenal yang diterima)
        if ($request->filled('status') && array_key_exists($request->status, $statuses)) {
            $query->where('status', $request->status);
        }

        // 4. FILTER tanggal pendaftaran
        if ($request->filled('date')) {
            $query->where('registration_date', $request->date);
        }

        // 5. SORTING tanggal: bawaan terbaru (desc), bisa diubah ke terlama (asc)
        $direction = $request->direction === 'asc' ? 'asc' : 'desc';

        // 6. PAGINATION: 10 data per halaman, parameter tetap terbawa
        $registrations = $query
            ->orderBy('registration_date', $direction)
            ->orderBy('id', $direction)
            ->paginate(10)
            ->withQueryString();

        // Untuk dropdown filter dokter
        $doctors = Doctor::orderBy('name')->get();

        return view('pendaftaran.index', compact('registrations', 'doctors', 'statuses'));
    }
}