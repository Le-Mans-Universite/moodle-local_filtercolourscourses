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

namespace {
    defined('MOODLE_INTERNAL') || die();
    require_once(__DIR__ . '/../lib.php');

    /**
     * Event observer class for local_filtercolourscourses plugin.
     *
     * @package    local_filtercolourscourses
     * @copyright  2026 Carlos Hortua Calderon
     * @author     Carlos Hortua Calderon
     * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
     */
    class local_filtercolourscourses_observer {
        /**
         * Fired on user login. Marks external COLOURS users as filtered in their SESSION cache.
         * The actual category list is loaded lazily from the shared APPLICATION cache on first render.
         * @return void
         * @throws \coding_exception
         * @throws \dml_exception
         * @throws \cache_exception
         * @throws \invalid_parameter_exception
         * @throws \moodle_exception
         * @throws \require_login_exception
         * @throws \stored_file_creation_exception
         * @throws \file_exception
         * @throws \file_not_found_exception
         */
        public static function usr_logged() {
            global $USER;

            // Unknown domain (e.g. manual login): do not filter.
            $userdomain = local_filtercolourscourses_resolve_user_domain($USER);
            if ($userdomain === '') {
                return;
            }

            $localunivdomain = strtolower((string) local_filtercolourscourses_get_config('institution_suffix'));

            // Local institution users see all categories — no filtering needed.
            if ($userdomain === $localunivdomain) {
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
         * @param \core\event\user_loggedout $event
         * @return void
         * @throws \coding_exception
         * @throws \dml_exception
         */
        public static function usr_logged_out(\core\event\user_loggedout $event) {
            $cache = \cache::make('local_filtercolourscourses', 'filtered_course_categories');
            $cache->delete($event->userid);
        }

        /**
         * Fired when any course is updated. Invalidates the shared APPLICATION cache so that
         * changes to a course's COLOURS custom field are reflected on the next page render
         * without requiring a full cache purge or user re-login.
         * @return void
         */
        public static function course_updated() {
            local_filtercolourscourses_invalidate_shared_cache();
        }
    }
}
