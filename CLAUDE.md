# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

TODO application built with Symfony 7.1 (REST API) + KnockoutJS 3.5 (single HTML frontend) + MySQL 8.0 + Docker (PHP-FPM + Nginx).

## Development Commands

All commands run from the repository root via Docker Compose.

```bash
# Start containers
docker compose up -d

# Install dependencies (first time or after composer.json changes)
docker compose exec php composer install

# Run database migrations
docker compose exec php bin/console doctrine:migrations:migrate --no-interaction

# Run all tests
docker compose exec php vendor/bin/phpunit

# Run a specific test suite
docker compose exec php vendor/bin/phpunit --testsuite Unit
docker compose exec php vendor/bin/phpunit --testsuite Functional

# Run a single test file
docker compose exec php vendor/bin/phpunit tests/Unit/Entity/TodoTest.php

# Clear Symfony cache
docker compose exec php bin/console cache:clear

# Generate a new migration after entity changes
docker compose exec php bin/console doctrine:migrations:diff
```

Application runs at `http://localhost:8080`. MySQL is exposed on port `3307` (not 3306, to avoid local conflicts).

## Architecture

```
docker-compose.yml        ← root-level orchestration (PHP-FPM + Nginx + MySQL)
docker/php/               ← PHP-FPM Dockerfile
docker/nginx/             ← Nginx config
app/                      ← Symfony application root (mounted to /var/www/html)
  src/
    Controller/           ← Single controller: TodoController (REST API at /api)
    Entity/               ← Doctrine ORM entities (Todo)
    Repository/           ← Repository pattern (TodoRepository)
    DTO/                  ← Input DTOs with Symfony Validator constraints (TodoRequest)
    DataFixtures/         ← AppFixtures for seeding test data
  migrations/             ← Doctrine migration files
  public/
    index.html            ← Entire frontend (KnockoutJS SPA, no build step)
    knockout.min.js       ← KnockoutJS bundled locally
  tests/
    Unit/                 ← Entity and DTO unit tests (no DB)
    Functional/           ← Controller HTTP tests using WebTestCase (requires DB)
```

### Key Design Decisions

**Request flow**: HTTP → Nginx → PHP-FPM → Symfony → `TodoController` → `TodoRepository` → MySQL

**API response envelope**: All endpoints return `{ success, data, error }`. Errors include `{ message, code }`. 204 responses have no body.

**Entity immutability**: `Todo` uses `withTitle()`, `withCompleted()`, and `toggleCompleted()` (returns `static`) rather than direct mutation. `updatedAt` is updated on these calls and via `#[ORM\PreUpdate]` lifecycle callback.

**Validation**: Input arrives as JSON, deserialized into `TodoRequest` DTO, validated with Symfony Validator before touching the entity layer.

**Frontend**: Pure KnockoutJS with observables — no build pipeline, no npm. `public/index.html` contains all HTML, CSS, and JS inline. The ViewModel calls `/api/*` endpoints directly via `fetch`.

### Test Architecture

- **Unit tests** (`tests/Unit/`): No framework boot, no DB. Test entity logic and DTO validation in isolation.
- **Functional tests** (`tests/Functional/`): Use `WebTestCase` which boots the full Symfony kernel. Require the test database to be running and migrated.

The `phpunit.xml.dist` defines three suites: `Unit`, `Integration` (directory not yet created), and `Functional`.
