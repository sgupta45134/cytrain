<?php
defined('MOODLE_INTERNAL') || die();

$observers = [
    [
        'eventname'   => '\core\event\user_loggedin',
        'callback'    => 'local_multichannelotp\observer::user_loggedin',
    ],
    [
        'eventname'   => '\core\event\user_password_updated',
        'callback'    => 'local_multichannelotp\observer::user_password_updated',
    ],
];
