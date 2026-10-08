<?php
 require_once('../config.php');
$PAGE->set_url('/staticpage/cytrain_app_download.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('report');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('CyTrain Mobile App');
$PAGE->set_heading('CyTrain Mobile App');
$PAGE->navbar->add('CyTrain Mobile App');

global $CFG,$DB;

echo $OUTPUT->header();
if(current_language()=="en"){

echo'<p class="head" style="text-align: center;font-size: 1.3vw;font-weight: 600;color: #07294a;">CyTrain Mobile App </p>';

echo'<p style="font-size: 0.9vw;">If the user is already registered in the CyTrain portal and got username and password to access the courses. Then user can access the courses on the CyTrain Mobile app by installing the app in their mobile device.</p>';
?>
  
<table lang="en" align="center" xml:lang="en">
  <tr>
    <td><h2 style="font-size: 1.2vw;">STEP 1: DOWNLOAD</h2><p align="justify" style="font-size: 0.9vw;">Download the CyTrain Mobile App from the button given here or from the footer area of the portal. Install the App in your mobile to access the courses.</p></td> 
	<td><div style="padding-top: 0px;text-align:center;margin-left: 4%;">
<span style="text-align: center;"><img src="<?=$CFG->wwwroot?>/theme/bknctc/pix/mobileimage.png" alt="Download the app image" class="responsiveapp" width="120" height="120"></span>

<button class="btnappd"    id="myBtn" data-toggle="modal" data-target="#myModal" ><img src="<?=$CFG->wwwroot?>/theme/bknctc/pix/appdb0.png" alt="Download the app" class="responsiveapp" width="200" height="80"></button> 
</div></td>
	<td><h2 style="font-size: 1.2vw; margin-left: 3%;">STEP 2: LOGIN</h2><p align="justify" style="font-size: 0.9vw; margin-left: 3%;">Enter your username and password to access the portal in the mobile app. If you are currently in an online course, your username and password will remain the same as it is assigned to you at the time of the registration.</p></td>
    <td><img src="<?=$CFG->wwwroot?>/theme/bknctc/pix/loginapp.png" alt="Login app image" class="responsiveapp" width="200" height="260" style="margin-left: 4%;"></td>
	</tr>
	<tr>
    <td ><h2 style="font-size: 1.2vw;">STEP 3: DASHBOARD</h2><p align="justify" style="font-size: 0.9vw;">Once logged into the App, you will see the Dashboard, and Site home tabs on the home screen of the app. In the Dashboard area you can see the ‘Recently accessed courses’ section and ‘Course overview’ section showing the completion progress report bar on the course you are already enrolled in.</p></td>
    <td ><img src="<?=$CFG->wwwroot?>/theme/bknctc/pix/dashboardapp.png" alt="Dashboard app image" class="responsiveapp" width="200" height="340" style="margin-left: 4%;"></td>
	<td ><h2 style="font-size: 1.2vw;margin-left: 3%;">STEP 4: COURSE ACCESS</h2><p align="justify" style="font-size: 0.9vw;margin-left: 3%;">Now you can access the courses with activities to learn and attempt all the quizzes by your phone from anywhere. Courses are available in Chapter format contains topics and other contents in various formats like pdf, youtube link, exl, doc, ppt, videos etc. </p></td>
    <td ><img src="<?=$CFG->wwwroot?>/theme/bknctc/pix/courseinapp.png" alt="Course app image" class="responsiveapp" width="200" height="340" style="margin-left: 4%;"></td>
  </tr>
  
</table>
<!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">CyTrain Mobile App</h4>
        </div>
        <div class="modal-body">
          <p>Only registered users on CyTrain portal can access the courses through the CyTrain Mobile App.</p>
		  <p>Are you already registered on CyTrain?</p>
        </div>
       
		  <div class="row">
		  <div class="col-md-6">
			<button  type="button" class="btn btn-info btlert" onclick="informsave();"><a class="aaf" href="<?=$CFG->wwwroot?>/CyTrain.apk">Yes/(Download)</a></button>
			</div><div class="col-md-6">
			<button  type="button" class="btn btn-info btle" ><a class="aaf" href="<?=$CFG->wwwroot?>/login/signup.php">No</a></button>
		  </div></div>
        
      </div>
      
    </div>
  </div>
  <!--End Modal -->

<?php

}else if(current_language()=="hi"){
echo'<p class="head" style="text-align: center;font-size: 1.2vw;font-weight: 600;color: #07294a;">साइट्रेन मोबाइल ऐप </p>';

echo'<p style="font-size: 0.8vw;">यदि उपयोगकर्ता पहले से ही साइट्रेन पोर्टल में पंजीकृत है और पाठ्यक्रमों तक पहुंचने के लिए उपयोगकर्ता नाम और पासवर्ड प्राप्त कर चुका है। फिर उपयोगकर्ता अपने मोबाइल डिवाइस में ऐप इंस्टॉल करके साइट्रेन मोबाइल ऐप पर पाठ्यक्रमों तक पहुंच सकते हैं।</p>';

?>

<table lang="hi" style="width:100%" align="center" xml:lang="hi">
  <tr>
  <td><h2 style="font-size: 1.2vw;">चरण 1: डाउनलोड करें</h2><p align="justify" style="font-size: 0.9vw;">यहां दिए गए बटन से या पोर्टल के फुटर एरिया से साइट्रेन मोबाइल एप डाउनलोड करें। पाठ्यक्रमों तक पहुंचने के लिए अपने मोबाइल में ऐप इंस्टॉल करें।</p></td> 
	<td><div style="padding-top: 0px;text-align:center;margin-left: 4%;">
<span style="text-align: center;"><img src="<?=$CFG->wwwroot?>/theme/bknctc/pix/mobileimage.png" alt="Download the app image" class="responsiveapp" width="120" height="120"></span>

<button class="btnappd"    id="myBtn" data-toggle="modal" data-target="#myModal" ><img src="<?=$CFG->wwwroot?>/theme/bknctc/pix/appdb0.png" alt="Download the app" class="responsiveapp" width="200" height="80"></button> 
</div></td>
	<td><h2 style="font-size: 1.2vw; margin-left: 3%;">चरण 2: लॉगिन</h2><p align="justify" style="font-size: 0.9vw; margin-left: 3%;">मोबाइल ऐप में पोर्टल तक पहुंचने के लिए अपना उपयोगकर्ता नाम और पासवर्ड दर्ज करें। यदि आप वर्तमान में एक ऑनलाइन पाठ्यक्रम में हैं, तो आपका उपयोगकर्ता नाम और पासवर्ड वही रहेगा जो पंजीकरण के समय आपको दिया गया था।</p></td>
    <td><img src="<?=$CFG->wwwroot?>/theme/bknctc/pix/loginapp.png" alt="Login app image" class="responsiveapp" width="200" height="260" style="margin-left: 4%;"></td>
	</tr>
	<tr>
    <td ><h2 style="font-size: 1.2vw;">चरण 3: डैशबोर्ड</h2><p align="justify" style="font-size: 0.9vw;">ऐप में लॉग इन करने के बाद, आपको ऐप की होम स्क्रीन पर डैशबोर्ड और साइट होम टैब दिखाई देंगे। डैशबोर्ड क्षेत्र में आप 'हाल ही में एक्सेस किए गए पाठ्यक्रम' अनुभाग और 'पाठ्यक्रम अवलोकन' अनुभाग देख सकते हैं जो उस पाठ्यक्रम पर पूर्णता प्रगति रिपोर्ट बार दिखा रहा है जिसमें आप पहले से नामांकित हैं।</p></td>
    <td ><img src="<?=$CFG->wwwroot?>/theme/bknctc/pix/dashboardapp.png" alt="Dashboard app image" class="responsiveapp" width="200" height="340" style="margin-left: 4%;"></td>
	<td ><h2 style="font-size: 1.2vw;margin-left: 3%;">चरण 4: पाठ्यक्रम का उपयोग</h2><p align="justify" style="font-size: 0.9vw;margin-left: 3%;">अब आप कहीं से भी अपने फोन द्वारा सभी प्रश्नोत्तरी सीखने और प्रयास करने के लिए गतिविधियों के साथ पाठ्यक्रमों तक पहुंच सकते हैं। अध्याय प्रारूप में उपलब्ध पाठ्यक्रम में पीडीएफ, यूट्यूब लिंक, एक्सएल, डॉक्, पीपीटी, वीडियो इत्यादि जैसे विभिन्न प्रारूपों में विषय और अन्य सामग्री शामिल हैं। </p></td>
    <td ><img src="<?=$CFG->wwwroot?>/theme/bknctc/pix/courseinapp.png" alt="Course app image" class="responsiveapp" width="200" height="340" style="margin-left: 4%;"></td>
  
  
  </tr>
  
</table> 
 
 <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">साइट्रेन मोबाइल ऐप</h4>
        </div>
        <div class="modal-body">
          <p>केवल CyTrain पोर्टल पर पंजीकृत उपयोगकर्ता ही CyTrain मोबाइल ऐप के माध्यम से पाठ्यक्रमों तक पहुंच सकते हैं।</p>
		  <p>क्या आप पहले से ही CyTrain पर पंजीकृत हैं?</p>
        </div>
       
		  <div class="row">
		  <div class="col-md-6">
			<button  type="button" class="btn btn-info btlert" onclick="informsave();"><a class="aaf" href="<?=$CFG->wwwroot?>/CyTrain.apk">हाँ/(डाउनलोड करें)</a></button>
			</div><div class="col-md-6">
			<button  type="button" class="btn btn-info btle" ><a class="aaf" href="<?=$CFG->wwwroot?>/login/signup.php">नहीं</a></button>
		  </div></div>
        
      </div>
      
    </div>
  </div>
  <!--End Modal -->
 
 
<?php
}
echo $OUTPUT->footer();
?>
<script>
// Get the modal
var modal = document.getElementById("myModal");
// Get the button that opens the modal
var btn = document.getElementById("myBtn");
// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];
// When the user clicks the button, open the modal 
btn.onclick = function() {
  modal.style.display = "block";
}
// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}
// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}

function informsave(){
	$.ajax({url: "cytrainapp.php", success: function(result){
    }});
	
}

</script>
<style>
.aaf{
	color: #ffffff !important;
    text-decoration: none;
    background-color: transparent;
}
.btle{
	float:right;
	margin-right: 12px;
    margin-bottom: 10px;
}
.btlert{
	float:left;
	margin-left: 12px;
    margin-bottom: 10px;
}
.modal-content{
	border: 6px solid #0bb2d4;
    border-radius: 14px;
}
.modal-header{
	background: #0bb2d4;
    color: white;
}
.close{
	color: #ffffff !important;
}
.modal-title{
	color: #ffffff !important;
}
</style>



