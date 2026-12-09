<?php
/**
 * Event observer definitions for local_filtercolourscourses plugin.
 *
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$observers = array(
    array(
        'eventname'   => '\core\event\user_loggedin',
        'callback'    => 'local_filtercolourscourses_observer::usr_logged',
        'includefile' => 'local/filtercolourscourses/classes/observer.php',
        'internal'    => true,
        'priority'    => 500,
    ),
    array(
        'eventname'   => '\core\event\user_loggedout',
        'callback'    => 'local_filtercolourscourses_observer::usr_logged_out',
        'includefile' => 'local/filtercolourscourses/classes/observer.php',
        'internal'    => true,
        'priority'    => 500,
    ),
    array(
        'eventname'   => '\core\event\course_updated',
        'callback'    => 'local_filtercolourscourses_observer::course_updated',
        'includefile' => 'local/filtercolourscourses/classes/observer.php',
        'internal'    => true,
        'priority'    => 200,
    ),
);