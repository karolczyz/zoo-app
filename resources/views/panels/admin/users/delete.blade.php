<div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Potwierdzenie usunięcia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($user->id === auth()->id())
                        <div class="alert alert-danger">
                            <i class="bi bi-shield-exclamation me-2"></i>
                            <span>Nie możesz usunąć własnego konta.</span>
                        </div>
                    @elseif($user->reservations()->exists() || $user->tickets()->exists())
                        <div class="alert alert-warning">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            <p class="mb-0">
                                Nie można usunąć tego użytkownika, ponieważ posiada on
                                @if($user->reservations()->exists())
                                    <strong>rezerwacje</strong>
                                @endif
                                @if($user->reservations()->exists() && $user->tickets()->exists())
                                    i
                                @endif
                                @if($user->tickets()->exists())
                                    <strong>bilety</strong>
                                @endif
                                w systemie.
                            </p>
                        </div>
                    @else
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <p>Czy na pewno chcesz usunąć użytkownika <strong>{{ $user->firstname }} {{ $user->lastname }}</strong>?</p>
                            <p class="mb-0">Ta operacja jest nieodwracalna.</p>
                        </div>

                       <div class="mt-3 d-flex align-items-center p-3 border rounded bg-light">
                            @if($user->avatar)
                                <img id="fullSizePreview-{{ $user->id }}"
                                    src="{{ asset('storage/' . $user->avatar) }}"
                                    alt="Zdjęcie profilowe"
                                    class="rounded-circle avatar-lg me-3"
                                    style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                <div id="fullSizePreview-{{ $user->id }}"
                                    class="rounded-circle d-flex align-items-center justify-content-center me-3 bg-{{ $user->role == 'admin' ? 'danger' : 'primary' }}"
                                    style="width: 50px; height: 50px;">
                                    <span id="initials-avatar-{{ $user->id }}"
                                        class="text-white fw-bold bg-{{ $user->role == 'admin' ? 'danger' : 'secondary' }}"
                                        style="font-size: 1.2rem;">
                                        {{ strtoupper(substr($user->firstname, 0, 1)) }}{{ strtoupper(substr($user->lastname, 0, 1)) }}
                                    </span>
                                </div>
                            @endif
                            <div class="flex-grow-1">
                                <div class="fw-bold mb-1">{{ $user->firstname }} {{ $user->lastname }}</div>
                                <div class="text-muted mb-2">{{ $user->email }}</div>
                                <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : 'secondary' }}">
                                    {{ $user->role == 'admin' ? 'Administrator' : 'Użytkownik' }}
                                </span>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                    <button type="submit" class="btn btn-danger"
                            {{ $user->id === auth()->id() || $user->reservations()->exists() || $user->tickets()->exists() ? 'disabled' : '' }}>
                        <i class="bi bi-trash me-1"></i>Usuń użytkownika
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
