@extends('layouts.admin')

@section('page-title', 'Szczegóły rezerwacji #' . $reservation->id)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <p class="text-muted small mb-0">Ostatnia aktualizacja: {{ $reservation->updated_at->format('d.m.Y H:i') }}</p>
        </div>
        <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left me-1"></i>Powrót do listy
        </a>
    </div>

    <div class="mb-4">
        <div class="card bg-light border-0 shadow-sm">
            <div class="card-body py-3">
                <div class="d-flex align-items-center">
                    <div class="bg-white rounded-circle p-3 shadow-sm me-3">
                        <i class="bi {{
                            $reservation->status == 'pending' ? 'bi-hourglass text-warning' :
                            ($reservation->status == 'confirmed' ? 'bi-check-circle-fill text-success' :
                            ($reservation->status == 'cancelled' ? 'bi-x-circle-fill text-danger' : 'bi-check-all text-secondary'))
                        }} fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted">Status rezerwacji:</span>
                        <h4 class="mb-0 {{
                            $reservation->status == 'pending' ? 'text-warning' :
                            ($reservation->status == 'confirmed' ? 'text-success' :
                            ($reservation->status == 'cancelled' ? 'text-danger' : 'text-secondary'))
                        }}">
                            {{
                                $reservation->status == 'pending' ? 'Oczekująca' :
                                ($reservation->status == 'confirmed' ? 'Potwierdzona' :
                                ($reservation->status == 'cancelled' ? 'Anulowana' : 'Zakończona'))
                            }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-gradient py-3 d-flex align-items-center">
                    <i class="bi bi-gear-fill text-primary me-2"></i>
                    <h6 class="m-0 font-weight-bold text-primary">Akcje</h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap gap-3">
                        <button type="button" class="btn btn-primary btn-lg shadow-sm" data-bs-toggle="modal" data-bs-target="#editReservationModal{{ $reservation->id }}">
                            <i class="bi bi-pencil-square me-2"></i>Edytuj rezerwację
                        </button>
                        <button type="button" class="btn btn-danger btn-lg shadow-sm" data-bs-toggle="modal" data-bs-target="#deleteReservationModal{{ $reservation->id }}">
                            <i class="bi bi-trash3 me-2"></i>Usuń rezerwację
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header bg-white py-3 d-flex align-items-center border-bottom">
                    <i class="bi bi-info-circle-fill text-primary me-2"></i>
                    <h6 class="m-0 font-weight-bold text-primary">Informacje podstawowe</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <tbody>
                                <tr>
                                    <th class="bg-light" style="width: 30%">Identyfikator</th>
                                    <td class="fw-bold">{{ $reservation->id }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Data utworzenia</th>
                                    <td>{{ $reservation->created_at->format('d.m.Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Data wizyty</th>
                                    <td class="fw-bold text-primary">{{ $reservation->visit_date->format('d.m.Y') }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Liczba osób</th>
                                    <td>
                                        <span class="badge bg-primary rounded-pill">{{ $reservation->group_size }}</span>
                                        {{ $reservation->group_size > 1 ? 'osób' : 'osoba' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header bg-white py-3 d-flex align-items-center border-bottom">
                    <i class="bi bi-qr-code text-primary me-2"></i>
                    <h6 class="m-0 font-weight-bold text-primary">Kod QR rezerwacji</h6>
                </div>
                <div class="card-body p-0">
                    <div class="row g-0">
                        <div class="col-md-7 d-flex align-items-center justify-content-center p-4 border-end">
                            @if($reservation->qr_code)
                                <div class="position-relative qr-code-container">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($reservation->qr_code) }}";
                                        alt="Kod QR rezerwacji"
                                        class="img-fluid border p-2 rounded shadow-sm"
                                        style="max-width: 220px;">
                                    <div class="position-absolute top-0 end-0 bg-white rounded-circle p-1 m-2 shadow-sm">
                                        <span class="badge bg-success p-2 rounded-circle">
                                            <i class="bi bi-check-lg"></i>
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="bi bi-qr-code text-muted" style="font-size: 4rem;"></i>
                                    </div>
                                    <div class="alert alert-warning">
                                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                        Kod QR nie został jeszcze wygenerowany
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-5 p-4">
                            <div class="d-flex flex-column h-100">
                                <div>
                                    <h6 class="text-uppercase text-muted small mb-2">Identyfikator</h6>
                                    <div class="font-monospace fw-semibold text-primary mb-3 bg-light p-2 rounded">
                                        {{ $reservation->qr_code ?? 'RESERVATION-' . $reservation->id }}
                                    </div>

                                    <h6 class="text-uppercase text-muted small mb-2">Szczegóły</h6>
                                    <ul class="list-unstyled mb-4">
                                        <li class="mb-2 d-flex align-items-center">
                                            <i class="bi bi-calendar2-event text-primary me-2"></i>
                                            <span>{{ $reservation->visit_date->format('d.m.Y') }}</span>
                                        </li>
                                        <li class="d-flex align-items-center">
                                            <i class="bi bi-people text-primary me-2"></i>
                                            <span>{{ $reservation->group_size }} {{ $reservation->group_size > 1 ? 'osób' : 'osoba' }}</span>
                                        </li>
                                    </ul>
                                </div>

                                <div class="mt-auto">
                                    <a href="{{ $reservation->qr_code_url }}"
                                        download="rezerwacja-{{ $reservation->id }}.png"
                                        class="btn btn-primary w-100">
                                        <i class="bi bi-download me-2"></i>Pobierz kod QR
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($reservation->guide_requested && $reservation->joinedGroupReservation)
                <div class="card shadow mb-4 border-0 rounded-3">
                    <div class="card-header bg-white py-3 d-flex align-items-center border-bottom">
                        <i class="bi bi-people-fill text-primary me-2"></i>
                        <h6 class="m-0 font-weight-bold text-primary">Informacje o grupie z przewodnikiem</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <tbody>
                                    <tr>
                                        <th class="bg-light" style="width: 30%">ID grupy</th>
                                        <td class="font-monospace">{{ $reservation->joinedGroupReservation->group_id }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Przewodnik</th>
                                        <td>
                                            @if($reservation->joinedGroupReservation->guide)
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm me-3 bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-size: 18px;">
                                                        {{ substr($reservation->joinedGroupReservation->guide->firstname, 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">
                                                            {{ $reservation->joinedGroupReservation->guide->firstname }}
                                                            {{ $reservation->joinedGroupReservation->guide->lastname }}
                                                        </div>
                                                        <small class="text-muted">Przypisany przewodnik</small>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">Nie przypisano</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Dostępna pojemność</th>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                @php
                                                    $maxCapacity = 20;
                                                    $usedCapacity = $maxCapacity - $reservation->joinedGroupReservation->capacity;
                                                    $percentFull = ($usedCapacity / $maxCapacity) * 100;
                                                @endphp
                                                <div class="progress-bar {{ $percentFull > 80 ? 'bg-danger' : ($percentFull > 50 ? 'bg-warning' : 'bg-success') }}"
                                                    role="progressbar" style="width: {{ $percentFull }}%;"
                                                    aria-valuenow="{{ $usedCapacity }}" aria-valuemin="0" aria-valuemax="{{ $maxCapacity }}">
                                                    {{ $usedCapacity }}/{{ $maxCapacity }}
                                                </div>
                                            </div>
                                            <small class="text-muted mt-1 d-block">Pozostało miejsc: {{ $reservation->joinedGroupReservation->capacity }}</small>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header bg-white py-3 d-flex align-items-center border-bottom">
                    <i class="bi bi-person-fill text-primary me-2"></i>
                    <h6 class="m-0 font-weight-bold text-primary">Informacje o kliencie</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar avatar-md me-3 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 24px;">
                            {{ substr($reservation->user->firstname, 0, 1) }}
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">{{ $reservation->user->firstname }} {{ $reservation->user->lastname }}</h5>
                            <p class="text-muted mb-0">
                                <i class="bi bi-envelope me-1"></i>{{ $reservation->user->email }}
                            </p>
                            <p class="text-muted mb-0">
                                <i class="bi bi-calendar3 me-1"></i>Klient od {{ $reservation->user->created_at->format('d.m.Y') }}
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-sm">
                            <tbody>
                                <tr>
                                    <th class="bg-light" style="width: 40%">ID użytkownika</th>
                                    <td class="text-muted">{{ $reservation->user->id }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-ticket-perforated-fill text-primary me-2"></i>
                        <h6 class="m-0 font-weight-bold text-primary">Bilety</h6>
                    </div>
                    <span class="badge bg-primary rounded-pill px-3 py-2">{{ $reservation->tickets->count() }}</span>
                </div>
                <div class="card-body p-0">
                    @if($reservation->tickets->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($reservation->tickets as $ticket)
                                <div class="list-group-item border-0 border-bottom">
                                    <div class="d-flex w-100 justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1 fw-bold">{{ $ticket->ticketType->name }}</h6>
                                            <div class="d-flex align-items-center">
                                                <span class="badge {{ $ticket->is_used ? 'bg-secondary' : 'bg-success' }} me-2">
                                                    {{ $ticket->is_used ? 'Wykorzystany' : 'Aktywny' }}
                                                </span>
                                                <small class="text-muted">ID: {{ $ticket->id }}</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <h5 class="mb-0 text-primary fw-bold">{{ $ticket->price }} zł</h5>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-ticket-perforated-fill d-block mb-3" style="font-size: 3rem;"></i>
                            <h5>Brak biletów dla tej rezerwacji</h5>
                            <p class="mb-0">Bilety nie zostały jeszcze wygenerowane</p>
                        </div>
                    @endif
                </div>
                <div class="card-footer bg-white py-3 border-top">
                    <div class="d-grid">
                        @if($reservation->tickets->count() > 0)
                            <a href="{{ route('admin.tickets.index', ['reservation_id' => $reservation->id]) }}" class="btn btn-primary">
                                <i class="bi bi-ticket-detailed me-2"></i>Zarządzaj biletami
                            </a>
                        @else
                            <button class="btn btn-secondary" disabled>
                                <i class="bi bi-ticket-detailed me-2"></i>Zarządzaj biletami
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('panels.admin.reservations.update', ['reservation' => $reservation])
    @include('panels.admin.reservations.delete', ['reservation' => $reservation])
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editGuideRequestedCheckbox = document.getElementById('edit_guide_requested{{ $reservation->id }}');
        const editGuideSelect = document.querySelector('.edit-guide-select{{ $reservation->id }}');

        if (editGuideRequestedCheckbox && editGuideSelect) {
            editGuideRequestedCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    editGuideSelect.classList.remove('d-none');
                } else {
                    editGuideSelect.classList.add('d-none');
                }
            });
        }
    });
</script>
@endpush
