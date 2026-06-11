<?php
$string['pluginname'] = 'Filter COLOURS Courses';
$string['plugindesc'] = 'Course/Category filter by institution';
$string['institution_suffix'] = 'Institution name';
$string['institution_suffix_desc'] = 'Select the alliance institution to which this Moodle instance belongs for the filters';
$string['privacy:metadata'] = 'The Filter Colours Courses plugin does not store any personal data.';
$string['settings'] = 'Settings';
$string['manage'] = 'Manage Filter Colours Courses';
$string['introtext'] = '⚠️ The changes will take effect after the user logs out and logs back in.';

// Universities table setting.
$string['universities_list']      = 'Universities list';
// $string['universities_list_desc'] = 'Manage the list of alliance institutions and select which one is the local (host) institution. The local institution\'s users will see all courses; external users will only see COLOURS-tagged courses.';
$string['domain']            = 'Domain';
$string['university_name']   = 'University name';
$string['local_institution'] = 'Local institution';
$string['noentries']         = 'No universities added yet.';
$string['univ_required']     = 'Domain and university name are required.';
$string['univ_duplicate']    = 'This domain already exists in the list.';
$string['univ_toolong']      = 'Domain must be under 100 characters and name under 200 characters.';
$string['univ_islocal']      = '(local)';
$string['local_inst_current'] = 'Local institution';
$string['local_inst_none']    = 'No local institution selected. Choose one using the radio buttons below.';
$string['adduniversity']        = 'Add university';
$string['domain_placeholder']   = 'e.g. uni-paderborn.de';
$string['name_placeholder']     = 'e.g. Paderborn University';

// Settings page help texts.
$string['desc_universities_info']    = '<p>Use the table below to manage the full list of COLOURS alliance institutions and to designate which one is the <strong>local (host)</strong> institution for this Moodle instance.</p><ul><li><strong>Local institution</strong> — users whose e-mail domain matches this entry will see <em>all</em> courses.</li><li><strong>External institutions</strong> — their users will only see courses tagged with the COLOURS category.</li></ul><p><strong>⚠️ Changes take effect after the affected users log out and log back in.</strong></p><hr>';
$string['universities_list_help'] = '<p>Use the table below to manage the full list of COLOURS alliance institutions and to designate which one is the <strong>local (host)</strong> institution for this Moodle instance.</p><ul><li><strong>Local institution</strong> — users whose e-mail domain matches this entry will see <em>all</em> courses.</li><li><strong>External institutions</strong> — their users will only see courses tagged with the COLOURS category.</li></ul><p><strong>⚠️ Changes take effect after the affected users log out and log back in.</strong></p>';
$string['domain_help']            = 'The e-mail domain of the institution (e.g. <code>uni-paderborn.de</code>). Used to match users to their institution based on their login e-mail address domain.';
$string['university_name_help']   = 'The full display name of the institution (e.g. <em>Paderborn University</em>). Shown to administrators for identification purposes only.';
$string['local_institution_help'] = 'Mark this institution as the local (host) institution for this Moodle instance. Local users see <em>all</em> courses; users from all other institutions see only courses tagged with the COLOURS category.';

// Delete/edit confirmation modals.
$string['confirm_delete_title'] = 'Delete university';
$string['confirm_delete_body']  = 'Are you sure you want to remove {$a} from the list? This action cannot be undone.';
$string['confirm_edit_title']   = 'Save changes';
$string['confirm_edit_body']    = 'Are you sure you want to save the changes to this entry?';

// Unsaved-changes banner.
$string['unsaved_title']      = 'Unsaved changes';
$string['unsaved_info']       = 'The following changes will take effect only after clicking "Save changes".';
$string['changelog_added']    = 'Added';
$string['changelog_removed']  = 'Removed';
$string['changelog_modified'] = 'Modified';
$string['changelog_local']    = 'Local institution set to';

// First-install guidance alert.
$string['local_inst_guidance'] = 'No local institution has been selected yet. Use the radio button in the <strong>Local institution</strong> column below to mark the institution belonging to this Moodle instance, then click <strong>Save changes</strong>.';