<?php
// This file is part of Moodle - http://moodle.org/

require_once('../../config.php');
require_once($CFG->dirroot . '/local/userstatereport/lib.php');

require_login();
require_capability('local/userstatereport:view', context_system::instance());

// Retrieve active filter selections from SESSION for certificate report
$isadmin = is_siteadmin();
if (!$isadmin) {
    $currenttype = local_userstatereport_get_current_user_type_id();
    $typeofuserid = ($currenttype > 0) ? $currenttype : -1;
    $currentstate = local_userstatereport_get_current_user_state_id();
    $statesid = ($currentstate > 0) ? $currentstate : -999;
} else {
    $typeofuserid = (int)($SESSION->local_userstatereport_cert_filters['typeofuserid'] ?? optional_param('typeofuserid', 0, PARAM_INT));
    $statesid     = (int)($SESSION->local_userstatereport_cert_filters['statesid'] ?? optional_param('statesid', 0, PARAM_INT));
}
$districtid   = (int)($SESSION->local_userstatereport_cert_filters['districtid'] ?? optional_param('districtid', 0, PARAM_INT));
$departmentid = (int)($SESSION->local_userstatereport_cert_filters['departmentid'] ?? optional_param('departmentid', 0, PARAM_INT));
$startdate    = (string)($SESSION->local_userstatereport_cert_filters['startdate'] ?? optional_param('startdate', '', PARAM_RAW));
$enddate      = (string)($SESSION->local_userstatereport_cert_filters['enddate'] ?? optional_param('enddate', '', PARAM_RAW));
$email        = (string)($SESSION->local_userstatereport_cert_filters['email'] ?? optional_param('email', '', PARAM_RAW));
$mobile       = (string)($SESSION->local_userstatereport_cert_filters['mobile'] ?? optional_param('mobile', '', PARAM_RAW));
$spabove      = (int)($SESSION->local_userstatereport_cert_filters['spabove'] ?? optional_param('spabove', -1, PARAM_INT));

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

$filename = 'certificate_issued_report_' . date('Ymd_His') . '.csv';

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
    get_string('coursename', 'local_userstatereport'),
    get_string('typeofuser', 'local_userstatereport'),
    get_string('department', 'local_userstatereport'),
    get_string('designation', 'local_userstatereport'),
    get_string('state', 'local_userstatereport'),
    get_string('district', 'local_userstatereport'),
    get_string('posting', 'local_userstatereport'),
    get_string('spabove', 'local_userstatereport'),
    get_string('completiondate', 'local_userstatereport'),
    get_string('certissuedate', 'local_userstatereport'),
    get_string('certcode', 'local_userstatereport'),
]);

[$sql, $params] = local_userstatereport_build_certificate_report_sql(
    $typeofuserid,
    $statesid,
    $departmentid,
    $startdate,
    $enddate,
    $email,
    $mobile,
    $districtid,
    $spabove
);

$records = $DB->get_recordset_sql($sql, $params);

$sno = 1;
foreach ($records as $r) {
    $fullname = fullname($r);
    $coursename = local_userstatereport_filter_english_name($r->coursename);
    $mobile = !empty($r->mobile) ? $r->mobile : (!empty($r->phone1) ? $r->phone1 : '');
    $typeofuser = local_userstatereport_filter_english_name(!empty($r->type_name) ? $r->type_name : (!empty($r->typeofuserothervalue) ? $r->typeofuserothervalue : ''));
    $department = local_userstatereport_filter_english_name(!empty($r->dept_name) ? $r->dept_name : (!empty($r->departmentothervalue) ? $r->departmentothervalue : ''));
    $designation = local_userstatereport_filter_english_name(!empty($r->desig_name) ? $r->desig_name : (!empty($r->designationothervalue) ? $r->designationothervalue : ''));
    $state = local_userstatereport_filter_english_name(!empty($r->state_name) ? $r->state_name : (!empty($r->statesothervalue) ? $r->statesothervalue : ''));
    $district = local_userstatereport_filter_english_name(!empty($r->dist_name) ? $r->dist_name : (!empty($r->districtothervalue) ? $r->districtothervalue : ''));
    $posting = local_userstatereport_filter_english_name(!empty($r->post_name) ? $r->post_name : (!empty($r->postingothervalue) ? $r->postingothervalue : ''));
    $spabove_val = (!empty($r->spabove) && (int)$r->spabove === 1) ? 'Yes' : 'No';

    $compdate = !empty($r->course_timecompleted) ? userdate($r->course_timecompleted, get_string('strftimedatetime', 'langconfig')) : '';
    $certdate = !empty($r->cert_timecreated) ? userdate($r->cert_timecreated, get_string('strftimedatetime', 'langconfig')) : '';
    $certcode = !empty($r->cert_code) ? $r->cert_code : '';

    fputcsv($output, [
        $sno++,
        $r->username,
        $fullname,
        $r->email,
        $mobile,
        $coursename,
        $typeofuser,
        $department,
        $designation,
        $state,
        $district,
        $posting,
        $spabove_val,
        $compdate,
        $certdate,
        $certcode,
    ]);
}

$records->close();
fclose($output);
exit;
