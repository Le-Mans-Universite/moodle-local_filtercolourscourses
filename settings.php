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
 * The settings page for local_filtercolourscourses plugin.
 *
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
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
        global $OUTPUT, $PAGE;

        $component = 'local_filtercolourscourses';
        // Label followed by Moodle's native help icon (needs a <key>_help string).
        $label = fn(string $key): string => get_string($key, $component) . ' ' . $OUTPUT->help_icon($key, $component);
        // The icon sits inside the <label>, so its click would also toggle or focus the setting's control.
        $PAGE->requires->js_amd_inline(
            "document.addEventListener('click', e => {"
            . " if (e.target.closest('label [data-toggle=\"popover\"],"
            . " label [data-bs-toggle=\"popover\"]')) { e.preventDefault(); }"
            . " });"
        );

        $settings->add(new \local_filtercolourscourses\admin\setting_universities_table());

        $settings->add(new admin_setting_configselect(
            'local_filtercolourscourses/domain_source',
            $label('domain_source'),
            get_string('domain_source_desc', 'local_filtercolourscourses'),
            'auto',
            [
                'auto' => get_string('domain_source_auto', 'local_filtercolourscourses'),
                'session' => get_string('domain_source_session', 'local_filtercolourscourses'),
                'attribute' => get_string('domain_source_attribute', 'local_filtercolourscourses'),
                'email' => get_string('domain_source_email', 'local_filtercolourscourses'),
            ]
        ));

        $settings->add(new admin_setting_configtext(
            'local_filtercolourscourses/domain_attribute',
            $label('domain_attribute'),
            get_string('domain_attribute_desc', 'local_filtercolourscourses'),
            'eppn',
            PARAM_ALPHANUMEXT
        ));
    }

    $ADMIN->add('localplugins', $settings);
}
