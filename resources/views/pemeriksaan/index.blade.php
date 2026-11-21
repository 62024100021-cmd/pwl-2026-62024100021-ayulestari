@extends('layouts.app')

@section('title', 'Pemeriksaan')

@section('content')
<div class="container">
    <h1>Pemeriksaan</h1>

    <p>
        Pasien yang menunggu pemeriksaan:
        <strong>{{ $registrations->total() }}</strong> pendaftaran.
    </p>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>No. Rekam Medis</th>
                <th>Pasien</th>
                <th>Keluhan</th>
                <th>Dokter</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($registrations as $registration)
                <tr>
                    <td>{{ $registrations->firstItem() + $loop->index }}</td>
                    <td>{{ $registration->registration_date }}</td>
                    <td>{{ $registration->patient?->medical_record_number ?? '-' }}</td>
                    <td>{{ $registration->patient?->name ?? '-' }}</td>
                    <td>{{ $registration->complaint ?? '-' }}</td>
                    <td>{{ $registration->doctor?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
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