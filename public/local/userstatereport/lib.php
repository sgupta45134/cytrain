<?php
// This file is part of Moodle - http://moodle.org/

defined('MOODLE_INTERNAL') || die();

/**
 * Get all user types for filter dropdown.
 *
 * @return array
 */
function local_userstatereport_get_types_of_user(): array
{
    global $DB;
    return $DB->get_records('userstatedata_type_of_user', null, 'type ASC');
}

/**
 * Get current user's type of user ID.
 *
 * @param int $userid
 * @return int Returns typeofuserid if found, 0 otherwise.
 */
function local_userstatereport_get_current_user_type_id(int $userid = 0): int
{
    global $USER, $DB;

    if ($userid <= 0) {
        $userid = (int)$USER->id;
    }
    if ($userid <= 0) {
        return 0;
    }

    // 1. Query userstatedata_complete_data
    $statedata = $DB->get_record('userstatedata_complete_data', ['userid' => $userid], 'typeofuserid');
    if ($statedata && !empty($statedata->typeofuserid)) {
        return (int)$statedata->typeofuserid;
    }

    // 2. Query user profile fields if available
    $sql = "SELECT d.data, f.datatype, f.param1
              FROM {user_info_data} d
              JOIN {user_info_field} f ON f.id = d.fieldid
             WHERE d.userid = :userid
               AND f.shortname IN ('typeofuser', 'type_of_user', 'typeofuserid', 'user_type', 'usertype', 'type_of_user_id')
               AND d.data IS NOT NULL AND d.data != ''";
    $infodata = $DB->get_records_sql($sql, ['userid' => $userid]);
    if (!empty($infodata)) {
        $info = reset($infodata);
        $val = trim($info->data);
        if ($info->datatype === 'menu' && is_numeric($val) && !empty($info->param1)) {
            $options = explode("\n", $info->param1);
            $idx = (int)$val;
            if (isset($options[$idx])) {
                $val = trim($options[$idx]);
            }
        }
        if (is_numeric($val) && (int)$val > 0) {
            return (int)$val;
        }
        $typeobj = $DB->get_record('userstatedata_type_of_user', ['type' => $val], 'id');
        if ($typeobj) {
            return (int)$typeobj->id;
        }
    }

    return 0;
}

/**
 * Get current user's state ID.
 *
 * @param int $userid
 * @return int Returns statesid if found, 0 otherwise.
 */
function local_userstatereport_get_current_user_state_id(int $userid = 0): int
{
    global $USER, $DB;

    if ($userid <= 0) {
        $userid = (int)$USER->id;
    }
    if ($userid <= 0) {
        return 0;
    }

    // 1. Query userstatedata_complete_data
    $statedata = $DB->get_record('userstatedata_complete_data', ['userid' => $userid], 'statesid');
    if ($statedata && !empty($statedata->statesid)) {
        return (int)$statedata->statesid;
    }

    // 2. Query user profile fields if available
    $sql = "SELECT d.data, f.datatype, f.param1
              FROM {user_info_data} d
              JOIN {user_info_field} f ON f.id = d.fieldid
             WHERE d.userid = :userid
               AND f.shortname IN ('state', 'states', 'statesid', 'state_id')
               AND d.data IS NOT NULL AND d.data != ''";
    $infodata = $DB->get_records_sql($sql, ['userid' => $userid]);
    if (!empty($infodata)) {
        $info = reset($infodata);
        $val = trim($info->data);
        if ($info->datatype === 'menu' && is_numeric($val) && !empty($info->param1)) {
            $options = explode("\n", $info->param1);
            $idx = (int)$val;
            if (isset($options[$idx])) {
                $val = trim($options[$idx]);
            }
        }
        if (is_numeric($val) && (int)$val > 0) {
            return (int)$val;
        }
        $stateobj = $DB->get_record('userstatedata_states', ['name' => $val], 'id');
        if ($stateobj) {
            return (int)$stateobj->id;
        }
    }

    return 0;
}

/**
 * Get state records for filter dropdown, optionally filtered by type of user.
 *
 * @param int $typeofuserid
 * @return array
 */
function local_userstatereport_get_states(int $typeofuserid = 0): array
{
    global $DB;
    if ($typeofuserid > 0) {
        $states = $DB->get_records('userstatedata_states', ['typeofuserid' => $typeofuserid], 'name ASC');
        if (!empty($states)) {
            return $states;
        }
    }
    $states = $DB->get_records('userstatedata_states', ['typeofuserid' => 1], 'name ASC');
    if (!empty($states)) {
        return $states;
    }
    return $DB->get_records('userstatedata_states', null, 'name ASC');
}

/**
 * Get department records for filter dropdown, strictly filtered by type of user.
 * Returns an empty array if typeofuserid is 0 or has no department records in DB.
 *
 * @param int $typeofuserid
 * @return array
 */
function local_userstatereport_get_departments(int $typeofuserid = 0): array
{
    global $DB;
    if ($typeofuserid > 0) {
        return $DB->get_records('userstatedata_department', ['typeofuserid' => $typeofuserid], 'name ASC');
    }
    return [];
}

/**
 * Get district records for filter dropdown, mapped to state via ncrb_statesid.
 *
 * @param int $statesid Moodle userstatedata_states.id
 * @return array
 */
function local_userstatereport_get_districts(int $statesid = 0): array
{
    global $DB;
    if ($statesid <= 0) {
        return [];
    }

    $state = $DB->get_record('userstatedata_states', ['id' => $statesid]);
    if (!$state) {
        return [];
    }

    $ncrbstateid = !empty($state->ncrb_statesid) ? (int)$state->ncrb_statesid : 0;
    if ($ncrbstateid <= 0) {
        return [];
    }

    $districts = $DB->get_records('userstatedata_district', ['statesid' => $ncrbstateid], 'name ASC');

    return $districts ?: [];
}

