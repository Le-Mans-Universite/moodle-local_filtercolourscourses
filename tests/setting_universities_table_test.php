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

use local_filtercolourscourses\admin\setting_universities_table;

/**
 * Tests for the university administration setting.
 *
 * @covers \local_filtercolourscourses\admin\setting_universities_table
 * @package local_filtercolourscourses
 * @copyright 2026 Carlos Hortua Calderon
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class setting_universities_table_test extends \advanced_testcase {
    /**
     * Load the administration settings API.
     */
    protected function setUp(): void {
        global $CFG;

        parent::setUp();
        require_once($CFG->libdir . '/adminlib.php');
    }

    /**
     * The full administration tree can load the plugin settings.
     */
    public function test_admin_tree_loads_university_setting(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $root = admin_get_root(true, true);
        $page = $root->locate('local_filtercolourscourses_settings');
        $this->assertInstanceOf(\admin_settingpage::class, $page);
        $this->assertInstanceOf(
            setting_universities_table::class,
            $page->settings->local_filtercolourscoursesuniversities_list
        );
    }

    /**
     * A combined payload saves cleaned entries and the selected local domain.
     */
    public function test_save_combined_payload(): void {
        $this->resetAfterTest();
        $setting = new setting_universities_table();
        $data = json_encode([
            'list' => [
                ['domain' => 'example.edu', 'name' => ' Example University '],
                ['domain' => '', 'name' => 'Missing domain'],
                ['domain' => 'long.example.edu', 'name' => str_repeat('a', 201)],
            ],
            'local' => 'example.edu',
        ]);

        $this->assertSame('', $setting->write_setting($data));
        $this->assertSame(
            [['domain' => 'example.edu', 'name' => 'Example University']],
            json_decode($setting->get_setting(), true)
        );
        $this->assertSame('example.edu', get_config('local_filtercolourscourses', 'institution_suffix'));
    }

    /**
     * Legacy list-only payloads do not overwrite the local institution.
     */
    public function test_save_legacy_list_preserves_local_institution(): void {
        $this->resetAfterTest();
        set_config('institution_suffix', 'local.edu', 'local_filtercolourscourses');
        $setting = new setting_universities_table();
        $list = [['domain' => 'other.edu', 'name' => 'Other University']];

        $this->assertSame('', $setting->write_setting(json_encode($list)));
        $this->assertSame($list, json_decode($setting->get_setting(), true));
        $this->assertSame('local.edu', get_config('local_filtercolourscourses', 'institution_suffix'));
    }

    /**
     * A local domain not present in the cleaned list is cleared.
     */
    public function test_save_clears_unknown_local_institution(): void {
        $this->resetAfterTest();
        $setting = new setting_universities_table();
        $data = json_encode(['list' => [], 'local' => 'missing.edu']);

        $this->assertSame('', $setting->write_setting($data));
        $this->assertSame('', get_config('local_filtercolourscourses', 'institution_suffix'));
    }

    /**
     * Invalid payloads return an error without changing the saved values.
     */
    public function test_invalid_payload_does_not_change_settings(): void {
        $this->resetAfterTest();
        set_config('universities_list', '[]', 'local_filtercolourscourses');
        set_config('institution_suffix', 'local.edu', 'local_filtercolourscourses');
        $setting = new setting_universities_table();

        foreach (['{', '{"local":"local.edu"}'] as $data) {
            $this->assertSame(get_string('errorsetting', 'admin'), $setting->write_setting($data));
            $this->assertSame('[]', $setting->get_setting());
            $this->assertSame('local.edu', get_config('local_filtercolourscourses', 'institution_suffix'));
        }
    }
}
