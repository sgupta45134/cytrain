<script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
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

require_once('../../config.php');
require_once($CFG->libdir . '/tablelib.php');
require_once($CFG->libdir . '/moodlelib.php');

global $DB;

require_login();
$returnurl = optional_param('returnurl', '', PARAM_LOCALURL);
$url = new moodle_url('/local/monthlyreport/otherusers.php');
$heading = get_string('manage', 'local_monthlyreport');
$PAGE->set_context(context_system::instance());
$PAGE->set_title($heading);
$PAGE->set_heading($heading);
$PAGE->set_url($url);
$PAGE->set_pagelayout('incourse');
$PAGE->navbar->add(get_string('manage', 'local_monthlyreport'));

$stateut = $_POST['stateut'];
$dt_from = $_POST['dt_from'];
$dt_to = $_POST['dt_to'];
$params = array();
$where = "u.deleted = 0 AND u.id > 2";

if (!empty($dt_from) && !empty($dt_to)) {
    $timestamp_from = strtotime($dt_from);
    $timestamp_to = strtotime($dt_to);
    $dt_from . ' - ' . $timestamp_to;
    if ($timestamp_from !== false && $timestamp_to !== false) {
        $where .= " AND u.timecreated >= ? AND u.timecreated <= ?";
        $params[] = $timestamp_from;
        $params[] = $timestamp_to;
    }
}

$sql = "SELECT u.id, u.auth, u.firstname, u.lastname, u.email, 
               u.timecreated, u.firstaccess, u.lastaccess, u.currentlogin,
               uid1.data as designation,
               uid2.data as present_posting,
               uid3.data as mobile_number,
               uid6.data as district,
               uid7.data as state_ut,
               uid9.data as user_type,
               uid8.data as cpo_capf_name
        FROM {user} u
        LEFT JOIN {user_info_data} uid1 ON uid1.userid = u.id AND uid1.fieldid = 1
        LEFT JOIN {user_info_data} uid2 ON uid2.userid = u.id AND uid2.fieldid = 2
        LEFT JOIN {user_info_data} uid3 ON uid3.userid = u.id AND uid3.fieldid = 3
        LEFT JOIN {user_info_data} uid6 ON uid6.userid = u.id AND uid6.fieldid = 6
        LEFT JOIN {user_info_data} uid7 ON uid7.userid = u.id AND uid7.fieldid = 7
        LEFT JOIN {user_info_data} uid9 ON uid9.userid = u.id AND uid9.fieldid = 9
        LEFT JOIN {user_info_data} uid8 ON uid8.userid = u.id AND uid8.fieldid = 8
        WHERE $where
        ORDER BY u.timecreated DESC";

echo $OUTPUT->header();
$users = $DB->get_records_sql($sql, $params);
$i = 1;
$stut_count = 0;
$cpo_count = 0;
$other_count = 0;
if (!empty($users)) {
    $urlret = new moodle_url('/local/monthlyreport/report_stut.php');
    $out_user .= '<div class="container-fluid text-center"><div class="container"><div class="row">';
    $out_user .= '<div class="col-10"><h1 class="hhh3">ALL Users List ' . $stateut . '</h1></div>';
    $out_user .= '<div class="col-2"><a style=" padding: 10px; border-radius: 6px;" href="' . $urlret . '" class="ui-btn btn-primary" data-rel="back">Go Back</a></div></div>';
    $out_user .= '<table id="example_all" class="display nowrap" cellspacing="0" width="100%">';
    $out_user .= '<thead>
            <tr>
                <th>Sr no</th>
				<th>auth</th>
                <th>Name</th>
                <th>Email</th>
				<th>Designation</th>
				<th>Present Posting</th>
				<th>Mobile Number</th>
                <th>District</th>
				<th>State /  UT</th>
				<th>Type of User</th>
                <th>Name of CPO / CAPF</th>
				<th>Timecreated</th>
				<th>First Access</th>
				<th>Last Access</th>
				<th>Is Logged In</th>
            </tr>
        </thead><tbody>';
    
    foreach ($users as $user) {
        // Count user types
        if ($user->user_type == "State / UT Police") {
            $stut_count++;
        } else if ($user->user_type == "CPO / CAPF") {
            $cpo_count++;
        } else {
            $other_count++;
            $out_user .= '<tr>
                    <td>' . $i++ . '</td>
                    <td>' . s($user->auth) . '</td>
                    <td>' . s($user->firstname . ' ' . $user->lastname) . '</td>
                    <td>' . s($user->email) . '</td>
                    <td>' . s($user->designation ?? '-') . '</td>
                    <td>' . s($user->present_posting ?? '-') . '</td>
                    <td>' . s($user->mobile_number ?? '-') . '</td>
                    <td>' . s($user->district ?? '-') . '</td>
                    <td>' . s($user->state_ut ?? '-') . '</td>
                    <td>' . s($user->user_type ?? '-') . '</td>
                    <td>' . s($user->cpo_capf_name ?? '-') . '</td>
                    <td>' . userdate($user->timecreated, '%d-%m-%y') . '</td>
                    <td>' . ($user->firstaccess ? userdate($user->firstaccess, '%d-%m-%y') : '-') . '</td>
                    <td>' . ($user->lastaccess ? userdate($user->lastaccess, '%d-%m-%y') : '-') . '</td>
                    <td>' . ($user->currentlogin ? 'Yes' : 'No') . '</td>
                </tr>';
        }

        $all++;
    }
    $out_user .= '</tbody></table>';
}
$out_user .= '<p>State / UT=' . $stut_count . '</p>';
$out_user .= '<p>CPO / CAPF=' . $cpo_count . '</p>';
$out_user .= '<p>ALL =' . $other_count . '</p>';
$out_user .= '</div></div>';
echo $out_user;

echo $OUTPUT->footer();
?>


<script type="text/javascript">
    $(document).ready(function() {
        $('#example_all').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'copyHtml5',
                'excelHtml5',
                'csvHtml5',
                'pdfHtml5'
            ]
        });
        responsive: true
    });
</script>
<style>
    #example_all_wrapper {
        width: 100%;
        overflow: auto;
    }

    .hhh3 {
        text-align: center;
        font-size: 31px;
        background-color: #bfd7ed;
        padding: 10px;
    }
</style>