/**
 * Build WHERE clause and params for user state data report queries.
 *
 * @param int $typeofuserid Filter by type of user ID
 * @param int $statesid Filter by state ID
 * @param string $startdate Filter by registration start date (YYYY-MM-DD)
 * @param string $enddate Filter by registration end date (YYYY-MM-DD)
 * @param int $departmentid Filter by department ID
 * @param string $email Filter by user email
 * @param string $mobile Filter by mobile number
 * @param int $districtid Filter by district ID (or -1 for Other District)
 * @return array [$whereclause, $params]
 */
function local_userstatereport_build_where_sql(
    int $typeofuserid = 0,
    int $statesid = 0,
    string $startdate = '',
    string $enddate = '',
    int $departmentid = 0,
    string $email = '',
    string $mobile = '',
    int $districtid = 0,
    int $spabove = -1,
    string $createdby = ''
): array {
    $where = ["u.deleted = 0", "u.id > 1"];
    $params = [];

    if ($typeofuserid > 0) {
        $where[] = "cd.typeofuserid = :typeofuserid";
        $params['typeofuserid'] = $typeofuserid;
    } else if ($typeofuserid < 0) {
        $where[] = "1 = 2";
    }

    if ($statesid > 0) {
        $where[] = "cd.statesid = :statesid";
        $params['statesid'] = $statesid;
    } else if ($statesid == -1) {
        $where[] = "(cd.statesid = 0 OR (cd.statesothervalue IS NOT NULL AND cd.statesothervalue != ''))";
    } else if ($statesid < -1) {
        $where[] = "1 = 2";
    }

    if ($districtid > 0) {
        $where[] = "cd.districtid = :districtid";
        $params['districtid'] = $districtid;
    } else if ($districtid == -1) {
        $where[] = "(cd.districtid = 0 OR (cd.districtothervalue IS NOT NULL AND cd.districtothervalue != ''))";
    }

    if ($departmentid > 0) {
        $where[] = "cd.departmentid = :deptid";
        $params['deptid'] = $departmentid;
    } else if ($departmentid == -1) {
        $where[] = "(cd.departmentid = 0 OR (cd.departmentothervalue IS NOT NULL AND cd.departmentothervalue != ''))";
    }

    if ($spabove === 1) {
        $where[] = "cd.spabove = 1";
    } else if ($spabove === 0) {
        $where[] = "(cd.spabove = 0 OR cd.spabove IS NULL)";
    }

    if ($createdby === 'self') {
        $where[] = "((cd.createdby > 0 AND cd.createdby = u.id) OR ((cd.createdby IS NULL OR cd.createdby = 0) AND u.auth IS NOT NULL AND u.auth != '' AND u.auth != 'manual'))";
    } else if ($createdby === 'nodal') {
        $where[] = "(cd.createdby > 0 AND cd.createdby != u.id AND cd.createdby IN (SELECT DISTINCT ra.userid FROM {role_assignments} ra JOIN {role} r ON r.id = ra.roleid WHERE LOWER(r.shortname) = 'nodal'))";
    } else if ($createdby === 'admin') {
        $where[] = "((cd.createdby > 0 AND cd.createdby != u.id AND cd.createdby NOT IN (SELECT DISTINCT ra.userid FROM {role_assignments} ra JOIN {role} r ON r.id = ra.roleid WHERE LOWER(r.shortname) = 'nodal')) OR ((cd.createdby IS NULL OR cd.createdby = 0) AND (u.auth IS NULL OR u.auth = '' OR u.auth = 'manual')))";
    }

    if ($email !== '') {
        $where[] = "LOWER(u.email) LIKE LOWER(:email)";
        $params['email'] = '%' . $email . '%';
    }

    if ($mobile !== '') {
        $where[] = "(LOWER(cd.mobile) LIKE LOWER(:mobile1) OR LOWER(u.phone1) LIKE LOWER(:mobile2))";
        $params['mobile1'] = '%' . $mobile . '%';
        $params['mobile2'] = '%' . $mobile . '%';
    }

    $starttimestamp = 0;
    if (!empty($startdate)) {
        $ts = strtotime($startdate . ' 00:00:00');
        if ($ts !== false) {
            $starttimestamp = $ts;
        }
    }

    $endtimestamp = 0;
    if (!empty($enddate)) {
        $ts = strtotime($enddate . ' 23:59:59');
        if ($ts !== false) {
            $endtimestamp = $ts;
        }
    } else {
        // If no end date is selected, take enddate as current time.
        $endtimestamp = time();
    }

    if ($starttimestamp > 0) {
        $where[] = "u.timecreated >= :starttimestamp";
        $params['starttimestamp'] = $starttimestamp;
    }

    if ($endtimestamp > 0) {
        $where[] = "u.timecreated <= :endtimestamp";
        $params['endtimestamp'] = $endtimestamp;
    }

    $whereclause = implode(' AND ', $where);
    return [$whereclause, $params];
}

/**
 * Build SQL query and params for user state data report with date filters.
 *
 * @param int $typeofuserid Filter by type of user ID
 * @param int $statesid Filter by state ID
 * @param string $startdate Filter by registration start date (YYYY-MM-DD)
 * @param string $enddate Filter by registration end date (YYYY-MM-DD)
 * @param int $departmentid Filter by department ID
 * @param string $email Filter by user email
 * @param string $mobile Filter by mobile number
 * @param int $districtid Filter by district ID
 * @param int $spabove Filter by SP and Above (1=Yes, 0=No, -1=All)
 * @return array [$sql, $params]
 */
