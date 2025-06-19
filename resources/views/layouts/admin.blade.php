@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - Panel Administratora'])

<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            @include('layouts.admin-nav')
            @include('layouts.admin-content')
        </div>
    </div>
</body>

@stack('scripts')
