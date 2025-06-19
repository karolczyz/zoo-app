<div class="modal fade" id="deleteAnimalModal{{ $animal->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.animals.destroy', $animal->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Potwierdzenie usunięcia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <p>Czy na pewno chcesz usunąć zwierzę <strong>{{ $animal->name }}</strong> ({{ $animal->species }})?</p>
                        <p class="mb-0">Ta operacja jest nieodwracalna.</p>
                    </div>

                    @if($animal->image_path)
                        <div class="text-center my-3">
                            <img src="{{ asset('storage/' . $animal->image_path) }}" alt="{{ $animal->name }}"
                                class="img-fluid rounded" style="max-height: 200px">
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Usuń zwierzę
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
