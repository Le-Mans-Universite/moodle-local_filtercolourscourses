<?php
/**
 * Event observer class for local_filtercolourscourses plugin.
 *
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace {
defined('MOODLE_INTERNAL') || die();
require_once(__DIR__.'/../lib.php');


class local_filtercolourscourses_observer {

    /**
     * Fired on user login. Marks external COLOURS users as filtered in their SESSION cache.
     * The actual category list is loaded lazily from the shared APPLICATION cache on first render.
     */
    public static function usr_logged(\core\event\user_loggedin $event) {
        global $SESSION, $USER;

        // If domain is empty (e.g. shibboleth_username_fix not active), skip filtering.
        if (empty($SESSION->user_domain)) {
            return;
        }

        $local_institution_domain = local_filtercolourscourses_get_config('institution_suffix');

        // Local institution users see all categories — no filtering needed.
        if ($SESSION->user_domain === $local_institution_domain) {
            return;
        }

        $categoryids = local_filtercolourscourses_get_colours_categoryids();

        $cache = \cache::make('local_filtercolourscourses', 'filtered_course_categories');
        $cache->set($USER->id, [
            'filtered'    => true,
            'categoryids' => $categoryids,
        ]);
    }

    /**
     * Fired on user logout. Explicitly removes the SESSION cache entry for the user.
     * (MODE_SESSION caches are cleared with the session, but explicit cleanup is good practice.)
     */
    public static function usr_logged_out(\core\event\user_loggedout $event) {
        $cache = \cache::make('local_filtercolourscourses', 'filtered_course_categories');
        $cache->delete($event->userid);
    }

    /**
     * Fired when any course is updated. Invalidates the shared APPLICATION cache so that
     * changes to a course's COLOURS custom field are reflected on the next page render
     * without requiring a full cache purge or user re-login.
     */
    public static function course_updated(\core\event\course_updated $event) {
        local_filtercolourscourses_invalidate_shared_cache();
    }
}
}
