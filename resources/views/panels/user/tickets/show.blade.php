{{-- filepath: /Users/eloczyz/Studia/Projects/ZOO/zoo-appp/resources/views/panels/user/tickets/show.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                <div>
                    <h1 class="fw-bold mb-1">Szczegóły biletu</h1>
                    <p class="text-muted">Numer zamówienia: #{{ $orderItem->order->order_number ?? 'Nr-'.$orderItem->order_id }}</p>
                </div>
                <div class="d-flex mt-3 mt-md-0">
                    <a href="{{ route('user.tickets') }}" class="btn btn-outline-primary me-2">
                        <i class="bi bi-arrow-left me-2"></i>Powrót do biletów
                    </a>
                    @if($orderItem->order->payment_status !== 'cancelled' && $orderItem->order->visit_date && \Carbon\Carbon::parse($orderItem->order->visit_date)->diffInHours(now()) > 24)
                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#cancelTicketModal">
                            <i class="bi bi-x-circle me-2"></i>Anuluj bilet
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
                    <h5 class="mb-0 fw-bold">Informacje o bilecie</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted mb-1">Data zakupu</h6>
                            <p class="mb-0 fs-5">{{ \Carbon\Carbon::parse($orderItem->created_at)->format('d.m.Y, H:i') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted mb-1">Data wizyty</h6>
                            <p class="mb-0 fs-5">{{ $orderItem->order->visit_date ? \Carbon\Carbon::parse($orderItem->order->visit_date)->format('d.m.Y') : 'Nie określono' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted mb-1">Typ biletu</h6>
                            <p class="mb-0 fs-5">{{ $orderItem->ticketType ? $orderItem->ticketType->name : 'Standardowy' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted mb-1">Ilość osób</h6>
                            <p class="mb-0 fs-5">{{ $orderItem->quantity }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted mb-1">Status</h6>
                            <div>
                                @if($orderItem->order->payment_status === 'paid')
                                    <span class="badge bg-success px-3 py-2 fs-6">Opłacony</span>
                                @elseif($orderItem->order->payment_status === 'pending')
                                    <span class="badge bg-warning text-dark px-3 py-2 fs-6">Oczekuje na płatność</span>
                                @elseif($orderItem->order->payment_status === 'cancelled')
                                    <span class="badge bg-danger px-3 py-2 fs-6">Anulowany</span>
                                @elseif($orderItem->order->payment_status === 'refunded')
                                    <span class="badge bg-info px-3 py-2 fs-6">Zwrócony</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2 fs-6">{{ ucfirst($orderItem->order->payment_status) }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted mb-1">Cena całkowita</h6>
                            <p class="mb-0 fs-5">{{ number_format($orderItem->price, 2) }} zł</p>
                        </div>
                    </div>

                    @if($orderItem->order->notes)
                        <div class="mt-3">
                            <h6 class="text-muted mb-2">Dodatkowe informacje</h6>
                            <div class="bg-light p-3 rounded">
                                <p class="mb-0">{{ $orderItem->order->notes }}</p>
                            </div>
                        </div>
                    @endif

                    @if($orderItem->order->payment_status === 'paid')
                    <div class="mt-4 text-center">
                        <div class="qr-code border rounded p-4 d-inline-block">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode('Bilet nr: ' . ($orderItem->order->order_number ?? $orderItem->order_id)) }}" alt="Kod QR biletu" class="img-fluid">
                        </div>
                        <p class="text-muted mt-2">Kod QR biletu - pokaż przy wejściu</p>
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
                                <p class="mb-0">Pamiętaj o zabraniu biletu (wydrukowany lub na telefonie). Pokaż kod QR przy wejściu do ZOO.</p>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold">Zasady anulowania biletów:</h6>
                    <ul>
                        <li>Bilet możesz anulować bezpłatnie do 24 godzin przed wizytą</li>
                        <li>Anulowanie biletu po tym terminie nie jest możliwe</li>
                        <li>Brak zwrotu środków po anulowaniu biletu</li>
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
                    @if($orderItem->order->payment_status === 'paid')
                        <div class="d-flex align-items-center p-3 bg-success bg-opacity-10 rounded mb-4">
                            <i class="bi bi-check-circle-fill text-success me-3 fs-4"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Bilet opłacony</h6>
                                <p class="mb-0 small">Twój bilet został opłacony. Czekamy na Ciebie!</p>
                            </div>
                        </div>
                    @elseif($orderItem->order->payment_status === 'pending')
                        <div class="d-flex align-items-center p-3 bg-warning bg-opacity-10 rounded mb-4">
                            <i class="bi bi-clock-fill text-warning me-3 fs-4"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Oczekuje na płatność</h6>
                                <p class="mb-0 small">Bilet oczekuje na opłacenie. Dokończ płatność aby go aktywować.</p>
                            </div>
                        </div>
                    @elseif($orderItem->order->payment_status === 'cancelled')
                        <div class="d-flex align-items-center p-3 bg-danger bg-opacity-10 rounded mb-4">
                            <i class="bi bi-x-circle-fill text-danger me-3 fs-4"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Bilet anulowany</h6>
                                <p class="mb-0 small">Ten bilet został anulowany.</p>
                            </div>
                        </div>
                    @endif

                    <h6 class="text-muted mb-3">Szczegóły płatności</h6>

                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $orderItem->ticketType->name ?? 'Bilet standardowy' }}</span>
                        <span>{{ $orderItem->quantity }}x</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Cena jednostkowa</span>
                        <span>{{ number_format($orderItem->price / $orderItem->quantity, 2) }} zł</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Razem</span>
                        <span>{{ number_format($orderItem->price, 2) }} zł</span>
                    </div>

                    @if($orderItem->order->payment_status === 'paid')
                        <div class="mt-3 p-2 bg-success bg-opacity-10 text-success rounded text-center">
                            <i class="bi bi-check-circle me-1"></i> Opłacono
                        </div>
                        <div class="d-grid mt-3">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#qrCodeModal">
                                <i class="bi bi-qr-code me-2"></i>Pokaż bilet QR
                            </button>
                        </div>
                    @elseif($orderItem->order->payment_status === 'pending')
                        <div class="mt-3 p-2 bg-warning bg-opacity-10 text-warning rounded text-center">
                            <i class="bi bi-clock me-1"></i> Oczekuje na płatność
                        </div>
                        <div class="d-grid mt-3">
                            <a href="{{ route('payment.tickets', $orderItem->order_id) }}" class="btn btn-primary">
                                <i class="bi bi-credit-card me-2"></i>Zapłać teraz
                            </a>
                        </div>
                    @elseif($orderItem->order->payment_status === 'cancelled')
                        <div class="mt-3 p-2 bg-danger bg-opacity-10 text-danger rounded text-center">
                            <i class="bi bi-x-circle me-1"></i> Anulowany
                        </div>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-4">
                    <h5 class="mb-0 fw-bold">Wskazówki dla odwiedzających</h5>
                </div>
                <div class="card-body p-4">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item px-0 py-2 d-flex">
                            <i class="bi bi-clock text-primary me-3 fs-4"></i>
                            <div>
                                <h6 class="mb-1">Godziny otwarcia</h6>
                                <p class="text-muted small mb-0">8:00 - 18:00</p>
                            </div>
                        </li>
                        <li class="list-group-item px-0 py-2 d-flex">
                            <i class="bi bi-geo-alt text-primary me-3 fs-4"></i>
                            <div>
                                <h6 class="mb-1">Pokaż bilet przy wejściu</h6>
                                <p class="text-muted small mb-0">Pamiętaj o zabraniu biletu (wydrukowany lub na telefonie)</p>
                            </div>
                        </li>
                        <li class="list-group-item px-0 py-2 d-flex">
                            <i class="bi bi-info-circle text-primary me-3 fs-4"></i>
                            <div>
                                <h6 class="mb-1">Pogoda</h6>
                                <p class="text-muted small mb-0">Sprawdź prognozę i ubierz się odpowiednio do warunków</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cancelTicketModal" tabindex="-1" aria-labelledby="cancelTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="cancelTicketModalLabel">Anulowanie biletu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 3rem;"></i>
                </div>
                <h5 class="text-center mb-3">Czy na pewno chcesz anulować bilet?</h5>
                <p class="text-muted mb-3 text-center">
                    Bilet <strong>#{{ $orderItem->order->order_number ?? 'Nr-'.$orderItem->order_id }}</strong>
                    na dzień {{ $orderItem->order->visit_date ? \Carbon\Carbon::parse($orderItem->order->visit_date)->format('d.m.Y') : 'Nie określono' }}
                </p>

                @if($orderItem->order->payment_status === 'paid')
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Anulowanie opłaconego biletu spowoduje automatyczny zwrot środków na Twoje konto.
                    Przetworzenie zwrotu może potrwać do 7 dni roboczych.
                    <br><br>
                    <strong>Kwota zwrotu:</strong> {{ number_format($orderItem->price * 0.9, 2) }} zł (po potrąceniu 10% opłaty manipulacyjnej)
                </div>
                @endif
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Nie, zachowaj bilet</button>
                <form action="{{ route('user.tickets.cancel', $orderItem->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">Tak, anuluj bilet</button>
                </form>
            </div>
        </div>
    </div>
</div>

@if($orderItem->order->payment_status === 'paid')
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
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode('Bilet nr: ' . ($orderItem->order->order_number ?? $orderItem->order_id)) }}" alt="Kod QR biletu" class="img-fluid">
                    </div>
                </div>
                <div class="mb-3">
                    <h5>Bilet: #{{ $orderItem->order->order_number ?? 'Nr-'.$orderItem->order_id }}</h5>
                    <p>Data wizyty: {{ $orderItem->order->visit_date ? \Carbon\Carbon::parse($orderItem->order->visit_date)->format('d.m.Y') : 'Nie określono' }}</p>
                    <p>Typ: {{ $orderItem->ticketType->name ?? 'Standardowy' }}</p>
                    <p>Liczba osób: {{ $orderItem->quantity }}</p>
                    <p>Cena: {{ number_format($orderItem->price, 2) }} zł</p>
                </div>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Pokaż ten kod QR przy wejściu do ZOO
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Zamknij</button>
                <button type="button" class="btn btn-outline-primary" onclick="printTicket()">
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
function printTicket() {
    const printWindow = window.open('', '_blank', 'width=600,height=600');

    const ticketContent = `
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
                    margin: 0;
                }
                .container {
                    max-width: 500px;
                    margin: 0 auto;
                    border: 2px solid #333;
                    padding: 30px;
                    border-radius: 10px;
                }
                .header {
                    margin-bottom: 30px;
                }
                .qr-code {
                    padding: 20px;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    display: inline-block;
                    margin-bottom: 20px;
                    background: white;
                }
                .info {
                    margin-bottom: 20px;
                    text-align: left;
                }
                .info-row {
                    display: flex;
                    justify-content: space-between;
                    margin-bottom: 10px;
                    padding: 5px 0;
                    border-bottom: 1px dotted #ccc;
                }
                .alert {
                    background-color: #d1ecf1;
                    padding: 15px;
                    border-radius: 4px;
                    color: #0c5460;
                    margin-bottom: 20px;
                    border-left: 4px solid #bee5eb;
                }
                .footer {
                    margin-top: 30px;
                    font-size: 12px;
                    color: #6c757d;
                    border-top: 1px solid #eee;
                    padding-top: 15px;
                }
                h1 {
                    color: #2c5aa0;
                    margin-bottom: 5px;
                }
                h2 {
                    color: #333;
                    margin-bottom: 20px;
                }
                .price {
                    font-size: 18px;
                    font-weight: bold;
                    color: #28a745;
                }
                @media print {
                    body {
                        print-color-adjust: exact;
                        -webkit-print-color-adjust: exact;
                    }
                    .container {
                        border: 2px solid #333 !important;
                    }
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>🦁 ZOO - Park Zoologiczny</h1>
                    <h2>Bilet wstępu</h2>
                </div>

                <div class="qr-code">
                    ${document.querySelector('#qrCodeModal .qr-code').innerHTML}
                </div>

                <div class="info">
                    <div class="info-row">
                        <span><strong>Numer biletu:</strong></span>
                        <span>#{{ $orderItem->order->order_number ?? 'Nr-'.$orderItem->order_id }}</span>
                    </div>
                    <div class="info-row">
                        <span><strong>Data wizyty:</strong></span>
                        <span>{{ $orderItem->order->visit_date ? \Carbon\Carbon::parse($orderItem->order->visit_date)->format('d.m.Y') : 'Nie określono' }}</span>
                    </div>
                    <div class="info-row">
                        <span><strong>Typ biletu:</strong></span>
                        <span>{{ $orderItem->ticketType->name ?? 'Standardowy' }}</span>
                    </div>
                    <div class="info-row">
                        <span><strong>Liczba osób:</strong></span>
                        <span>{{ $orderItem->quantity }}</span>
                    </div>
                    <div class="info-row">
                        <span><strong>Cena:</strong></span>
                        <span class="price">{{ number_format($orderItem->price, 2) }} zł</span>
                    </div>
                    <div class="info-row">
                        <span><strong>Data zakupu:</strong></span>
                        <span>{{ \Carbon\Carbon::parse($orderItem->created_at)->format('d.m.Y, H:i') }}</span>
                    </div>
                </div>

                <div class="alert">
                    <strong>Uwaga:</strong> Pokaż ten kod QR przy wejściu do ZOO.<br>
                    Godziny otwarcia: 9:00 - 19:00 (ostatnie wejście o 18:00)
                </div>

                <div class="footer">
                    <p><strong>ZOO - Park Zoologiczny</strong></p>
                    <p>ul. Zwierzyniecka 1, 00-001 Warszawa</p>
                    <p>Tel: +48 123 456 789 | Email: info@zoo.pl</p>
                    <p>Wygenerowano: {{ \Carbon\Carbon::now()->format('d.m.Y, H:i') }}</p>
                </div>
            </div>
        </body>
        </html>
    `;

    printWindow.document.open();
    printWindow.document.write(ticketContent);
    printWindow.document.close();

    printWindow.onload = function() {
        setTimeout(function() {
            printWindow.print();
            printWindow.close();
        }, 500);
    };
}
</script>
@endpush
