<?php
$string['pluginname'] = 'Filtro COLOURS Cursos';
$string['plugindesc'] = 'Filtro de cursos/categorías por institución';
$string['institution_suffix'] = 'Nombre de la institución';
$string['institution_suffix_desc'] = 'Seleccione la institución de la alianza a la que pertenece esta instancia Moodle para los filtros';
$string['privacy:metadata'] = 'El plugin Filter COLOURS Courses no almacena ningún dato personal.';
$string['settings'] = 'Ajustes';
$string['manage'] = 'Administrar Filter COLOURS Courses';
$string['introtext'] = '⚠️ Los cambios se aplicarán después de que el usuario cierre sesión y vuelva a iniciarla.';

// Universities table setting.
$string['universities_list']      = 'Lista de universidades';
$string['universities_list_desc'] = 'Gestione la lista de instituciones de la alianza y seleccione cuál es la institución local (anfitriona). Los usuarios de la institución local verán todos los cursos; los usuarios externos solo verán los cursos etiquetados con COLOURS.';
$string['domain']            = 'Dominio';
$string['university_name']   = 'Nombre de la universidad';
$string['local_institution'] = 'Institución local';
$string['noentries']         = 'Todavía no se ha añadido ninguna universidad.';
$string['univ_required']     = 'El dominio y el nombre de la universidad son obligatorios.';
$string['univ_duplicate']    = 'Este dominio ya existe en la lista.';
$string['univ_toolong']      = 'El dominio debe tener menos de 100 caracteres y el nombre menos de 200.';
$string['univ_islocal']      = '(local)';
$string['local_inst_current'] = 'Institución local';
$string['local_inst_none']    = 'No se ha seleccionado ninguna institución local. Elija una mediante los botones de opción a continuación.';
$string['adduniversity']        = 'Añadir universidad a la lista';
$string['domain_placeholder']   = 'ej. uclm.es';
$string['name_placeholder']     = 'ej. Universidad de Castilla-La Mancha';

// Settings page help texts.
$string['heading_universities']   = 'Universidades de la Alianza COLOURS';
$string['universities_list_help'] = '<p>Use la tabla siguiente para gestionar la lista completa de instituciones de la alianza COLOURS y para designar cuál es la institución <strong>local (anfitriona)</strong> de esta instancia Moodle.</p><ul><li><strong>Institución local</strong> — los usuarios cuyo dominio de correo coincida con esta entrada verán <em>todos</em> los cursos.</li><li><strong>Instituciones externas</strong> — sus usuarios solo verán los cursos etiquetados con la categoría COLOURS.</li></ul><p><strong>⚠️ Los cambios surten efecto después de que los usuarios afectados cierren sesión y vuelvan a iniciarla.</strong></p>';

// Textos de ayuda para cabeceras de columna.
$string['domain_help']            = 'El dominio de correo electrónico de la institución (p. ej. <code>uclm.es</code>). Se usa para identificar a los usuarios según el dominio de su dirección de correo.';
$string['university_name_help']   = 'El nombre completo de la institución (p. ej. <em>Universidad de Castilla-La Mancha</em>). Se muestra a los administradores solo con fines de identificación.';
$string['local_institution_help'] = 'Marca esta institución como la institución local (anfitriona) de esta instancia Moodle. Los usuarios locales verán <em>todos</em> los cursos; los usuarios de otras instituciones solo verán los cursos etiquetados con la categoría COLOURS.';
// Confirmation modals.
$string['confirm_delete_title'] = 'Eliminar universidad';
$string['confirm_delete_body']  = '¿Seguro que deseas eliminar {$a} de la lista? Esta acción no se puede deshacer.';
$string['confirm_edit_title']   = 'Guardar cambios';
$string['confirm_edit_body']    = '¿Seguro que deseas guardar los cambios en esta entrada?';
// Banner de cambios no guardados.
$string['unsaved_title']      = 'Cambios sin guardar';
$string['unsaved_info']       = 'Los siguientes cambios solo tendrán efecto después de hacer clic en «Guardar cambios».';
$string['changelog_added']    = 'Añadido';
$string['changelog_removed']  = 'Eliminado';
$string['changelog_modified'] = 'Modificado';
$string['changelog_local']    = 'Institución local establecida como';
// Guía de institución local.
$string['local_inst_guidance'] = 'Todavía no se ha seleccionado ninguna institución local. Use el botón de radio en la columna <strong>Institución local</strong> de la tabla para marcar la institución de esta instancia Moodle y, a continuación, haga clic en <strong>Guardar cambios</strong>.';
