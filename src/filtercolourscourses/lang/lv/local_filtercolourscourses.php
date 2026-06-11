<?php
$string['pluginname'] = 'COLOURS Kursu Filtrs';
$string['plugindesc'] = 'Kursu/Kategoriju filtrs pēc iestādes';
$string['institution_suffix'] = 'Iestādes nosaukums';
$string['institution_suffix_desc'] = 'Atlasiet alianses iestādi, kurai pieder šī Moodle instance, filtriem';
$string['privacy:metadata'] = 'Spraudnis Filter COLOURS Courses neglabā personas datus.';
$string['settings'] = 'Iestatījumi';
$string['manage'] = 'Pārvaldīt Filter COLOURS Courses';
$string['introtext'] = '⚠️ Izmaiņas stāsies spēkā pēc tam, kad lietotājs izrakstīsies un atkārtoti pierakstīsies.';

// Universities table setting.
$string['universities_list']      = 'Universitāšu saraksts';
$string['universities_list_desc'] = 'Pārvaldiet alianses iestāžu sarakstu un atlasiet, kura ir vietējā (uzņēmēja) iestāde. Vietējās iestādes lietotāji redzēs visus kursus; ārējie lietotāji redzēs tikai ar COLOURS atzīmētos kursus.';
$string['domain']            = 'Domēns';
$string['university_name']   = 'Universitātes nosaukums';
$string['local_institution'] = 'Vietējā iestāde';
$string['noentries']         = 'Vēl nav pievienota neviena universitāte.';
$string['univ_required']     = 'Domēns un universitātes nosaukums ir obligāti.';
$string['univ_duplicate']    = 'Šis domēns jau pastāv sarakstā.';
$string['univ_toolong']      = 'Domēnam jābūt īsākam par 100 rakstzīmēm un nosaukumam — īsākam par 200 rakstzīmēm.';
$string['univ_islocal']      = '(vietējā)';
$string['local_inst_current'] = 'Vietējā iestāde';
$string['local_inst_none']    = 'Nav atlasīta vietējā iestāde. Izvēlieties to, izmantojot tālāk esošās radio pogas.';
$string['adduniversity']        = 'Pievienot universitāti sarakstam';
$string['domain_placeholder']   = 'piem., manauniv.lv';
$string['name_placeholder']     = 'piem., Ventspils Augstskola';

// Settings page help texts.
$string['heading_universities']   = 'COLOURS alianses universitātes';
$string['universities_list_help'] = '<p>Izmantojiet tālāk esošo tabulu, lai pārvaldītu pilnu COLOURS alianses iestāžu sarakstu un noteiktu, kura ir šīs Moodle instances <strong>vietējā (uzņēmēja)</strong> iestāde.</p><ul><li><strong>Vietējā iestāde</strong> — lietotāji, kuru e-pasta domēns atbilst šim ierakstam, redzēs <em>visus</em> kursus.</li><li><strong>Ārējās iestādes</strong> — to lietotāji redzēs tikai kursus, kas atzīmēti ar COLOURS kategoriju.</li></ul><p><strong>⚠️ Izmaiņas stājas spēkā pēc tam, kad skartie lietotāji izrakstās un atkārtoti pierakstās.</strong></p>';

// Kolonnas galvenes palīgteksti.
$string['domain_help']            = 'Iestādes e-pasta domēns (piem. <code>manauniv.lv</code>). Izmanto, lai identificētu lietotājus pēc viņu pieteikšanās e-pasta adreses domēna.';
$string['university_name_help']   = 'Iestādes pilns nosaukums (piem. <em>Ventspils Augstskola</em>). Tiek rādīts administratoriem tikai identifikācijas nolūkos.';
$string['local_institution_help'] = 'Atzīmē šo iestādi kā vietējo (uzņēmēja) iestādi šai Moodle instancei. Vietējie lietotāji var redzēt <em>visus</em> kursus; citu iestāžu lietotāji redzēs tikai ar kategoriju COLOURS atzīmētos kursus.';
// Confirmation modals.
$string['confirm_delete_title'] = 'Dzēst universitāti';
$string['confirm_delete_body']  = 'Vai tiešām vēlaties noņemt {$a} no saraksta? Šo darbību nevar atsaukt.';
$string['confirm_edit_title']   = 'Saglabāt izmaiņas';
$string['confirm_edit_body']    = 'Vai tiešām vēlaties saglabāt izmaiņas šajā ierakstā?';
// Nesaglabāto izmaiņu reklāmkarogs.
$string['unsaved_title']      = 'Nesaglabātās izmaiņas';
$string['unsaved_info']       = 'Šīs izmaiņas stāsies spēkā tikai pēc noklikšķināšanas uz \u201eSaglabāt izmaiņas\u201c.';
$string['changelog_added']    = 'Pievienots';
$string['changelog_removed']  = 'Noņemts';
$string['changelog_modified'] = 'Mainīts';
$string['changelog_local']    = 'Vietējā iestāde iestatīta uz';
// Vietējās iestādes norādījumi.
$string['local_inst_guidance'] = 'Vietējā iestāde vēl nav izvēlēta. Izmantojiet radio pogu kolonnā <strong>Vietējā iestāde</strong> tabulā zemāk, lai atzīmētu šī Moodle eksemplāra iestādi, pēc tam noklikšķiniet uz <strong>Saglabāt izmaiņas</strong>.';
