<?php
$string['pluginname'] = 'Filtr Kursów COLOURS';
$string['plugindesc'] = 'Filtr kursów/kategorii według instytucji';
$string['institution_suffix'] = 'Nazwa instytucji';
$string['institution_suffix_desc'] = 'Wybierz instytucję sojuszu, do której należy ta instancja Moodle, dla filtrów';
$string['privacy:metadata'] = 'Wtyczka Filter COLOURS Courses nie przechowuje żadnych danych osobowych.';
$string['settings'] = 'Ustawienia';
$string['manage'] = 'Zarządzaj Filter COLOURS Courses';
$string['introtext'] = '⚠️ Zmiany wejdą w życie po wylogowaniu się i ponownym zalogowaniu użytkownika.';

// Universities table setting.
$string['universities_list']      = 'Lista uczelni';
$string['universities_list_desc'] = 'Zarządzaj listą instytucji sojuszu i wybierz, która jest instytucją lokalną (gospodarzem). Użytkownicy instytucji lokalnej zobaczą wszystkie kursy; użytkownicy zewnętrzni zobaczą tylko kursy oznaczone COLOURS.';
$string['domain']            = 'Domena';
$string['university_name']   = 'Nazwa uczelni';
$string['local_institution'] = 'Instytucja lokalna';
$string['noentries']         = 'Nie dodano jeszcze żadnych uczelni.';
$string['univ_required']     = 'Domena i nazwa uczelni są wymagane.';
$string['univ_duplicate']    = 'Ta domena już istnieje na liście.';
$string['univ_toolong']      = 'Domena musi mieć mniej niż 100 znaków, a nazwa mniej niż 200 znaków.';
$string['univ_islocal']      = '(lokalna)';
$string['local_inst_current'] = 'Instytucja lokalna';
$string['local_inst_none']    = 'Nie wybrano instytucji lokalnej. Wybierz ją za pomocą przycisków opcji poniżej.';
$string['adduniversity']        = 'Dodaj uczelnię do listy';
$string['domain_placeholder']   = 'np. mojauniv.pl';
$string['name_placeholder']     = 'np. Akademia im. Jana Długosza w Częstochowie';

// Settings page help texts.
$string['heading_universities']   = 'Uczelnie Sojuszu COLOURS';
$string['universities_list_help'] = '<p>Użyj poniższej tabeli, aby zarządzać pełną listą instytucji sojuszu COLOURS i wyznaczyć, która jest instytucją <strong>lokalną (gospodarzem)</strong> tej instancji Moodle.</p><ul><li><strong>Instytucja lokalna</strong> — użytkownicy, których domena e-mail pasuje do tego wpisu, zobaczą <em>wszystkie</em> kursy.</li><li><strong>Instytucje zewnętrzne</strong> — ich użytkownicy zobaczą tylko kursy oznaczone kategorią COLOURS.</li></ul><p><strong>⚠️ Zmiany wchodzą w życie po wylogowaniu się i ponownym zalogowaniu przez użytkowników.</strong></p>';

// Teksty pomocy dla nagłówków kolumn.
$string['domain_help']            = 'Domena e-mail instytucji (np. <code>mojauniv.pl</code>). Służy do identyfikacji użytkowników na podstawie domeny ich adresu e-mail.';
$string['university_name_help']   = 'Pełna nazwa instytucji (np. <em>Uniwersytet w Częstochowie</em>). Wyświetlana administratorom wyłącznie w celach identyfikacyjnych.';
$string['local_institution_help'] = 'Oznacza tę instytucję jako lokalną (gospodarz) instancję Moodle. Lokalni użytkownicy będą widzieć <em>wszystkie</em> kursy; użytkownicy pozostałych instytucji będą widzieć tylko kursy oznaczone kategorią COLOURS.';

// Confirmation modals.
$string['confirm_delete_title'] = 'Usuń uczelnię';
$string['confirm_delete_body']  = 'Czy na pewno chcesz usunąć {$a} z listy? Tej operacji nie można cofnąć.';
$string['confirm_edit_title']   = 'Zapisz zmiany';
$string['confirm_edit_body']    = 'Czy na pewno chcesz zapisać zmiany w tym wpisie?';

// Baner niezapisanych zmian.
$string['unsaved_title']      = 'Niezapisane zmiany';
$string['unsaved_info']       = 'Poniższe zmiany zostaną zastosowane dopiero po kliknięciu \u201eZapisz zmiany\u201c.';
$string['changelog_added']    = 'Dodano';
$string['changelog_removed']  = 'Usunięto';
$string['changelog_modified'] = 'Zmieniono';
$string['changelog_local']    = 'Lokalna instytucja ustawiona na';
// Wskazówka dotycząca lokalnej instytucji.
$string['local_inst_guidance'] = 'Nie wybrano jeszcze lokalnej instytucji. Użyj przycisku opcji w kolumnie <strong>Lokalna instytucja</strong> w poniższej tabeli, aby oznaczyć instytucję tej instancji Moodle, a następnie kliknij <strong>Zapisz zmiany</strong>.';
