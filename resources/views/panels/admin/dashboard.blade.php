@extends('layouts.admin')

@section('page-title', 'Panel zarządzania ZOO')

@section('content')
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4 mb-5">
    <div class="col">
        <a href="{{ route('admin.reservations.index') }}" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm rounded-3 dashboard-card">
                <div class="card-body text-center p-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="bi bi-calendar-check text-primary" style="font-size: 2rem;"></i>
                    </div>
                    <h4 class="card-title">Rezerwacje</h4>
                    <p class="card-text text-muted">Zarządzaj rezerwacjami odwiedzających</p>
                </div>
                <div class="card-footer bg-primary text-white py-2 text-center">
                    <strong>{{ $reservationsCount ?? '?' }} rezerwacji</strong>
                </div>
            </div>
        </a>
    </div>

    <div class="col">
        <a href="{{ route('admin.animals.index')}}" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm rounded-3 dashboard-card">
                <div class="card-body text-center p-4">
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="bi bi-github text-info" style="font-size: 2rem;"></i>
                    </div>
                    <h4 class="card-title">Zwierzęta</h4>
                    <p class="card-text text-muted">Dodawaj i edytuj informacje o zwierzętach</p>
                </div>
                <div class="card-footer bg-info text-white py-2 text-center">
                    <strong>{{ $animalsCount ?? '?' }} zwierząt</strong>
                </div>
            </div>
        </a>
    </div>

    <div class="col">
        <a href="{{ route('admin.tickets.index') }}" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm rounded-3 dashboard-card">
                <div class="card-body text-center p-4">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="bi bi-ticket-perforated-fill text-success" style="font-size: 2rem;"></i>
                    </div>
                    <h4 class="card-title">Bilety</h4>
                    <p class="card-text text-muted">Przeglądaj i zarządzaj sprzedanymi biletami</p>
                </div>
                <div class="card-footer bg-success text-white py-2 text-center">
                    <strong>{{ $ticketsCount ?? '?' }} biletów</strong>
                </div>
            </div>
        </a>
    </div>

    <div class="col">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm rounded-3 dashboard-card">
                <div class="card-body text-center p-4">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="bi bi-people-fill text-warning" style="font-size: 2rem;"></i>
                    </div>
                    <h4 class="card-title">Użytkownicy</h4>
                    <p class="card-text text-muted">Zarządzaj kontami użytkowników</p>
                </div>
                <div class="card-footer bg-warning text-light py-2 text-center">
                    <strong>{{ $usersCount ?? '?' }} użytkowników</strong>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <ul class="nav nav-tabs card-header-tabs" id="statsTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link {{ $currentPeriod === 'day' ? 'active' : '' }}"
                           href="{{ route('admin.dashboard', ['period' => 'day']) }}">Dzień</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link {{ $currentPeriod === 'week' ? 'active' : '' }}"
                           href="{{ route('admin.dashboard', ['period' => 'week']) }}">Tydzień</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link {{ $currentPeriod === 'month' ? 'active' : '' }}"
                           href="{{ route('admin.dashboard', ['period' => 'month']) }}">Miesiąc</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-3 text-center">
                        <div class="p-3">
                            <h6 class="text-muted mb-2">Odwiedzający</h6>
                            <h3 class="mb-0 text-primary">{{ $periodVisitors }}</h3>
                            <small class="text-muted">{{ $periodLabel }}</small>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="p-3">
                            <h6 class="text-muted mb-2">Sprzedane bilety</h6>
                            <h3 class="mb-0 text-success">{{ $periodTickets }}</h3>
                            <small class="text-muted">{{ $periodLabel }}</small>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="p-3">
                            <h6 class="text-muted mb-2">Nowe rezerwacje</h6>
                            <h3 class="mb-1 text-info">{{ $periodReservations }}</h3>
                            <small class="text-muted">{{ $periodLabel }}</small>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="p-3">
                            <h6 class="text-muted mb-2">Przychód</h6>
                            <h3 class="mb-0 text-warning">{{ number_format($periodRevenue, 2) }} zł</h3>
                            <small class="text-muted">{{ $periodLabel }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">Najnowsze aktywności</h5>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($latestActivities as $activity)
                    <li class="list-group-item d-flex align-items-center p-3">
                        <div class="bg-{{ $activity['color'] }} bg-opacity-10 p-2 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-{{ $activity['icon'] }} text-{{ $activity['color'] }}"></i>
                        </div>
                        <div>
                            <p class="mb-0">{!! $activity['message'] !!}</p>
                            <small class="text-muted">{{ $activity['date_formatted'] }}</small>
                        </div>
                    </li>
                    @empty
                    <li class="list-group-item text-center py-3">
                        Brak aktywności
                    </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">Przychody - {{ $periodLabel }}</h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">Odwiedzający - {{ $periodLabel }}</h5>
            </div>
            <div class="card-body">
                <canvas id="visitorsChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">Najpopularniejsze bilety - {{ $periodLabel }}</h5>
            </div>
            <div class="card-body">
                <canvas id="ticketTypesChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">Status rezerwacji - {{ $periodLabel }}</h5>
            </div>
            <div class="card-body">
                <canvas id="reservationStatusChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<style>
    .dashboard-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueData = @json($revenueChartData);

        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: revenueData.map(item => item.date),
                datasets: [{
                    label: 'Przychód (PLN)',
                    data: revenueData.map(item => item.revenue),
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value + ' zł';
                            }
                        }
                    }
                }
            }
        });

        const visitorsCtx = document.getElementById('visitorsChart').getContext('2d');
        const visitorsData = @json($visitorsChartData);

        new Chart(visitorsCtx, {
            type: 'bar',
            data: {
                labels: visitorsData.map(item => item.date),
                datasets: [{
                    label: 'Odwiedzający',
                    data: visitorsData.map(item => item.visitors),
                    backgroundColor: 'rgba(75, 192, 192, 0.7)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        const ticketTypesCtx = document.getElementById('ticketTypesChart').getContext('2d');
        const ticketTypeData = @json($popularTicketTypes);

        new Chart(ticketTypesCtx, {
            type: 'doughnut',
            data: {
                labels: ticketTypeData.map(item => item.name),
                datasets: [{
                    data: ticketTypeData.map(item => item.total),
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });

        const reservationStatusCtx = document.getElementById('reservationStatusChart').getContext('2d');
        const reservationStatusData = @json($reservationStatusData);

        new Chart(reservationStatusCtx, {
            type: 'pie',
            data: {
                labels: reservationStatusData.map(item => item.status),
                datasets: [{
                    data: reservationStatusData.map(item => item.total),
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(54, 162, 235, 0.7)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });
    });
</script>
@endpush

@endsection
