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
 * Custom admin setting: interactive table for managing COLOURS alliance universities.
 *
 * Manages two config keys on save:
 *   - local_filtercolourscourses/universities_list  (JSON array of {domain, name} objects)
 *   - local_filtercolourscourses/institution_suffix (domain of the local/host institution)
 *
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @author     Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_filtercolourscourses\admin;

/**
 * Interactive table widget for managing COLOURS alliance universities.
 *
 * The widget renders a table with add/delete rows and a radio column to designate
 * the local institution. All state is kept in a hidden JSON input; Moodle's standard
 * "Save changes" form submission triggers write_setting().
 */
class setting_universities_table extends \admin_setting {
    /** Maximum allowed length for a domain string. */
    private const MAX_DOMAIN_LEN = 100;

    /** Maximum allowed length for a university name string. */
    private const MAX_NAME_LEN = 200;

    /** @var array<array{domain:string,name:string}> Default COLOURS alliance members. */
    private const DEFAULTS = [
        ['domain' => 'univ-lemans.fr', 'name' => 'LMU - Le Mans University'],
        ['domain' => 'uclm.es', 'name' => 'UCLM - University of Castilla La Mancha'],
        ['domain' => 'unife.it', 'name' => 'UNIFE - University of Ferrara'],
        ['domain' => 'uni-paderborn.de', 'name' => 'UPB - Paderborn University'],
        ['domain' => 'hkr.se', 'name' => 'HKR - Kristianstad University'],
        ['domain' => 'ujd.edu.pl', 'name' => 'JDU - Jan Dlugosz University in Czestochowa'],
        ['domain' => 'unios.hr', 'name' => 'UNIOS - University of Osijek'],
        ['domain' => 'uklo.edu.mk', 'name' => 'UKLO - University St Kliment Ohridski Bitola'],
        ['domain' => 'venta.lv', 'name' => 'VUAS - Ventspils University of Applied Sciences'],
    ];

    /**
     * Constructor.
     *
     * Initializes the setting with a default list of COLOURS alliance universities.
     */
    public function __construct() {
        parent::__construct(
            'local_filtercolourscourses/universities_list',
            get_string('universities_list', 'local_filtercolourscourses'),
            '',
            json_encode(self::DEFAULTS)
        );
    }

    /**
     * Returns the current saved JSON string, or null if not yet saved.
     *
     * @return string|null
     */
    public function get_setting() {
        return $this->config_read('universities_list');
    }

    /**
     * Saves the university list and, when supplied, the local institution.
     *
     * @param string $data JSON list or object containing list and local.
     * @return string Empty on success, otherwise an error message.
     */
    public function write_setting($data) {
        $parsed = $this->parse_university_data($data);
        if ($parsed === null) {
            return get_string('errorsetting', 'admin');
        }

        $cleanlist = $this->clean_university_list((array) $parsed['list']);
        if (!$this->config_write('universities_list', json_encode($cleanlist))) {
            return get_string('errorsetting', 'admin');
        }
        if ($parsed['haslocal'] && !$this->write_local_institution($parsed['local'] ?? '', $cleanlist)) {
            return get_string('errorsetting', 'admin');
        }

        return '';
    }

    /**
     * Parses both the current payload and legacy list-only format.
     *
     * @param string $data Submitted JSON.
     * @return array|null Parsed payload, or null if invalid.
     */
    private function parse_university_data(string $data): ?array {
        $parsed = json_decode($data, true);
        if (!is_array($parsed)) {
            return null;
        }
        if (array_key_exists('list', $parsed)) {
            $parsed['haslocal'] = true;
            return $parsed;
        }
        if (array_is_list($parsed)) {
            return ['list' => $parsed, 'haslocal' => false];
        }
        return null;
    }

    /**
     * Saves the local institution only if it exists in the cleaned list.
     *
     * @param mixed $value Submitted local domain.
     * @param array $list Cleaned university entries.
     * @return bool Whether the configuration was saved.
     */
    private function write_local_institution($value, array $list): bool {
        $local = trim(clean_param((string) $value, PARAM_HOST));
        if ($local !== '' && !in_array($local, array_column($list, 'domain'), true)) {
            $local = '';
        }
        return set_config('institution_suffix', $local, 'local_filtercolourscourses');
    }

