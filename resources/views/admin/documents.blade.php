@extends('layouts.app')

@section('title', 'Sve datoteke')

@section('content')
<h1 class="h3 mb-3">Sve datoteke</h1>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Naziv</th>
                <th>Veličina</th>
                <th>Added By</th>
                <th>Dodano</th>
                <th class="text-end">Akcije</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($documents as $document)
                <tr>
                    <td><i class="bi {{ $document->icon() }} fs-4 me-2"></i>{{ $document->original_name }}</td>
                    <td>{{ Number::fileSize($document->size, 1) }}</td>
                    <td>{{ $document->user->first_name }} {{ $document->user->last_name }}
                        <span class="text-muted small">({{ $document->user->username }})</span></td>
                    <td>{{ $document->created_at->format('d.m.Y. H:i') }}</td>
                    <td class="text-end">
                        <a href="{{ route('documents.download', $document) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download"></i>
                        </a>
                        <form method="POST" action="{{ route('documents.destroy', $document) }}" class="d-inline"
                              onsubmit="return confirm('Obrisati datoteku?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Nema uploadanih datoteka.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $documents->links() }}
</div>
@endsection