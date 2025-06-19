@include('layouts.html')

@include('layouts.head', ['pageTitle' => 'Z00 - Nasze Zwierzęta'])


<body>

    @include('layouts.navbar')

    <div class="position-relative">
        <div class="position-relative banner-image">
            <img src="{{ asset('images/elephant.jpg') }}" class="img-fluid w-100" alt="O nas" style="height: 400px; object-fit: cover;">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background-color: rgba(0, 0, 0, 0.5);">
                <div class="text-center text-white p-4">
                    <h1 class="display-4 fw-bold">Nasze zwierzęta</h1>
                    <p class="lead">Poznaj nasze zwierzęta</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row">
            @foreach ($animals as $animal)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="{{ asset('storage/' . $animal->image_path) }}" alt="{{ $animal->name }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $animal->name }}</h5>
                        <p class="card-text"><strong>Gatunek:</strong> {{ $animal->species }}</p>
                        <p class="card-text">{{ $animal->description }}</p>
                        <a href="{{ route('show.animal', $animal) }}" class="btn btn-outline-primary">Zobacz więcej</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="d-flex justify-content-center my-4">
        <nav aria-label="Paginacja">
            <ul class="pagination">
                {{ $animals->links() }}
            </ul>
        </nav>
    </div>

    @include('layouts.footer')

</body>
</html>
