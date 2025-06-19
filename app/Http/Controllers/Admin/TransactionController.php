<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Order::with(['user']);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'LIKE', "%{$search}%")
                  ->orWhere('firstname', 'LIKE', "%{$search}%")
                  ->orWhere('lastname', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('status', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('firstname', 'LIKE', "%{$search}%")
                                ->orWhere('lastname', 'LIKE', "%{$search}%")
                                ->orWhere('email', 'LIKE', "%{$search}%");
                  });
            });
        }

        $transactions = $query->latest()->paginate(10)->withQueryString();

        $transactionCounts = [
            'total' => Order::count(),
            'completed' => Order::whereIn('payment_status', ['paid', 'zapłacone'])->orWhere('status', 'completed')->count(),
            'pending' => Order::whereIn('payment_status', ['pending', 'oczekująca'])->orWhere('status', 'pending')->count(),
            'failed' => Order::whereIn('payment_status', ['failed', 'nieudana'])->orWhere('status', 'failed')->count(),
            'refunded' => Order::whereIn('status', ['refunded', 'zwrócone'])->count(),
        ];

        return view('panels.admin.transactions.index', compact('transactions', 'transactionCounts'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $transaction)
    {
        $transaction->loadMissing('user');
        return view('panels.admin.transactions.show', compact('transaction'));
    }

    public static function getStatusBadgeClass(string $status): string
    {
        $statusLower = strtolower($status);
        switch ($statusLower) {
            case 'completed':
            case 'zakończona':
            case 'paid':
            case 'zapłacone':
                return 'bg-success';
            case 'pending':
            case 'oczekująca':
                return 'bg-warning text-dark';
            case 'failed':
            case 'nieudana':
            case 'niezapłacona':
                return 'bg-danger';
            case 'refunded':
            case 'zwrócona':
                return 'bg-info text-dark';
            case 'cancelled':
            case 'anulowana':
                return 'bg-secondary';
            case 'processing':
            case 'przetwarzana':
                return 'bg-primary';
            default:
                return 'bg-light text-dark';
        }
    }
}
