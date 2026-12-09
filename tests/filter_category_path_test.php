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
 * Category path tests.
 *
 * @covers ::local_filtercolourscourses_get_category_path
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @author     Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class filter_category_path_test extends filter_test_case {
    /**
     * -------------------------------------------------------------------------
     * local_filtercolourscourses_get_category_path()
     * -------------------------------------------------------------------------
     *
     * A top-level (root) category returns a path with only itself.
     */
    public function test_category_path_root_category(): void {
        $cat  = $this->getDataGenerator()->create_category(['parent' => 0]);
        $path = local_filtercolourscourses_get_category_path($cat->id);

        $this->assertIsArray($path);
        $this->assertContains((int) $cat->id, $path);
        $this->assertCount(1, $path);
    }

    /**
     * A child category returns both the child and its parent.
     */
    public function test_category_path_includes_parent(): void {
        $parent = $this->getDataGenerator()->create_category(['parent' => 0]);
        $child  = $this->getDataGenerator()->create_category(['parent' => $parent->id]);

        $path = local_filtercolourscourses_get_category_path($child->id);

        $this->assertContains((int) $child->id, $path);
        $this->assertContains((int) $parent->id, $path);
    }

    /**
     * Three levels deep: grandchild, child, and grandparent all appear.
     */
    public function test_category_path_three_levels(): void {
        $grandparent = $this->getDataGenerator()->create_category(['parent' => 0]);
        $parent      = $this->getDataGenerator()->create_category(['parent' => $grandparent->id]);
        $child       = $this->getDataGenerator()->create_category(['parent' => $parent->id]);

        $path = local_filtercolourscourses_get_category_path($child->id);

        $this->assertContains((int) $child->id, $path);
        $this->assertContains((int) $parent->id, $path);
        $this->assertContains((int) $grandparent->id, $path);
        $this->assertCount(3, $path);
    }
}
