@extends('layouts.admin')

@section('page-title', 'Szczegóły transakcji #' . ($transaction->order_number ?? $transaction->id))

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <p class="text-muted small mb-0">Ostatnia aktualizacja: {{ $transaction->updated_at->format('d.m.Y H:i') }}</p>
        </div>
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left me-1"></i>Powrót do listy
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Podstawowe informacje</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-4 fw-medium">Numer zamówienia:</div>
                        <div class="col-md-8">{{ $transaction->order_number }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4 fw-medium">ID Systemowe:</div>
                        <div class="col-md-8">{{ $transaction->id }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4 fw-medium">Status płatności:</div>
                        <div class="col-md-8">
                            <span class="badge {{ \App\Http\Controllers\Admin\TransactionController::getStatusBadgeClass($transaction->payment_status) }}">
                                {{ __('statuses.' . strtolower($transaction->payment_status), [], 'pl') ?: ucfirst($transaction->payment_status) }}
                            </span>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4 fw-medium">Kwota:</div>
                        <div class="col-md-8">{{ number_format($transaction->total_amount, 2) }} zł</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4 fw-medium">Metoda płatności:</div>
                        <div class="col-md-8">{{ $transaction->stripe_session_id ? 'Stripe' : 'N/A' }}</div>
                    </div>
                    @if($transaction->stripe_session_id)
                    <div class="row mb-2">
                        <div class="col-md-4 fw-medium">ID Sesji Stripe:</div>
                        <div class="col-md-8">{{ $transaction->stripe_session_id }}</div>
                    </div>
                    @endif
                    <div class="row mb-2">
                        <div class="col-md-4 fw-medium">Data utworzenia:</div>
                        <div class="col-md-8">{{ optional($transaction->created_at)->format('d.m.Y H:i:s') }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4 fw-medium">Ostatnia aktualizacja:</div>
                        <div class="col-md-8">{{ optional($transaction->updated_at)->format('d.m.Y H:i:s') }}</div>
                    </div>
                    @if($transaction->notes)
                    <hr>
                    <div class="row mb-2">
                        <div class="col-md-4 fw-medium">Notatki do zamówienia:</div>
                        <div class="col-md-8">
                            <p class="mb-0" style="white-space: pre-wrap;">{{ $transaction->notes }}</p>
                        </div>
                    </div>
                    @endif
                    @if($transaction->shipping_address || $transaction->billing_address)
                    <hr>
                    <div class="row mb-2">
                        <div class="col-md-4 fw-medium">Adres dostawy:</div>
                        <div class="col-md-8">{{ $transaction->shipping_address ?? 'Nie podano' }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Dane klienta</h6>
                </div>
                <div class="card-body">
                    @if($transaction->user)
                        <div class="mb-2">
                            <div class="d-flex align-items-center mb-2">
                                @if($transaction->user->avatar)
                                    <img src="{{ asset('storage/' . $transaction->user->avatar) }}" alt="Avatar" class="avatar-img rounded-circle me-2" style="width: 48px; height: 48px; object-fit: cover;">
                                @else
                                    <div class="avatar-img rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width: 48px; height: 48px; font-size: 1.2rem;">
                                        {{ strtoupper(substr($transaction->user->firstname ?? 'U', 0, 1) . substr($transaction->user->lastname ?? 'N', 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <span class="fw-medium d-block">{{ $transaction->user->firstname }} {{ $transaction->user->lastname }}</span>
                                    <span class="small text-muted">{{ $transaction->user->email }}</span>
                                </div>
                            </div>
                        </div>
                        @if($transaction->user->phone)
                        <div class="mb-2"><span class="fw-medium">Telefon użytkownika:</span> {{ $transaction->user->phone }}</div>
                        @endif
                        <div class="small text-primary"><i class="bi bi-person-check"></i> Użytkownik zarejestrowany</div>
                    @else
                        <div class="mb-2">
                            <span class="fw-medium">Imię:</span> {{ $transaction->firstname ?? 'N/A' }}
                        </div>
                         <div class="mb-2">
                            <span class="fw-medium">Nazwisko:</span> {{ $transaction->lastname ?? 'N/A' }}
                        </div>
                        <div class="mb-2">
                            <span class="fw-medium">Email:</span> {{ $transaction->email ?? 'N/A' }}
                        </div>
                        <div class="mb-2">
                            <span class="fw-medium">Telefon:</span> {{ $transaction->phone ?? 'N/A' }}
                        </div>
                        <div class="small text-secondary"><i class="bi bi-person"></i> Gość</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($transaction->orderItems && $transaction->orderItems->count() > 0)
    <div class="card shadow mt-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Elementy zamówienia</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Nazwa produktu/biletu</th>
                            <th class="text-center">Ilość</th>
                            <th class="text-end">Cena jednostkowa</th>
                            <th class="text-end">Suma</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaction->orderItems as $item)
                            <tr>
                                <td>{{ $item->product_name ?? $item->ticketType->name ?? 'Nieznany produkt' }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">{{ number_format($item->price, 2) }} zł</td>
                                <td class="text-end">{{ number_format($item->price * $item->quantity, 2) }} zł</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
