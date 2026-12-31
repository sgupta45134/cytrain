<?php
 require_once('../config.php');
$PAGE->set_url('/staticpage/usermenual.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('report');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('Cyber Crime Awareness Tips');
$PAGE->set_heading('Cyber Crime Awareness Tips');
$PAGE->navbar->add('Cyber Crime Awareness Tips');
//$PAGE->set_heading('How To USE NCTC Portal');
global $CFG,$DB;

echo $OUTPUT->header();

//echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">How To Use NCTC Portal</p>';
echo'<div style="text-align:center"><h2 >Showing gallery: Cyber Crime Awareness Tips</h2></div><div style="text-align:right"><a class="btn btn-secondary" href="r0.php">< Back</a></div>';
//echo'';
/*gallery photo*/
		$images = scandir("./tip");
		
		//@$louimg .='<div class="slideshow-container">';
		$totalimg=count($images);
		/*for($i=0;$i < count($images)-2 ;$i++){
                  @$louimg .='<div class="mySlides" styl>
						<input type="hidden" id="mySlides11" name="dd" value="3487">
                             <div class="numbertext">'.$i.'/'. $totalimg .'</div>
								<img src="'.$CFG->wwwroot.'/theme/bknctc/pix/gallery/'.$images[$i].'" width="100%" height="190">
                             </div>';  
		}
		@$louimg .=' <a class="prev" onclick="nextimag(-1)">&#10094;</a>
                    <a class="next" onclick="nextimag(1)">&#10095;</a></div>';
		$templatecontext['galleryimg'] =@$louimg;*/
		/*gallery End photo*/
		
		for($i=1;$i < count($images) ;$i++){
			if($i==1){
				continue;
			}
			echo '<div class="column12">
					<div class="imbox">
					<img src="'.$CFG->wwwroot.'/staticpage/tip/'.$images[$i].'" style="width: 200px; height: 150px;" onclick="openModal();currentSlide('.$i.')" class="hover-shadow cursor">
				  <div class="lightbox-gallery-image-caption bottom">'.$images[$i].'</div></div>
				  </div>';
		}
		echo '<div id="myModal" class="modal">
			  
			  <div class="modal-content"><span class="close cursor" onclick="closeModal()">&times;</span>';
		for($j=1;$j < count($images) ;$j++){
			if($i==1){
				continue;
			}
			echo'<div class="mySlides">
				  <div class="numbertext">'.$j.'/'.$totalimg.''.$images[$j].' </div>
				  <img src="'.$CFG->wwwroot.'/staticpage/tip/'.$images[$j].'" style="width:100%; height: 100%;">
				</div>';
		}
		echo'<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeModal()">Close</button>
				</div> <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
			<a class="next" onclick="plusSlides(1)">&#10095;</a></div>
			</div>';
?>



<?php
echo $OUTPUT->footer();
?>
<style>
.column12 {
    float: left;
    width: 20%;
}

.imbox{
	
	background-color: #fff;
    border-radius: 5px;
    border: 1px solid #ccc;
    color: #696969;
    display: inline-block;
    margin: 10px auto;
    text-align: center;
    transition: box-shadow 150ms,border-color 150ms,background-color 150ms,color 150ms;
    width: 202px;
}
* {
  box-sizing: border-box;
}

.row > .column {
  padding: 0 8px;
}

.row:after {
  content: "";
  display: table;
  clear: both;
}

.column {
  float: left;
  width: 25%;
}

/* The Modal (background) */
.modal {
  display: none;
  position: fixed;
  z-index: 1;
  padding-top: 100px;
  left: 0;
  top: 20%;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: black;
     
}

/* Modal Content */
.modal-content {
  position: relative;
  background-color: #fefefe;
  margin: auto;
  padding: 0;
  width: 90%;
  max-width: 500px;
}

/* The Close Button */
.close {
  color: white;
  position: absolute;
  top: 10px;
  right: 25px;
  font-size: 35px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: #999;
  text-decoration: none;
  cursor: pointer;
}

.mySlides {
  display: none;
}

.cursor {
  cursor: pointer;
}

/* Next & previous buttons */
.prev,
.next {
  cursor: pointer;
  position: absolute;
  top: 50%;
  width: auto;
  padding: 16px;
  margin-top: -50px;
  color: white;
  font-weight: bold;
  font-size: 20px;
  transition: 0.6s ease;
  border-radius: 0 3px 3px 0;
  user-select: none;
  -webkit-user-select: none;
}

/* Position the "next button" to the right */
.next {
  right: 0;
  border-radius: 3px 0 0 3px;
}

/* On hover, add a black background color with a little bit see-through */
.prev:hover,
.next:hover {
  background-color: rgba(0, 0, 0, 0.8);
}

/* Number text (1/3 etc) */
.numbertext {
  color: #212529;
  font-size: 12px;
  padding: 8px 12px;
  position: absolute;
  top: 0;
}

img {
  margin-bottom: -4px;
}

.caption-container {
  text-align: center;
  background-color: black;
  padding: 2px 16px;
  color: white;
}

.demo {
  opacity: 0.6;
}

.active,
.demo:hover {
  opacity: 1;
}

img.hover-shadow {
  transition: 0.3s;
}

.hover-shadow:hover {
  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
}
</style>
<script>
function openModal() {
  document.getElementById("myModal").style.display = "block";
}

function closeModal() {
  document.getElementById("myModal").style.display = "none";
}

var slideIndex = 1;
showSlides(slideIndex);

function plusSlides(n) {
  showSlides(slideIndex += n);
}

function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  var i;
  var slides = document.getElementsByClassName("mySlides");
  //var dots = document.getElementsByClassName("demo");
  var captionText = document.getElementById("caption");
  if (n > slides.length) {slideIndex = 1}
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";
  }
 
  slides[slideIndex-1].style.display = "block";
  //dots[slideIndex-1].className += " active";
  //captionText.innerHTML = dots[slideIndex-1].alt;
}
</script>