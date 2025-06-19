@extends('layouts.admin')

@section('page-title', 'Panel zarządzania rodzajami biletów')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <button type="button" class="btn btn-primary d-flex align-items-center ms-auto" data-bs-toggle="modal" data-bs-target="#addTicketTypeModal">
            <i class="bi bi-plus-circle me-2"></i>
            <span>Dodaj nowy rodzaj biletu</span>
        </button>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary mb-2 mb-md-0">Lista rodzajów biletów</h6>

            <form action="{{ route('admin.ticket-types.index') }}" method="GET" class="d-flex">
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
                            <th>Nazwa</th>
                            <th>Cena</th>
                            <th>Opis</th>
                            <th class="text-end">Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ticketTypes as $ticketType)
                            <tr class="align-middle">
                                <td>{{ $ticketType->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-img rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="bi bi-ticket-perforated"></i>
                                        </div>
                                        <div class="ms-2">
                                            <div class="fw-medium">{{ $ticketType->name }}</div>
                                            <div class="small text-muted">Utworzono: {{ $ticketType->created_at->format('d.m.Y') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ number_format($ticketType->price, 2) }} zł</td>
                                <td>{{ Str::limit($ticketType->description, 100) }}</td>
                                <td>
                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-1"
                                                data-bs-toggle="modal" data-bs-target="#editTicketTypeModal{{ $ticketType->id }}"
                                                title="Edytuj">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#deleteTicketTypeModal{{ $ticketType->id }}"
                                                title="Usuń">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            @include('panels.admin.ticket-types.update', ['ticketType' => $ticketType])
                            @include('panels.admin.ticket-types.delete', ['ticketType' => $ticketType])

                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="bi bi-ticket-perforated text-muted" style="font-size: 3rem;"></i>
                                        <h5 class="mt-3">Brak rodzajów biletów</h5>

                                        @if(request('search'))
                                            <p class="text-muted">Nie znaleziono rodzajów biletów spełniających kryteria wyszukiwania.</p>
                                            <a href="{{ route('admin.ticket-types.index') }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i>Wyczyść wyszukiwanie
                                            </a>
                                        @else
                                            <p class="text-muted">Nie znaleziono żadnych rodzajów biletów w systemie.</p>
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addTicketTypeModal">
                                                <i class="bi bi-plus-circle me-1"></i>Dodaj pierwszy rodzaj biletu
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($ticketTypes->count() > 0)
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div>
                        <p class="text-muted">Wyświetlanie {{ $ticketTypes->firstItem() }} - {{ $ticketTypes->lastItem() }} z {{ $ticketTypes->total() }} rodzajów biletów</p>
                    </div>
                    <div>
                        {{ $ticketTypes->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@include('panels.admin.ticket-types.create')

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = document.querySelectorAll('[title]');
        [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

        @if(session('modal_id'))
            var modal = new bootstrap.Modal(document.getElementById('{{ session('modal_id') }}'));
            modal.show();
        @endif
    });
</script>
@endpush
