@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - Potwierdzenie rezerwacji'])

<body class="d-flex flex-column min-vh-100 bg-light">
@include('layouts.navbar')

@include('layouts.success')
@include('layouts.error')

<div class="container py-5 mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            @if(session('payment_gateway_success') && !session('payment_gateway_success_displayed') && !($reservation->payment_status === 'paid' && $reservation->status === 'confirmed'))
                <div class="alert alert-info mb-4">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    {{ session('payment_gateway_success') }} Status rezerwacji zostanie zaktualizowany poniżej, gdy tylko system przetworzy płatność. Prosimy odświeżyć stronę za chwilę.
                </div>
            @endif


            @if($reservation->payment_status === 'paid' && $reservation->status === 'confirmed')
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body text-center position-relative p-4">
                        <span class="badge bg-success position-absolute top-0 end-0 mt-3 me-3 px-3 py-2 rounded-pill">
                            Potwierdzona
                        </span>
                        <div class="my-3">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h2 class="fw-bold mb-2">Rezerwacja potwierdzona!</h2>
                        <p class="text-muted">Dziękujemy za dokonanie rezerwacji w naszym ZOO!</p>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-7">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="fw-bold border-bottom pb-3 mb-4"><i class="bi bi-info-circle-fill text-primary me-2"></i>Szczegóły rezerwacji</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-sm-6"><div class="p-3 rounded bg-white shadow-sm"><p class="small text-muted mb-1">Numer rezerwacji</p><p class="fw-bold mb-0">#{{ $reservation->id }}</p></div></div>
                                    <div class="col-sm-6"><div class="p-3 rounded bg-white shadow-sm"><p class="small text-muted mb-1">Data wizyty</p><p class="fw-bold mb-0">{{ $reservation->visit_date->format('d.m.Y') }}</p></div></div>
                                    <div class="col-sm-6"><div class="p-3 rounded bg-white shadow-sm"><p class="small text-muted mb-1">Liczba osób</p><p class="fw-bold mb-0">{{ $reservation->group_size }}</p></div></div>
                                    <div class="col-sm-6"><div class="p-3 rounded bg-white shadow-sm"><p class="small text-muted mb-1">Przewodnik</p><p class="fw-bold mb-0">{{ $reservation->guide_requested ? 'Tak' : 'Nie' }}</p></div></div>
                                </div>
                                <h5 class="fw-bold mb-3"><i class="bi bi-ticket-perforated-fill text-primary me-2"></i>Bilety</h5>

                                @php
                                    $ticketCount = $reservation->tickets ? $reservation->tickets->count() : 0;
                                    $totalPrice = $reservation->total_price ?? 0;
                                @endphp

                                @if($ticketCount == 0)
                                    <div class="alert alert-warning">
                                        <i class="bi bi-exclamation-triangle me-2"></i>
                                        System nie wygenerował jeszcze biletów. Odśwież stronę za chwilę lub skontaktuj się z obsługą.
                                    </div>

                                    <div class="d-grid gap-2 mt-3">
                                        <a href="{{ route('reservations.confirmation', $reservation->id) }}?refresh=true" class="btn btn-primary">
                                            <i class="bi bi-arrow-clockwise me-2"></i>Odśwież i wygeneruj bilety
                                        </a>
                                    </div>
                                @else
                                    @php
                                        $totalPrice = 0;
                                        $groupedTickets = collect();

                                        foreach ($reservation->tickets as $ticket) {
                                            $typeId = $ticket->ticket_type_id;
                                            if (!isset($groupedTickets[$typeId])) {
                                                $groupedTickets[$typeId] = collect();
                                            }
                                            $groupedTickets[$typeId]->push($ticket);
                                        }
                                    @endphp

                                    <div class="ticket-list">
                                        @foreach($groupedTickets as $ticketTypeId => $tickets)
                                            @php
                                                $ticketType = $tickets->first()->ticketType;
                                                $quantity = $tickets->count();
                                                $ticketPrice = $tickets->first()->price;
                                                $ticketTotalPrice = $ticketPrice * $quantity;
                                                $totalPrice += $ticketTotalPrice;
                                            @endphp
                                            <div class="card mb-3 border-0 border-start border-primary border-4">
                                                <div class="card-body p-3">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-grow-1">
                                                            <h6 class="mb-1 fw-bold">{{ $ticketType->name }} × {{ $quantity }}</h6>
                                                            <p class="small text-muted mb-0">{{ $ticketType->description ?? 'Bilet standardowy' }} <span class="ms-2">({{ number_format($ticketPrice, 2) }} zł / szt.)</span></p>
                                                        </div>
                                                        <div class="ms-3 text-end">
                                                            <span class="fw-bold text-primary">{{ number_format($ticketTotalPrice, 2) }} zł</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="d-flex justify-content-between align-items-center p-3 bg-white rounded shadow-sm mt-3">
                                    <h5 class="fw-bold mb-0">Suma</h5>
                                    <h4 class="fw-bold text-primary mb-0">{{ number_format($totalPrice, 2) }} zł</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="card border-0 shadow-sm text-center h-100">
                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="fw-bold mb-3"><i class="bi bi-qr-code text-primary me-2"></i>Kod QR rezerwacji</h5>
                                <p class="text-muted">Pokaż ten kod przy wejściu do ZOO</p>
                                <div class="my-4 flex-grow-1 d-flex align-items-center justify-content-center">
                                    @if ($reservation->qr_code)
                                        <div class="bg-white p-4 rounded shadow"><img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($reservation->qr_code) }}" alt="Kod QR rezerwacji" class="img-fluid"></div>
                                    @else
                                        <div class="alert alert-warning"><i class="bi bi-hourglass-split me-2"></i>Kod QR zostanie wygenerowany po potwierdzeniu płatności.</div>
                                    @endif
                                </div>
                                <div class="mt-auto">
                                    <div class="alert alert-info mb-4"><i class="bi bi-info-circle me-2"></i>Prosimy o przybycie 15 minut przed planowaną wizytą</div>
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('home') }}" class="btn btn-primary"><i class="bi bi-house-door me-2"></i>Powrót do strony głównej</a>
                                        <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer me-2"></i>Drukuj potwierdzenie</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            @elseif($reservation->payment_status === 'failed' || $reservation->status === 'payment_failed' || $reservation->status === 'cancelled')
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body text-center position-relative p-4">
                         <span class="badge bg-danger position-absolute top-0 end-0 mt-3 me-3 px-3 py-2 rounded-pill">
                            {{ $reservation->status === 'cancelled' ? 'Anulowana' : 'Błąd płatności' }}
                        </span>
                        <div class="my-3">
                            <i class="bi bi-x-circle-fill text-danger" style="font-size: 3rem;"></i>
                        </div>
                        <h2 class="fw-bold mb-2">Problem z rezerwacją</h2>
                        @if($reservation->status === 'cancelled')
                            <p class="text-muted">Twoja rezerwacja została anulowana.</p>
                        @else
                            <p class="text-muted">Wystąpił problem z płatnością za Twoją rezerwację. Prosimy spróbować ponownie lub skontaktować się z obsługą.</p>
                             <a href="{{ route('checkout.reservation', $reservation) }}" class="btn btn-warning mt-3">Spróbuj zapłacić ponownie</a>
                        @endif
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body text-center position-relative p-4">
                        <span class="badge bg-warning text-dark position-absolute top-0 end-0 mt-3 me-3 px-3 py-2 rounded-pill">
                            Przetwarzanie
                        </span>
                        <div class="my-3">
                            <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <h2 class="fw-bold mb-2">Przetwarzanie rezerwacji</h2>
                        <p class="text-muted">Twoja rezerwacja jest w trakcie przetwarzania. Prosimy odświeżyć stronę za chwilę, aby sprawdzić status.</p>
                        <p class="small">Aktualny status płatności: <strong>{{ $reservation->payment_status }}</strong>, Status rezerwacji: <strong>{{ $reservation->status }}</strong></p>
                        <a href="{{ route('reservations.confirmation', $reservation) }}" class="btn btn-primary mt-3">Odśwież status</a>
                    </div>
                </div>
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold border-bottom pb-3 mb-4"><i class="bi bi-info-circle-fill text-primary me-2"></i>Szczegóły rezerwacji (w trakcie przetwarzania)</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6"><div class="p-3 rounded bg-white shadow-sm"><p class="small text-muted mb-1">Numer rezerwacji</p><p class="fw-bold mb-0">#{{ $reservation->id }}</p></div></div>
                            <div class="col-sm-6"><div class="p-3 rounded bg-white shadow-sm"><p class="small text-muted mb-1">Data wizyty</p><p class="fw-bold mb-0">{{ $reservation->visit_date->format('d.m.Y') }}</p></div></div>
                        </div>
                     </div>
                </div>
            @endif
            <div class="text-center mt-4">
                 <a href="{{ route('home') }}" class="btn btn-outline-secondary">Wróć na stronę główną</a>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
<style> @media print { .navbar, .footer, .btn { display: none; } body { background-color: white; } .card { border: 1px solid #ddd !important; box-shadow: none !important; } } </style>

<script>
@if($reservation->payment_status !== 'paid' && $reservation->payment_status !== 'failed' && $reservation->payment_status !== 'cancelled')
    setTimeout(function() {
        window.location.reload();
    }, 10000);
@endif
</script>
</body>
</html>
