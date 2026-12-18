@extends('layouts.app')

@section('title', 'Form Pendaftaran')

@section('content')
<div class="container">

    @include('partials.alerts')

    <form method="POST" action="{{ route('pendaftaran.store') }}">
        @csrf

        {{-- PASIEN --}}
        <div class="mb-3">
            <label for="patient_id" class="form-label">Pasien</label>
            <select name="patient_id" id="patient_id"
                    class="form-select @error('patient_id') is-invalid @enderror">
                <option value="">-- Pilih pasien --</option>
                @foreach ($patients as $patient)
                    <option value="{{ $patient->id }}"
                        @selected(old('patient_id') == $patient->id)>
                        {{ $patient->medical_record_number }} - {{ $patient->name }}
                    </option>
                @endforeach
            </select>
            @error('patient_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- DOKTER (hanya yang aktif) --}}
        <div class="mb-3">
            <label for="doctor_id" class="form-label">Dokter</label>
            <select name="doctor_id" id="doctor_id"
                    class="form-select @error('doctor_id') is-invalid @enderror">
                <option value="">-- Pilih dokter --</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}"
                        @selected(old('doctor_id') == $doctor->id)>
                        {{ $doctor->name }} ({{ $doctor->specialization }})
                    </option>
                @endforeach
            </select>
            @error('doctor_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- KELUHAN --}}
        <div class="mb-3">
            <label for="complaint" class="form-label">Keluhan (opsional)</label>
            <textarea name="complaint" id="complaint" rows="3"
                      class="form-control @error('complaint') is-invalid @enderror">{{ old('complaint') }}</textarea>
            @error('complaint')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <p class="text-muted">Nomor antrean ditentukan otomatis oleh sistem.</p>

        <button type="submit" class="btn btn-primary">Daftarkan</button>
        <a href="{{ route('pendaftaran.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection