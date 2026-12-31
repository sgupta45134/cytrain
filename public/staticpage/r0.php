<?php
require_once('../config.php');
$PAGE->set_url('/staticpage/cybercrime_awareness.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('report');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('Cyber Crime Awareness');
$PAGE->set_heading('Cyber Crime Awareness');
$PAGE->navbar->add('Cyber Crime Awareness');
//$PAGE->set_heading('How To USE NCTC Portal');
global $CFG,$DB;

echo $OUTPUT->header();

//echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">How To Use NCTC Portal</p>';
?>
  
<!------ Include the above in your HEAD tag ---------->
<div class="row">
<div class="col-lg-12 col-sm-12">
    <div class="card hovercard">
        <div class="card-background">
            <img class="card-bkimg" alt="" src="http://lorempixel.com/100/100/people/9/">
            <!-- http://lorempixel.com/850/280/people/9/ -->
        </div>
        <div class="useravatar">
            <img alt="" src="img/CyberDost_Logo.jpg">
        </div>
        <div class="card-info"> <span class="card-title"><p style="text-align: center;" id="yui_3_17_2_1_1611033376837_326"><a href="https://twitter.com/CyberDost?ref_src=twsrc%5Etfw%7Ctwcamp%5Eembeddedtimeline%7Ctwterm%5Eprofile%3ACyberDost&amp;ref_url=https%3A%2F%2Fcybercrime.gov.in%2Fcybercitizen%2Fhome.htm"></a>Follow <a href="https://twitter.com/CyberDost?ref_src=twsrc%5Etfw%7Ctwcamp%5Eembeddedtimeline%7Ctwterm%5Eprofile%3ACyberDost&amp;ref_url=https%3A%2F%2Fcybercrime.gov.in%2Fcybercitizen%2Fhome.htm" target="_blank" id="yui_3_17_2_1_1611033376837_325">Cyber Dost (@CyberDost)</a>&nbsp;at Twitter for regular updates on Cyber Crimes<br></p></span>

        </div>
    </div>
		<button class="tablink" onclick="openPage('Safety_Tips', this, '#3399ff')" id="defaultOpen">Online Safety Tips</button>
		<button class="tablink" onclick="openPage('Handbooks', this, '#3399ff')" >Cyber Safety Handbooks</button>
		<button class="tablink" onclick="openPage('Reporting', this, '#3399ff')">Cyber Crime Reporting</button>
		<button class="tablink" onclick="openPage('Tips', this, '#3399ff')">Cyber Crime Awareness Tips</button>

		<div id="Safety_Tips" class="tabcontent">
		  <table id="tabler0">
		  <tr><th id="thr0"><h3>Online Safety Tips</h3></th></tr>
		  <ul>
		  <tr id="trr0"><td id="tdr0"><li><a href="safety_Tips.php">Online Safety Tips</a></li></td></tr>
		  <tr id="trr0"><td id="tdr0"><li><a href="pdf/Cyber-security-tips-by-cyber-dost.pdf" target="_blank">Cyber security tips by cyber dost</a></li></td></tr>
		  <tr id="trr0"><td id="tdr0"><li><a href="pdf/financial_fraud_brochures.pdf" target="_blank">Financial Fraud Brochures</a></li></td></tr>
		  <tr id="trr0"><td id="tdr0"><li><a href="pdf/job_fraud_brochure.pdf" target="_blank">Job Fraud Brochure</a></li></td></tr>
		  <tr id="trr0"><td id="tdr0"><li><a href="pdf/matrimonial_fraud_brochure.pdf" target="_blank">Matrimonial Fraud Brochure</a></li></td></tr>
		  <tr id="trr0"><td id="tdr0"><li><a href="pdf/safe_use_of_social_media_platform_brochure.pdf" target="_blank">Safe Use of social Media Platform Brochure</a></li></td></tr>
		  <tr id="trr0"><td id="tdr0"><li><a href="pdf/CyberHygiene.pdf" target="_blank">Cyber Hygiene for Cyber Space: Dos & Don'ts</a></li></td></tr>
		  <tr id="trr0"><td id="tdr0"><li><a href="web_pages/Index.html" target="_blank">Sankalan</a></li></td></tr>
		  
		  
		  </ul>
		  </table>
		</div>

		<div id="Handbooks" class="tabcontent">
		  <table id="tabler0">
		  <tr><th id="thr0"><h3>Cyber Safety Handbooks</h3></th></tr>
		  <ul>
			<tr id="trr0"><td id="tdr0"><li><a href="pdf/CyberSafety.pdf" target="_blank" >A Handbook for Cyber Safety (English)</a></li></td></tr>
			<tr id="trr0"><td id="tdr0"><li><a href="pdf/CyberSafetyHindi.pdf" target="_blank">A Handbook for Cyber Safety (Hindi)</a></li></td></tr>
		  </ul> 
		  </table>
		</div>

		<div id="Reporting" class="tabcontent">
		  <table id="tabler0">
		  <tr><th id="thr0"><h3>Cyber Crime Reporting</h3></th></tr>
		  <ul>
		  <tr id="trr0"><td id="tdr0"><li><a href="pdf/report_cyber_crimes.pdf" target="_blank">How to Report Cyber Crimes?</a></li></td></tr>
		  <tr id="trr0"><td id="tdr0"><li><a href="pdf/ReportandTrack.pdf" target="_blank">Report & Track Cyber Crime Complaints</a></li></td></tr>
		  <tr id="trr0"><td id="tdr0"><li><a href="pdf/ReportAnonymous.pdf" target="_blank" >Reporting Cyber Crime Complaints Anonymously</a></li></td></tr>
		  </ul>
		  </table>
		</div>

		<div id="Tips" class="tabcontent">
		  <table id="tabler0">
		  <tr><th id="thr0"><h3>Cyber Crime Awareness Tips</h3></th></tr>
		  <ul>
			<tr id="trr0"><td id="tdr0"><li><a href="crime_awareness_tips.php" >Cyber Crime Awareness Tips</a></li></td></tr>
		  </ul>
		  </table>
		</div>
    </div>
</div>
            
    
  
<?php
echo $OUTPUT->footer();
?>

<style>
* {box-sizing: border-box}

/* Set height of body and the document to 100% */
body, html {
  height: 100%;
  margin: 0;
  font-family: Arial;
}

/* Style tab links */
.tablink {
  background-color: #5c5857;
  color: #ffffff;
  float: left;
  border: none;
  outline: none;
  cursor: pointer;
  padding: 14px 16px;
  font-size: 1.2rem;
  font-weight: bold;
  width: 25%;
  border: 1px solid #9e9997;
}

.tablink:hover {
  background-color: #e6e6e6;
  color: #262626;
}

/* Style the tab content (and add height:100% for full page content) */
.tabcontent {
  /*color: white;*/
  display: none;
  padding: 80px 20px 20px 20px;
  height: 65%;
}

#Safety_Tips {
	background-color: #e6f3ff;
  color: #262626;
  }
