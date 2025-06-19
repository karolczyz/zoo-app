<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Potwierdzenie rezerwacji - Zoo App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        .content {
            padding: 30px;
        }
        .reservation-info {
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .reservation-info h3 {
            margin-top: 0;
            color: #2c3e50;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
        }
        .info-label {
            font-weight: bold;
            color: #555;
        }
        .status-paid {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 10px 15px;
            border-radius: 5px;
            margin: 15px 0;
            font-weight: bold;
        }
        .status-pending {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 10px 15px;
            border-radius: 5px;
            margin: 15px 0;
            font-weight: bold;
        }
        .total-amount {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
            border-radius: 8px;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .btn-payment {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }
        .important-info {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .important-info h4 {
            color: #856404;
            margin-top: 0;
        }
        .important-info ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .footer h4 {
            margin: 0 0 15px 0;
        }
        .notes-section {
            background-color: #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        .notes-section h5 {
            margin-top: 0;
            color: #495057;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>📅 Zoo App</h1>
            <p>Potwierdzenie rezerwacji</p>
        </div>

        <div class="content">
            <h2 style="color: #007bff; text-align: center;">
                ✅ Dziękujemy za dokonanie rezerwacji!
            </h2>

            <div class="reservation-info">
                <h3>📋 Szczegóły rezerwacji</h3>

                <div class="info-row">
                    <span class="info-label">Numer rezerwacji:</span>
                    <span style="color: #007bff; font-weight: bold;">#{{ $reservation->id }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Data wizyty:</span>
                    <span>{{ $reservation->visit_date->format('d.m.Y') }}</span>
                </div>

                @if($reservation->visit_time)
                <div class="info-row">
                    <span class="info-label">Godzina:</span>
                    <span>{{ $reservation->visit_time }}</span>
                </div>
                @endif

                <div class="info-row">
                    <span class="info-label">Imię i nazwisko:</span>
                    <span>{{ $reservation->user->firstname }} {{ $reservation->user->lastname }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span>{{ $reservation->user->email }}</span>
                </div>

                @if($reservation->user->phone)
                <div class="info-row">
                    <span class="info-label">Telefon:</span>
                    <span>{{ $reservation->user->phone }}</span>
                </div>
                @endif

                @if($reservation->group_size)
                <div class="info-row">
                    <span class="info-label">Liczba osób:</span>
                    <span>{{ $reservation->group_size }} osób</span>
                </div>
                @endif

                @if($reservation->payment_status === 'paid')
                    <div class="status-paid">
                        💳 Status płatności: OPŁACONE
                    </div>
                @else
                    <div class="status-pending">
                        ⏳ Status płatności: OCZEKUJE NA PŁATNOŚĆ
                    </div>
                @endif
            </div>

            @if($reservation->total_price > 0)
                <div class="total-amount">
                    💰 Łączna kwota: {{ number_format($reservation->total_price, 2) }} zł
                </div>

                @if($reservation->payment_status !== 'paid')
                    <div style="text-align: center;">
                        <a href="{{ route('checkout.reservation', ['reservation' => $reservation->id]) }}"
                           class="btn btn-payment">
                            💳 Opłać rezerwację
                        </a>
                    </div>
                @endif
            @endif

            <div style="text-align: center;">
                <a href="{{ route('reservations.confirmation', ['reservation' => $reservation->id]) }}"
                   class="btn">
                    👁️ Zobacz szczegóły rezerwacji
                </a>
            </div>

            <div class="important-info">
                <h4>⚠️ Ważne informacje:</h4>
                <ul>
                    <li>Zachowaj ten email jako potwierdzenie rezerwacji</li>
                    <li>Prosimy o punktualne przybycie</li>
                    <li>W przypadku opóźnienia skontaktuj się z nami</li>
                    <li>Zoo jest otwarte od 8:00 do 18:00</li>
                    <li>W przypadku pytań: <strong>rezerwacje@zooapp.pl</strong> lub <strong>+48 123 456 789</strong></li>
                </ul>
            </div>
        </div>

        <div class="footer">
            <h4>❤️ Dziękujemy za wybór Zoo App!</h4>
            <p>🐘 🦒 🐅 🦁 🐧 🦋</p>
            <hr style="border-color: #495057; margin: 20px 0;">
            <p style="font-size: 12px; margin: 5px 0;">Ten email został wygenerowany automatycznie. Prosimy na niego nie odpowiadać.</p>
            <p style="font-size: 12px; margin: 5px 0;">&copy; {{ date('Y') }} Zoo App. Wszelkie prawa zastrzeżone.</p>
            <p style="font-size: 12px; margin: 5px 0;">Zoo App, ul. Zwierzęca 123, 00-000 Warszawa</p>
        </div>
    </div>
</body>
</html>
