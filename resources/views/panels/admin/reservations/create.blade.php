<div class="modal fade" id="addReservationModal" tabindex="-1" aria-labelledby="addReservationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.reservations.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addReservationModalLabel">Dodaj nową rezerwację</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Użytkownik</label>
                        <select class="form-select" id="user_id" name="user_id" required>
                            <option value="">-- Wybierz użytkownika --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->firstname }} {{ $user->lastname }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="visit_date" class="form-label">Data wizyty</label>
                        <input type="date" class="form-control" id="visit_date" name="visit_date" required min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label for="group_size" class="form-label">Liczba osób</label>
                        <input type="number" class="form-control" id="group_size" name="group_size" required min="1" max="20" value="1">
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="pending">Oczekująca</option>
                            <option value="confirmed">Potwierdzona</option>
                            <option value="cancelled">Anulowana</option>
                            <option value="completed">Zakończona</option>
                        </select>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="guide_requested" name="guide_requested" value="1">
                        <label class="form-check-label" for="guide_requested">Przewodnik wymagany</label>
                    </div>
                    <div class="mb-3 guide-select d-none">
                        <label for="guide_id" class="form-label">Przewodnik</label>
                        <select class="form-select" id="guide_id" name="guide_id">
                            <option value="">-- Wybierz przewodnika --</option>
                            @foreach($guides as $guide)
                                <option value="{{ $guide->id }}">{{ $guide->firstname }} {{ $guide->lastname }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                    <button type="submit" class="btn btn-primary">Zapisz rezerwację</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
    <script>
    @if(session('openModal'))
            const modalToOpen = new bootstrap.Modal(document.getElementById('{{ session('openModal') }}'));
            modalToOpen.show();
    @endif
</script>
@endpush
