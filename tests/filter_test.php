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
 * Tests for filtered course IDs.
 *
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @author     Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_filtercolourscourses;

use local_filtercolourscourses\tests\filter_test_case;

/**
 * Tests for filtered course IDs.
 *
 * @covers ::local_filtercolourscourses_get_filtered_courses_by_customfield
 * @package local_filtercolourscourses
 */
final class filter_test extends filter_test_case {
    /**
     * -------------------------------------------------------------------------
     * local_filtercolourscourses_get_filtered_courses_by_customfield()
     * -------------------------------------------------------------------------
     *
     * A COLOURS-tagged course appears in the results for an external user.
     */
    public function test_colours_course_visible_to_external_user(): void {
        $course = $this->getDataGenerator()->create_course();
        $this->tag_course_as_colours($course->id);

        $result = local_filtercolourscourses_get_filtered_courses_by_customfield('external.edu', 'local.edu');

        $this->assertContains((int) $course->id, $result);
    }
    /**
     * A course that has NOT been tagged is never returned.
     */
    public function test_untagged_course_not_returned(): void {
        $course = $this->getDataGenerator()->create_course();

        $result = local_filtercolourscourses_get_filtered_courses_by_customfield('external.edu', 'local.edu');

        $this->assertNotContains((int) $course->id, $result);
    }

    /**
     * Every ID returned must be an integer (type-safety contract).
     */
    public function test_return_values_are_integers(): void {
        $course = $this->getDataGenerator()->create_course();
        $this->tag_course_as_colours($course->id);

        $result = local_filtercolourscourses_get_filtered_courses_by_customfield('external.edu', 'local.edu');

        foreach ($result as $id) {
            $this->assertIsInt($id);
        }
    }

    /**
     * When the 'colours' custom field does not exist at all, an empty array is returned.
     */
    public function test_no_colours_field_returns_empty_array(): void {
        global $DB;

        $DB->delete_records('customfield_field', ['id' => $this->coloursfieldid]);
        $result = local_filtercolourscourses_get_filtered_courses_by_customfield('external.edu', 'local.edu');

        $this->assertSame([], $result);
    }

    /**
     * Multiple tagged courses are all returned.
     */
    public function test_multiple_tagged_courses_all_returned(): void {
        $course1 = $this->getDataGenerator()->create_course();
        $course2 = $this->getDataGenerator()->create_course();
        $this->tag_course_as_colours($course1->id);
        $this->tag_course_as_colours($course2->id);

        $result = local_filtercolourscourses_get_filtered_courses_by_customfield('external.edu', 'local.edu');

        $this->assertContains((int) $course1->id, $result);
        $this->assertContains((int) $course2->id, $result);
    }
}
