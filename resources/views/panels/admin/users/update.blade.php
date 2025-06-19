<div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="editUserModalLabel{{ $user->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel{{ $user->id }}">Edytuj użytkownika</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-3 text-center mb-3 mb-md-0">
                            <div class="position-relative">
                                <div id="avatar-container-{{ $user->id }}" class="rounded-circle avatar-lg d-flex align-items-center justify-content-center text-white">
                                    @if($user->avatar)
                                        <img id="fullSizePreview-{{ $user->id }}" src="{{ asset('storage/' . $user->avatar) }}" alt="Zdjęcie profilowe" class="rounded-circle avatar-lg" style="width: 100px; height: 100px; object-fit: cover;">
                                    @else
                                        <div id="fullSizePreview-{{ $user->id }}" class="rounded-circle d-flex align-items-center justify-content-center bg-primary bg-opacity-10" style="width: 100px; height: 100px;">
                                            <span id="initials-avatar-{{ $user->id }}" class="text-primary" style="font-size: 2rem;">{{ strtoupper(substr($user->firstname, 0, 1)) }}{{ strtoupper(substr($user->lastname, 0, 1)) }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <label for="avatar-{{ $user->id }}" class="form-label">Zdjęcie profilowe</label>
                            <input type="file" class="form-control @error('avatar') is-invalid @enderror"
                                id="avatar-{{ $user->id }}" name="avatar" accept="image/*" onchange="previewFullSizeImage(this, {{ $user->id }})">
                            <div class="form-text">Dozwolone formaty: JPG, PNG. Maksymalny rozmiar: 2MB.</div>
                            <div id="previewNotice-{{ $user->id }}" class="alert alert-info mt-2 d-none">
                                <i class="bi bi-info-circle me-2"></i>To jest podgląd zdjęcia. Aby zapisać zmiany, kliknij "Zapisz zmiany".
                            </div>
                            @error('avatar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="mt-2">
                                <button type="button" id="resetImageButton-{{ $user->id }}" class="btn btn-outline-secondary btn-sm d-none" onclick="resetImagePreview({{ $user->id }})">
                                    <i class="bi bi-x-circle me-1"></i>Anuluj wybór zdjęcia
                                </button>

                                @if($user->avatar)
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="document.getElementById('removeAvatar-{{ $user->id }}').value = '1'; resetToDefaultAvatar({{ $user->id }})">
                                        <i class="bi bi-trash me-1"></i>Usuń zdjęcie
                                    </button>
                                    <input type="hidden" id="removeAvatar-{{ $user->id }}" name="remove_avatar" value="0">
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_firstname{{ $user->id }}" class="form-label">Imię</label>
                            <input type="text" class="form-control @error('edit_firstname') is-invalid @enderror"
                                id="edit_firstname{{ $user->id }}" name="edit_firstname" value="{{ old('edit_firstname', $user->firstname) }}" required
                                onkeyup="updateInitialsAvatar({{ $user->id }})">
                            @error('edit_firstname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="edit_lastname{{ $user->id }}" class="form-label">Nazwisko</label>
                            <input type="text" class="form-control @error('edit_lastname') is-invalid @enderror"
                                id="edit_lastname{{ $user->id }}" name="edit_lastname" value="{{ old('edit_lastname', $user->lastname) }}" required
                                onkeyup="updateInitialsAvatar({{ $user->id }})">
                            @error('edit_lastname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_email{{ $user->id }}" class="form-label">Email</label>
                        <input type="email" class="form-control @error('edit_email') is-invalid @enderror"
                            id="edit_email{{ $user->id }}" name="edit_email" value="{{ old('edit_email', $user->email) }}" required>
                        @error('edit_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @else
                            <div class="form-text">Adres email będzie używany do logowania.</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_phone{{ $user->id }}" class="form-label">Numer telefonu</label>
                        <input type="text" class="form-control @error('edit_phone') is-invalid @enderror"
                            id="edit_phone{{ $user->id }}" name="edit_phone" value="{{ old('edit_phone', $user->phone) }}">
                        @error('edit_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_password{{ $user->id }}" class="form-label">
                                Nowe hasło <span class="text-muted">(opcjonalnie)</span>
                            </label>
                            <input type="password" class="form-control @error('edit_password') is-invalid @enderror"
                                id="edit_password{{ $user->id }}" name="edit_password">
                            @error('edit_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                <div class="form-text">Pozostaw puste, aby zachować aktualne hasło.</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="edit_password_confirmation{{ $user->id }}" class="form-label">Powtórz nowe hasło</label>
                            <input type="password" class="form-control"
                                id="edit_password_confirmation{{ $user->id }}" name="edit_password_confirmation">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_role{{ $user->id }}" class="form-label">Rola</label>
                        <select class="form-select @error('edit_role') is-invalid @enderror" id="edit_role{{ $user->id }}" name="edit_role" required>
                            <option value="user" {{ (old('edit_role', $user->role) == 'user') ? 'selected' : '' }}>Użytkownik</option>
                            <option value="admin" {{ (old('edit_role', $user->role) == 'admin') ? 'selected' : '' }}>Administrator</option>
                        </select>
                        @error('edit_role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @else
                            <div class="form-text">
                                Określa poziom uprawnień użytkownika w systemie.
                            </div>
                        @enderror
                    </div>

                    @if($user->id === auth()->id())
                        <div class="alert alert-warning d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                            <div>
                                <strong>Uwaga:</strong> Edytujesz własne konto. Zmiana roli może ograniczyć Twoje uprawnienia i zablokować dostęp do panelu administratora.
                            </div>
                        </div>
                    @endif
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

<script>
function previewFullSizeImage(input, userId) {
    const fullSizePreview = document.getElementById('fullSizePreview-' + userId);
    const previewNotice = document.getElementById('previewNotice-' + userId);
    const resetButton = document.getElementById('resetImageButton-' + userId);
    const initialsAvatar = document.getElementById('initials-avatar-' + userId);

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            if (fullSizePreview.tagName === 'DIV') {
                const img = document.createElement('img');
                img.id = 'fullSizePreview-' + userId;
                img.src = e.target.result;
                img.alt = 'Zdjęcie profilowe';
                img.className = 'rounded-circle avatar-lg';
                img.style.width = '100px';
                img.style.height = '100px';
                img.style.objectFit = 'cover';

                fullSizePreview.parentNode.replaceChild(img, fullSizePreview);
            } else if (fullSizePreview.tagName === 'IMG') {
                fullSizePreview.src = e.target.result;
            }

            previewNotice.classList.remove('d-none');
            resetButton.classList.remove('d-none');
        };

        reader.readAsDataURL(input.files[0]);
    }
}

function resetImagePreview(userId) {
    const fullSizePreview = document.getElementById('fullSizePreview-' + userId);
    const avatarInput = document.getElementById('avatar-' + userId);
    const previewNotice = document.getElementById('previewNotice-' + userId);
    const resetButton = document.getElementById('resetImageButton-' + userId);
    const removeAvatarInput = document.getElementById('removeAvatar-' + userId);

    if (removeAvatarInput) {
        removeAvatarInput.value = '0';
    }

    avatarInput.value = '';

    @if($user->avatar)
        if (fullSizePreview.tagName === 'IMG') {
            fullSizePreview.src = "{{ asset('storage/' . $user->avatar) }}";
        }
    @else
        restoreInitialsAvatar(userId);
    @endif

    previewNotice.classList.add('d-none');
    resetButton.classList.add('d-none');
}

function resetToDefaultAvatar(userId) {
    const fullSizePreview = document.getElementById('fullSizePreview-' + userId);
    const avatarInput = document.getElementById('avatar-' + userId);
    const previewNotice = document.getElementById('previewNotice-' + userId);
    const resetButton = document.getElementById('resetImageButton-' + userId);

    avatarInput.value = '';

    restoreInitialsAvatar(userId);

    previewNotice.classList.add('d-none');
    resetButton.classList.add('d-none');
}

function restoreInitialsAvatar(userId) {
    const fullSizePreview = document.getElementById('fullSizePreview-' + userId);
    const firstName = document.getElementById('edit_firstname' + userId).value.trim();
    const lastName = document.getElementById('edit_lastname' + userId).value.trim();

    if (fullSizePreview.tagName === 'IMG') {
        let initials = '';
        if (firstName) initials += firstName[0].toUpperCase();
        if (lastName) initials += lastName[0].toUpperCase();
        if (initials === '') initials = '?';

        const container = fullSizePreview.parentNode;

        const div = document.createElement('div');
        div.id = 'fullSizePreview-' + userId;
        div.className = 'rounded-circle d-flex align-items-center justify-content-center bg-primary bg-opacity-10';
        div.style.width = '100px';
        div.style.height = '100px';

        const span = document.createElement('span');
        span.id = 'initials-avatar-' + userId;
        span.className = 'text-primary';
        span.style.fontSize = '2rem';
        span.textContent = initials;

        div.appendChild(span);
        container.replaceChild(div, fullSizePreview);
    }
}

function updateInitialsAvatar(userId) {
    const initialsAvatar = document.getElementById('initials-avatar-' + userId);
    if (!initialsAvatar) return;

    const firstName = document.getElementById('edit_firstname' + userId).value.trim();
    const lastName = document.getElementById('edit_lastname' + userId).value.trim();

    let initials = '';
    if (firstName) initials += firstName[0].toUpperCase();
    if (lastName) initials += lastName[0].toUpperCase();
    if (initials === '') initials = '?';

    initialsAvatar.textContent = initials;

    const avatarContainer = document.getElementById('avatar-container-' + userId);
    if (document.getElementById('fullSizePreview-' + userId).tagName === 'DIV') {
        const stringToColor = (str) => {
            if (!str || str.length === 0) return '#6c757d';

            let hash = 0;
            for (let i = 0; i < str.length; i++) {
                hash = str.charCodeAt(i) + ((hash << 5) - hash);
            }
            let color = '#';
            for (let i = 0; i < 3; i++) {
                const value = (hash >> (i * 8)) & 0xFF;
                color += ('00' + value.toString(16)).substr(-2);
            }
            return color;
        };

        avatarContainer.style.backgroundColor = stringToColor(firstName + lastName);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    updateInitialsAvatar({{ $user->id }});

    const modal = document.getElementById('editUserModal{{ $user->id }}');
    if (modal) {
        modal.addEventListener('shown.bs.modal', function() {
            const fileInput = document.getElementById('avatar-{{ $user->id }}');
            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    previewFullSizeImage(this, {{ $user->id }});
                });
            }
        });
    }
});
</script>
