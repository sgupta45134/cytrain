<?php
 require_once('../config.php');
$PAGE->set_url('/staticpage/usermenual.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('report');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('Cyber security tips by cyber dost');
$PAGE->set_heading('Cyber security tips by cyber dost');
$PAGE->navbar->add('Cyber security tips by cyber dost');
//$PAGE->set_heading('How To USE NCTC Portal');
global $CFG,$DB;

echo $OUTPUT->header();

echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">Cyber security tips by cyber dost</p>';
echo'<div style="text-align:right"><a class="btn btn-secondary" href="r0.php">< Back</a></div>';
?>



   <embed  src="<?=$CFG->wwwroot?>/staticpage/pdf/Cyber-security-tips-by-cyber-dost.pdf?page=hsn#toolbar=0" width="100%" height="800px"></embed >
  
<?php
echo $OUTPUT->footer();