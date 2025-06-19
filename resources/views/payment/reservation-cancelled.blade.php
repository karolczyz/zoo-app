@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Rezerwacja anulowana</div>

                <div class="card-body">
                    <div class="alert alert-warning mb-4">
                        <h4>Płatność została anulowana</h4>
                        <p>Twoja rezerwacja została anulowana. Żadna płatność nie została pobrana.</p>
                    </div>

                    <h5>Szczegóły rezerwacji:</h5>
                    <ul class="list-group mb-3">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            ID rezerwacji:
                            <span class="badge bg-primary rounded-pill">{{ $reservation->id }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Data:
                            <span>{{ $reservation->visit_date->format('d.m.Y') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Status:
                            <span class="badge bg-danger">{{ $reservation->payment_status }}</span>
                        </li>
                    </ul>

                    <a href="{{ route('reservations.form', ['reservation' => $reservation->id]) }}" class="btn btn-success me-2">Spróbuj ponownie</a>
                    <a href="{{ route('reservations.list') }}" class="btn btn-secondary">Powrót do rezerwacji</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
