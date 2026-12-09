<?php
/**
 * Privacy API implementation for local_filtercolourscourses.
 *
 * This plugin does not store, transmit, or export any personal data.
 * All filtering state is kept in the server-side session cache (MODE_SESSION),
 * which is tied to the active PHP session and is never persisted to the database.
 *
 * @package    local_filtercolourscourses
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_filtercolourscourses\privacy;

defined('MOODLE_INTERNAL') || die();

use core_privacy\local\metadata\null_provider;

/**
 * Privacy provider declaring that this plugin holds no personal data.
 */
class provider implements null_provider {

    /**
     * Returns the language string key that explains why no data is stored.
     *
     * @return string
     */
    public static function get_reason(): string {
        return 'privacy:metadata';
    }
}