function local_userstatereport_build_report_sql(
    int $typeofuserid = 0,
    int $statesid = 0,
    string $startdate = '',
    string $enddate = '',
    int $departmentid = 0,
    string $email = '',
    string $mobile = '',
    int $districtid = 0,
    int $spabove = -1,
    string $createdby = ''
): array {
    [$whereclause, $params] = local_userstatereport_build_where_sql($typeofuserid, $statesid, $startdate, $enddate, $departmentid, $email, $mobile, $districtid, $spabove, $createdby);

    $sql = "SELECT u.id, u.username, u.firstname, u.lastname, u.email, u.phone1, u.timecreated, u.auth,
                   cd.id AS data_id, cd.typeofuserid, cd.typeofuserothervalue,
                   cd.designationid, cd.designationothervalue,
                   cd.statesid, cd.statesothervalue,
                   cd.districtid, cd.districtothervalue,
                   cd.postingid, cd.postingothervalue,
                   cd.departmentid, cd.departmentothervalue,
                   cd.mobile,
                   cd.spabove,
                   cd.createdby,
                   tu.type AS type_name,
                   des.name AS desig_name,
                   st.name AS state_name,
                   dis.name AS dist_name,
                   post.name AS post_name,
                   dept.name AS dept_name
              FROM {user} u
         LEFT JOIN {userstatedata_complete_data} cd ON cd.userid = u.id
         LEFT JOIN {userstatedata_type_of_user} tu ON tu.id = cd.typeofuserid
         LEFT JOIN {userstatedata_designation} des ON des.id = cd.designationid
         LEFT JOIN {userstatedata_states} st ON st.id = cd.statesid
         LEFT JOIN {userstatedata_district} dis ON dis.id = cd.districtid
         LEFT JOIN {userstatedata_posting} post ON post.id = cd.postingid
         LEFT JOIN {userstatedata_department} dept ON dept.id = cd.departmentid
             WHERE {$whereclause}
          ORDER BY u.timecreated DESC, u.id DESC";

    return [$sql, $params];
}

/**
 * Get report data for table display.
 *
 * @param int $typeofuserid
 * @param int $statesid
 * @param string $startdate
 * @param string $enddate
 * @param int $page
 * @param int $perpage
 * @param int $departmentid
 * @param string $email
 * @param string $mobile
 * @param int $districtid
 * @param int $spabove
 * @return array
 */
function local_userstatereport_get_report_data(
    int $typeofuserid = 0,
    int $statesid = 0,
    string $startdate = '',
    string $enddate = '',
    int $page = 0,
    int $perpage = 20,
    int $departmentid = 0,
    string $email = '',
    string $mobile = '',
    int $districtid = 0,
    int $spabove = -1,
    string $createdby = ''
): array {
    global $DB;
    [$sql, $params] = local_userstatereport_build_report_sql($typeofuserid, $statesid, $startdate, $enddate, $departmentid, $email, $mobile, $districtid, $spabove, $createdby);
    return $DB->get_records_sql($sql, $params, $page * $perpage, $perpage);
}

/**
 * Get total record count for report query.
 *
 * @param int $typeofuserid
 * @param int $statesid
 * @param string $startdate
 * @param string $enddate
 * @param int $departmentid
 * @param string $email
 * @param string $mobile
 * @param int $districtid
 * @param int $spabove
 * @param string $createdby
 * @return int
 */
function local_userstatereport_count_report_data(
    int $typeofuserid = 0,
    int $statesid = 0,
    string $startdate = '',
    string $enddate = '',
    int $departmentid = 0,
    string $email = '',
    string $mobile = '',
    int $districtid = 0,
    int $spabove = -1,
    string $createdby = ''
): int {
    global $DB;

    [$whereclause, $params] = local_userstatereport_build_where_sql($typeofuserid, $statesid, $startdate, $enddate, $departmentid, $email, $mobile, $districtid, $spabove, $createdby);

    $sql = "SELECT COUNT(u.id)
              FROM {user} u
         LEFT JOIN {userstatedata_complete_data} cd ON cd.userid = u.id
             WHERE {$whereclause}";

    return $DB->count_records_sql($sql, $params);
}

/**
 * Calculate summary metrics for report stats header.
 *
 * @param int $typeofuserid
 * @param int $statesid
 * @param string $startdate
 * @param string $enddate
 * @param int $departmentid
 * @param string $email
 * @param string $mobile
 * @param int $districtid
 * @param int $spabove
 * @param string $createdby
 * @return stdClass
 */
function local_userstatereport_get_stats(
    int $typeofuserid = 0,
    int $statesid = 0,
    string $startdate = '',
    string $enddate = '',
    int $departmentid = 0,
    string $email = '',
    string $mobile = '',
    int $districtid = 0,
    int $spabove = -1,
    string $createdby = ''
): stdClass {
    global $DB;

    $stats = new stdClass();
    $stats->totalusers = $DB->count_records_select('user', 'deleted = 0 AND id > 1');
    $stats->userswithstatedata = $DB->count_records('userstatedata_complete_data');

    if ($typeofuserid > 0) {
        $stats->typeusers = $DB->count_records('userstatedata_complete_data', ['typeofuserid' => $typeofuserid]);
    } else if ($typeofuserid < 0) {
        $stats->typeusers = 0;
    } else {
        $stats->typeusers = $stats->userswithstatedata;
    }

    if (!is_siteadmin()) {
        if ($typeofuserid > 0 && $statesid > 0) {
            $nodaltotal = local_userstatereport_count_report_data($typeofuserid, $statesid);
        } else {
            $nodaltotal = 0;
        }
        $stats->totalusers = $nodaltotal;
        $stats->userswithstatedata = $nodaltotal;
    }

    if ($statesid > 0) {
        $stats->stateusers = $DB->count_records('userstatedata_complete_data', ['statesid' => $statesid]);
    } else {
        $stats->stateusers = $stats->userswithstatedata;
    }

    $stats->filteredtotal = local_userstatereport_count_report_data($typeofuserid, $statesid, $startdate, $enddate, $departmentid, $email, $mobile, $districtid, $spabove, $createdby);

    return $stats;
}

/**
 * Format SP and Above value for HTML table display.
 *
 * @param mixed $spabove
 * @return string HTML
 */
