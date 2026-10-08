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
class local_tnotification_observer {
    public static function user_loggedin(\core\event\user_loggedin $event) {
        global $DB;
		
		$lastnotifical= $DB->get_record_sql('Select timecreated from {notifications} where component="mod_forum"  ORDER BY id DESC LIMIT 1 ');
		if(!empty($lastnotifical)){
			$formpost= $DB->get_records_sql('Select * from {forum_posts} where created > '.$lastnotifical->timecreated.' ');
			if(!empty($formpost)){
				foreach($formpost as $fordata){
					if(5526 != $fordata->userid){
						$tabledata = new stdClass();
						$tabledata->useridfrom =$fordata->userid; 
						$tabledata->useridto = 5526;
						$tabledata->subject = $fordata->subject;
						$tabledata->fullmessage = $fordata->subject;
						$tabledata->fullmessageformat = 2;
						$tabledata->fullmessagehtml =$fordata->message;
						$tabledata->smallmessage = $fordata->message;
						$tabledata->component = 'mod_forum';
						$tabledata->eventtype = 'posts';
						$tabledata->contexturl = 'https://cytrain.ncrb.gov.in/mod/forum/discuss.php?d='.$fordata->discussion.'#p'.$fordata->id;
						$tabledata->contexturlname = '{mlang en}Ask Questions{mlang}{mlang hi}???? ???? {mlang}';
						$tabledata->timecreated = time();
						$newid = $DB->insert_record('notifications', $tabledata);
					
							$mpn = new \stdClass();
							$mpn->notificationid = $newid;
							$DB->insert_record('message_popup_notifications', $mpn);
						}else if(5526 == $fordata->userid){
							$forumparent= $DB->get_record_sql('Select * from {forum_posts} where id ='.$fordata->parent.' ');
							$tabledata = new stdClass();
							$tabledata->useridfrom =5526; 
							$tabledata->useridto = $forumparent->userid;
							$tabledata->subject = $fordata->subject;
							$tabledata->fullmessage = $fordata->subject;
							$tabledata->fullmessageformat = 2;
							$tabledata->fullmessagehtml =$fordata->message;
							$tabledata->smallmessage = $fordata->message;
							$tabledata->component = 'mod_forum';
							$tabledata->eventtype = 'posts';
							$tabledata->contexturl = 'https://cytrain.ncrb.gov.in/mod/forum/discuss.php?d='.$fordata->discussion.'#p'.$fordata->id;
							$tabledata->contexturlname = '{mlang en}Ask Questions{mlang}{mlang hi}???? ???? {mlang}';
							$tabledata->timecreated = time();
							$newid = $DB->insert_record('notifications', $tabledata);
					
							$mpn = new \stdClass();
							$mpn->notificationid = $newid;
							$DB->insert_record('message_popup_notifications', $mpn);
						}
					}
				}
		
		}else{
			$formpost= $DB->get_records_sql('Select * from {forum_posts} ');
			
			if(!empty($formpost)){
				foreach($formpost as $fordata){
					if(5526 != $fordata->userid){
						$tabledata = new stdClass();
						$tabledata->useridfrom =$fordata->userid; 
						$tabledata->useridto = $event->userid;
						$tabledata->subject = $fordata->subject;
						$tabledata->fullmessage = $fordata->subject;
						$tabledata->fullmessageformat = 2;
						$tabledata->fullmessagehtml =$fordata->message;
						$tabledata->smallmessage = $fordata->message;
						$tabledata->component = 'mod_forum';
						$tabledata->eventtype = 'posts';
						$tabledata->contexturl = 'https://cytrain.ncrb.gov.in/mod/forum/discuss.php?d='.$fordata->discussion.'#p'.$fordata->id;
						$tabledata->contexturlname = '{mlang en}Ask Questions{mlang}{mlang hi}???? ???? {mlang}';
						$tabledata->timecreated = time();

						$newid = $DB->insert_record('notifications', $tabledata);
					
							$mpn = new \stdClass();
                           $mpn->notificationid = $newid;
							$DB->insert_record('message_popup_notifications', $mpn);
						}else if(5526 == $fordata->userid){
							$forumparent= $DB->get_record_sql('Select * from {forum_posts} where id ='.$fordata->parent.' ');
							$tabledata = new stdClass();
							$tabledata->useridfrom =5526; 
							$tabledata->useridto = $forumparent->userid;
							$tabledata->subject = $fordata->subject;
							$tabledata->fullmessage = $fordata->subject;
							$tabledata->fullmessageformat = 2;
							$tabledata->fullmessagehtml =$fordata->message;
							$tabledata->smallmessage = $fordata->message;
							$tabledata->component = 'mod_forum';
							$tabledata->eventtype = 'posts';
							$tabledata->contexturl = 'https://cytrain.ncrb.gov.in/mod/forum/discuss.php?d='.$fordata->discussion.'#p'.$fordata->id;
							$tabledata->contexturlname = '{mlang en}Ask Questions{mlang}{mlang hi}???? ???? {mlang}';
							$tabledata->timecreated = time();
							$newid = $DB->insert_record('notifications', $tabledata);
					
							$mpn = new \stdClass();
							$mpn->notificationid = $newid;
							$DB->insert_record('message_popup_notifications', $mpn);
						}
					}
				}
			
			
		}
		
	}
}
