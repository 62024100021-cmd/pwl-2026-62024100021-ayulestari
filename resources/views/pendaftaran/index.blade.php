@extends('layouts.app')

@section('title', 'Data Pendaftaran')

@section('content')
<div class="container">
    <h1>Data Pendaftaran</h1>

    {{-- ===== FORM SEARCH, FILTER, DAN SORTING ===== --}}
    <form method="GET" action="{{ route('pendaftaran.index') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control"
                   placeholder="Cari nama pasien">
        </div>

        <div class="col-md-2">
            <select name="doctor_id" class="form-select">
                <option value="">Semua Dokter</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}"
                        @selected(request('doctor_id') == $doctor->id)>
                        {{ $doctor->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach ($statuses as $kode => $label)
                    <option value="{{ $kode }}"
                        @selected(request('status') === $kode)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <input type="date"
                   name="date"
                   value="{{ request('date') }}"
                   class="form-control">
        </div>

        <div class="col-md-2">
            <select name="direction" class="form-select">
                <option value="desc" @selected(request('direction', 'desc') === 'desc')>Terbaru</option>
                <option value="asc" @selected(request('direction') === 'asc')>Terlama</option>
            </select>
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Terapkan</button>
            <a href="{{ route('pendaftaran.index') }}" class="btn btn-secondary">Reset Filter</a>
        </div>
    </form>

    {{-- INFORMASI HASIL --}}
    <p>
        Menampilkan {{ $registrations->count() }} dari {{ $registrations->total() }} data
        @if (request('search'))
            untuk pasien <strong>{{ request('search') }}</strong>
        @endif
        .
    </p>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>No. Rekam Medis</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Keluhan</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($registrations as $registration)
                @php
                    $badgeClass = match ($registration->status) {
                        'done' => 'success',
                        'cancelled' => 'danger',
                        default => 'warning',
                    };
                @endphp
                <tr>
                    <td>{{ $registrations->firstItem() + $loop->index }}</td>
                    <td>{{ $registration->registration_date }}</td>
                    <td>{{ $registration->patient?->medical_record_number ?? '-' }}</td>
                    <td>{{ $registration->patient?->name ?? '-' }}</td>
                    <td>{{ $registration->doctor?->name ?? '-' }}</td>
                    <td>{{ $registration->complaint ?? '-' }}</td>
                    <td>
                        <span class="badge text-bg-{{ $badgeClass }}">
                            {{ $statuses[$registration->status] ?? $registration->status }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">
                        @if (request()->anyFilled(['search', 'doctor_id', 'status', 'date']))
                            Tidak ada pendaftaran yang sesuai dengan pencarian atau filter.
                        @else
                            Belum ada data pendaftaran.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $registrations->links() }}
    </div>
</div>
@endsection