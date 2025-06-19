@extends('layouts.admin')

@section('page-title', 'Panel zarządzania zwierzętami')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <button type="button" class="btn btn-primary d-flex align-items-center ms-auto" data-bs-toggle="modal" data-bs-target="#addAnimalModal">
            <i class="bi bi-plus-lg me-2"></i>
            <span>Dodaj nowe zwierzę</span>
        </button>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary mb-2 mb-md-0">Lista zwierząt</span></h6>

            <form action="{{ route('admin.animals.index') }}" method="GET" class="d-flex">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Szukaj..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Zdjęcie</th>
                            <th>Nazwa</th>
                            <th>Gatunek</th>
                            <th>Opis</th>
                            <th class="text-end">Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($animals as $animal)
                            <tr class="align-middle">
                                <td>{{ $animal->id }}</td>
                                <td>
                                    <div class="avatar-img rounded" style="width: 50px; height: 50px; overflow: hidden">
                                        @if($animal->image_path)
                                            <img src="{{ asset('storage/' . $animal->image_path) }}"
                                                alt="{{ $animal->name }}"
                                                class="img-fluid"
                                                style="object-fit: cover; width: 100%; height: 100%">
                                        @else
                                            <div class="avatar avatar-sm bg-secondary text-white rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $animal->name }}</div>
                                    <div class="small text-muted">Dodano: {{ $animal->created_at->format('d.m.Y') }}</div>
                                </td>
                                <td>{{ $animal->species }}</td>
                                <td>
                                    <div class="text-truncate" style="max-width: 250px;" title="{{ $animal->description }}">
                                        {{ Str::limit($animal->description, 50) }}
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-1"
                                                data-bs-toggle="modal" data-bs-target="#editAnimalModal{{ $animal->id }}"
                                                title="Edytuj">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#deleteAnimalModal{{ $animal->id }}"
                                                title="Usuń">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            @include('panels.admin.animals.update', ['animal' => $animal])
                            @include('panels.admin.animals.delete', ['animal' => $animal])

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="bi bi-emoji-frown text-muted" style="font-size: 3rem;"></i>
                                        <h5 class="mt-3">Brak zwierząt</h5>

                                        @if(request('search'))
                                            <p class="text-muted">Nie znaleziono zwierząt spełniających kryteria wyszukiwania.</p>
                                            <a href="{{ route('admin.animals.index') }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i>Wyczyść wyszukiwanie
                                            </a>
                                        @else
                                            <p class="text-muted">Nie znaleziono żadnych zwierząt w systemie.</p>
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addAnimalModal">
                                                <i class="bi bi-plus-lg me-1"></i>Dodaj pierwsze zwierzę
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($animals->count() > 0)
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div>
                        <p class="text-muted">Wyświetlanie {{ $animals->firstItem() }} - {{ $animals->lastItem() }} z {{ $animals->total() }} zwierząt</p>
                    </div>
                    <div>
                        {{ $animals->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@include('panels.admin.animals.create')

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = document.querySelectorAll('[title]');
        [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    });
</script>
@endpush
