<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        // Eager loading: poli diambil sekaligus (menghindari masalah N+1)
        $query = Doctor::with('poli');

        // 1. SEARCH: nama ATAU kode dokter
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('doctor_code', 'like', "%{$search}%");
            });
        }

        // 2. FILTER berdasarkan Poli (foreign key poli_id)
        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        // 3. FILTER berdasarkan status aktif (hanya '1' atau '0' yang diterima)
        if ($request->filled('status') && in_array($request->status, ['1', '0'])) {
            $query->where('is_active', $request->status);
        }

        // 4. SORTING dengan whitelist kolom
        $allowedSorts = ['name', 'doctor_code'];

        $sort = in_array($request->sort, $allowedSorts)
            ? $request->sort
            : 'name';

        $direction = $request->direction === 'desc'
            ? 'desc'
            : 'asc';

        // 5. PAGINATION: 10 data per halaman, parameter tetap terbawa
        $doctors = $query
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        // Daftar poli untuk dropdown filter
        $polis = Poli::orderBy('name')->get();

        return view('dokter.index', compact('doctors', 'polis'));
    }

    public function create()
    {
        $polis = Poli::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dokter.create', compact('polis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_code' => ['required', 'string', 'max:255', 'unique:doctors,doctor_code'],
            'name' => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'is_active' => ['required', 'boolean'],
            'poli_id' => ['required', 'exists:polis,id'],
        ]);

        Doctor::create($validated);

        return redirect()
            ->route('dokter.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit(Doctor $doctor)
    {
        $polis = Poli::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dokter.edit', compact('doctor', 'polis'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'doctor_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('doctors', 'doctor_code')->ignore($doctor->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'is_active' => ['required', 'boolean'],
            'poli_id' => ['required', 'exists:polis,id'],
        ]);

        $doctor->update($validated);

        return redirect()
            ->route('dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }
}