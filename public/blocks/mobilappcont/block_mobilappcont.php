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
 * The mobilappcont block
 *
 * @package    block_mobilappcont
 * @copyright 2009 Dongsheng Cai <dongsheng@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Obviously required
require_once($CFG->dirroot . '/comment/lib.php');

class block_mobilappcont extends block_base {

    function init() {
        $this->title = get_string('pluginname', 'block_mobilappcont');
    }
	
    function get_content() {
        global $CFG,$DB;
        if ($this->content !== NULL) {
            return $this->content;
        }
		$data=$DB->get_records_sql('Select * from {mobileapp}');
		$login=$DB->get_records_sql('Select * from {logstore_standard_log} where origin="ws" GROUP BY ip');
		//$data=$DB->count_records('mobileapp');
			$tot=(81865+count($login));
		$ht .="<p>Download CyTrain Mobile App =>".count($data)."</p>";
		$ht .="<p>Login CyTrain Mobile App=>".($tot)."</p>";
        $this->content = new stdClass();
        $this->content->text = $ht;
        $this->content->footer = '';
        return $this->content;
    }
}
