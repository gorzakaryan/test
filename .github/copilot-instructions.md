Repository overview for GitHub Copilot sessions

Purpose

This file tells Copilot/assistant sessions how to build, test, lint, and reason about this repository so suggestions are accurate and context-aware.

Quick commands (run from repo root)

- Setup (fresh): composer run-script setup  # runs composer install, copy .env, artisan key:generate, migrate, npm install, npm run build
- Install PHP deps: composer install
- Install JS deps: npm install
- Build frontend: npm run build
- Dev (local dev runner): composer run dev
- Run full test suite: composer run test  # runs: php artisan config:clear && php artisan test
- Run PHPUnit directly: ./vendor/bin/phpunit
- Run a single test class: php artisan test tests/Feature/SomeTest.php
- Run a single test method: php artisan test --filter "methodName" OR ./vendor/bin/phpunit --filter methodName tests/Feature/SomeTest.php
- Lint / format: ./vendor/bin/pint  (Laravel Pint is in require-dev)

Notes about running a single test

- Use php artisan test --filter "ClassName::testMethod" or --filter "methodName" as needed.
- Alternatively run vendor/bin/phpunit with --filter and the path to the test file.

Test environment

- phpunit.xml (root) configures tests. By default it is set to use PostgreSQL:
  DB_CONNECTION=pgsql
  DB_DATABASE=unit_test
  DB_USERNAME=postgres
  DB_PASSWORD=moconik

- There are commented lines that show an in-memory SQLite option. To run tests without Postgres, either:
  - Un-comment the SQLite lines in phpunit.xml, or
  - Override env variables in CI or on the command line when running tests.

High-level architecture (big picture)

- Framework: Laravel 12 (composer.json: laravel/framework ^12.0).
- Backend: Standard Laravel MVC structure (app/ contains models, controllers, services). Routes in routes/{web.php,api.php,console.php}.
- Auth / API: laravel/sanctum is present — APIs likely use token/session-based auth when applicable.
- Frontend tooling: Vite + Tailwind (package.json, vite config). Frontend assets live in resources/ and built with npm run build.
- DB & tests: migrations & factories under database/; tests split into tests/Unit and tests/Feature. phpunit.xml defines environment variables for tests.
- Dev tooling: dev dependencies include laravel/pint (formatting), laravel/pail, laravel/boost, and sail (containers). Composer scripts include setup, dev, and test flows.

Key conventions and repo-specific patterns

- PSR-4 autoloading: App\\ maps to app/; tests use Tests\\ namespace (see composer.json autoload-dev).
- Tests:
  - Unit tests live in tests/Unit
  - Feature tests live in tests/Feature
  - Use factories in database/factories and seeders in database/seeders
- Scripts: prefer composer run-script <name> when a script exists (setup, dev, test). Those wrap multiple commands and ensure consistent behavior across environments.
- Formatting: use vendor/bin/pint for PHP formatting. No npm eslint config present; rely on Vite/Tailwind for frontend build.
- DB for CI: phpunit.xml assumes Postgres. If CI doesn't provide Postgres, switch to SQLite in-memory in phpunit.xml or via environment override.

AI assistant config files found

- No CLAUDE.md, AGENTS.md, .cursorrules, .windsurfrules, .clinerules, CONVENTIONS.md, or other known assistant config files were found at repo root.

Where to look in future sessions

- Main entry points: routes/*.php, app/Http/Controllers, app/Models, resources/views or resources/js for frontend behavior.
- Tests: tests/Feature for end-to-end flows; tests/Unit for isolated logic.
- Composer scripts and phpunit.xml for run/build/test conventions.

If you (the user) want further customization for Copilot behavior (preferred shortcuts, exclusions, or areas to prioritize), mention specific files or workflows and they can be added.

-- End of copilot-instructions.md
