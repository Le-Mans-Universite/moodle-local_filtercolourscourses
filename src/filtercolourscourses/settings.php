<?php
/**
 * The settings page for local_filtercolourscourses plugin.
 *
 * @package    local_filtercolourscourses
 * @author     Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {

    $settings = new admin_settingpage(
        'local_filtercolourscourses_settings',
        get_string('pluginname', 'local_filtercolourscourses')
    );

    if ($ADMIN->fulltree) {
        $settings->add(new \local_filtercolourscourses\admin\setting_universities_table());
    }

    $ADMIN->add('localplugins', $settings);
}
