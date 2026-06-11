<?php
$string['pluginname'] = 'COLOURS Kursfilter';
$string['plugindesc'] = 'Kurs-/Kategoriefilter nach Einrichtung';
$string['institution_suffix'] = 'Name der Einrichtung';
$string['institution_suffix_desc'] = 'Wählen Sie die Allianz-Einrichtung, zu der diese Moodle-Instanz gehört, für die Filter aus';
$string['privacy:metadata'] = 'Das Plugin Filter COLOURS Courses speichert keine personenbezogenen Daten.';
$string['settings'] = 'Einstellungen';
$string['manage'] = 'Filter COLOURS Courses verwalten';
$string['introtext'] = '⚠️ Die Änderungen werden wirksam, nachdem der Benutzer sich ab- und wieder angemeldet hat.';

// Universities table setting.
$string['universities_list']      = 'Universitätenliste';
$string['universities_list_desc'] = 'Verwalten Sie die Liste der Allianz-Einrichtungen und wählen Sie aus, welche die lokale (Gast-)Einrichtung ist. Benutzer der lokalen Einrichtung sehen alle Kurse; externe Benutzer sehen nur mit COLOURS gekennzeichnete Kurse.';
$string['domain']            = 'Domain';
$string['university_name']   = 'Universitätsname';
$string['local_institution'] = 'Lokale Einrichtung';
$string['noentries']         = 'Noch keine Universitäten hinzugefügt.';
$string['univ_required']     = 'Domain und Universitätsname sind erforderlich.';
$string['univ_duplicate']    = 'Diese Domain existiert bereits in der Liste.';
$string['univ_toolong']      = 'Die Domain darf maximal 100 Zeichen und der Name maximal 200 Zeichen lang sein.';
$string['univ_islocal']      = '(lokal)';
$string['local_inst_current'] = 'Lokale Einrichtung';
$string['local_inst_none']    = 'Keine lokale Einrichtung ausgewählt. Wählen Sie unten eine über die Optionsfelder aus.';
$string['adduniversity']        = 'Universität hinzufügen zur Liste';
$string['domain_placeholder']   = 'z. B. meineuniv.de';
$string['name_placeholder']     = 'z. B. Universität Paderborn';

// Settings page help texts.
$string['heading_universities']   = 'Universitäten der COLOURS-Allianz';
$string['universities_list_help'] = '<p>Verwenden Sie die folgende Tabelle, um die vollständige Liste der COLOURS-Allianz-Einrichtungen zu verwalten und festzulegen, welche die <strong>lokale (Gast-)</strong>Einrichtung dieser Moodle-Instanz ist.</p><ul><li><strong>Lokale Einrichtung</strong> — Benutzer, deren E-Mail-Domain mit diesem Eintrag übereinstimmt, sehen <em>alle</em> Kurse.</li><li><strong>Externe Einrichtungen</strong> — deren Benutzer sehen nur Kurse, die mit der Kategorie COLOURS gekennzeichnet sind.</li></ul><p><strong>⚠️ Änderungen treten in Kraft, nachdem sich die betroffenen Benutzer ab- und wieder angemeldet haben.</strong></p>';

// Spaltenüberschriften-Hilfetexte.
$string['domain_help']            = 'Die E-Mail-Domain der Einrichtung (z.B. <code>uni-paderborn.de</code>). Dient dazu, Benutzer anhand der Domain ihrer Anmelde-E-Mail-Adresse ihrer Einrichtung zuzuordnen.';
$string['university_name_help']   = 'Der vollständige Anzeigename der Einrichtung (z.B. <em>Universität Paderborn</em>). Wird Administratoren ausschließlich zur Identifikation angezeigt.';
$string['local_institution_help'] = 'Markiert diese Einrichtung als lokale (Gast-)Einrichtung dieser Moodle-Instanz. Lokale Benutzer sehen <em>alle</em> Kurse; Benutzer aller anderen Einrichtungen sehen nur Kurse, die mit der Kategorie COLOURS gekennzeichnet sind.';

// Confirmation modals.
$string['confirm_delete_title'] = 'Universität löschen';
$string['confirm_delete_body']  = 'Möchten Sie {$a} wirklich aus der Liste entfernen? Diese Aktion kann nicht rückgängig gemacht werden.';
$string['confirm_edit_title']   = 'Änderungen speichern';
$string['confirm_edit_body']    = 'Möchten Sie die Änderungen an diesem Eintrag wirklich speichern?';

// Banner: Nicht gespeicherte Änderungen.
$string['unsaved_title']      = 'Nicht gespeicherte Änderungen';
$string['unsaved_info']       = 'Die folgenden Änderungen werden erst nach dem Klicken auf „Änderungen speichern“ wirksam.';
$string['changelog_added']    = 'Hinzugefügt';
$string['changelog_removed']  = 'Entfernt';
$string['changelog_modified'] = 'Geändert';
$string['changelog_local']    = 'Lokale Institution gesetzt auf';
// Hinweis zur lokalen Institution.
$string['local_inst_guidance'] = 'Es wurde noch keine lokale Institution ausgewählt. Verwenden Sie das Optionsfeld in der Spalte <strong>Lokale Institution</strong> unten, um die Institution dieser Moodle-Instanz zu markieren, und klicken Sie dann auf <strong>Änderungen speichern</strong>.';
