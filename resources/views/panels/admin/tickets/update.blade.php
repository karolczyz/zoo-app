<script>
    function calculateEditTicketPrice(ticketId) {
        const ticketTypeSelect = document.getElementById('edit_ticket_type_id' + ticketId);
        const quantityInput = document.getElementById('edit_quantity' + ticketId);
        const priceInput = document.getElementById('edit_price' + ticketId);

        if (!ticketTypeSelect || !quantityInput || !priceInput) {
            return;
        }

        if (ticketTypeSelect.value === '') {
            priceInput.value = '';
            return;
        }

        const selectedOption = ticketTypeSelect.options[ticketTypeSelect.selectedIndex];
        if (!selectedOption || !selectedOption.dataset.price) {
            return;
        }

        const unitPrice = parseFloat(selectedOption.dataset.price);
        const quantity = parseInt(quantityInput.value) || 1;

        if (!isNaN(unitPrice) && !isNaN(quantity)) {
            const totalPrice = (unitPrice * quantity).toFixed(2);
            priceInput.value = totalPrice;
        }
    }

    function populateEditUserData(ticketId) {
        const userSelect = document.getElementById('edit_user_id' + ticketId);
        const firstnameInput = document.getElementById('edit_firstname' + ticketId);
        const lastnameInput = document.getElementById('edit_lastname' + ticketId);
        const emailInput = document.getElementById('edit_email' + ticketId);

        if (!userSelect || !firstnameInput || !lastnameInput || !emailInput) {
            return;
        }

        const selectedOption = userSelect.options[userSelect.selectedIndex];

        if (userSelect.value === '') {
            firstnameInput.value = '';
            lastnameInput.value = '';
            emailInput.value = '';

            firstnameInput.removeAttribute('readonly');
            lastnameInput.removeAttribute('readonly');
            emailInput.removeAttribute('readonly');

            firstnameInput.classList.remove('bg-light');
            lastnameInput.classList.remove('bg-light');
            emailInput.classList.remove('bg-light');
        } else {
            firstnameInput.value = selectedOption.dataset.firstname || '';
            lastnameInput.value = selectedOption.dataset.lastname || '';
            emailInput.value = selectedOption.dataset.email || '';

            firstnameInput.setAttribute('readonly', 'readonly');
            lastnameInput.setAttribute('readonly', 'readonly');
            emailInput.setAttribute('readonly', 'readonly');

            firstnameInput.classList.add('bg-light');
            lastnameInput.classList.add('bg-light');
            emailInput.classList.add('bg-light');
        }
    }
</script>

