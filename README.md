# Roll&Rock review and social operations

`tzwatch-a` is a cleaned source edition of an existing Laravel application. Roll&Rock is the display brand. This edition retains the actual application, controllers, Livewire components, views, migrations and existing tests. It is a source baseline for further engineering work, with runtime adaptation deferred.

## Existing workflows

- Connect Google, Facebook and Instagram accounts through the retained provider/OAuth code.
- Select connected businesses and locations, read Google reviews, prepare replies and view rating summaries.
- Browse Facebook pages and posts, view comments and submit replies through provider endpoints.
- Browse Instagram media and comments, with retained comment/reply handling.
- Translate review/comment content through the retained Google translation integration.
- Use the existing Laravel/Jetstream registration, sign-in, profile, password, browser-session and API-token screens.

These describe implemented source paths, not verified live integrations. Provider API versions, scopes, permissions and SDK compatibility require a separate runtime review.

## What this edition includes

Application code is in `app/`, server routes in `routes/`, Blade/Livewire UI in `resources/`, and schema migrations in `database/migrations/`. Database seeders provision no accounts. The user factory and authentication tests contain explicitly synthetic framework test fixtures; they are not production login credentials.

Client artwork, logos, photographs, media, environment files, populated databases, exports, installed dependencies, build outputs, caches and repository history are excluded. The visible brand is text only. Functional UTC/date configuration remains intact. OAuth IDs and credentials must be supplied locally; none are bundled. Default mail uses Laravel's non-delivering array transport with a blank sender address.

## Runtime prerequisites and limits

The retained dependency manifests require PHP 8.1 or newer, Composer, Laravel 10, Livewire 2, Jetstream 3, MySQL and the declared provider SDKs. Vite 4, Tailwind and Alpine are used for frontend assets. The lockfiles preserve the existing dependency resolution, except for the unused development exception-reporting package subtree removed in this edition. Existing exact-version and wildcard Composer constraints remain visible for later dependency maintenance.

This package has not been installed, built, migrated, started or tested against a database or a provider API. Composer/PHP support in a target coding workspace must be confirmed separately. It is not a verified offline application: layouts retain generic CDN scripts/fonts/styles, and operational workflows call Google/Meta services. Source cleanup and licensing alone do not establish program acceptance or runtime readiness.

The existing connected-account queries and several record lookups/deletions are not consistently scoped to the signed-in owner. Review `app/Http/Livewire/Tabs.php`, `ReviewPage.php`, `GooglePlacesSummary.php`, `FacebookPage.php`, `FacebookPosts.php` and `InstagramMedia.php` before any multiuser deployment. The retained integration code also needs authorization, OAuth-state, token-storage, error-display and external-content handling review. Do not connect live accounts before that work.

## Later local setup

Only after the runtime/security adaptation work, use a disposable local database and provider test applications. Copy `environment.example` to a local `.env`, choose local database settings and generate a fresh application key. Then install the declared Composer/npm dependencies, migrate the local schema and build assets using the normal Laravel workflow. No default account is created by seeding; registration is available in the existing source. Keep all generated keys, tokens, databases and `.env` files outside the submitted archive.

## Verification available now

`npm run check` uses only Node and the local PHP executable. It validates JSON manifests and lock consistency, lints PHP and JavaScript syntax, checks distribution membership and reports a conservative nonblank/noncomment source-line count. It does not load the Laravel application or contact services.

`npm test` invokes the retained PHPUnit/Laravel suite after a separate dependency and test-database setup. The existing tests primarily cover framework authentication, profile and API-token flows; they do not establish social-provider integration coverage. No PHPUnit, database, browser or live-provider test pass is claimed for this source edition.

The source-line total includes existing Laravel configuration, schema and Jetstream scaffolding, as well as application and view code. Tests, documentation, lockfiles, notices, published vendor views and the check script are excluded. It is not a count of handwritten business logic alone. `SOURCE_MANIFEST.json` records the current source baseline and verification scope.

## Licensing

Project source is distributed under MIT; see `LICENSE`. Existing third-party code and packages retain their own licenses and attribution. See `THIRD_PARTY_NOTICES.md` and the retained legal texts in `licenses/`. Provider services, trademarks and externally loaded assets are not relicensed by this repository.
