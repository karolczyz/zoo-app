<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-zoo.png') }}" alt="Zoo Logo" height="40" class="me-2">
            <span class="fw-bold">Panel Administratora</span>
        </a>

        <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sideMenu" aria-controls="sideMenu" aria-expanded="false" style="border: none; background: none;">
            <i class="bi bi-list text-white fs-3"></i>
        </button>
    </div>
</nav>

<aside class="offcanvas offcanvas-start bg-white border-end shadow-sm" tabindex="-1" id="sideMenu" aria-labelledby="sideMenuLabel">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title text-primary" id="mobileMenuLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/dashboard') ? 'text-primary fw-bold' : 'text-dark' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/reservations*') ? 'text-primary fw-bold' : 'text-dark' }}" href="{{ route('admin.reservations.index') }}">
                    <i class="bi bi-calendar-check me-2"></i>
                    Rezerwacje
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/animals*') ? 'text-primary fw-bold' : 'text-dark' }}" href="{{ route('admin.animals.index') }}">
                    <i class="bi bi-github me-2"></i>
                    Zwierzęta
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/tickets*') ? 'text-primary fw-bold' : 'text-dark' }}" href="{{ route('admin.tickets.index') }}">
                    <i class="bi bi-ticket-perforated me-2"></i>
                    Bilety
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/ticket-types*') ? 'text-primary fw-bold' : 'text-dark' }}" href="{{ route('admin.ticket-types.index') }}">
                    <i class="bi bi-tags me-2"></i>
                    Rodzaje biletów
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/users*') ? 'text-primary fw-bold' : 'text-dark' }}" href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people me-2"></i>
                    Użytkownicy
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/transactions*') ? 'text-primary fw-bold' : 'text-dark' }}" href="{{ route('admin.transactions.index') }}">
                    <i class="bi bi-credit-card-2-front me-2"></i>
                    Transakcje
                </a>
            </li>
            <li><hr class="my-2"></li>
            <li class="nav-item">
                <a class="nav-link text-dark" href="{{ route('home') }}">
                    <i class="bi bi-house-door me-2"></i>
                    Strona główna
                </a>
            </li>
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link text-danger w-100 text-start">
                        <i class="bi bi-box-arrow-right me-2"></i>Wyloguj się
                    </button>
                </form>
            </li>
        </ul>
    </div>
</aside>

<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 d-none d-md-block bg-white sidebar shadow-sm" id="sidebarMenu" style="min-height: 100vh; padding-top: 70px; position: fixed; top: 0; left: 0; bottom: 0; z-index: 100;">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/dashboard') ? 'text-primary fw-bold' : 'text-dark' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/reservations*') ? 'text-primary fw-bold' : 'text-dark' }}" href="{{ route('admin.reservations.index')}}">
                            <i class="bi bi-calendar-check me-2"></i>
                            Rezerwacje
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/animals*') ? 'text-primary fw-bold' : 'text-dark' }}" href="{{ route('admin.animals.index') }}">
                            <i class="bi bi-github me-2"></i>
                            Zwierzęta
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/tickets*') ? 'text-primary fw-bold' : 'text-dark' }}" href="{{ route('admin.tickets.index') }}">
                            <i class="bi bi-ticket-perforated me-2"></i>
                            Bilety
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/ticket-types*') ? 'text-primary fw-bold' : 'text-dark' }}" href="{{ route('admin.ticket-types.index') }}">
                            <i class="bi bi-tags me-2"></i>
                            Rodzaje biletów
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/users*') ? 'text-primary fw-bold' : 'text-dark' }}" href="{{ route('admin.users.index') }}">
                            <i class="bi bi-people me-2"></i>
                            Użytkownicy
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/transactions*') ? 'text-primary fw-bold' : 'text-dark' }}" href="{{ route('admin.transactions.index') }}">
                            <i class="bi bi-credit-card-2-front me-2"></i>
                            Transakcje
                        </a>
                    </li>
                    <li><hr class="my-2"></li>
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="{{ route('home') }}">
                            <i class="bi bi-house-door me-2"></i>
                            Strona główna
                        </a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link text-danger w-100 text-start">
                                <i class="bi bi-box-arrow-right me-2"></i>Wyloguj się
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </aside>

        <main class="col-md-9 col-lg-10 ms-sm-auto px-md-4">
        </main>
    </div>
</div>
