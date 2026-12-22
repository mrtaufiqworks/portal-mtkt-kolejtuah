# QA Report — MTKT Fasa 2

Status: **Project generated and static/template checks passed; MySQL end-to-end tests pending in XAMPP.**

## Checks performed during build

1. `php -l` on all **30 PHP files** — passed, no syntax errors.
2. `node --check assets/js/main.js` — passed.
3. Compare every PHP SVG `icon()` call to IDs in `assets/img/icons.svg` — all calls found in sprite.
4. Web server smoke test using a **temporary non-deliverable data stub** (to test page templates without MySQL):
   - 7 main public pages — HTTP 200 with zero published content.
   - Unavailable program/news slug — HTTP 404.
   - 7 main pages plus two detail pages — HTTP 200 with populated stub data.
   - Admin login GET — HTTP 200 with populated stub data.
   - No `Fatal error`, PHP Warning or Notice found in returned HTML under `display_errors=1`.
5. The browser screenshot attempt in the sandbox did not finish, so visual responsive behavior must be checked on actual devices/browser DevTools.

## Environment limitation

The development container includes PHP 8.4 but **does not include the `pdo_mysql` extension or a MySQL server**. Consequently the SQL import, actual PDO authentication, and live CRUD could not be executed here. The package includes `tools/check-install.php` and `tools/db-smoke-test.php` to validate these flows on your real XAMPP installation.

## XAMPP acceptance criteria

After import and CLI admin creation, run:

```bat
C:\xampp\php\php.exe tools\check-install.php
C:\xampp\php\php.exe tools\db-smoke-test.php
```

Then follow the exact manual tests in README §8: login, admin create/edit/draft/publish/delete, direct DB visibility, gallery upload and responsive screens. Do not deploy publicly until these tests pass.
