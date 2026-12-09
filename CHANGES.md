# Changelog — local_filtercolourscourses

All notable changes to this plugin are documented here.
Format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

---

## [3.0] — 2026-05-14

### Added
- Privacy API `null_provider` (`classes/privacy/provider.php`) — plugin stores no personal data.
- Nine additional language packs: French, Spanish, German, Italian, Swedish, Polish, Croatian, Macedonian, Latvian.
- Shared APPLICATION cache (`filtered_course_categories_shared`) for category ID list, reducing DB queries to one per cache lifetime regardless of concurrent external users.
- Per-user SESSION cache (`filtered_course_categories`) for the filtered/unfiltered flag.
- AMD module `universities_table` for the admin universities CRUD widget.
- Server-side pre-rendering of universities table rows (FOUC fix).
- `$plugin->supported = [311, 405]` declared in `version.php`.
- PHPUnit test suite: 24 tests across 7 groups covering all public functions and event observers.

### Changed
- `get_filtered_courses_by_customfield`, `get_category_path`, and `get_filtered_categories_by_customfield` renamed with the `local_filtercolourscourses_` prefix to comply with Moodle coding standards.
- `README.md` (was `REAMDE.md`) — typo in filename corrected; Testing section fully rewritten.

### Fixed
- Category path IDs now cast to `(int)` so PHPUnit strict `assertContains` passes.

---

## [2.x] — prior releases

Initial internal versions developed for the COLOURS project.
