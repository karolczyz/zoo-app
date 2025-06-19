@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - Moje bilety'])

<body class="d-flex flex-column min-vh-100 bg-light">
@include('layouts.navbar')

<div class="container-fluid p-0">
    <div class="position-relative banner-image">
        <img src="{{ asset('images/tickets-banner.jpg') }}" class="img-fluid w-100" alt="Moje bilety" style="height: 300px; object-fit: cover;" onerror="this.src='https://placehold.co/1200x300?text=Moje+Bilety'">
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background-color: rgba(0, 0, 0, 0.5);">
            <div class="text-center text-white p-4">
                <h1 class="display-4 fw-bold">Moje bilety</h1>
                <p class="lead">Historia Twoich zakupów i aktualne bilety</p>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <div class="col-12 mb-4">
            <h2>Twoje bilety</h2>
        </div>
    </div>

    @if($tickets->isEmpty())
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i> Nie masz jeszcze żadnych biletów.
            <a href="{{ route('tickets.types') }}" class="alert-link ms-2">Kup bilet teraz</a>
        </div>
    @else
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <ul class="nav nav-tabs card-header-tabs">
                            <li class="nav-item">
                                <a class="nav-link active" id="active-tickets-tab" data-bs-toggle="tab" href="#active-tickets">Aktywne bilety</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="history-tab" data-bs-toggle="tab" href="#history">Historia</a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="active-tickets">
                                <div class="row g-4">
                                    @php $hasActive = false; @endphp

                                    @foreach($tickets as $ticket)
                                        @if($ticket->isValid())
                                            @php $hasActive = true; @endphp
                                            <div class="col-md-6 col-lg-4">
                                                <div class="card h-100 {{ $ticket->valid_from->isToday() ? 'border-success' : '' }}">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                                            <h5 class="card-title">{{ $ticket->ticketType->name }}</h5>
                                                            @if($ticket->valid_from->isToday())
                                                                <span class="badge bg-success">Dzisiaj</span>
                                                            @endif
                                                        </div>
                                                        <p class="card-text">Data ważności: <strong>{{ $ticket->valid_from->format('d.m.Y') }}</strong></p>
                                                        <p class="card-text">Cena: <strong>{{ number_format($ticket->price, 2) }} zł</strong></p>
                                                        <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-primary mt-2">
                                                            <i class="bi bi-qr-code me-2"></i> Pokaż bilet
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach

                                    @if(!$hasActive)
                                        <div class="col-12">
                                            <div class="alert alert-info mb-0">
                                                <i class="bi bi-info-circle me-2"></i> Nie masz aktualnie aktywnych biletów.
                                                <a href="{{ route('tickets.types') }}" class="alert-link ms-2">Kup bilet teraz</a>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="tab-pane fade" id="history">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Rodzaj biletu</th>
                                                <th>Data wizyty</th>
                                                <th>Cena</th>
                                                <th>Status</th>
                                                <th>Akcje</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($tickets as $ticket)
                                                @if(!$ticket->isValid())
                                                    <tr>
                                                        <td>{{ $ticket->ticketType->name }}</td>
                                                        <td>{{ $ticket->valid_from->format('d.m.Y') }}</td>
                                                        <td>{{ number_format($ticket->price, 2) }} zł</td>
                                                        <td>
                                                            @if($ticket->used)
                                                                <span class="badge bg-secondary">Wykorzystany</span>
                                                            @else
                                                                <span class="badge bg-danger">Nieważny</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-sm btn-outline-secondary">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="text-center mt-4">
        <a href="{{ route('tickets.types') }}" class="btn btn-primary">
            <i class="bi bi-ticket-perforated me-2"></i> Kup nowy bilet
        </a>
    </div>
</div>

@include('layouts.footer')
</body>