function local_userstatereport_format_spabove($spabove): string
{
    if ($spabove !== null && (string)$spabove !== '') {
        $val = (int)$spabove;
        if ($val === 1) {
            return '<span class="badge badge-success">' . get_string('yes') . '</span>';
        } else {
            return '<span class="text-muted">' . get_string('no') . '</span>';
        }
    }
    return '<span class="text-muted">' . get_string('no') . '</span>';
}

/**
 * Resolve display value for a field (reference name or custom 'other' value).
 *
 * @param string|null $refname
 * @param string|null $othervalue
 * @return string
 */
function local_userstatereport_format_field_value(?string $refname, ?string $othervalue): string
{
    if (!empty($refname)) {
        return s($refname);
    }
    if (!empty($othervalue)) {
        return s($othervalue) . ' <span class="badge badge-info">' . get_string('other', 'local_userstatedata') . '</span>';
    }
    return '<span class="text-muted">' . get_string('notprovided', 'local_userstatereport') . '</span>';
}

/**
 * Clean multilang tags from a string and extract English content if present.
 * Supports {mlang en}...{mlang} tags, <span lang="en"...> tags, and Moodle format_string.
 *
 * @param string|null $text
 * @return string
 */
function local_userstatereport_filter_english_name(?string $text): string
{
    if (empty($text)) {
        return '';
    }

    $text = trim($text);

    // 1. Check for {mlang en}...{mlang} or {mlang en-us}...{mlang}
    if (preg_match('/\{mlang\s+en[a-z-]*\}(.*?)\{mlang\}/is', $text, $matches)) {
        $extracted = trim(strip_tags($matches[1]));
        if ($extracted !== '') {
            return $extracted;
        }
    }

    // 2. Check for HTML span with lang="en"
    if (preg_match('/<span[^>]*lang=["\']en[a-z-]*["\'][^>]*>(.*?)<\/span>/is', $text, $matches)) {
        $extracted = trim(strip_tags($matches[1]));
        if ($extracted !== '') {
            return $extracted;
        }
    }

    // 3. Fallback: if there are other {mlang xx}...{mlang} tags, strip them out or pick the first one
    if (strpos($text, '{mlang') !== false) {
        if (preg_match('/\{mlang\s+[a-z-]+\}(.*?)\{mlang\}/is', $text, $matches)) {
            $extracted = trim(strip_tags($matches[1]));
            if ($extracted !== '') {
                return $extracted;
            }
        }
        $text = preg_replace('/\{mlang[^}]*\}.*?\{mlang\}/is', '', $text);
    }

    // 4. Clean any residual multilang html spans if present
    if (strpos($text, 'class="multilang"') !== false || strpos($text, "class='multilang'") !== false) {
        $text = preg_replace('/<span[^>]*class=["\']multilang["\'][^>]*>.*?<\/span>/is', '', $text);
    }

    // 5. Pass through format_string if available or strip tags
    if (function_exists('format_string')) {
        $text = format_string($text, true);
    }

    return trim(strip_tags($text));
}

/**
 * Render top navigation tabs for switching between reports.
 *
 * @param string $activetab 'users', 'course', or 'certificate'
 * @return string HTML
 */
function local_userstatereport_render_tabs(string $activetab = 'users'): string
{
    global $CFG;

    $userurl = new moodle_url('/local/userstatereport/index.php');
    $certurl = new moodle_url('/local/userstatereport/certificate.php');

    $html = '<ul class="nav nav-tabs mb-3 userstatereport-tabs">';
    $html .= '<li class="nav-item">';
    $html .= '<a class="nav-link ' . ($activetab === 'users' ? 'active' : '') . '" href="' . $userurl . '">';
    $html .= '<i class="fa fa-users"></i> ' . get_string('registeredusersreport', 'local_userstatereport');
    $html .= '</a></li>';
    $html .= '<li class="nav-item">';
    $html .= '<a class="nav-link ' . ($activetab === 'certificate' ? 'active' : '') . '" href="' . $certurl . '">';
    $html .= '<i class="fa fa-certificate"></i> ' . get_string('certificateissuedreport', 'local_userstatereport');
    $html .= '</a></li>';
    $html .= '</ul>';

    return $html;
}

/**
 * Get courses for filter dropdown.
 *
 * @return array
 */
function local_userstatereport_get_courses(): array
{
    global $DB;
    $sql = "SELECT DISTINCT c.id, c.fullname, c.shortname
              FROM {course} c
             WHERE c.id > 1 AND (
                   EXISTS (SELECT 1 FROM {course_completions} cc WHERE cc.course = c.id AND cc.timecompleted > 0)
                OR EXISTS (SELECT 1 FROM {customcert} cert JOIN {customcert_issues} ci ON ci.customcertid = cert.id WHERE cert.course = c.id)
             )
          ORDER BY c.fullname ASC";
    $courses = $DB->get_records_sql($sql);
    if (empty($courses)) {
        $courses = $DB->get_records_select('course', 'id > 1', null, 'fullname ASC', 'id, fullname, shortname');
    }
    return $courses;
}

/**
 * Build WHERE clause and params for course completion & cert report query.
 *
 * @param int $courseid Filter by course ID
 * @param int $typeofuserid Filter by user type ID
 * @param int $statesid Filter by state ID
 * @param int $departmentid Filter by department ID
 * @param int $statusfilter 0 = All, 1 = Completed Only, 2 = Cert Issued Only
 * @param string $startdate Filter by start date (YYYY-MM-DD)
 * @param string $enddate Filter by end date (YYYY-MM-DD)
 * @param string $email Filter by email
 * @param string $mobile Filter by mobile
 * @param int $districtid Filter by district ID
 * @return array [$whereclause, $params]
 */
