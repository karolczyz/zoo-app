<?php

namespace App\Http\Controllers\Admin;

use App\Models\Animal;
use App\Models\Reservation;
use App\Models\Ticket;
use App\Models\User;
use App\Models\TicketType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'day');

        $data = [
            'reservationsCount' => Reservation::count(),
            'animalsCount' => Animal::count(),
            'ticketsCount' => Ticket::sum('quantity'),
            'usersCount' => User::count(),
        ];

        switch ($period) {
            case 'day':
                $data = array_merge($data, $this->getDayData());
                break;
            case 'week':
                $data = array_merge($data, $this->getWeekData());
                break;
            case 'month':
                $data = array_merge($data, $this->getMonthData());
                break;
        }

        $data['revenueChartData'] = $this->getRevenueChartData($period);
        $data['visitorsChartData'] = $this->getVisitorsChartData($period);
        $data['popularTicketTypes'] = $this->getPopularTicketTypes($period);
        $data['reservationStatusData'] = $this->getReservationStatusData($period);
        $data['latestActivities'] = $this->getLatestActivities();
        $data['currentPeriod'] = $period;

        return view('panels.admin.dashboard', $data);
    }

    private function getDayData()
    {
        return [
            'periodVisitors' => Ticket::whereDate('created_at', today())->sum('quantity'),
            'periodTickets' => Ticket::whereDate('created_at', today())->sum('quantity'),
            'periodReservations' => Reservation::whereDate('created_at', today())->count(),
            'periodRevenue' => Ticket::whereDate('created_at', today())->sum('price'),
            'periodLabel' => 'Dzisiaj'
        ];
    }

    private function getWeekData()
    {
        $weekStart = Carbon::now()->startOfWeek();
        return [
            'periodVisitors' => Ticket::whereBetween('created_at', [$weekStart, now()])->sum('quantity'),
            'periodTickets' => Ticket::whereBetween('created_at', [$weekStart, now()])->sum('quantity'),
            'periodReservations' => Reservation::whereBetween('created_at', [$weekStart, now()])->count(),
            'periodRevenue' => Ticket::whereBetween('created_at', [$weekStart, now()])->sum('price'),
            'periodLabel' => 'Ten tydzień'
        ];
    }

    private function getMonthData()
    {
        $monthStart = Carbon::now()->startOfMonth();
        return [
            'periodVisitors' => Ticket::whereBetween('created_at', [$monthStart, now()])->sum('quantity'),
            'periodTickets' => Ticket::whereBetween('created_at', [$monthStart, now()])->sum('quantity'),
            'periodReservations' => Reservation::whereBetween('created_at', [$monthStart, now()])->count(),
            'periodRevenue' => Ticket::whereBetween('created_at', [$monthStart, now()])->sum('price'),
            'periodLabel' => 'Ten miesiąc'
        ];
    }

    private function getRevenueChartData($period)
    {
        switch ($period) {
            case 'day':
                return collect(range(0, 23))->map(function ($hour) {
                    $startHour = Carbon::today()->addHours($hour);
                    $endHour = $startHour->copy()->addHour();
                    $revenue = Ticket::whereBetween('created_at', [$startHour, $endHour])->sum('price');
                    return [
                        'date' => $startHour->format('H:i'),
                        'revenue' => round($revenue, 2)
                    ];
                });

            case 'week':
                return collect(range(0, 6))->map(function ($daysAgo) {
                    $date = Carbon::today()->subDays($daysAgo);
                    $revenue = Ticket::whereDate('created_at', $date)->sum('price');
                    return [
                        'date' => $date->format('d.m'),
                        'revenue' => round($revenue, 2)
                    ];
                })->reverse()->values();

            case 'month':
                return collect(range(0, 29))->map(function ($daysAgo) {
                    $date = Carbon::today()->subDays($daysAgo);
                    $revenue = Ticket::whereDate('created_at', $date)->sum('price');
                    return [
                        'date' => $date->format('d.m'),
                        'revenue' => round($revenue, 2)
                    ];
                })->reverse()->values();
        }
    }

    private function getVisitorsChartData($period)
    {
        switch ($period) {
            case 'day':
                return collect(range(0, 23))->map(function ($hour) {
                    $startHour = Carbon::today()->addHours($hour);
                    $endHour = $startHour->copy()->addHour();
                    $visitors = Ticket::whereBetween('created_at', [$startHour, $endHour])->sum('quantity');
                    return [
                        'date' => $startHour->format('H:i'),
                        'visitors' => $visitors
                    ];
                });

            case 'week':
                return collect(range(0, 6))->map(function ($daysAgo) {
                    $date = Carbon::today()->subDays($daysAgo);
                    $visitors = Ticket::whereDate('created_at', $date)->sum('quantity');
                    return [
                        'date' => $date->format('d.m'),
                        'visitors' => $visitors
                    ];
                })->reverse()->values();

            case 'month':
                return collect(range(0, 29))->map(function ($daysAgo) {
                    $date = Carbon::today()->subDays($daysAgo);
                    $visitors = Ticket::whereDate('created_at', $date)->sum('quantity');
                    return [
                        'date' => $date->format('d.m'),
                        'visitors' => $visitors
                    ];
                })->reverse()->values();
        }
    }

    private function getPopularTicketTypes($period)
    {
        $query = DB::table('tickets')
            ->join('ticket_types', 'tickets.ticket_type_id', '=', 'ticket_types.id')
            ->select('ticket_types.name', DB::raw('sum(tickets.quantity) as total'))
            ->groupBy('ticket_types.name')
            ->orderByDesc('total')
            ->take(5);

        switch ($period) {
            case 'day':
                $query->whereDate('tickets.created_at', today());
                break;
            case 'week':
                $query->whereBetween('tickets.created_at', [Carbon::now()->startOfWeek(), now()]);
                break;
            case 'month':
                $query->whereBetween('tickets.created_at', [Carbon::now()->startOfMonth(), now()]);
                break;
        }

        return $query->get();
    }

    private function getReservationStatusData($period)
    {
        $query = DB::table('reservations')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status');

        switch ($period) {
            case 'day':
                $query->whereDate('created_at', today());
                break;
            case 'week':
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), now()]);
                break;
            case 'month':
                $query->whereBetween('created_at', [Carbon::now()->startOfMonth(), now()]);
                break;
        }

        return $query->get();
    }

    private function getLatestActivities()
    {
        $latestReservation = Reservation::with('user')
            ->latest()
            ->take(1)
            ->get()
            ->map(function ($reservation) {
                return [
                    'type' => 'reservation',
                    'icon' => 'person-fill',
                    'color' => 'primary',
                    'message' => 'Nowa rezerwacja: <strong>' . $reservation->user->firstname . ' ' . $reservation->user->lastname . '</strong>',
                    'date' => $reservation->created_at,
                    'date_formatted' => $reservation->created_at->format('d.m.Y, H:i')
                ];
            });

        $latestTicket = Ticket::with('user')
            ->latest()
            ->take(1)
            ->get()
            ->map(function ($ticket) {
                if ($ticket->user) {
                    $message = 'Nowy bilet: <strong>' . $ticket->user->firstname . ' ' . $ticket->user->lastname . '</strong>';
                } else {
                    $message = 'Nowy bilet: <strong>' . $ticket->firstname . ' ' . $ticket->lastname . '</strong>';
                }

                return [
                    'type' => 'ticket',
                    'icon' => 'ticket-perforated-fill',
                    'color' => 'success',
                    'message' => $message,
                    'date' => $ticket->created_at,
                    'date_formatted' => $ticket->created_at->format('d.m.Y, H:i')
                ];
            });

        $latestUser = User::latest()
            ->take(1)
            ->get()
            ->map(function ($user) {
                return [
                    'type' => 'user',
                    'icon' => 'person-fill',
                    'color' => 'warning',
                    'message' => 'Nowy użytkownik: <strong>' . $user->firstname . ' ' . $user->lastname . '</strong>',
                    'date' => $user->created_at,
                    'date_formatted' => $user->created_at->format('d.m.Y, H:i')
                ];
            });

        return collect()
            ->merge($latestReservation)
            ->merge($latestTicket)
            ->merge($latestUser)
            ->sortByDesc('date')
            ->take(3)
            ->values()
            ->all();
    }
}
