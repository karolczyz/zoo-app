#!/bin/bash

XAMPP_PATH="/opt/lampp"
MYSQL_USER="root"
DB_NAME="zoo_database"

echo "===== Konfiguracja Projektu Zoo ====="
echo "Upewnij się, że XAMPP (Apache i MySQL) jest uruchomiony!"
read -p "Naciśnij Enter aby kontynuować..."

echo "Tworzenie bazy danych '$DB_NAME'..."
$XAMPP_PATH/bin/mysql -u $MYSQL_USER -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if [ $? -ne 0 ]; then
    echo "BŁĄD: Nie udało się utworzyć bazy danych."
    read -p "Naciśnij Enter aby zakończyć..."
    exit 1
fi

echo "Instalowanie zależności..."
if [ ! -d "vendor" ]; then
    composer install
fi

echo "Konfiguracja .env..."
if [ ! -f ".env" ]; then
    cp .env.example .env
    echo "UWAGA: Skonfiguruj plik .env (DB_DATABASE=$DB_NAME)"
    nano .env
fi

echo "Generowanie klucza..."
php artisan key:generate

echo "Migracje i seedery..."
php artisan migrate:fresh --seed
if [ $? -ne 0 ]; then
    echo "BŁĄD: Problem z migracjami. Sprawdź .env"
    read -p "Naciśnij Enter aby zakończyć..."
    exit 1
fi

echo "Linkowanie storage..."
php artisan storage:link

echo "Uruchamianie serwera..."
gnome-terminal -- bash -c "php artisan serve; exec bash" 2>/dev/null || \
xterm -e "php artisan serve; bash" 2>/dev/null || \
php artisan serve &

echo "Uruchamianie Stripe webhook..."
gnome-terminal -- bash -c "stripe listen --forward-to http://localhost:8000/stripe/webhook; exec bash" 2>/dev/null || \
xterm -e "stripe listen --forward-to http://localhost:8000/stripe/webhook; bash" 2>/dev/null || \
stripe listen --forward-to http://localhost:8000/stripe/webhook &

echo "Otwieranie w przeglądarce..."
sleep 3
xdg-open http://localhost:8000 2>/dev/null || \
open http://localhost:8000 2>/dev/null || \
echo "Otwórz ręcznie: http://localhost:8000"

echo "===== Gotowe! ====="
echo "Serwer: http://localhost:8000"
echo "Sprawdź nowe terminale."
read -p "Naciśnij Enter aby zakończyć..."
