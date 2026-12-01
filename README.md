# JWT Auth & Wallet API — Laravel

A Laravel REST API secured with **JWT authentication** and **role-based access control**. Each user has a wallet balance they can check and spend, and administrators can credit or debit any user's wallet.

## Features
- Register, log in, get the current user and log out with a JWT token
- Protected routes with the `auth:api` JWT guard
- Custom `CheckRole` middleware: admin-only routes return `403` for other users
- Wallet: check your balance and spend (minimum 10, refused if the balance is too low)
- Admin: credit or debit a user's wallet, with validation
- Consistent JSON responses with `data` and `message`

## API endpoints

### Authentication
| Method | URL | Access | Description |
|---|---|---|---|
| POST | `/api/auth/register` | Public | Create an account |
| POST | `/api/auth/login` | Public | Log in and receive a JWT |
| GET | `/api/auth/me` | Logged in | Current user |
| POST | `/api/auth/logout` | Logged in | Invalidate the token |

### Wallet
| Method | URL | Access | Description |
|---|---|---|---|
| GET | `/api/wallet` | Logged in | Get your balance |
| POST | `/api/wallet/spend` | Logged in | Spend an amount (`montant`, min 10) |
| POST | `/api/admin/wallet/{user}/credit` | Admin | Add to a user's balance |
| POST | `/api/admin/wallet/{user}/debit` | Admin | Remove from a user's balance |

Protected routes need the header `Authorization: Bearer <token>`.

## Files in this repository
This repository contains the key files of the exercise, to place in a Laravel project:

| File | Goes in |
|---|---|
| `AuthController.php`, `WalletController.php`, `AdminWalletController.php`, `Controller.php` | `app/Http/Controllers/` |
| `CheckRole.php` | `app/Http/Middleware/` |
| `User.php` | `app/Models/` |
| `0001_01_01_000000_create_users_table.php` | `database/migrations/` |
| `api.php` | `routes/` |
| `app.php` | `bootstrap/` (registers the `checkrole` middleware) |
| `auth.php` | `config/` (JWT `api` guard) |

## Tech stack
- Laravel, PHP
- JWT authentication (`jwt` guard driver)
- MySQL

## Author
**Ahmed Ahrabar** — [@ahmedahrabar-hub](https://github.com/ahmedahrabar-hub)
