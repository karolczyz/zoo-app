@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - Rejestracja'])

<body class="d-flex flex-column min-vh-100 bg-light">
    @include('layouts.navbar')

    <div class="container-fluid p-0">
        <div class="container-fluid p-0">
            <div class="position-relative banner-image">
                <img src="{{ asset('images/giraffe.jpg') }}" class="img-fluid w-100" alt="O nas" style="height: 400px; object-fit: cover;">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background-color: rgba(0, 0, 0, 0.5);">
                    <div class="text-center text-white p-4">
                        <h1 class="display-4 fw-bold">Zarejestruj się</h1>
                        <p class="lead">Zarejestruj się i odkryj więcej możliwości! Jako zarejestrowany użytkownik możesz łatwo rezerwować bilety, otrzymywać powiadomienia o nowych mieszkańcach ZOO i korzystać ze specjalnych ofert.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container d-flex justify-content-center align-items-center flex-grow-1 mt-5 mb-5">
            <div class="card shadow-lg p-5" style="max-width: 500px; width: 100%;">
                <h3 class="text-center mb-4 fw-bold">Zarejestruj się</h3>
                <p class="text-center text-muted mb-4">Dołącz do społeczności miłośników zwierząt i uzyskaj dostęp do wszystkich funkcji naszej strony!</p>

                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="registerFirstname" class="form-label">Imię</label>
                            <input type="text" id="registerFirstname" name="firstname"
                                class="form-control @error('firstname') is-invalid @enderror"
                                placeholder="Wpisz swoje imię"
                                value="{{ old('firstname') }}"
                                required />
                            @error('firstname')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="registerLastname" class="form-label">Nazwisko</label>
                            <input type="text" id="registerLastname" name="lastname"
                                class="form-control @error('lastname') is-invalid @enderror"
                                placeholder="Wpisz swoje nazwisko"
                                value="{{ old('lastname') }}"
                                required />
                            @error('lastname')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="registerEmail" class="form-label">Email</label>
                        <input type="email" id="registerEmail" name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="Wpisz swój adres email"
                            value="{{ old('email') }}"
                            required />
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="registerPassword" class="form-label">Hasło</label>
                            <input type="password" id="registerPassword" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Wpisz hasło"
                                required />
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="registerConfirmPassword" class="form-label">Potwierdź hasło</label>
                            <input type="password" id="registerConfirmPassword"
                                name="password_confirmation"
                                class="form-control @error('password_confirmation') is-invalid @enderror"
                                placeholder="Potwierdź hasło"
                                required />
                            @error('password_confirmation')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="registerPhone" class="form-label">Numer telefonu</label>
                        <input type="tel" id="registerPhone" name="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            placeholder="Wpisz swój numer telefonu"
                            value="{{ old('phone') }}"
                            required />
                        @error('phone')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 mt-3">Zarejestruj się</button>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted">Masz już konto? <a href="{{ route('show.login') }}" class="text-decoration-none">Zaloguj się</a></p>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>
