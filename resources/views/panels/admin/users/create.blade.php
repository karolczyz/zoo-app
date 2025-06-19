<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Dodaj nowego użytkownika</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-3 text-center mb-3 mb-md-0">
                            <div class="position-relative">
                                <div id="avatar-container" class="rounded-circle avatar-lg d-flex align-items-center justify-content-center text-white">
                                    <div id="fullSizePreview" class="rounded-circle d-flex align-items-center justify-content-center bg-primary bg-opacity-10" style="width: 100px; height: 100px;">
                                        <span id="initials-avatar" class="text-primary" style="font-size: 2rem;"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <label for="avatar" class="form-label">Zdjęcie profilowe</label>
                            <input type="file" class="form-control @error('avatar') is-invalid @enderror"
                                id="avatar" name="avatar" accept="image/*" onchange="previewFullSizeImage(this)">
                            <div class="form-text">Dozwolone formaty: JPG, PNG. Maksymalny rozmiar: 2MB.</div>
                            @error('avatar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="firstname" class="form-label">Imię <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('firstname') is-invalid @enderror"
                                id="firstname" name="firstname" value="{{ old('firstname') }}" required
                                onkeyup="updateInitialsAvatar()">
                            @error('firstname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="lastname" class="form-label">Nazwisko <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('lastname') is-invalid @enderror"
                                id="lastname" name="lastname" value="{{ old('lastname') }}" required
                                onkeyup="updateInitialsAvatar()">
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
                        @else
                            <div class="form-text">Adres email będzie używany do logowania.</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Numer telefonu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror"
                            id="phone" name="phone" value="{{ old('phone') }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label">Hasło <span class="text-danger">*</span></label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="password" name="password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Powtórz hasło <span class="text-danger">*</span></label>
                            <input type="password" class="form-control"
                                id="password_confirmation" name="password_confirmation" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Rola <span class="text-danger">*</span></label>
                        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                            <option value="" disabled selected>Wybierz rolę</option>
                            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Użytkownik</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @else
                            <div class="form-text">
                                Administrator ma pełen dostęp do panelu administracyjnego.
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-person-plus-fill me-1"></i>Dodaj użytkownika
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.avatar-lg {
    width: 100px;
    height: 100px;
    object-fit: cover;
}

.position-relative {
    position: relative;
    display: inline-block;
}

#avatar-container {
    width: 100px;
    height: 100px;
    background-color: #6c757d;
    font-size: 2.5rem;
    font-weight: bold;
}

#initials-avatar {
    width: 100%;
    height: 100%;
}
</style>

<script>
ffunction previewFullSizeImage(input, userId) {
    console.log("Próba podglądu obrazu dla ID:", userId);

    const fullSizePreview = document.getElementById('fullSizePreview-' + userId);
    const previewNotice = document.getElementById('previewNotice-' + userId);
    const resetButton = document.getElementById('resetImageButton-' + userId);

    if (!fullSizePreview) {
        console.error("Nie znaleziono elementu fullSizePreview-" + userId);
        return;
    }

    if (!fullSizePreview.parentNode) {
        console.error("Element fullSizePreview nie ma rodzica!");
        return;
    }

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            try {
                if (fullSizePreview.tagName === 'DIV') {
                    const avatarContainer = document.getElementById('avatar-container-' + userId);
                    if (!avatarContainer) {
                        console.error("Nie znaleziono kontenera avatara");
                        return;
                    }

                    while (avatarContainer.firstChild) {
                        avatarContainer.removeChild(avatarContainer.firstChild);
                    }

                    const img = document.createElement('img');
                    img.id = 'fullSizePreview-' + userId;
                    img.src = e.target.result;
                    img.alt = 'Zdjęcie profilowe';
                    img.className = 'rounded-circle avatar-lg';
                    img.style.width = '100px';
                    img.style.height = '100px';
                    img.style.objectFit = 'cover';

                    avatarContainer.appendChild(img);
                    console.log("Obraz dodany pomyślnie");
                } else if (fullSizePreview.tagName === 'IMG') {
                    fullSizePreview.src = e.target.result;
                    console.log("Źródło obrazu zaktualizowane");
                }

                if (previewNotice) previewNotice.classList.remove('d-none');
                if (resetButton) resetButton.classList.remove('d-none');

                const removeAvatarInput = document.getElementById('removeAvatar-' + userId);
                if (removeAvatarInput) {
                    removeAvatarInput.value = '0';
                }
            } catch (error) {
                console.error("Wystąpił błąd podczas aktualizacji obrazu:", error);
            }
        };

        reader.readAsDataURL(input.files[0]);
    }
}

function updateInitialsAvatar() {
    const initialsAvatar = document.getElementById('initials-avatar');
    if (!initialsAvatar) return;

    const firstName = document.getElementById('firstname').value.trim();
    const lastName = document.getElementById('lastname').value.trim();

    let initials = '';
    if (firstName) initials += firstName[0].toUpperCase();
    if (lastName) initials += lastName[0].toUpperCase();
    if (initials === '') initials = '?';

    initialsAvatar.textContent = initials;

    const avatarContainer = document.getElementById('avatar-container');
    if (document.getElementById('fullSizePreview').tagName === 'DIV') {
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
    const firstnameInput = document.getElementById('firstname');
    const lastnameInput = document.getElementById('lastname');

    firstnameInput.addEventListener('input', updateInitialsAvatar);
    lastnameInput.addEventListener('input', updateInitialsAvatar);

    updateInitialsAvatar();
});
</script>
