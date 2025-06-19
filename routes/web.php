<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\AnimalController as AdminAnimalController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\TicketTypeController as AdminTicketTypeController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\UserReservationController;
use App\Http\Controllers\User\UserProfileController;
use App\Http\Controllers\User\UserTicketsController;
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Order;

Route::get('/test-email', function () {
    $order = Order::first(); // Pobierz istniejący obiekt lub utwórz nowy testowy
    if ($order) {
        try {
            Mail::to($order->email)->send(new OrderConfirmationMail($order)); // Zmień na swój Mailable
            return "E-mail testowy wysłany!";
        } catch (\Exception $e) {
            return "Błąd podczas wysyłania e-maila: " . $e->getMessage();
        }
    } else {
        return "Nie znaleziono zamówienia do wysłania e-maila.";
    }
});

Route::get('/test-email-reservation', function () {
    $reservation = \App\Models\Reservation::first(); // Pobierz istniejącą rezerwację lub utwórz nową testową
    if ($reservation) {
        try {
            Mail::to($reservation->user->email)->send(new \App\Mail\ReservationConfirmationMail($reservation)); // Zmień na swój Mailable
            return "E-mail testowy rezerwacji wysłany!";
        } catch (\Exception $e) {
            return "Błąd podczas wysyłania e-maila rezerwacji: " . $e->getMessage();
        }
    } else {
        return "Nie znaleziono rezerwacji do wysłania e-maila.";
    }
});

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about-us', function () {
    return view('about-us.aboutus');
})->name('about.us');

Route::get('/animals', [AnimalController::class, 'index'])->name('show.animals');
Route::get('/animals/{animal}', [AnimalController::class, 'show'])->name('show.animal');

Route::get('/login', [AuthController::class, 'showLogin'])->name('show.login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('show.register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('tickets')->name('tickets.')->group(function () {
    Route::get('/', [TicketController::class, 'showTicketTypes'])->name('types');
    Route::post('/selection', [TicketController::class, 'storeTicketSelection'])->name('selection.store');
    Route::get('/checkout', [TicketController::class, 'showCheckout'])->name('checkout');
    Route::post('/process', [TicketController::class, 'processOrder'])->name('process');
    Route::get('/order-confirmation/{order}', [TicketController::class, 'showOrderConfirmation'])->name('order-confirmation');
    Route::get('/my-tickets', [TicketController::class, 'myTickets'])->name('my')->middleware('auth');
    Route::get('/{ticket}', [TicketController::class, 'showSingleTicket'])->name('show');
});

Route::prefix('reservations')->name('reservations.')->middleware('auth')->group(function () {
    Route::get('form', [ReservationController::class, 'showForm'])->name('form');
    Route::post('store', [ReservationController::class, 'store'])->name('store');
    Route::get('tickets', [ReservationController::class, 'showTickets'])->name('tickets');
    Route::post('tickets/store', [ReservationController::class, 'storeTickets'])->name('tickets.store');
    Route::get('confirmation/{reservation}', [ReservationController::class, 'showConfirmation'])->name('confirmation');
});

Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/reservation/{reservation}', [PaymentController::class, 'checkoutReservation'])
        ->name('reservation')
        ->middleware('auth');
    Route::get('/tickets/{order}', [PaymentController::class, 'checkoutTickets'])
        ->name('tickets');
});

Route::prefix('payment')->name('payment.')->group(function() {
    Route::get('tickets/success/{order}', [PaymentController::class, 'ticketsSuccess'])->name('tickets.success');
    Route::get('tickets/cancel/{order}', [PaymentController::class, 'ticketsCancel'])->name('tickets.cancel');
    Route::get('/tickets/{order}', [PaymentController::class, 'checkoutTickets'])->name('tickets');

    Route::middleware('auth')->group(function() {
        Route::get('reservation/success/{reservation}', [PaymentController::class, 'reservationSuccess'])->name('reservation.success');
        Route::get('reservation/cancel/{reservation}', [PaymentController::class, 'reservationCancel'])->name('reservation.cancel');
    });

    Route::get('error', [PaymentController::class, 'error'])->name('error');
});

Route::post('/stripe/webhook', [StripeWebhookController::class, 'handleStripeWebhook'])
    ->name('webhook.stripe')
    ->withoutMiddleware([
        \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
        \Illuminate\Routing\Middleware\ValidateSignature::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \Illuminate\Http\Middleware\HandleCors::class,
    ]);

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:admin-access'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('reservations', AdminReservationController::class)->only([
        'index', 'store', 'update', 'destroy','show'
    ]);
    Route::resource('animals', AdminAnimalController::class)->only([
        'index', 'store', 'update', 'destroy'
    ]);
    Route::resource('users', AdminUserController::class)->only([
        'index', 'store', 'update', 'destroy'
    ]);
    Route::resource('ticket-types', AdminTicketTypeController::class)->only([
        'index', 'store', 'update', 'destroy'
    ]);
    Route::resource('tickets', AdminTicketController::class)->only([
        'index', 'store', 'update', 'destroy',
    ]);
    Route::put('tickets/{ticket}/mark-as-used', [AdminTicketController::class, 'markAsUsed'])->name('tickets.mark-as-used');
    Route::resource('transactions', TransactionController::class)->only([
        'index', 'show'
    ]);
});

Route::prefix('user')->name('user.')->middleware(['auth', 'can:user-access'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [UserProfileController::class, 'update'])->name('profile.update');
    Route::put('password/update', [UserProfileController::class, 'updatePassword'])->name('password.update');
    Route::put('/profile/avatar', [UserProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile/avatar', [UserProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');

    Route::get('/reservations', [UserReservationController::class, 'index'])->name('reservations');
    Route::get('/reservations/{reservation}', [UserReservationController::class, 'show'])->name('reservations.show');
    Route::put('/reservations/{reservation}/cancel', [UserReservationController::class, 'cancel'])->name('reservations.cancel');

    Route::get('tickets', [UserTicketsController::class, 'index'])->name('tickets');
    Route::get('tickets/{ticket}', [UserTicketsController::class, 'show'])->name('tickets.show');
    Route::get('tickets/{ticket}/pay', [UserTicketsController::class, 'pay'])->name('tickets.pay');
    Route::post('tickets/{ticket}/cancel', [UserTicketsController::class, 'cancel'])->name('tickets.cancel');
});
