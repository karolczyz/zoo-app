@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - Wybór biletów'])

<body class="d-flex flex-column min-vh-100 bg-light">
@include('layouts.navbar')

<div class="container-fluid p-0">
    <div class="position-relative banner-image">
        <img src="{{ asset('images/tickets-banner.jpg') }}" class="img-fluid w-100" alt="Bilety" style="height: 400px; object-fit: cover;" onerror="this.src='https://placehold.co/1200x400?text=Bilety'">
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background-color: rgba(0, 0, 0, 0.5);">
            <div class="text-center text-white p-4">
                <h1 class="display-4 fw-bold">Bilety do ZOO</h1>
                <p class="lead">Wybierz odpowiedni bilet i zaplanuj wizytę w naszym ogrodzie zoologicznym</p>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="text-center fw-bold">Wybierz rodzaj biletów</h2>
            <p class="text-center text-muted">Oferujemy różne rodzaje biletów dostosowane do Twoich potrzeb</p>
        </div>
    </div>

    @include('layouts.error')

    <form action="{{ route('tickets.selection.store') }}" method="POST" id="ticketSelectionForm">
        @csrf
        <div class="row g-4">
            @foreach($ticketTypes as $ticketType)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex flex-column align-items-center text-center p-4">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                                <i class="bi bi-ticket-perforated-fill fs-1"></i>
                            </div>
                            <h5 class="card-title fw-bold">{{ $ticketType->name }}</h5>
                            <p class="text-muted">{{ $ticketType->description }}</p>
                            <p class="fs-4 fw-bold text-primary mb-3">{{ number_format($ticketType->price, 2) }} zł</p>

                            <div class="input-group mb-3" style="max-width: 150px;">
                                <button type="button" class="btn btn-outline-secondary ticket-minus rounded-start" data-id="{{ $ticketType->id }}">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <input type="number" class="form-control text-center ticket-quantity"
                                       id="ticket-{{ $ticketType->id }}"
                                       name="tickets[{{ $loop->index }}][quantity]"
                                       min="0" value="0"
                                       data-price="{{ $ticketType->price }}"
                                       readonly>
                                <button type="button" class="btn btn-outline-secondary ticket-plus rounded-end" data-id="{{ $ticketType->id }}">
                                    <i class="bi bi-plus"></i>
                                </button>
                                <input type="hidden" name="tickets[{{ $loop->index }}][type_id]" value="{{ $ticketType->id }}">
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card bg-white shadow-sm mt-5">
            <div class="card-body py-3">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0 fw-bold">Podsumowanie</h5>
                        <div class="mt-2">
                            <span class="badge bg-primary me-2">
                                <i class="bi bi-ticket-fill"></i> <span id="totalTickets">0</span> biletów
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h4 class="text-primary mb-3 fw-bold">Suma: <span id="totalPrice">0.00</span> zł</h4>
                        <button type="submit" class="btn btn-primary px-4 py-2" id="submitButton" disabled>
                            Przejdź do zamówienia <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@include('layouts.footer')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        updateSummary();

        document.querySelectorAll('.ticket-plus').forEach(button => {
            button.addEventListener('click', function() {
                const ticketId = this.getAttribute('data-id');
                const input = document.getElementById('ticket-' + ticketId);
                input.value = parseInt(input.value) + 1;
                updateSummary();
            });
        });

        document.querySelectorAll('.ticket-minus').forEach(button => {
            button.addEventListener('click', function() {
                const ticketId = this.getAttribute('data-id');
                const input = document.getElementById('ticket-' + ticketId);
                if (parseInt(input.value) > 0) {
                    input.value = parseInt(input.value) - 1;
                    updateSummary();
                }
            });
        });

        document.querySelectorAll('.ticket-quantity').forEach(input => {
            input.addEventListener('change', updateSummary);
        });
    });

    function updateSummary() {
        let totalQuantity = 0;
        let totalPrice = 0;

        document.querySelectorAll('.ticket-quantity').forEach(input => {
            const quantity = parseInt(input.value) || 0;
            const price = parseFloat(input.getAttribute('data-price'));

            totalQuantity += quantity;
            totalPrice += price * quantity;
        });

        document.getElementById('totalTickets').textContent = totalQuantity;
        document.getElementById('totalPrice').textContent = totalPrice.toFixed(2);

        document.getElementById('submitButton').disabled = totalQuantity === 0;
    }
</script>
</body>
