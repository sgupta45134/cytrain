<?php
// This file is part of Moodle - http://moodle.org/

require_once('../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/local/userstatereport/lib.php');

require_login();

$context = context_system::instance();
require_capability('local/userstatereport:view', $context);

$isadmin = is_siteadmin();
$forcedtypeid = null;
$forcedstateid = null;
if (!$isadmin) {
    $currenttype = local_userstatereport_get_current_user_type_id();
    $forcedtypeid = ($currenttype > 0) ? $currenttype : -1;
    $currentstate = local_userstatereport_get_current_user_state_id();
    $forcedstateid = ($currentstate > 0) ? $currentstate : -999;
}

// Initialize session filter storage for certificate report if not set or enforce forced type/state
if (!isset($SESSION->local_userstatereport_cert_filters)) {
    $SESSION->local_userstatereport_cert_filters = [
        'typeofuserid' => ($forcedtypeid !== null) ? $forcedtypeid : 0,
        'statesid' => ($forcedstateid !== null) ? $forcedstateid : 0,
        'districtid' => 0,
        'departmentid' => 0,
        'startdate' => '',
        'enddate' => '',
        'email' => '',
        'mobile' => '',
        'spabove' => -1,
    ];
} else {
    if ($forcedtypeid !== null) {
        $SESSION->local_userstatereport_cert_filters['typeofuserid'] = $forcedtypeid;
    }
    if ($forcedstateid !== null) {
        $SESSION->local_userstatereport_cert_filters['statesid'] = $forcedstateid;
    }
}

// Reset filters if requested
if (optional_param('reset', 0, PARAM_BOOL)) {
    $SESSION->local_userstatereport_cert_filters = [
        'typeofuserid' => ($forcedtypeid !== null) ? $forcedtypeid : 0,
        'statesid' => ($forcedstateid !== null) ? $forcedstateid : 0,
        'districtid' => 0,
        'departmentid' => 0,
        'startdate' => '',
        'enddate' => '',
        'email' => '',
        'mobile' => '',
        'spabove' => -1,
    ];
    redirect(new moodle_url('/local/userstatereport/certificate.php'));
}

// Process submitted filter values
if ($_SERVER['REQUEST_METHOD'] === 'POST' || optional_param('filter_submitted', 0, PARAM_BOOL)) {
    $oldtype = (int) ($SESSION->local_userstatereport_cert_filters['typeofuserid'] ?? 0);
    $newtype = ($forcedtypeid !== null) ? $forcedtypeid : optional_param('typeofuserid', 0, PARAM_INT);

    if ($newtype !== $oldtype) {
        $SESSION->local_userstatereport_cert_filters = [
            'typeofuserid' => $newtype,
            'statesid' => ($forcedstateid !== null) ? $forcedstateid : 0,
            'districtid' => 0,
            'departmentid' => 0,
            'startdate' => optional_param('startdate', (string)($SESSION->local_userstatereport_cert_filters['startdate'] ?? ''), PARAM_RAW),
            'enddate' => optional_param('enddate', (string)($SESSION->local_userstatereport_cert_filters['enddate'] ?? ''), PARAM_RAW),
            'email' => '',
            'mobile' => '',
            'spabove' => optional_param('spabove', -1, PARAM_INT),
        ];
    } else {
        $SESSION->local_userstatereport_cert_filters['typeofuserid'] = $newtype;
        $SESSION->local_userstatereport_cert_filters['statesid'] = ($forcedstateid !== null) ? $forcedstateid : optional_param('statesid', 0, PARAM_INT);
        $SESSION->local_userstatereport_cert_filters['districtid'] = optional_param('districtid', 0, PARAM_INT);
        $SESSION->local_userstatereport_cert_filters['departmentid'] = optional_param('departmentid', 0, PARAM_INT);
        $SESSION->local_userstatereport_cert_filters['startdate'] = optional_param('startdate', '', PARAM_RAW);
        $SESSION->local_userstatereport_cert_filters['enddate'] = optional_param('enddate', '', PARAM_RAW);
        $SESSION->local_userstatereport_cert_filters['email'] = trim(optional_param('email', '', PARAM_RAW));
        $SESSION->local_userstatereport_cert_filters['mobile'] = trim(optional_param('mobile', '', PARAM_RAW));
        $SESSION->local_userstatereport_cert_filters['spabove'] = optional_param('spabove', -1, PARAM_INT);
    }
}

