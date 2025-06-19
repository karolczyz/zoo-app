@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - Rezerwacja grupowa'])

<body class="d-flex flex-column min-vh-100 bg-light">
    @include('layouts.navbar')

    <div class="container-fluid p-0">
        <div class="position-relative">
            <img src="{{ asset('images/giraffe.jpg') }}" class="img-fluid w-100" style="height: 50vh; object-fit: cover;" alt="Żyrafa">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background-color: rgba(0, 0, 0, 0.5);">
                <div class="text-center text-white p-4">
                    <h1 class="display-4 fw-bold">Rezerwacja grupowa</h1>
                    <p class="fs-5">Zorganizuj wycieczkę dla swojej grupy i skorzystaj ze specjalnych rabatów!</p>
                </div>
            </div>
        </div>

        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-4 p-md-5">
                            <h3 class="text-center mb-4 fw-bold">Formularz rezerwacji grupowej</h3>
                            <p class="text-center text-muted mb-4">Wypełnij poniższe dane, aby zarezerwować wizytę dla grupy zorganizowanej.</p>

                            <div class="alert alert-info mb-4">
                                <i class="bi bi-info-circle me-2"></i>
                                Rezerwacje grupowe są dostępne dla grup liczących minimum 5 osób. Opłata za przewodnika wynosi 50 zł za grupę.
                            </div>

                            <form action="{{ route('reservations.store') }}" method="POST">
                                @csrf
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <h5 class="fw-bold mb-3">Dane osoby rezerwującej</h5>
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <p class="mb-1"><strong>Imię i nazwisko:</strong> {{ Auth::user()->firstname }} {{ Auth::user()->lastname }}</p>
                                                <p class="mb-0"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                                                <p class="mb-0"><strong>Telefon:</strong> {{ Auth::user()->phone }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h5 class="fw-bold mb-3">Szczegóły rezerwacji</h5>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="group_size" class="form-label">Liczba osób w grupie <span class="text-danger">*</span></label>
                                        <input type="number" id="group_size" name="group_size"
                                            class="form-control @error('group_size') is-invalid @enderror"
                                            placeholder="Minimum 5 osób"
                                            value="{{ old('group_size') }}"
                                            min="5" max="20" required />
                                        @error('group_size')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Grupa musi liczyć od 5 do 20 osób</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="visit_date" class="form-label">Data wizyty <span class="text-danger">*</span></label>
                                        <input type="date" id="visit_date" name="visit_date"
                                            class="form-control @error('visit_date') is-invalid @enderror"
                                            value="{{ old('visit_date') }}"
                                            min="{{ date('Y-m-d') }}" required />
                                        @error('visit_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <div class="form-check">
                                        <input type="hidden" name="guide_requested" value="0">
                                        <input type="checkbox" id="guide_requested" name="guide_requested"
                                            class="form-check-input @error('guide_requested') is-invalid @enderror"
                                            value="1" {{ old('guide_requested') ? 'checked' : '' }} />
                                        <label for="guide_requested" class="form-check-label">Chcę skorzystać z usług przewodnika</label>
                                        @error('guide_requested')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary py-2">
                                        Kontynuuj do wyboru biletów <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </form>

                            @include('layouts.validation-error')
                            @include('layouts.success')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>
