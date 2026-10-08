<?php
// This file is part of Moodle - http://moodle.org/

if (!defined('AJAX_SCRIPT')) {
    define('AJAX_SCRIPT', true);
}

require(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

header('Content-Type: application/json; charset=utf-8');

$action = optional_param('action', '', PARAM_ALPHAEXT);

try {
    switch ($action) {
        case 'get_designations':
            $typeofuserid = required_param('typeofuserid', PARAM_INT);
            $records = local_userstatedata_get_designations($typeofuserid);
            echo json_encode(array_values($records));
            break;

        case 'get_states':
            $typeofuserid = required_param('typeofuserid', PARAM_INT);
            $records = local_userstatedata_get_states($typeofuserid);
            echo json_encode(array_values($records));
            break;

        case 'get_districts':
            $statesid = required_param('statesid', PARAM_INT);
            $records = local_userstatedata_get_districts($statesid);
            echo json_encode(array_values($records));
            break;

        case 'get_postings':
            $districtid = required_param('districtid', PARAM_INT);
            $records = local_userstatedata_get_postings($districtid);
            echo json_encode(array_values($records));
            break;

        case 'get_departments':
            $typeofuserid = required_param('typeofuserid', PARAM_INT);
            $records = local_userstatedata_get_departments($typeofuserid);
            echo json_encode(array_values($records));
            break;

        default:
            echo json_encode(['error' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
