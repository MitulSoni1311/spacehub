# SpaceHub – Room Booking App
## AI Implementation Brief & Acceptance Specification

**Purpose:** This document is the single source of truth for building the SpaceHub take-home assignment. Follow the requirements in this brief and the original employer assignment. If anything conflicts, the original employer assignment takes priority.

**Target delivery:** Public Git repository, Docker Compose startup, meaningful commit history, and a clear README.

---

## 1. Build objective

Build a small, polished, maintainable internal web application for a co-working space receptionist to manage six meeting rooms and prevent double bookings.

The employer explicitly prefers a smaller, well-built solution over a larger, less polished one. Target approximately **8–10 hours of implementation effort**. Do not add features that put required functionality, tests, Docker reliability, or documentation at risk.

## 2. Recommended technology

Use one Laravel application for both UI and backend. Do not introduce a separate React or Node.js frontend unless there is a compelling, documented reason.

| Layer | Choice |
|---|---|
| Backend and routing | Latest stable Laravel release compatible with the selected PHP image; lock exact versions in Composer |
| UI | Laravel Blade |
| Styling | Tailwind CSS |
| Small interactions | Alpine.js or vanilla JavaScript |
| Database | MySQL 8 |
| Automated tests | Pest PHP (Laravel-compatible version) |
| Formatter | Laravel Pint |
| Static analysis | Larastan / PHPStan, with a practical baseline/configuration |
| Git hooks | pre-commit framework or a simple documented Git hook; hooks must run real checks |
| Containers | Docker + Docker Compose |
| CI (optional) | GitHub Actions |

**Version rule:** Before installing packages, check the current project/runtime compatibility and select mutually compatible stable versions. Commit `composer.lock` and the frontend lockfile. Do not blindly copy version numbers from this document.

## 3. Required scope

### 3.1 Rooms
- Display rooms with name, capacity, and floor.
- Seed at least five rooms; seed six sensible demo rooms.
- Room data should be stored in the database, not hard-coded in the UI.
- A room detail page is optional; a clean room listing is sufficient.

Suggested seed data:

| Room | Capacity | Floor |
|---|---:|---:|
| Conference Room A | 10 | 1 |
| Meeting Room B | 6 | 1 |
| Meeting Room C | 8 | 2 |
| Board Room | 12 | 2 |
| Focus Room | 4 | 3 |
| Training Room | 15 | 3 |

### 3.2 Create a booking
A booking must capture:
- Room
- Meeting title
- Booked-by name
- Start date/time
- End date/time

A number-of-attendees field is useful for the availability feature. If included, validate it as a positive integer and use it when searching for sufficiently large rooms. Do not make it a required field for booking creation unless the UI and README clearly explain the decision.

### 3.3 Prevent double bookings
Reject overlapping bookings for the same room. Bookings for different rooms may overlap.

Use **half-open time intervals**: `[start_time, end_time)`. This means:
- Existing 10:00–11:00 and requested 11:00–12:00: allowed.
- Existing 10:00–11:00 and requested 10:30–11:30: rejected.
- Existing 10:00–12:00 and requested 11:00–11:30: rejected.
- Existing 10:00–11:00 and requested 09:00–10:00: allowed.

Equivalent overlap predicate:

```sql
existing.start_time < requested_end
AND existing.end_time > requested_start
```

Only active/confirmed bookings block a slot. Cancelled bookings must not block a new booking.

**Concurrency requirement:** Do not rely only on a pre-insert overlap query. Perform the conflict check and insert inside a database transaction, locking the selected room row (`SELECT ... FOR UPDATE` / Eloquent `lockForUpdate`) so concurrent requests for the same room are serialized. Re-check overlap after acquiring the lock. Explain the approach in code comments or README. Handle database exceptions gracefully.

### 3.4 Validation
Enforce on the server, not only in JavaScript:
- End time must be after start time.
- Start time cannot be in the past.
- Maximum booking duration is four hours.
- Booking must be wholly within operating hours, 08:00–20:00.
- A booking cannot cross into a different calendar day unless the employer clarifies otherwise. Treat same-day bookings as the default assumption and document it.
- Selected room must exist.
- Required text fields must be trimmed and have sensible maximum lengths.
- Return clear field-level validation messages.

