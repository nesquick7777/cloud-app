@extends('layouts.app')

@section('title', 'Korisnici')

@section('content')
<h1 class="h3 mb-3">Korisnici</h1>

<div class="card">
    <table class="table align-middle mb-0">
        <thead>
            <tr>
                <th>Korisnik</th>
                <th>Korisničko ime</th>
                <th>Datoteke</th>
                <th>Iskorišteno</th>
                <th style="width: 30%">Slobodno</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                @php
                    $used = $user->documents_sum_size ?? 0;
                    $percent = $user->storage_limit > 0 ? round($used / $user->storage_limit * 100) : 0;
                @endphp
                <tr>
                    <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->documents_count }}</td>
                    <td>{{ Number::fileSize($used, 1) }}</td>
                    <td>
                        {{ Number::fileSize(max(0, $user->storage_limit - $used), 2) }} / {{ Number::fileSize($user->storage_limit) }}
                        <div class="progress mt-1" style="height: 6px;">
                            <div class="progress-bar {{ $percent > 90 ? 'bg-danger' : '' }}" style="width: {{ $percent }}%"></div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection