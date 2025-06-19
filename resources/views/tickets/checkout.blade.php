@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - Dane do zamówienia'])

<body class="d-flex flex-column min-vh-100 bg-light">
@include('layouts.navbar')

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-12 mb-4 text-center">
            <h2 class="fw-bold">Finalizacja zamówienia</h2>
            <p class="text-muted">Wprowadź swoje dane, aby dokończyć zakup biletów</p>
        </div>
    </div>

    @include('layouts.success')
    @include('layouts.error')
    @include('layouts.validation-error')

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h4 class="mb-4 border-bottom pb-2">Dane osobowe</h4>

                    <form action="{{ route('tickets.process') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="firstname" class="form-label">Imię</label>
                                <input type="text" id="firstname" name="firstname"
                                       class="form-control @error('firstname') is-invalid @enderror"
                                       value="{{ Auth::check() ? Auth::user()->firstname : old('firstname') }}"
                                       required>
                                @error('firstname')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="lastname" class="form-label">Nazwisko</label>
                                <input type="text" id="lastname" name="lastname"
                                       class="form-control @error('lastname') is-invalid @enderror"
                                       value="{{ Auth::check() ? Auth::user()->lastname : old('lastname') }}"
                                       required>
                                @error('lastname')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" id="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ Auth::check() ? Auth::user()->email : old('email') }}"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Na ten adres wyślemy potwierdzenie zakupu</small>
                        </div>

                        <div class="mt-3">
                            <label for="phone" class="form-label">Numer telefonu</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-phone"></i></span>
                                <input type="tel" id="phone" name="phone"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ Auth::check() ? Auth::user()->phone : old('phone') }}"
                                       placeholder="np. 123-456-789"
                                       required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-3">
                            <label for="visit_date" class="form-label">Data wizyty</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                <input type="date" id="visit_date" name="visit_date"
                                       class="form-control @error('visit_date') is-invalid @enderror"
                                       min="{{ date('Y-m-d') }}"
                                       value="{{ old('visit_date') }}"
                                       required>
                                @error('visit_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Bilet będzie ważny tylko w wybranym dniu</small>
                        </div>

                        <div class="alert alert-info mt-4">
                            <div class="d-flex">
                                <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                                <div>
                                    <strong>Informacja o biletach</strong>
                                    <p class="mb-0 small">Po złożeniu zamówienia otrzymasz bilety w formie elektronicznej na podany adres email. Bilety możesz wydrukować lub pokazać w formie elektronicznej przy wejściu.</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                            <a href="{{ route('tickets.types') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i> Wróć do wyboru biletów
                            </a>
                            <button type="submit" class="btn btn-primary px-4 py-2">
                                <i class="bi bi-credit-card me-2"></i> Zamawiam i płacę
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-cart-check me-2"></i>Podsumowanie</h5>
                </div>
                <div class="card-body p-4">
                    <ul class="list-group list-group-flush mb-3">
                        @foreach($selectedTickets as $ticket)
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                                <div>
                                    <span class="fw-bold">{{ $ticket['name'] }}</span>
                                    <div class="text-muted small mt-1">{{ $ticket['quantity'] }} × {{ number_format($ticket['price'], 2) }} zł</div>
                                </div>
                                <span class="ms-2 fw-bold">{{ number_format($ticket['subtotal'], 2) }} zł</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="d-flex justify-content-between align-items-center fw-bold border-top pt-3">
                        <span>Razem do zapłaty:</span>
                        <span class="text-primary fs-5">{{ number_format($totalAmount, 2) }} zł</span>
                    </div>
                </div>
                <div class="card-footer bg-light py-3">
                    <div class="d-flex align-items-center text-success small">
                        <i class="bi bi-shield-check me-2"></i>
                        <span>Bezpieczne płatności</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
</body>
