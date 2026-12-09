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

$string['adduniversity']        = 'Añadir universidad a la lista';
$string['changelog_added']    = 'Añadido';
$string['changelog_local']    = 'Institución local establecida como';
$string['changelog_modified'] = 'Modificado';
$string['changelog_removed']  = 'Eliminado';
$string['confirm_delete_body']  = '¿Seguro que deseas eliminar {$a} de la lista? Esta acción no se puede deshacer.';
$string['confirm_delete_title'] = 'Eliminar universidad';
$string['confirm_edit_body']    = '¿Seguro que deseas guardar los cambios en esta entrada?';
$string['confirm_edit_title']   = 'Guardar cambios';
$string['domain']            = 'Dominio';
$string['domain_attribute'] = 'Nombre del atributo de identidad';
$string['domain_attribute_desc'] = 'Variable del servidor con la identidad usuario@dominio entregada por el proveedor de identidad.';
$string['domain_attribute_help'] = 'Nombre de la variable del servidor con la identidad <code>usuario@dominio</code> entregada por el proveedor de identidad. La parte posterior a la @ es el dominio de la institución del usuario. Se usa en los orígenes "Automático" y "Atributo de identidad".';
$string['domain_help']            = 'El dominio de correo electrónico de la institución (p. ej. <code>uclm.es</code>). Se usa para identificar a los usuarios según el dominio de su dirección de correo.';
$string['domain_placeholder']   = 'ej. uclm.es';
$string['domain_source'] = 'Origen del dominio del usuario';
$string['domain_source_attribute'] = 'Atributo de identidad (eppn)';
$string['domain_source_auto'] = 'Automático (plugin complementario, luego atributo de identidad)';
$string['domain_source_desc'] = 'De dónde se lee el dominio de la institución del usuario al iniciar sesión. "Automático" usa el plugin Shibboleth Username Fix si está presente y, si no, el atributo de identidad.';
$string['domain_source_email'] = 'Dominio del correo electrónico';
$string['domain_source_help'] = '<p>De dónde se lee el dominio de la institución del usuario al iniciar sesión. Se compara con la institución local seleccionada en la tabla: los usuarios de la institución local ven todos los cursos y el resto solo los marcados como COLOURS.</p><ul><li><strong>Automático</strong>: el valor fijado por el plugin Shibboleth Username Fix si está instalado y, si no, el dominio del atributo de identidad.</li><li><strong>Solo el valor de sesión del plugin complementario</strong>: únicamente el valor de Shibboleth Username Fix.</li><li><strong>Atributo de identidad</strong>: el dominio del atributo entregado por el proveedor de identidad durante el login Shibboleth.</li><li><strong>Dominio del correo electrónico</strong>: el dominio del correo del usuario. Menos fiable, porque se puede cambiar en el perfil.</li></ul><p>Si no se puede determinar el dominio, el usuario no se filtra.</p>';
$string['domain_source_session'] = 'Solo el valor de sesión del plugin complementario';
$string['heading_universities']   = 'Universidades de la Alianza COLOURS';
$string['institution_suffix'] = 'Nombre de la institución';
$string['institution_suffix_desc'] = 'Seleccione la institución de la alianza a la que pertenece esta instancia Moodle para los filtros';
$string['introtext'] = '⚠️ Los cambios se aplicarán después de que el usuario cierre sesión y vuelva a iniciarla.';
$string['local_inst_current'] = 'Institución local';
$string['local_inst_guidance'] = 'Todavía no se ha seleccionado ninguna institución local. Use el botón de radio en la columna <strong>Institución local</strong> de la tabla para marcar la institución de esta instancia Moodle y, a continuación, haga clic en <strong>Guardar cambios</strong>.';
$string['local_inst_none']    = 'No se ha seleccionado ninguna institución local. Elija una mediante los botones de opción a continuación.';
$string['local_institution'] = 'Institución local';
$string['local_institution_help'] = 'Marca esta institución como la institución local (anfitriona) de esta instancia Moodle. Los usuarios locales verán <em>todos</em> los cursos; los usuarios de otras instituciones solo verán los cursos etiquetados con la categoría COLOURS.';
$string['manage'] = 'Administrar Filter COLOURS Courses';
$string['name_placeholder']     = 'ej. Universidad de Castilla-La Mancha';
$string['noentries']         = 'Todavía no se ha añadido ninguna universidad.';
$string['plugindesc'] = 'Filtro de cursos/categorías por institución';
$string['pluginname'] = 'Filtro COLOURS Cursos';
$string['privacy:metadata'] = 'El plugin Filter COLOURS Courses no almacena ningún dato personal.';
$string['settings'] = 'Ajustes';
$string['univ_duplicate']    = 'Este dominio ya existe en la lista.';
$string['univ_islocal']      = '(local)';
$string['univ_required']     = 'El dominio y el nombre de la universidad son obligatorios.';
$string['univ_toolong']      = 'El dominio debe tener menos de 100 caracteres y el nombre menos de 200.';
$string['universities_list']      = 'Lista de universidades';
$string['universities_list_desc'] = 'Gestione la lista de instituciones de la alianza y seleccione cuál es la institución local (anfitriona). Los usuarios de la institución local verán todos los cursos; los usuarios externos solo verán los cursos etiquetados con COLOURS.';
$string['universities_list_help'] = '<p>Use la tabla siguiente para gestionar la lista completa de instituciones de la alianza COLOURS y para designar cuál es la institución <strong>local (anfitriona)</strong> de esta instancia Moodle.</p><ul><li><strong>Institución local</strong> — los usuarios cuyo dominio de correo coincida con esta entrada verán <em>todos</em> los cursos.</li><li><strong>Instituciones externas</strong> — sus usuarios solo verán los cursos etiquetados con la categoría COLOURS.</li></ul><p><strong>⚠️ Los cambios surten efecto después de que los usuarios afectados cierren sesión y vuelvan a iniciarla.</strong></p>';
$string['university_name']   = 'Nombre de la universidad';
$string['university_name_help']   = 'El nombre completo de la institución (p. ej. <em>Universidad de Castilla-La Mancha</em>). Se muestra a los administradores solo con fines de identificación.';
$string['unsaved_info']       = 'Los siguientes cambios solo tendrán efecto después de hacer clic en «Guardar cambios».';
$string['unsaved_title']      = 'Cambios sin guardar';