    /**
     * Cleans university entries and discards empty or oversized values.
     *
     * @param array $list University entries.
     * @return array Cleaned university entries.
     */
    private function clean_university_list(array $list): array {
        $cleanlist = [];
        foreach ($list as $entry) {
            $domain = trim(clean_param((string) ($entry['domain'] ?? ''), PARAM_HOST));
            $name = trim(clean_param((string) ($entry['name'] ?? ''), PARAM_TEXT));
            if ($domain === '' || $name === '') {
                continue;
            }
            if (\core_text::strlen($domain) > self::MAX_DOMAIN_LEN || \core_text::strlen($name) > self::MAX_NAME_LEN) {
                continue;
            }
            $cleanlist[] = ['domain' => $domain, 'name' => $name];
        }
        return $cleanlist;
    }

    /**
     * Gets the name of the selected local university.
     *
     * @param array $list University list.
     * @param string $local Selected local domain.
     * @return string University name.
     */
    private function get_local_university_name(array $list, string $local): string {
        foreach ($list as $entry) {
            if (($entry['domain'] ?? '') === $local) {
                return $entry['name'];
            }
        }

        return '';
    }

    /**
     * Builds the paragraph showing the current local institution.
     *
     * @param string $localname Local university name.
     * @param string $local Local university domain.
     * @return string HTML paragraph.
     */
    private function build_local_institution_paragraph(string $localname, string $local): string {
        $locallabel = get_string('local_inst_current', 'local_filtercolourscourses');

        if ($local !== '' && $localname !== '') {
            return s($locallabel) . ': <strong>' . s($localname) . '</strong>'
                . ' <code>(' . s($local) . ')</code>';
        }

        return s($locallabel) . ': <em>—</em>';
    }


    /**
     * Renders the university table rows.
     *
     * @param array $list University list.
     * @param string $local Selected local domain.
     * @param string $wid Widget identifier.
     * @return string Rendered rows.
     */
    private function render_university_rows(array $list, string $local, string $wid): string {
        global $OUTPUT;

        $radioname = $wid . '_local_radio';
        $strislocal = get_string('univ_islocal', 'local_filtercolourscourses');
        $stractions = get_string('actions', 'moodle');
        $stredit = get_string('edit', 'moodle');
        $strdel = get_string('delete', 'moodle');

        $rowshtml = '';

        foreach ($list as $entry) {
            $rowshtml .= $OUTPUT->render_from_template(
                'local_filtercolourscourses/admin/university_row',
                [
                    'domain' => $entry['domain'],
                    'name' => $entry['name'],
                    'is_local' => ($entry['domain'] === $local),
                    'is_checked' => ($entry['domain'] === $local),
                    'radio_name' => $radioname,
                    'str_islocal' => $strislocal,
                    'str_actions' => $stractions,
                    'str_edit' => $stredit,
                    'str_del' => $strdel,
                ]
            );
        }

        return $rowshtml;
    }

    /**
     * Builds the Mustache template context.
     *
     * @param string $wid Widget identifier.
     * @param string $inputname Setting input name.
     * @param string $localpara Local institution paragraph.
     * @param string $rowshtml Rendered university rows.
     * @param array $list University list.
     * @param string $local Selected local domain.
     * @return array Template context.
     */
    private function build_template_context(
        string $wid,
        string $inputname,
        string $localpara,
        string $rowshtml,
        array $list,
        string $local
    ): array {
        global $OUTPUT;

        return [
            'wid' => $wid,
            'inputname' => $inputname,
            'localpara' => $localpara,
            'maxdomain' => self::MAX_DOMAIN_LEN,
            'maxname' => self::MAX_NAME_LEN,
            'has_entries' => !empty($list),
            'rows' => $rowshtml,
            'str_adduniv' => get_string('adduniversity', 'local_filtercolourscourses'),
            'str_domain' => get_string('domain', 'local_filtercolourscourses'),
            'str_univname' => get_string('university_name', 'local_filtercolourscourses'),
            'str_localcol' => get_string('local_institution', 'local_filtercolourscourses'),
            'str_actions' => get_string('actions', 'moodle'),
            'str_add' => get_string('add', 'moodle'),
            'str_cancel' => get_string('cancel', 'moodle'),
            'str_noentries' => get_string('noentries', 'local_filtercolourscourses'),
            'str_domain_placeholder' => get_string('domain_placeholder', 'local_filtercolourscourses'),
            'str_name_placeholder' => get_string('name_placeholder', 'local_filtercolourscourses'),
            'help_domain' => $OUTPUT->help_icon('domain', 'local_filtercolourscourses'),
            'help_univname' => $OUTPUT->help_icon('university_name', 'local_filtercolourscourses'),
            'help_localcol' => $OUTPUT->help_icon('local_institution', 'local_filtercolourscourses'),
            'local_is_empty' => ($local === ''),
            'str_local_inst_guidance' => get_string('local_inst_guidance', 'local_filtercolourscourses'),
            'str_unsaved_title' => get_string('unsaved_title', 'local_filtercolourscourses'),
            'str_unsaved_info' => get_string('unsaved_info', 'local_filtercolourscourses'),
        ];
    }

