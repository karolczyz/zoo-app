<nav class="navbar navbar-expand-lg fixed-top" style="background-color: rgba(0, 0, 0, 0.7);">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand">
            <img src="{{ asset('images/logo-zoo.png') }}" alt="Logo Zoo" style="height: 60px; width: auto;">
        </a>

        <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sideMenu" aria-controls="sideMenu" aria-expanded="false" style="border: none; background: none;">
            <i class="bi bi-list text-white fs-3"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto gap-3 fw-bold">
                <li class="nav-item">
                    <a href="{{ route('about.us')}}" class="nav-link text-white">O nas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('show.animals')}}" class="nav-link text-white">Zwierzęta</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('reservations.form')}}" class="nav-link text-white">Rezerwacje</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('tickets.types') }}" class="nav-link text-white">Bilety</a>
                </li>
                <li class="nav-item dropdown d-flex justify-content-center align-items-center">
                    <a href="#" class="nav-link dropdown-toggle text-white d-flex align-items-center justify-content-center" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @if (Auth::check())
                            <span>Witaj, {{ Auth::user()->firstname}} </span>
                            <i class="bi bi-person-fill fs-6 ms-2"></i>
                        @else
                            <i class="bi bi-person-fill fs-6 ms-2"></i>
                        @endif
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        @if (Auth::check() && Auth::user()->role == 'admin')
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard')}}">Panel administratora</a></li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <li>
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Wyloguj się
                                    </button>
                                </li>
                            </form>
                        @elseif (Auth::check() && Auth::user()->role == 'user')
                            <li><a class="dropdown-item" href="{{ route('user.dashboard') }}">Moje konto</a></li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <li>
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Wyloguj się
                                    </button>
                                </li>
                            </form>
                        @else
                            <li><a class="dropdown-item" href="{{ route('show.login') }}">Zaloguj się</a></li>
                            <li><a class="dropdown-item" href="{{ route('show.register') }}">Zarejestruj się</a></li>
                        @endif
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-end" tabindex="-1" id="sideMenu" aria-labelledby="sideMenuLabel">
    <div class="offcanvas-header border-bottom">
        <img src="{{ asset('images/logo-zoo.png') }}" alt="Logo Zoo" style="height: 60px; width: auto;">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="d-flex flex-column gap-3">
            <a href="{{ route('home') }}" class="d-flex align-items-center text-decoration-none text-dark p-2 rounded hover-bg-light">
                <i class="bi bi-house fs-5 me-2"></i>
                <span class="fs-5">Strona główna</span>
            </a>
            <a href="{{ route('about.us') }}" class="d-flex align-items-center text-decoration-none text-dark p-2 rounded hover-bg-light">
                <i class="bi bi-info-circle fs-5 me-2"></i>
                <span class="fs-5">O nas</span>
            </a>
            <a href="{{ route('show.animals') }}" class="d-flex align-items-center text-decoration-none text-dark p-2 rounded hover-bg-light">
                <i class="bi bi-tencent-qq fs-5 me-2"></i>
                <span class="fs-5">Zwierzęta</span>
            </a>
            <a href="{{ route('reservations.form') }}" class="d-flex align-items-center text-decoration-none text-dark p-2 rounded hover-bg-light">
                <i class="bi bi-calendar2-check fs-5 me-2"></i>
                <span class="fs-5">Rezerwacje</span>
            </a>
            <a href="{{ route('tickets.types')}}" class="d-flex align-items-center text-decoration-none text-dark p-2 rounded hover-bg-light">
                <i class="bi bi-ticket-perforated fs-5 me-2"></i>
                <span class="fs-5">Bilety</span>
            </a>
        </div>

        <div class="mt-4 pt-3 border-top">
            <p class="fw-bold mb-2">Godziny otwarcia:</p>
            <p class="mb-1">Pon - Nd: 8:00 - 18:00</p>
        </div>

        <div class="mt-4 pt-3 border-top">
            @if (Auth::check() && Auth::user()->role == 'admin')
                <p class="fw-bold mb-2">Witaj, {{ Auth::user()->firstname }}!</p>
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center text-decoration-none text-dark p-2 rounded hover-bg-light">
                    <i class="bi bi-speedometer2 fs-5 me-2"></i>
                    <span class="fs-5">Panel administratora</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100">Wyloguj się</button>
                </form>
            @elseif (Auth::check() && Auth::user()->role == 'user')
                <p class="fw-bold mb-2">Witaj, {{ Auth::user()->firstname }}!</p>
                <a href="{{ route('user.dashboard') }}" class="d-flex align-items-center text-decoration-none text-dark p-2 rounded hover-bg-light">
                    <i class="bi bi-person-circle fs-5 me-2"></i>
                    <span class="fs-5">Moje konto</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100">Wyloguj się</button>
                </form>
            @else
                <a href="{{ route('show.login') }}" class="d-flex align-items-center text-decoration-none text-dark p-2 rounded hover-bg-light">
                    <i class="bi bi-box-arrow-in-right fs-5 me-2"></i>
                    <span class="fs-5">Zaloguj się</span>
                </a>
                <a href="{{ route('show.register') }}" class="d-flex align-items-center text-decoration-none text-dark p-2 rounded hover-bg-light">
                    <i class="bi bi-person-plus fs-5 me-2"></i>
                    <span class="fs-5">Zarejestruj się</span>
                </a>
            @endif
        </div>
    </div>
</div>

