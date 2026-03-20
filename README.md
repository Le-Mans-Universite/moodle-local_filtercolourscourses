# Local Filter COLOURS Alliance Courses

<p align="center">
    <img src="img/headerFilter.png"  width="1200" alt="Header Filter">
</p>

This plugin allows filtering of course categories based on a user’s institution.  
It is mainly designed for institutions using **Shibboleth** (or another auth method) to populate the `institution` field in Moodle user profiles.

- ✅ Hide or show course categories depending on custom course fields (e.g. `is_colours`)
- ✅ Filter categories dynamically on course listing pages
- ✅ Configurable institution suffix via plugin settings
- ✅ Includes PHPUnit tests

---

## Requirements

- Moodle **4.0 or higher**
- PHP **8.1+**
- The user profile field `institution` must be populated (e.g. via Shibboleth)
- To create a custom dropdown menu field (recommended) with Yes and No options, the short name as `is_colours` and the title "Colours" (The documentation section explains its implementation in more detail).

---

## Installation

1. Copy the content files from this repo (`src/filtercolourscourses/`) to (`path/to/moodle/local/filtercolourscourses/`) in your server.
2. Run the Moodle upgrade (`Site administration → Notifications`)
3. Purge caches (`php admin/cli/purge_caches.php`)


## Theme integration
- To enable client-side filtering (Dashboard selector, collapsible categories), the theme must load the plugin’s custom JS.
- If using Boost or a Boost-based child theme:
  - Extend the `core_renderer` and include the suggested function `standard_head_html()` (shown in the wiki).

---

## Configuration

Go to:  
`Site administration → Plugins → Local plugins → Filter COLOURS Courses`  

There you can set:

- **Institution suffix** used for filtering rules
- Other display options (if available in future versions)

---

## Usage

- Course categories are hidden or displayed depending on:
  - The **user’s institution**
  - The **custom field** `is_colours` in courses

---

## Documentation

Full documentation is available in the project wiki:  To be released
<!-- 👉 [GitLab Wiki – Filter COLOURS Courses](https://git.univ-lemans.fr/dsi/colours/plugin-filter-courses/-/wikis/home) _Not available externally, it is intended to be made public when the plugin is fully tested_ -->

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
