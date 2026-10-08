<?php
 require_once('../config.php');
 require_once($CFG->libdir . '/moodlelib.php');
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
if(current_language()=="en"){
echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">Offline  Registration </p>';

echo'<p>Please use government Email Id to create new account. Allowed Email domains: .nic.in / .gov.in / upcyberpolice.in / police.rajasthan.in.<br>

Non-government email-ids will also be permitted in the portal as an interim measure to continue MOOC services, provided the registration requests of individual officers are duly forwarded by CCTNS Nodal Officers of your State/UT to nctc@ncrb.gov.in along with the copy of the signed recommendation letter with official stamp.

<br>Note: If you require any other specific domains, please contact Admin at nctc@ncrb.gov.in</p>';
?>
<p style="text-align: right;padding: 0px;padding-right: 1%;margin: 0px;font-size: 24px;color: #62a8ee;">OFFLINE REGISTRATION FORM </p>
<p style="text-align: right;padding-top: 0px;">
<span style="text-align: right;padding: 10px;font-size: 14px;color: #62a8ee;">STATE/ UT :-<a href="<?=$CFG->wwwroot?>/staticpage/pdf/CyTrain-PrivateEmail-Registration-Format STATE-UT.xlsx"> <i class="fa fa-file-excel-o" style="font-size:24px;color:#009fb6"></i></a></span>

<span style="text-align: right;padding: 10px;font-size: 14px;color: #62a8ee;border-left: 1px solid black;">CPO/ CAPF :-<a href="<?=$CFG->wwwroot?>/staticpage/pdf/CyTrain-PrivateEmail-Registration-Format CPO.xlsx"> <i class="fa fa-file-excel-o" style="font-size:24px;color:#009fb6"></i></a></span>

<span style="text-align: right;padding: 10px;font-size: 14px;color: #62a8ee;border-left: 1px solid black;">Others :-<a href="<?=$CFG->wwwroot?>/staticpage/pdf/CyTrain-PrivateEmail-Registration-Format Others.xlsx"> <i class="fa fa-file-excel-o" style="font-size:24px;color:#009fb6"></i></a></span>

</p>
   



<p>To view the details of Offline Registration process please <a href ="<?=$CFG->wwwroot?>/staticpage/pdf/DO-Director-NCRB.pdf?page=hsn#toolbar=0" width="100%" height="500px" target="_blank">click here</a ></p>
<?php
	}else if(current_language()=="hi"){
		echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">ऑफलाइन पंजीकरण </p>';

echo'<p>नया खाता बनाने के लिए कृपया सरकारी ईमेल आईडी का उपयोग करें। अनुमत ईमेल डोमेन: .nic.in / .gov.in / upcyberpolice.in / police.rajasthan.in।<br>

एमओओसी सेवाओं को जारी रखने के लिए एक अंतरिम उपाय के रूप में पोर्टल में गैर-सरकारी ईमेल-आईडी की भी अनुमति दी जाएगी, बशर्ते व्यक्तिगत अधिकारियों के पंजीकरण अनुरोध आपके राज्य/संघ राज्य क्षेत्र के सीसीटीएनएस नोडल अधिकारियों द्वारा विधिवत रूप से nctc@ncrb.gov.in पर अग्रेषित किए गए हों। आधिकारिक मुहर के साथ हस्ताक्षरित सिफारिश पत्र की प्रति के साथ।

<br>नोट: यदि आपको किसी अन्य विशिष्ट डोमेन की आवश्यकता है, तो कृपया nctc@ncrb.gov.in पर व्यवस्थापक से संपर्क करें</p>';
?>
<p style="text-align: right;padding: 0px;padding-right: 1%;margin: 0px;font-size: 24px;color: #62a8ee;">ऑफलाइन रजिस्ट्रेशन फॉर्म </p>
<p style="text-align: right;padding-top: 0px;">
<span style="text-align: right;padding: 10px;font-size: 14px;color: #62a8ee;">STATE/ UT :-<a href="<?=$CFG->wwwroot?>/staticpage/pdf/CyTrain-PrivateEmail-Registration-Format STATE-UT.xlsx"> <i class="fa fa-file-excel-o" style="font-size:24px;color:#009fb6"></i></a></span>

<span style="text-align: right;padding: 10px;font-size: 14px;color: #62a8ee;border-left: 1px solid black;">CPO/ CAPF :-<a href="<?=$CFG->wwwroot?>/staticpage/pdf/CyTrain-PrivateEmail-Registration-Format CPO.xlsx"> <i class="fa fa-file-excel-o" style="font-size:24px;color:#009fb6"></i></a></span>

<span style="text-align: right;padding: 10px;font-size: 14px;color: #62a8ee;border-left: 1px solid black;">Others :-<a href="<?=$CFG->wwwroot?>/staticpage/pdf/CyTrain-PrivateEmail-Registration-Format Others.xlsx"> <i class="fa fa-file-excel-o" style="font-size:24px;color:#009fb6"></i></a></span>

</p>
   



<p>ऑफलाइन पंजीकरण प्रक्रिया का विवरण देखने के लिए कृपया <a href ="<?=$CFG->wwwroot?>/staticpage/pdf/DO-Director-NCRB.pdf?page=hsn#toolbar=0" width="100%" height="500px" target="_blank">यहां क्लिक करें</a ></p>
<?php
} 

?>
  
<?php
echo $OUTPUT->footer();
