<?php
/**
 * Cache definitions for local_filtercolourscourses plugin.
 *
 * @package    local_filtercolourscourses
 * @copyright  2026 Carlos Hortua Calderon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$definitions = [
    // Per-user SESSION cache: stores whether the user is subject to filtering.
    'filtered_course_categories' => [
        'mode' => cache_store::MODE_SESSION,
        'simplekeys' => true,
        'simpledata' => true,
    ],
    // Shared APPLICATION cache: stores the list of COLOURS category IDs.
    // Shared across all users; invalidated when any course is updated so that
    // newly marked/unmarked COLOURS courses are reflected on the next request.
    'filtered_course_categories_shared' => [
        'mode' => cache_store::MODE_APPLICATION,
        'simplekeys' => true,
        'simpledata' => false,
    ],
];
