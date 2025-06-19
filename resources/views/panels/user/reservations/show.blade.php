@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                <div>
                    <h1 class="fw-bold mb-1">Szczegóły rezerwacji</h1>
                    <p class="text-muted">Numer rezerwacji: {{ $reservation->id }}</p>
                </div>
                <div class="d-flex mt-3 mt-md-0">
                    <a href="{{ route('user.reservations') }}" class="btn btn-outline-primary me-2">
                        <i class="bi bi-arrow-left me-2"></i>Wszystkie rezerwacje
                    </a>
                    @if($reservation->status !== 'cancelled' && \Carbon\Carbon::parse($reservation->visit_date)->subHours(24)->greaterThan(\Carbon\Carbon::now()))
                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#cancelModal">
                            <i class="bi bi-x-circle me-2"></i>Anuluj rezerwację
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-4">
                    <h5 class="mb-0 fw-bold">Informacje o rezerwacji</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted mb-1">Data wizyty</h6>
                            <p class="mb-0 fs-5">{{ \Carbon\Carbon::parse($reservation->visit_date)->format('d.m.Y') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted mb-1">Godzina</h6>
                            <p class="mb-0 fs-5">{{ \Carbon\Carbon::parse($reservation->visit_date)->format('H:i') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted mb-1">Typ rezerwacji</h6>
                            <p class="mb-0 fs-5">
                                @if ($reservation->guide_requested)
                                    <span class="badge bg-info text-dark ms-2">Z przewodnikiem</span>
                                @else
                                    <span class="badge bg-secondary ms-2">Bez przewodnika</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted mb-1">Liczba osób</h6>
                            <p class="mb-0 fs-5">{{ $reservation->group_size }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted mb-1">Status</h6>
                            <div>
                                @if($reservation->status === 'confirmed')
                                    <span class="badge bg-success px-3 py-2 fs-6">Potwierdzona</span>
                                @elseif($reservation->status === 'pending')
                                    <span class="badge bg-warning text-dark px-3 py-2 fs-6">Oczekująca</span>
                                @elseif($reservation->status === 'cancelled')
                                    <span class="badge bg-danger px-3 py-2 fs-6">Anulowana</span>
                                @elseif($reservation->status === 'completed')
                                    <span class="badge bg-secondary px-3 py-2 fs-6">Zakończona</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2 fs-6">{{ ucfirst($reservation->status) }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted mb-1">Data rezerwacji</h6>
                            <p class="mb-0 fs-5">{{ \Carbon\Carbon::parse($reservation->created_at)->format('d.m.Y, H:i') }}</p>
                        </div>
                    </div>

                    @if($reservation->notes)
                        <div class="mt-3">
                            <h6 class="text-muted mb-2">Uwagi do rezerwacji</h6>
                            <div class="bg-light p-3 rounded">
                                <p class="mb-0">{{ $reservation->notes }}</p>
                            </div>
                        </div>
                    @endif

                    @if($reservation->status === 'confirmed' && $reservation->payment_status === 'paid')
                    <div class="mt-4 text-center">
                        <div class="qr-code border rounded p-4 d-inline-block">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($reservation->qr_code) }}" alt="Kod QR" style="max-width: 300px;">
                        </div>
                        <p class="text-muted mt-2">Kod QR rezerwacji - pokaż przy wejściu</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-4">
                    <h5 class="mb-0 fw-bold">Dodatkowe informacje</h5>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info mb-4">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="bi bi-info-circle-fill fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">Ważne informacje</h6>
                                <p class="mb-0">Prosimy o przybycie 15 minut przed zaplanowaną godziną wizyty. W przypadku spóźnienia większego niż 30 minut rezerwacja może zostać anulowana.</p>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold">Zasady anulowania rezerwacji:</h6>
                    <ul>
                        <li>Rezerwację możesz anulować bezpłatnie do 24 godzin przed wizytą</li>
                        <li>Anulowanie rezerwacji po tym terminie nie jest możliwe</li>
                        <li>W przypadku niepojawienia się (no-show), opłata nie podlega zwrotowi</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-4">
                    <h5 class="mb-0 fw-bold">Podsumowanie</h5>
                </div>
                <div class="card-body p-4">
                    @if($reservation->status === 'confirmed')
                        <div class="d-flex align-items-center p-3 bg-success bg-opacity-10 rounded mb-4">
                            <i class="bi bi-check-circle-fill text-success me-3 fs-4"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Rezerwacja potwierdzona</h6>
                                <p class="mb-0 small">Twoja rezerwacja została potwierdzona. Czekamy na Ciebie!</p>
                            </div>
                        </div>
                    @elseif($reservation->status === 'pending')
                        <div class="d-flex align-items-center p-3 bg-warning bg-opacity-10 rounded mb-4">
                            <i class="bi bi-clock-fill text-warning me-3 fs-4"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Oczekująca na potwierdzenie</h6>
                                <p class="mb-0 small">Twoja rezerwacja oczekuje na potwierdzenie. Skontaktujemy się z Tobą wkrótce.</p>
                            </div>
                        </div>
                    @elseif($reservation->status === 'cancelled')
                        <div class="d-flex align-items-center p-3 bg-danger bg-opacity-10 rounded mb-4">
                            <i class="bi bi-x-circle-fill text-danger me-3 fs-4"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Rezerwacja anulowana</h6>
                                <p class="mb-0 small">Twoja rezerwacja została anulowana.</p>
                            </div>
                        </div>
                    @endif

                    <h6 class="text-muted mb-3">Szczegóły płatności</h6>

                    @if($reservation->tickets && $reservation->tickets->count() > 0)
                    <div class="mb-3 p-3 bg-light rounded">
                        <h6 class="fw-bold mb-2">Bilety:</h6>
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Rodzaj biletu</th>
                                        <th class="text-center">Ilość</th>
                                        <th class="text-end">Cena</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $ticketGroups = $reservation->tickets->groupBy('ticket_type_id'); @endphp
                                    @foreach($ticketGroups as $typeId => $tickets)
                                        <tr>
                                            <td>{{ $tickets->first()->ticketType->name }}</td>
                                            <td class="text-center">{{ $tickets->count() }}</td>
                                            <td class="text-end">{{ number_format($tickets->first()->ticketType->price * $tickets->count(), 2) }} zł</td>
                                        </tr>
                                    @endforeach
                                    @if($reservation->guide_requested)
                                        <tr>
                                            <td>Przewodnik</td>
                                            <td class="text-center">1</td>
                                            <td class="text-end">50.00 zł</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                @elseif($reservation->payment_status !== 'paid')
                    <div class="alert alert-warning small mb-3">
                        <i class="bi bi-info-circle me-2"></i>
                        Szczegółowe informacje o biletach będą dostępne po opłaceniu rezerwacji.
                    </div>
                @endif
                    <div class="d-flex justify-content-between mb-2">
                        <span>Podstawowa opłata</span>
                        <span>{{ number_format($reservation->price, 2) }} zł</span>
                    </div>
                    @if($reservation->additional_services_price > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Dodatkowe usługi</span>
                            <span>{{ number_format($reservation->additional_services_price, 2) }} zł</span>
                        </div>
                    @endif
                    <hr class="my-2">
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Razem</span>
                        <span>{{ number_format($reservation->total_price, 2) }} zł</span>
                    </div>

                    @if($reservation->payment_status === 'paid')
                        <div class="mt-3 p-2 bg-success bg-opacity-10 text-success rounded text-center">
                            <i class="bi bi-check-circle me-1"></i> Opłacono
                        </div>
                        @if($reservation->status === 'confirmed')
                        <div class="d-grid mt-3">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#qrCodeModal">
                                <i class="bi bi-qr-code me-2"></i>Pokaż bilet QR
                            </button>
                        </div>
                        @endif
                    @elseif($reservation->payment_status === 'pending')
                        <div class="mt-3 p-2 bg-warning bg-opacity-10 text-warning rounded text-center">
                            <i class="bi bi-clock me-1"></i> Oczekuje na płatność
                        </div>
                        <div class="d-grid mt-3">
                            <a href="{{ route('payment.reservation', $reservation->id) }}" class="btn btn-primary">
                                <i class="bi bi-credit-card me-2"></i>Zapłać teraz
                            </a>
                        </div>
                    @elseif($reservation->payment_status === 'unpaid')
                        <div class="mt-3 p-2 bg-danger bg-opacity-10 text-danger rounded text-center">
                            <i class="bi bi-exclamation-triangle me-1"></i> Nie opłacono
                        </div>
                        <div class="d-grid mt-3">
                            <a href="{{ route('payment.reservation', $reservation->id) }}" class="btn btn-primary">
                                <i class="bi bi-credit-card me-2"></i>Zapłać teraz
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-4">
                    <h5 class="mb-0 fw-bold">Potrzebujesz pomocy?</h5>
                </div>
                <div class="card-body p-4">
                    <p class="mb-4">Masz pytania dotyczące Twojej rezerwacji? Skontaktuj się z naszym zespołem obsługi.</p>
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-telephone-fill text-primary me-3 fs-4"></i>
                        <div>
                            <h6 class="fw-bold mb-0">Telefon</h6>
                            <p class="mb-0">+48 123 456 789</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-envelope-fill text-primary me-3 fs-4"></i>
                        <div>
                            <h6 class="fw-bold mb-0">Email</h6>
                            <p class="mb-0">rezerwacje@zoo.pl</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="cancelModalLabel">Anulowanie rezerwacji</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 3rem;"></i>
                </div>
                <h5 class="text-center mb-3">Czy na pewno chcesz anulować rezerwację?</h5>
                <p class="text-muted mb-0 text-center">Ta operacja jest nieodwracalna. Po anulowaniu rezerwacji będziesz musiał dokonać nowej, jeśli zechcesz odwiedzić ZOO.</p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Zamknij</button>
                <form action="{{ route('user.reservations.cancel', $reservation->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-danger">Tak, anuluj rezerwację</button>
                </form>
            </div>
        </div>
    </div>
</div>

@if($reservation->status === 'confirmed' && $reservation->payment_status === 'paid')
<div class="modal fade" id="qrCodeModal" tabindex="-1" aria-labelledby="qrCodeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="qrCodeModalLabel">Bilet wstępu - Kod QR</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <div class="qr-code border rounded p-4 d-inline-block">
                        {!! QrCode::size(300)->generate('Rezerwacja nr: ' . $reservation->reservation_number) !!}
                    </div>
                </div>
                <div class="mb-3">
                    <h5>Rezerwacja: {{ $reservation->reservation_number }}</h5>
                    <p>Data: {{ \Carbon\Carbon::parse($reservation->visit_date)->format('d.m.Y, H:i') }}</p>
                    <p>Liczba osób: {{ $reservation->group_size }}</p>
                </div>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Pokaż ten kod QR przy wejściu do ZOO
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Zamknij</button>

                <button type="button" class="btn btn-outline-primary" onclick="printQRCode()">
                    <i class="bi bi-printer me-2"></i>Drukuj
                </button>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
    <script>
function printQRCode() {
    const printWindow = window.open('', '_blank', 'width=600,height=600');

    const qrCodeContent = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Bilet wstępu do ZOO</title>
            <meta charset="utf-8">
            <style>
                body {
                    font-family: Arial, sans-serif;
                    text-align: center;
                    padding: 20px;
                }
                .container {
                    max-width: 500px;
                    margin: 0 auto;
                }
                .qr-code {
                    padding: 20px;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    display: inline-block;
                    margin-bottom: 20px;
                }
                .info {
                    margin-bottom: 20px;
                }
                .alert {
                    background-color: #d1ecf1;
                    padding: 15px;
                    border-radius: 4px;
                    color: #0c5460;
                    margin-bottom: 20px;
                }
                .footer {
                    margin-top: 30px;
                    font-size: 12px;
                    color: #6c757d;
                }
                @media print {
                    body {
                        print-color-adjust: exact;
                        -webkit-print-color-adjust: exact;
                    }
                }
            </style>
        </head>
        <body>
            <div class="container">
                <h2>Bilet wstępu do ZOO</h2>
                <div class="qr-code">
                    ${document.querySelector('#qrCodeModal .qr-code').innerHTML}
                </div>
                <div class="info">
                    <h3>Rezerwacja: {{ $reservation->reservation_number }}</h3>
                    <p>Data: {{ \Carbon\Carbon::parse($reservation->visit_date)->format('d.m.Y, H:i') }}</p>
                    <p>Liczba osób: {{ $reservation->group_size }}</p>
                </div>
                <div class="alert">
                    <strong>Uwaga:</strong> Pokaż ten kod QR przy wejściu do ZOO
                </div>
                <div class="footer">
                    <p>ZOO - Park Zoologiczny</p>
                    <p>Wygenerowano: {{ \Carbon\Carbon::now()->format('d.m.Y, H:i') }}</p>
                </div>
            </div>
        </body>
        </html>
    `;

    printWindow.document.open();
    printWindow.document.write(qrCodeContent);
    printWindow.document.close();

    printWindow.onload = function() {
        setTimeout(function() {
            printWindow.print();
        }, 500);
    };
}
</script>
@endpush


