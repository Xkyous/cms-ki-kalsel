# Copilot instructions for this repository

Short, actionable guidance for AI coding agents working on this Laravel 10 project.

1. Project overview
- Framework: Laravel 10 (PHP 8.1). See [composer.json](composer.json).
- Frontend: Blade views under resources/views (frontend views live in resources/views/frontend).
- Auth: Laravel Breeze scaffolding — check [routes/web.php](routes/web.php) and auth controllers in [app/Http/Controllers/Auth](app/Http/Controllers/Auth).

2. Where to look first (high-value files)
- Routing & public entrypoints: [routes/web.php](routes/web.php) — frontend pages are handled by `HalamanController`.
- Front controller: [app/Http/Controllers/HalamanController.php](app/Http/Controllers/HalamanController.php) — implements page rendering, search, and many list endpoints (note use of `withQueryString()` on paginated lists).
- Admin resource controllers: [app/Http/Controllers](app/Http/Controllers) (PageController, DocumentController, AgendaController, CommissionerController, NewsController, GalleryController).
- Models: [app/Models/Page.php](app/Models/Page.php), [app/Models/News.php](app/Models/News.php), [app/Models/Document.php](app/Models/Document.php), [app/Models/Agenda.php](app/Models/Agenda.php).
- Asset build: [package.json](package.json) and [vite.config.js](vite.config.js) (use `npm run dev` / `npm run build`).

3. Common patterns & conventions in this repo
- Dynamic CMS pages: a slug route exists at the bottom of [routes/web.php](routes/web.php) that maps many pages to `HalamanController::showPage` / `renderDinamis`. Prefer using `Page` model when content is static, but some 'profil' pages fetch `Commissioner` data directly (see `profilKomisioner`).
- Admin uses resource controllers under `/admin` and middleware `auth, verified` (see [routes/web.php](routes/web.php)). CRUD follows conventional Laravel `Route::resource` structure.
- Pagination: controllers use `->paginate(...)` and often append `->withQueryString()` — preserve this behavior when modifying list endpoints so filters persist across pages.
- File/image uploads: endpoint `POST /admin/upload-image` handled by [app/Http/Controllers/ImageUploadController.php](app/Http/Controllers/ImageUploadController.php) — check storage path and validation when changing uploads.
- Exports: `AgendaController` contains PDF/Excel export routes (`agendas-export/pdf`, `agendas-export/excel`) — follow existing export helpers in [app/Exports] if adding new exports.

4. Build / run / test (commands)
- Install dependencies:
  - PHP: `composer install`
  - Node: `npm install`
- Local env copy: on Windows/Laragon run `copy .env.example .env` (or `cp .env.example .env` in Unix). Then `php artisan key:generate`.
- Run app: `php artisan serve` (or use Laragon) and `npm run dev` to start Vite dev server.
- Build assets: `npm run build`.
- Tests: `php artisan test` or `vendor/bin/phpunit` (phpunit config in [phpunit.xml](phpunit.xml)).

5. Integration and external dependencies
- Third-party packages: check [composer.json](composer.json) and [package.json](package.json). Notable packages: `laravel/sanctum` (API/auth), `maatwebsite/excel` (Excel exports), `barryvdh/laravel-dompdf` (PDF exports), CKEditor front-end.
- If adding background jobs or queueing, default `QUEUE_CONNECTION` is `sync` in tests — check env and queue config in [config/queue.php].

6. Code-style and tools
- Laravel Pint is included in dev dependencies — run `./vendor/bin/pint` or integrate with editor formatters.

7. Examples and quick recipes
- Add a new admin CRUD resource: create controller with `php artisan make:controller Admin/MyThingController --resource`, register `Route::resource('mythings', MyThingController::class);` inside the `/admin` middleware group in [routes/web.php](routes/web.php).
- Add a frontend CMS page: create a `Page` row with `slug` and content; the existing catch-all `/{slug}` route will render it via `HalamanController::showPage`.
- Preserve query filters on pagination: copy pattern `->paginate(5)->withQueryString();` from HalamanController when implementing new filters.

8. What not to change lightly
- The catch-all slug route at the end of [routes/web.php](routes/web.php). Reordering or removing it can break many frontend pages.
- Authentication scaffolding and Breeze routes — avoid changing auth middleware unless updating all references.

9. Where to look when confused
- Start at [routes/web.php](routes/web.php), then open [app/Http/Controllers/HalamanController.php](app/Http/Controllers/HalamanController.php) and relevant model in [app/Models].

Please review and tell me any gaps or additional project-specific practices to include. I'll iterate on this file as needed.
