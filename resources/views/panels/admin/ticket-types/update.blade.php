<div class="modal fade" id="editTicketTypeModal{{ $ticketType->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.ticket-types.update', $ticketType->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edytuj rodzaj biletu: {{ $ticketType->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name{{ $ticketType->id }}" class="form-label">Nazwa biletu</label>
                        <input type="text" class="form-control @error('edit_name') is-invalid @enderror"
                            id="edit_name{{ $ticketType->id }}" name="edit_name"
                            value="{{ old('edit_name', $ticketType->name) }}" required>
                        @error('edit_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_price{{ $ticketType->id }}" class="form-label">Cena (zł)</label>
                        <div class="input-group">
                            <input type="number" class="form-control @error('edit_price') is-invalid @enderror"
                                id="edit_price{{ $ticketType->id }}" name="edit_price"
                                value="{{ old('edit_price', $ticketType->price) }}" step="0.01" min="0" required>
                            <span class="input-group-text">zł</span>
                            @error('edit_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_description{{ $ticketType->id }}" class="form-label">Opis</label>
                        <textarea class="form-control @error('edit_description') is-invalid @enderror"
                            id="edit_description{{ $ticketType->id }}" name="edit_description"
                            rows="3">{{ old('edit_description', $ticketType->description) }}</textarea>
                        @error('edit_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Zapisz zmiany
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
