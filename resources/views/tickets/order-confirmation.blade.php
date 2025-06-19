@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - Potwierdzenie zamówienia'])

<body class="d-flex flex-column min-vh-100 bg-light">
@include('layouts.navbar')

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-success text-white mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                            <i class="bi bi-check-circle fs-1"></i>
                        </div>
                        <h2 class="fw-bold">Zamówienie potwierdzone!</h2>
                        <p class="lead text-muted">Dziękujemy za złożenie zamówienia</p>
                    </div>

                    <div class="alert alert-success mb-4">
                        <p class="mb-0"><i class="bi bi-envelope me-2"></i> Potwierdzenie wraz z biletami zostało wysłane na adres: <strong>{{ $order->email }}</strong></p>
                    </div>

                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <h6 class="text-muted mb-2">Numer zamówienia:</h6>
                                    <p class="fs-5 fw-bold">{{ $order->order_number }}</p>
                                </div>
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <h6 class="text-muted mb-2">Data zamówienia:</h6>
                                    <p>{{ $order->created_at->format('d.m.Y, H:i') }}</p>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <h6 class="text-muted mb-2">Dane zamawiającego:</h6>
                                    <p class="mb-0">{{ $order->firstname }} {{ $order->lastname }}</p>
                                    <p class="mb-0">{{ $order->email }}</p>
                                    <p class="mb-0">{{ $order->phone }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-2">Data wizyty:</h6>
                                    <p class="fs-5 fw-bold text-primary">{{ $order->visit_date->format('d.m.Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h5 class="mb-3 border-bottom pb-2">Zakupione bilety</h5>
                    <div class="table-responsive mb-4">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Rodzaj biletu</th>
                                    <th class="text-center">Ilość</th>
                                    <th class="text-end">Cena</th>
                                    <th class="text-end">Wartość</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $item->ticketType->name }}</td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">{{ number_format($item->price, 2) }} zł</td>
                                        <td class="text-end">{{ number_format($item->quantity * $item->price, 2) }} zł</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3" class="text-end">Razem:</th>
                                    <th class="text-end text-primary">{{ number_format($order->total_amount, 2) }} zł</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <h5 class="mb-3 border-bottom pb-2">Twoje bilety</h5>
                    <div class="row g-3 mb-4">
                        @foreach($order->tickets as $ticket)
                        <div class="col-md-6">
                            <div class="card h-100 border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="card-title mb-0">{{ $ticket->ticketType->name }}</h6>
                                        <span class="badge bg-primary">
                                            {{ \Carbon\Carbon::parse($order->visit_date)->format('d.m.Y') }}
                                        </span>
                                    </div>
                                    <p class="card-text small mb-2">Kod biletu: <strong>{{ $ticket->ticket_code }}</strong></p>
                                    <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-outline-primary btn-sm w-100">
                                        <i class="bi bi-ticket-perforated me-2"></i>Pokaż bilet
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-between border-top pt-4">
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-house me-2"></i> Strona główna
                        </a>
                        <button class="btn btn-primary" onclick="window.print()">
                            <i class="bi bi-printer me-2"></i> Drukuj potwierdzenie
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    nav, footer, .btn {
        display: none !important;
    }
    .card {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
    }
}
</style>

@include('layouts.footer')
</body>
