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

$string['adduniversity']        = 'Dodaj sveučilište na popis';
$string['changelog_added']    = 'Dodano';
$string['changelog_local']    = 'Lokalna ustanova postavljena na';
$string['changelog_modified'] = 'Izmijenjeno';
$string['changelog_removed']  = 'Uklonjen';
$string['confirm_delete_body']  = 'Jeste li sigurni da želite ukloniti {$a} s popisa? Ova se radnja ne može poništiti.';
$string['confirm_delete_title'] = 'Izbriši sveučilište';
$string['confirm_edit_body']    = 'Jeste li sigurni da želite spremiti izmjene ovog unosa?';
$string['confirm_edit_title']   = 'Spremi promjene';
$string['domain']            = 'Domena';
$string['domain_help']            = 'E-mail domena institucije (npr. <code>mojeuniv.hr</code>). Koristi se za identifikaciju korisnika prema domeni njihove adrese e-pošte.';
$string['domain_placeholder']   = 'npr. mojeuniv.hr';
$string['heading_universities']   = 'Sveučilišta COLOURS saveza';
$string['institution_suffix'] = 'Naziv institucije';
$string['institution_suffix_desc'] = 'Odaberite instituciju saveza kojoj pripada ova Moodle instanca za filtre';
$string['introtext'] = '⚠️ Promjene će stupiti na snagu nakon što se korisnik odjavi i ponovno prijavi.';
$string['local_inst_current'] = 'Lokalna institucija';
$string['local_inst_guidance'] = 'Još nije odabrana lokalna ustanova. Upotrijebite radio-gumb u stupcu <strong>Lokalna ustanova</strong> u tablici u nastavku da označite ustanovu ove Moodle instance, a zatim kliknite <strong>Spremi promjene</strong>.';
$string['local_inst_none']    = 'Nije odabrana lokalna institucija. Odaberite jednu pomoću radio gumba u nastavku.';
$string['local_institution'] = 'Lokalna institucija';
$string['local_institution_help'] = 'Označava ovu instituciju kao lokalnu (domaću) instituciju ove Moodle instance. Lokalni korisnici mogu vidjeti <em>sve</em> kolegije; korisnici ostalih institucija vidjet će samo kolegije označene kategorijom COLOURS.';
$string['manage'] = 'Upravljaj Filter COLOURS Courses';
$string['name_placeholder']     = 'npr. Sveučilište u Osijeku';
$string['noentries']         = 'Još nema dodanih sveučilišta.';
$string['plugindesc'] = 'Filter kolegija/kategorija prema instituciji';
$string['pluginname'] = 'COLOURS Filter Kolegija';
$string['privacy:metadata'] = 'Dodatak Filter COLOURS Courses ne pohranjuje osobne podatke.';
$string['settings'] = 'Postavke';
$string['univ_duplicate']    = 'Ova domena već postoji na popisu.';
$string['univ_islocal']      = '(lokalno)';
$string['univ_required']     = 'Domena i naziv sveučilišta su obavezni.';
$string['univ_toolong']      = 'Domena mora imati manje od 100 znakova, a naziv manje od 200 znakova.';
$string['universities_list']      = 'Popis sveučilišta';
$string['universities_list_desc'] = 'Upravljajte popisom institucija saveza i odaberite koja je lokalna (domaća) institucija. Korisnici lokalne institucije vidjet će sve kolegije; vanjski korisnici vidjet će samo kolegije označene COLOURS oznakom.';
$string['universities_list_help'] = '<p>Koristite tablicu u nastavku za upravljanje potpunim popisom institucija COLOURS saveza i za određivanje koja je <strong>lokalna (domaća)</strong> institucija ove Moodle instance.</p><ul><li><strong>Lokalna institucija</strong> — korisnici čija e-mail domena odgovara ovom unosu vidjet će <em>sve</em> kolegije.</li><li><strong>Vanjske institucije</strong> — njihovi korisnici vidjet će samo kolegije označene kategorijom COLOURS.</li></ul><p><strong>⚠️ Promjene stupaju na snagu nakon što se pogođeni korisnici odjave i ponovno prijave.</strong></p>';
$string['university_name']   = 'Naziv sveučilišta';
$string['university_name_help']   = 'Puni naziv institucije (npr. <em>Sveučilište u Osijeku</em>). Prikazuje se administratorima isključivo u svrhu identifikacije.';
$string['unsaved_info']       = 'Sljedeće promjene stupit će na snagu tek nakon klika na „Spremi promjene“.';
$string['unsaved_title']      = 'Nespremljene promjene';
