<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Library functions for local_filtercolourscourses plugin.
 *
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @author     Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Get plugin configuration value
 *
 * @param string $key Configuration key
 * @return string|bool Configuration value
 */
function local_filtercolourscourses_get_config($key) {
    return get_config('local_filtercolourscourses', $key);
}


/**
 * Resolves the domain associated with a user.
 *
 * @param stdClass|null $user User information.
 * @return string Resolved and validated domain.
 */
function local_filtercolourscourses_resolve_user_domain(?\stdClass $user = null): string {
    $source = local_filtercolourscourses_get_domain_source();

    $domain = '';

    if ($source === 'auto' || $source === 'session') {
        $domain = local_filtercolourscourses_get_session_domain();
    }

    if ($domain === '' && ($source === 'auto' || $source === 'attribute')) {
        $domain = local_filtercolourscourses_get_attribute_domain();
    }

    if ($domain === '' && $source === 'email') {
        $domain = local_filtercolourscourses_get_email_domain($user);
    }

    return local_filtercolourscourses_validate_domain($domain);
}

/**
 * Gets the configured domain source.
 *
 * @return string Domain source.
 */
function local_filtercolourscourses_get_domain_source(): string {
    $source = (string) local_filtercolourscourses_get_config('domain_source');

    if (!in_array($source, ['session', 'attribute', 'email'], true)) {
        return 'auto';
    }

    return $source;
}

/**
 * Gets the domain from the Moodle session.
 *
 * @return string Domain from session.
 */
function local_filtercolourscourses_get_session_domain(): string {
    global $SESSION;

    return !empty($SESSION->user_domain) ? (string) $SESSION->user_domain : '';
}

/**
 * Gets the domain from the identity provider attribute.
 *
 * @return string Domain from identity attribute.
 */
function local_filtercolourscourses_get_attribute_domain(): string {
    if (empty($_SERVER['Shib-Session-ID'])) {
        return '';
    }

    $attribute = trim((string) local_filtercolourscourses_get_config('domain_attribute')) ?: 'eppn';
    $value = (string) ($_SERVER[$attribute] ?? '');

    return local_filtercolourscourses_extract_domain($value);
}

/**
 * Gets the domain from the user's email.
 *
 * @param stdClass|null $user User information.
 * @return string Domain from email.
 */
function local_filtercolourscourses_get_email_domain(?\stdClass $user): string {
    if (!$user || empty($user->email)) {
        return '';
    }

    return local_filtercolourscourses_extract_domain((string) $user->email);
}

/**
 * Extracts the domain from a value containing an email address.
 *
 * @param string $value Value containing an email address.
 * @return string Extracted domain.
 */
function local_filtercolourscourses_extract_domain(string $value): string {
    if (strpos($value, '@') === false) {
        return '';
    }

    return substr(strrchr($value, '@'), 1);
}

/**
 * Normalizes and validates a domain.
 *
 * @param string $domain Domain to validate.
 * @return string Validated domain or empty string.
 */
function local_filtercolourscourses_validate_domain(string $domain): string {
    $domain = strtolower(trim($domain));

    return clean_param($domain, PARAM_HOST) === $domain ? $domain : '';
}


/**
 * Function called when plugin is uninstalled
 */
function local_filtercolourscourses_uninstall() {
    unset_all_config_for_plugin('local_filtercolourscourses');
    return true;
}

/**
 * Returns the filtered courses based on a custom field.
 *
 * @return array The filtered courses.
 */
function local_filtercolourscourses_get_filtered_courses_by_customfield() {
    global $DB;

    $fields = $DB->get_records_menu('customfield_field', [], '', 'shortname, id');
    $coloursfieldid = $fields['colours'] ?? ($fields['is_colours'] ?? null);
    if (!$coloursfieldid) {
        return [];
    }

    $sql = "SELECT DISTINCT cfd.instanceid as courseid
            FROM {customfield_data} cfd
            WHERE cfd.fieldid = :fieldid
              AND (
                    cfd.value = 'Yes'
                 OR cfd.value = '2'
                 OR cfd.intvalue = 2
              )";
    $colourscourses = $DB->get_records_sql($sql, ['fieldid' => $coloursfieldid]);

    return array_map('intval', array_keys($colourscourses));
}

