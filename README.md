# Meza

Client benefits enrollment portal — Laravel backend for the MEZA portal.

## Overview

Multi-role application (Admin, Client, Employee) for managing benefit plans, client assignments, employee enrollment, and exports.

## Setup

- PHP 8.1+, Composer
- Copy `.env.example` to `.env`, configure database and mail
- `composer install`
- `php artisan key:generate`
- `php artisan migrate`
- `php artisan db:seed` (optional — seeds benefit categories, coverage tiers, sample plans)

## Roles

- **Admin:** Plans, categories, coverage tiers, clients, employees, enrollments, exports, audit logs
- **Client:** Assigned plans, employees, form status
- **Employee:** Profile, benefit enrollment form

## License

Proprietary.