function local_userstatereport_build_course_where_sql(
    int $courseid = 0,
    int $typeofuserid = 0,
    int $statesid = 0,
    int $departmentid = 0,
    int $statusfilter = 0,
    string $startdate = '',
    string $enddate = '',
    string $email = '',
    string $mobile = '',
    int $districtid = 0
): array {
    $where = ["u.deleted = 0", "u.id > 1", "c.id > 1"];
    $params = [];

    if ($statusfilter == 1) {
        $where[] = "cc.timecompleted > 0";
    } else if ($statusfilter == 2) {
        $where[] = "ci.id IS NOT NULL";
    } else {
        $where[] = "(cc.timecompleted > 0 OR ci.id IS NOT NULL)";
    }

    if ($courseid > 0) {
        $where[] = "c.id = :courseid";
        $params['courseid'] = $courseid;
    }

    if ($typeofuserid > 0) {
        $where[] = "cd.typeofuserid = :typeofuserid";
        $params['typeofuserid'] = $typeofuserid;
    } else if ($typeofuserid < 0) {
        $where[] = "1 = 2";
    }

    if ($statesid > 0) {
        $where[] = "cd.statesid = :statesid";
        $params['statesid'] = $statesid;
    } else if ($statesid == -1) {
        $where[] = "(cd.statesid = 0 OR (cd.statesothervalue IS NOT NULL AND cd.statesothervalue != ''))";
    } else if ($statesid < -1) {
        $where[] = "1 = 2";
    }

    if ($districtid > 0) {
        $where[] = "cd.districtid = :districtid";
        $params['districtid'] = $districtid;
    } else if ($districtid == -1) {
        $where[] = "(cd.districtid = 0 OR (cd.districtothervalue IS NOT NULL AND cd.districtothervalue != ''))";
    }

    if ($departmentid > 0) {
        $where[] = "cd.departmentid = :deptid";
        $params['deptid'] = $departmentid;
    } else if ($departmentid == -1) {
        $where[] = "(cd.departmentid = 0 OR (cd.departmentothervalue IS NOT NULL AND cd.departmentothervalue != ''))";
    }

    if ($spabove === 1) {
        $where[] = "cd.spabove = 1";
    } else if ($spabove === 0) {
        $where[] = "(cd.spabove = 0 OR cd.spabove IS NULL)";
    }

    if ($email !== '') {
        $where[] = "LOWER(u.email) LIKE LOWER(:email)";
        $params['email'] = '%' . $email . '%';
    }

    if ($mobile !== '') {
        $where[] = "(LOWER(cd.mobile) LIKE LOWER(:mobile1) OR LOWER(u.phone1) LIKE LOWER(:mobile2))";
        $params['mobile1'] = '%' . $mobile . '%';
        $params['mobile2'] = '%' . $mobile . '%';
    }

    $starttimestamp = 0;
    if (!empty($startdate)) {
        $ts = strtotime($startdate . ' 00:00:00');
        if ($ts !== false) {
            $starttimestamp = $ts;
        }
    }

    $endtimestamp = 0;
    if (!empty($enddate)) {
        $ts = strtotime($enddate . ' 23:59:59');
        if ($ts !== false) {
            $endtimestamp = $ts;
        }
    } else {
        $endtimestamp = time();
    }

    if ($starttimestamp > 0) {
        $where[] = "COALESCE(cc.timecompleted, ci.timecreated) >= :starttimestamp";
        $params['starttimestamp'] = $starttimestamp;
    }

    if ($endtimestamp > 0) {
        $where[] = "COALESCE(cc.timecompleted, ci.timecreated) <= :endtimestamp";
        $params['endtimestamp'] = $endtimestamp;
    }

    $whereclause = implode(' AND ', $where);
    return [$whereclause, $params];
}

/**
 * Build SQL statement and params for course completion & custom cert report.
 *
 * @param int $courseid
 * @param int $typeofuserid
 * @param int $statesid
 * @param int $departmentid
 * @param int $statusfilter
 * @param string $startdate
 * @param string $enddate
 * @param string $email
 * @param string $mobile
 * @param int $districtid
 * @param int $spabove
 * @return array [$sql, $params]
 */
function local_userstatereport_build_course_report_sql(
    int $courseid = 0,
    int $typeofuserid = 0,
    int $statesid = 0,
    int $departmentid = 0,
    int $statusfilter = 0,
    string $startdate = '',
    string $enddate = '',
    string $email = '',
    string $mobile = '',
    int $districtid = 0,
    int $spabove = -1
): array {
    [$whereclause, $params] = local_userstatereport_build_course_where_sql(
        $courseid,
        $typeofuserid,
        $statesid,
        $departmentid,
        $statusfilter,
        $startdate,
        $enddate,
        $email,
        $mobile,
        $districtid,
        $spabove
    );

    $sql = "SELECT CONCAT(u.id, '_', c.id) AS unique_id,
                   u.id AS userid, u.username, u.firstname, u.lastname, u.email, u.phone1, u.timecreated AS user_timecreated,
                   c.id AS courseid, c.fullname AS coursename, c.shortname AS courseshortname,
                   cc.timecompleted AS course_timecompleted,
                   ci.id AS certissue_id, ci.code AS cert_code, ci.timecreated AS cert_timecreated,
                   cd.id AS data_id, cd.typeofuserid, cd.typeofuserothervalue,
                   cd.designationid, cd.designationothervalue,
                   cd.statesid, cd.statesothervalue,
                   cd.districtid, cd.districtothervalue,
                   cd.postingid, cd.postingothervalue,
                   cd.departmentid, cd.departmentothervalue,
                   cd.mobile,
                   cd.spabove,
                   tu.type AS type_name,
                   des.name AS desig_name,
                   st.name AS state_name,
                   dis.name AS dist_name,
                   post.name AS post_name,
                   dept.name AS dept_name
              FROM {user} u
              JOIN {course} c ON c.id > 1
         LEFT JOIN {course_completions} cc ON (cc.userid = u.id AND cc.course = c.id AND cc.timecompleted > 0)
         LEFT JOIN {customcert} cert ON cert.course = c.id
         LEFT JOIN {customcert_issues} ci ON (ci.customcertid = cert.id AND ci.userid = u.id)
         LEFT JOIN {userstatedata_complete_data} cd ON cd.userid = u.id
         LEFT JOIN {userstatedata_type_of_user} tu ON tu.id = cd.typeofuserid
         LEFT JOIN {userstatedata_designation} des ON des.id = cd.designationid
         LEFT JOIN {userstatedata_states} st ON st.id = cd.statesid
         LEFT JOIN {userstatedata_district} dis ON dis.id = cd.districtid
         LEFT JOIN {userstatedata_posting} post ON post.id = cd.postingid
         LEFT JOIN {userstatedata_department} dept ON dept.id = cd.departmentid
             WHERE {$whereclause}
          ORDER BY COALESCE(cc.timecompleted, ci.timecreated) DESC, u.id DESC";

    return [$sql, $params];
}

