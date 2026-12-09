<?php
/**
 * Unit tests for local_filtercolourscourses plugin.
 *
 * Covers:
 *  - local_filtercolourscourses_get_filtered_courses_by_customfield()
 *  - local_filtercolourscourses_get_category_path()
 *  - local_filtercolourscourses_get_colours_categoryids()
 *  - local_filtercolourscourses_invalidate_shared_cache()
 *  - local_filtercolourscourses_get_filtered_categories_by_customfield()
 *  - local_filtercolourscourses_observer (login / logout / course_updated)
 *
 * @package    local_filtercolourscourses
 * @author     Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_filtercolourscourses\tests;

defined('MOODLE_INTERNAL') || die();

use advanced_testcase;

require_once(__DIR__ . '/../lib.php');

/**
 * @covers ::local_filtercolourscourses_get_filtered_courses_by_customfield
 * @covers ::local_filtercolourscourses_get_colours_categoryids
 * @covers ::local_filtercolourscourses_invalidate_shared_cache
 * @covers ::local_filtercolourscourses_get_filtered_categories_by_customfield
 * @covers ::local_filtercolourscourses_get_category_path
 * @covers \local_filtercolourscourses_observer
 */
class filter_test extends advanced_testcase {

    /** @var int ID of the shared 'colours' custom field used across tests. */
    private $coloursFieldId = 0;

    public function setUp(): void {
        $this->resetAfterTest(true);
        $this->set_up_colours_field();
        // Always start with a clean APPLICATION cache.
        local_filtercolourscourses_invalidate_shared_cache();
    }

    // -------------------------------------------------------------------------
    // Shared helpers
    // -------------------------------------------------------------------------

    /**
     * Creates the 'colours' custom course field once and stores its DB id.
     * Uses shortname 'colours' (primary key the plugin looks for).
     */
    private function set_up_colours_field(): void {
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

        $this->coloursFieldId = (int) $field->get('id');
    }

    /**
     * Tags a course as a COLOURS course by inserting the matching customfield_data row.
     * Uses intvalue = 2 / value = '2' which matches the plugin's SQL conditions.
     */
    private function tag_course_as_colours(int $courseId): void {
        global $DB;

        $DB->insert_record('customfield_data', (object) [
            'fieldid'     => $this->coloursFieldId,
            'instanceid'  => $courseId,
            'intvalue'    => 2,
            'value'       => '2',
            'valueformat' => 0,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
    }

    // -------------------------------------------------------------------------
    // local_filtercolourscourses_get_filtered_courses_by_customfield()
    // -------------------------------------------------------------------------

    /**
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
        $course = $this->getDataGenerator()->create_course(); // no tag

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

        $DB->delete_records('customfield_field', ['id' => $this->coloursFieldId]);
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

    // -------------------------------------------------------------------------
    // local_filtercolourscourses_get_category_path()
    // -------------------------------------------------------------------------

    /**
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

    // -------------------------------------------------------------------------
    // local_filtercolourscourses_get_colours_categoryids()
    // -------------------------------------------------------------------------

    /**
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

        $DB->delete_records('customfield_field', ['id' => $this->coloursFieldId]);
        $ids = local_filtercolourscourses_get_colours_categoryids();

        $this->assertSame([], $ids);
    }

    // -------------------------------------------------------------------------
    // local_filtercolourscourses_invalidate_shared_cache()
    // -------------------------------------------------------------------------

    /**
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

    // -------------------------------------------------------------------------
    // local_filtercolourscourses_get_filtered_categories_by_customfield()
    // -------------------------------------------------------------------------

    /**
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

    // -------------------------------------------------------------------------
    // Observer — usr_logged()
    // -------------------------------------------------------------------------

    /**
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

    // -------------------------------------------------------------------------
    // Observer — usr_logged_out()
    // -------------------------------------------------------------------------

    /**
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

    // -------------------------------------------------------------------------
    // Observer — course_updated()
    // -------------------------------------------------------------------------

    /**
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

