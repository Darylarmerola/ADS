# Laravel 12 E-Wallet (starter application)

A beginner-friendly demonstration wallet. It simulates deposits and withdrawals; it does **not** move real money.

## Requirements
- PHP 8.2+, Composer, MySQL, Node.js/npm
- A fresh Laravel 12 application

## Installation
1. Create a fresh project: `composer create-project laravel/laravel ewallet "^12.0"`
2. Copy the contents of this folder into the matching locations in your fresh project. Merge files if prompted. The supplied `routes/web.php` is intended to replace the default web routes.
3. Configure `.env` with your MySQL database details and set `APP_URL`.
4. Install QR generation: `composer require simplesoftwareio/simple-qrcode`
5. Run: `php artisan migrate:fresh --seed`
6. Start: `php artisan serve`
7. Open `http://127.0.0.1:8000`.

Admin demo accounts:
- Username: `Daryl` / Password: `Armerola`
- Username: `Aeron` / Password: `Sumayod`

The seeder creates 100 additional demo users (and their wallets/transactions), plus the two admins. `migrate:fresh --seed` deletes existing tables/data, so back up any important database first. For an existing project, use `php artisan migrate --seed` instead, after checking the migrations.

## QR payment
The QR contains an internal user reference, not a bank credential. Camera scanning uses the browser camera and therefore normally requires HTTPS (except localhost). QR image upload is also supported. A scanned/uploaded QR only fills the recipient; the user must enter and confirm an amount.

## Important security notes
This is a learning/demo project, not production-ready financial software. Deposits/withdrawals are simulated. Before real use, add payment gateway integration, KYC/AML controls as applicable, rate limiting, audit logging, fraud monitoring, stronger admin authorization, automated tests, and a professional security review. Never use the sample admin passwords on a public server.
