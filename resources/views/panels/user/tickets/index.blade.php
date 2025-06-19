@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold">Moje bilety</h1>
            <p class="text-muted">Zarządzaj swoimi biletami zakupionymi w naszym ZOO.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white p-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Wszystkie bilety</h5>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('tickets.types') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Kup nowy bilet
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            @if(isset($tickets) && is_object($tickets) && method_exists($tickets, 'count') && $tickets->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Numer zamówienia</th>
                            <th>Data wizyty</th>
                            <th>Typ biletu</th>
                            <th>Ilość</th>
                            <th>Cena</th>
                            <th>Status</th>
                            <th>Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tickets as $ticket)
                        <tr>
                            <td>
                                <strong>#{{ $ticket->order->order_number ?? 'Nr-'.$ticket->order_id }}</strong>
                                <div><small class="text-muted">{{ \Carbon\Carbon::parse($ticket->created_at)->format('d.m.Y') }}</small></div>
                            </td>
                            <td>{{ $ticket->order->visit_date ? \Carbon\Carbon::parse($ticket->order->visit_date)->format('d.m.Y') : 'Nie określono' }}</td>
                            <td>{{ $ticket->ticketType->name ?? 'Nieznany typ' }}</td>
                            <td>{{ $ticket->quantity }}</td>
                            <td>{{ number_format($ticket->price, 2) }} zł</td>
                            <td>
                                @if($ticket->order->payment_status === 'paid')
                                    <span class="badge bg-success">Opłacone</span>
                                @elseif($ticket->order->payment_status === 'pending')
                                    <span class="badge bg-warning text-dark">Oczekuje na płatność</span>
                                @elseif($ticket->order->payment_status === 'cancelled')
                                    <span class="badge bg-danger">Anulowane</span>
                                @elseif($ticket->order->payment_status === 'expired')
                                    <span class="badge bg-secondary">Wykorzystane</span>
                                @else
                                    <span class="badge bg-secondary">{{ $ticket->order->payment_status }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('user.tickets.show', $ticket->id) }}" class="btn btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    @if($ticket->order->payment_status === 'pending')
                                    <a href="{{ route('payment.tickets', $ticket->order_id) }}" class="btn btn-outline-success">
                                        <i class="bi bi-credit-card"></i>
                                    </a>
                                    @endif

                                    @if(
                                        $ticket->order->payment_status !== 'cancelled' &&
                                        $ticket->order->payment_status !== 'expired' &&
                                        $ticket->order->visit_date &&
                                        \Carbon\Carbon::parse($ticket->order->visit_date)->diffInHours(now()) > 24
                                    )
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#cancelModal{{ $ticket->id }}">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                    @endif
                                </div>

                                <div class="modal fade" id="cancelModal{{ $ticket->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Potwierdź anulowanie</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Czy na pewno chcesz anulować bilet <strong>#{{ $ticket->order->order_number ?? 'Nr-'.$ticket->order_id }}</strong> na dzień {{ $ticket->order->visit_date ? \Carbon\Carbon::parse($ticket->order->visit_date)->format('d.m.Y') : 'Nie określono' }}?</p>
                                                <div class="alert alert-info">
                                                    <i class="bi bi-info-circle-fill me-2"></i> Proszę pamiętać, że anulowanie biletu jest nieodwracalne i nie otrzymasz zwrotu pieniędzy.
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Nie, zachowaj bilet</button>
                                                <form action="{{ route('user.tickets.cancel', $ticket->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger">Tak, anuluj bilet</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                @if(method_exists($tickets, 'links'))
                    {{ $tickets->links() }}
                @endif
            </div>
            @else
            <div class="text-center py-5">
                <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" fill="#6c757d" class="bi bi-ticket-perforated-fill mb-3" viewBox="0 0 16 16">
                    <path d="M0 4.5A1.5 1.5 0 0 1 1.5 3h13A1.5 1.5 0 0 1 16 4.5V6a.5.5 0 0 1-.5.5 1.5 1.5 0 0 0 0 3 .5.5 0 0 1 .5.5v1.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 11.5V10a.5.5 0 0 1 .5-.5 1.5 1.5 0 1 0 0-3A.5.5 0 0 1 0 6z"/>
                    <path d="M4 5.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m0 5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8"/>
                </svg>
                <h4>Nie masz żadnych biletów</h4>
                <p class="text-muted">Kup bilet i odwiedź nasze ZOO już dziś!</p>
                <a href="{{ route('tickets.types') }}" class="btn btn-primary mt-3">Kup bilet</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
