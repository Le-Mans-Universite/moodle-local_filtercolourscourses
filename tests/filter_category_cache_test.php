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
 * Shared category cache tests.
 *
 * @covers ::local_filtercolourscourses_get_colours_categoryids
 * @covers ::local_filtercolourscourses_invalidate_shared_cache
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @author     Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class filter_category_cache_test extends filter_test_case {
    /**
     * -------------------------------------------------------------------------
     * local_filtercolourscourses_get_colours_categoryids()
     * -------------------------------------------------------------------------
     *
     * Returns an empty array when no courses are tagged as COLOURS.
     */
    public function test_get_colours_categoryids_empty_when_no_tagged_courses(): void {
        $ids = local_filtercolourscourses_get_colours_categoryids();

        $this->assertSame([], $ids);
    }

    /**
     * Returns the category of a COLOURS-tagged course.
     */
    public function test_get_colours_categoryids_contains_direct_category(): void {
        $cat    = $this->getDataGenerator()->create_category(['parent' => 0]);
        $course = $this->getDataGenerator()->create_course(['category' => $cat->id]);
        $this->tag_course_as_colours($course->id);

        $ids = local_filtercolourscourses_get_colours_categoryids();

        $this->assertContains((int) $cat->id, $ids);
    }

    /**
     * Ancestor categories of a tagged course are also included.
     */
    public function test_get_colours_categoryids_includes_ancestor_categories(): void {
        $parent = $this->getDataGenerator()->create_category(['parent' => 0]);
        $child  = $this->getDataGenerator()->create_category(['parent' => $parent->id]);
        $course = $this->getDataGenerator()->create_course(['category' => $child->id]);
        $this->tag_course_as_colours($course->id);

        $ids = local_filtercolourscourses_get_colours_categoryids();

        $this->assertContains((int) $child->id, $ids);
        $this->assertContains((int) $parent->id, $ids);
    }

    /**
     * Two consecutive calls return the same result (APPLICATION cache working).
     */
    public function test_get_colours_categoryids_result_is_cached(): void {
        $cat    = $this->getDataGenerator()->create_category(['parent' => 0]);
        $course = $this->getDataGenerator()->create_course(['category' => $cat->id]);
        $this->tag_course_as_colours($course->id);

        $first  = local_filtercolourscourses_get_colours_categoryids();
        $second = local_filtercolourscourses_get_colours_categoryids();

        $this->assertSame($first, $second);
    }

    /**
     * When the colours field does not exist, returns an empty array without error.
     */
    public function test_get_colours_categoryids_no_field_returns_empty(): void {
        global $DB;

        $DB->delete_records('customfield_field', ['id' => $this->coloursfieldid]);
        $ids = local_filtercolourscourses_get_colours_categoryids();

        $this->assertSame([], $ids);
    }
    /**
     * -------------------------------------------------------------------------
     * local_filtercolourscourses_invalidate_shared_cache()
     * -------------------------------------------------------------------------
     * After invalidation, a newly tagged course appears in the next call.
     */
    public function test_invalidate_shared_cache_forces_db_refresh(): void {
        // Prime an empty cache.
        $before = local_filtercolourscourses_get_colours_categoryids();
        $this->assertSame([], $before);

        // Tag a course after the first call (cache would normally hide this).
        $cat    = $this->getDataGenerator()->create_category(['parent' => 0]);
        $course = $this->getDataGenerator()->create_course(['category' => $cat->id]);
        $this->tag_course_as_colours($course->id);

        // Without invalidation the stale cache would return the old result.
        local_filtercolourscourses_invalidate_shared_cache();

        $after = local_filtercolourscourses_get_colours_categoryids();

        $this->assertContains((int) $cat->id, $after);
    }

    /**
     * After invalidation, the APPLICATION cache entry is gone.
     */
    public function test_invalidate_shared_cache_removes_cache_entry(): void {
        $cat    = $this->getDataGenerator()->create_category(['parent' => 0]);
        $course = $this->getDataGenerator()->create_course(['category' => $cat->id]);
        $this->tag_course_as_colours($course->id);

        // Prime the cache.
        local_filtercolourscourses_get_colours_categoryids();

        local_filtercolourscourses_invalidate_shared_cache();

        $sharedcache = \cache::make('local_filtercolourscourses', 'filtered_course_categories_shared');
        $this->assertFalse($sharedcache->get('categoryids'));
    }
}
