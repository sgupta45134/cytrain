<?php
// This file is part of Moodle - http://moodle.org/

require_once('../../config.php');
require_once($CFG->dirroot . '/local/userstatereport/lib.php');

require_login();
require_capability('local/userstatereport:view', context_system::instance());

// Retrieve active filter selections from SESSION
$isadmin = is_siteadmin();
if (!$isadmin) {
    $currenttype = local_userstatereport_get_current_user_type_id();
    $typeofuserid = ($currenttype > 0) ? $currenttype : -1;
    $currentstate = local_userstatereport_get_current_user_state_id();
    $statesid = ($currentstate > 0) ? $currentstate : -999;
} else {
    $typeofuserid = (int)($SESSION->local_userstatereport_filters['typeofuserid'] ?? optional_param('typeofuserid', 0, PARAM_INT));
    $statesid     = (int)($SESSION->local_userstatereport_filters['statesid'] ?? optional_param('statesid', 0, PARAM_INT));
}
$districtid   = (int)($SESSION->local_userstatereport_filters['districtid'] ?? optional_param('districtid', 0, PARAM_INT));
$departmentid = (int)($SESSION->local_userstatereport_filters['departmentid'] ?? optional_param('departmentid', 0, PARAM_INT));
$startdate    = (string)($SESSION->local_userstatereport_filters['startdate'] ?? optional_param('startdate', '', PARAM_RAW));
$enddate      = (string)($SESSION->local_userstatereport_filters['enddate'] ?? optional_param('enddate', '', PARAM_RAW));
$email        = (string)($SESSION->local_userstatereport_filters['email'] ?? optional_param('email', '', PARAM_RAW));
$mobile       = (string)($SESSION->local_userstatereport_filters['mobile'] ?? optional_param('mobile', '', PARAM_RAW));
$spabove      = (int)($SESSION->local_userstatereport_filters['spabove'] ?? optional_param('spabove', -1, PARAM_INT));
$createdby    = (string)($SESSION->local_userstatereport_filters['createdby'] ?? optional_param('createdby', '', PARAM_ALPHA));
if (!$isadmin && $createdby === 'admin') {
    $createdby = '';
}

$states = local_userstatereport_get_states($typeofuserid);
if ($statesid > 0 && !isset($states[$statesid])) {
    $statesid = 0;
}
if ($typeofuserid <= 0 || empty(local_userstatereport_get_departments($typeofuserid))) {
    $departmentid = 0;
}
if ($statesid <= 0) {
    $districtid = 0;
}

$filename = 'user_state_report_' . date('Ymd_His') . '.csv';

// Close session writing and clear output buffers before sending file download headers
\core\session\manager::write_close();
while (ob_get_level()) {
    ob_end_clean();
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');

// Write UTF-8 BOM for Excel compatibility
fputs($output, "\xEF\xBB\xBF");

// Header row
fputcsv($output, [
    get_string('serialnumber', 'local_userstatereport'),
    get_string('username', 'local_userstatereport'),
    get_string('fullname', 'local_userstatereport'),
    get_string('email', 'local_userstatereport'),
    get_string('mobile', 'local_userstatereport'),
    get_string('registrationdate', 'local_userstatereport'),
    get_string('createdby', 'local_userstatereport'),
    get_string('typeofuser', 'local_userstatereport'),
    get_string('designation', 'local_userstatereport'),
    get_string('state', 'local_userstatereport'),
    get_string('district', 'local_userstatereport'),
    get_string('posting', 'local_userstatereport'),
    get_string('department', 'local_userstatereport'),
    get_string('spabove', 'local_userstatereport'),
]);

[$sql, $params] = local_userstatereport_build_report_sql($typeofuserid, $statesid, $startdate, $enddate, $departmentid, $email, $mobile, $districtid, $spabove, $createdby);
$records = $DB->get_recordset_sql($sql, $params);

$sno = 1;
foreach ($records as $r) {
    $fullname = fullname($r);
    $regdate = !empty($r->timecreated) ? userdate($r->timecreated, get_string('strftimedatetime', 'langconfig')) : '';
    $mobile = !empty($r->mobile) ? $r->mobile : (!empty($r->phone1) ? $r->phone1 : '');
    $createdby_val = local_userstatereport_get_created_by_label((int)$r->id, $r->createdby ?? null, $r->auth ?? '');

    $typeofuser = !empty($r->type_name) ? $r->type_name : (!empty($r->typeofuserothervalue) ? $r->typeofuserothervalue : '');
    $designation = !empty($r->desig_name) ? $r->desig_name : (!empty($r->designationothervalue) ? $r->designationothervalue : '');
    $state = !empty($r->state_name) ? $r->state_name : (!empty($r->statesothervalue) ? $r->statesothervalue : '');
    $district = !empty($r->dist_name) ? $r->dist_name : (!empty($r->districtothervalue) ? $r->districtothervalue : '');
    $posting = !empty($r->post_name) ? $r->post_name : (!empty($r->postingothervalue) ? $r->postingothervalue : '');
    $department = !empty($r->dept_name) ? $r->dept_name : (!empty($r->departmentothervalue) ? $r->departmentothervalue : '');
    $spabove_val = (!empty($r->spabove) && (int)$r->spabove === 1) ? 'Yes' : 'No';

    fputcsv($output, [
        $sno++,
        $r->username,
        $fullname,
        $r->email,
        $mobile,
        $regdate,
        $createdby_val,
        $typeofuser,
        $designation,
        $state,
        $district,
        $posting,
        $department,
        $spabove_val,
    ]);
}

$records->close();
fclose($output);
exit;