/**
 * Fetch course completion report records.
 *
 * @param int $courseid
 * @param int $typeofuserid
 * @param int $statesid
 * @param int $departmentid
 * @param int $statusfilter
 * @param string $startdate
 * @param string $enddate
 * @param int $page
 * @param int $perpage
 * @param string $email
 * @param string $mobile
 * @param int $districtid
 * @param int $spabove
 * @return array
 */
function local_userstatereport_get_course_report_data(
    int $courseid = 0,
    int $typeofuserid = 0,
    int $statesid = 0,
    int $departmentid = 0,
    int $statusfilter = 0,
    string $startdate = '',
    string $enddate = '',
    int $page = 0,
    int $perpage = 20,
    string $email = '',
    string $mobile = '',
    int $districtid = 0,
    int $spabove = -1
): array {
    global $DB;
    [$sql, $params] = local_userstatereport_build_course_report_sql(
        $courseid,
        $typeofuserid,
        $statesid,
        $departmentid,
        $statusfilter,
        $startdate,
        $enddate,
        $email,
        $mobile,
        $districtid,
        $spabove
    );
    return $DB->get_records_sql($sql, $params, $page * $perpage, $perpage);
}

/**
 * Count total records for course completion report query.
 *
 * @param int $courseid
 * @param int $typeofuserid
 * @param int $statesid
 * @param int $departmentid
 * @param int $statusfilter
 * @param string $startdate
 * @param string $enddate
 * @param string $email
 * @param string $mobile
 * @param int $districtid
 * @param int $spabove
 * @return int
 */
function local_userstatereport_count_course_report_data(
    int $courseid = 0,
    int $typeofuserid = 0,
    int $statesid = 0,
    int $departmentid = 0,
    int $statusfilter = 0,
    string $startdate = '',
    string $enddate = '',
    string $email = '',
    string $mobile = '',
    int $districtid = 0,
    int $spabove = -1
): int {
    global $DB;

    [$whereclause, $params] = local_userstatereport_build_course_where_sql(
        $courseid,
        $typeofuserid,
        $statesid,
        $departmentid,
        $statusfilter,
        $startdate,
        $enddate,
        $email,
        $mobile,
        $districtid,
        $spabove
    );

    $sql = "SELECT COUNT(*)
              FROM {user} u
              JOIN {course} c ON c.id > 1
         LEFT JOIN {course_completions} cc ON (cc.userid = u.id AND cc.course = c.id AND cc.timecompleted > 0)
         LEFT JOIN {customcert} cert ON cert.course = c.id
         LEFT JOIN {customcert_issues} ci ON (ci.customcertid = cert.id AND ci.userid = u.id)
         LEFT JOIN {userstatedata_complete_data} cd ON cd.userid = u.id
             WHERE {$whereclause}";

    return $DB->count_records_sql($sql, $params);
}

/**
 * Calculate stats for course completion report.
 *
 * @param int $courseid
 * @param int $typeofuserid
 * @param int $statesid
 * @param int $departmentid
 * @param int $statusfilter
 * @param string $startdate
 * @param string $enddate
 * @param string $email
 * @param string $mobile
 * @param int $districtid
 * @param int $spabove
 * @return stdClass
 */
function local_userstatereport_get_course_stats(
    int $courseid = 0,
    int $typeofuserid = 0,
    int $statesid = 0,
    int $departmentid = 0,
    int $statusfilter = 0,
    string $startdate = '',
    string $enddate = '',
    string $email = '',
    string $mobile = '',
    int $districtid = 0,
    int $spabove = -1
): stdClass {
    global $DB;

    $stats = new stdClass();
    if (!is_siteadmin()) {
        if ($typeofuserid > 0 && $statesid > 0) {
            $stats->totalcompletions = local_userstatereport_count_course_report_data(0, $typeofuserid, $statesid, 0, 1);
            $stats->totalcertsissued = local_userstatereport_count_course_report_data(0, $typeofuserid, $statesid, 0, 2);
        } else {
            $stats->totalcompletions = 0;
            $stats->totalcertsissued = 0;
        }
    } else {
        $stats->totalcompletions = $DB->count_records_select('course_completions', 'timecompleted > 0');
        $stats->totalcertsissued = $DB->count_records('customcert_issues');
    }

    $stats->filteredtotal = local_userstatereport_count_course_report_data(
        $courseid,
        $typeofuserid,
        $statesid,
        $departmentid,
        $statusfilter,
        $startdate,
        $enddate,
        $email,
        $mobile,
        $districtid,
        $spabove
    );

    return $stats;
}

/**
 * Build WHERE clause and params for certificate issued report query.
 *
 * @param int $typeofuserid Filter by user type ID
 * @param int $statesid Filter by state ID
 * @param int $departmentid Filter by department ID
 * @param string $startdate Filter by certificate issued start date (YYYY-MM-DD)
 * @param string $enddate Filter by certificate issued end date (YYYY-MM-DD)
 * @param string $email Filter by user email
 * @param string $mobile Filter by mobile number
 * @param int $districtid Filter by district ID
 * @return array [$whereclause, $params]
 */
