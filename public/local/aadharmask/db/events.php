<?php
$observers = [
    [
        'eventname' => '\core\event\user_profile_viewed',
        'callback'  => '\local_aadharmask\observer::mask_aadhaar'
    ]
];