@include('layouts.html')

@include('layouts.head', ['pageTitle' => 'ZOO - odkryj świat zwierząt'])

    <style>
        .carousel-caption {
            background-color: rgba(0, 0, 0, 0.5);
            left: 0;
            right: 0;
            bottom: 0;
            top: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-section {
            height: 100vh;
        }

        .carousel-item img {
            height: 100vh;
            object-fit: cover;
        }

        .attraction-card img {
            height: 200px;
            object-fit: cover;
        }
    </style>

<body>

    @include('layouts.success')

    @include('layouts.navbar')

    <div class="container-fluid p-0 bg-light">
        <div class="hero-section">
            <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner h-100">
                    <div class="carousel-item active h-100">
                        <img src="{{ asset('images/zebras.jpg') }}" class="d-block w-100" alt="Zebry">
                        <div class="carousel-caption">
                            <div class="container text-white text-center">
                                <h1 class="display-4 fw-bold mb-4">Witaj w naszym ZOO!</h1>
                                <p class="fs-4 mb-4">Odkryj fascynujący świat dzikich zwierząt.</p>
                                <a href="{{ route('about.us') }}" class="btn btn-success btn-lg">Dowiedz się więcej</a>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item h-100">
                        <img src="{{ asset('images/lions.jpg') }}" class="d-block w-100" alt="Lwy">
                        <div class="carousel-caption">
                            <div class="container text-white text-center">
                                <h1 class="display-4 fw-bold mb-4">Poznaj naszych mieszkańców!</h1>
                                <p class="fs-4 mb-4">Zobacz, kto mieszka w naszym ZOO i odkryj ich fascynujące historie.</p>
                                <a href=" {{ route('show.animals')}}" class="btn btn-primary btn-lg">Zobacz zwierzęta</a>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item h-100">
                        <img src="{{ asset('images/lemurs.jpg') }}" class="d-block w-100" alt="Lemury">
                        <div class="carousel-caption">
                            <div class="container text-white text-center">
                                <h1 class="display-4 fw-bold mb-4">Rezerwacja grupowa</h1>
                                <p class="fs-4 mb-4">Odwiedź nasze razem ze swoimi bliskimi.</p>
                                <a href=" {{ route('reservations.form') }}" class="btn btn-warning btn-lg text-white">Zarezerwuj wizytę</a>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Poprzedni</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Następny</span>
                </button>
            </div>
        </div>

        <div class="container">
            <h2 class="text-center fs-1 fw-bold py-5">Nasze wyjątkowe strefy</h2>
            <p class="text-center fs-4 mb-5">Odkryj różnorodne strefy tematyczne w naszym ZOO, które przeniosą Cię w różne zakątki świata.</p>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="{{ asset('images/jungle.jpg') }}" class="card-img-top" alt="Dżungla">
                        <div class="card-body">
                            <h3 class="card-title">Dżungla</h3>
                            <p class="card-text">Zanurz się w tropikalnym lesie deszczowym i poznaj jego mieszkańców.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="{{ asset('images/savannah.jpg') }}" class="card-img-top" alt="Sawanna">
                        <div class="card-body">
                            <h3 class="card-title">Sawanna</h3>
                            <p class="card-text">Spotkaj majestatyczne lwy, żyrafy i inne zwierzęta sawanny.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="{{ asset('images/oceanarium.jpg') }}" class="card-img-top" alt="Oceanarium">
                        <div class="card-body">
                            <h3 class="card-title">Oceanarium</h3>
                            <p class="card-text">Odkryj podwodny świat pełen kolorowych ryb i rekinów.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="container text-center py-5">
            <h2 class="fs-1 fw-bold mb-4">Nasza misja</h2>
            <p class="fs-4 mb-5 text-muted">
                Naszym celem jest ochrona zagrożonych gatunków, edukacja oraz inspirowanie ludzi do dbania o środowisko naturalne.
                Razem możemy tworzyć lepszy świat dla zwierząt i ludzi.
            </p>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-shield-check fs-1 text-success mb-3"></i>
                            <h4 class="card-title fw-bold">Ochrona gatunków</h4>
                            <p class="card-text text-muted">Chronimy zagrożone gatunki, zapewniając im bezpieczne środowisko.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-book fs-1 text-primary mb-3"></i>
                            <h4 class="card-title fw-bold">Edukacja</h4>
                            <p class="card-text text-muted">Edukacja to klucz do zrozumienia i ochrony naszej planety.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-heart fs-1 text-danger mb-3"></i>
                            <h4 class="card-title fw-bold">Inspiracja</h4>
                            <p class="card-text text-muted">Inspirujemy ludzi do działania na rzecz ochrony środowiska.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-5">
                <a href="#" class="btn btn-primary btn-lg">
                    <i class="bi bi-arrow-right-circle me-2"></i> Dowiedz się więcej o naszej misji
                </a>
            </div>
        </div>

        <div class="position-relative py-5 mb-0" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
            <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden" style="opacity: 0.1;">
                <div class="position-absolute" style="top: -50px; left: -50px; width: 200px; height: 200px; border-radius: 50%; background-color: white;"></div>
                <div class="position-absolute" style="bottom: -30px; right: 10%; width: 150px; height: 150px; border-radius: 50%; background-color: white;"></div>
                <div class="position-absolute" style="top: 30%; right: -50px; width: 100px; height: 100px; border-radius: 50%; background-color: white;"></div>
            </div>

            <div class="container py-md-5 position-relative">
                <div class="row align-items-center">
                    <div class="col-lg-7 text-center text-lg-start mb-4 mb-lg-0">
                        <h2 class="display-4 fw-bold text-white mb-3" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.2);">
                            Zaplanuj swoją wizytę już dziś!
                        </h2>
                        <p class="lead text-white mb-0" style="text-shadow: 1px 1px 3px rgba(0,0,0,0.1);">
                            Bilety dostępne online - zaoszczędź czas i omiń kolejki
                        </p>
                    </div>
                    <div class="col-lg-5 text-center">
                        <div class="card border-0 shadow-lg rounded-lg p-2 d-inline-block">
                            <div class="card-body p-2">
                                <a href="{{ route('tickets.types') }}" class="btn btn-success btn-lg fw-bold px-4 py-3 d-inline-flex align-items-center" style="transition: all 0.3s ease;">
                                    <i class="bi bi-ticket-perforated fs-4 me-2"></i>
                                    <span>KUP BILETY ONLINE</span>
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container text-center py-5">
            <h2 class="fs-1 fw-bold mb-4">Dlaczego warto nas odwiedzić?</h2>
            <p class="fs-4 mb-5 text-muted">
                Nasze ZOO to miejsce, gdzie natura, edukacja i rozrywka łączą się w jedno. Oferujemy niezapomniane chwile dla każdego!
            </p>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="d-flex flex-column align-items-center">
                        <div class="icon-box bg-success text-white rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                            <i class="bi bi-tree fs-2"></i>
                        </div>
                        <h4 class="fw-bold">Blisko natury</h4>
                        <p class="text-muted">Poznaj piękno przyrody i zobacz zwierzęta w ich naturalnym środowisku.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex flex-column align-items-center">
                        <div class="icon-box bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                            <i class="bi bi-people fs-2"></i>
                        </div>
                        <h4 class="fw-bold">Atrakcje dla rodziny</h4>
                        <p class="text-muted">Idealne miejsce na rodzinny wypad pełen przygód i radości.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex flex-column align-items-center">
                        <div class="icon-box bg-warning text-white rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                            <i class="bi bi-star fs-2"></i>
                        </div>
                        <h4 class="fw-bold">Unikalne doświadczenia</h4>
                        <p class="text-muted">Weź udział w safari, karmieniu zwierząt i innych niezapomnianych atrakcjach.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer')

</body>
</html>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const myCarousel = new bootstrap.Carousel(document.getElementById('heroCarousel'), {
            interval: 5000,
            wrap: true
        });
</script>
