# Zoo App

Aplikacja webowa dla ogrodu zoologicznego: sprzedaż biletów online, rezerwacje wizyt grupowych z przewodnikiem, płatności Stripe i bilety z kodem QR. Ma panel klienta oraz panel administratora do zarządzania zwierzętami, biletami, rezerwacjami, użytkownikami i transakcjami.

Zbudowana w Laravel 12 (PHP 8.2) z widokami Blade.

<!-- Zrzuty ekranu: dodaj pliki do docs/screenshots/ i odkomentuj poniższe linie.
![Strona główna](docs/screenshots/home.png)
![Zakup biletów](docs/screenshots/tickets.png)
![Panel administratora](docs/screenshots/admin.png)
-->

## Funkcje

**Dla odwiedzających**
- Katalog zwierząt z podstronami szczegółów
- Zakup biletów bez zakładania konta: wybór typów biletów, checkout, płatność Stripe
- Bilety z kodem QR i e-mail z potwierdzeniem zamówienia

**Dla zalogowanych klientów**
- Rezerwacja wizyty na wybrany dzień, z opcją przewodnika
- Automatyczne łączenie mniejszych grup w jedną grupę z przewodnikiem (do 20 osób) i przydział wolnego przewodnika
- Panel klienta: rezerwacje (podgląd, anulowanie), bilety (podgląd, opłacenie, anulowanie), profil, zmiana hasła i avatara

**Dla administratora**
- Dashboard
- CRUD: zwierzęta, typy biletów, bilety, rezerwacje, użytkownicy
- Oznaczanie biletów jako wykorzystanych (kontrola przy wejściu)
- Podgląd transakcji

## Technologie

| Obszar | Użyte narzędzia |
|---|---|
| Backend | PHP 8.2, Laravel 12, Eloquent ORM |
| Frontend | Blade, Bootstrap 5, Tailwind CSS 4, Vite, Toastify |
| Baza danych | MySQL |
| Płatności | Stripe Checkout + webhooki (`stripe/stripe-php`) |
| Inne | `simplesoftwareio/simple-qrcode` (kody QR), Laravel Mail |

## Architektura w skrócie

- `app/Http/Controllers`: kontrolery podzielone na część publiczną, `User/` (panel klienta) i `Admin/` (panel administratora)
- `app/Http/Requests`: walidacja danych w osobnych klasach Form Request
- `app/Services`: logika biznesowa poza kontrolerami (`ReservationService`, `TicketService`); rezerwacje zapisywane w transakcji bazy danych
- `app/Policies` i bramki `admin-access` / `user-access`: kontrola dostępu na podstawie roli użytkownika
- `app/Mail`: e-maile z potwierdzeniem zamówienia i rezerwacji
- `database/migrations`, `seeders`, `factories`: schemat bazy i dane testowe

## Uruchomienie lokalne

### Wymagania

- PHP 8.2+ i Composer
- Node.js 18+ i npm
- MySQL (np. z pakietu XAMPP)
- [Stripe CLI](https://docs.stripe.com/stripe-cli) i konto testowe Stripe (do płatności)

### Instalacja

```bash
git clone https://github.com/karolczyz/zoo-app.git
cd zoo-app

composer install
npm install

cp .env.example .env
php artisan key:generate
```

W pliku `.env` ustaw dane bazy (`DB_DATABASE=zoo_database`, `DB_USERNAME`, `DB_PASSWORD`) oraz klucze testowe Stripe (`STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`).

```bash
# utwórz bazę zoo_database w MySQL, a następnie:
php artisan migrate --seed
php artisan storage:link

npm run dev          # w osobnym terminalu
php artisan serve    # aplikacja: http://localhost:8000
```

Webhooki Stripe w środowisku lokalnym:

```bash
stripe listen --forward-to http://localhost:8000/stripe/webhook
```

Wartość `whsec_...` wypisaną przez Stripe CLI wpisz do `STRIPE_WEBHOOK_SECRET`.

### Szybki start z XAMPP

Skrypty `start-app.sh` (Linux/macOS) i `start-app.bat` (Windows) tworzą bazę, instalują zależności, uruchamiają migracje z danymi testowymi, serwer i nasłuch webhooków Stripe.

### Konto testowe

Seeder tworzy administratora: `admin@admin.pl` / `admin` (tylko do użytku lokalnego) oraz 10 przykładowych klientów.

## Testy

```bash
php artisan test
```

## Licencja

MIT
