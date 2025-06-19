@extends('layouts.admin')

@section('page-title', 'Panel zarządzania transakcjami')

@section('content')
<div class="container-fluid py-4">
    {{-- Przycisk dodawania nowej transakcji (opcjonalny, zwykle transakcje są wynikiem innych akcji)
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <button type="button" class="btn btn-primary d-flex align-items-center ms-auto">
            <i class="bi bi-plus-circle-fill me-2"></i>
            <span>Dodaj nową transakcję</span>
        </button>
    </div>
    --}}

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary mb-2 mb-md-0">Lista transakcji</h6>

            <form action="{{ route('admin.transactions.index') }}" method="GET" class="d-flex">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Szukaj..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nr zamówienia</th>
                            <th>Klient</th>
                            <th>Kwota</th>
                            <th>Status płatności</th>
                            <th>Metoda płatności</th>
                            <th>Data transakcji</th>
                            <th class="text-end">Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr class="align-middle">
                                <td>{{ $transaction->order_number ?? $transaction->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($transaction->user && $transaction->user->avatar)
                                            <img src="{{ asset('storage/' . $transaction->user->avatar) }}" alt="Avatar" class="avatar-img rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="avatar-img rounded-circle bg-{{ $transaction->user_id ? 'primary' : 'secondary' }} text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                {{ strtoupper(substr($transaction->firstname ?? 'N', 0, 1) . substr($transaction->lastname ?? 'A', 0, 1)) }}
                                            </div>
                                        @endif
                                        <div class="ms-2">
                                            <div class="fw-medium">{{ $transaction->firstname }} {{ $transaction->lastname }}</div>
                                            <div class="small text-muted">{{ $transaction->email }}</div>
                                            @if($transaction->user_id)
                                                <div class="small text-primary">
                                                    <i class="bi bi-person-check"></i> Użytkownik zarejestrowany
                                                </div>
                                            @else
                                                <div class="small text-secondary">
                                                    <i class="bi bi-person"></i> Gość
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ number_format($transaction->total_amount, 2) }} zł</td>
                                <td>
                                    <span class="badge {{ \App\Http\Controllers\Admin\TransactionController::getStatusBadgeClass($transaction->payment_status) }}">
                                        {{ __('statuses.' . strtolower($transaction->payment_status), [], 'pl') ?: ucfirst($transaction->payment_status) }}
                                    </span>
                                </td>
                                <td>{{ $transaction->stripe_session_id ? 'Stripe' : 'N/A' }}</td>
                                <td>{{ optional($transaction->created_at)->format('d.m.Y H:i') }}</td>
                                <td>
                                    <div class="d-flex justify-content-end">
                                        <a href="{{ route('admin.transactions.show', $transaction) }}" class="btn btn-sm btn-outline-info" title="Szczegóły transakcji">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="bi bi-credit-card text-muted" style="font-size: 3rem;"></i>
                                        <h5 class="mt-3">Brak transakcji</h5>

                                        @if(request('search'))
                                            <p class="text-muted">Nie znaleziono transakcji spełniających kryteria wyszukiwania.</p>
                                            <a href="{{ route('admin.transactions.index') }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i>Wyczyść wyszukiwanie
                                            </a>
                                        @else
                                            <p class="text-muted">Nie znaleziono żadnych transakcji w systemie.</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->count() > 0)
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div>
                        <p class="text-muted">Wyświetlanie {{ $transactions->firstItem() }} - {{ $transactions->lastItem() }} z {{ $transactions->total() }} transakcji</p>
                    </div>
                    <div>
                        {{ $transactions->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = document.querySelectorAll('[title]');
        [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    });
</script>
@endpush
