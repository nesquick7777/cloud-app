@extends('layouts.app')

@section('title', 'Moje datoteke')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Moje datoteke</h1>
    <span class="text-muted">
        Slobodno: {{ Number::fileSize($user->remainingStorage(), 2) }} / {{ Number::fileSize($user->storage_limit) }}
    </span>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="d-flex gap-2">
            @csrf
            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" required>
            <button class="btn btn-primary text-nowrap"><i class="bi bi-upload"></i> Upload</button>
        </form>
        @error('file')
            <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="card">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Naziv</th>
                <th>Veličina</th>
                <th>Dodano</th>
                <th class="text-end">Akcije</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($documents as $document)
                <tr>
                    <td><i class="bi {{ $document->icon() }} fs-4 me-2"></i>{{ $document->original_name }}</td>
                    <td>{{ Number::fileSize($document->size, 1) }}</td>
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
                    <td colspan="4" class="text-center text-muted py-4">Još nemate uploadanih datoteka.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $documents->links() }}
</div>
@endsection