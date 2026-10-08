<?php
// This file is part of Moodle - http://moodle.org/

require_once('../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/local/userstatereport/lib.php');

require_login();

$context = context_system::instance();
require_capability('local/userstatereport:view', $context);

// Initialize session filter storage if not set
if (!isset($SESSION->local_userstatereport_filters)) {
    $SESSION->local_userstatereport_filters = [
        'typeofuserid' => 0,
        'statesid'     => 0,
        'districtid'   => 0,
        'departmentid' => 0,
        'startdate'    => '',
        'enddate'      => '',
        'email'        => '',
        'mobile'       => '',
    ];
}

// Reset filters if requested
if (optional_param('reset', 0, PARAM_BOOL)) {
    $SESSION->local_userstatereport_filters = [
        'typeofuserid' => 0,
        'statesid'     => 0,
        'districtid'   => 0,
        'departmentid' => 0,
        'startdate'    => '',
        'enddate'      => '',
        'email'        => '',
        'mobile'       => '',
    ];
    redirect(new moodle_url('/local/userstatereport/index.php'));
}

// Process submitted filter values (POST or filter_submitted flag)
if ($_SERVER['REQUEST_METHOD'] === 'POST' || optional_param('filter_submitted', 0, PARAM_BOOL)) {
    $oldtype = (int)($SESSION->local_userstatereport_filters['typeofuserid'] ?? 0);
    $newtype = optional_param('typeofuserid', 0, PARAM_INT);

    if ($newtype !== $oldtype) {
        $SESSION->local_userstatereport_filters = [
            'typeofuserid' => $newtype,
            'statesid'     => 0,
            'districtid'   => 0,
            'departmentid' => 0,
            'startdate'    => optional_param('startdate', (string)($SESSION->local_userstatereport_filters['startdate'] ?? ''), PARAM_RAW),
            'enddate'      => optional_param('enddate', (string)($SESSION->local_userstatereport_filters['enddate'] ?? ''), PARAM_RAW),
            'email'        => '',
            'mobile'       => '',
        ];
    } else {
        $SESSION->local_userstatereport_filters['typeofuserid'] = $newtype;
        $SESSION->local_userstatereport_filters['statesid']     = optional_param('statesid', 0, PARAM_INT);
        $SESSION->local_userstatereport_filters['districtid']   = optional_param('districtid', 0, PARAM_INT);
        $SESSION->local_userstatereport_filters['departmentid'] = optional_param('departmentid', 0, PARAM_INT);
        $SESSION->local_userstatereport_filters['startdate']    = optional_param('startdate', '', PARAM_RAW);
        $SESSION->local_userstatereport_filters['enddate']      = optional_param('enddate', '', PARAM_RAW);
        $SESSION->local_userstatereport_filters['email']        = trim(optional_param('email', '', PARAM_RAW));
        $SESSION->local_userstatereport_filters['mobile']       = trim(optional_param('mobile', '', PARAM_RAW));
    }
}

// Read active filters from SESSION
$typeofuserid = (int)($SESSION->local_userstatereport_filters['typeofuserid'] ?? 0);
$statesid     = (int)($SESSION->local_userstatereport_filters['statesid'] ?? 0);
$districtid   = (int)($SESSION->local_userstatereport_filters['districtid'] ?? 0);
$departmentid = (int)($SESSION->local_userstatereport_filters['departmentid'] ?? 0);
$startdate    = (string)($SESSION->local_userstatereport_filters['startdate'] ?? '');
$enddate      = (string)($SESSION->local_userstatereport_filters['enddate'] ?? '');
$email        = (string)($SESSION->local_userstatereport_filters['email'] ?? '');
$mobile       = (string)($SESSION->local_userstatereport_filters['mobile'] ?? '');

$page    = optional_param('page', 0, PARAM_INT);
$perpage = optional_param('perpage', 20, PARAM_INT);

// Set clean URL without query parameters for filters
$url = new moodle_url('/local/userstatereport/index.php');

$PAGE->set_url($url);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('userstatereport', 'local_userstatereport'));
$PAGE->set_heading(get_string('userstatereport', 'local_userstatereport'));

$PAGE->requires->css('/local/userstatereport/styles.css');

// Load dropdown filter choices
$user_types  = local_userstatereport_get_types_of_user();
$states      = local_userstatereport_get_states($typeofuserid);
$districts   = ($statesid > 0) ? local_userstatereport_get_districts($statesid) : [];
$departments = ($typeofuserid > 0) ? local_userstatereport_get_departments($typeofuserid) : [];

$has_departments = ($typeofuserid > 0 && !empty($departments));
if (!$has_departments) {
    $departmentid = 0;
}
$has_districts = ($statesid > 0);
if (!$has_districts) {
    $districtid = 0;
    $SESSION->local_userstatereport_filters['districtid'] = 0;
}
$col_class = 'col-md-3';

