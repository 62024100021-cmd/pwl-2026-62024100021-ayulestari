@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="container">
    <h1>Manajemen User</h1>

    <p>Menampilkan {{ $users->count() }} pengguna.</p>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                @php
                    $badgeClass = match ($user->role) {
                        'admin' => 'danger',
                        'doctor' => 'success',
                        default => 'primary',
                    };
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge text-bg-{{ $badgeClass }}">
                            {{ $user->role_label }}
                        </span>
                        <small class="text-muted">({{ $user->role }})</small>
                    </td>
                    <td>{{ $user->created_at?->format('d-m-Y') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data pengguna.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection