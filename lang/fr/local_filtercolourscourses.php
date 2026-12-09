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

$string['adduniversity']        = 'Ajouter une université à la liste';
$string['changelog_added']    = 'Ajouté';
$string['changelog_local']    = 'Institution locale définie sur';
$string['changelog_modified'] = 'Modifié';
$string['changelog_removed']  = 'Supprimé';
$string['confirm_delete_body']  = 'Voulez-vous vraiment supprimer {$a} de la liste ? Cette action est irréversible.';
$string['confirm_delete_title'] = "Supprimer l'université";
$string['confirm_edit_body']    = 'Voulez-vous vraiment enregistrer les modifications apportées à cette entrée ?';
$string['confirm_edit_title']   = 'Enregistrer les modifications';
$string['domain']            = 'Domaine';
$string['domain_attribute'] = "Nom de l'attribut d'identité";
$string['domain_attribute_desc'] = "Variable serveur contenant l'identité utilisateur@domaine fournie par le fournisseur d'identité.";
$string['domain_attribute_help'] = "Nom de la variable serveur contenant l'identité <code>utilisateur@domaine</code> fournie par le fournisseur d'identité. La partie après le @ est le domaine de l'établissement de l'utilisateur. Utilisé par les sources « Automatique » et « Attribut d'identité ».";
$string['domain_help']            = "Le domaine e-mail de l'établissement (p. ex. <code>univ-lemans.fr</code>). Utilisé pour identifier les utilisateurs selon le domaine de leur adresse e-mail de connexion.";
$string['domain_placeholder']   = 'ex. : monuniv.fr';
$string['domain_source'] = 'Source du domaine utilisateur';
$string['domain_source_attribute'] = "Attribut d'identité (eppn)";
$string['domain_source_auto'] = "Automatique (plugin complémentaire, puis attribut d'identité)";
$string['domain_source_desc'] = "D'où est lu le domaine de l'établissement de l'utilisateur à la connexion. « Automatique » utilise le plugin Shibboleth Username Fix s'il est présent, sinon l'attribut d'identité.";
$string['domain_source_email'] = "Domaine de l'adresse e-mail";
$string['domain_source_help'] = "<p>D'où est lu le domaine de l'établissement de l'utilisateur à la connexion. Il est comparé à l'établissement local sélectionné dans le tableau : les utilisateurs de l'établissement local voient tous les cours, les autres uniquement les cours marqués COLOURS.</p><ul><li><strong>Automatique</strong> : la valeur définie par le plugin Shibboleth Username Fix s'il est installé, sinon le domaine de l'attribut d'identité.</li><li><strong>Valeur de session du plugin complémentaire uniquement</strong> : uniquement la valeur de Shibboleth Username Fix.</li><li><strong>Attribut d'identité</strong> : le domaine de l'attribut fourni par le fournisseur d'identité pendant la connexion Shibboleth.</li><li><strong>Domaine de l'adresse e-mail</strong> : le domaine de l'e-mail de l'utilisateur. Moins fiable, car modifiable dans le profil.</li></ul><p>Si aucun domaine n'est déterminé, l'utilisateur n'est pas filtré.</p>";
$string['domain_source_session'] = 'Valeur de session du plugin complémentaire uniquement';
$string['heading_universities']   = "Universités de l'Alliance COLOURS";
$string['institution_suffix'] = "Nom de l'établissement";
$string['institution_suffix_desc'] = "Sélectionnez l'établissement de l'alliance auquel cette instance Moodle appartient pour les filtres";
$string['introtext'] = "⚠️ Les modifications prendront effet après la déconnexion et la reconnexion de l'utilisateur.";
$string['local_inst_current'] = 'Établissement local';
$string['local_inst_guidance'] = 'Aucune institution locale n\'est encore sélectionnée. Utilisez le bouton radio dans la colonne <strong>Institution locale</strong> du tableau ci-dessous pour désigner l\'institution de cette instance Moodle, puis cliquez sur <strong>Enregistrer les modifications</strong>.';
$string['local_inst_none']    = "Aucun établissement local sélectionné. Choisissez-en un à l'aide des boutons radio ci-dessous.";
$string['local_institution'] = 'Établissement local';
$string['local_institution_help'] = "Marque cet établissement comme l'établissement local (hôte) de cette instance Moodle. Les utilisateurs locaux peuvent voir <em>tous</em> les cours ; les utilisateurs des autres établissements ne verront que les cours étiquetés avec la catégorie COLOURS.";
$string['manage'] = 'Gérer Filter COLOURS Courses';
$string['name_placeholder']     = "ex. : Université du Mans";
$string['noentries']         = 'Aucune université ajoutée pour l\'instant.';
$string['plugindesc'] = 'Filtre Cours/Catégorie par établissement';
$string['pluginname'] = 'Filtre COLOURS Cours';
$string['privacy:metadata'] = 'Le plugin Filter COLOURS Courses ne stocke aucune donnée personnelle.';
$string['settings'] = 'Paramètres';
$string['univ_duplicate']    = 'Ce domaine existe déjà dans la liste.';
$string['univ_islocal']      = '(local)';
$string['univ_required']     = "Le domaine et le nom de l'université sont obligatoires.";
$string['univ_toolong']      = 'Le domaine doit faire moins de 100 caractères et le nom moins de 200 caractères.';
$string['universities_list']      = "Liste des universités";
$string['universities_list_desc'] = "Gérez la liste des établissements de l'alliance et sélectionnez lequel est l'établissement local (hôte). Les utilisateurs de l'établissement local verront tous les cours\u00a0; les utilisateurs externes ne verront que les cours estampillés COLOURS.";
$string['universities_list_help'] = '<p>Utilisez le tableau ci-dessous pour gérer la liste complète des établissements de l\'alliance COLOURS et pour désigner lequel est l\'établissement <strong>local (hôte)</strong> de cette instance Moodle.</p><ul><li><strong>Établissement local</strong> — les utilisateurs dont le domaine e-mail correspond à cette entrée verront <em>tous</em> les cours.</li><li><strong>Établissements externes</strong> — leurs utilisateurs ne verront que les cours étiquetés avec la catégorie COLOURS.</li></ul><p><strong>⚠️ Les modifications prennent effet après la déconnexion et la reconnexion des utilisateurs concernés.</strong></p>';
$string['university_name']   = "Nom de l'université";
$string['university_name_help']   = "Le nom complet de l'établissement (p. ex. <em>Université du Mans</em>). Affiché aux administrateurs uniquement à des fins d'identification.";
$string['unsaved_info']       = 'Les modifications suivantes ne prendront effet qu\'après avoir cliqué sur « Enregistrer les modifications ».';
$string['unsaved_title']      = 'Modifications non enregistrées';
