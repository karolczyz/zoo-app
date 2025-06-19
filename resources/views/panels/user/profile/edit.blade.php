@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="fw-bold">Edycja profilu</h1>
                <a href="{{ route('user.dashboard') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left me-2"></i>Wróć do panelu
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="position-relative d-inline-block">
                            <div id="profileImageContainer">
                                @if(auth()->user()->avatar)
                                    <img id="profileDisplay" src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Zdjęcie profilowe" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                                @else
                                    <div id="profileDisplay" class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                        <span class="text-primary" style="font-size: 2rem;">{{ strtoupper(substr(auth()->user()->firstname, 0, 1)) }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <h5 class="fw-bold mt-3">{{ auth()->user()->firstname }} {{ auth()->user()->lastname }}</h5>
                        <p class="text-muted small mb-0">{{ auth()->user()->email }}</p>
                    </div>

                    <div class="list-group list-group-flush border-top" role="tablist">
                        <a class="list-group-item list-group-item-action active border-0 py-3" id="personal-tab" data-bs-toggle="list" href="#personal" role="tab">
                            <i class="bi bi-person me-2"></i>Dane osobowe
                        </a>
                        <a class="list-group-item list-group-item-action border-0 py-3" id="avatar-tab" data-bs-toggle="list" href="#avatar" role="tab">
                            <i class="bi bi-image me-2"></i>Zdjęcie profilowe
                        </a>
                        <a class="list-group-item list-group-item-action border-0 py-3" id="password-tab" data-bs-toggle="list" href="#password" role="tab">
                            <i class="bi bi-shield-lock me-2"></i>Zmiana hasła
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="personal" role="tabpanel" aria-labelledby="personal-tab">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fw-bold">Dane osobowe</h5>
                        </div>
                        <div class="card-body p-4">
                            @if(session('status'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('status') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('user.profile.update') }}">
                                @csrf
                                @method('PUT')

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="firstname" class="form-label">Imię</label>
                                        <input type="text" class="form-control @error('firstname') is-invalid @enderror" id="firstname" name="firstname" value="{{ old('firstname', auth()->user()->firstname) }}" required>
                                        @error('firstname')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="lastname" class="form-label">Nazwisko</label>
                                        <input type="text" class="form-control @error('lastname') is-invalid @enderror" id="lastname" name="lastname" value="{{ old('lastname', auth()->user()->lastname) }}" required>
                                        @error('lastname')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Adres e-mail</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone" class="form-label">Numer telefonu</label>
                                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-primary px-5 py-2">
                                            <i class="bi bi-check2 me-2"></i>Zapisz zmiany
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="avatar" role="tabpanel" aria-labelledby="avatar-tab">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fw-bold">Zdjęcie profilowe</h5>
                        </div>
                        <div class="card-body p-4">
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <div class="row align-items-center">
                                <div class="col-md-4 text-center mb-4 mb-md-0">
                                    <div id="avatarPreviewContainer">
                                        @if(auth()->user()->avatar)
                                            <img id="fullSizePreview" src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Zdjęcie profilowe" class="img-fluid rounded-circle img-thumbnail" style="width: 180px; height: 180px; object-fit: cover;">
                                        @else
                                            <div id="fullSizePreview" class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 180px; height: 180px;">
                                                <span class="text-primary display-4">{{ strtoupper(substr(auth()->user()->firstname, 0, 1)) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <form action="{{ route('user.profile.avatar.update') }}" method="POST" enctype="multipart/form-data" id="avatarForm">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-3">
                                            <label for="avatar" class="form-label">Wybierz nowe zdjęcie</label>
                                            <input type="file" class="form-control @error('avatar') is-invalid @enderror" id="avatar" name="avatar" accept="image/*" onchange="previewFullSizeImage(this)" required>
                                            <div class="form-text">Dozwolone formaty: JPG, PNG, GIF (max 2MB)</div>
                                            @error('avatar')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="d-flex flex-wrap gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-cloud-upload me-2"></i>Zapisz zdjęcie
                                            </button>

                                            @if(auth()->user()->avatar)
                                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteAvatarModal">
                                                    <i class="bi bi-trash me-2"></i>Usuń zdjęcie
                                                </button>
                                            @endif
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="password" role="tabpanel" aria-labelledby="password-tab">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fw-bold">Zmiana hasła</h5>
                        </div>
                        <div class="card-body p-4">
                            @if(session('password_status'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('password_status') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('user.password.update') }}">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="current_password" class="form-label">Aktualne hasło</label>
                                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required>
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Nowe hasło</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="password_confirmation" class="form-label">Powtórz nowe hasło</label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                </div>

                                <button type="submit" class="btn btn-primary px-5 py-2">
                                    <i class="bi bi-lock me-2"></i>Zmień hasło
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->avatar)
<div class="modal fade" id="deleteAvatarModal" tabindex="-1" aria-labelledby="deleteAvatarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteAvatarModalLabel">Potwierdź usunięcie</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Czy na pewno chcesz usunąć swoje zdjęcie profilowe?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                <form action="{{ route('user.profile.avatar.delete') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Tak, usuń zdjęcie</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<input type="hidden" id="active-tab" name="active-tab" value="{{ old('active-tab', 'personal') }}">

@endsection

@push('scripts')
<script>
    function previewFullSizeImage(input) {
        const fullSizePreview = document.getElementById('fullSizePreview');
        const profileDisplay = document.getElementById('profileDisplay');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                if (fullSizePreview.tagName === 'IMG') {
                    fullSizePreview.src = e.target.result;
                } else {
                    const newImg = document.createElement('img');
                    newImg.src = e.target.result;
                    newImg.alt = "Zdjęcie profilowe";
                    newImg.className = 'img-fluid rounded-circle img-thumbnail';
                    newImg.id = 'fullSizePreview';
                    newImg.style.width = '180px';
                    newImg.style.height = '180px';
                    newImg.style.objectFit = 'cover';
                    fullSizePreview.parentNode.replaceChild(newImg, fullSizePreview);
                }

                if (profileDisplay.tagName === 'IMG') {
                    profileDisplay.src = e.target.result;
                } else {
                    const newImg = document.createElement('img');
                    newImg.src = e.target.result;
                    newImg.alt = "Zdjęcie profilowe";
                    newImg.className = 'rounded-circle';
                    newImg.id = 'profileDisplay';
                    newImg.style.width = '100px';
                    newImg.style.height = '100px';
                    newImg.style.objectFit = 'cover';
                    profileDisplay.parentNode.replaceChild(newImg, profileDisplay);
                }
            };

            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const activateTabBasedOnErrors = () => {
            const hasPersonalErrors = document.querySelectorAll('#personal .is-invalid').length > 0;
            const hasAvatarErrors = document.querySelectorAll('#avatar .is-invalid').length > 0;
            const hasPasswordErrors = document.querySelectorAll('#password .is-invalid').length > 0;

            if (hasPersonalErrors) {
                activateTab('personal');
            } else if (hasAvatarErrors) {
                activateTab('avatar');
            } else if (hasPasswordErrors) {
                activateTab('password');
            } else {
                const hash = window.location.hash;
                if (hash && hash.startsWith('#')) {
                    const tabId = hash.substring(1);
                    activateTab(tabId);
                }
            }
        };

        const activateTab = (tabId) => {
            const tab = document.querySelector(`#${tabId}-tab`);
            if (tab) {
                const tabInstance = new bootstrap.Tab(tab);
                tabInstance.show();

                document.querySelectorAll('.list-group-item').forEach(el => {
                    el.classList.remove('active');
                });
                tab.classList.add('active');

                document.getElementById('active-tab').value = tabId;
            }
        };

        const triggerTabList = document.querySelectorAll('.list-group-item');
        triggerTabList.forEach(triggerEl => {
            triggerEl.addEventListener('click', event => {
                event.preventDefault();

                const href = triggerEl.getAttribute('href');
                if (href && href.startsWith('#')) {
                    const tabId = href.substring(1);
                    activateTab(tabId);

                    history.replaceState(null, null, `#${tabId}`);
                }
            });
        });

        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const activeTabInput = document.createElement('input');
                activeTabInput.type = 'hidden';
                activeTabInput.name = 'active-tab';
                activeTabInput.value = document.getElementById('active-tab').value;
                this.appendChild(activeTabInput);
            });
        });

        activateTabBasedOnErrors();
    });
</script>
@endpush