// Read active filters from SESSION
$typeofuserid = ($forcedtypeid !== null) ? $forcedtypeid : (int) ($SESSION->local_userstatereport_cert_filters['typeofuserid'] ?? 0);
$statesid = ($forcedstateid !== null) ? $forcedstateid : (int) ($SESSION->local_userstatereport_cert_filters['statesid'] ?? 0);
$districtid = (int) ($SESSION->local_userstatereport_cert_filters['districtid'] ?? 0);
$departmentid = (int) ($SESSION->local_userstatereport_cert_filters['departmentid'] ?? 0);
$startdate = (string) ($SESSION->local_userstatereport_cert_filters['startdate'] ?? '');
$enddate = (string) ($SESSION->local_userstatereport_cert_filters['enddate'] ?? '');
$email = (string) ($SESSION->local_userstatereport_cert_filters['email'] ?? '');
$mobile = (string) ($SESSION->local_userstatereport_cert_filters['mobile'] ?? '');
$spabove = (int) ($SESSION->local_userstatereport_cert_filters['spabove'] ?? -1);

$page = optional_param('page', 0, PARAM_INT);
$perpage = optional_param('perpage', 20, PARAM_INT);

$url = new moodle_url('/local/userstatereport/certificate.php');

$PAGE->set_url($url);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('certificateissuedreport', 'local_userstatereport'));
$PAGE->set_heading(get_string('certificateissuedreport', 'local_userstatereport'));

$PAGE->requires->css('/local/userstatereport/styles.css');

// Load dropdown filter options
$user_types = $isadmin ? local_userstatereport_get_types_of_user() : [];
$states = local_userstatereport_get_states($typeofuserid);
if ($statesid > 0 && !isset($states[$statesid]) && $forcedstateid === null) {
    $statesid = 0;
    $SESSION->local_userstatereport_cert_filters['statesid'] = 0;
}
$districts = ($statesid > 0) ? local_userstatereport_get_districts($statesid) : [];
$departments = ($typeofuserid > 0) ? local_userstatereport_get_departments($typeofuserid) : [];

$has_departments = ($typeofuserid > 0 && !empty($departments));
if (!$has_departments) {
    $departmentid = 0;
}
$has_districts = ($statesid > 0 && !empty($districts));
if (!$has_districts) {
    $districtid = 0;
    $SESSION->local_userstatereport_cert_filters['districtid'] = 0;
}
$col_class = 'col-md-3';

// Fetch stats & data
$isfiltered = (
    ($isadmin && ($typeofuserid !== 0 || $statesid !== 0)) ||
    $districtid !== 0 ||
    $departmentid !== 0 ||
    $startdate !== '' ||
    $enddate !== '' ||
    $email !== '' ||
    $mobile !== '' ||
    $spabove !== -1
);

$stats = local_userstatereport_get_certificate_stats($typeofuserid, $statesid, $departmentid, $startdate, $enddate, $email, $mobile, $districtid, $spabove);
$totalrecords = local_userstatereport_count_certificate_report_data($typeofuserid, $statesid, $departmentid, $startdate, $enddate, $email, $mobile, $districtid, $spabove);
$records = local_userstatereport_get_certificate_report_data($typeofuserid, $statesid, $departmentid, $startdate, $enddate, $page, $perpage, $email, $mobile, $districtid, $spabove);
$filtereduserscount = $isfiltered ? $stats->filteredtotal : 0;

