<?php
 require_once('../config.php');
$PAGE->set_url('/staticpage/cytrainapp.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('report');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('cytrainapp.php');
$PAGE->set_heading('cytrainapp');
$PAGE->navbar->add('cytrainapp');
//$PAGE->set_heading('How To USE NCTC Portal');
global $CFG,$DB;

echo $OUTPUT->header();
$ip_address=1;
if (!empty($_SERVER['HTTP_CLIENT_IP']))   
  {
    $ip_address = $_SERVER['HTTP_CLIENT_IP'];
  }
//whether ip is from proxy
elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))  
  {
    $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
  }


//echo'ddd'. $ip_address;
$ins = new stdClass();
$ins->timecreated = time();
$ins->ip = $ip_address;

$objec=$DB->insert_record('mobileapp', $ins);
echo $OUTPUT->footer();