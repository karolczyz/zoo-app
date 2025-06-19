@include('layouts.html')
@include('layouts.head', ['pageTitle' => 'ZOO - O nas'])

<body class="d-flex flex-column min-vh-100 bg-light">
@include('layouts.navbar')

<div class="position-relative">
    <div class="position-relative banner-image">
        <img src="{{ asset('images/banner-about.jpg') }}" class="img-fluid w-100" alt="O nas" style="height: 400px; object-fit: cover;">
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background-color: rgba(0, 0, 0, 0.5);">
            <div class="text-center text-white p-4">
                <h1 class="display-4 fw-bold">O naszym ZOO</h1>
                <p class="lead">Poznaj naszą historię, misję i zespół</p>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold text-primary">Nasza misja</h2>
            <hr class="w-25 mx-auto my-4">
            <p class="lead">Edukacja, ochrona i inspiracja - trzy słowa, które kierują naszymi działaniami każdego dnia.</p>
            <p class="mb-0">Nasze ZOO powstało w 1985 roku z inicjatywy grupy pasjonatów przyrody, którzy marzyli o stworzeniu miejsca łączącego edukację z ochroną zagrożonych gatunków. Od tego czasu nieustannie się rozwijamy, stawiając na dobrostan zwierząt i edukację ekologiczną.</p>
            <p>Dziś jesteśmy dumni z tego, że możemy uczestniczyć w międzynarodowych programach ochrony gatunków, jednocześnie zapewniając naszym gościom niezapomniane wrażenia i wiedzę o świecie przyrody.</p>
        </div>
    </div>

    <div class="row mb-5 g-4">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold text-primary">Nasze wartości</h2>
            <hr class="w-25 mx-auto my-4">
            <p class="text-muted">Zasady, które wyznaczają kierunek naszych działań</p>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                        <i class="bi bi-heart-fill fs-2"></i>
                    </div>
                    <h4 class="card-title fw-bold">Troska o zwierzęta</h4>
                    <p class="card-text">Zapewniamy najwyższe standardy opieki dla naszych podopiecznych, tworząc warunki maksymalnie zbliżone do ich naturalnego środowiska.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                        <i class="bi bi-book-fill fs-2"></i>
                    </div>
                    <h4 class="card-title fw-bold">Edukacja</h4>
                    <p class="card-text">Promujemy wiedzę o różnorodności biologicznej i uczymy odpowiedzialności za środowisko naturalne poprzez interaktywne programy i warsztaty.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                        <i class="bi bi-globe-americas fs-2"></i>
                    </div>
                    <h4 class="card-title fw-bold">Ochrona gatunków</h4>
                    <p class="card-text">Aktywnie uczestniczymy w międzynarodowych programach hodowlanych i wspieramy inicjatywy mające na celu zachowanie zagrożonych gatunków.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-12">
            <div class="bg-primary text-white rounded shadow p-4 p-md-5">
                <h2 class="fw-bold text-center mb-4">Nasze osiągnięcia</h2>
                <div class="row g-4 text-center">
                    <div class="col-6 col-md-3">
                        <h2 class="display-4 fw-bold">250+</h2>
                        <p>Gatunków zwierząt</p>
                    </div>
                    <div class="col-6 col-md-3">
                        <h2 class="display-4 fw-bold">15</h2>
                        <p>Programów ochrony</p>
                    </div>
                    <div class="col-6 col-md-3">
                        <h2 class="display-4 fw-bold">500k+</h2>
                        <p>Odwiedzających rocznie</p>
                    </div>
                    <div class="col-6 col-md-3">
                        <h2 class="display-4 fw-bold">30+</h2>
                        <p>Lat doświadczenia</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold text-primary">Nasz zespół</h2>
            <hr class="w-25 mx-auto my-4">
            <p class="text-muted">Poznaj ludzi, którzy tworzą nasze ZOO</p>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-person-fill fs-1"></i>
                    </div>
                    <h5 class="card-title fw-bold">dr Jan Kowalski</h5>
                    <p class="card-text text-primary fw-bold mb-2">Dyrektor ZOO</p>
                    <p class="card-text">Z wykształcenia zoolog, z zamiłowania miłośnik ptaków. W naszym ZOO od ponad 15 lat.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-person-fill fs-1"></i>
                    </div>
                    <h5 class="card-title fw-bold">dr Anna Nowak</h5>
                    <p class="card-text text-primary fw-bold mb-2">Główny weterynarz</p>
                    <p class="card-text">Specjalistka od dużych ssaków z doświadczeniem w pracy w rezerwatach na całym świecie.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-person-fill fs-1"></i>
                    </div>
                    <h5 class="card-title fw-bold">mgr Piotr Wiśniewski</h5>
                    <p class="card-text text-primary fw-bold mb-2">Kierownik edukacji</p>
                    <p class="card-text">Twórca innowacyjnych programów edukacyjnych dla dzieci i młodzieży.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold text-primary">Historia naszego ZOO</h2>
            <hr class="w-25 mx-auto my-4">
        </div>

        <div class="col-12">
            <div class="timeline position-relative">
                <div class="row">
                    <div class="col-md-6 offset-md-3">
                        <ul class="list-unstyled">
                            <li class="mb-4">
                                <div class="card border-primary border-start border-4 shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between">
                                            <h5 class="fw-bold">1985</h5>
                                            <span class="badge bg-primary rounded-pill d-flex align-items-center">Założenie</span>
                                        </div>
                                        <p class="mb-0">Założenie ZOO na obszarze 10 hektarów, pierwsze ekspozycje z lokalnymi gatunkami zwierząt.</p>
                                    </div>
                                </div>
                            </li>

                            <li class="mb-4">
                                <div class="card border-success border-start border-4 shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between">
                                            <h5 class="fw-bold">1995</h5>
                                            <span class="badge bg-success rounded-pill d-flex align-items-center">Rozwój</span>
                                        </div>
                                        <p class="mb-0">Rozbudowa o pawilon tropikalny i rozpoczęcie współpracy z międzynarodowymi organizacjami ochrony przyrody.</p>
                                    </div>
                                </div>
                            </li>

                            <li class="mb-4">
                                <div class="card border-info border-start border-4 shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between">
                                            <h5 class="fw-bold">2005</h5>
                                            <span class="badge bg-info rounded-pill d-flex align-items-center">Edukacja</span>
                                        </div>
                                        <p class="mb-0">Otwarcie nowoczesnego centrum edukacyjnego i rozpoczęcie programów hodowlanych zagrożonych gatunków.</p>
                                    </div>
                                </div>
                            </li>

                            <li class="mb-4">
                                <div class="card border-warning border-start border-4 shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between">
                                            <h5 class="fw-bold">2015</h5>
                                            <span class="badge bg-warning text-dark rounded-pill d-flex align-items-center">Modernizacja</span>
                                        </div>
                                        <p class="mb-0">Gruntowna modernizacja wybiegów zgodnie z najnowszymi standardami dobrostanu zwierząt.</p>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="card border-danger border-start border-4 shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between">
                                            <h5 class="fw-bold">2022</h5>
                                            <span class="badge bg-danger rounded-pill d-flex align-items-center">Innowacja</span>
                                        </div>
                                        <p class="mb-0">Otwarcie nowej, interaktywnej ekspozycji poświęconej ochronie bioróżnorodności i uruchomienie platformy online.</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 bg-light shadow-sm">
                <div class="card-body p-4 p-md-5 text-center">
                    <h3 class="fw-bold text-primary mb-3">Odwiedź nas i poznaj naszych mieszkańców</h3>
                    <p class="lead mb-4">Zarezerwuj wizytę już dziś i weź udział w jednej z naszych wyjątkowych wycieczek z przewodnikiem</p>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="{{ route('reservations.form') }}" class="btn btn-primary btn-lg px-5 py-3 fw-bold">
                            <i class="bi bi-calendar-check me-2"></i> Zarezerwuj wizytę
                        </a>
                        <a href="{{ route('show.animals') }}" class="btn btn-outline-primary btn-lg px-5 py-3 fw-bold">
                            <i class="bi bi-binoculars me-2"></i> Zobacz zwierzęta
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
</body>
