# Changelog — local_filtercolourscourses

All notable changes to this plugin are documented here.
Format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

---

## [4.0] — 2026-12-15

### Added
- **User domain source** setting (automatic, companion plugin session value, identity attribute or e-mail domain) and **Identity attribute name** setting. The plugin no longer needs `shibboleth_username_fix`.
- Contextual help icons for the new settings.
- Unsaved-changes banner in the universities table merges repeated edits and hides when nothing is pending.
- Tests for domain resolution.

### Changed
- Minimum Moodle version is now 4.5; `$plugin->supported = [405, 503]`.
- Rows of the universities table are swapped in one step when the table is redrawn.
- Code brought in line with the Moodle coding standards; no change in behaviour.
- Documentation moved to the [Docs dedicated page](../../wiki/Docs) and extended with the new settings.

### Fixed
- Applying the default universities list on installation no longer reports an error or overwrites the saved local institution.
- Clicking a help icon next to a checkbox or text field no longer toggles or focuses that field.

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
