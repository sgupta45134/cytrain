<?php
// This file is part of Moodle - http://moodle.org/
//
// Admin settings link for local_userstatedata.

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    global $DB;

    require_once(__DIR__ . '/lib.php');
    local_userstatedata_ensure_profile_fields();

    $settings = new admin_settingpage('local_userstatedata', get_string('pluginname', 'local_userstatedata'));
    $ADMIN->add('localplugins', $settings);

    // Register Upload Users external page in Admin tree
    $ADMIN->add('localplugins', new admin_externalpage(
        'local_userstatedata_uploaduser',
        get_string('uploadusers', 'local_userstatedata'),
        new moodle_url('/local/userstatedata/uploaduser.php')
    ));

    $settings->add(new admin_setting_heading(
        'local_userstatedata/heading',
        get_string('userstatedatasettings', 'local_userstatedata'),
        get_string('userstatedataheading_desc', 'local_userstatedata')
    ));

    // Section for System Cohort Assignment per User Type
    $settings->add(new admin_setting_heading(
        'local_userstatedata/cohort_mapping_heading',
        get_string('usertypecohortheading', 'local_userstatedata'),
        get_string('usertypecohortheading_desc', 'local_userstatedata')
    ));

    // Ensure SP and Above cohort exists so it is available in the cohort options list
    $default_spabove_cohort_id = local_userstatedata_ensure_spabove_cohort();

    // Fetch all system/site cohorts from mdl_cohort table
    $cohorts = $DB->get_records('cohort', null, 'name ASC', 'id, name, idnumber');

    $cohortoptions = [];
    if (!empty($cohorts)) {
        foreach ($cohorts as $cohort) {
            $label = format_string($cohort->name);
            if (!empty($cohort->idnumber)) {
                $label .= ' (' . s($cohort->idnumber) . ')';
            }
            $cohortoptions[$cohort->id] = $label;
        }
    }

    // Create a multiselect setting option for every user type
    $usertypes = local_userstatedata_get_types_of_user();
    if (!empty($usertypes)) {
        foreach ($usertypes as $usertype) {
            $settingname = 'local_userstatedata/user_type_cohorts_' . $usertype->id;
            $title = get_string('usertypecohorts', 'local_userstatedata', format_string($usertype->type));
            $description = get_string('usertypecohorts_desc', 'local_userstatedata', format_string($usertype->type));

            $settings->add(new admin_setting_configmultiselect(
                $settingname,
                $title,
                $description,
                [],
                $cohortoptions
            ));
        }
    }

    // Section for SP and Above Cohort Assignment
    $settings->add(new admin_setting_heading(
        'local_userstatedata/spabove_cohort_heading',
        get_string('spabovecohortheading', 'local_userstatedata'),
        get_string('spabovecohortheading_desc', 'local_userstatedata')
    ));

    $settings->add(new admin_setting_configmultiselect(
        'local_userstatedata/sp_and_above_cohorts',
        get_string('spabovecohorts', 'local_userstatedata'),
        get_string('spabovecohorts_desc', 'local_userstatedata'),
        $default_spabove_cohort_id > 0 ? [$default_spabove_cohort_id] : [],
        $cohortoptions
    ));

    // Section for Welcome Email Settings
    $settings->add(new admin_setting_heading(
        'local_userstatedata/welcome_email_heading',
        get_string('welcomeemailheading', 'local_userstatedata'),
        get_string('welcomeemailheading_desc', 'local_userstatedata')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_userstatedata/welcome_email_enable',
        get_string('welcomeemail_enable', 'local_userstatedata'),
        get_string('welcomeemail_enable_desc', 'local_userstatedata'),
        1
    ));

    $settings->add(new admin_setting_configtext(
        'local_userstatedata/welcome_email_subject',
        get_string('welcomeemail_subject', 'local_userstatedata'),
        get_string('welcomeemail_subject_desc', 'local_userstatedata'),
        get_string('default_welcomeemail_subject', 'local_userstatedata'),
        PARAM_TEXT
    ));

    $settings->add(new admin_setting_configtextarea(
        'local_userstatedata/welcome_email_body',
        get_string('welcomeemail_body', 'local_userstatedata'),
        get_string('welcomeemail_body_desc', 'local_userstatedata'),
        get_string('default_welcomeemail_body', 'local_userstatedata'),
        PARAM_TEXT,
        60,
        10
    ));
}


