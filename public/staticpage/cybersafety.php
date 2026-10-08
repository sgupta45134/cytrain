<?php
header('X-Frame-Options: SAMEORIGIN');
 require_once('../config.php');
$PAGE->set_url('/staticpage/cybersafety.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('report');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('CyberSafety');
$PAGE->set_heading('CyberSafety');
$PAGE->navbar->add('CyberSafety');
//$PAGE->set_heading('How To USE NCTC Portal');
global $CFG,$DB;

echo $OUTPUT->header();

echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">A Handbook for Cyber Safety (English)</p>';
echo'<div style="text-align:right"><a class="btn btn-secondary" href="r0.php">< Back</a></div>';

?>

   <iframe  src="<?=$CFG->wwwroot?>/staticpage/pdf/CyberSafety.pdf" width="100%" height="800px"></iframe >
  
<?php
echo $OUTPUT->footer();