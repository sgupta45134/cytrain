<?php
 require_once('../config.php');
 global $CFG;
 
 //$returnurl = optional_param('returnurl', '', PARAM_LOCALURL);
 //$url = new moodle_url('/staticpage/CaseStudies.php');
//$PAGE->set_url($url);
$PAGE->set_pagetype('home');
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('home');
$PAGE->set_title('Case Studies');
$PAGE->set_heading('Case Studies');
$PAGE->set_url($CFG->wwwroot.'/staticpage/CaseStudies.php');
$PAGE->navbar->add('Case Studies');
//require_login();
/*if ($CFG->forcelogin) {
    require_login();
}*/

if (isloggedin()){
	
//if (!isguestuser()){	

echo $OUTPUT->header();
echo'<h4 class="hd">Case Studies</h4>';
echo'<div class="card-block pt-40 pb-20 statistic-top cts"><p class="lcc"><img src="cons.svg" width="40" height="45"><a class="tas" href="' . $CFG->wwwroot . '/course/view.php?id=58#section-0">Case Studies presented during 2nd National Conference of State Cyber Nodal Officers on -31st August 2022.</a></p>';
echo'<p class="lcc"><img src="cons.svg" width="40" height="45"><a class="tas" href="' . $CFG->wwwroot . '/course/view.php?id=57#section-0">Case Studies presented during 1st National Conference of State Cyber Nodal Officers on -21st October 2021.</a></p></div>';
echo $OUTPUT->footer();
}else
{
header('Location: '.$CFG->wwwroot);
exit;
}

?>
<style>
.hd{
text-align: center;
    font-size: 36px;
    font-weight: 600;
    border-bottom: 3px solid #0101d1;
	color: #2b87dd;
}
.cts{
	
}
.tas{
	margin: 2%;
}
.lcc{
	margin-left: 2%;
    font-size: 18px;
    font-weight: 600;
}
</style>
