🇮🇹 [Italiano](CHANGELOG.md) · 🇬🇧 English

# Changelog

Format based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/); versions follow the policy described in
[VERSIONING.en.md](VERSIONING.en.md).

## [Unreleased]

## [1.5.1] - 2026-12-31

### Added
- Documentation website (`site/`, Italian and English) published to GitHub Pages by the `pages.yml` workflow, which first checks that `docs/` matches the site texts (`python3 site/to-docs.py`) and that internal links resolve. `site/` is not part of the package distributed by Composer.
- Detailed documentation in Italian (`docs/`) and English (`docs/en/`): installation and first run, configuration, routing and events, typed MTProto API, running continuously with systemd, class reference, tests and security. A "Documentation" section in the README. No code changes.

## [1.5.0] - 2026-12-30

### Added
- `UserBot::run()` ends cleanly (exit status 0, a line in the log) when the process receives SIGINT, SIGTERM or SIGQUIT, for instance on `systemctl stop`: it used to end with a fatal `SignalException` and `status=1/FAILURE`. Any other error is rethrown.
- `regenerate-tl.yml` workflow: every Monday it checks whether `src/Tl` still matches the newest MadelineProto the constraint allows; if the code changed it regenerates `src/Tl` with the descriptions, raises the `danog/madelineproto` constraint, updates the layer and the counts in the READMEs (`tools/update-tl-readme.php`), runs the tests and PHPStan and opens a pull request (a draft if anything fails). Still manual: review, CHANGELOG, merge and tag.

### Changed
- Coverage at 100% (lines): CI now requires 100% instead of 95%. Only the lines that open a real Telegram session (`run()`, `login()`) and an unreachable I/O error branch of `file()` are left out, marked with `@codeCoverageIgnore` and a comment.
- Mutation score at 100% on covered code (CI floor 98%). Equivalent mutants, the ones that do not change behaviour, are marked in the code with `@infection-ignore-all` and the reason; the others are killed by new tests (prefix order, repeated prefixes, the `null` SQL parameter type, `DB_*` settings, trailing slash of the base folder).
- `AdminList` keeps ids as a list of unique integers (behaviour unchanged) and `fromConfig()` leaves spaces and empty items to the constructor.

## [1.4.3] - 2026-12-30

### Added
- `release.yml` workflow: on every `X.Y.Z` tag it publishes the GitHub Release with the notes taken from `CHANGELOG.en.md` and `CHANGELOG.md` (it fails without publishing anything if the version has no section). It exists for "Immutable releases", which protect Releases and not bare tags.

### Changed
- `tools/generate-tl.php` reorganised: the long script is now a small entry point plus five files in `tools/tl/` (schema, docs, names, constructors, methods) made of short functions. The generated code is byte-for-byte identical (checked on all 2567 files, descriptions included).
- `.qlty/qlty.toml`: the "too many parameters" rule is ignored only for `UserBot`'s public constructor, which cannot change without breaking the API.

## [1.4.2] - 2026-12-30

### Added
- CI uploads coverage to Codecov and Qlty (secrets `CODECOV_TOKEN` and `QLTY_COVERAGE_TOKEN`) and keeps `clover.xml` as an artifact.
- `.qlty/qlty.toml`: excludes generated code (`src/Tl/`) from Qlty's analysis.
- README badges (CI, coverage, Qlty, Stryker, Plumb, PHPStan, Packagist, MadelineProto).

## [1.4.1] - 2026-12-30

### Added
- Mutation testing with Infection (`infection.json5`, `composer mutation`) and a `mutation.yml` workflow (every Monday and on demand, 92% MSI floor, optional report to the Stryker dashboard). Current measurement: 95% MSI on covered code.
- 26 new tests, written for the surviving mutants: admin whitelist, `OwnerOnlyMiddleware`, quotes and missing files in `.env`, log line format and rotated file prefixes, folder permissions, middleware order, command prefixes, transactions on a file.

## [1.4.0] - 2026-12-30

### Added
- `README.en.md`: English README, with a language switch.
- `tools/check-tl.php` (`composer check-tl`): offline check that `src/Tl/` matches the TL schema of the installed MadelineProto; it runs in CI and fails the job when they are out of step.
- `tools/generate-tl.php --out=<dir>`: writes to a directory other than `src/Tl/`.

