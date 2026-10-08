<?php
// This file is part of Moodle - http://moodle.org/
//
// Capability definitions for local_userstatedata.

defined('MOODLE_INTERNAL') || die();

$capabilities = [

    'local/userstatedata:manage' => [
        'riskbitmask'  => RISK_CONFIG,
        'captype'      => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes'   => [
            'manager' => CAP_ALLOW,
        ],
    ],

    'local/userstatedata:view' => [
        'captype'      => 'read',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes'   => [
            'manager' => CAP_ALLOW,
            'user'    => CAP_ALLOW,
        ],
    ],

];
