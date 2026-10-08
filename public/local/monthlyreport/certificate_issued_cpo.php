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
$url = new moodle_url('/local/monthlyreport/certificate_issued_cpo.php');
$heading = get_string('manage', 'local_monthlyreport');
$PAGE->set_context(context_system::instance());
$PAGE->set_title($heading);
$PAGE->set_heading($heading);
$PAGE->set_url($url);
$PAGE->set_pagelayout('incourse');
$PAGE->navbar->add(get_string('manage', 'local_monthlyreport'));

$stateut = $_POST['stateut'];
$dt_from = strtotime($_POST['dt_from']);
$dt_to = strtotime($_POST['dt_to']);

// OPTIMIZED QUERY - Get certificates with user data and profile fields
$params = array();
$where = "";

if (!empty($dt_from) && !empty($dt_to)) {
    $where = "WHERE csis.timecreated > ? AND csis.timecreated < ?";
    $params[] = $dt_from;
    $params[] = $dt_to;
}

$sql = "SELECT csis.id, csis.userid, csis.timecreated, 
               c.fullname, c.id as cid,
               u.auth, u.firstname, u.lastname, u.email,
               uid1.data as designation,
               uid2.data as present_posting,
               uid3.data as mobile_number,
               uid6.data as district,
               uid7.data as state_ut,
               uid9.data as user_type,
               uid8.data as cpo_capf_name
        FROM {customcert_issues} as csis
        JOIN {customcert} as cct ON cct.id = csis.customcertid
        JOIN {course} as c ON c.id = cct.course
        JOIN {user} as u ON u.id = csis.userid
        LEFT JOIN {user_info_data} uid1 ON uid1.userid = u.id AND uid1.fieldid = 1
        LEFT JOIN {user_info_data} uid2 ON uid2.userid = u.id AND uid2.fieldid = 2
        LEFT JOIN {user_info_data} uid3 ON uid3.userid = u.id AND uid3.fieldid = 3
        LEFT JOIN {user_info_data} uid6 ON uid6.userid = u.id AND uid6.fieldid = 6
        LEFT JOIN {user_info_data} uid7 ON uid7.userid = u.id AND uid7.fieldid = 7
        LEFT JOIN {user_info_data} uid9 ON uid9.userid = u.id AND uid9.fieldid = 9
        LEFT JOIN {user_info_data} uid8 ON uid8.userid = u.id AND uid8.fieldid = 8
        $where
        ORDER BY csis.userid ASC";

$Users = $DB->get_records_sql($sql, $params);

// OPTIMIZED: Fetch ALL enrollment data for all courses in ONE query
$enrollment_by_user_course = array();
if (!empty($Users)) {
    $course_ids = array();
    $user_ids = array();

    foreach ($Users as $user) {
        $course_ids[$user->cid] = $user->cid;
        $user_ids[$user->userid] = $user->userid;
    }

    if (!empty($course_ids) && !empty($user_ids)) {
        list($course_insql, $course_params) = $DB->get_in_or_equal(array_values($course_ids), SQL_PARAMS_NAMED, 'cid');
        list($user_insql, $user_params) = $DB->get_in_or_equal(array_values($user_ids), SQL_PARAMS_NAMED, 'uid');

        $all_params = array_merge($course_params, $user_params);

        // Get all enrollments for these users and courses in ONE query
        $enrollment_sql = "SELECT CONCAT(ue.userid, '-', en.courseid) as key_id,
                                  ue.userid, en.courseid, ue.timecreated, en.id as enrolid
                           FROM {enrol} en
                           JOIN {user_enrolments} ue ON ue.enrolid = en.id
                           WHERE en.courseid $course_insql 
                           AND ue.userid $user_insql
                           ORDER BY ue.userid, en.courseid, ue.timecreated";

        $all_enrollments = $DB->get_records_sql($enrollment_sql, $all_params);

        // Group by user-course, keeping the logic from original code (last found enrollment)
        foreach ($all_enrollments as $enrollment) {
            $key = $enrollment->userid . '-' . $enrollment->courseid;
            // This mimics the original code behavior - keeps overwriting with each enrollment found
            $enrollment_by_user_course[$key] = $enrollment->timecreated;
        }
    }
}