<div class="modal fade" id="editTicketModal{{ $ticket->id }}" tabindex="-1" aria-labelledby="editTicketModalLabel{{ $ticket->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.tickets.update', $ticket) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editTicketModalLabel{{ $ticket->id }}">Edytuj bilet #{{ $ticket->id }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_user_id{{ $ticket->id }}" class="form-label">Użytkownik</label>
                            <select class="form-select" id="edit_user_id{{ $ticket->id }}" name="edit_user_id" onchange="populateEditUserData('{{ $ticket->id }}')">
                                <option value="">-- Bilet dla użytkownika niezarejestrowanego --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                            data-firstname="{{ $user->firstname }}"
                                            data-lastname="{{ $user->lastname }}"
                                            data-email="{{ $user->email }}"
                                            {{ $ticket->user_id == $user->id ? 'selected' : '' }}>
                                        {{ $user->firstname }} {{ $user->lastname }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_ticket_type_id{{ $ticket->id }}" class="form-label">Typ biletu <span class="text-danger">*</span></label>
                            <select class="form-select"
                                    id="edit_ticket_type_id{{ $ticket->id }}"
                                    name="edit_ticket_type_id"
                                    onchange="calculateEditTicketPrice('{{ $ticket->id }}')"
                                    required>
                                <option value="">-- Wybierz typ biletu --</option>
                                @foreach($ticketTypes as $type)
                                    <option value="{{ $type->id }}"
                                            data-price="{{ number_format($type->price, 2, '.', '') }}"
                                            {{ $ticket->ticket_type_id == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }} ({{ number_format($type->price, 2) }} zł)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_firstname{{ $ticket->id }}" class="form-label">Imię <span class="text-danger">*</span></label>
                            <input type="text" class="form-control"
                                id="edit_firstname{{ $ticket->id }}" name="edit_firstname" value="{{ $ticket->firstname }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_lastname{{ $ticket->id }}" class="form-label">Nazwisko <span class="text-danger">*</span></label>
                            <input type="text" class="form-control"
                                id="edit_lastname{{ $ticket->id }}" name="edit_lastname" value="{{ $ticket->lastname }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_email{{ $ticket->id }}" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control"
                            id="edit_email{{ $ticket->id }}" name="edit_email" value="{{ $ticket->email }}" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_valid_from{{ $ticket->id }}" class="form-label">Data ważności od <span class="text-danger">*</span></label>
                            <input type="date" class="form-control"
                                id="edit_valid_from{{ $ticket->id }}"
                                name="edit_valid_from"
                                value="{{ is_string($ticket->valid_from) ? $ticket->valid_from : $ticket->valid_from->format('Y-m-d') }}"
                                required min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_valid_until{{ $ticket->id }}" class="form-label">Data ważności do</label>
                            <input type="date" class="form-control"
                                id="edit_valid_until{{ $ticket->id }}"
                                name="edit_valid_until"
                                value="{{ is_string($ticket->valid_until) ? $ticket->valid_until : $ticket->valid_until->format('Y-m-d') }}"
                                required min="{{ date('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_quantity{{ $ticket->id }}" class="form-label">Ilość</label>
                            <input type="number" class="form-control"
                                id="edit_quantity{{ $ticket->id }}"
                                name="edit_quantity"
                                value="{{ $ticket->quantity }}"
                                onchange="calculateEditTicketPrice('{{ $ticket->id }}')"
                                oninput="calculateEditTicketPrice('{{ $ticket->id }}')"
                                min="1" max="100" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_price{{ $ticket->id }}" class="form-label">Cena (zł)</label>
                            <div class="input-group">
                                <input type="number" class="form-control"
                                    id="edit_price{{ $ticket->id }}" name="edit_price" value="{{ $ticket->price }}" step="0.01" min="0" max="9999.99" required readonly>
                                <span class="input-group-text">zł</span>
                            </div>
                            <small class="form-text text-muted">Cena obliczana automatycznie na podstawie typu biletu i ilości</small>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Status biletu</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="edit_used" id="edit_used_no{{ $ticket->id }}" value="0" {{ !$ticket->used ? 'checked' : '' }}>
                            <label class="form-check-label" for="edit_used_no{{ $ticket->id }}">
                                <i class="bi bi-circle text-success me-1"></i>Bilet aktywny (nie wykorzystany)
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="edit_used" id="edit_used_yes{{ $ticket->id }}" value="1" {{ $ticket->used ? 'checked' : '' }}>
                            <label class="form-check-label" for="edit_used_yes{{ $ticket->id }}">
                                <i class="bi bi-check-circle text-secondary me-1"></i>Bilet wykorzystany
                            </label>
                        </div>
                    </div>

                    <div class="mt-3">
                        <div class="alert alert-info">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-info-circle me-2"></i>
                                <div>
                                    <strong>Kod QR: </strong>
                                    <span>{{ pathinfo(basename($ticket->qr_code), PATHINFO_FILENAME) }}</span>
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#qrCodeModal{{ $ticket->id }}">
                                        <i class="bi bi-qr-code ms-2" title="Pokaż kod QR"></i>
                                    </a>
                                    <p class="mb-0 small">Kody QR są generowane automatycznie i nie mogą być edytowane.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                    <button type="submit" class="btn btn-primary">Zapisz zmiany</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="qrCodeModal{{ $ticket->id }}" tabindex="-1" aria-labelledby="qrCodeModalLabel{{ $ticket->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="qrCodeModalLabel{{ $ticket->id }}">Kod QR biletu #{{ $ticket->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($ticket->qr_code) }}" alt="Kod QR biletu" class="img-fluid mb-3">
                <div class="mt-3">
                    <p class="fw-bold">{{ pathinfo(basename($ticket->qr_code), PATHINFO_FILENAME) }}</p>
                    <p class="mb-0 small text-muted">
                        Bilet dla: {{ $ticket->firstname }} {{ $ticket->lastname }}<br>
                        Ważny: {{ is_string($ticket->valid_from) ? $ticket->valid_from : $ticket->valid_from->format('d.m.Y') }} -
                        {{ is_string($ticket->valid_until) ? $ticket->valid_until : $ticket->valid_until->format('d.m.Y') }}
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Zamknij</button>
                <a href="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($ticket->qr_code) }}" download class="btn btn-primary">
                    <i class="bi bi-download me-2"></i>Pobierz kod QR
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ticketId = '{{ $ticket->id }}';
        const modal = document.getElementById('editTicketModal' + ticketId);

        if (modal) {
            modal.addEventListener('shown.bs.modal', function() {
                calculateEditTicketPrice(ticketId);
                populateEditUserData(ticketId);
                setTimeout(function() {
                    calculateEditTicketPrice(ticketId);
                }, 200);
            });
        }

        if (modal && modal.classList.contains('show')) {
            calculateEditTicketPrice(ticketId);
            populateEditUserData(ticketId);
        }
    });
</script>
@endpush
