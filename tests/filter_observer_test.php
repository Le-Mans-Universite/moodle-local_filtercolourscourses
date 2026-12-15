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
 * Observer tests.
 *
 * @covers \local_filtercolourscourses_observer::usr_logged
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @author     Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class filter_observer_test extends filter_test_case {
    /**
     * -------------------------------------------------------------------------
     * Observer — usr_logged()
     * -------------------------------------------------------------------------
     * On login, an external user gets a SESSION cache entry with filtered = true.
     */
    public function test_observer_login_sets_cache_for_external_user(): void {
        global $SESSION;

        set_config('institution_suffix', 'local.edu', 'local_filtercolourscourses');
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        $SESSION->user_domain = 'external.edu';

        $event = \core\event\user_loggedin::create([
            'objectid' => $user->id,
            'other'    => ['username' => $user->username],
        ]);
        \local_filtercolourscourses_observer::usr_logged($event);

        $cache = \cache::make('local_filtercolourscourses', 'filtered_course_categories');
        $data  = $cache->get($user->id);

        $this->assertNotFalse($data);
        $this->assertTrue($data['filtered']);
        $this->assertArrayHasKey('categoryids', $data);
    }

    /**
     * On login, a local user does NOT get a SESSION cache entry (no filtering needed).
     */
    public function test_observer_login_skips_cache_for_local_user(): void {
        global $SESSION;

        set_config('institution_suffix', 'local.edu', 'local_filtercolourscourses');
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        $SESSION->user_domain = 'local.edu';

        $event = \core\event\user_loggedin::create([
            'objectid' => $user->id,
            'other'    => ['username' => $user->username],
        ]);
        \local_filtercolourscourses_observer::usr_logged($event);

        $cache = \cache::make('local_filtercolourscourses', 'filtered_course_categories');
        $this->assertFalse($cache->get($user->id));
    }

    /**
     * When SESSION.user_domain is empty (e.g. SSO not resolved yet), the observer
     * returns early and does not write any cache entry.
     */
    public function test_observer_login_skips_when_no_domain_in_session(): void {
        global $SESSION;

        set_config('institution_suffix', 'local.edu', 'local_filtercolourscourses');
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        unset($SESSION->user_domain);

        $event = \core\event\user_loggedin::create([
            'objectid' => $user->id,
            'other'    => ['username' => $user->username],
        ]);
        \local_filtercolourscourses_observer::usr_logged($event);

        $cache = \cache::make('local_filtercolourscourses', 'filtered_course_categories');
        $this->assertFalse($cache->get($user->id));
    }
}
