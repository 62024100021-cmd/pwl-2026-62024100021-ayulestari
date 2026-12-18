@extends('layouts.app')

@section('title', 'Pemeriksaan')

@section('content')
<div class="container">

    @include('partials.alerts')

    <p>
        Pasien yang menunggu atau sedang diperiksa:
        <strong>{{ $registrations->total() }}</strong> pendaftaran.
    </p>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>No. Antrean</th>
                <th>No. Rekam Medis</th>
                <th>Pasien</th>
                <th>Keluhan</th>
                <th>Dokter</th>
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
                    <td>{{ $registration->complaint ?? '-' }}</td>
                    <td>{{ $registration->doctor?->name ?? '-' }}</td>
                    <td>
                        <span class="badge text-bg-{{ $registration->status_badge }}">
                            {{ $registration->status_label }}
                        </span>
                    </td>
                    <td>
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
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">
                        Tidak ada pasien yang menunggu pemeriksaan.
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