function local_userstatereport_build_certificate_where_sql(
    int $typeofuserid = 0,
    int $statesid = 0,
    int $departmentid = 0,
    string $startdate = '',
    string $enddate = '',
    string $email = '',
    string $mobile = '',
    int $districtid = 0,
    int $spabove = -1
): array {
    $where = ["u.deleted = 0", "u.id > 1", "c.id > 1", "ci.id IS NOT NULL"];
    $params = [];

    if ($typeofuserid > 0) {
        $where[] = "cd.typeofuserid = :typeofuserid";
        $params['typeofuserid'] = $typeofuserid;
    } else if ($typeofuserid < 0) {
        $where[] = "1 = 2";
    }

    if ($statesid > 0) {
        $where[] = "cd.statesid = :statesid";
        $params['statesid'] = $statesid;
    } else if ($statesid == -1) {
        $where[] = "(cd.statesid = 0 OR (cd.statesothervalue IS NOT NULL AND cd.statesothervalue != ''))";
    } else if ($statesid < -1) {
        $where[] = "1 = 2";
    }

    if ($districtid > 0) {
        $where[] = "cd.districtid = :districtid";
        $params['districtid'] = $districtid;
    } else if ($districtid == -1) {
        $where[] = "(cd.districtid = 0 OR (cd.districtothervalue IS NOT NULL AND cd.districtothervalue != ''))";
    }

    if ($departmentid > 0) {
        $where[] = "cd.departmentid = :deptid";
        $params['deptid'] = $departmentid;
    } else if ($departmentid == -1) {
        $where[] = "(cd.departmentid = 0 OR (cd.departmentothervalue IS NOT NULL AND cd.departmentothervalue != ''))";
    }

    if ($spabove === 1) {
        $where[] = "cd.spabove = 1";
    } else if ($spabove === 0) {
        $where[] = "(cd.spabove = 0 OR cd.spabove IS NULL)";
    }

    if ($email !== '') {
        $where[] = "LOWER(u.email) LIKE LOWER(:email)";
        $params['email'] = '%' . $email . '%';
    }

    if ($mobile !== '') {
        $where[] = "(LOWER(cd.mobile) LIKE LOWER(:mobile1) OR LOWER(u.phone1) LIKE LOWER(:mobile2))";
        $params['mobile1'] = '%' . $mobile . '%';
        $params['mobile2'] = '%' . $mobile . '%';
    }

    $starttimestamp = 0;
    if (!empty($startdate)) {
        $ts = strtotime($startdate . ' 00:00:00');
        if ($ts !== false) {
            $starttimestamp = $ts;
        }
    }

    $endtimestamp = 0;
    if (!empty($enddate)) {
        $ts = strtotime($enddate . ' 23:59:59');
        if ($ts !== false) {
            $endtimestamp = $ts;
        }
    } else {
        $endtimestamp = time();
    }

    if ($starttimestamp > 0) {
        $where[] = "ci.timecreated >= :starttimestamp";
        $params['starttimestamp'] = $starttimestamp;
    }

    if ($endtimestamp > 0) {
        $where[] = "ci.timecreated <= :endtimestamp";
        $params['endtimestamp'] = $endtimestamp;
    }

    $whereclause = implode(' AND ', $where);
    return [$whereclause, $params];
}

/**
 * Build SQL statement and params for certificate issued report.
 *
 * @param int $typeofuserid
 * @param int $statesid
 * @param int $departmentid
 * @param string $startdate
 * @param string $enddate
 * @param string $email
 * @param string $mobile
 * @param int $districtid
 * @param int $spabove
 * @return array [$sql, $params]
 */
