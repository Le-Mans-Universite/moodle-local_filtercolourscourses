<?php
$string['pluginname'] = 'Filtre COLOURS Cours';
$string['plugindesc'] = 'Filtre Cours/Catégorie par établissement';
$string['institution_suffix'] = "Nom de l'établissement";
$string['institution_suffix_desc'] = "Sélectionnez l'établissement de l'alliance auquel cette instance Moodle appartient pour les filtres";
$string['privacy:metadata'] = 'Le plugin Filter COLOURS Courses ne stocke aucune donnée personnelle.';
$string['settings'] = 'Paramètres';
$string['manage'] = 'Gérer Filter COLOURS Courses';
$string['introtext'] = "⚠️ Les modifications prendront effet après la déconnexion et la reconnexion de l'utilisateur.";

// Universities table setting.
$string['universities_list']      = "Liste des universités";
$string['universities_list_desc'] = "Gérez la liste des établissements de l'alliance et sélectionnez lequel est l'établissement local (hôte). Les utilisateurs de l'établissement local verront tous les cours\u00a0; les utilisateurs externes ne verront que les cours estampillés COLOURS.";
$string['domain']            = 'Domaine';
$string['university_name']   = "Nom de l'université";
$string['local_institution'] = 'Établissement local';
$string['noentries']         = 'Aucune université ajoutée pour l\'instant.';
$string['univ_required']     = "Le domaine et le nom de l'université sont obligatoires.";
$string['univ_duplicate']    = 'Ce domaine existe déjà dans la liste.';
$string['univ_toolong']      = 'Le domaine doit faire moins de 100 caractères et le nom moins de 200 caractères.';
$string['univ_islocal']      = '(local)';
$string['local_inst_current'] = 'Établissement local';
$string['local_inst_none']    = "Aucun établissement local sélectionné. Choisissez-en un à l'aide des boutons radio ci-dessous.";
$string['adduniversity']        = 'Ajouter une université à la liste';
$string['domain_placeholder']   = 'ex. : monuniv.fr';
$string['name_placeholder']     = "ex. : Université du Mans";

// Settings page help texts.
$string['heading_universities']   = "Universités de l'Alliance COLOURS";
$string['universities_list_help'] = '<p>Utilisez le tableau ci-dessous pour gérer la liste complète des établissements de l\'alliance COLOURS et pour désigner lequel est l\'établissement <strong>local (hôte)</strong> de cette instance Moodle.</p><ul><li><strong>Établissement local</strong> — les utilisateurs dont le domaine e-mail correspond à cette entrée verront <em>tous</em> les cours.</li><li><strong>Établissements externes</strong> — leurs utilisateurs ne verront que les cours étiquetés avec la catégorie COLOURS.</li></ul><p><strong>⚠️ Les modifications prennent effet après la déconnexion et la reconnexion des utilisateurs concernés.</strong></p>';

// Textes d'aide pour les en-têtes de colonnes.
$string['domain_help']            = "Le domaine e-mail de l'établissement (p. ex. <code>univ-lemans.fr</code>). Utilisé pour identifier les utilisateurs selon le domaine de leur adresse e-mail de connexion.";
$string['university_name_help']   = "Le nom complet de l'établissement (p. ex. <em>Université du Mans</em>). Affiché aux administrateurs uniquement à des fins d'identification.";
$string['local_institution_help'] = "Marque cet établissement comme l'établissement local (hôte) de cette instance Moodle. Les utilisateurs locaux peuvent voir <em>tous</em> les cours ; les utilisateurs des autres établissements ne verront que les cours étiquetés avec la catégorie COLOURS.";

// Confirmation modals.
$string['confirm_delete_title'] = "Supprimer l'université";
$string['confirm_delete_body']  = 'Voulez-vous vraiment supprimer {$a} de la liste ? Cette action est irréversible.';
$string['confirm_edit_title']   = 'Enregistrer les modifications';
$string['confirm_edit_body']    = 'Voulez-vous vraiment enregistrer les modifications apportées à cette entrée ?';

// Bannière des modifications non enregistrées.
$string['unsaved_title']      = 'Modifications non enregistrées';
$string['unsaved_info']       = 'Les modifications suivantes ne prendront effet qu\'après avoir cliqué sur « Enregistrer les modifications ».';
$string['changelog_added']    = 'Ajouté';
$string['changelog_removed']  = 'Supprimé';
$string['changelog_modified'] = 'Modifié';
$string['changelog_local']    = 'Institution locale définie sur';
// Guide pour l\'institution locale.
$string['local_inst_guidance'] = 'Aucune institution locale n\'est encore sélectionnée. Utilisez le bouton radio dans la colonne <strong>Institution locale</strong> du tableau ci-dessous pour désigner l\'institution de cette instance Moodle, puis cliquez sur <strong>Enregistrer les modifications</strong>.';
