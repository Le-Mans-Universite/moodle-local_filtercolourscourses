# Filter COLOURS Alliance Courses plugin

This plugin filters course categories based on the user's **institution domain**, so that users from the host institution see every course and users from other institutions only see the courses tagged for the COLOURS alliance.

The domain is resolved at login from the Shibboleth identity (`eppn`, the part after `@`), from the value stored in the session by the optional companion plugin **`shibboleth_username_fix`**, or from the user's e-mail domain. The source is configurable.

- ✅ Hide or show course categories depending on a custom course field (`colours`)
- ✅ Filter the category tree and the category dropdown server-side, with no flash of unwanted content
- ✅ Editable table of institutions and configurable domain source, with no code changes
- ✅ Works on its own: `shibboleth_username_fix` is optional
- ✅ Includes PHPUnit tests

---

## Requirements

- Moodle **4.5 LTS to 5.3**
- PHP **8.1+** (the versions supported by your Moodle release)
- A Boost or Boost-based theme that overrides `core_course_renderer` (see [Theme integration](#theme-integration)). Without it the plugin only prepares the filter data and nothing is hidden
- A course custom field of type dropdown with the short name `colours` (or `is_colours` for backward compatibility) and values such as `Yes` / `No` (see the documentation for details)
- Optional: the companion plugin `shibboleth_username_fix`, if your site needs to rewrite Shibboleth usernames

---

## Installation

1. Copy the plugin files to `path/to/moodle/local/filtercolourscourses/` on your server.
2. Run the Moodle upgrade (`Site administration → Notifications`, or `php admin/cli/upgrade.php`).
3. Purge caches (`php admin/cli/purge_caches.php`).
4. Add the renderer override to your theme (next section) and configure the plugin.

---

## Theme integration

>**⚠️ Important:** To enable course and category visibility filtering, administrators must manually add the documented PHP renderer override to their active Moodle theme. The plugin does not modify Moodle core files or theme files automatically.

Filtering is performed entirely **server-side** through a PHP renderer override; no client-side JavaScript is required.

For Boost or Boost-based child themes, the theme must override the `core_course_renderer` class.

For the implementation steps, class paths and method overrides, **see the documentation section [5.3 PHP Course Renderer Override](../../wiki/Docs#53-php-course-renderer-override).**

---

## Configuration

Go to:  
`Site administration → Plugins → Local plugins → Filter COLOURS Courses`

| Setting | What it does |
|---|---|
| **Universities list** | Table of the institutions known to the site. Add, edit or delete rows and select the **local institution**. Its users see all courses; everyone else only sees courses tagged COLOURS. |
| **User domain source** | Where the user's institution domain is read from at login: automatic (companion plugin value, otherwise identity attribute), companion plugin value only, identity attribute, or e-mail domain. |
| **Identity attribute name** | Server variable that holds the `user@domain` identity (default `eppn`). |

Every setting has a help icon with more details. Changes take effect the next time a user logs in.

---

## Usage

Course categories are shown or hidden depending on:

- The **user's domain**, compared with the local institution selected in the table
- The **custom field** `colours` in each course

Users whose domain cannot be determined are not filtered.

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
