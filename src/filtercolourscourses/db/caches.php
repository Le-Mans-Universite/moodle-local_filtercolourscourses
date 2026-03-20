<?php
defined('MOODLE_INTERNAL') || die();

$definitions = [
    'filtered_course_categories' => [
        'mode' => cache_store::MODE_SESSION,
        'simplekeys' => true,
        'simpledata' => true
    ]
];
