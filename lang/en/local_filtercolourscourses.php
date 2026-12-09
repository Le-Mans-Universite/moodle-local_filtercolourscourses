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
 * Web settings template plugin related strings
 *
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @author     Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['adduniversity']        = 'Add university';
$string['changelog_added']    = 'Added';
$string['changelog_local']    = 'Local institution set to';
$string['changelog_modified'] = 'Modified';
$string['changelog_removed']  = 'Removed';
$string['confirm_delete_body']  = 'Are you sure you want to remove {$a} from the list? This action cannot be undone.';
$string['confirm_delete_title'] = 'Delete university';
$string['confirm_edit_body']    = 'Are you sure you want to save the changes to this entry?';
$string['confirm_edit_title']   = 'Save changes';
$string['desc_universities_info']    = '<p>Use the table below to manage the full list of COLOURS alliance institutions and to designate which one is the <strong>local (host)</strong> institution for this Moodle instance.</p><ul><li><strong>Local institution</strong> — users whose e-mail domain matches this entry will see <em>all</em> courses.</li><li><strong>External institutions</strong> — their users will only see courses tagged with the COLOURS category.</li></ul><p><strong>⚠️ Changes take effect after the affected users log out and log back in.</strong></p><hr>';
$string['domain']            = 'Domain';
$string['domain_attribute'] = 'Identity attribute name';
$string['domain_attribute_desc'] = 'Server variable holding the user@domain identity released by the identity provider.';
$string['domain_attribute_help'] = 'Name of the server variable that holds the <code>user@domain</code> identity released by the identity provider. The part after the @ is the user\'s institution domain. Used by the "Automatic" and "Identity attribute" sources.';
$string['domain_help']            = 'The e-mail domain of the institution (e.g. <code>uni-paderborn.de</code>). Used to match users to their institution based on their login e-mail address domain.';
$string['domain_placeholder']   = 'e.g. uni-paderborn.de';
$string['domain_source'] = 'User domain source';
$string['domain_source_attribute'] = 'Identity attribute (eppn)';
$string['domain_source_auto'] = 'Automatic (companion plugin, then identity attribute)';
$string['domain_source_desc'] = 'Where the institution domain of a user is read from at login. "Automatic" uses the Shibboleth Username Fix plugin when present and otherwise the identity attribute.';
$string['domain_source_email'] = 'E-mail address domain';
$string['domain_source_help'] = '<p>Where the institution domain of a user is read from at login. It is compared with the local institution selected in the table above: users of the local institution see all courses, all others only courses tagged COLOURS.</p><ul><li><strong>Automatic</strong>: the value set by the Shibboleth Username Fix plugin if it is installed, otherwise the domain of the identity attribute.</li><li><strong>Companion plugin session value only</strong>: only the value set by Shibboleth Username Fix.</li><li><strong>Identity attribute</strong>: the domain of the identity attribute released by the identity provider during the Shibboleth login.</li><li><strong>E-mail address domain</strong>: the domain of the user\'s e-mail. Less reliable, because it can be changed in the profile.</li></ul><p>If no domain can be determined the user is not filtered.</p>';
$string['domain_source_session'] = 'Companion plugin session value only';
$string['institution_suffix'] = 'Institution name';
$string['institution_suffix_desc'] = 'Select the alliance institution to which this Moodle instance belongs for the filters';
$string['introtext'] = '⚠️ The changes will take effect after the user logs out and logs back in.';
$string['local_inst_current'] = 'Local institution';
$string['local_inst_guidance'] = 'No local institution has been selected yet. Use the radio button in the <strong>Local institution</strong> column below to mark the institution belonging to this Moodle instance, then click <strong>Save changes</strong>.';
$string['local_inst_none']    = 'No local institution selected. Choose one using the radio buttons below.';
$string['local_institution'] = 'Local institution';
$string['local_institution_help'] = 'Mark this institution as the local (host) institution for this Moodle instance. Local users see <em>all</em> courses; users from all other institutions see only courses tagged with the COLOURS category.';
$string['manage'] = 'Manage Filter Colours Courses';
$string['name_placeholder']     = 'e.g. Paderborn University';
$string['noentries']         = 'No universities added yet.';
$string['plugindesc'] = 'Course/Category filter by institution';
$string['pluginname'] = 'Filter COLOURS Courses';
$string['privacy:metadata'] = 'The Filter Colours Courses plugin does not store any personal data.';
$string['settings'] = 'Settings';
$string['univ_duplicate']    = 'This domain already exists in the list.';
$string['univ_islocal']      = '(local)';
$string['univ_required']     = 'Domain and university name are required.';
$string['univ_toolong']      = 'Domain must be under 100 characters and name under 200 characters.';
$string['universities_list']      = 'Universities list';
$string['universities_list_help'] = '<p>Use the table below to manage the full list of COLOURS alliance institutions and to designate which one is the <strong>local (host)</strong> institution for this Moodle instance.</p><ul><li><strong>Local institution</strong> — users whose e-mail domain matches this entry will see <em>all</em> courses.</li><li><strong>External institutions</strong> — their users will only see courses tagged with the COLOURS category.</li></ul><p><strong>⚠️ Changes take effect after the affected users log out and log back in.</strong></p>';
$string['university_name']   = 'University name';
$string['university_name_help']   = 'The full display name of the institution (e.g. <em>Paderborn University</em>). Shown to administrators for identification purposes only.';
$string['unsaved_info']       = 'The following changes will take effect only after clicking "Save changes".';
$string['unsaved_title']      = 'Unsaved changes';
