@extends('layouts.admin')

@section('page-title', 'Panel zarządzania rezerwacjami')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <button type="button" class="btn btn-primary d-flex align-items-center ms-auto" data-bs-toggle="modal" data-bs-target="#addReservationModal">
            <i class="bi bi-plus-circle me-2"></i>
            <span>Dodaj nową rezerwację</span>
        </button>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary mb-2 mb-md-0">Lista rezerwacji</h6>

            <form action="{{ route('admin.reservations.index') }}" method="GET" class="d-flex">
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
                            <th>Klient</th>
                            <th>Data wizyty</th>
                            <th>Liczba osób</th>
                            <th>Status</th>
                            <th>Przewodnik</th>
                            <th>Data rezerwacji</th>
                            <th class="text-end">Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $reservation)
                            <tr class="align-middle">
                                <td>{{ $reservation->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-img rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            {{ substr($reservation->user->firstname, 0, 1) }}{{ substr($reservation->user->lastname, 0, 1) }}
                                        </div>
                                        <div class="ms-2">
                                            <div class="fw-medium">{{ $reservation->user->firstname }} {{ $reservation->user->lastname }}</div>
                                            <div class="small text-muted">{{ $reservation->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $reservation->visit_date->format('d.m.Y') }}</td>
                                <td>{{ $reservation->group_size }}</td>
                                <td>
                                    @if($reservation->status == 'pending')
                                        <span class="badge bg-warning text-dark">Oczekująca</span>
                                    @elseif($reservation->status == 'confirmed')
                                        <span class="badge bg-success">Potwierdzona</span>
                                    @elseif($reservation->status == 'cancelled')
                                        <span class="badge bg-danger">Anulowana</span>
                                    @elseif($reservation->status == 'completed')
                                        <span class="badge bg-secondary">Zakończona</span>
                                    @endif
                                </td>
                                <td>
                                    @if($reservation->guide_requested && $reservation->joinedGroupReservation && isset($reservation->joinedGroupReservation->guide))
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-img rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                {{ substr($reservation->joinedGroupReservation->guide->firstname, 0, 1) }}{{ substr($reservation->joinedGroupReservation->guide->lastname, 0, 1) }}
                                            </div>
                                            <div class="ms-2">
                                                <div class="fw-medium">
                                                    {{ $reservation->joinedGroupReservation->guide->firstname }}
                                                    {{ $reservation->joinedGroupReservation->guide->lastname }}
                                                </div>
                                                <div class="small text-success">
                                                    <i class="bi bi-check-circle-fill me-1"></i>Przypisany
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="badge bg-light text-secondary border">
                                            <i class="bi bi-person-x me-1"></i>Bez przewodnika
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $reservation->created_at->format('d.m.Y H:i') }}</td>
                                <td>
                                    <div class="d-flex justify-content-end">
                                        <a href="{{ route('admin.reservations.show', $reservation->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Szczegóły">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-success me-1"
                                                data-bs-toggle="modal" data-bs-target="#editReservationModal{{ $reservation->id }}"
                                                title="Edytuj">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#deleteReservationModal{{ $reservation->id }}"
                                                title="Usuń">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                                        <h5 class="mt-3">Brak rezerwacji</h5>

                                        @if(request('search'))
                                            <p class="text-muted">Nie znaleziono rezerwacji spełniających kryteria wyszukiwania.</p>
                                            <a href="{{ route('admin.reservations.index') }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i>Wyczyść wyszukiwanie
                                            </a>
                                        @else
                                            <p class="text-muted">Nie znaleziono żadnych rezerwacji w systemie.</p>
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addReservationModal">
                                                <i class="bi bi-plus-circle me-1"></i>Dodaj pierwszą rezerwację
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($reservations->count() > 0)
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div>
                        <p class="text-muted">Wyświetlanie {{ $reservations->firstItem() }} - {{ $reservations->lastItem() }} z {{ $reservations->total() }} rezerwacji</p>
                    </div>
                    <div>
                        {{ $reservations->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@include('panels.admin.reservations.create')

@foreach($reservations as $reservation)
    @include('panels.admin.reservations.update', ['reservation' => $reservation])
    @include('panels.admin.reservations.delete', ['reservation' => $reservation])
@endforeach
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = document.querySelectorAll('[title]');
        [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    });
</script>
@endpush