function local_userstatereport_build_certificate_report_sql(
    int $typeofuserid = 0,
    int $statesid = 0,
    int $departmentid = 0,
    string $startdate = '',
    string $enddate = '',
    string $email = '',
    string $mobile = '',
    int $districtid = 0,
    int $spabove = -1
): array {
    [$whereclause, $params] = local_userstatereport_build_certificate_where_sql(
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

    $sql = "SELECT CONCAT(ci.id, '_', u.id) AS unique_id,
                   u.id AS userid, u.username, u.firstname, u.lastname, u.email, u.phone1, u.timecreated AS user_timecreated,
                   c.id AS courseid, c.fullname AS coursename, c.shortname AS courseshortname,
                   cc.timecompleted AS course_timecompleted,
                   ci.id AS certissue_id, ci.code AS cert_code, ci.timecreated AS cert_timecreated,
                   cd.id AS data_id, cd.typeofuserid, cd.typeofuserothervalue,
                   cd.designationid, cd.designationothervalue,
                   cd.statesid, cd.statesothervalue,
                   cd.districtid, cd.districtothervalue,
                   cd.postingid, cd.postingothervalue,
                   cd.departmentid, cd.departmentothervalue,
                   cd.mobile,
                   cd.spabove,
                   tu.type AS type_name,
                   des.name AS desig_name,
                   st.name AS state_name,
                   dis.name AS dist_name,
                   post.name AS post_name,
                   dept.name AS dept_name
              FROM {customcert_issues} ci
              JOIN {customcert} cert ON cert.id = ci.customcertid
              JOIN {course} c ON c.id = cert.course
              JOIN {user} u ON u.id = ci.userid
         LEFT JOIN {course_completions} cc ON (cc.userid = u.id AND cc.course = c.id AND cc.timecompleted > 0)
         LEFT JOIN {userstatedata_complete_data} cd ON cd.userid = u.id
         LEFT JOIN {userstatedata_type_of_user} tu ON tu.id = cd.typeofuserid
         LEFT JOIN {userstatedata_designation} des ON des.id = cd.designationid
         LEFT JOIN {userstatedata_states} st ON st.id = cd.statesid
         LEFT JOIN {userstatedata_district} dis ON dis.id = cd.districtid
         LEFT JOIN {userstatedata_posting} post ON post.id = cd.postingid
         LEFT JOIN {userstatedata_department} dept ON dept.id = cd.departmentid
             WHERE {$whereclause}
          ORDER BY ci.timecreated DESC, ci.id DESC";

    return [$sql, $params];
}

/**
 * Fetch certificate issued report records.
 *
 * @param int $typeofuserid
 * @param int $statesid
 * @param int $departmentid
 * @param string $startdate
 * @param string $enddate
 * @param int $page
 * @param int $perpage
 * @param string $email
 * @param string $mobile
 * @param int $districtid
 * @param int $spabove
 * @return array
 */
function local_userstatereport_get_certificate_report_data(
    int $typeofuserid = 0,
    int $statesid = 0,
    int $departmentid = 0,
    string $startdate = '',
    string $enddate = '',
    int $page = 0,
    int $perpage = 20,
    string $email = '',
    string $mobile = '',
    int $districtid = 0,
    int $spabove = -1
): array {
    global $DB;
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
    return $DB->get_records_sql($sql, $params, $page * $perpage, $perpage);
}

/**
 * Count total records for certificate issued report query.
 *
 * @param int $typeofuserid
 * @param int $statesid
 * @param int $departmentid
 * @param string $startdate
 * @param string $enddate
 * @param string $email
 * @param string $mobile
 * @param int $districtid
 * @param int $spabove
 * @return int
 */
function local_userstatereport_count_certificate_report_data(
    int $typeofuserid = 0,
    int $statesid = 0,
    int $departmentid = 0,
    string $startdate = '',
    string $enddate = '',
    string $email = '',
    string $mobile = '',
    int $districtid = 0,
    int $spabove = -1
): int {
    global $DB;

    [$whereclause, $params] = local_userstatereport_build_certificate_where_sql(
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

    $sql = "SELECT COUNT(ci.id)
              FROM {customcert_issues} ci
              JOIN {customcert} cert ON cert.id = ci.customcertid
              JOIN {course} c ON c.id = cert.course
              JOIN {user} u ON u.id = ci.userid
         LEFT JOIN {userstatedata_complete_data} cd ON cd.userid = u.id
             WHERE {$whereclause}";

    return $DB->count_records_sql($sql, $params);
}

/**
 * Calculate stats for certificate issued report.
 *
 * @param int $typeofuserid
 * @param int $statesid
 * @param int $departmentid
 * @param string $startdate
 * @param string $enddate
 * @param string $email
 * @param string $mobile
 * @param int $districtid
 * @param int $spabove
 * @return stdClass
 */
function local_userstatereport_get_certificate_stats(
    int $typeofuserid = 0,
    int $statesid = 0,
    int $departmentid = 0,
    string $startdate = '',
    string $enddate = '',
    string $email = '',
    string $mobile = '',
    int $districtid = 0,
    int $spabove = -1
): stdClass {
    global $DB;

    $stats = new stdClass();
    if (!is_siteadmin()) {
        if ($typeofuserid > 0 && $statesid > 0) {
            $stats->totalcertsissued = local_userstatereport_count_certificate_report_data($typeofuserid, $statesid);
        } else {
            $stats->totalcertsissued = 0;
        }
    } else {
        $stats->totalcertsissued = $DB->count_records('customcert_issues');
    }
    $stats->filteredtotal = local_userstatereport_count_certificate_report_data(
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

    return $stats;
}

/**
 * Determine the user-facing 'Created By' label based on createdby field, user ID, auth, and roles.
 *
 * Rules:
 * - If created by the user themselves (or self signup where createdby is user id or 0 with non-manual auth): "Self"
 * - If created by a user with the 'nodal' role: "State Nodal"
 * - If created by an admin (or manual creation fallback): "I4C Admin"
 *
 * @param int $userid The ID of the user being reported on.
 * @param int|null $createdby The createdby field from mdl_userstatedata_complete_data.
 * @param string $auth The auth method of the user.
 * @return string The display label ('Self', 'I4C Admin', or 'State Nodal').
 */
function local_userstatereport_get_created_by_label(int $userid, $createdby, string $auth = ''): string
{
    global $DB;
    static $nodalusers = null;
    static $adminusers = null;

    $createdby = !empty($createdby) ? (int)$createdby : 0;

    // 1. If createdby equals the user's own id -> Self
    if ($createdby > 0 && $createdby === $userid) {
        return get_string('createdby_self', 'local_userstatereport');
    }

    // 2. If createdby is set to another user ID
    if ($createdby > 0) {
        // Cache nodal role user IDs
        if ($nodalusers === null) {
            $nodalusers = $DB->get_fieldset_sql(
                "SELECT DISTINCT ra.userid
                   FROM {role_assignments} ra
                   JOIN {role} r ON r.id = ra.roleid
                  WHERE LOWER(r.shortname) = 'nodal'"
            );
            $nodalusers = array_map('intval', $nodalusers ?: []);
        }

        if (in_array($createdby, $nodalusers, true)) {
            return get_string('createdby_nodal', 'local_userstatereport');
        }

        // Cache admin user IDs
        if ($adminusers === null) {
            $siteadmins = explode(',', get_config('core', 'siteadmins'));
            $adminusers = array_map('intval', array_filter($siteadmins));
        }

        if (in_array($createdby, $adminusers, true) || is_siteadmin($createdby)) {
            return get_string('createdby_admin', 'local_userstatereport');
        }

        // Check if creator has siteadmin / config capability
        $creatorcontext = context_system::instance();
        if (has_capability('moodle/site:config', $creatorcontext, $createdby)) {
            return get_string('createdby_admin', 'local_userstatereport');
        }

        // Fallback for administrative users who created the account
        return get_string('createdby_admin', 'local_userstatereport');
    }

    // 3. Fallback when createdby == 0 / null
    // If account was created via self-registration / non-manual auth -> Self
    if (!empty($auth) && $auth !== 'manual') {
        return get_string('createdby_self', 'local_userstatereport');
    }

    // If manual creation without createdby set -> I4C Admin
    return get_string('createdby_admin', 'local_userstatereport');
}