/**
 * Returns the list of category IDs (including ancestor paths) that contain
 * at least one COLOURS-tagged course.
 *
 * The result is stored in a shared APPLICATION cache so the DB query only
 * runs once regardless of how many external users are active concurrently.
 * Call local_filtercolourscourses_invalidate_shared_cache() to force a refresh
 * (e.g. after a course custom-field change).
 *
 * @return int[]
 */
function local_filtercolourscourses_get_colours_categoryids() {
    global $DB;

    $sharedcache = null;
    try {
        $sharedcache = \cache::make('local_filtercolourscourses', 'filtered_course_categories_shared');
        $cached = $sharedcache->get('categoryids');
        if ($cached !== false) {
            return $cached;
        }
    } catch (\Throwable $e) {
        $sharedcache = null;
    }

    $fields = $DB->get_records_menu('customfield_field', [], '', 'shortname, id');
    $coloursfieldid = $fields['colours'] ?? ($fields['is_colours'] ?? null);

    if (!$coloursfieldid) {
        if ($sharedcache) {
            $sharedcache->set('categoryids', []);
        }
        return [];
    }

    $sql = "SELECT DISTINCT c.category
            FROM {customfield_data} cfd
            JOIN {course} c ON c.id = cfd.instanceid
            WHERE cfd.fieldid = :fieldid
                AND c.id > 1
                AND c.category > 0
                AND (
                    cfd.value = 'Yes'
                    OR cfd.value = '2'
                    OR cfd.intvalue = 2
                )";
    $cats = $DB->get_records_sql($sql, ['fieldid' => $coloursfieldid]);

    $categoryids = [];
    foreach (array_keys($cats) as $categoryid) {
        $ancestors   = local_filtercolourscourses_get_category_path((int) $categoryid);
        $categoryids = array_merge($categoryids, $ancestors);
    }
    $categoryids = array_values(array_unique($categoryids));

    if ($sharedcache) {
        $sharedcache->set('categoryids', $categoryids);
    }
    return $categoryids;
}

/**
 * Invalidates the shared APPLICATION cache of COLOURS category IDs.
 * Should be called whenever a course's COLOURS custom field may have changed.
 */
function local_filtercolourscourses_invalidate_shared_cache() {
    try {
        $sharedcache = \cache::make('local_filtercolourscourses', 'filtered_course_categories_shared');
        $sharedcache->delete('categoryids');
    } catch (\Throwable $e) {
        debugging('Unable to invalidate shared cache: ' . $e->getMessage(), DEBUG_DEVELOPER);
    }
}

/**
 * Returns the filtered categories based on a custom field.
 *
 * @param string $userdomain The domain of the user.
 * @param string $localunivdomain The domain of the local institution.
 * @return array The filtered categories.
 */
function local_filtercolourscourses_get_filtered_categories_by_customfield($userdomain, $localunivdomain) {
    $filtered    = ($localunivdomain !== $userdomain);
    $categoryids = local_filtercolourscourses_get_colours_categoryids();

    return [
        'filtered'    => $filtered,
        'categoryids' => $categoryids,
    ];
}

/**
 * Function to obtain the entire category path from the current one to the root
 * @param int $categoryid The category ID to start from
 * @return array The path of category IDs from the current category to the root
 */
function local_filtercolourscourses_get_category_path($categoryid) {
    global $DB;

    $path = [(int) $categoryid];
    $category = $DB->get_record('course_categories', ['id' => $categoryid], 'id, parent');

    while ($category && $category->parent > 0) {
        $path[] = (int) $category->parent;
        $category = $DB->get_record('course_categories', ['id' => $category->parent], 'id, parent');
    }

    return $path;
}
