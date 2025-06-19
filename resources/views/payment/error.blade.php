@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - Błąd płatności'])

<body class="d-flex flex-column min-vh-100 bg-light">
@include('layouts.navbar')

<div class="container py-5 mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body text-center position-relative p-4">
                    <span class="badge bg-danger position-absolute top-0 end-0 mt-3 me-3 px-3 py-2 rounded-pill">
                        Błąd
                    </span>
                    <div class="my-3">
                        <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <h2 class="fw-bold mb-2">Wystąpił błąd podczas płatności</h2>
                    <p class="text-muted">{{ session('error') ?? 'Coś poszło nie tak. Spróbuj ponownie później.' }}</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold border-bottom pb-3 mb-4">
                        <i class="bi bi-question-circle-fill text-primary me-2"></i>Co teraz?
                    </h5>

                    <div class="alert alert-info mb-4">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="bi bi-info-circle-fill text-primary" style="font-size: 1.5rem;"></i>
                            </div>
                            <div>
                                <h6 class="alert-heading mb-1">Nie martw się!</h6>
                                <p class="mb-0">W przypadku problemów z płatnością, środki nie zostały pobrane z Twojego konta. Możesz spróbować ponownie lub skontaktować się z naszym biurem obsługi klienta.</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-3 mt-4">
                        <a href="{{ url()->previous() }}" class="btn btn-primary">
                            <i class="bi bi-arrow-left me-2"></i>Powrót do płatności
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-house-door me-2"></i>Powrót do strony głównej
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')

<style>
    @media print {
        .navbar, .footer, .btn {
            display: none;
        }
        body {
            background-color: white;
        }
        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
    }
</style>
</body>
