<script>
    function calculateTicketPrice() {
        const ticketTypeSelect = document.getElementById('ticket_type_id');
        const quantityInput = document.getElementById('quantity');
        const priceInput = document.getElementById('price');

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

    function populateUserData() {
        const userSelect = document.getElementById('user_id');
        const firstnameInput = document.getElementById('firstname');
        const lastnameInput = document.getElementById('lastname');
        const emailInput = document.getElementById('email');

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

<div class="modal fade" id="addTicketModal" tabindex="-1" aria-labelledby="addTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.tickets.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addTicketModalLabel">Dodaj nowy bilet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="user_id" class="form-label">Użytkownik</label>
                            <select class="form-select" id="user_id" name="user_id" onchange="populateUserData()">
                                <option value="">-- Bilet dla użytkownika niezarejestrowanego --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                            data-firstname="{{ $user->firstname }}"
                                            data-lastname="{{ $user->lastname }}"
                                            data-email="{{ $user->email }}">
                                        {{ $user->firstname }} {{ $user->lastname }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Wybierz użytkownika, aby automatycznie wypełnić dane osobowe.</div>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="ticket_type_id" class="form-label">Typ biletu <span class="text-danger">*</span></label>
                            <select class="form-select @error('ticket_type_id') is-invalid @enderror"
                                id="ticket_type_id"
                                name="ticket_type_id"
                                onchange="calculateTicketPrice()"
                                required>
                                <option value="">-- Wybierz typ biletu --</option>
                                @foreach($ticketTypes as $type)
                                    <option value="{{ $type->id }}"
                                        data-price="{{ number_format($type->price, 2, '.', '') }}"
                                        {{ old('ticket_type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }} ({{ number_format($type->price, 2) }} zł)
                                    </option>
                                @endforeach
                            </select>
                            @error('ticket_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="firstname" class="form-label">Imię <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('firstname') is-invalid @enderror"
                                id="firstname" name="firstname" value="{{ old('firstname') }}" required>
                            @error('firstname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="lastname" class="form-label">Nazwisko <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('lastname') is-invalid @enderror"
                                id="lastname" name="lastname" value="{{ old('lastname') }}" required>
                            @error('lastname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                            id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="valid_from" class="form-label">Data ważności od <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('valid_from') is-invalid @enderror"
                                id="valid_from" name="valid_from" value="{{ old('valid_from', date('Y-m-d')) }}" required min="{{ date('Y-m-d') }}">
                            @error('valid_from')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="valid_until" class="form-label">Data ważności do <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('valid_until') is-invalid @enderror"
                                id="valid_until" name="valid_until" value="{{ old('valid_until', date('Y-m-d', strtotime('+30 days'))) }}" required>
                            @error('valid_until')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="quantity" class="form-label">Ilość <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity', 1) }}"
                                min="1"
                                max="100"
                                onchange="calculateTicketPrice()"
                                oninput="calculateTicketPrice()"
                                required>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="price" class="form-label">Cena (zł) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" class="form-control @error('price') is-invalid @enderror"
                                    id="price" name="price" value="{{ old('price') }}" step="0.01" min="0" max="9999.99" required readonly>
                                <span class="input-group-text">zł</span>
                            </div>
                            <small class="form-text text-muted">Cena obliczana automatycznie na podstawie typu biletu i ilości</small>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                    <button type="submit" class="btn btn-primary">Dodaj bilet</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('addTicketModal');

        if (modal) {
            modal.addEventListener('shown.bs.modal', function() {
                calculateTicketPrice();
                populateUserData();
                setTimeout(calculateTicketPrice, 100);
                setTimeout(calculateTicketPrice, 300);
            });
        }

        const ticketTypeSelect = document.getElementById('ticket_type_id');
        const quantityInput = document.getElementById('quantity');
        const userSelect = document.getElementById('user_id');

        if (ticketTypeSelect) {
            ticketTypeSelect.addEventListener('change', calculateTicketPrice);
        }

        if (quantityInput) {
            quantityInput.addEventListener('input', calculateTicketPrice);
            quantityInput.addEventListener('change', calculateTicketPrice);
        }

        if (userSelect) {
            userSelect.addEventListener('change', populateUserData);
        }

        calculateTicketPrice();
        populateUserData();
    });
</script>
@endpush
