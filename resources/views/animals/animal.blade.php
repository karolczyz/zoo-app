@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - Zwierzęta'])

<body class="bg-light">
    @include('layouts.navbar')

    <section class="container-fluid p-0">
        <div class="position-relative">
            <img src="{{ asset('storage/' . $animal->image_path) }}" class="img-fluid w-100" style="height: 60vh; object-fit: cover;" alt="{{ $animal->name }}">
            <div class="position-absolute top-50 start-50 translate-middle text-center text-white bg-dark bg-opacity-50 p-4 rounded">
                <h1 class="display-4 fw-bold text-uppercase">{{ $animal->name }}</h1>
                <p class="fs-5 fst-italic">{{ $animal->species }}</p>
            </div>
        </div>
    </section>

    <section class="container mt-5 mb-5">
        <div class="row align-items-center">
            <article class="col-lg-6 mb-4 mb-lg-0">
                <div class="text-center">
                    <img src="{{ asset('storage/' . $animal->image_path) }}" class="img-fluid rounded shadow-lg" style="max-height: 400px; object-fit: cover;" alt="{{ $animal->name }}" data-bs-toggle="modal" data-bs-target="#imageModal">
                </div>
            </article>
            <article class="col-lg-6">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold border-bottom pb-3 mb-4">
                            <i class="bi bi-info-circle me-2 text-primary"></i>Informacje o zwierzęciu
                        </h5>
                        <div class="mb-3">
                            <i class="bi bi-tag-fill text-primary me-2"></i>
                            <strong>Gatunek:</strong> {{ $animal->species }}
                        </div>
                        <div class="mb-3">
                            <i class="bi bi-file-text-fill text-primary me-2"></i>
                            <strong>Opis:</strong> {{ $animal->description }}
                        </div>
                        <div class="text-center mt-4">
                            <a href="{{ url()->previous() }}" class="btn btn-primary px-4 py-2">
                                <i class="bi bi-arrow-left-circle me-2"></i>Powrót
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </section>

   <section>
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3 bg-white bg-opacity-75 rounded-circle p-2 shadow" data-bs-dismiss="modal" aria-label="Close"></button>
                    <img src="{{ asset('storage/' . $animal->image_path) }}" class="img-fluid w-100" alt="{{ $animal->name }}">
                </div>
            </div>
        </div>
    </div>
    </section>

    @include('layouts.footer')
</body>
