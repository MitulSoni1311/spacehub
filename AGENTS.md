# SpaceHub Repository Instructions

## Project goal
Build the SpaceHub room booking take-home assignment. `MASTER_IMPLEMENTATION_BRIEF.md` is the implementation specification. The original employer assignment takes precedence if a conflict exists.

## Required stack
- Laravel (latest stable compatible with selected PHP runtime; lock exact versions)
- Blade + Tailwind CSS + Alpine.js or vanilla JS
- MySQL 8
- Pest, Laravel Pint, Larastan/PHPStan
- Docker Compose
- Pre-commit hooks

No separate React frontend or Node backend.

## General rules
1. Read the master brief and relevant skills before implementing.
2. Keep the solution small, clear, testable, and explainable.
3. Controllers coordinate HTTP; services own booking business rules; Form Requests validate input.
4. Validate on the server. Client-side validation is only a usability enhancement.
5. Use named routes, Eloquent relationships, route model binding, and dependency injection.
6. Use database transactions and lock the room row before checking/inserting a booking to reduce concurrent double-booking risk.
7. Use half-open interval overlap logic: `existing.start_time < requested.end_time && existing.end_time > requested.start_time`.
8. Only confirmed bookings block a slot. Cancelled bookings do not.
9. Never silently swallow exceptions or fabricate successful test/build output.
10. Do not add optional bonus features until mandatory requirements and tests pass.
11. Do not commit `.env`, secrets, credentials, dumps, `vendor`, or `node_modules`.
12. Make meaningful incremental commits; never squash the entire assignment into one commit.
13. Keep README honest about assumptions, limitations, and AI assistance.

## Commands
Use the actual scripts/package commands configured in this repository. Expected checks include:
- `php artisan test`
- `./vendor/bin/pint --test`
- configured Larastan/PHPStan command
- `pre-commit run --all-files`
- `docker compose up` and a browser/HTTP smoke test

## Before finishing
Check the definition of done in `MASTER_IMPLEMENTATION_BRIEF.md`. Report only checks that were actually run and their actual results.
