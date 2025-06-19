
@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - Bilet wstępu'])

<body class="d-flex flex-column min-vh-100 bg-light">
@include('layouts.navbar')

<div class="container py-5 mt-6">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <div class="card border-0 shadow-sm ticket-card">
                <div class="card-header bg-primary text-white text-center py-3">
                    <i class="bi bi-ticket-perforated-fill fs-1 mb-2 d-block"></i>
                    <h3 class="mb-0 fw-bold">Bilet wstępu do ZOO</h3>
                </div>

                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <span class="badge bg-secondary mb-2">{{ $ticket->ticketType->name }}</span>
                    </div>

                    <div class="row mb-4">
                        <div class="col-6">
                            <h6 class="text-muted small mb-1">Dane osobowe:</h6>
                            <p class="mb-0 fw-bold">{{ $ticket->firstname }} {{ $ticket->lastname }}</p>
                            <p class="small text-muted">{{ $ticket->email }}</p>
                        </div>
                        <div class="col-6 text-end">
                            <h6 class="text-muted small mb-1">Data wizyty:</h6>
                            <p class="mb-0 fw-bold text-primary">
                                {{ $ticket->visit_date ?? $ticket->order->visit_date->format('d.m.Y') }}
                            </p>
                        </div>
                    </div>

                    <div class="text-center mb-4">
                        <div class="bg-light p-4 rounded-3 mb-3 qr-container">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ $ticket->qr_code }}"
                                 alt="Kod QR biletu" class="img-fluid">
                        </div>
                        <p class="text-muted mb-0">Kod biletu:</p>
                        <h5 class="text-primary fw-bold">{{ $ticket->qr_code }}</h5>
                    </div>

                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Powrót
                        </a>
                        <button class="btn btn-primary" onclick="window.print()">
                            <i class="bi bi-printer me-1"></i>Drukuj
                        </button>
                    </div>
                </div>

                <div class="card-footer bg-light p-3">
                    <div class="row g-0 text-center">
                        <div class="col-6 border-end">
                            <p class="small mb-1 text-muted">Nr zamówienia</p>
                            <p class="small mb-0 fw-bold">{{ $ticket->order->order_number }}</p>
                        </div>
                        <div class="col-6">
                            <p class="small mb-1 text-muted">Data zakupu</p>
                            <p class="small mb-0">{{ $ticket->created_at->format('d.m.Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body p-3">
                    <div class="d-flex">
                        <i class="bi bi-info-circle text-primary fs-5 me-2"></i>
                        <div>
                            <h6 class="mb-2">Ważne informacje:</h6>
                            <ul class="mb-0 ps-3">
                                <li>Bilet jest <strong>jednorazowy</strong> i ważny tylko w wybranym dniu</li>
                                <li>Prosimy o przybycie 15 minut przed planowanym wejściem</li>
                                <li>Bilet nie podlega zwrotowi ani wymianie</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.mt-6 {
    margin-top: 5rem !important;
}
.ticket-card {
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s;
}
.ticket-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
.qr-container {
    display: inline-block;
    padding: 0.5rem;
    border: 1px dashed #dee2e6;
}
@media print {
    nav, .btn, footer, .card-footer {
        display: none !important;
    }
    .card {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
    }
    .card-header {
        background-color: #f8f9fa !important;
        color: #212529 !important;
    }
    .container {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    body {
        padding: 0 !important;
        margin: 0 !important;
    }
}
</style>

@include('layouts.footer')
</body>
