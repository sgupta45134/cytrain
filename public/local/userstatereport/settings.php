<?php
// This file is part of Moodle - http://moodle.org/

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig || has_capability('local/userstatereport:view', context_system::instance())) {
    $ADMIN->add('reports', new admin_externalpage(
        'local_userstatereport',
        get_string('registeredusersreport', 'local_userstatereport'),
        new moodle_url('/local/userstatereport/index.php'),
        'local/userstatereport:view'
    ));
    // $ADMIN->add('reports', new admin_externalpage(
    //     'local_userstatereport_course',
    //     get_string('coursecompletionreport', 'local_userstatereport'),
    //     new moodle_url('/local/userstatereport/course.php'),
    //     'local/userstatereport:view'
    // ));
    $ADMIN->add('reports', new admin_externalpage(
        'local_userstatereport_certificate',
        get_string('certificateissuedreport', 'local_userstatereport'),
        new moodle_url('/local/userstatereport/certificate.php'),
        'local/userstatereport:view'
    ));
}