### Changed
- `src/Tl/` regenerated at **layer 239** (was 234): 120 new files (including `Api\Agent`, `Api\Feed`), 34 updated, none removed. Now 709 types, 1827 constructors, 915 methods.
- `danog/madelineproto` now requires `^8.27.1` (the release with layer 239). Anyone still on 8.23.x must upgrade MadelineProto.

## [1.3.3] - 2026-12-30

### Added
- MIT licence (`LICENSE`); `composer.json` goes from "proprietary" to "MIT".
- `CHANGELOG.md` / `CHANGELOG.en.md`, `VERSIONING.md` / `VERSIONING.en.md` and `SECURITY.md` (Italian and English).
- `.github/dependabot.yml`: keeps the GitHub Actions and the Composer constraints current, waiting 7 days on every new
  release.

### Changed
- The distribution archive (`composer require`) no longer holds tests, tools and CI configuration (`.gitattributes`).
- README: the link to BazzaBot points to the GitHub repository instead of a relative path that did not work.

## [1.3.2] - 2026-12-30

### Added
- CI on GitHub Actions (`.github/workflows/tests.yml`, actions pinned to SHAs): tests on PHP 8.2–8.5, PHPStan level 8
  and a coverage check (threshold 95%).
- 70 new tests (27 to 97): `Update` (every native event type), `Context`, `UserBot`, `EventBridge`, `Env`, `Config`,
  `AdminList`, `Connection`, `DriverDetector` and `LogSupport`. Statement coverage from about 54% to about 97%
  (`UserBot::run()` and `login()` open a real session and are not covered).
- `phpstan.neon`, `tools/check-coverage.php`, Composer scripts (`test`, `analyse`, `test:coverage`, `check-coverage`)
  and `<source>` in `phpunit.xml.dist`.

### Changed
- Type annotations in `Context`, `Router` and `Update`, with no change in behaviour.

## [1.3.1] - 2026-12-29

### Fixed
- The `1.3.0` tag had been put on a commit (`c8c2830`) outside the history of `master`: it held the log rotation but
  **not** the typed TL classes of 1.2.0 (`src/Tl/`, `Context::tl()`), and `^1.0` resolved to exactly that. 1.3.1 is
  the tip of `master`: it has everything 1.2.0 and 1.3.0 had. Anyone who installed 1.3.0 moves to 1.3.1; the `1.3.0`
  tag stays as it is, because it is already public.

## [1.3.0] - 2026-12-29

### Added
- Daily log rotation: the lines of the day go to `userbot-YYYY-MM-DD.log` and files older than `LOG_RETENTION_DAYS`
  days (today included, default 7) are deleted; with 0 a single file keeps growing.

> Warning: the `1.3.0` tag does not contain the TL part, see 1.3.1. Use 1.3.1 or later.

## [1.2.0] - 2026-11-29

### Added
- Typed TL types and methods, generated from MadelineProto (layer 234) by `tools/generate-tl.php`: `Tl\Type`,
  `Tl\Constructor`, `Tl\Api` and `Context::tl()`, with typed answers and descriptions from MadelineProto's
  documentation. Regenerate after every MadelineProto upgrade.

## [1.1.2] - 2026-11-29

### Fixed
- `OwnerOnlyMiddleware`: service messages (for example "X joined") always pass.

## [1.1.1] - 2026-11-29

### Fixed
- systemd example: the `StartLimit*` directives belong in the `[Unit]` section.

## [1.1.0] - 2026-11-29

### Added
- Events other than messages can be routed with `Router::onUpdateType()`: deletions, pinned messages, typing, online
  status, participants and join requests. The ones nobody asked for are dropped at once.
- systemd unit example (`systemd/bazzauserbot.service.example`).

## [1.0] - 2026-11-29

### Added
- First release: Telegram userbot on top of MadelineProto with a BazzaBot-style API (`UserBot::fromEnvFile`, a `Router`
  with commands, regexes, update types, text and fallback, onion middleware, `Context`), `.env` configuration,
  optional PDO database, PSR-3 logger and `OwnerOnlyMiddleware`.

[Unreleased]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.3.3...HEAD
[1.3.3]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.3.2...1.3.3
[1.3.2]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.3.1...1.3.2
[1.3.1]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.2.0...1.3.1
[1.3.0]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.1.2...1.3.0
[1.2.0]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.1.2...1.2.0
[1.1.2]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.1.1...1.1.2
[1.1.1]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.1.0...1.1.1
[1.1.0]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.0...1.1.0
[1.0]: https://github.com/Bazzastyle/BazzaUserBot/tree/1.0
