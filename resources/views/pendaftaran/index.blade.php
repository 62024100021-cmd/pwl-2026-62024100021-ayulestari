@extends('layouts.app')

@section('title', 'Data Pendaftaran')

@section('content')
<div class="container">

    @include('partials.alerts')

    {{-- Tombol tambah: hanya untuk admin dan petugas pendaftaran --}}
    @if (Auth::user()->hasRole('admin', 'registration'))
        <a href="{{ route('pendaftaran.create') }}" class="btn btn-success mb-3">
            <i class="bi bi-plus-lg"></i> Daftarkan Pasien
        </a>
    @endif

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
                <th>No. Antrean</th>
                <th>No. Rekam Medis</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Keluhan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($registrations as $registration)
                <tr>
                    <td>{{ $registrations->firstItem() + $loop->index }}</td>
                    <td>{{ $registration->registration_date }}</td>
                    <td>{{ $registration->queue?->queue_number ?? '-' }}</td>
                    <td>{{ $registration->patient?->medical_record_number ?? '-' }}</td>
                    <td>{{ $registration->patient?->name ?? '-' }}</td>
                    <td>{{ $registration->doctor?->name ?? '-' }}</td>
                    <td>{{ $registration->complaint ?? '-' }}</td>
                    <td>
                        <span class="badge text-bg-{{ $registration->status_badge }}">
                            {{ $registration->status_label }}
                        </span>
                    </td>
                    <td>
                        {{-- Tombol aksi hanya untuk admin/dokter dan sesuai status --}}
                        @if (Auth::user()->hasRole('admin', 'doctor'))

                            @if ($registration->status === 'waiting')
                                <form method="POST"
                                      action="{{ route('pendaftaran.start', $registration) }}"
                                      class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-info">
                                        Mulai Periksa
                                    </button>
                                </form>
                            @endif

                            @if ($registration->status === 'in_progress')
                                <form method="POST"
                                      action="{{ route('pendaftaran.complete', $registration) }}"
                                      class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success">
                                        Selesaikan
                                    </button>
                                </form>
                            @endif

                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">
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