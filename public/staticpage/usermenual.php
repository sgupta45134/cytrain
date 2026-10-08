<?php
 require_once('../config.php');
$PAGE->set_url('/staticpage/usermenual.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('report');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('User Manual For Student');
$PAGE->set_heading('User Manual For Student');
$PAGE->navbar->add('User Manual For Student');
//$PAGE->set_heading('How To USE NCTC Portal');
global $CFG,$DB;

echo $OUTPUT->header();

echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">How To Use NCTC Portal</p>';
?>

<div style="width: 100%; height: 100%; text-align: center;">
   <embed  src="<?=$CFG->wwwroot?>/staticpage/pdf/NCTC-Trainees-UserManual.pdf?page=hsn#toolbar=0" width="80%" height="760vw"></embed >
 
</div>

<?php
echo $OUTPUT->footer();