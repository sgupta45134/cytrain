<?php
 require_once('../config.php');
$PAGE->set_url('/staticpage/reportAnonymous.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('report');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('Reporting Cyber Crime Complaints Anonymously');
$PAGE->set_heading('Reporting Cyber Crime Complaints Anonymously');
$PAGE->navbar->add('Reporting Cyber Crime Complaints Anonymously');
//$PAGE->set_heading('How To USE NCTC Portal');
global $CFG,$DB;

echo $OUTPUT->header();

echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">Reporting Cyber Crime Complaints Anonymously</p>';
echo'<div style="text-align:right"><a class="btn btn-secondary" href="r0.php">< Back</a></div>';
?>
   <embed  src="<?=$CFG->wwwroot?>/staticpage/pdf/ReportAnonymous.pdf?page=hsn#toolbar=0" width="100%" height="800px"></embed >
  
<?php
echo $OUTPUT->footer();