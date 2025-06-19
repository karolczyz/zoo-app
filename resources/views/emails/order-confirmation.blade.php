<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Potwierdzenie zamówienia - Zoo App</title>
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
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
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
        .order-info {
            background-color: #f8f9fa;
            border-left: 4px solid #3498db;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .order-info h3 {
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
        .ticket-item {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin: 15px 0;
            background-color: #f9f9f9;
        }
        .ticket-item h4 {
            margin: 0 0 10px 0;
            color: #27ae60;
        }
        .ticket-code {
            background-color: #e8f5e8;
            padding: 8px 12px;
            border-radius: 4px;
            font-family: monospace;
            font-weight: bold;
            display: inline-block;
            margin: 10px 0;
        }
        .total-amount {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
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
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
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
            background-color: #2c3e50;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .footer h4 {
            margin: 0 0 15px 0;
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
        .qr-code {
            text-align: center;
            margin: 15px 0;
        }
        .qr-code img {
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            background-color: white;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>🦁 Zoo App</h1>
            <p>Potwierdzenie zamówienia biletów</p>
        </div>

        <div class="content">
            <h2 style="color: #27ae60; text-align: center;">
                ✅ Dziękujemy za zakup biletów!
            </h2>

            <div class="order-info">
                <h3>📋 Szczegóły zamówienia</h3>

                <div class="info-row">
                    <span class="info-label">Numer zamówienia:</span>
                    <span style="color: #3498db; font-weight: bold;">{{ $order->order_number }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Data wizyty:</span>
                    <span>{{ $order->visit_date->format('d.m.Y') }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Imię i nazwisko:</span>
                    <span>{{ $order->firstname }} {{ $order->lastname }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span>{{ $order->email }}</span>
                </div>

                @if($order->phone)
                <div class="info-row">
                    <span class="info-label">Telefon:</span>
                    <span>{{ $order->phone }}</span>
                </div>
                @endif

                <div class="status-paid">
                    💳 Status płatności: OPŁACONE
                </div>
            </div>

            <h3 style="color: #2c3e50;">🎫 Twoje bilety:</h3>

            @if($order->tickets && $order->tickets->count() > 0)
                @foreach($order->tickets as $ticket)
                    <div class="ticket-item">
                        <h4>🎟️ {{ $ticket->ticketType->name }}</h4>

                        <p><strong>Kod biletu:</strong></p>
                        <div class="ticket-code">{{ $ticket->ticket_code }}</div>

                        <div class="qr-code">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode($ticket->qr_code) }}"
                                 alt="Kod QR" style="max-width: 150px;">
                        </div>

                        <p><strong>Ważność:</strong> {{ $ticket->valid_from->format('d.m.Y') }} - {{ $ticket->valid_until->format('d.m.Y') }}</p>

                        <div style="text-align: right;">
                            <span style="background-color: #27ae60; color: white; padding: 5px 10px; border-radius: 15px; font-weight: bold;">
                                {{ number_format($ticket->ticketType->price, 2) }} zł
                            </span>
                        </div>
                    </div>
                @endforeach
            @else
                @foreach($order->items as $item)
                    <div class="ticket-item">
                        <h4>🎟️ {{ $item->ticketType->name }}</h4>
                        <p><strong>Ilość:</strong> {{ $item->quantity }} szt.</p>
                        <p><strong>Cena jednostkowa:</strong> {{ number_format($item->price, 2) }} zł</p>

                        <div style="text-align: right;">
                            <span style="background-color: #27ae60; color: white; padding: 5px 10px; border-radius: 15px; font-weight: bold;">
                                {{ number_format($item->price * $item->quantity, 2) }} zł
                            </span>
                        </div>
                    </div>
                @endforeach
            @endif

            <div class="total-amount">
                💰 Łączna kwota: {{ number_format($order->total_amount, 2) }} zł
            </div>

            <div style="text-align: center;">
                @php
                    $confirmationUrl = $order->access_token ?? null
                        ? route('tickets.order-confirmation', ['order' => $order->id, 'token' => $order->access_token])
                        : route('tickets.order-confirmation', ['order' => $order->id]);
                @endphp
                <a href="{{ $confirmationUrl }}" class="btn">
                    👁️ Zobacz szczegóły zamówienia
                </a>
            </div>

            <div class="important-info">
                <h4>⚠️ Ważne informacje:</h4>
                <ul>
                    <li>Zachowaj ten email jako potwierdzenie zakupu</li>
                    <li>Bilety (kody QR) będą potrzebne przy wejściu do zoo</li>
                    <li>Prosimy o zabranie dokumentu tożsamości</li>
                    <li>Zoo jest otwarte codziennie od 8:00 do 18:00</li>
                    <li>W przypadku pytań: <strong>info@zooapp.pl</strong> lub <strong>+48 123 456 789</strong></li>
                </ul>
            </div>
        </div>

        <div class="footer">
            <h4>❤️ Dziękujemy za wybór Zoo App!</h4>
            <p>🐘 🦒 🐅 🦁 🐧 🦋</p>
            <hr style="border-color: #34495e; margin: 20px 0;">
            <p style="font-size: 12px; margin: 5px 0;">Ten email został wygenerowany automatycznie. Prosimy na niego nie odpowiadać.</p>
            <p style="font-size: 12px; margin: 5px 0;">&copy; {{ date('Y') }} Zoo App. Wszelkie prawa zastrzeżone.</p>
            <p style="font-size: 12px; margin: 5px 0;">Zoo App, ul. Zwierzęca 123, 00-000 Warszawa</p>
        </div>
    </div>
</body>
</html>
