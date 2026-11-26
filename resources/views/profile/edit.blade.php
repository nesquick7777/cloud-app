@extends('layouts.app')

@section('title', 'Moj profil')

@section('content')
@php
    $used = $user->usedStorage();
    $free = max(0, $user->storage_limit - $used);
    $percent = $user->storage_limit > 0 ? round($used / $user->storage_limit * 100) : 0;
@endphp

<h1 class="h3 mb-3">Moj profil</h1>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Korisničko ime</label>
                        <input type="text" class="form-control" value="{{ $user->username }}" disabled>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label">Ime</label>
                            <input type="text" id="first_name" name="first_name"
                                   value="{{ old('first_name', $user->first_name) }}"
                                   class="form-control @error('first_name') is-invalid @enderror" required>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Prezime</label>
                            <input type="text" id="last_name" name="last_name"
                                   value="{{ old('last_name', $user->last_name) }}"
                                   class="form-control @error('last_name') is-invalid @enderror" required>
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Adresa</label>
                        <input type="text" id="address" name="address"
                               value="{{ old('address', $user->address) }}"
                               class="form-control @error('address') is-invalid @enderror">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn btn-primary"><i class="bi bi-save"></i> Spremi</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h2 class="h5 mb-3"><i class="bi bi-hdd"></i> Prostor za pohranu</h2>
                <p class="fs-4 mb-0">{{ Number::fileSize($free, 2) }} / {{ Number::fileSize($user->storage_limit) }}</p>
                <p class="text-muted small">slobodno</p>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar {{ $percent > 90 ? 'bg-danger' : '' }}" style="width: {{ $percent }}%"></div>
                </div>
                <p class="small mt-2 mb-0">Iskorišteno: {{ Number::fileSize($used, 1) }} ({{ $percent }} %)</p>
            </div>
        </div>
    </div>
</div>
@endsection