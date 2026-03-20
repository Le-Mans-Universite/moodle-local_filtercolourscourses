<?php
namespace {
defined('MOODLE_INTERNAL') || die();
require_once(__DIR__.'/../lib.php');


class local_filtercolourscourses_observer {
    public static function usr_logged(\core\event\user_loggedin $event) {
        global $SESSION, $USER;

        // LMU case. If domain is empty from shibboleth_username_fix plugin, filter not applied, in js it shows the whole course list
        //  You can comment if it isn't your case
        if (empty($SESSION->user_domain)) { 
            return;
        }

        $local_institution_domain = local_filtercolourscourses_get_config('institution_suffix');

         // Evaluates from shibboleth_username_fix plugin user type is from LMU or COLOURS alliance
        if($SESSION->user_domain === $local_institution_domain) {
            return;
        }        

        $filtered_categories = get_filtered_categories_by_customfield($SESSION->user_domain, $local_institution_domain);

        $cache = cache::make('local_filtercolourscourses', 'filtered_course_categories');
        $cache->set($USER->id, $filtered_categories);
    
    }
}
}
