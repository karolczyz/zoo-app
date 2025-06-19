<div class="modal fade" id="editAnimalModal{{ $animal->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.animals.update', $animal->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edytuj zwierzę: {{ $animal->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name{{ $animal->id }}" class="form-label">Nazwa zwierzęcia</label>
                        <input type="text" class="form-control @error('edit_name') is-invalid @enderror"
                            id="edit_name{{ $animal->id }}" name="edit_name"
                            value="{{ old('edit_name', $animal->name) }}" required>
                        @error('edit_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_species{{ $animal->id }}" class="form-label">Gatunek</label>
                        <input type="text" class="form-control @error('edit_species') is-invalid @enderror"
                            id="edit_species{{ $animal->id }}" name="edit_species"
                            value="{{ old('edit_species', $animal->species) }}" required>
                        @error('edit_species')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_description{{ $animal->id }}" class="form-label">Opis</label>
                        <textarea class="form-control @error('edit_description') is-invalid @enderror"
                            id="edit_description{{ $animal->id }}" name="edit_description"
                            rows="5" required>{{ old('edit_description', $animal->description) }}</textarea>
                        @error('edit_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_image{{ $animal->id }}" class="form-label">Zdjęcie</label>
                        <input type="file" class="form-control @error('edit_image') is-invalid @enderror"
                            id="edit_image{{ $animal->id }}" name="edit_image" accept="image/*">
                        <small class="text-muted">Pozostaw puste, aby zachować aktualne zdjęcie</small>
                        @error('edit_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if($animal->image_path)
                            <div class="mt-2 d-flex align-items-center">
                                <img src="{{ asset('storage/' . $animal->image_path) }}"
                                    alt="{{ $animal->name }}" class="img-thumbnail me-2" style="max-height: 100px">
                                <span class="text-muted small">Aktualne zdjęcie</span>
                            </div>
                        @endif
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
