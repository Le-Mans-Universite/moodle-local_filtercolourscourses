# Local Filter COLOURS Alliance Courses

<p align="center">
    <img src="img/headerFilter.png"  width="1200" alt="Header Filter">
</p>

This plugin allows filtering of course categories based on the user's **domain** (extracted from the `eppn` attribute).  
It works together with the companion plugin **`shibboleth_username_fix`**, which extracts the domain part after `@` from the Shibboleth `eppn` attribute and stores it in `$SESSION->user_domain`.

- ✅ Hide or show course categories depending on custom course fields (e.g. `colours`)
- ✅ Filter categories dynamically on course listing pages
- ✅ Configurable institution domain via plugin settings
- ✅ Includes PHPUnit tests

---

## Requirements

- Moodle **4.5 or higher**
- PHP **8.2+**
- The companion plugin `shibboleth_username_fix` must be installed to populate `$SESSION->user_domain` from the `eppn` attribute
- A custom dropdown menu field with the short name `colours` (or `is_colours` for backward compatibility) and values such as `Yes` / `No` (the documentation section explains its implementation in more detail)

---

## Installation

1. Copy the content files from this repo (`src/filtercolourscourses/`) to (`path/to/moodle/local/filtercolourscourses/`) in your server.
2. Run the Moodle upgrade (`Site administration → Notifications`)
3. Purge caches (`php admin/cli/purge_caches.php`)

## Theme Integration

The plugin's functionality is now handled entirely **server-side** using PHP overrides, eliminating the need for client-side JavaScript or custom JS loading.

For successful integration with Boost or Boost-based child themes, the theme must implement the necessary PHP extension by overriding the `core_course_renderer` class.

> **⚠️ Important:** For detailed implementation steps, class paths, and method overrides, please refer to the dedicated [Documentation Section (5.3 PHP Course Renderer Override)]([../../wiki/Docs#53-php-course-renderer-override]).

## Configuration

Go to:  
`Site administration → Plugins → Local plugins → Filter COLOURS Courses`  

There you can set:

- **Institution suffix**: select the host university domain from a table list of COLOURS alliance members
- Other display options (if available in future versions)

---

## Usage

- Course categories are hidden or displayed depending on:
  - The **user's domain** (from the `eppn` attribute via `$SESSION->user_domain`)
  - The **custom field** `colours` in courses

---

## Documentation

Full documentation is available in the project wiki:  
👉 [GitHub Wiki – Filter COLOURS Courses](../../wiki/Docs)

---

## License

GPL v3 – see [LICENSE](LICENSE)

---

## Useful links

- [Installing plugins in Moodle (official documentation)](https://docs.moodle.org/en/Installing_plugins)  
- [Local plugins API documentation (MoodleDev)](https://moodledev.io/docs/4.1/apis/plugintypes/local)  
- [Plugin upgrade practices (MoodleDev Upgrade API)](https://moodledev.io/docs/5.0/guides/upgrade)  
- [Submitting plugins to the Moodle Plugins Directory (MoodleDev)](https://moodledev.io/general/community/plugincontribution)  
- [Moodle Plugins Directory](https://moodle.org/plugins/) (coming soon)  
