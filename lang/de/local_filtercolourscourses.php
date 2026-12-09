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

$string['adduniversity']        = 'Universität hinzufügen zur Liste';
$string['changelog_added']    = 'Hinzugefügt';
$string['changelog_local']    = 'Lokale Institution gesetzt auf';
$string['changelog_modified'] = 'Geändert';
$string['changelog_removed']  = 'Entfernt';
$string['confirm_delete_body']  = 'Möchten Sie {$a} wirklich aus der Liste entfernen? Diese Aktion kann nicht rückgängig gemacht werden.';
$string['confirm_delete_title'] = 'Universität löschen';
$string['confirm_edit_body']    = 'Möchten Sie die Änderungen an diesem Eintrag wirklich speichern?';
$string['confirm_edit_title']   = 'Änderungen speichern';
$string['domain']            = 'Domain';
$string['domain_help']            = 'Die E-Mail-Domain der Einrichtung (z.B. <code>uni-paderborn.de</code>). Dient dazu, Benutzer anhand der Domain ihrer Anmelde-E-Mail-Adresse ihrer Einrichtung zuzuordnen.';
$string['domain_placeholder']   = 'z. B. meineuniv.de';
$string['heading_universities']   = 'Universitäten der COLOURS-Allianz';
$string['institution_suffix'] = 'Name der Einrichtung';
$string['institution_suffix_desc'] = 'Wählen Sie die Allianz-Einrichtung, zu der diese Moodle-Instanz gehört, für die Filter aus';
$string['introtext'] = '⚠️ Die Änderungen werden wirksam, nachdem der Benutzer sich ab- und wieder angemeldet hat.';
$string['local_inst_current'] = 'Lokale Einrichtung';
$string['local_inst_guidance'] = 'Es wurde noch keine lokale Institution ausgewählt. Verwenden Sie das Optionsfeld in der Spalte <strong>Lokale Institution</strong> unten, um die Institution dieser Moodle-Instanz zu markieren, und klicken Sie dann auf <strong>Änderungen speichern</strong>.';
$string['local_inst_none']    = 'Keine lokale Einrichtung ausgewählt. Wählen Sie unten eine über die Optionsfelder aus.';
$string['local_institution'] = 'Lokale Einrichtung';
$string['local_institution_help'] = 'Markiert diese Einrichtung als lokale (Gast-)Einrichtung dieser Moodle-Instanz. Lokale Benutzer sehen <em>alle</em> Kurse; Benutzer aller anderen Einrichtungen sehen nur Kurse, die mit der Kategorie COLOURS gekennzeichnet sind.';
$string['manage'] = 'Filter COLOURS Courses verwalten';
$string['name_placeholder']     = 'z. B. Universität Paderborn';
$string['noentries']         = 'Noch keine Universitäten hinzugefügt.';
$string['plugindesc'] = 'Kurs-/Kategoriefilter nach Einrichtung';
$string['pluginname'] = 'COLOURS Kursfilter';
$string['privacy:metadata'] = 'Das Plugin Filter COLOURS Courses speichert keine personenbezogenen Daten.';
$string['settings'] = 'Einstellungen';
$string['univ_duplicate']    = 'Diese Domain existiert bereits in der Liste.';
$string['univ_islocal']      = '(lokal)';
$string['univ_required']     = 'Domain und Universitätsname sind erforderlich.';
$string['univ_toolong']      = 'Die Domain darf maximal 100 Zeichen und der Name maximal 200 Zeichen lang sein.';
$string['universities_list']      = 'Universitätenliste';
$string['universities_list_desc'] = 'Verwalten Sie die Liste der Allianz-Einrichtungen und wählen Sie aus, welche die lokale (Gast-)Einrichtung ist. Benutzer der lokalen Einrichtung sehen alle Kurse; externe Benutzer sehen nur mit COLOURS gekennzeichnete Kurse.';
$string['universities_list_help'] = '<p>Verwenden Sie die folgende Tabelle, um die vollständige Liste der COLOURS-Allianz-Einrichtungen zu verwalten und festzulegen, welche die <strong>lokale (Gast-)</strong>Einrichtung dieser Moodle-Instanz ist.</p><ul><li><strong>Lokale Einrichtung</strong> — Benutzer, deren E-Mail-Domain mit diesem Eintrag übereinstimmt, sehen <em>alle</em> Kurse.</li><li><strong>Externe Einrichtungen</strong> — deren Benutzer sehen nur Kurse, die mit der Kategorie COLOURS gekennzeichnet sind.</li></ul><p><strong>⚠️ Änderungen treten in Kraft, nachdem sich die betroffenen Benutzer ab- und wieder angemeldet haben.</strong></p>';
$string['university_name']   = 'Universitätsname';
$string['university_name_help']   = 'Der vollständige Anzeigename der Einrichtung (z.B. <em>Universität Paderborn</em>). Wird Administratoren ausschließlich zur Identifikation angezeigt.';
$string['unsaved_info']       = 'Die folgenden Änderungen werden erst nach dem Klicken auf „Änderungen speichern“ wirksam.';
$string['unsaved_title']      = 'Nicht gespeicherte Änderungen';
