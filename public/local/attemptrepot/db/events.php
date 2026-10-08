<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Forum event handler definition.
 *
 * @package mod_forum
 * @category event
 * @copyright 2010 Petr Skoda  {@link http://skodak.org}
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
//\mod_quiz\event\attempt_abandoned
// List of observers.
$observers = array(

    array(
        'eventname'   => '\mod_quiz\event\course_module_viewed',
        'callback'    => 'local_attemptrepot_observer::course_module_viewed',
    ),

   /* array(
        'eventname' => '\core\event\role_assigned',
        'callback' => 'mod_forum_observer::role_assigned'
    ),

    array(
        'eventname' => '\core\event\course_module_created',
        'callback'  => 'mod_forum_observer::course_module_created',
    ),

    array(
        'eventname' => '\core\event\course_created',
        'callback'  => 'mod_forum_observer::course_created',
    ),

    array(
        'eventname' => '\core\event\course_updated',
        'callback'  => 'mod_forum_observer::course_updated',
    ),*/
);