echo $OUTPUT->header();
echo local_userstatereport_render_tabs('certificate');
?>
<div class="container-fluid local-userstatereport-container">

    <!-- Summary Stats Cards -->
    <div class="userstatereport-stats">
        <div class="stat-box stat-success">
            <div class="stat-label"><?php echo get_string('totalcertsissued', 'local_userstatereport'); ?></div>
            <div class="stat-value"><?php echo $stats->totalcertsissued; ?></div>
        </div>
        <div class="stat-box stat-warning">
            <div class="stat-label"><?php echo get_string('filteredusers', 'local_userstatereport'); ?></div>
            <div class="stat-value"><?php echo $filtereduserscount; ?></div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="userstatereport-card userstatereport-filters mb-4">
        <form method="post" action="<?php echo $CFG->wwwroot; ?>/local/userstatereport/certificate.php">
            <input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>">
            <input type="hidden" name="filter_submitted" value="1">
            <div class="row align-items-end">

                <?php if ($isadmin): ?>
                <!-- 1. Type of User Filter -->
                <div class="<?php echo $col_class; ?> mb-3">
                    <label
                        for="filter_typeofuserid"><?php echo get_string('filterbytypeofuser', 'local_userstatereport'); ?></label>
                    <select name="typeofuserid" id="filter_typeofuserid" class="custom-select form-control w-100"
                        onchange="this.form.submit()">
                        <option value="0"><?php echo get_string('alltypes', 'local_userstatereport'); ?></option>
                        <?php foreach ($user_types as $t): ?>
                            <option value="<?php echo $t->id; ?>" <?php echo ($typeofuserid == $t->id) ? 'selected' : ''; ?>>
                                <?php echo s($t->type); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php else: ?>
                <input type="hidden" name="typeofuserid" value="<?php echo $typeofuserid; ?>">
                <?php endif; ?>

                <!-- 2. Department Filter (if applicable) -->
                <?php if ($has_departments): ?>
                    <div class="<?php echo $col_class; ?> mb-3">
                        <label
                            for="filter_departmentid"><?php echo get_string('filterbydepartment', 'local_userstatereport'); ?></label>
                        <select name="departmentid" id="filter_departmentid" class="custom-select form-control w-100">
                            <option value="0"><?php echo get_string('alldepartments', 'local_userstatereport'); ?></option>
                            <option value="-1" <?php echo ($departmentid == -1) ? 'selected' : ''; ?>>
                                <?php echo get_string('otherdepartment', 'local_userstatereport'); ?>
                            </option>
                            <?php foreach ($departments as $d): ?>
                                <option value="<?php echo $d->id; ?>" <?php echo ($departmentid == $d->id) ? 'selected' : ''; ?>>
                                    <?php echo s($d->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <?php if ($isadmin): ?>
                <!-- 3. State Filter -->
                <div class="<?php echo $col_class; ?> mb-3">
                    <label
                        for="filter_statesid"><?php echo get_string('filterbystate', 'local_userstatereport'); ?></label>
                    <select name="statesid" id="filter_statesid" class="custom-select form-control w-100" onchange="this.form.submit()">
                        <option value="0"><?php echo get_string('allstates', 'local_userstatereport'); ?></option>
                        <option value="-1" <?php echo ($statesid == -1) ? 'selected' : ''; ?>>
                            <?php echo get_string('otherstate', 'local_userstatereport'); ?>
                        </option>
                        <?php foreach ($states as $s): ?>
                            <option value="<?php echo $s->id; ?>" <?php echo ($statesid == $s->id) ? 'selected' : ''; ?>>
                                <?php echo s($s->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php else: ?>
                <input type="hidden" name="statesid" value="<?php echo $statesid; ?>">
                <?php endif; ?>

                <!-- 4. District Filter (Mapped through State) -->
                <?php if ($has_districts): ?>
                    <div class="<?php echo $col_class; ?> mb-3">
                        <label
                            for="filter_districtid"><?php echo get_string('filterbydistrict', 'local_userstatereport'); ?></label>
                        <select name="districtid" id="filter_districtid" class="custom-select form-control w-100">
                            <option value="0"><?php echo get_string('alldistricts', 'local_userstatereport'); ?></option>
                            <option value="-1" <?php echo ($districtid == -1) ? 'selected' : ''; ?>>
                                <?php echo get_string('otherdistrict', 'local_userstatereport'); ?>
                            </option>
                            <?php foreach ($districts as $dis): ?>
                                <option value="<?php echo $dis->id; ?>" <?php echo ($districtid == $dis->id) ? 'selected' : ''; ?>>
                                    <?php echo s($dis->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <!-- 5. Email Filter -->
                <div class="<?php echo $col_class; ?> mb-3">
                    <label for="filter_email"><?php echo get_string('filterbyemail', 'local_userstatereport'); ?></label>
                    <input type="text" name="email" id="filter_email" class="form-control w-100" placeholder="<?php echo get_string('email', 'local_userstatereport'); ?>" value="<?php echo s($email); ?>">
                </div>

                <!-- 6. Mobile Number Filter -->
                <div class="<?php echo $col_class; ?> mb-3">
                    <label for="filter_mobile"><?php echo get_string('filterbymobile', 'local_userstatereport'); ?></label>
                    <input type="text" name="mobile" id="filter_mobile" class="form-control w-100" placeholder="<?php echo get_string('mobile', 'local_userstatereport'); ?>" value="<?php echo s($mobile); ?>">
                </div>

                <!-- 7. Start Date -->
                <div class="<?php echo $col_class; ?> mb-3">
                    <label
                        for="filter_startdate"><?php echo get_string('startdate', 'local_userstatereport'); ?></label>
                    <input type="date" name="startdate" id="filter_startdate" class="form-control w-100"
                        value="<?php echo s($startdate); ?>">
                </div>

                <!-- 7. End Date -->
                <div class="<?php echo $col_class; ?> mb-3">
                    <label for="filter_enddate"><?php echo get_string('enddate', 'local_userstatereport'); ?></label>
                    <input type="date" name="enddate" id="filter_enddate" class="form-control w-100"
                        value="<?php echo s($enddate); ?>">
                </div>

                <!-- 8. SP and Above Filter -->
                <div class="<?php echo $col_class; ?> mb-3">
                    <label for="filter_spabove"><?php echo get_string('filterbyspabove', 'local_userstatereport'); ?></label>
                    <select name="spabove" id="filter_spabove" class="custom-select form-control w-100">
                        <option value="-1" <?php echo ($spabove === -1) ? 'selected' : ''; ?>><?php echo get_string('allspabove', 'local_userstatereport'); ?></option>
                        <option value="1" <?php echo ($spabove === 1) ? 'selected' : ''; ?>><?php echo get_string('spabove_yes', 'local_userstatereport'); ?></option>
                        <option value="0" <?php echo ($spabove === 0) ? 'selected' : ''; ?>><?php echo get_string('spabove_no', 'local_userstatereport'); ?></option>
                    </select>
                </div>

            </div>

            <!-- Action Buttons Row -->
            <div class="userstatereport-filter-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-filter"></i> <?php echo get_string('applyfilters', 'local_userstatereport'); ?>
                </button>
                <a href="<?php echo $CFG->wwwroot; ?>/local/userstatereport/certificate.php?reset=1"
                    class="btn btn-secondary">
                    <i class="fa fa-refresh"></i> <?php echo get_string('resetfilters', 'local_userstatereport'); ?>
                </a>
                <a href="<?php echo $CFG->wwwroot; ?>/local/userstatereport/export_certificate.php" class="btn btn-success">
                    <i class="fa fa-download"></i> <?php echo get_string('exportcsv', 'local_userstatereport'); ?>
                </a>
            </div>
        </form>
    </div>

    <!-- Data Table Card -->
    <div class="userstatereport-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="m-0"><?php echo get_string('certificateissuedreport', 'local_userstatereport'); ?></h4>
        </div>

        <?php if (empty($records)): ?>
            <div class="alert alert-info">
                <?php echo get_string('norecordsfound', 'local_userstatereport'); ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered userstatereport-table">
                    <thead>
                        <tr>
                            <th title="<?php echo get_string('serialnumber', 'local_userstatereport'); ?>"><?php echo get_string('serialno', 'local_userstatereport'); ?></th>
                            <th><?php echo get_string('userdetails', 'local_userstatereport'); ?></th>
                            <th><?php echo get_string('mobile', 'local_userstatereport'); ?></th>
                            <th><?php echo get_string('coursename', 'local_userstatereport'); ?></th>
                            <th><?php echo get_string('typeofuser', 'local_userstatereport'); ?></th>
                            <th><?php echo get_string('department', 'local_userstatereport'); ?></th>
                            <th><?php echo get_string('designation', 'local_userstatereport'); ?></th>
                            <th><?php echo get_string('state', 'local_userstatereport'); ?></th>
                            <th><?php echo get_string('district', 'local_userstatereport'); ?></th>
                            <th><?php echo get_string('posting', 'local_userstatereport'); ?></th>
                            <th><?php echo get_string('spabove', 'local_userstatereport'); ?></th>
                            <th><?php echo get_string('completiondate', 'local_userstatereport'); ?></th>
                            <th><?php echo get_string('certissuedate', 'local_userstatereport'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $index = $page * $perpage + 1;
                        foreach ($records as $row):
                            $coursename_display = local_userstatereport_filter_english_name($row->coursename);
                            $mobile = !empty($row->mobile) ? $row->mobile : (!empty($row->phone1) ? $row->phone1 : '-');
                            // Format Type of User
                            $type_display = '-';
                            if (!empty($row->type_name)) {
                                $type_display = s(local_userstatereport_filter_english_name($row->type_name));
                                if (!empty($row->typeofuserothervalue)) {
                                    $type_display .= ' (' . s(local_userstatereport_filter_english_name($row->typeofuserothervalue)) . ')';
                                }
                            }

                            // Format Department
                            $dept_display = '-';
                            if (!empty($row->dept_name)) {
                                $dept_display = s(local_userstatereport_filter_english_name($row->dept_name));
                            } else {
                                if (!empty($row->departmentothervalue)) {
                                    $dept_display = s(local_userstatereport_filter_english_name($row->departmentothervalue));
                                }
                            }

                            // Format Designation
                            $desig_display = '-';
                            if (!empty($row->desig_name)) {
                                $desig_display = s(local_userstatereport_filter_english_name($row->desig_name));
                                if (!empty($row->designationothervalue)) {
                                    $desig_display .= ' (' . s(local_userstatereport_filter_english_name($row->designationothervalue)) . ')';
                                }
                            }

                            // Format State
                            $state_display = '-';
                            if (!empty($row->state_name)) {
                                $state_display = s(local_userstatereport_filter_english_name($row->state_name));
                                if (!empty($row->statesothervalue)) {
                                    $state_display .= ' (' . s(local_userstatereport_filter_english_name($row->statesothervalue)) . ')';
                                }
                            }

                            // Format District
                            $dist_display = '-';
                            if (!empty($row->dist_name)) {
                                $dist_display = s(local_userstatereport_filter_english_name($row->dist_name));
                                if (!empty($row->districtothervalue)) {
                                    $dist_display .= ' (' . s(local_userstatereport_filter_english_name($row->districtothervalue)) . ')';
                                }
                            }

                            // Format Posting
                            $post_display = '-';
                            if (!empty($row->post_name)) {
                                $post_display = s(local_userstatereport_filter_english_name($row->post_name));
                                if (!empty($row->postingothervalue)) {
                                    $post_display .= ' (' . s(local_userstatereport_filter_english_name($row->postingothervalue)) . ')';
                                }
                            }

                            // Format Completion Date
                            $comp_date = '-';
                            if (!empty($row->course_timecompleted)) {
                                $comp_date = userdate($row->course_timecompleted, get_string('strftimedatetime', 'langconfig'));
                            }

                            // Format Certificate Info
                            $cert_display = '-';
                            if (!empty($row->cert_timecreated)) {
                                $cert_date = userdate($row->cert_timecreated, get_string('strftimedatetime', 'langconfig'));
                                $code_part = !empty($row->cert_code) ? ' (' . s($row->cert_code) . ')' : '';
                                $cert_display = $cert_date . $code_part;
                            }
                            ?>
                            <tr>
                                <td><?php echo $index++; ?></td>
                                <td>
                                    <strong><a
                                            href="<?php echo $CFG->wwwroot; ?>/user/profile.php?id=<?php echo $row->userid; ?>"
                                            target="_blank"><?php echo s(fullname($row)); ?></a></strong><br>
                                    <small class="text-muted"><?php echo s($row->email); ?></small>
                                </td>
                                <td><?php echo s($mobile); ?></td>
                                <td>
                                    <strong><a
                                            href="<?php echo $CFG->wwwroot; ?>/course/view.php?id=<?php echo $row->courseid; ?>"
                                            target="_blank"><?php echo s($coursename_display); ?></a></strong>
                                </td>
                                <td><?php echo $type_display; ?></td>
                                <td><?php echo $dept_display; ?></td>
                                <td><?php echo $desig_display; ?></td>
                                <td><?php echo $state_display; ?></td>
                                <td><?php echo $dist_display; ?></td>
                                <td><?php echo $post_display; ?></td>
                                <td><?php echo local_userstatereport_format_spabove($row->spabove ?? null); ?></td>
                                <td>
                                    <?php if ($comp_date !== '-'): ?>
                                        <span class="badge badge-success"><?php echo $comp_date; ?></span>
                                    <?php else: ?>
                                        <span class="badge badge-light text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($cert_display !== '-'): ?>
                                        <span class="badge badge-info"><?php echo $cert_display; ?></span>
                                    <?php else: ?>
                                        <span class="badge badge-light text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar -->
            <div class="mt-3">
                <?php echo $OUTPUT->paging_bar($totalrecords, $page, $perpage, $url); ?>
            </div>
        <?php endif; ?>
    </div>

</div>
<?php
echo $OUTPUT->footer();
