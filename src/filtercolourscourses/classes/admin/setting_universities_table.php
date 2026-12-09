<?php
/**
 * Custom admin setting: interactive table for managing COLOURS alliance universities.
 *
 * Manages two config keys atomically on save:
 *   - local_filtercolourscourses/universities_list  (JSON array of {domain, name} objects)
 *   - local_filtercolourscourses/institution_suffix (domain of the local/host institution)
 *
 * @package    local_filtercolourscourses
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_filtercolourscourses\admin;

defined('MOODLE_INTERNAL') || die();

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
        ['domain' => 'univ-lemans.fr',   'name' => 'LMU - Le Mans University'],
        ['domain' => 'uclm.es',          'name' => 'UCLM - University of Castilla La Mancha'],
        ['domain' => 'unife.it',         'name' => 'UNIFE - University of Ferrara'],
        ['domain' => 'uni-paderborn.de', 'name' => 'UPB - Paderborn University'],
        ['domain' => 'hkr.se',           'name' => 'HKR - Kristianstad University'],
        ['domain' => 'ujd.edu.pl',       'name' => 'JDU - Jan Dlugosz University in Czestochowa'],
        ['domain' => 'unios.hr',         'name' => 'UNIOS - University of Osijek'],
        ['domain' => 'uklo.edu.mk',      'name' => 'UKLO - University St Kliment Ohridski Bitola'],
        ['domain' => 'venta.lv',         'name' => 'VUAS - Ventspils University of Applied Sciences'],
    ];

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
     * Parses the combined JSON payload and writes both config keys.
     *
     * Expected format: {"list":[{"domain":"...","name":"..."},...], "local":"domain"}
     *
     * @param  string $data Combined JSON submitted by the widget.
     * @return string Empty string on success, error message on failure.
     */
    public function write_setting($data) {
        $parsed = json_decode($data, true);
        if (!is_array($parsed) || !array_key_exists('list', $parsed)) {
            return get_string('errorsetting', 'admin');
        }

        // Sanitise list entries, enforcing length limits.
        $cleanlist = [];
        foreach ((array) $parsed['list'] as $entry) {
            $domain = trim(clean_param((string) ($entry['domain'] ?? ''), PARAM_HOST));
            $name   = trim(clean_param((string) ($entry['name']   ?? ''), PARAM_TEXT));
            if ($domain === '' || $name === '') {
                continue;
            }
            if (\core_text::strlen($domain) > self::MAX_DOMAIN_LEN || \core_text::strlen($name) > self::MAX_NAME_LEN) {
                continue; // silently drop entries that exceed limits
            }
            $cleanlist[] = ['domain' => $domain, 'name' => $name];
        }

        // Sanitise selected local institution; must exist in the list.
        $local   = trim(clean_param((string) ($parsed['local'] ?? ''), PARAM_HOST));
        $domains = array_column($cleanlist, 'domain');
        if ($local !== '' && !in_array($local, $domains, true)) {
            $local = '';
        }

        if (!$this->config_write('universities_list', json_encode($cleanlist))) {
            return get_string('errorsetting', 'admin');
        }

        set_config('institution_suffix', $local, 'local_filtercolourscourses');

        return '';
    }

    /**
     * Renders the table widget HTML using a Mustache template + AMD module.
     *
     * @param  string $data  Current value from get_setting() (JSON string).
     * @param  string $query Admin search query for highlighting.
     * @return string HTML.
     */
    public function output_html($data, $query = '') {
        global $OUTPUT, $PAGE;

        $default = $this->get_defaultsetting();
        $list    = json_decode($data ?: $default, true);
        if (!is_array($list)) {
            $list = self::DEFAULTS; // safe fallback if stored JSON is corrupt
        }
        $local = (string) (get_config('local_filtercolourscourses', 'institution_suffix') ?? '');

        // Resolve display name of the current local institution for the banner.
        $localname = '';
        foreach ($list as $entry) {
            if (($entry['domain'] ?? '') === $local) {
                $localname = $entry['name'];
                break;
            }
        }

        $wid       = 'colours_univ';
        $inputname = $this->get_full_name();

        // Static paragraph showing the currently saved local institution.
        $locallabel = get_string('local_inst_current', 'local_filtercolourscourses');
        if ($local !== '' && $localname !== '') {
            $localpara = s($locallabel) . ': <strong>' . s($localname) . '</strong>'
                       . ' <code>(' . s($local) . ')</code>';
        } else {
            $localpara = s($locallabel) . ': <em>—</em>';
        }

        // Pre-render each row server-side to avoid FOUC on page load.
        $radioname  = $wid . '_local_radio';
        $strislocal = get_string('univ_islocal', 'local_filtercolourscourses');
        $stractions = get_string('actions',      'moodle');
        $stredit    = get_string('edit',         'moodle');
        $strdel     = get_string('delete',       'moodle');
        $rowshtml   = '';
        foreach ($list as $entry) {
            $rowshtml .= $OUTPUT->render_from_template(
                'local_filtercolourscourses/admin/university_row',
                [
                    'domain'      => $entry['domain'],
                    'name'        => $entry['name'],
                    'is_local'    => ($entry['domain'] === $local),
                    'is_checked'  => ($entry['domain'] === $local),
                    'radio_name'  => $radioname,
                    'str_islocal' => $strislocal,
                    'str_actions' => $stractions,
                    'str_edit'    => $stredit,
                    'str_del'     => $strdel,
                ]
            );
        }

        // Build Mustache context for the scaffold template.
        $templatecontext = [
            'wid'                  => $wid,
            'inputname'            => $inputname,
            'localpara'            => $localpara,
            'maxdomain'            => self::MAX_DOMAIN_LEN,
            'maxname'              => self::MAX_NAME_LEN,
            'has_entries'          => !empty($list),
            'rows'                 => $rowshtml,
            'str_adduniv'          => get_string('adduniversity',    'local_filtercolourscourses'),
            'str_domain'           => get_string('domain',           'local_filtercolourscourses'),
            'str_univname'         => get_string('university_name',  'local_filtercolourscourses'),
            'str_localcol'         => get_string('local_institution','local_filtercolourscourses'),
            'str_actions'          => get_string('actions',          'moodle'),
            'str_add'              => get_string('add',              'moodle'),
            'str_cancel'           => get_string('cancel',           'moodle'),
            'str_noentries'        => get_string('noentries',        'local_filtercolourscourses'),
            'str_domain_placeholder' => get_string('domain_placeholder', 'local_filtercolourscourses'),
            'str_name_placeholder'   => get_string('name_placeholder',   'local_filtercolourscourses'),
            'help_domain'            => $OUTPUT->help_icon('domain',           'local_filtercolourscourses'),
            'help_univname'          => $OUTPUT->help_icon('university_name',  'local_filtercolourscourses'),
            'help_localcol'          => $OUTPUT->help_icon('local_institution','local_filtercolourscourses'),
            'local_is_empty'         => ($local === ''),
            'str_local_inst_guidance'=> get_string('local_inst_guidance', 'local_filtercolourscourses'),
            'str_unsaved_title'      => get_string('unsaved_title',       'local_filtercolourscourses'),
            'str_unsaved_info'       => get_string('unsaved_info',        'local_filtercolourscourses'),
        ];

        $element = $OUTPUT->render_from_template(
            'local_filtercolourscourses/admin/universities_table',
            $templatecontext
        );

        // Queue AMD init — runs after the page DOM is ready.
        $PAGE->requires->js_call_amd('local_filtercolourscourses/universities_table', 'init', [[
            'widgetId'  => $wid,
            'state'     => ['list' => $list, 'local' => $local],
            'maxDomain' => self::MAX_DOMAIN_LEN,
            'maxName'   => self::MAX_NAME_LEN,
            'strings'   => [
                'islocal'   => get_string('univ_islocal',   'local_filtercolourscourses'),
                'actions'   => get_string('actions',        'moodle'),
                'edit'      => get_string('edit',           'moodle'),
                'del'       => get_string('delete',         'moodle'),
                'required'             => get_string('required',            'moodle'),
                'duplicate'            => get_string('univ_duplicate',      'local_filtercolourscourses'),
                'toolong'              => get_string('univ_toolong',         'local_filtercolourscourses'),
                'confirm_delete_title' => get_string('confirm_delete_title', 'local_filtercolourscourses'),
                'confirm_delete_body'  => get_string('confirm_delete_body',  'local_filtercolourscourses'),
                'confirm_edit_title'    => get_string('confirm_edit_title',    'local_filtercolourscourses'),
                'confirm_edit_body'     => get_string('confirm_edit_body',     'local_filtercolourscourses'),
                'changelog_added'       => get_string('changelog_added',       'local_filtercolourscourses'),
                'changelog_removed'     => get_string('changelog_removed',     'local_filtercolourscourses'),
                'changelog_modified'    => get_string('changelog_modified',    'local_filtercolourscourses'),
                'changelog_local'       => get_string('changelog_local',       'local_filtercolourscourses'),
            ],
        ]]);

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