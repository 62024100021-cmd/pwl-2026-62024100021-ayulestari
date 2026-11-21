<?php

namespace App\Http\Controllers;

use App\Models\Registration;

class ExaminationController extends Controller
{
    /**
     * Daftar pasien yang menunggu pemeriksaan (untuk Dokter dan Admin).
     */
    public function index()
    {
        $registrations = Registration::with(['patient', 'doctor'])
            ->where('status', 'waiting')
            ->orderBy('registration_date')
            ->orderBy('id')
            ->paginate(10);

        return view('pemeriksaan.index', compact('registrations'));
    }
}