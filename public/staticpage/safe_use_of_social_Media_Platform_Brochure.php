<?php
 require_once('../config.php');
$PAGE->set_url('/staticpage/safe_use_of_social_media_platform_brochure.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('report');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('Safe Use of social Media Platform Brochure');
$PAGE->set_heading('Safe Use of social Media Platform Brochure');
$PAGE->navbar->add('Safe Use of social Media Platform Brochure');
//$PAGE->set_heading('How To USE NCTC Portal');
global $CFG,$DB;

echo $OUTPUT->header();

echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">Safe Use of social Media Platform Brochure</p>';
echo'<div style="text-align:right"><a class="btn btn-secondary" href="r0.php">< Back</a></div>';
?>
   <embed  src="<?=$CFG->wwwroot?>/staticpage/pdf/safe_use_of_social_media_platform_brochure.pdf?page=hsn#toolbar=0" width="100%" height="800px"></embed >
  
<?php
echo $OUTPUT->footer();