// Fetch report stats and data
$stats        = local_userstatereport_get_stats($typeofuserid, $statesid, $startdate, $enddate, $departmentid, $email, $mobile, $districtid);
$totalrecords = local_userstatereport_count_report_data($typeofuserid, $statesid, $startdate, $enddate, $departmentid, $email, $mobile, $districtid);
$records      = local_userstatereport_get_report_data($typeofuserid, $statesid, $startdate, $enddate, $page, $perpage, $departmentid, $email, $mobile, $districtid);

echo $OUTPUT->header();
echo local_userstatereport_render_tabs('users');

?>
<div class="container-fluid local-userstatereport-container">

    <!-- Summary Stats Cards -->
    <div class="userstatereport-stats">
        <div class="stat-box stat-primary">
            <div class="stat-label"><?php echo get_string('totalregisteredusers', 'local_userstatereport'); ?></div>
            <div class="stat-value"><?php echo $stats->totalusers; ?></div>
        </div>
        <!-- <div class="stat-box stat-success">
            <div class="stat-label"><?php echo get_string('userswithstatedata', 'local_userstatereport'); ?></div>
            <div class="stat-value"><?php echo $stats->userswithstatedata; ?></div>
        </div> -->
        <div class="stat-box stat-info">
            <div class="stat-label"><?php echo get_string('selectedtypeusers', 'local_userstatereport'); ?></div>
            <div class="stat-value"><?php echo $stats->typeusers; ?></div>
        </div>
        <div class="stat-box stat-warning">
            <div class="stat-label"><?php echo get_string('filteredusers', 'local_userstatereport'); ?></div>
            <div class="stat-value"><?php echo $totalrecords; ?></div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="userstatereport-card userstatereport-filters mb-4">
        <form method="post" action="<?php echo $CFG->wwwroot; ?>/local/userstatereport/index.php">
            <input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>">
            <input type="hidden" name="filter_submitted" value="1">
            <div class="row align-items-end">
                <!-- 1. Type of User Dropdown Filter -->
                <div class="<?php echo $col_class; ?> mb-3">
                    <label for="filter_typeofuserid"><?php echo get_string('filterbytypeofuser', 'local_userstatereport'); ?></label>
                    <select name="typeofuserid" id="filter_typeofuserid" class="custom-select form-control w-100" onchange="this.form.submit()">
                        <option value="0"><?php echo get_string('alltypes', 'local_userstatereport'); ?></option>
                        <?php foreach ($user_types as $t): ?>
                            <option value="<?php echo $t->id; ?>" <?php echo ($typeofuserid == $t->id) ? 'selected' : ''; ?>>
                                <?php echo s($t->type); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if ($has_departments): ?>
                <!-- 2. Department Dropdown Filter -->
                <div class="<?php echo $col_class; ?> mb-3">
                    <label for="filter_departmentid"><?php echo get_string('filterbydepartment', 'local_userstatereport'); ?></label>
                    <select name="departmentid" id="filter_departmentid" class="custom-select form-control w-100">
                        <option value="0"><?php echo get_string('alldepartments', 'local_userstatereport'); ?></option>
                        <?php foreach ($departments as $dep): ?>
                            <option value="<?php echo $dep->id; ?>" <?php echo ($departmentid == $dep->id) ? 'selected' : ''; ?>>
                                <?php echo s($dep->name); ?>
                            </option>
                        <?php endforeach; ?>
                        <option value="-1" <?php echo ($departmentid == -1) ? 'selected' : ''; ?>><?php echo get_string('otherdepartment', 'local_userstatereport'); ?></option>
                    </select>
                </div>
                <?php endif; ?>

                <!-- 3. State Dropdown Filter -->
                <div class="<?php echo $col_class; ?> mb-3">
                    <label for="filter_statesid"><?php echo get_string('filterbystate', 'local_userstatereport'); ?></label>
                    <select name="statesid" id="filter_statesid" class="custom-select form-control w-100" onchange="this.form.submit()">
                        <option value="0"><?php echo get_string('allstates', 'local_userstatereport'); ?></option>
                        <?php foreach ($states as $s): ?>
                            <option value="<?php echo $s->id; ?>" <?php echo ($statesid == $s->id) ? 'selected' : ''; ?>>
                                <?php echo s($s->name); ?>
                            </option>
                        <?php endforeach; ?>
                        <option value="-1" <?php echo ($statesid == -1) ? 'selected' : ''; ?>><?php echo get_string('otherstate', 'local_userstatereport'); ?></option>
                    </select>
                </div>

                <?php if ($has_districts): ?>
                <!-- 4. District Dropdown Filter (Mapped through State) -->
                <div class="<?php echo $col_class; ?> mb-3">
                    <label for="filter_districtid"><?php echo get_string('filterbydistrict', 'local_userstatereport'); ?></label>
                    <select name="districtid" id="filter_districtid" class="custom-select form-control w-100">
                        <option value="0"><?php echo get_string('alldistricts', 'local_userstatereport'); ?></option>
                        <?php foreach ($districts as $dis): ?>
                            <option value="<?php echo $dis->id; ?>" <?php echo ($districtid == $dis->id) ? 'selected' : ''; ?>>
                                <?php echo s($dis->name); ?>
                            </option>
                        <?php endforeach; ?>
                        <option value="-1" <?php echo ($districtid == -1) ? 'selected' : ''; ?>><?php echo get_string('otherdistrict', 'local_userstatereport'); ?></option>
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

                <!-- 7. Start Registration Date -->
                <div class="<?php echo $col_class; ?> mb-3">
                    <label for="filter_startdate"><?php echo get_string('startdate', 'local_userstatereport'); ?></label>
                    <input type="date" name="startdate" id="filter_startdate" class="form-control w-100" value="<?php echo s($startdate); ?>">
                </div>

                <!-- 8. End Registration Date -->
                <div class="<?php echo $col_class; ?> mb-3">
                    <label for="filter_enddate"><?php echo get_string('enddate', 'local_userstatereport'); ?></label>
                    <input type="date" name="enddate" id="filter_enddate" class="form-control w-100" value="<?php echo s($enddate); ?>">
                </div>
            </div>

            <!-- Action Buttons Row -->
            <div class="userstatereport-filter-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-filter"></i> <?php echo get_string('applyfilters', 'local_userstatereport'); ?>
                </button>
                <a href="<?php echo $CFG->wwwroot; ?>/local/userstatereport/index.php?reset=1" class="btn btn-secondary">
                    <i class="fa fa-refresh"></i> <?php echo get_string('resetfilters', 'local_userstatereport'); ?>
                </a>
                <a href="<?php echo $CFG->wwwroot; ?>/local/userstatereport/export.php" class="btn btn-success">
                    <i class="fa fa-download"></i> <?php echo get_string('exportcsv', 'local_userstatereport'); ?>
                </a>
            </div>
        </form>
    </div>

    <!-- Report Table -->
    <?php if (empty($records)): ?>
        <div class="alert alert-info">
            <?php echo get_string('noresultssfound', 'local_userstatereport'); ?>
        </div>
    <?php else: ?>
        <div class="table-responsive userstatereport-card p-0">
            <table class="table table-striped table-hover userstatereport-table m-0">
                <thead>
                    <tr>
                        <th><?php echo get_string('userid', 'local_userstatereport'); ?></th>
                        <th><?php echo get_string('fullname', 'local_userstatereport'); ?></th>
                        <th><?php echo get_string('email', 'local_userstatereport'); ?></th>
                        <th><?php echo get_string('mobile', 'local_userstatereport'); ?></th>
                        <th><?php echo get_string('registrationdate', 'local_userstatereport'); ?></th>
                        <th><?php echo get_string('typeofuser', 'local_userstatereport'); ?></th>
                        <th><?php echo get_string('designation', 'local_userstatereport'); ?></th>
                        <th><?php echo get_string('state', 'local_userstatereport'); ?></th>
                        <th><?php echo get_string('district', 'local_userstatereport'); ?></th>
                        <th><?php echo get_string('posting', 'local_userstatereport'); ?></th>
                        <th><?php echo get_string('department', 'local_userstatereport'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $r): ?>
                        <?php
                        $userurl = new moodle_url('/user/profile.php', ['id' => $r->id]);
                        $userlink = html_writer::link($userurl, s(fullname($r)), ['target' => '_blank']);
                        $regdate = userdate($r->timecreated, get_string('strftimedateshort', 'langconfig'));
                        $mobile = !empty($r->mobile) ? $r->mobile : (!empty($r->phone1) ? $r->phone1 : '-');
                        ?>
                        <tr>
                            <td><strong>#<?php echo $r->id; ?></strong></td>
                            <td><?php echo $userlink; ?> <small class="text-muted">(<?php echo s($r->username); ?>)</small></td>
                            <td><?php echo s($r->email); ?></td>
                            <td><?php echo s($mobile); ?></td>
                            <td><?php echo $regdate; ?></td>
                            <td><?php echo local_userstatereport_format_field_value($r->type_name, $r->typeofuserothervalue); ?>
                            </td>
                            <td><?php echo local_userstatereport_format_field_value($r->desig_name, $r->designationothervalue); ?>
                            </td>
                            <td><?php echo local_userstatereport_format_field_value($r->state_name, $r->statesothervalue); ?>
                            </td>
                            <td><?php echo local_userstatereport_format_field_value($r->dist_name, $r->districtothervalue); ?>
                            </td>
                            <td><?php echo local_userstatereport_format_field_value($r->post_name, $r->postingothervalue); ?>
                            </td>
                            <td><?php echo local_userstatereport_format_field_value($r->dept_name ?? null, $r->departmentothervalue ?? null); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            <?php echo $OUTPUT->paging_bar($totalrecords, $page, $perpage, $url); ?>
        </div>
    <?php endif; ?>

</div>
<?php

echo $OUTPUT->footer();
