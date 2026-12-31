<?php
 require_once('../config.php');
$PAGE->set_url('/staticpage/offline_CyTrain_Registration.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('report');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('Offline CyTrain Registration');
$PAGE->set_heading('Offline CyTrain Registration');
$PAGE->navbar->add('Offline CyTrain Registration');
//$PAGE->set_heading('Offline CyTrain Registration');
global $CFG,$DB;

echo $OUTPUT->header();

echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">Offline  Registration </p><p style="text-align:right;margin-top: -60px;">
<a href="'.$CFG->wwwroot.'/staticpage/pdf/CyTrain-PrivateEmail-Registration-Format.xlsx"><i class="fa fa-file-excel-o" style="font-size:35px;color:#009fb6"></i></a></p>';
?>
   <embed  src="<?=$CFG->wwwroot?>/staticpage/pdf/DO-Director-NCRB.pdf?page=hsn#toolbar=0" width="100%" height="500px"></embed >
   <p style="text-align: right;padding: 14px;font-size: 22px;color: #62a8ee;">OFFLINE REGISTRATION FORM  :-<a href="<?=$CFG->wwwroot?>/staticpage/pdf/CyTrain-PrivateEmail-Registration-Format.xlsx"> <i class="fa fa-file-excel-o" style="font-size:35px;color:#009fb6"></i></a></p>
  
<?php
echo $OUTPUT->footer();