    /**
     * Initializes the universities table AMD module.
     *
     * @param string $wid Widget identifier.
     * @param array $list University list.
     * @param string $local Selected local domain.
     */
    private function initialize_universities_table(string $wid, array $list, string $local): void {
        global $PAGE;

        $PAGE->requires->js_call_amd(
            'local_filtercolourscourses/universities_table',
            'init',
            [[
                'widgetId' => $wid,
                'state' => [
                    'list' => $list,
                    'local' => $local,
                ],
                'maxDomain' => self::MAX_DOMAIN_LEN,
                'maxName' => self::MAX_NAME_LEN,
                'strings' => [
                    'islocal' => get_string('univ_islocal', 'local_filtercolourscourses'),
                    'actions' => get_string('actions', 'moodle'),
                    'edit' => get_string('edit', 'moodle'),
                    'del' => get_string('delete', 'moodle'),
                    'required' => get_string('required', 'moodle'),
                    'duplicate' => get_string('univ_duplicate', 'local_filtercolourscourses'),
                    'toolong' => get_string('univ_toolong', 'local_filtercolourscourses'),
                    'confirm_delete_title' => get_string('confirm_delete_title', 'local_filtercolourscourses'),
                    'confirm_delete_body' => get_string('confirm_delete_body', 'local_filtercolourscourses'),
                    'confirm_edit_title' => get_string('confirm_edit_title', 'local_filtercolourscourses'),
                    'confirm_edit_body' => get_string('confirm_edit_body', 'local_filtercolourscourses'),
                    'changelog_added' => get_string('changelog_added', 'local_filtercolourscourses'),
                    'changelog_removed' => get_string('changelog_removed', 'local_filtercolourscourses'),
                    'changelog_modified' => get_string('changelog_modified', 'local_filtercolourscourses'),
                    'changelog_local' => get_string('changelog_local', 'local_filtercolourscourses'),
                ],
            ]]
        );
    }

    /**
     * Renders the table widget HTML using a Mustache template + AMD module.
     *
     * @param string $data Current value from get_setting() (JSON string).
     * @param string $query Admin search query for highlighting.
     * @return string HTML.
     */
    public function output_html($data, $query = '') {
        global $OUTPUT;

        $default = $this->get_defaultsetting();
        $list = json_decode($data ?: $default, true);

        if (!is_array($list)) {
            $list = self::DEFAULTS;
        }

        $local = (string) (get_config('local_filtercolourscourses', 'institution_suffix') ?? '');

        $wid = 'colours_univ';
        $inputname = $this->get_full_name();

        $localname = $this->get_local_university_name($list, $local);
        $localpara = $this->build_local_institution_paragraph($localname, $local);
        $rowshtml = $this->render_university_rows($list, $local, $wid);

        $templatecontext = $this->build_template_context(
            $wid,
            $inputname,
            $localpara,
            $rowshtml,
            $list,
            $local
        );

        $element = $OUTPUT->render_from_template(
            'local_filtercolourscourses/admin/universities_table',
            $templatecontext
        );

        $this->initialize_universities_table($wid, $list, $local);

        return format_admin_setting(
            $this,
            $this->visiblename . ' ' . $OUTPUT->help_icon('universities_list', 'local_filtercolourscourses'),
            $element,
            $this->description,
            false,
            '',
            null,
            $query
        );
    }
}
