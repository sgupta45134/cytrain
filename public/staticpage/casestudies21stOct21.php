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
if ($CFG->forcelogin) {
    require_login();
}

if (isloggedin()){
	
//if (!isguestuser()){	

echo $OUTPUT->header();

//echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">Case Studies</p>';


$out .='<h2>Case Studies 2021</h2>  <div style="text-align:right"><a class="btn btn-secondary" href="' . $CFG->wwwroot . '/staticpage/casestudies.php">< Back</a></div>

<table class="center css-serial" style="width:85%;">
  <tr>
  <th>#</th>
    <th>Case Study 2021</th>
    <th>Download</th>
    
  </tr>
  <tr>
  <td> </td>
    <td>PORNOGRAPHIC WEBSITE CASE, Arunachal Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/ArunachalPradesh-PPT-I4C-SP-SIT-2021.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>GTU DATA LEAK, Gujarat</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Gujarat-GTU-Fraud-PPT.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>E-GOVERNACE PORTAL BREACH- CASE STUDY, Karnataka</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Karnataka-V2_HACKING-E-GOVERNANCE-PORTAL.pdf" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CASE STUDY ON INTERNATIONAL CRYPTOCURRENCY RACKET, Madhya Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/MadhyaPradesh-International-cryptocurrency.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>THOP TV ONLINE PIRACY CASE, Maharashtra</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Maharashtra-THOP-TV-online-piracy-case.pdf" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CARD CLONING FRAUD, Punjab</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Punjab-CASE_STUDY-BREW-MASTER.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>INVESTIGATION OF LOAN APPS, Telangana</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Telangana-new-Loan-Case-PPT.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>SEXUAL HARRASMENT IN CYBER SPACE, West Bengal</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/WestBengal-PANSKURA__CID__WB.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>NATIONAL CONFERENCE OF I4C/ CYBER NODAL OFFICERS & ORS., Bihar</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Bihar/Bihar-BPR&D-NCTC-I4C-PPT-14022021.pdf" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>FAKE HDFC INSURANCE POLICY CALL CENTRE BUST, Chandigarh UT</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/ChandigarhUT/Insurance-Fraud-case-study.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Social Media Fraud, Chandigarh UT</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/ChandigarhUT/Social-Media-Fraud.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Case FIR No. 32/2019 of Crime Branch Jammu, J&K</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/JandK/J&K-FIR-32of2019-CyberCrime-CaseStudy.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Case Studies Cyber Police Station Jammu, J&K</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/JandK/Jammu_Kashmir-CaseStudies.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CASE NO. 01, J&K</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/JandK/Presentation-Case-1.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CASE NO. 02, J&K</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/JandK/Presentation-Case-2.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>SBI YONO APP BASED FRAUD, Jharkhand</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Jharkhand/YONO-SBI-FRAUD-CaseStudy-1-CID.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Jamtara Cyber Crime Case study - 02, Jharkhand</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Jharkhand/Presentation-case-study-02.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CSAM-Karnataka Case Study, Karnataka</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Karnataka/KNY_NCRB.pdf" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>A case study on cyber harassment of a women, Laddakh UT</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/LaddakhUT/Laddakh-CyberCrime-CaseStudy.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CASE STUDY - 1 Online Lottery Scam, Nagaland</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Nagaland/CaseStudies-for-NCRB-I.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CASE STUDY - 2 Posting of sexually explicit pictures on social media, Nagaland</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Nagaland/CaseStudies-for-NCRB-II.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>FAKE DEALERSHIP FOR RELIANCE PETROL PUMP, Odisha</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Odisha/Odisha-Cybercime-cases-NCRB.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Financial fraud using Phishing website, Punjab</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Punjab/CASE_STUDY-Phising-website.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>ILLEGAL TELECOM EXCHANGE SETUP, TAMILNADU</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/TAMILNADU/Illegal-Telecom-setup.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>ONLINE LOTTERY, TAMILNADU</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/TAMILNADU/Online-Lottery.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Case-1 Cyber Crimes, Rachkonda, Telangana</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Telangana/Case-1.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Case-2 Jagityal Town PS, Telangana</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Telangana/Case-2.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>ATM Skimming Case, Tripura</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Tripura/Best-Practices.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>NIGERIAN FRAUD/HONEY TRAP, Uttarakhand</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Uttarakhand/Uttarakhand-CyberCrime-CaseStudy.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Case study on online cheating, West Bengal</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/WestBengal/CASE_STUDIES_OF_CYBER_PS__KP.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CYBER CRIME PS, CYBERABAD MIS-USE OF PFMS PORTAL, Andhra Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/AndhraPradesh/MIS-USE-OF-PFMS-PORTAL.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CYBER CRIME PS, CYBERABAD PAYTM KYC Updation Fraud, Andhra Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/AndhraPradesh/PAYTM-KYC-Updation-Fraud.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CYBER CRIME PS, CYBERABAD SIM SWAP Fraud, Andhra Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/AndhraPradesh/SIM-SWAP-Fraud.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Crime.No. 09/2019 of Cyber Crime PS, CID, Mangalagiri, Andhra Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/AndhraPradesh/CrNo9-19-of-CCPS.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cr.No.03/2017 of Cyber Crimes PS, CID, Mangalagiri, Andhra Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/AndhraPradesh/CrNo3-17-of-CCPS.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Crime No 01/2019 of CCPS, CID, Mangalagiri, Andhra Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/AndhraPradesh/CrNo01-2019-of-CCPS-CID-AP.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cr.No.03/2016 of Nellore RO E-MAIL SPOOFING, Andhra Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/AndhraPradesh/3-16-RO-Nellore.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cr.No.03/2017 of RO Rajamundry VISHING ATTACK, Andhra Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/AndhraPradesh/3-17-RO-Rajahmundry.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cr.No.44/2016 SPSR Nellore ALTERING DETAILS ON GOVT WEBSITE, Andhra Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/AndhraPradesh/44-16-RO-Nellore.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Two Successful Case Studies by State Cyber Crime Cell, CID Crime, Gujarat</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Gujarat/State-CyberCell-Final_case_studies.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>PHONE HACKING CASE VALSAD, Gujarat</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Gujarat/Valsad-Phone-Hack-Case.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CYBER CRIME POLICE STATION CR NO. 11208057200014/2020 RAJKOT, Gujarat</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Gujarat/CYBER-CRIME-PPP-UPDATE.ppt" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>AWARDING BOGUS SERVICE IN RAILWAY DEPARTMENT RAJKOT CITY POLICE, Gujarat</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Gujarat/RAILWAY-CASE-PPT.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>GSPC FAKE MARKSHEET Cyber crime Police Station I CR.N0.11191067200130/2020, Gujarat</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Gujarat/GSPC-Fraud-PPT.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Paytm KYC Fraud Cyber Crime Branch, Ahmedabad, Gujarat</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Gujarat/Paytm-KYC-Fraud-PPT.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Case FIR No. 6/19 State Cyber Crime Police Station Shimla, Himachal Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/HimachalPradesh/National-Conference-of-I4C.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Case Study-2 Case FIR No. 238/2019 State Cyber Crime Police Station Shimla, Himachal Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/HimachalPradesh/PPT-238-19.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Case Study Cyber Crime Investigation FIR No. 175/20 , Himachal Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/HimachalPradesh/Case-Study-for-NCRB.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CASE STUDY CYBER CRIME INVESTIGATION Case FIR Number 238/19, Himachal Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/HimachalPradesh/Case-Study-on-Cybercrime.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Case Studies On Cyber Crime Investigation, Maharashtra cyber, Mumbai</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/Maharashtra/Meeting23-03-2021-ICCCC.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Case Study of crime done through OTT platform State Cyber Cell Zone Indore, Madhya Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/MadhyaPradesh/case-study-of-crime-done-at-OTT-platform.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cyber Extortion Case Study Crime no. 66/18, Madhya Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/MadhyaPradesh/Cyber-Extortion-66-18-SI-Vinod.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Whatsapp International Case Study Crime no. 279/18, Madhya Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/MadhyaPradesh/Whatsapp-Internationl-number-279-18-SI-Jitendra.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>YOU TUBE Case Study Crime no. 126/17, Madhya Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/MadhyaPradesh/Youtube-126-17.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CASE STUDAY CRIME NUMBER-430/20 Dark-Net State cyber police Zone gwalior, Madhya Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/MadhyaPradesh/Casestudy-Crime-no.430-20-Dark-Net-2.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CASE STUDAY IN CRIME NUMBER -239/20 Amazon State cyber police Zone gwalior, Madhya Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/MadhyaPradesh/Casestudy-in-crime-no.239-20-Amazon.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CASE STUDAY of International Cryptocurrency Racket CRIME NUMBER 81/21, Madhya Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/MadhyaPradesh/International-cryptocurrency.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>CASE STUDY OF CRIME DONE THROUGH MEIS SCRIP LICENSE, Madhya Pradesh</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/MadhyaPradesh/MEIS-SP-SIR.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Income Tax Fraud and Establishment of IRU, Banking Frauds</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/CICS/offence-flow-income-tax.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Vulnerabilities in Banking and Telecom Service, Banking Frauds</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/CICS/Vulnerabilities-in-Banking-and-Telecom-Service.docx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Dating Site Fraud, Online Dating Sites Frauds</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/CICS/Dating-Site-Fraud.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Fraud using Fake website and toll free number, Online Dating Sites Frauds</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/CICS/Fraud-using-Fake-website-and-toll-free-number.docx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Fraud using Social Media, Social Media Frauds</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/CICS/Fraud-using-Social-Media.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cyber Fraud Prevention Initiatives, Social Media Frauds</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/CICS/Cyber-Fraud-Prevention-Initiatives.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Cybercrime against Women and Children, Social Media Frauds</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/CICS/Cybercrime-against-Women-and-Children.pdf" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Tool For Cybercrime Investigation, Social Media Frauds</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/CICS/a0a02572-6c5f-4f68-b27b-9813d0ee29c6.pdf" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Non-Conventional way, ATM Frauds</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/CICS/Non-Conventional-way.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>SIM Swap, SIM Card Frauds</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/CICS/SIM-Swap.docx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>SPOOF CALLS to MP-MLAs, SIM Card Frauds</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/CICS/SPOOF-CALLS-to-MP-MLAs.pdf" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>An Innovative Practice of GIS, SIM Card Frauds</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/CICS/GIS-for-Conviction.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
  <tr>
  <td> </td>
    <td>Inter-State Fake SIMs scam, SIM Card Frauds</td>
    <td><a href="' . $CFG->wwwroot . '/staticpage/pdf/casestudies/CICS/Fake-sim-nexus.pptx" download>download the Case Study <i class="fa fa-download" aria-hidden="true"</i></a></td>
  </tr>
</table>
<br>
<p>One Day National Conference of Cyber Nodal Officers -21st October 2021.</p>';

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
    margin-right: 1em;
}

</style>

