<?php
defined('MOODLE_INTERNAL') || die();

$observers = array(
    array(
        'eventname'   => '\core\event\user_loggedin',
        'callback'    => 'local_filtercolourscourses_observer::usr_logged',
        'includefile' => 'local/filtercolourscourses/classes/observer.php',
        'internal' => true, 
        'priority'    => 500
    ),
);