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
$PAGE->set_url($CFG->wwwroot.'/staticpage/casestudies31stAug22.php');
$PAGE->navbar->add('Case Studies');
require_login();
if ($CFG->forcelogin) {
    require_login();
}

//if (isloggedin()){
	
if (!isguestuser()){	

echo $OUTPUT->header();

//echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">Case Studies</p>';


$out .='<h2>Case Studies</h2> <div style="text-align:right"><a class="btn btn-secondary" href="' . $CFG->wwwroot . '/staticpage/casestudies.php">< Back</a></div> 

<table class="center css-serial" style="width:85%;">
  <tr>
  <th>#</th>
    <th>10 Case Studies Presented in 2nd National Conference of State Cyber Nodal Officers.</th>
    <th>Download</th>
    
  </tr>
  <tr>
  <td> </td>
    <td>Fake Customer Care Number Fraud, Andhra Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/01-Andhra-Pradesh-Cyber-crime-NCRB-Fake-CCare-Fraud.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>GSPC FAKE MARKSHEET, Gujarat</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/02-GSPC-Fraud-PPT-Gujarat(1).pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Fake Loan, Kerala</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/03-Kerala2-NCRP-CyberCrime-PS-ThrissurCity.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Crypto currency fraud, Madhya Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/04-Madhya-Pradesh-police-ppt-crypto-currency-fraud-cr-116-21.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>TET Exam Scam, Maharashtra</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/05-Maharashtra-3-Pune-TET-Exam-Scam-PPT.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cyber Crime Case, Nagaland</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/06-Nagaland-cybercrime-case-NOKLAK-DISTRICT.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Matrimonial/Nigerian Scam, Puducherry</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/07-Puducherry2-Sunina-case.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CCPS Impersonation Case, Punjab</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/08-Punjab-State-CCPS-Impersonation-case.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cyber Crime Case, Tamilnadu</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/09-Tamilnadu1-Vellore-CCPS.pdf" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>AePS Fraud, Telangana</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/10-Telangana-AePS-Fraud-Case.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
    </table>
<br>
<table class="center css-serial" style="width:85%;">
  <tr>
  <th>#</th>
    <th>Case Studies Submitted in 2nd National Conference of State Cyber Nodal Officers.</th>
    <th>Download</th>
    
  </tr>
  <tr>
  <td> </td>
    <td>SOCIAL MEDIA CRIMES, Andhra Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Andhra-Pradesh1-Krishna-dist.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cyber Crime Case, Andhra Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Andhra-Pradesh3-Kadapa-dist.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cyber Crime Case, Andhra Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Andhra-Pradesh4-Vizianagaram-dist.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Crypto Romance Fraud, Chhattisgarh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Chhattisgarh-SHA-ZHU-PAN-Crypto-Romance-Fraud-Case-Study.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Matrimonial Fraud and Fraudulent Tranfer of Funds, Goa</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Goa-2-cases-matrimonial-fraud-and-fraudulent-tranfer-of-funds.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>KBC LOTTERY FRAUD, Gujarat</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Gujarat2-KBC-Lottery-fraud-Vadodara-city.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>AEPS Fraud (Cloned Fingerprints), Haryana</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Haryana-2-Jamabandi.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>DGFT (Directorate General of Foreign Trade) RoSCTL License Fraud, Haryana</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Haryana-License-Fraud-case.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cyber Crime Case, Kerala</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Kerala1-NCRP-CyberCrime-PS-KollamCity.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cyber Crime Case, Maharashtra</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Maharashtra-1-Nagpur-City.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
 <tr>
  <td> </td>
    <td>Cyber Crime Case, Maharashtra</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Maharashtra-2-Nagpur-City.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Insurance Fraud Case, Maharashtra</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Maharashtra-4-Best-Detective-CAse-Central-Cyber-PS.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cyber Crime Case, Manipur</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Manipur1-sale-of-used-household-items.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>ATM SKIMMING CASE, Manipur</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Manipur2-ATM-Skimming-case.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Online Wallet Hacking Case, Madhya Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/MP2-Online-wallet-hacking-case-study.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cloning of core Biometric Information, Madhya Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/MP3-presentation-Digital-cloning-of-finger-prints.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>ZOOM and WatsAPP Case, Madhya Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/MP4-Zoom-Case-Study-MHA.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Matrimonial Scam, Puducherry</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Puducherry1-Madumitha-case.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Lottery Scam and Online Banking Fraud using duplicate SIM, Rajasthan</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Rajasthan-2-cases-duplicate-SIM-banking-fraud-and-lottery-fraud.pptx" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cyber Crime Case, Tamilnadu</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/31stAug22/Tamilnadu2-Kanyakumari-CCPS.pdf" download>Download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>

    </table>

<br>
<p>One Day 2nd National Conference of Cyber Nodal Officers -31st August 2022.</p>';

echo $out;
echo $OUTPUT->footer();

}

else
{
header('Location: '.$CFG->wwwroot);
exit;
}


?>
<style>
table, th, td {
padding: 8px;
  border: 1px solid black;
}
th{
	text-align: center;	
	 font-weight: bold;
         color: white;
        background-color: #00cc99;
}
table.center {
  margin-left: auto; 
  margin-right: auto;
}
h2{
	font-size: 1.8em;
	text-align: center;	
	 font-weight: bold;
}
tr:nth-child(even) {
  background-color: #cce6ff;
}

table{
    counter-reset: serial-number;
}



table tr td:first-child::before {
	counter-increment: serial-number;
    content: counter(serial-number);
    min-width: 1em;
    margin-right: 0.5em;
}

</style>

