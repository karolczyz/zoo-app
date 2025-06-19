@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Zamówienie anulowane</div>

                <div class="card-body">
                    <div class="alert alert-warning mb-4">
                        <h4>Płatność została anulowana</h4>
                        <p>Twoje zamówienie biletów zostało anulowane. Żadna płatność nie została pobrana.</p>
                    </div>

                    <h5>Szczegóły zamówienia:</h5>
                    <ul class="list-group mb-3">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Numer zamówienia:
                            <span class="badge bg-primary rounded-pill">{{ $order->order_number }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Data wizyty:
                            <span>{{ \Carbon\Carbon::parse($order->visit_date)->format('d.m.Y') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Status:
                            <span class="badge bg-danger">{{ $order->payment_status }}</span>
                        </li>
                    </ul>

                    <a href="{{ route('checkout.tickets', ['order' => $order->id]) }}" class="btn btn-success me-2">Spróbuj ponownie</a>
                    <a href="{{ route('tickets.types') }}" class="btn btn-secondary">Powrót do wyboru biletów</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
