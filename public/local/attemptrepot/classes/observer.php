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
 * Event observers used in forum.
 *
 * @package    mod_forum
 * @copyright  2013 Rajesh Taneja <rajesh@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Event observer for mod_forum.
 */
class local_attemptrepot_observer {
    public static function course_module_viewed(\mod_quiz\event\course_module_viewed $event) {
        global $DB;
		 $quizattemp_all=array();
					$quiz= $DB->get_record('quiz', array('id' => $event->objectid));
		$quizattemp = $DB->get_records('quiz_attempts', array('quiz' => $event->objectid,'userid'=> $event->userid,'attempt'=>$quiz->attempts ));
		if(!empty($quizattemp)){
			foreach($quizattemp as $data){
				//$nexttime= ($data->timefinish+(15*24*60*60));
				$nexttime= ($data->timefinish+(15*24*60*60));
				if($nexttime < time()){
					$quizattemp_all = $DB->get_records('quiz_attempts', array('quiz' => $event->objectid,'userid'=> $event->userid));
					if(!empty($quizattemp_all)){
						$coursemoduleid = $DB->get_record('course_modules', array('course' => $quiz->course ,'instance'=> $quiz->id,'module'=>16));
						$completionmod = $DB->get_record('course_modules_completion', array('coursemoduleid' => $coursemoduleid->id ,'userid'=>$event->userid));
						if(empty($completionmod) || $completionmod->completionstate==0){
							$DB->insert_records('quiz_attempts_backup', $quizattemp_all);
							foreach($quizattemp_all as $recod){
								$DB->delete_records('quiz_attempts', array('id'=>$recod->id));
							}
						}
					}
				}
			}
		}
		
    }
	
}
