# Repository Guidelines

## Project Structure & Module Organization
- Source: PHP app code in `app/` (domain, jobs, listeners), HTTP in `app/Http/`, views in `resources/views/`.
- Frontend: assets in `resources/` (Tailwind, JS), built via Vite to `public/`.
- Routing: `routes/web.php`, `routes/api.php`.
- Config & Env: `config/`, `.env` (copy from `.env.example`).
- Data: migrations/seeders in `database/`.
- Tests: `tests/Unit/` and `tests/Feature/`.
- Docs: `docs/` for project documentation.

## Build, Test, and Development Commands
- Install PHP deps: `composer install`
- Install JS deps: `npm install`
- Local dev (Laravel server, queue, logs, Vite): `composer dev`
- PHP server only: `php artisan serve`
- Frontend dev server: `npm run dev`
- Frontend build: `npm run build`
- Run tests: `composer test` (clears config, runs `artisan test`)
- DB setup (first run): `php artisan key:generate && php artisan migrate`

## Coding Style & Naming Conventions
- PHP: PSR-12 via Laravel Pint. Run formatter: `./vendor/bin/pint`.
- Indentation: 4 spaces (PHP), 2 spaces (JS/TS).
- Naming: Classes `PascalCase`, methods/vars `camelCase`, Blade components `kebab-case`, DB columns `snake_case`.
- Blade: place shared components in `resources/views/components/` and use `<x-component-name />`.

## Testing Guidelines
- Framework: Laravel Testbench + PHPUnit.
- Locations: unit tests in `tests/Unit`, feature tests in `tests/Feature`.
- Naming: `SomethingTest.php`; one assertion theme per test.
- Useful filters: `php artisan test --filter=ClassOrMethod`.
- Add/modify tests for all new features and bug fixes.

## Commit & Pull Request Guidelines
- Commits: prefer Conventional Commits (e.g., `feat:`, `fix:`, `refactor:`, `chore:`). Scope with area when helpful (e.g., `feat(auth): ...`).
- PRs: include concise description, linked issues (e.g., `Closes #123`), steps to reproduce/verify, and screenshots for UI changes.
- Keep PRs focused and small; update docs in `docs/` when behavior or APIs change.

## Security & Configuration Tips
- Never commit secrets. Use `.env`; keep `.env.example` updated.
- Validate inputs at controllers/form requests; prefer policies/gates for auth.
- Queues: long-running work should use jobs; run a worker during dev (`composer dev` includes `queue:listen`).
