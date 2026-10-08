<?php

require('config.php');

$userid = required_param('id', PARAM_INT);

$user = $DB->get_record(
    'user',
    ['id' => $userid, 'deleted' => 0],
    '*',
    MUST_EXIST
);

// Login target user.
complete_user_login($user);

// Redirect dashboard.
redirect(new moodle_url('/my'));