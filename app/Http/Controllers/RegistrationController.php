<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Queue;          // model kita, BUKAN Illuminate\Support\Facades\Queue
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    /**
     * Daftar pendaftaran (search, filter, sorting, pagination).
     */
    public function index(Request $request)
    {
        // Daftar status diambil dari satu sumber: konstanta di Model
        $statuses = Registration::STATUSES;

        // Eager loading: pasien, dokter, dan antrean diambil sekaligus (hindari N+1)
        $query = Registration::with(['patient', 'doctor', 'queue']);

        // 1. SEARCH: nama pasien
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

        // 3. FILTER status (hanya status yang dikenal)
        if ($request->filled('status') && array_key_exists($request->status, $statuses)) {
            $query->where('status', $request->status);
        }

        // 4. FILTER tanggal pendaftaran
        if ($request->filled('date')) {
            $query->where('registration_date', $request->date);
        }

        // 5. SORTING: bawaan terbaru (desc)
        $direction = $request->direction === 'asc' ? 'asc' : 'desc';

        // 6. PAGINATION: 10 data per halaman
        $registrations = $query
            ->orderBy('registration_date', $direction)
            ->orderBy('id', $direction)
            ->paginate(10)
            ->withQueryString();

        // Untuk dropdown filter dokter
        $doctors = Doctor::orderBy('name')->get();

        return view('pendaftaran.index', compact('registrations', 'doctors', 'statuses'));
    }

    /**
     * Form pendaftaran: pilih pasien dan dokter AKTIF dari database.
     */
    public function create()
    {
        $patients = Patient::orderBy('name')->get();

        // Hanya dokter aktif yang ditampilkan di pilihan
        $doctors = Doctor::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('pendaftaran.create', compact('patients', 'doctors'));
    }

    /**
     * Simpan pendaftaran: Registration + Queue dalam SATU transaction.
     */
    public function store(Request $request)
    {
        // 1. VALIDATION: bentuk dan kelayakan input dasar
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id'  => ['required', 'exists:doctors,id'],
            'complaint'  => ['nullable', 'string', 'max:255'],
        ]);

        // 2. BUSINESS RULE: dokter yang tidak aktif tidak boleh dipilih
        $doctor = Doctor::findOrFail($validated['doctor_id']);

        if (! $doctor->is_active) {
            return back()
                ->withErrors(['doctor_id' => 'Dokter sedang tidak aktif.'])
                ->withInput();
        }

        // 3. TRANSACTION: Registration + Queue berhasil bersama atau batal bersama
        try {
            DB::transaction(function () use ($validated) {
                $today = now()->toDateString();

                $registration = Registration::create([
                    'patient_id'        => $validated['patient_id'],
                    'doctor_id'         => $validated['doctor_id'],
                    'registration_date' => $today,
                    'complaint'         => $validated['complaint'] ?? null,
                    'status'            => 'waiting',
                ]);

                // >>> UNTUK PRAKTIK SIMULASI KEGAGALAN (Tahap uji rollback):
                // hapus tanda // di bawah ini, uji, lalu beri // lagi / hapus.
                // throw new \Exception('SIMULASI GAGAL');

                Queue::create([
                    'registration_id' => $registration->id,
                    'queue_date'      => $today,
                    'queue_number'    => Queue::nextNumberFor($today),
                    'status'          => 'waiting',
                ]);
            });

            return redirect()
                ->route('pendaftaran.index')
                ->with('success', 'Pendaftaran berhasil dibuat.');

        } catch (\Throwable $e) {
            // Detail teknis dicatat di log, pengguna cukup melihat pesan wajar
            report($e);

            return back()
                ->with('error', 'Pendaftaran gagal diproses.')
                ->withInput();
        }
    }

    /**
     * Aksi "Mulai Pemeriksaan": hanya boleh dari status waiting.
     */
    public function start(Registration $registration)
    {
        // Business rule: cek status SAAT INI sebelum diubah
        if ($registration->status !== 'waiting') {
            return back()->with('error', 'Pendaftaran tidak dapat mulai diperiksa.');
        }

        // Business rule: dokter harus aktif untuk memproses
        if (! $registration->doctor?->is_active) {
            return back()->with('error', 'Dokter sedang tidak aktif.');
        }

        // Dua perubahan data -> satu transaction
        DB::transaction(function () use ($registration) {
            $registration->update(['status' => 'in_progress']);
            $registration->queue?->update(['status' => 'in_progress']);
        });

        return back()->with('success', 'Pemeriksaan dimulai.');
    }

    /**
     * Aksi "Selesaikan Pemeriksaan": hanya boleh dari status in_progress.
     */
    public function complete(Registration $registration)
    {
        if ($registration->status !== 'in_progress') {
            return back()->with('error', 'Pendaftaran tidak dapat diselesaikan.');
        }

        DB::transaction(function () use ($registration) {
            $registration->update(['status' => 'completed']);
            $registration->queue?->update(['status' => 'completed']);
        });

        return back()->with('success', 'Pemeriksaan selesai.');
    }
}