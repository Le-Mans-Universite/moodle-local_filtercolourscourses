<?php
$string['pluginname'] = 'Filtro Corsi COLOURS';
$string['plugindesc'] = 'Filtro Corsi/Categorie per istituzione';
$string['institution_suffix'] = 'Nome dell\'istituzione';
$string['institution_suffix_desc'] = 'Selezionare l\'istituzione dell\'alleanza a cui appartiene questa istanza Moodle per i filtri';
$string['privacy:metadata'] = 'Il plugin Filter COLOURS Courses non memorizza dati personali.';
$string['settings'] = 'Impostazioni';
$string['manage'] = 'Gestisci Filter COLOURS Courses';
$string['introtext'] = '⚠️ Le modifiche avranno effetto dopo che l\'utente si sarà disconnesso e riconnesso.';

// Universities table setting.
$string['universities_list']      = 'Elenco università';
$string['universities_list_desc'] = 'Gestire l\'elenco delle istituzioni dell\'alleanza e selezionare quale è l\'istituzione locale (ospitante). Gli utenti dell\'istituzione locale vedranno tutti i corsi; gli utenti esterni vedranno solo i corsi contrassegnati con COLOURS.';
$string['domain']            = 'Dominio';
$string['university_name']   = 'Nome dell\'università';
$string['local_institution'] = 'Istituzione locale';
$string['noentries']         = 'Nessuna università ancora aggiunta.';
$string['univ_required']     = 'Il dominio e il nome dell\'università sono obbligatori.';
$string['univ_duplicate']    = 'Questo dominio esiste già nell\'elenco.';
$string['univ_toolong']      = 'Il dominio deve essere inferiore a 100 caratteri e il nome inferiore a 200 caratteri.';
$string['univ_islocal']      = '(locale)';
$string['local_inst_current'] = 'Istituzione locale';
$string['local_inst_none']    = 'Nessuna istituzione locale selezionata. Sceglierne una tramite i pulsanti di opzione qui sotto.';
$string['adduniversity']        = 'Aggiungi università a la lista';
$string['domain_placeholder']   = 'es. miauniv.it';
$string['name_placeholder']     = 'es. Università di Ferrara';

// Settings page help texts.
$string['heading_universities']   = 'Università dell\'Alleanza COLOURS';
$string['universities_list_help'] = '<p>Utilizzare la tabella seguente per gestire l\'elenco completo delle istituzioni dell\'alleanza COLOURS e per designare quale è l\'istituzione <strong>locale (ospitante)</strong> di questa istanza Moodle.</p><ul><li><strong>Istituzione locale</strong> — gli utenti il cui dominio e-mail corrisponde a questa voce vedranno <em>tutti</em> i corsi.</li><li><strong>Istituzioni esterne</strong> — i loro utenti vedranno solo i corsi contrassegnati con la categoria COLOURS.</li></ul><p><strong>⚠️ Le modifiche hanno effetto dopo che gli utenti interessati si sono disconnessi e riconnessi.</strong></p>';

// Testi di aiuto per le intestazioni di colonna.
$string['domain_help']            = "Il dominio e-mail dell'istituzione (es. <code>miauniv.it</code>). Utilizzato per identificare gli utenti in base al dominio del loro indirizzo e-mail di accesso.";
$string['university_name_help']   = "Il nome completo dell'istituzione (es. <em>Università di Ferrara</em>). Visualizzato agli amministratori solo per scopi identificativi.";
$string['local_institution_help'] = "Contrassegna questa istituzione come istituzione locale (ospitante) di questa istanza Moodle. Gli utenti locali possono vedere <em>tutti</em> i corsi; gli utenti delle altre istituzioni vedranno solo i corsi contrassegnati con la categoria COLOURS.";
// Confirmation modals.
$string['confirm_delete_title'] = 'Elimina università';
$string['confirm_delete_body']  = "Sei sicuro di voler rimuovere {\$a} dall'elenco? Questa azione non può essere annullata.";
$string['confirm_edit_title']   = 'Salva modifiche';
$string['confirm_edit_body']    = 'Sei sicuro di voler salvare le modifiche a questa voce?';
// Banner per le modifiche non salvate.
$string['unsaved_title']      = 'Modifiche non salvate';
$string['unsaved_info']       = 'Le seguenti modifiche avranno effetto solo dopo aver fatto clic su «Salva modifiche».';
$string['changelog_added']    = 'Aggiunto';
$string['changelog_removed']  = 'Rimosso';
$string['changelog_modified'] = 'Modificato';
$string['changelog_local']    = 'Istituzione locale impostata su';
// Guida all\'istituzione locale.
$string['local_inst_guidance'] = 'Nessuna istituzione locale è ancora selezionata. Utilizzare il pulsante radio nella colonna <strong>Istituzione locale</strong> della tabella sottostante per contrassegnare l\'istituzione di questa istanza Moodle, quindi fare clic su <strong>Salva modifiche</strong>.';
