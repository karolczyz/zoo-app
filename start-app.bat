@echo off
SETLOCAL ENABLEDELAYEDEXPANSION

SET XAMPP_PATH=C:\xampp
SET MYSQL_USER=root
SET DB_NAME=zoo_database

ECHO ===== Konfiguracja Projektu Zoo =====
ECHO Upewnij sie, ze XAMPP (Apache i MySQL) jest uruchomiony!
pause

ECHO Tworzenie bazy danych '%DB_NAME%'...
"%XAMPP_PATH%\mysql\bin\mysql.exe" -u %MYSQL_USER% -e "CREATE DATABASE IF NOT EXISTS %DB_NAME% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
IF !ERRORLEVEL! NEQ 0 (
    ECHO BLAD: Nie udalo sie utworzyc bazy danych.
    pause
    exit /b 1
)

ECHO Instalowanie zaleznosci...
IF NOT EXIST "vendor" composer install

ECHO Konfiguracja .env...
IF NOT EXIST ".env" (
    copy .env.example .env
    ECHO UWAGA: Skonfiguruj plik .env (DB_DATABASE=%DB_NAME%)
    start notepad .env
    pause
)

ECHO Generowanie klucza...
php artisan key:generate

ECHO Migracje i seedery...
php artisan migrate:fresh --seed
IF !ERRORLEVEL! NEQ 0 (
    ECHO BLAD: Problem z migracjami. Sprawdz .env
    pause
    exit /b 1
)

ECHO Linkowanie storage...
php artisan storage:link

ECHO Uruchamianie serwera...
start "Zoo Server" cmd /c "php artisan serve"

ECHO Uruchamianie Stripe webhook...
start "Stripe Webhook" cmd /c "stripe listen --forward-to http://localhost:8000/stripe/webhook"

ECHO Otwieranie w przegladarce...
timeout /t 3 /nobreak > nul
start http://localhost:8000

ECHO ===== Gotowe! =====
ECHO Serwer: http://localhost:8000
ECHO Sprawdz nowe okna konsoli.
pause
