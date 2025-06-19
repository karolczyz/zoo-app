@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - Wybór biletów dla rezerwacji grupowej'])

<body class="d-flex flex-column min-vh-100 bg-light">
@include('layouts.navbar')

<div class="container py-5 mt-5 mb-5">
    <div class="row mb-4">
        <div class="col-lg-8 mx-auto text-center">
            <h2 class="fw-bold">Wybierz bilety dla grupy</h2>
            <p class="text-muted">Wybierz rodzaje biletów dla Twojej rezerwacji grupowej</p>

            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                Wybierz dokładnie <strong>{{ $reservation->group_size }}</strong> biletów, aby kontynuować.
            </div>
        </div>
    </div>

    <form action="{{ route('reservations.tickets.store') }}" method="POST">
        @csrf
        <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">
        <input type="hidden" name="guide" value="{{ isset($reservation->guide_requested) && $reservation->guide_requested ? 1 : 0 }}">
        <input type="hidden" id="guide-selected" value="{{ isset($reservation->guide_requested) && $reservation->guide_requested ? 1 : 0 }}">

        <div class="row g-4">
            @foreach ($tickets as $ticket)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex flex-column align-items-center text-center p-4">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                                <i class="bi bi-ticket-perforated-fill fs-1"></i>
                            </div>
                            <h5 class="card-title fw-bold">{{ $ticket->name }}</h5>
                            <p class="text-muted">{{ $ticket->description }}</p>
                            <p class="fs-4 fw-bold text-primary mb-3">{{ number_format($ticket->price, 2) }} zł</p>

                            <div class="input-group mb-3 ticket-counter" style="max-width: 150px;">
                                <button type="button" class="btn btn-outline-primary decrement-btn">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <input type="number"
                                       name="tickets[{{ $loop->index }}][quantity]"
                                       class="form-control text-center ticket-quantity"
                                       min="0" value="0" readonly
                                       data-ticket-id="{{ $ticket->id }}"
                                       data-price="{{ $ticket->price }}">
                                <button type="button" class="btn btn-outline-primary increment-btn">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                            <input type="hidden" name="tickets[{{ $loop->index }}][type_id]" value="{{ $ticket->id }}">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>


        @if(isset($reservation->guide_requested) && $reservation->guide_requested)
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                        <i class="bi bi-person-badge fs-5"></i>
                    </div>
                    <div>
                        <h5 class="mb-1 fw-bold">Przewodnik wybrany (+50 zł)</h5>
                        <p class="text-muted small mb-0">Twoja grupa będzie miała dedykowanego przewodnika podczas wizyty</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @include('layouts.validation-error')
        @include('layouts.success')

        <div class="card bg-white shadow-sm mt-5 mb-4">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <h5 class="mb-1 fw-bold">Podsumowanie</h5>
                        <div>
                            <span class="badge bg-primary me-2">
                                <i class="bi bi-ticket-fill"></i> <span id="totalTickets">0</span>
                            </span>
                            <small class="text-muted">z {{ $reservation->group_size }} wymaganych</small>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-center my-3 my-md-0">
                        <div id="ticketStatus" class="fw-bold text-danger"></div>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <h4 class="text-primary mb-0 fw-bold">Suma: <span id="totalPrice">0.00</span> zł</h4>
                        @if(isset($reservation->guide) && $reservation->guide)
                            <div class="text-muted small">+ Przewodnik: 50.00 zł</div>
                        @endif
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100 py-2" id="submitButton" disabled>
                            <i class="bi bi-credit-card me-2"></i> Przejdź do płatności
                        </button>

                        <div class="alert alert-info mb-0 mt-3">
                            <i class="bi bi-info-circle me-2"></i>
                            Po zatwierdzeniu wyboru biletów zostaniesz przekierowany do bezpiecznej płatności online.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@include('layouts.footer')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const groupSize = {{ $reservation->group_size }};
        const guidePrice = 50;
        const guideSelected = document.getElementById('guide-selected').value === '1';

        document.querySelectorAll('.increment-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentNode.querySelector('.ticket-quantity');
                const currentValue = parseInt(input.value || 0);
                const allTickets = calculateTotalTickets();

                if (allTickets < groupSize) {
                    input.value = currentValue + 1;
                    updateSummary();
                }
            });
        });

        document.querySelectorAll('.decrement-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentNode.querySelector('.ticket-quantity');
                const currentValue = parseInt(input.value || 0);
                if (currentValue > 0) {
                    input.value = currentValue - 1;
                    updateSummary();
                }
            });
        });

        updateSummary();

        document.addEventListener('keydown', function(e) {
            if (document.activeElement.classList.contains('ticket-quantity')) {
                if (e.key === 'ArrowUp') {
                    const currentValue = parseInt(document.activeElement.value || 0);
                    const allTickets = calculateTotalTickets();

                    if (allTickets < groupSize) {
                        document.activeElement.value = currentValue + 1;
                        updateSummary();
                    }
                    e.preventDefault();
                } else if (e.key === 'ArrowDown') {
                    const currentValue = parseInt(document.activeElement.value || 0);
                    if (currentValue > 0) {
                        document.activeElement.value = currentValue - 1;
                        updateSummary();
                    }
                    e.preventDefault();
                }
            }
        });

        function calculateTotalTickets() {
            let total = 0;
            document.querySelectorAll('.ticket-quantity').forEach(input => {
                total += parseInt(input.value || 0);
            });
            return total;
        }

        function updateSummary() {
            let totalTickets = 0;
            let totalPrice = 0;

            document.querySelectorAll('.ticket-quantity').forEach(input => {
                const quantity = parseInt(input.value || 0);
                const price = parseFloat(input.getAttribute('data-price'));

                totalTickets += quantity;
                totalPrice += quantity * price;
            });

            if (guideSelected) {
                totalPrice += guidePrice;
            }

            document.getElementById('totalTickets').textContent = totalTickets;
            document.getElementById('totalPrice').textContent = totalPrice.toFixed(2);

            const submitButton = document.getElementById('submitButton');
            const ticketStatus = document.getElementById('ticketStatus');

            if (totalTickets === groupSize) {
                submitButton.disabled = false;
                ticketStatus.textContent = "Prawidłowa liczba biletów";
                ticketStatus.className = "fw-bold text-success";
            } else if (totalTickets < groupSize) {
                submitButton.disabled = true;
                const remaining = groupSize - totalTickets;
                ticketStatus.textContent = `Dodaj jeszcze ${remaining} ${remaining === 1 ? 'bilet' : remaining < 5 ? 'bilety' : 'biletów'}`;
                ticketStatus.className = "fw-bold text-danger";
            } else {
                submitButton.disabled = true;
                const excess = totalTickets - groupSize;
                ticketStatus.textContent = `Usuń ${excess} ${excess === 1 ? 'bilet' : excess < 5 ? 'bilety' : 'biletów'}`;
                ticketStatus.className = "fw-bold text-danger";
            }
        }
    });
</script>
</body>