Use one configurable application timezone. Do not assume the employer's timezone. Set a documented default and make it configurable through Laravel's timezone configuration / environment. Interpret the 08:00–20:00 operating window in that configured timezone.

### 3.5 View bookings
- Provide a day view grouped by room.
- Provide a date filter.
- Provide a room filter.
- Show booking title, booked-by name, and start/end times.
- Make empty states and filter reset behavior clear.
- A simple room-column timeline or grouped room list is acceptable; a complex drag-and-drop calendar is not required.

### 3.6 Cancel a booking
- Allow staff to cancel an existing booking.
- Prefer soft cancellation using a `status` field (`confirmed`, `cancelled`) rather than deleting the record.
- Cancelled bookings should remain visible in history if practical, but must not block availability.
- Ask for confirmation before cancelling.

### 3.7 Persistence
- Use MySQL 8 in Docker.
- Use a named Docker volume so data survives container restarts and `docker compose down` (unless `-v` is used).
- Migrations and seeders must run automatically on first startup or through an entrypoint that is part of the Compose startup path.
- `docker compose up --build` must be reliable on a clean checkout. The employer's required command `docker compose up` must also work after the documented initial build behavior; ideally the image is built automatically by Compose.

## 4. Should-have scope

### 4.1 Find available rooms
Implement if the mandatory requirements and tests are complete:
- Inputs: date, start time, end time, number of people.
- Return rooms whose capacity is at least the requested number and which have no active overlapping booking in that time range.
- Apply the same time validations as booking creation.
- Clearly distinguish “no rooms available” from invalid input.

### 4.2 Error messages
- UI: show validation errors beside fields and a clear summary/toast/alert for booking conflicts.
- Backend: return suitable HTTP status codes and structured JSON errors for any JSON endpoints.
- If the app is server-rendered only, use Laravel's standard validation redirect/session error behavior; do not create an unnecessary API layer just to claim API support.

### 4.3 Automated tests
Tests are strongly expected. Prioritize:
1. Adjacent bookings are allowed.
2. Partial overlap is rejected.
3. Booking fully inside an existing booking is rejected.
4. Booking containing an existing booking is rejected.
5. Different rooms can have overlapping bookings.
6. Cancelled bookings do not block a slot.
7. End must be after start.
8. Past booking is rejected.
9. Duration greater than four hours is rejected.
10. Before 08:00 / after 20:00 / crossing operating boundary is rejected.
11. Available-room search respects capacity and conflicts.
12. Concurrent booking protection is implemented as far as practical to test in the chosen database.

## 5. Optional bonus features

Do **not** start these until every required and should-have item is complete:
- Recurring bookings (e.g. weekly for four weeks).
- Staff/admin roles or login.
- Room utilization statistics.
- GitHub Actions CI.

Recommended choice under the time budget: **skip bonus features** unless the core app is already complete and polished. A simple login is not necessary for the stated internal prototype unless time remains.

## 6. Suggested UI pages

1. **Dashboard**
   - Summary cards: total rooms, today's bookings, available rooms now (only if calculated correctly), upcoming bookings.
   - A compact list of today's upcoming bookings.
2. **Rooms**
   - Responsive cards/table showing room name, capacity, and floor.
3. **Bookings / Day view**
   - Date and room filters.
   - Group bookings by room, ordered by start time.
   - Show confirmed/cancelled status.
4. **Create booking**
   - Room, title, booked-by, start, end, optional attendee count.
   - Inline validation errors.
5. **Find available rooms**
   - Date, start, end, people count.
   - Show matching room capacity and floor.

Use a restrained, professional admin style. Ensure responsive behavior, readable contrast, consistent spacing, accessible labels, and useful empty/loading/error states. Avoid spending excessive time on animations or decorative effects.

## 7. Suggested architecture

Keep the application simple and Laravel-native:

- `Room` model: room attributes and relationship to bookings.
- `Booking` model: room relationship, status constants/enum if appropriate, scopes for active/date filtering.
- `BookingController`: HTTP orchestration only.
- `StoreBookingRequest`: request validation.
- `BookingService`: booking creation, overlap check, transaction and room lock, cancellation, availability search.
- `DashboardController`: dashboard data.
- Blade views grouped by feature (`rooms`, `bookings`, `dashboard`) and a shared layout.
- Database seeders for six rooms and a few optional demo bookings.
- Use named routes and route model binding where appropriate.