echo $OUTPUT->header();
$stut = 0;
$cpo = 0;
$all = 0;
if (!empty($Users)) {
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
				<th>Mobile Number</th>
				<th>Designation</th>
				<th>Present Posting</th>
                <th>District</th>
				<th>State / Â UT</th>
				<th>Type of User</th>
                <th>Name of CPO / CAPF</th>
                <th>Name of course</th>
				<th>Date of start of course</th>
				<th>Date of completion of course</th>
            </tr>
        </thead><tbody>';
    $i = 1;
    foreach ($Users as $users) {
        // Data is already fetched from the JOIN query above
        $user = new stdClass();
        $user->id = $users->userid;
        $user->auth = $users->auth;
        $user->firstname = $users->firstname;
        $user->lastname = $users->lastname;
        $user->email = $users->email;

        $users_profil1 = new stdClass();
        $users_profil1->data = $users->designation;

        $users_profil2 = new stdClass();
        $users_profil2->data = $users->present_posting;

        $users_profil3 = new stdClass();
        $users_profil3->data = $users->mobile_number;

        $users_profil6 = new stdClass();
        $users_profil6->data = $users->district;

        $users_profil7 = new stdClass();
        $users_profil7->data = $users->state_ut;

        $users_profil9 = new stdClass();
        $users_profil9->data = $users->user_type;

        $users_profil8 = new stdClass();
        $users_profil8->data = $users->cpo_capf_name;

        // Get enrollment start date from pre-fetched array
        $enrollment_key = $users->userid . '-' . $users->cid;
        $start_date = isset($enrollment_by_user_course[$enrollment_key]) ? $enrollment_by_user_course[$enrollment_key] : "";

        if ($users_profil9->data == "State / UT Police") {
            $stut++;
        } else if ($users_profil9->data == "CPO / CAPF") {
            $cpo++;
            if ($stateut == "ALL") {
                $out_user .= '<tr>
                    <td>' . $i++ . '</td>
					<td>' . $user->auth . '</td>
                    <td>' . $user->firstname . ' ' . $user->lastname . '</td>
                    <td>' . $user->email  . '</td>';
                if (!empty($users_profil3->data)) {
                    $out_user .= '<td>' . $users_profil3->data . '</td>';
                } else {
                    $out_user .= '<td>-</td>';
                }
                if (!empty($users_profil1->data)) {
                    $out_user .= '<td>' . $users_profil1->data . '</td>';
                } else {
                    $out_user .= '<td>-</td>';
                }
                if (!empty($users_profil2->data)) {
                    $out_user .= '<td>' . $users_profil2->data . '</td>';
                } else {
                    $out_user .= '<td>-</td>';
                }
                if (!empty($users_profil6->data)) {
                    $out_user .= '<td>' . $users_profil6->data . '</td>';
                } else {
                    $out_user .= '<td>-</td>';
                }
                if (!empty($users_profil7->data)) {
                    $out_user .= '<td>' . $users_profil7->data . '</td>';
                } else {
                    $out_user .= '<td>-</td>';
                }
                if (!empty($users_profil9->data)) {
                    $out_user .= '<td>' . $users_profil9->data . '</td>';
                } else {
                    $out_user .= '<td>-</td>';
                }
                if (!empty($users_profil8->data)) {
                    $out_user .= '<td>' . $users_profil8->data . '</td>';
                } else {
                    $out_user .= '<td>-</td>';
                }

                $out_user .= '<td>' . format_string($users->fullname) . '</td>';
                if (!empty($start_date)) {
                    $out_user .= '<td>' . date('d-m-y', $start_date) . '</td>';
                } else {
                    $out_user .= '<td></td>';
                }
                $out_user .= '<td>' . date('d-m-y', $users->timecreated) . '</td>';
            }
            if ($users_profil8->data == $stateut) {
                $totaleuser = ($totaleuser + 1);
                $out_user .= '<tr>
                    <td>' . $i++ . '</td>
					<td>' . $user->auth . '</td>
                    <td>' . $user->firstname . ' ' . $user->lastname . '</td>
                    <td>' . $user->email  . '</td>';
                if (!empty($users_profil3->data)) {
                    $out_user .= '<td>' . $users_profil3->data . '</td>';
                } else {
                    $out_user .= '<td>-</td>';
                }
                if (!empty($users_profil1->data)) {
                    $out_user .= '<td>' . $users_profil1->data . '</td>';
                } else {
                    $out_user .= '<td>-</td>';
                }
                if (!empty($users_profil2->data)) {
                    $out_user .= '<td>' . $users_profil2->data . '</td>';
                } else {
                    $out_user .= '<td>-</td>';
                }
                if (!empty($users_profil6->data)) {
                    $out_user .= '<td>' . $users_profil6->data . '</td>';
                } else {
                    $out_user .= '<td>-</td>';
                }
                if (!empty($users_profil7->data)) {
                    $out_user .= '<td>' . $users_profil7->data . '</td>';
                } else {
                    $out_user .= '<td>-</td>';
                }
                if (!empty($users_profil9->data)) {
                    $out_user .= '<td>' . $users_profil9->data . '</td>';
                } else {
                    $out_user .= '<td>-</td>';
                }
                if (!empty($users_profil8->data)) {
                    $out_user .= '<td>' . $users_profil8->data . '</td>';
                } else {
                    $out_user .= '<td>-</td>';
                }
                //$out_user .='<td>'.date('d-m-y',$users->timecreated ).'</td>';
                $out_user .= '<td>' . format_string($users->fullname) . '</td>';
                if (!empty($start_date)) {
                    $out_user .= '<td>' . date('d-m-y', $start_date) . '</td>';
                } else {
                    $out_user .= '<td></td>';
                }
                $out_user .= '<td>' . date('d-m-y', $users->timecreated) . '</td>';
            }
        } else {
            $other++;
        }
    }
    $out_user .= '</tbody></table>';
}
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

    .hhh3 {
        text-align: center;
        font-size: 31px;
        background-color: #bfd7ed;
        padding: 10px;
    }
</style>