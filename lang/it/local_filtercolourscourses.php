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

$string['adduniversity']        = 'Aggiungi università a la lista';
$string['changelog_added']    = 'Aggiunto';
$string['changelog_local']    = 'Istituzione locale impostata su';
$string['changelog_modified'] = 'Modificato';
$string['changelog_removed']  = 'Rimosso';
$string['confirm_delete_body']  = "Sei sicuro di voler rimuovere {\$a} dall'elenco? Questa azione non può essere annullata.";
$string['confirm_delete_title'] = 'Elimina università';
$string['confirm_edit_body']    = 'Sei sicuro di voler salvare le modifiche a questa voce?';
$string['confirm_edit_title']   = 'Salva modifiche';
$string['domain']            = 'Dominio';
$string['domain_help']            = "Il dominio e-mail dell'istituzione (es. <code>miauniv.it</code>). Utilizzato per identificare gli utenti in base al dominio del loro indirizzo e-mail di accesso.";
$string['domain_placeholder']   = 'es. miauniv.it';
$string['heading_universities']   = 'Università dell\'Alleanza COLOURS';
$string['institution_suffix'] = 'Nome dell\'istituzione';
$string['institution_suffix_desc'] = 'Selezionare l\'istituzione dell\'alleanza a cui appartiene questa istanza Moodle per i filtri';
$string['introtext'] = '⚠️ Le modifiche avranno effetto dopo che l\'utente si sarà disconnesso e riconnesso.';
$string['local_inst_current'] = 'Istituzione locale';
$string['local_inst_guidance'] = 'Nessuna istituzione locale è ancora selezionata. Utilizzare il pulsante radio nella colonna <strong>Istituzione locale</strong> della tabella sottostante per contrassegnare l\'istituzione di questa istanza Moodle, quindi fare clic su <strong>Salva modifiche</strong>.';
$string['local_inst_none']    = 'Nessuna istituzione locale selezionata. Sceglierne una tramite i pulsanti di opzione qui sotto.';
$string['local_institution'] = 'Istituzione locale';
$string['local_institution_help'] = "Contrassegna questa istituzione come istituzione locale (ospitante) di questa istanza Moodle. Gli utenti locali possono vedere <em>tutti</em> i corsi; gli utenti delle altre istituzioni vedranno solo i corsi contrassegnati con la categoria COLOURS.";
$string['manage'] = 'Gestisci Filter COLOURS Courses';
$string['name_placeholder']     = 'es. Università di Ferrara';
$string['noentries']         = 'Nessuna università ancora aggiunta.';
$string['plugindesc'] = 'Filtro Corsi/Categorie per istituzione';
$string['pluginname'] = 'Filtro Corsi COLOURS';
$string['privacy:metadata'] = 'Il plugin Filter COLOURS Courses non memorizza dati personali.';
$string['settings'] = 'Impostazioni';
$string['univ_duplicate']    = 'Questo dominio esiste già nell\'elenco.';
$string['univ_islocal']      = '(locale)';
$string['univ_required']     = 'Il dominio e il nome dell\'università sono obbligatori.';
$string['univ_toolong']      = 'Il dominio deve essere inferiore a 100 caratteri e il nome inferiore a 200 caratteri.';
$string['universities_list']      = 'Elenco università';
$string['universities_list_desc'] = 'Gestire l\'elenco delle istituzioni dell\'alleanza e selezionare quale è l\'istituzione locale (ospitante). Gli utenti dell\'istituzione locale vedranno tutti i corsi; gli utenti esterni vedranno solo i corsi contrassegnati con COLOURS.';
$string['universities_list_help'] = '<p>Utilizzare la tabella seguente per gestire l\'elenco completo delle istituzioni dell\'alleanza COLOURS e per designare quale è l\'istituzione <strong>locale (ospitante)</strong> di questa istanza Moodle.</p><ul><li><strong>Istituzione locale</strong> — gli utenti il cui dominio e-mail corrisponde a questa voce vedranno <em>tutti</em> i corsi.</li><li><strong>Istituzioni esterne</strong> — i loro utenti vedranno solo i corsi contrassegnati con la categoria COLOURS.</li></ul><p><strong>⚠️ Le modifiche hanno effetto dopo che gli utenti interessati si sono disconnessi e riconnessi.</strong></p>';
$string['university_name']   = 'Nome dell\'università';
$string['university_name_help']   = "Il nome completo dell'istituzione (es. <em>Università di Ferrara</em>). Visualizzato agli amministratori solo per scopi identificativi.";
$string['unsaved_info']       = 'Le seguenti modifiche avranno effetto solo dopo aver fatto clic su «Salva modifiche».';
$string['unsaved_title']      = 'Modifiche non salvate';
