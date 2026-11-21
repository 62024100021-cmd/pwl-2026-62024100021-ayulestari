@extends('layouts.app')

@section('title', '403 Akses Ditolak')

@section('content')
<div class="container">
    <div class="text-center py-5">
        <h1 class="display-1 fw-bold text-danger">403</h1>
        <h3 class="mb-3">Akses Ditolak</h3>

        <p class="lead">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki akses ke halaman ini.' }}
        </p>

        @auth
            <p class="text-muted">
                Anda login sebagai
                <strong>{{ Auth::user()->name }}</strong>
                ({{ Auth::user()->role_label }}).
            </p>
        @endauth

        <a href="{{ route('dashboard') }}" class="btn btn-primary">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection