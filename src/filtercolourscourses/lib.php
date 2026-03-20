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
    // Clean up any configuration when plugin is uninstalled
    unset_all_config_for_plugin('local_filtercolourscourses');
    return true;
}

function get_filtered_courses_by_customfield($userdomain, $localinstitutiondomain) {
    global $DB;
    $filtered = false;

    if ($localinstitutiondomain !== $userdomain) { // External COLOURS user
        $filtered = true;
    }

    // If filtered, query only COLOURS courses directly from DB.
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

function get_filtered_categories_by_customfield($userdomain, $localinstitutiondomain) {
    global $DB;


    $filtered = false;
    // Evalues the user university: if different between localinstitutiondomain from the plugin config and the user domain from 
    // user session. In this case, user EXTERNAL COLOURS
    if ($localinstitutiondomain !== $userdomain) {
        $filtered = true;
    }

    $filtered_categories = [];


    $fields = $DB->get_records_menu('customfield_field', [], '', 'shortname, id');
    $coloursfieldid = $fields['colours'] ?? ($fields['is_colours'] ?? null);
    if ($coloursfieldid) {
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
        $filtered_categories = array_keys($cats);
    }

    return [
        'filtered' => $filtered, // Used to be evaluated in js only. Unnecessary to evaluate in backend
        'categoryids' => array_values($filtered_categories),
    ];
}
