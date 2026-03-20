<?php
/**
 * Unitary tests file for local_filtercolourscourses plugin.
 *
 * @package    local_filtercolourscourses
 * @author     Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_filtercolourscourses\tests;

defined('MOODLE_INTERNAL') || die();

use advanced_testcase;
require_once(__DIR__.'/../lib.php');


class filter_test extends advanced_testcase {

    public function setUp(): void {
        $this->resetAfterTest(true); // Clear the database after each test.
    }

    /*
     * Overall library functionality
     */
    public function test_filtered_courses_for_group_colours() {
        global $DB;

        // Set University value in the plugin settings
        set_config('institution_suffix', 'Le Mans Universite', 'local_filtercolourscourses');

        // Create a user with an institution
        $user = $this->getDataGenerator()->create_user(['institution' => 'Le Mans Universite']);

        // Create the course
        $course = $this->getDataGenerator()->create_course();

        // Create the course category
        $cat = $this->getDataGenerator()->create_custom_field_category([
            'name' => 'Test fields',
            'component' => 'core_course',
            'area' => 'course',
        ]);
        $catid = $cat->get('id');


        // Create "is_colours" field
        $field = $this->getDataGenerator()->create_custom_field([
            'shortname' => 'is_colours',
            'name' => 'Colours',
            'type' => 'checkbox',
            'component' => 'core_course',
            'area' => 'course',
            'categoryid' => $catid,
        ]);

        $fieldid = $field->get('id');

        // Assign the field value to the course
        $DB->insert_record('customfield_data', (object)[
            'fieldid' => $field->get('id'),
            'instanceid' => $course->id,
            'intvalue' => 1,
            'value' => 1,
            'valueformat' => 0,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);

        // Execute the filtering function
        $this->setUser($user);
        $filtered = get_filtered_courses_by_customfield($user->id, 'Other School');

        // Verify that the course is included
        $this->assertContains($course->id, $filtered);

        // Verify that they are only integers or text strings
        foreach ($filtered as $id) {
            $this->assertTrue(is_int($id) || is_string($id));
        }
    }

    /* 
     *  Set/Get user preference with filtered course ids
     */
    public function test_user_preference_set() {
        set_config('institution_suffix', 'Le Mans Universite', 'local_filtercolourscourses');
        $institution_prefix = 'Le Mans Universite';
        $user = $this->getDataGenerator()->create_user(['institution' => $institution_prefix]);
        $this->setUser($user);

        // Simula el observer
        $filtered_courses = get_filtered_courses_by_customfield($user->id, $institution_prefix);
        set_user_preference('filtered_courses_id', json_encode($filtered_courses));

        $stored = json_decode(get_user_preferences('filtered_courses_id', '[]'), true);
        $this->assertEquals($filtered_courses, $stored);
    }

    /*
     * Filtered categories of courses
     */
    public function test_filtered_categories_by_customfield() {
        set_config('institution_suffix', 'Le Mans Universite', 'local_filtercolourscourses');

        $institution_prefix = 'Other School';

        $user = $this->getDataGenerator()->create_user(['institution' => $institution_prefix]);
        $this->setUser($user);

        $categories = get_filtered_categories_by_customfield($user->id, $institution_prefix);

        // Only returns IDs, checks that it is an array and contains some IDs.
        $this->assertIsArray($categories);
        if (!empty($categories)) {
            $this->assertIsInt($categories[0]);
        }
    }

    /**
     * Users without an institution should be able to view all courses.
     */
    public function test_user_without_institution() {

        set_config('institution_suffix', 'Le Mans Universite', 'local_filtercolourscourses');

        $user = $this->getDataGenerator()->create_user(['institution' => '']);
        $this->setUser($user);

        $course = $this->getDataGenerator()->create_course();
        $filtered = get_filtered_courses_by_customfield($user->id, '');

        $this->assertContains($course->id, $filtered);
    }

    /** 
     * Course without custom field is_colors should not be included for Local group.
     */
    public function test_course_without_customfield() {
        set_config('institution_suffix', 'Le Mans Universite', 'local_filtercolourscourses');
        $user = $this->getDataGenerator()->create_user(['institution' => 'Other School']);
        $this->setUser($user);

        $course = $this->getDataGenerator()->create_course();
        $filtered = get_filtered_courses_by_customfield($user->id, 'Other School');

        $this->assertNotContains($course->id, $filtered);
    }

    /**
     * Multiple courses in different categories.
     */
    public function test_courses_in_multiple_categories() {
        global $DB;
        set_config('institution_suffix', 'Le Mans Universite', 'local_filtercolourscourses');

        $user = $this->getDataGenerator()->create_user(['institution' => 'Le Mans Universite']);
        $this->setUser($user);

        $cat1 = $this->getDataGenerator()->create_custom_field_category([
            'name' => 'Test fields 1',
            'component' => 'core_course',
            'area' => 'course',
        ]);

        $cat2 = $this->getDataGenerator()->create_custom_field_category([
            'name' => 'Test fields 2',
            'component' => 'core_course',
            'area' => 'course',
        ]);

        $course1 = $this->getDataGenerator()->create_course();
        $course2 = $this->getDataGenerator()->create_course();

        $field1 = $this->getDataGenerator()->create_custom_field([
            'shortname' => 'is_colours',
            'name' => 'Colours',
            'type' => 'checkbox',
            'component' => 'core_course',
            'area' => 'course',
            'categoryid' => $cat1->get('id'),
        ]);

        $field2 = $this->getDataGenerator()->create_custom_field([
            'shortname' => 'is_colours',
            'name' => 'Colours',
            'type' => 'checkbox',
            'component' => 'core_course',
            'area' => 'course',
            'categoryid' => $cat2->get('id'),
        ]);

        $DB->insert_record('customfield_data', (object)[
            'fieldid' => $field1->get('id'),
            'instanceid' => $course1->id,
            'intvalue' => 1,
            'value' => 1,
            'valueformat' => 0,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);

        $DB->insert_record('customfield_data', (object)[
            'fieldid' => $field2->get('id'),
            'instanceid' => $course2->id,
            'intvalue' => 1,
            'value' => 1,
            'valueformat' => 0,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);

        $filtered = get_filtered_courses_by_customfield($user->id, 'Le Mans Universite');

        $this->assertContains($course1->id, $filtered);
        $this->assertNotContains($course2->id, $filtered);
    }

    /**
     * Filtered categories return only IDs.
     */
    public function test_filtered_categories_return_ids() {
        global $DB;

        set_config('institution_suffix', 'Le Mans Universite', 'local_filtercolourscourses');

        $user = $this->getDataGenerator()->create_user(['institution' => 'Le Mans Universite']);
        $this->setUser($user);

        $cat = $this->getDataGenerator()->create_custom_field_category([
            'name' => 'Test fields 1',
            'component' => 'core_course',
            'area' => 'course',
        ]);

        $course = $this->getDataGenerator()->create_course();

        $field = $this->getDataGenerator()->create_custom_field([
            'shortname' => 'is_colours',
            'name' => 'Colours',
            'type' => 'checkbox',
            'component' => 'core_course',
            'area' => 'course',
            'categoryid' => $cat->get('id'),
        ]);

        $DB->insert_record('customfield_data', (object)[
            'fieldid' => $field->get('id'),
            'instanceid' => $course->id,
            'intvalue' => 1,
            'value' => 1,
            'valueformat' => 0,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);

        $categories = get_filtered_categories_by_customfield($user->id, 'Other School');

        $institutionsuffix = local_filtercolourscourses_get_config('institution_suffix');

        $this->assertIsArray($categories);
        $this->assertContains("1", $categories);
    }

}
