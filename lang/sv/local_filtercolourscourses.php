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

$string['adduniversity']        = 'Lägg till lärosäte i listan';
$string['changelog_added']    = 'Tillagd';
$string['changelog_local']    = 'Lokal institution satt till';
$string['changelog_modified'] = 'Ändrad';
$string['changelog_removed']  = 'Borttagen';
$string['confirm_delete_body']  = 'Är du säker på att du vill ta bort {$a} från listan? Denna åtgärd kan inte ångras.';
$string['confirm_delete_title'] = 'Ta bort universitet';
$string['confirm_edit_body']    = 'Är du säker på att du vill spara ändringarna för den här posten?';
$string['confirm_edit_title']   = 'Spara ändringar';
$string['domain']            = 'Domän';
$string['domain_help']            = 'Institutionens e-postdomän (t.ex. <code>mittuniv.se</code>). Används för att identifiera användare baserat på domänen i deras inloggnings-e-postadress.';
$string['domain_placeholder']   = 't.ex. mittuniv.se';
$string['heading_universities']   = 'COLOURS-alliansens lärosäten';
$string['institution_suffix'] = 'Institutionens namn';
$string['institution_suffix_desc'] = 'Välj den alliansinstituion som denna Moodle-instans tillhör för filtren';
$string['introtext'] = '⚠️ Ändringarna träder i kraft efter att användaren har loggat ut och loggat in igen.';
$string['local_inst_current'] = 'Lokal institution';
$string['local_inst_guidance'] = 'Ingen lokal institution är ännu vald. Använd radioknappen i kolumnen <strong>Lokal institution</strong> i tabellen nedan för att markera institutionen för denna Moodle-instans och klicka sedan på <strong>Spara ändringar</strong>.';
$string['local_inst_none']    = 'Ingen lokal institution vald. Välj en med alternativknapparna nedan.';
$string['local_institution'] = 'Lokal institution';
$string['local_institution_help'] = 'Markerar denna institution som den lokala (värd-)institutionen för denna Moodle-instans. Lokala användare kan se <em>alla</em> kurser; användare från övriga institutioner ser bara kurser märkta med kategorin COLOURS.';
$string['manage'] = 'Hantera Filter COLOURS Courses';
$string['name_placeholder']     = 't.ex. Kristianstads Högskola';
$string['noentries']         = 'Inga lärosäten har lagts till ännu.';
$string['plugindesc'] = 'Kurs-/Kategorifilter per institution';
$string['pluginname'] = 'COLOURS Kursfilter';
$string['privacy:metadata'] = 'Insticksprogrammet Filter COLOURS Courses lagrar inga personuppgifter.';
$string['settings'] = 'Inställningar';
$string['univ_duplicate']    = 'Denna domän finns redan i listan.';
$string['univ_islocal']      = '(lokal)';
$string['univ_required']     = 'Domän och lärosätets namn är obligatoriska.';
$string['univ_toolong']      = 'Domänen får ha högst 100 tecken och namnet högst 200 tecken.';
$string['universities_list']      = 'Universitetslista';
$string['universities_list_desc'] = 'Hantera listan över alliansens institutioner och välj vilket som är det lokala (värd-)lärosätet. Användare från det lokala lärosätet ser alla kurser; externa användare ser bara kurser märkta med COLOURS.';
$string['universities_list_help'] = '<p>Använd tabellen nedan för att hantera den fullständiga listan över COLOURS-alliansens institutioner och för att ange vilket som är det <strong>lokala (värd-)</strong>lärosätet för denna Moodle-instans.</p><ul><li><strong>Lokal institution</strong> — användare vars e-postdomän matchar denna post ser <em>alla</em> kurser.</li><li><strong>Externa institutioner</strong> — deras användare ser bara kurser märkta med kategorin COLOURS.</li></ul><p><strong>⚠️ Ändringar träder i kraft efter att berörda användare har loggat ut och loggat in igen.</strong></p>';
$string['university_name']   = 'Lärosätets namn';
$string['university_name_help']   = 'Institutionens fullständiga namn (t.ex. <em>Kristianstads Högskola</em>). Visas för administratörer enbart i identifieringssyfte.';
$string['unsaved_info']       = 'Följande ändringar träder i kraft först efter att du klickar på \"Spara ändringar\".';
$string['unsaved_title']      = 'Osparade ändringar';
