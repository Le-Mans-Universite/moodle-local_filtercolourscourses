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

namespace local_filtercolourscourses;

use local_filtercolourscourses\tests\filter_test_case;

/**
 * Observer attribute and logout tests.
 *
 * @covers \local_filtercolourscourses_observer
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @author     Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class filter_observer_attribute_test extends filter_test_case {
        /**
         * End to end: an external eppn without the companion plugin gets filtered at login.
         */
    public function test_observer_login_filters_external_user_from_attribute(): void {
        global $SESSION;

        set_config('institution_suffix', 'local.edu', 'local_filtercolourscourses');
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        unset($SESSION->user_domain);
        $_SERVER['Shib-Session-ID'] = 'abc';
        $_SERVER['eppn'] = 'jdoe@external.edu';

        try {
            \local_filtercolourscourses_observer::usr_logged(\core\event\user_loggedin::create([
                'objectid' => $user->id,
                'other'    => ['username' => $user->username],
            ]));
        } finally {
            unset($_SERVER['Shib-Session-ID'], $_SERVER['eppn']);
        }

        $data = \cache::make('local_filtercolourscourses', 'filtered_course_categories')->get($user->id);
        $this->assertNotFalse($data);
        $this->assertTrue($data['filtered']);
    }

    /**
     * -------------------------------------------------------------------------
     * Observer — usr_logged_out()
     * -------------------------------------------------------------------------
     * On logout, the SESSION cache entry for the user is deleted.
     */
    public function test_observer_logout_removes_cache(): void {
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        // Seed a cache entry as if the user had logged in as external.
        $cache = \cache::make('local_filtercolourscourses', 'filtered_course_categories');
        $cache->set($user->id, ['filtered' => true, 'categoryids' => []]);

        $event = \core\event\user_loggedout::create([
            'objectid' => $user->id,
            'other'    => ['username' => $user->username],
        ]);
        \local_filtercolourscourses_observer::usr_logged_out($event);

        $this->assertFalse($cache->get($user->id));
    }

    /**
     * -------------------------------------------------------------------------
     * Observer — course_updated()
     * -------------------------------------------------------------------------
     * A course_updated event triggers APPLICATION cache invalidation so that
     * newly tagged/untagged courses are visible on the next request.
     */
    public function test_observer_course_updated_invalidates_shared_cache(): void {
        $cat    = $this->getDataGenerator()->create_category(['parent' => 0]);
        $course = $this->getDataGenerator()->create_course(['category' => $cat->id]);
        $this->tag_course_as_colours($course->id);

        // Prime the APPLICATION cache.
        local_filtercolourscourses_get_colours_categoryids();

        $event = \core\event\course_updated::create([
            'objectid' => $course->id,
            'context'  => \context_course::instance($course->id),
            'other'    => [
                'shortname'     => $course->shortname,
                'fullname'      => $course->fullname,
                'updatedfields' => [],
            ],
        ]);
        \local_filtercolourscourses_observer::course_updated($event);

        $sharedcache = \cache::make('local_filtercolourscourses', 'filtered_course_categories_shared');
        $this->assertFalse($sharedcache->get('categoryids'));
    }
}
