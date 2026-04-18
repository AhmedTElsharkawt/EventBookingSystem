# Event Booking System

## Setup
1. Clone repo: `git clone <repo>`
2. `composer install`
3. `cp .env.example .env`
4. `php artisan key:generate`
5. Set DB in .env
6. `php artisan migrate --seed`
7. `php artisan serve`
8. For queues: `php artisan queue:work`
9. Use Postman Collection which uploaded in public folder.

## Seeded Data
- 2 Admins (email: admin1@example.com, pass: 12345678)
- 3 Organizers
- 10 Customers
- 5 Events, 15 Tickets, 20 Bookings

## APIs
Use Bearer token for auth.

Postman Collection: [event-booking.postman_collection.json] (export from Postman with all endpoints, including auth, CRUD, etc.)

## Standards
Follows PSR-12, Laravel best practices.