@include('layouts.html')

@include('layouts.head', ['pageTitle' => 'Panel użytkownika - ZOO'])

<body>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    @include('layouts.success')

    @include('layouts.error')

    @include('layouts.navbar')

    <div class="container-fluid p-0 mt-5 pt-3">
        @auth
            <div class="container my-2 pt-5">
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1 class="fs-3 fw-bold mb-0">@yield('page-title', 'Panel użytkownika')</h1>
                            <div class="user-panel-nav">
                                <a href="{{ route('user.dashboard') }}" class="btn btn-sm {{ request()->routeIs('user.dashboard') ? 'btn-primary' : 'btn-outline-primary' }} me-2">
                                    <i class="bi bi-grid me-1"></i>Pulpit
                                </a>
                                <a href="{{ route('user.tickets') }}" class="btn btn-sm {{ request()->routeIs('user.tickets*') ? 'btn-primary' : 'btn-outline-primary' }} me-2">
                                    <i class="bi bi-ticket-perforated me-1"></i>Bilety
                                </a>
                                <a href="{{ route('user.reservations') }}" class="btn btn-sm {{ request()->routeIs('user.reservations*') ? 'btn-primary' : 'btn-outline-primary' }} me-2">
                                    <i class="bi bi-calendar-check me-1"></i>Rezerwacje
                                </a>
                                <a href="{{ route('user.profile.edit') }}" class="btn btn-sm {{ request()->routeIs('user.profile*') ? 'btn-primary' : 'btn-outline-primary' }}">
                                    <i class="bi bi-person me-1"></i>Profil
                                </a>
                            </div>
                        </div>
                        <hr class="mt-3 mb-0">
                    </div>
                </div>
            </div>
        @endauth

        @yield('content')
    </div>

    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
