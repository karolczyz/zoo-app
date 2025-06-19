@extends('layouts.app')

@section('content')
<div class="container py-5 mt-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="fw-bold">Moje rezerwacje</h1>
                <a href="{{ route('user.dashboard') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left me-2"></i>Wróć do panelu
                </a>
            </div>
            <p class="text-muted">Przeglądaj i zarządzaj swoimi rezerwacjami.</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-tabs" id="reservationTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#upcoming" type="button" role="tab" aria-controls="upcoming" aria-selected="true">
                        <i class="bi bi-calendar-event me-2"></i>Nadchodzące rezerwacje
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="past-tab" data-bs-toggle="tab" data-bs-target="#past" type="button" role="tab" aria-controls="past" aria-selected="false">
                        <i class="bi bi-clock-history me-2"></i>Historia
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="upcoming" role="tabpanel" aria-labelledby="upcoming-tab">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white p-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Nadchodzące rezerwacje</h5>
                    <a href="{{ route('reservations.form') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>Nowa rezerwacja
                    </a>
                </div>
                <div class="card-body p-0">
                    @if(session('status'))
                        <div class="alert alert-success m-3">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if(isset($upcomingReservations) && count($upcomingReservations) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Nr rezerwacji</th>
                                        <th scope="col">Data wizyty</th>
                                        <th scope="col">Liczba biletów</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Akcje</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($upcomingReservations as $reservation)
                                    <tr>
                                        <td>#{{ $reservation->id }}</td>
                                        <td>{{ \Carbon\Carbon::parse($reservation->visit_date)->format('d.m.Y') }}</td>
                                        <td>{{ $reservation->participant_count ?? ($reservation->tickets->count() ?? 1) }}</td>
                                        <td>
                                            @if($reservation->status === 'confirmed')
                                                <span class="badge bg-success">Potwierdzona</span>
                                            @elseif($reservation->status === 'pending')
                                                <span class="badge bg-warning text-dark">Oczekująca</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($reservation->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('user.reservations.show', $reservation->id) }}" class="btn btn-outline-primary">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                @if($reservation->status !== 'cancelled' && $reservation->visit_date > \Carbon\Carbon::now())
                                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#cancelModal{{ $reservation->id }}">
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-5 text-center">
                            <div class="mb-4">
                                <i class="bi bi-calendar2-x text-muted" style="font-size: 4rem;"></i>
                            </div>
                            <h5>Nie masz nadchodzących rezerwacji</h5>
                            <p class="text-muted mb-4">Zaplanuj wizytę w naszym ZOO już dziś!</p>
                            <a href="{{ route('reservations.form') }}" class="btn btn-primary px-4 py-2">
                                <i class="bi bi-calendar-plus me-2"></i>Zarezerwuj wizytę
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="past" role="tabpanel" aria-labelledby="past-tab">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white p-4">
                    <h5 class="mb-0">Historia rezerwacji</h5>
                </div>
                <div class="card-body p-0">
                    @if(isset($pastReservations) && count($pastReservations) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Nr rezerwacji</th>
                                        <th scope="col">Data wizyty</th>
                                        <th scope="col">Liczba biletów</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Akcje</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pastReservations as $reservation)
                                    <tr>
                                        <td>#{{ $reservation->id }}</td>
                                        <td>{{ \Carbon\Carbon::parse($reservation->visit_date)->format('d.m.Y') }}</td>
                                        <td>{{ $reservation->participant_count ?? ($reservation->tickets->count() ?? 1) }}</td>
                                        <td>
                                            @if($reservation->status === 'cancelled')
                                                <span class="badge bg-danger">Anulowana</span>
                                            @elseif($reservation->status === 'completed')
                                                <span class="badge bg-secondary">Zrealizowana</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($reservation->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('user.reservations.show', $reservation->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-5 text-center">
                            <p class="text-muted mb-0">Nie masz historii rezerwacji.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if(isset($upcomingReservations))
    @foreach($upcomingReservations as $reservation)
        <div class="modal fade" id="cancelModal{{ $reservation->id }}" tabindex="-1" aria-labelledby="cancelModalLabel{{ $reservation->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="cancelModalLabel{{ $reservation->id }}">Potwierdź anulowanie</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Czy na pewno chcesz anulować rezerwację <strong>#{{ $reservation->id }}</strong> na dzień <strong>{{ \Carbon\Carbon::parse($reservation->visit_date)->format('d.m.Y') }}</strong>?</p>
                        <p class="text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Ta operacja jest nieodwracalna.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Zamknij</button>
                        <form action="{{ route('user.reservations.cancel', $reservation->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-danger">Anuluj rezerwację</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif
@endsection
