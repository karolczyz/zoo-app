<div class="modal fade" id="editReservationModal{{ $reservation->id }}" tabindex="-1" aria-labelledby="editReservationModalLabel{{ $reservation->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.reservations.update', $reservation->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editReservationModalLabel{{ $reservation->id }}">Edytuj rezerwację #{{ $reservation->id }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_user_id{{ $reservation->id }}" class="form-label">Użytkownik</label>
                        <select class="form-select" id="edit_user_id{{ $reservation->id }}" name="user_id" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $reservation->user_id == $user->id ? 'selected' : '' }}>
                                    {{ $user->firstname }} {{ $user->lastname }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_visit_date{{ $reservation->id }}" class="form-label">Data wizyty</label>
                        <input type="date" class="form-control" id="edit_visit_date{{ $reservation->id }}" name="visit_date" value="{{ $reservation->visit_date->format('Y-m-d') }}" required min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label for="edit_group_size{{ $reservation->id }}" class="form-label">Liczba osób</label>
                        <input type="number" class="form-control" id="edit_group_size{{ $reservation->id }}" name="group_size" value="{{ $reservation->group_size }}" required min="1" max="50">
                    </div>
                    <div class="mb-3">
                        <label for="edit_status{{ $reservation->id }}" class="form-label">Status</label>
                        <select class="form-select" id="edit_status{{ $reservation->id }}" name="status" required>
                            <option value="pending" {{ $reservation->status == 'pending' ? 'selected' : '' }}>Oczekująca</option>
                            <option value="confirmed" {{ $reservation->status == 'confirmed' ? 'selected' : '' }}>Potwierdzona</option>
                            <option value="cancelled" {{ $reservation->status == 'cancelled' ? 'selected' : '' }}>Anulowana</option>
                            <option value="completed" {{ $reservation->status == 'completed' ? 'selected' : '' }}>Zakończona</option>
                        </select>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="edit_guide_requested{{ $reservation->id }}" name="guide_requested" value="1" {{ $reservation->guide_requested ? 'checked' : '' }}>
                        <label class="form-check-label" for="edit_guide_requested{{ $reservation->id }}">Przewodnik wymagany</label>
                    </div>
                    <div class="mb-3 edit-guide-select{{ $reservation->id }} {{ !$reservation->guide_requested ? 'd-none' : '' }}">
                        <label for="edit_guide_id{{ $reservation->id }}" class="form-label">Przewodnik</label>
                        <select class="form-select" id="edit_guide_id{{ $reservation->id }}" name="guide_id">
                            <option value="">-- Wybierz przewodnika --</option>
                            @foreach($guides as $guide)
                                <option value="{{ $guide->id }}" {{ ($reservation->guide_requested &&
                                    $reservation->joinedGroupReservation &&
                                    $reservation->joinedGroupReservation->guide &&
                                    $reservation->joinedGroupReservation->guide_id == $guide->id) ? 'selected' : '' }}>
                                    {{ $guide->firstname }} {{ $guide->lastname }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                    <button type="submit" class="btn btn-success">Zapisz zmiany</button>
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
