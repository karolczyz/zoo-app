@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold">Panel Użytkownika</h1>
            <p class="text-muted">Witaj, {{ Auth::user()->firstname }}! Zarządzaj swoim kontem, biletami i rezerwacjami.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-xl-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-person-fill text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                    <h4 class="card-title">Moje dane</h4>
                    <p class="card-text text-muted">Aktualizuj swoje dane osobowe i dane kontaktowe</p>
                </div>
                <div class="card-footer bg-white py-3 text-center border-0">
                    <a href="{{ route('user.profile.edit') }}" class="btn btn-outline-primary px-4">
                        <i class="bi bi-pencil me-2"></i>Edytuj profil
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-calendar-check text-success" style="font-size: 2.5rem;"></i>
                    </div>
                    <h4 class="card-title">Moje rezerwacje</h4>
                    <p class="card-text text-muted">Przeglądaj i zarządzaj swoimi rezerwacjami</p>
                </div>
                <div class="card-footer bg-white py-3 text-center border-0">
                    <a href="{{ route('user.reservations') }}" class="btn btn-outline-success px-4">
                        <i class="bi bi-eye me-2"></i>Zobacz rezerwacje
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-12 col-xl-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-ticket-perforated text-info" style="font-size: 2.5rem;"></i>
                    </div>
                    <h4 class="card-title">Moje bilety</h4>
                    <p class="card-text text-muted">Przeglądaj swoje bilety i sprawdź ich status</p>
                </div>
                <div class="card-footer bg-white py-3 text-center border-0">
                    <a href="{{ route('user.tickets') }}" class="btn btn-outline-info px-4">
                        <i class="bi bi-eye me-2"></i>Zobacz bilety
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white p-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Najbliższe rezerwacje</h5>
                    <a href="{{ route('user.reservations') }}" class="btn btn-sm btn-outline-primary">Zobacz wszystkie</a>
                </div>
                <div class="card-body p-0">
                    @if(count($upcomingReservations) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Data wizyty</th>
                                        <th scope="col">Liczba osób</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Przewodnik</th>
                                        <th scope="col">Akcje</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($upcomingReservations as $reservation)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($reservation->visit_date)->format('d.m.Y, H:i') }}</td>
                                        <td>{{ $reservation->group_size }}</td>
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
                                            @if($reservation->joinedGroupReservation && $reservation->joinedGroupReservation->guide)
                                                {{ $reservation->joinedGroupReservation->guide->firstname }} {{ $reservation->joinedGroupReservation->guide->lastname }}
                                            @else
                                                <span class="text-muted">Brak przewodnika</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('user.reservations.show', $reservation->id) }}" class="btn btn-sm btn-outline-primary">Szczegóły</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center">
                            <p class="mb-3">Nie masz żadnych nadchodzących rezerwacji.</p>
                            <a href="{{ route('reservations.form') }}" class="btn btn-primary">Zarezerwuj wizytę</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

        <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white p-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Moje bilety</h5>
                    <a href="{{ route('user.tickets') }}" class="btn btn-sm btn-outline-primary">Zobacz wszystkie</a>
                </div>
                <div class="card-body p-0">
                    @if(count($activeTickets) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Nr zamówienia</th>
                                        <th scope="col">Typ biletu</th>
                                        <th scope="col">Liczba</th>
                                        <th scope="col">Cena</th>
                                        <th scope="col">Status płatności</th>
                                        <th scope="col">Akcje</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activeTickets as $ticket)
                                    <tr>
                                        <td>{{ $ticket->order->order_number ?? 'Nr-'.$ticket->order_id }}</td>
                                        <td>{{ $ticket->ticketType->name ?? 'Standardowy' }}</td>
                                        <td>{{ $ticket->quantity }}</td>
                                        <td>{{ number_format($ticket->price, 2) }} zł</td>
                                        <td>
                                            @if($ticket->order->payment_status === 'paid')
                                                <span class="badge bg-success">Opłacony</span>
                                            @elseif($ticket->order->payment_status === 'pending')
                                                <span class="badge bg-warning text-dark">Oczekujący</span>
                                            @else
                                                <span class="badge bg-danger">Nieopłacony</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('user.tickets.show', $ticket->order_id) }}" class="btn btn-sm btn-outline-primary">Szczegóły</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center">
                            <p class="mb-3">Nie masz żadnych aktywnych biletów.</p>
                            <a href="{{ route('tickets.types') }}" class="btn btn-primary">Kup bilet</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white p-4">
                    <h5 class="mb-0">Statystyki</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-3 col-6">
                            <div class="text-center">
                                <div class="display-4 fw-bold text-primary">{{ $statistics['total_reservations'] }}</div>
                                <div class="text-muted">Wszystkich rezerwacji</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center">
                                <div class="display-4 fw-bold text-success">{{ $statistics['active_reservations'] }}</div>
                                <div class="text-muted">Aktywnych rezerwacji</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center">
                                <div class="display-4 fw-bold text-info">{{ $statistics['total_tickets'] }}</div>
                                <div class="text-muted">Wszystkich biletów</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center">
                                <div class="display-4 fw-bold text-warning">{{ $statistics['active_tickets'] }}</div>
                                <div class="text-muted">Aktywnych biletów</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }
</style>
@endsection
