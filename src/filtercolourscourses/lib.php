<?php
/**
 * Library functions for local_filtercolourscourses plugin.
 *
 * @package    local_filtercolourscourses
 * @author     Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


defined('MOODLE_INTERNAL') || die();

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
 * Function called when plugin is uninstalled
 */
function local_filtercolourscourses_uninstall() {
    unset_all_config_for_plugin('local_filtercolourscourses');
    return true;
}

function local_filtercolourscourses_get_filtered_courses_by_customfield($userdomain, $localinstitutiondomain) {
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
    }
}

function local_filtercolourscourses_get_filtered_categories_by_customfield($userdomain, $localinstitutiondomain) {
    $filtered    = ($localinstitutiondomain !== $userdomain);
    $categoryids = local_filtercolourscourses_get_colours_categoryids();

    return [
        'filtered'    => $filtered,
        'categoryids' => $categoryids,
    ];
}

/**
 * Function to obtain the entire category path from the current one to the root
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
