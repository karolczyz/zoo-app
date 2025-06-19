@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - Logowanie'])

<body class="d-flex flex-column min-vh-100 bg-light">
    @include('layouts.navbar')

    <div class="container-fluid p-0">
        <div class="position-relative banner-image">
            <img src="{{ asset('images/giraffe.jpg') }}" class="img-fluid w-100" alt="O nas" style="height: 400px; object-fit: cover;">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background-color: rgba(0, 0, 0, 0.5);">
                <div class="text-center text-white p-4">
                    <h1 class="display-4 fw-bold">Logowanie</h1>
                    <p class="lead">Witaj ponownie w naszym ZOO!</p>
                </div>
            </div>
        </div>

        <div class="container d-flex justify-content-center align-items-center flex-grow-1 mt-5 mb-5">
            <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
                <h3 class="text-center mb-4 fw-bold">Logowanie</h3>
                <p class="text-center text-muted mb-4">Zaloguj się, aby zarządzać rezerwacjami i korzystać z wszystkich funkcji</p>
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label">Email</label>
                        <input type="email" id="loginEmail" name="email"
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
                    <div class="mb-3">
                        <label for="loginPassword" class="form-label">Hasło</label>
                        <input type="password" id="loginPassword" name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Wpisz hasło"
                            required />
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">Zapamiętaj mnie</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 mt-3">Zaloguj się</button>
                </form>

                @if(session('error'))
                    <div class="alert alert-danger mt-3">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="text-center mt-4">
                    <p class="text-muted">Nie masz konta? <a href="{{ route('show.register') }}" class="text-decoration-none fw-bold">Zarejestruj się</a></p>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>
