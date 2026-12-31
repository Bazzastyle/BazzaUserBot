[← README](../../README.en.md) · [🇮🇹 Italiano](../testing.md) · 🇬🇧 English

# Tests, quality and security

## Tests and quality

```bash
composer install
vendor/bin/phpunit          # or: composer test
composer analyse            # PHPStan level 8
composer test:coverage      # phpunit + build/clover.xml
composer check-coverage     # threshold check (in CI: 100%)
composer check-tl           # alignment of src/Tl with the installed MadelineProto
composer mutation           # mutation testing (Infection)
```

- **100% line coverage in CI**. Only the lines that open a real Telegram session (`run()`, `login()`) and an unreachable I/O error branch of `file()` are left out, marked with `@codeCoverageIgnore` and a comment.
- **Mutation testing.** [Infection](https://infection.github.io/) changes the code in small ways (flips a condition, drops a call…) and checks that at least one test notices: a surviving mutant points at code the tests run but do not verify. Run it with `composer mutation` (needs Infection installed as a tool, PHP 8.3+, and a coverage driver: pcov or Xdebug). Generated code in `src/Tl/` is excluded: `composer check-tl` guards it. The `mutation.yml` workflow runs every Monday and on demand, fails under 98% MSI and, if the `STRYKER_DASHBOARD_API_KEY` secret exists, publishes the report to the Stryker dashboard. Some surviving mutants are harmless (equivalent): they are not chased at all costs.
- The suite covers `Update` (every native event type), `Context`, `UserBot`, `EventBridge`, `Env`, `Config`, `AdminList`, `Connection`, `DriverDetector`, `FileLogger`/`LogSupport`, the Router (prefix order, repeated prefixes, middleware) and the TL part (`TlTest`).
- CI on GitHub Actions (actions pinned to SHAs): tests on PHP 8.2–8.5, PHPStan level 8, coverage check, `check-tl`.

## Security checklist

- **Always** register `OwnerOnlyMiddleware($bot->admins)`.
- Keep `ADMINS` as short as possible: every ID can command your account.
- Session (`var/session.madeline*`) and `.env` out of the webroot and out of version control, restrictive permissions.
- Never log the content of private messages or secrets in your handlers.
- Respect Telegram's limits and Terms: aggressive automation ⇒ ban risk.
- Never write the `API_HASH` or the login code to logs.
