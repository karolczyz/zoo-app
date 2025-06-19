<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="padding-top: 70px;">
    <header class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">@yield('page-title', 'Dashboard')</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            @yield('page-actions')
        </div>
    </header>

    @include('layouts.success')
    @include('layouts.error')
    @include('layouts.validation-error')

    @yield('content')
</main>
