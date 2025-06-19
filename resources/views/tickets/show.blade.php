@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - Bilet'])

<body class="d-flex flex-column min-vh-100 bg-light">
@include('layouts.navbar')

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0 text-center">Bilet wstępu do ZOO</h4>
                </div>

                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h5>{{ $ticket->ticketType->name }}</h5>
                        <p class="text-muted">{{ $ticket->firstname }} {{ $ticket->lastname }}</p>
                    </div>

                    <div class="row mb-4">
                        <div class="col-6">
                            <p class="mb-1 small text-muted">Data ważności:</p>
                            <p class="fw-bold">{{ $ticket->valid_from->format('d.m.Y') }}</p>
                        </div>
                        <div class="col-6 text-end">
                            <p class="mb-1 small text-muted">Cena:</p>
                            <p class="fw-bold">{{ number_format($ticket->price, 2) }} zł</p>
                        </div>
                    </div>

                    <div class="text-center mb-4">
                        <img src="{{ asset('storage/qrcodes/' . $ticket->qr_code . '.png') }}"
                             alt="QR Code" class="img-fluid" style="max-width: 200px;">
                        <p class="mt-2 small text-muted">Kod biletu: {{ $ticket->qr_code }}</p>
                    </div>

                    <div class="alert {{ $ticket->isValid() ? 'alert-success' : 'alert-warning' }}">
                        @if($ticket->isValid())
                            <i class="bi bi-check-circle me-2"></i> Bilet jest ważny.
                        @elseif($ticket->used)
                            <i class="bi bi-exclamation-triangle me-2"></i> Bilet został już wykorzystany.
                        @else
                            <i class="bi bi-exclamation-triangle me-2"></i> Bilet nie jest ważny w dniu dzisiejszym.
                        @endif
                    </div>

                    <p class="small text-center text-muted mt-3">
                        Pokaż ten kod QR przy wejściu do ogrodu zoologicznego.
                    </p>
                </div>

                <div class="card-footer bg-white d-flex justify-content-between py-3">
                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Powrót
                    </a>
                    <button class="btn btn-primary" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Drukuj bilet
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
</body>
