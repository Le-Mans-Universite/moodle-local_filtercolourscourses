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
 * User domain resolution tests.
 *
 * @covers ::local_filtercolourscourses_resolve_user_domain
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @author     Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class filter_domain_test extends filter_test_case {
       /**
        * -------------------------------------------------------------------------
        * Domain resolution — local_filtercolourscourses_resolve_user_domain()
        * -------------------------------------------------------------------------
        * Without the companion plugin, the domain comes from the eppn of the IdP session.
        */
    public function test_resolve_domain_from_attribute_without_session(): void {
        global $SESSION;

        unset($SESSION->user_domain);
        $_SERVER['Shib-Session-ID'] = 'abc';
        $_SERVER['eppn'] = 'Jdoe@External.EDU';

        try {
            $this->assertSame('external.edu', local_filtercolourscourses_resolve_user_domain());
        } finally {
            unset($_SERVER['Shib-Session-ID'], $_SERVER['eppn']);
        }
    }

    /**
     * The attribute is ignored when there is no Shibboleth session.
     */
    public function test_resolve_domain_ignores_attribute_without_idp_session(): void {
        global $SESSION;

        unset($SESSION->user_domain);
        unset($_SERVER['Shib-Session-ID']);
        $_SERVER['eppn'] = 'jdoe@external.edu';

        try {
            $this->assertSame('', local_filtercolourscourses_resolve_user_domain());
        } finally {
            unset($_SERVER['eppn']);
        }
    }

    /**
     * In automatic mode the companion plugin value wins over the attribute.
     */
    public function test_resolve_domain_prefers_session_value(): void {
        global $SESSION;

        $SESSION->user_domain = 'Session.edu';
        $_SERVER['Shib-Session-ID'] = 'abc';
        $_SERVER['eppn'] = 'jdoe@attribute.edu';

        try {
            $this->assertSame('session.edu', local_filtercolourscourses_resolve_user_domain());
        } finally {
            unset($_SERVER['Shib-Session-ID'], $_SERVER['eppn']);
        }
    }

    /**
     * The e-mail source only applies when explicitly selected.
     */
    public function test_resolve_domain_email_source(): void {
        global $SESSION;

        unset($SESSION->user_domain);
        $user = $this->getDataGenerator()->create_user(['email' => 'jdoe@mail.example.org']);

        $this->assertSame('', local_filtercolourscourses_resolve_user_domain($user));

        set_config('domain_source', 'email', 'local_filtercolourscourses');
        $this->assertSame('mail.example.org', local_filtercolourscourses_resolve_user_domain($user));
    }
}
