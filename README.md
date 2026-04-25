# EventFlow

EventFlow is a cross-platform event scheduling and time management platform. This repository now contains the initial Laravel 11 backend foundation for the MVP described in the product brief, along with local Docker services for PostgreSQL, Redis, Nginx, queue processing, and Reverb.

## Current Scope

- Laravel 11 API scaffold under `backend/`
- UUID-first EventFlow schema for users, events, event days, sessions, activities, facilitators, members, notifications, chat rooms, messages, and announcements
- Sanctum token authentication with working `register`, `login`, `logout`, `me`, and `fcm-token` endpoints
- Event CRUD foundation with `publish`, `go-live`, and `complete` state transitions
- Root `docker-compose.yml` for local infrastructure

## Run Locally

1. Start the containers:

```bash
docker compose up --build
```

2. Install backend dependencies inside the app container if needed:

```bash
docker compose exec app composer install
```

3. Generate the application key if your local `.env` was reset:

```bash
docker compose exec app php artisan key:generate
```

4. Run migrations:

```bash
docker compose exec app php artisan migrate
```

5. Run the test suite:

```bash
docker compose exec app php artisan test
```

The API is exposed at `http://localhost:8000/api/v1`.
