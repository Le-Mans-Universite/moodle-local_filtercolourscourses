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

        $settings->add(new admin_setting_heading(
        'local_filtercolourscourses/intro',
        '',
        get_string('introtext', 'local_filtercolourscourses')
        ));


        $options = [
        'univ-lemans.fr' => 'LMU - Le Mans University',
        'uclm.es' => 'UCLM - University of Castilla La Mancha',
        'unife.it' => 'UNIFE - University of Ferrara',
        'uni-paderborn.de' => 'UPB - Paderborn University',
        'hkr.se' => 'HKR - Kristianstad University',
        'ujd.edu.pl' => 'JDU - Jan Dlugosz University in Czestochowa',
        'unios.hr' => 'UNIOS - University of Osijek',
        'uklo.edu.mk' => 'UKLO - University St Kliment Ohridski Bitola',
        'venta.lv' => 'VUAS - Ventspils University of Applied Sciences'
        ];


        $settings->add(new admin_setting_configselect(
            'local_filtercolourscourses/institution_suffix',
            get_string('institution_suffix', 'local_filtercolourscourses'),
            get_string('institution_suffix_desc', 'local_filtercolourscourses'),
            '',
            $options
        ));
    }

    $ADMIN->add('localplugins', $settings);
}