#Handbooks {
	background-color: #e6f3ff;
  color: #262626;
  }
#Reporting {
	background-color: #e6f3ff;
  color: #262626;
  }
#Tips {
	background-color: #e6f3ff;
  color: #262626;
  }

.card {
    margin-top: 20px;
    padding: 30px;
    background-color: rgba(214, 224, 226, 0.2);
    -webkit-border-top-left-radius:5px;
    -moz-border-top-left-radius:5px;
    border-top-left-radius:5px;
    -webkit-border-top-right-radius:5px;
    -moz-border-top-right-radius:5px;
    border-top-right-radius:5px;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
}
.card.hovercard {
    position: relative;
    padding-top: 0;
    overflow: hidden;
    text-align: center;
    background-color: #fff;
    background-color: rgba(255, 255, 255, 1);
}
.card.hovercard .card-background {
    height: 165px;
}
.card-background img {
    -webkit-filter: blur(25px);
    -moz-filter: blur(25px);
    -o-filter: blur(25px);
    -ms-filter: blur(25px);
    filter: blur(25px);
    margin-left: -100px;
    margin-top: -200px;
    min-width: 130%;
}
.card.hovercard .useravatar {
    position: absolute;
    top: 15px;
    left: 0;
    right: 0;
}
.card.hovercard .useravatar img {
    width: 100px;
    height: 100px;
    max-width: 100px;
    max-height: 100px;
    -webkit-border-radius: 50%;
    -moz-border-radius: 50%;
    border-radius: 50%;
    border: 5px solid rgba(255, 255, 255, 0.5);
}
.card.hovercard .card-info {
    position: absolute;
    bottom: 14px;
    left: 0;
    right: 0;
}
.card.hovercard .card-info .card-title {
    padding:0 5px;
    font-size: 20px;
    line-height: 1;
    color: #262626;
    background-color: rgba(255, 255, 255, 0.1);
    -webkit-border-radius: 4px;
    -moz-border-radius: 4px;
    border-radius: 4px;
}
.card.hovercard .card-info {
    overflow: hidden;
    font-size: 12px;
    line-height: 20px;
    color: #737373;
    text-overflow: ellipsis;
}

.card.hovercard .bottom {
    padding: 0 20px;
    margin-bottom: 17px;
}

#tabler0{
	border: 1px solid #9e9997;
}

#thr0{
	border: 1px solid #9e9997;
	background-color: #99cc00;
	text-align: center;
	padding: .3rem;
/*animation-name: example;
  animation-duration: 2s;
  animation-iteration-count: infinite;
}

@keyframes example {
  0%   {background-color: red;}
  25%  {background-color: yellow;}
  50%  {background-color: #00cc00;}
  100% {background-color: #66ffff;}*/
}

#trr0{
	border: 1px solid #9e9997;
	font-size: 1.2rem;
}

#tdr0{
	padding: .5rem;	
}





</style>
<script>
function openPage(pageName,elmnt,color) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablink");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].style.backgroundColor = "";
  }
  document.getElementById(pageName).style.display = "block";
  elmnt.style.backgroundColor = color;
}

// Get the element with id="defaultOpen" and click on it
document.getElementById("defaultOpen").click();
</script>