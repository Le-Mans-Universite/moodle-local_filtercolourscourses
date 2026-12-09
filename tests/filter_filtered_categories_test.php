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
 * Filtered category tests.
 *
 * @covers ::local_filtercolourscourses_get_filtered_categories_by_customfield
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @author     Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class filter_filtered_categories_test extends filter_test_case {
    /**
     * -------------------------------------------------------------------------
     * local_filtercolourscourses_get_filtered_categories_by_customfield()
     * -------------------------------------------------------------------------
     * 'filtered' is true when the user's domain differs from the local domain.
     */
    public function test_filtered_flag_true_for_external_user(): void {
        $result = local_filtercolourscourses_get_filtered_categories_by_customfield('external.edu', 'local.edu');

        $this->assertArrayHasKey('filtered', $result);
        $this->assertTrue($result['filtered']);
    }

    /**
     * 'filtered' is false when the user's domain matches the local domain.
     */
    public function test_filtered_flag_false_for_local_user(): void {
        $result = local_filtercolourscourses_get_filtered_categories_by_customfield('local.edu', 'local.edu');

        $this->assertFalse($result['filtered']);
    }

    /**
     * The return value always has a 'categoryids' key containing an array.
     */
    public function test_filtered_categories_structure(): void {
        $result = local_filtercolourscourses_get_filtered_categories_by_customfield('external.edu', 'local.edu');

        $this->assertArrayHasKey('categoryids', $result);
        $this->assertIsArray($result['categoryids']);
    }

    /**
     * 'categoryids' contains the category of a tagged course.
     */
    public function test_filtered_categories_contains_tagged_course_category(): void {
        $cat    = $this->getDataGenerator()->create_category(['parent' => 0]);
        $course = $this->getDataGenerator()->create_course(['category' => $cat->id]);
        $this->tag_course_as_colours($course->id);
        local_filtercolourscourses_invalidate_shared_cache();

        $result = local_filtercolourscourses_get_filtered_categories_by_customfield('external.edu', 'local.edu');

        $this->assertContains((int) $cat->id, $result['categoryids']);
    }
}