Do not over-engineer with repositories, microservices, event buses, queues, or a separate frontend. Add abstractions only where they improve clarity or testability.

## 8. Docker and one-command startup

Compose should define:
- `app`: PHP + web server (or a suitable Laravel application server).
- `db`: MySQL 8 with health check and persistent named volume.

Requirements:
- `docker compose up` starts the full app.
- App waits for database health before running migrations/seeders.
- Startup script is idempotent and does not duplicate seed data.
- Expose the web app on a documented local port (recommended `http://localhost:8000`).
- Include `.env.example`; do not commit real secrets.
- Provide sensible local defaults for Docker.
- Use a non-root runtime user where practical.
- Add `.dockerignore`.
- Do not require the reviewer to install PHP, Composer, Node, or MySQL locally.
- Do not claim success until the app has actually been started and smoke-tested.

## 9. Code quality and Git hygiene

Configure and verify:
- Laravel Pint for formatting.
- Pest for automated tests.
- Larastan/PHPStan for static analysis, with documented command and any justified baseline.
- Pre-commit hooks to run at least formatting check and relevant fast tests/static checks.
- `.editorconfig`.
- `.gitignore` and `.dockerignore`.

Suggested scripts/commands should be documented in README, e.g.:
- `./vendor/bin/pint --test`
- `php artisan test`
- `./vendor/bin/phpstan analyse` (or the selected Larastan command)
- `pre-commit run --all-files`

Git:
- Make small, meaningful commits as features are completed.
- Do not squash everything into one commit.
- Never commit `.env`, credentials, database dumps, vendor, node_modules, or generated secrets.

## 10. README acceptance checklist

README must include:
- What SpaceHub does.
- Features implemented (clearly separate required, should-have, and optional).
- Exact one-command startup instructions.
- Local URL and any demo credentials (only if authentication is implemented).
- Technology choices and why Laravel Blade was selected.
- Architecture overview.
- Database/migration/seed behavior.
- Booking overlap rule and concurrency strategy.
- Assumptions and trade-offs (timezone, same-day bookings, cancellation, no authentication if omitted).
- Tests and quality-check commands.
- Docker troubleshooting / reset instructions.
- Future improvements.
- AI tools used and what they were used for; disclose honestly.
- Known limitations.

## 11. Definition of done

Do not call the project complete until all applicable items are true:

- [ ] Six rooms are seeded and visible.
- [ ] A booking can be created with all required fields.
- [ ] Same-room overlapping bookings are rejected.
- [ ] Back-to-back bookings are accepted.
- [ ] Different-room overlapping bookings are accepted.
- [ ] Cancelled bookings do not block slots.
- [ ] All validation rules are enforced server-side.
- [ ] Day view, date filter, and room filter work.
- [ ] Booking cancellation works.
- [ ] Data persists after container restart.
- [ ] Available-room search works (should-have).
- [ ] Clear UI errors are displayed.
- [ ] Automated booking-rule tests pass.
- [ ] `docker compose up` starts the application from a clean checkout.
- [ ] Pint, static analysis, and pre-commit checks are configured and verified.
- [ ] README is complete and accurate.
- [ ] Git history contains meaningful commits.
- [ ] Public repository contains no secrets.
- [ ] Final smoke test completed.

## 12. Working method for the AI coding agent

1. Inspect the repository and original assignment before changing files.
2. Read `AGENTS.md` and the relevant skills.
3. First produce a short implementation plan and identify assumptions.
4. Build in small vertical slices; run relevant tests after each slice.
5. Do not generate the whole application in one giant, unreviewed change.
6. Do not invent requirements. If a decision is needed, use the assumptions in this brief and document it.
7. Keep the solution within the time budget. Prioritize correctness, tests, Docker, and clarity over bonuses.
8. After implementation, run the complete quality suite and Docker smoke test.
9. Report what is implemented, exact commands run, test results, and any remaining limitations.
10. The developer must be able to explain every line of code and every design decision in a 30-minute review. Prefer straightforward code and add concise comments for non-obvious logic.
