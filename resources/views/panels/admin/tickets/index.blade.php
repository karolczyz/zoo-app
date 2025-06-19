@extends('layouts.admin')

@section('page-title', 'Panel zarządzania biletami')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <button type="button" class="btn btn-primary d-flex align-items-center ms-auto" data-bs-toggle="modal" data-bs-target="#addTicketModal">
            <i class="bi bi-ticket-perforated-fill me-2"></i>
            <span>Dodaj nowy bilet</span>
        </button>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary mb-2 mb-md-0">Lista biletów</h6>

            <form action="{{ route('admin.tickets.index') }}" method="GET" class="d-flex">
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
                            <th>Dane właściciela</th>
                            <th>Typ biletu</th>
                            <th>Ważność</th>
                            <th>Ilość / Cena</th>
                            <th>Status</th>
                            <th class="text-end">Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                            <tr class="align-middle">
                                <td>{{ $ticket->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-img rounded-circle bg-{{ $ticket->user_id ? 'primary' : 'secondary' }} text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            {{ substr($ticket->firstname, 0, 1) }}{{ substr($ticket->lastname, 0, 1) }}
                                        </div>
                                        <div class="ms-2">
                                            <div class="fw-medium">{{ $ticket->firstname }} {{ $ticket->lastname }}</div>
                                            <div class="small text-muted">{{ $ticket->email }}</div>
                                            @if($ticket->user_id)
                                                <div class="small text-primary">
                                                    <i class="bi bi-person-check"></i> Użytkownik zarejestrowany
                                                </div>
                                            @else
                                                <div class="small text-secondary">
                                                    <i class="bi bi-person"></i> Użytkownik niezarejestrowany
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $ticket->ticketType->name }}</td>
                                <td>
                                    <div>Od: {{ optional($ticket->valid_from)->format('d.m.Y') ?: $ticket->valid_from }}</div>
                                    <div>Do: {{ optional($ticket->valid_until)->format('d.m.Y') ?: $ticket->valid_until }}</div>
                                </td>
                                <td>
                                    <div>{{ $ticket->quantity }} szt.</div>
                                    <div class="fw-bold">{{ number_format($ticket->price, 2) }} zł</div>
                                </td>
                                <td>
                                    @if($ticket->used)
                                        <span class="badge bg-secondary">Wykorzystany</span>
                                    @elseif($ticket->valid_until < now())
                                        <span class="badge bg-danger">Wygasły</span>
                                    @else
                                        <span class="badge bg-success">Aktywny</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end">
                                       @if(!$ticket->used && $ticket->valid_from <= now() && $ticket->valid_until >= now())
                                            <button type="button" class="btn btn-sm btn-outline-success me-1"
                                                    data-bs-toggle="modal" data-bs-target="#markAsUsedModal{{ $ticket->id }}"
                                                    title="Oznacz jako wykorzystany">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                        @endif
                                        <button type="button" class="btn btn-sm btn-outline-primary me-1"
                                                data-bs-toggle="modal" data-bs-target="#editTicketModal{{ $ticket->id }}"
                                                title="Edytuj">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#deleteTicketModal{{ $ticket->id }}"
                                                title="Usuń"
                                                {{ $ticket->used ? 'disabled' : '' }}>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            @foreach($tickets as $ticket)
                                @include('panels.admin.Tickets.update', ['ticket' => $ticket])
                                @include('panels.admin.Tickets.delete', ['ticket' => $ticket])
                                @if(!$ticket->used && $ticket->valid_from <= now() && $ticket->valid_until >= now())
                                    @include('panels.admin.Tickets.mark-as-used', ['ticket' => $ticket])
                                @endif
                            @endforeach

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="bi bi-ticket-perforated text-muted" style="font-size: 3rem;"></i>
                                        <h5 class="mt-3">Brak biletów</h5>

                                        @if(request('search'))
                                            <p class="text-muted">Nie znaleziono biletów spełniających kryteria wyszukiwania.</p>
                                            <a href="{{ route('admin.tickets.index') }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i>Wyczyść wyszukiwanie
                                            </a>
                                        @else
                                            <p class="text-muted">Nie znaleziono żadnych biletów w systemie.</p>
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addTicketModal">
                                                <i class="bi bi-ticket-perforated-fill me-1"></i>Dodaj pierwszy bilet
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($tickets->count() > 0)
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div>
                        <p class="text-muted">Wyświetlanie {{ $tickets->firstItem() }} - {{ $tickets->lastItem() }} z {{ $tickets->total() }} biletów</p>
                    </div>
                    <div>
                        {{ $tickets->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@include('panels.admin.tickets.create')

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = document.querySelectorAll('[title]');
        [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    });
</script>
@endpush
