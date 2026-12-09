<?php
$string['pluginname'] = 'COLOURS Kursfilter';
$string['plugindesc'] = 'Kurs-/Kategorifilter per institution';
$string['institution_suffix'] = 'Institutionens namn';
$string['institution_suffix_desc'] = 'Välj den alliansinstituion som denna Moodle-instans tillhör för filtren';
$string['privacy:metadata'] = 'Insticksprogrammet Filter COLOURS Courses lagrar inga personuppgifter.';
$string['settings'] = 'Inställningar';
$string['manage'] = 'Hantera Filter COLOURS Courses';
$string['introtext'] = '⚠️ Ändringarna träder i kraft efter att användaren har loggat ut och loggat in igen.';

// Universities table setting.
$string['universities_list']      = 'Universitetslista';
$string['universities_list_desc'] = 'Hantera listan över alliansens institutioner och välj vilket som är det lokala (värd-)lärosätet. Användare från det lokala lärosätet ser alla kurser; externa användare ser bara kurser märkta med COLOURS.';
$string['domain']            = 'Domän';
$string['university_name']   = 'Lärosätets namn';
$string['local_institution'] = 'Lokal institution';
$string['noentries']         = 'Inga lärosäten har lagts till ännu.';
$string['univ_required']     = 'Domän och lärosätets namn är obligatoriska.';
$string['univ_duplicate']    = 'Denna domän finns redan i listan.';
$string['univ_toolong']      = 'Domänen får ha högst 100 tecken och namnet högst 200 tecken.';
$string['univ_islocal']      = '(lokal)';
$string['local_inst_current'] = 'Lokal institution';
$string['local_inst_none']    = 'Ingen lokal institution vald. Välj en med alternativknapparna nedan.';
$string['adduniversity']        = 'Lägg till lärosäte i listan';
$string['domain_placeholder']   = 't.ex. mittuniv.se';
$string['name_placeholder']     = 't.ex. Kristianstads Högskola';

// Settings page help texts.
$string['heading_universities']   = 'COLOURS-alliansens lärosäten';
$string['universities_list_help'] = '<p>Använd tabellen nedan för att hantera den fullständiga listan över COLOURS-alliansens institutioner och för att ange vilket som är det <strong>lokala (värd-)</strong>lärosätet för denna Moodle-instans.</p><ul><li><strong>Lokal institution</strong> — användare vars e-postdomän matchar denna post ser <em>alla</em> kurser.</li><li><strong>Externa institutioner</strong> — deras användare ser bara kurser märkta med kategorin COLOURS.</li></ul><p><strong>⚠️ Ändringar träder i kraft efter att berörda användare har loggat ut och loggat in igen.</strong></p>';

// Hjälptexter för kolumnrubriker.
$string['domain_help']            = 'Institutionens e-postdomän (t.ex. <code>mittuniv.se</code>). Används för att identifiera användare baserat på domänen i deras inloggnings-e-postadress.';
$string['university_name_help']   = 'Institutionens fullständiga namn (t.ex. <em>Kristianstads Högskola</em>). Visas för administratörer enbart i identifieringssyfte.';
$string['local_institution_help'] = 'Markerar denna institution som den lokala (värd-)institutionen för denna Moodle-instans. Lokala användare kan se <em>alla</em> kurser; användare från övriga institutioner ser bara kurser märkta med kategorin COLOURS.';

// Confirmation modals.
$string['confirm_delete_title'] = 'Ta bort universitet';
$string['confirm_delete_body']  = 'Är du säker på att du vill ta bort {$a} från listan? Denna åtgärd kan inte ångras.';
$string['confirm_edit_title']   = 'Spara ändringar';
$string['confirm_edit_body']    = 'Är du säker på att du vill spara ändringarna för den här posten?';

// Banner för osparade ändringar.
$string['unsaved_title']      = 'Osparade ändringar';
$string['unsaved_info']       = 'Följande ändringar träder i kraft först efter att du klickar på \"Spara ändringar\".';
$string['changelog_added']    = 'Tillagd';
$string['changelog_removed']  = 'Borttagen';
$string['changelog_modified'] = 'Ändrad';
$string['changelog_local']    = 'Lokal institution satt till';
// Vägledning för lokal institution.
$string['local_inst_guidance'] = 'Ingen lokal institution är ännu vald. Använd radioknappen i kolumnen <strong>Lokal institution</strong> i tabellen nedan för att markera institutionen för denna Moodle-instans och klicka sedan på <strong>Spara ändringar</strong>.';
