<?php
$string['pluginname'] = 'COLOURS Filter Kolegija';
$string['plugindesc'] = 'Filter kolegija/kategorija prema instituciji';
$string['institution_suffix'] = 'Naziv institucije';
$string['institution_suffix_desc'] = 'Odaberite instituciju saveza kojoj pripada ova Moodle instanca za filtre';
$string['privacy:metadata'] = 'Dodatak Filter COLOURS Courses ne pohranjuje osobne podatke.';
$string['settings'] = 'Postavke';
$string['manage'] = 'Upravljaj Filter COLOURS Courses';
$string['introtext'] = '⚠️ Promjene će stupiti na snagu nakon što se korisnik odjavi i ponovno prijavi.';

// Universities table setting.
$string['universities_list']      = 'Popis sveučilišta';
$string['universities_list_desc'] = 'Upravljajte popisom institucija saveza i odaberite koja je lokalna (domaća) institucija. Korisnici lokalne institucije vidjet će sve kolegije; vanjski korisnici vidjet će samo kolegije označene COLOURS oznakom.';
$string['domain']            = 'Domena';
$string['university_name']   = 'Naziv sveučilišta';
$string['local_institution'] = 'Lokalna institucija';
$string['noentries']         = 'Još nema dodanih sveučilišta.';
$string['univ_required']     = 'Domena i naziv sveučilišta su obavezni.';
$string['univ_duplicate']    = 'Ova domena već postoji na popisu.';
$string['univ_toolong']      = 'Domena mora imati manje od 100 znakova, a naziv manje od 200 znakova.';
$string['univ_islocal']      = '(lokalno)';
$string['local_inst_current'] = 'Lokalna institucija';
$string['local_inst_none']    = 'Nije odabrana lokalna institucija. Odaberite jednu pomoću radio gumba u nastavku.';
$string['adduniversity']        = 'Dodaj sveučilište na popis';
$string['domain_placeholder']   = 'npr. mojeuniv.hr';
$string['name_placeholder']     = 'npr. Sveučilište u Osijeku';

// Settings page help texts.
$string['heading_universities']   = 'Sveučilišta COLOURS saveza';
$string['universities_list_help'] = '<p>Koristite tablicu u nastavku za upravljanje potpunim popisom institucija COLOURS saveza i za određivanje koja je <strong>lokalna (domaća)</strong> institucija ove Moodle instance.</p><ul><li><strong>Lokalna institucija</strong> — korisnici čija e-mail domena odgovara ovom unosu vidjet će <em>sve</em> kolegije.</li><li><strong>Vanjske institucije</strong> — njihovi korisnici vidjet će samo kolegije označene kategorijom COLOURS.</li></ul><p><strong>⚠️ Promjene stupaju na snagu nakon što se pogođeni korisnici odjave i ponovno prijave.</strong></p>';

// Tekstovi pomoći za zaglavlja stupaca.
$string['domain_help']            = 'E-mail domena institucije (npr. <code>mojeuniv.hr</code>). Koristi se za identifikaciju korisnika prema domeni njihove adrese e-pošte.';
$string['university_name_help']   = 'Puni naziv institucije (npr. <em>Sveučilište u Osijeku</em>). Prikazuje se administratorima isključivo u svrhu identifikacije.';
$string['local_institution_help'] = 'Označava ovu instituciju kao lokalnu (domaću) instituciju ove Moodle instance. Lokalni korisnici mogu vidjeti <em>sve</em> kolegije; korisnici ostalih institucija vidjet će samo kolegije označene kategorijom COLOURS.';

// Confirmation modals.
$string['confirm_delete_title'] = 'Izbriši sveučilište';
$string['confirm_delete_body']  = 'Jeste li sigurni da želite ukloniti {$a} s popisa? Ova se radnja ne može poništiti.';
$string['confirm_edit_title']   = 'Spremi promjene';
$string['confirm_edit_body']    = 'Jeste li sigurni da želite spremiti izmjene ovog unosa?';

// Banner nespremljenih promjena.
$string['unsaved_title']      = 'Nespremljene promjene';
$string['unsaved_info']       = 'Sljedeće promjene stupit će na snagu tek nakon klika na „Spremi promjene“.';
$string['changelog_added']    = 'Dodano';
$string['changelog_removed']  = 'Uklonjen';
$string['changelog_modified'] = 'Izmijenjeno';
$string['changelog_local']    = 'Lokalna ustanova postavljena na';
// Upute za lokalnu ustanovu.
$string['local_inst_guidance'] = 'Još nije odabrana lokalna ustanova. Upotrijebite radio-gumb u stupcu <strong>Lokalna ustanova</strong> u tablici u nastavku da označite ustanovu ove Moodle instance, a zatim kliknite <strong>Spremi promjene</strong>.';
