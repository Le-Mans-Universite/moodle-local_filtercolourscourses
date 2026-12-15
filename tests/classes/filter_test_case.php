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
 * Shared setup and helpers for filter tests.
 *
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_filtercolourscourses\tests;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../../lib.php');

/**
 * Base test case for filter tests.
 *
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class filter_test_case extends \advanced_testcase {
    /**
     * @var int ID of the shared 'colours' custom field used across tests.
     */
    protected $coloursfieldid = 0;

    /**
     * Prepare the custom field and shared cache for each test.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest(true);
        $this->set_up_colours_field();
        local_filtercolourscourses_invalidate_shared_cache();
    }

    /**
     * Creates the 'colours' custom course field and stores its DB id.
     */
    protected function set_up_colours_field(): void {
        $cat = $this->getDataGenerator()->create_custom_field_category([
            'name'      => 'COLOURS fields',
            'component' => 'core_course',
            'area'      => 'course',
        ]);

        $field = $this->getDataGenerator()->create_custom_field([
            'shortname'  => 'colours',
            'name'       => 'Is COLOURS course',
            'type'       => 'checkbox',
            'component'  => 'core_course',
            'area'       => 'course',
            'categoryid' => $cat->get('id'),
        ]);

        $this->coloursfieldid = (int) $field->get('id');
    }

    /**
     * Tags a course as a COLOURS course by inserting the matching customfield_data row.
     * Uses intvalue = 2 / value = '2' which matches the plugin's SQL conditions.
     * @param int $courseid The course ID to tag.
     * @return void
     */
    protected function tag_course_as_colours(int $courseid): void {
        global $DB;

        $DB->insert_record('customfield_data', (object) [
            'fieldid'     => $this->coloursfieldid,
            'instanceid'  => $courseid,
            'intvalue'    => 2,
            'value'       => '2',
            'valueformat' => 0,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
    }
}
