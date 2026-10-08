<?php
 require_once('../config.php');
 require_once($CFG->libdir . '/moodlelib.php');
$PAGE->set_url('/staticpage/faqs.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('report');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('FAQs');
$PAGE->set_heading('Frequently Asked Questions');
$PAGE->navbar->add('FAQs');
//$PAGE->set_heading('How To USE NCTC Portal');
global $CFG,$DB;

echo $OUTPUT->header(); 
if(current_language()=="en"){
echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">FAQs</p>';

?>

<table lang="en" style="width:100%" border="1" align="center" xml:lang="en">
        <tbody><tr>
            <th style="background-color: #2376d48a;color: #ffffff;" class="fqchedq">Questions</th>
            <th style="background-color: #2376d48a;color: #ffffff;" class="fqched">Answers</th>
        </tr>
		<tr>
            <td class="fqcq">How to login in CyTrain Portal?</td>
            <td class="fqc"><p align="justify">Open URL <b>https://cytrain.ncrb.gov.in/ </b> and then click Login Buttion On top right side and then Enter username & password which was given by the User at the time of registraiton Then click
				on LOG IN Button </p></td>
        </tr>
		<tr>
            <td class="fqcq">How to retrieve forgot password?</td>
            <td class="fqc"><p align="justify">
           Please click on the "Forgot password" link located on the login area on the CyTrain home screen. You will be prompted to enter your username or email to search your account on CyTrain. Then click on Continue Button and an email will be sent to the registered email address for resting of your password.
            </p></td>
        </tr>
		
		<tr>
            <td class="fqcq">When would user be blocked?</td>
            <td class="fqc"><p align="justify">
           User would be blocked for 30 minutes if the user tries to login with wrong password in CyTrain portal more than three times. After 30 minutes the password will be automatically unblocked.
            </p></td>
        </tr>
		
		
		<tr>
            <td class="fqcq">How to register on CyTrain portal?</td>
            <td class="fqc"><p align="justify"> You can register yourself by clicking on CREATE NEW ACCOUNT link. User has to fill all the mandatory fields. After filling up the form, a system generated email will be received to the registered email id of the user for verification. On successful verification of email, account will be activated.</p>
                    
                    </td>
        </tr> 
		
		<tr>
            <td class="fqcq">How to register offline?</td>
            <td class="fqc"><p align="justify">
            For offline registration please visits <a href="r2.php">offline registration</a> Page.
            </p></td>
        </tr>
		
		
        <tr>
            <td class="fqcq">What are the allowed domains for online registration?</td>
            <td class="fqc"><p align="justify">
           Allowed Email domains are .nic.in / .gov.in / upcyberpolice.in /  police.rajasthan.in. If you require any other specific email domain please connect with the CyTrain Admin at nctc@ncrb.gov.in.
            </p></td>
        </tr>
        <tr>
            <td class="fqcq">How to register with non government email domain?</td>
            <td class="fqc"><p align="justify">To register with non government email id. Please click on the <a href="r2.php">offline registration</a> link in home page.</p></td>
        </tr>
        
		
		<tr>
            <td class="fqcq">What are the courses available on the CyTrain?</td>
            <td class="fqc"><p align="justify">
           Courses are available on the CyTrain portal are divided among 6 track as follows
            <ol>
                    <li><b>Responder Track:</b> for duty Officers and first Responder.</li>
                    <li><b>Forensic Track:</b> for Cyber forensic expert.</li>
                <li><b>Investigation Track:</b> for Investigation Officers.</li>
            <li><b>Intelligence Track:</b> for Officers working in Intelligence department.</li>
            <li><b>Management Track:</b> for senior Police Officer</li>
			<li><b>Judiciary / Prosecution Track:</b> for Judiciary and Prosecution Officers</li>
			</ol></p>
			<p align="justify">Each of above track contains three courses like basic level, intermediate level and advance level.</p>
			
			</td>
        </tr>
		<tr>
            <td class="fqcq">what is the enrollment process of the courses?</td>
            <td class="fqc"><p align="justify">
           Registered user on CyTrain portal by default gets enrollment in basic level courses as per the user category. For example, user of “State / UT” police and “CPO / CAPF” gets by default enrollment in the basic courses of Responder Track, Forensic Track, Intelligence Track, and Investigation Track.</p>

<p>Similarly users in Judiciary / prosecution category get by default enrollment of “Judiciary / Prosecution Track”. Police officer in the rank of SP and above gets by default enrollment in the basic course of the Management Track.
            </p></td>
        </tr>
		<tr>
            <td class="fqcq">What are eligibility criteria for enrolling Intermediate and Advanced courses?</td>
            <td class="fqc"><p align="justify">
           User needs to complete the basic level courses of each Track successfully to become eligible for enrollment in Intermediate course of that track.</p>
<p>Similarly, after successfully completing intermediate level user will be eligible for enrollment in the Advanced level courses.
            </p></td>
        </tr>
		<tr>
            <td class="fqcq">What is the duration of the courses?</td>
            <td class="fqc"><p align="justify">
           Approximately duration in hours is mention at the starting page of each course however all the courses on CyTrain  portal are self placed which means user may under take the courses as per their convenience. But it is advised that the user should complete a course within 6 months after enrolling that course.
            </p></td>
        </tr>
		<tr>
            <td class="fqcq">How to get certificate?</td>
            <td class="fqc"><p align="justify">
           User needs to appear in an online examination at the end of each course. After passing the examination successfully user will be eligible for downloading course completion certificate of that course.
            </p></td>
        </tr>
		<tr>
            <td class="fqcq">What are the types of certificate on CyTrain portal?</td>
            <td class="fqc"><p align="justify">
           There are mainly two brought type of certificate issued on CyTrain portal as follows
		   <ol>
                    <li><b>I4C Specialist Certificate:</b> It is issued after completing all the three courses of a Track, e.g. if a user completes Basic, Intermediate and Advanced course of Investigation Track then the user will received “I4C Specialist: Investigation Track” certificate.</li>
                    <li><b>I4C Expert Certificate:</b> Its is issued after completing all the courses of all four Track i.e. Responder Track, Forensic Track, Investigation and Intelligence Track. However after completing each course user will get course completion certificate.</li>
            </ol></p>
<p align="justify">
           However after completing each course user will get <b>Course Completion Certificate</b>.
            </p>
</td>
        </tr>
		<tr>
            <td class="fqcq">What are the benefits of certificate issued through CyTrain portal?</td>
            <td class="fqc"><p align="justify">
           The CyTrain is a Massive Open Online Courses (MOOCs) platform of National Cyber Crime Training Center under I4C of Ministry of Home Affairs (MHA) of Government Of India. It is the first of its kind initiative by Government of India for providing online training on cyber crime investigation to law enforcement agencies. Most of the states made it mandatory for under taking courses on CyTrain portal for the newly recruited trainee police officers at their state. The course completion certificate is mandatory for police offices for getting their posting at cyber police station, CID, cyber forensic lab etc.
            </p></td>
        </tr>
    </tbody></table>
<?php

}else if(current_language()=="hi"){
echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">सामान्य प्रश्न</p>';

?>
<table lang="hi" style="width:100%" border="1" align="center" xml:lang="hi">
        <tbody><tr>
            <th style="background-color: #2376d48a;color: #ffffff;" class="fqchedq">प्रश्न</th>
            <th style="background-color: #2376d48a;color: #ffffff;" class="fqched">उत्तर</th>
        </tr>
		<tr>
            <td class="fqcq">CyTrain पोर्टल में लॉगिन कैसे करें?</td>
            <td class="fqc"><p align="justify">URL <b>https://cytrain.ncrb.gov.in/ </b>  खोलें और फिर ऊपर दाईं ओर लॉगिन बटन पर क्लिक करें और उपयोगकर्ता नाम और पासवर्ड दर्ज करें जो पंजीकरण के समय उपयोगकर्ता को प्रदान किया गया था। लॉग इन बटन पर क्लिक करें।</p></td>
        </tr>
		
		<tr>
            <td class="fqcq">भूले हुए पासवर्ड को कैसे पुनः प्राप्त करें?</td>
            <td class="fqc"><p align="justify">
           कृपया CyTrain होम स्क्रीन पर लॉगिन क्षेत्र पर स्थित "पासवर्ड भूल गए" लिंक पर क्लिक करें। CyTrain पर अपना खाता खोजने के लिए आपको अपना उपयोगकर्ता नाम या ईमेल दर्ज करने के लिए प्रेरित किया जाएगा। फिर जारी रखें बटन पर क्लिक करें और आपका पासवर्ड रीसेट करने के लिए पंजीकृत ईमेल पते पर एक ईमेल भेजा जाएगा। 
            </p></td>
        </tr>
		<tr>
            <td class="fqcq">उपयोगकर्ता को कब ब्लॉक किया जाएगा?</td>
            <td class="fqc"><p align="justify">
           यदि उपयोगकर्ता तीन बार से अधिक CyTrain पोर्टल में गलत पासवर्ड से लॉगिन करने का प्रयास करता है, तो उपयोगकर्ता को 30 मिनट के लिए ब्लॉक कर दिया जाएगा। 30 मिनट के बाद पासवर्ड अपने आप अनब्लॉक हो जाएगा।
            </p></td>
        </tr>
		<tr>
            <td class="fqcq">साइट्रेन पोर्टल पर पंजीकरण कैसे करें?</td>
            <td class="fqc"><p align="justify">
           आप “नया ऍकाउन्ट् बनाएं" लिंक पर क्लिक करके अपना पंजीकरण करा सकते हैं। उपयोगकर्ता को सभी अनिवार्य फ़ील्ड भरने होंगे। फॉर्म भरने के बाद, सत्यापन के लिए उपयोगकर्ता की पंजीकृत ईमेल आईडी पर एक सिस्टम जनरेटेड ईमेल प्राप्त होगा। ईमेल के सफल सत्यापन पर, खाता सक्रिय हो जाएगा।
            </p></td>
        </tr>
		<tr>
            <td class="fqcq">ऑफलाइन रजिस्ट्रेशन कैसे करें?</td>
            <td class="fqc"><p align="justify">
           ऑफ़लाइन पंजीकरण के लिए कृपया ऑफ़लाइन पंजीकरण पृष्ठ पर जाएँ।
            </p></td>
        </tr>
		<tr>
            <td class="fqcq">ऑनलाइन पंजीकरण के लिए अनुमत डोमेन क्या हैं?</td>
            <td class="fqc"><p align="justify">
           अनुमत ईमेल डोमेन .nic.in / .gov.in / upcyberpolice.in / police.rajasthan.in हैं। यदि आपको किसी अन्य विशिष्ट ईमेल डोमेन की आवश्यकता है तो कृपया nctc@ncrb.gov.in पर CyTrain व्यवस्थापक से जुड़ें।
            </p></td>
        </tr>
		<tr>
            <td class="fqcq">गैर सरकारी ईमेल डोमेन के साथ पंजीकरण कैसे करें?</td>
            <td class="fqc"><p align="justify">
           गैर सरकारी ईमेल आईडी से पंजीकरण करने के लिए कृपया होम पेज में ऑफलाइन पंजीकरण लिंक पर क्लिक करें।
            </p></td>
        </tr>
		<tr>
            <td class="fqcq">CyTrain पर कौन से पाठ्यक्रम उपलब्ध हैं?</td>
            <td class="fqc"><p align="justify">
           CyTrain पोर्टल पर उपलब्ध पाठ्यक्रम निम्नानुसार 6 ट्रैक में विभाजित हैं
		   <ol>
                    <li><b>रेस्पॉन्डर ट्रैक:</b> ड्यूटी अधिकारियों और प्रथम रेस्पॉन्डर के लिए।</li>
                    <li><b>फोरेंसिक ट्रैक:</b> साइबर फोरेंसिक विशेषज्ञ के लिए।</li>
                <li><b>इन्वेस्टिगेशन् ट्रैक:</b> इन्वेस्टिगेशन् अधिकारियों के लिए।</li>
            <li><b>इंटेलिजेंस ट्रैक: </b>इंटेलिजेंस विभाग में कार्यरत अधिकारियों के लिए।</li>
            <li><b>प्रबंधन ट्रैक: </b>वरिष्ठ पुलिस अधिकारी के लिए।</li>
			<li><b>न्यायपालिका / अभियोजन ट्रैक:</b> न्यायपालिका और अभियोजन अधिकारियों के लिए।</li>
			</ol>
            </p>
			<p align="justify">  उपरोक्त प्रत्येक ट्रैक में तीन पाठ्यक्रम हैं जैसे बेसिक स्तर, इंटरमीडिएट स्तर और एडवांस स्तर।
            </p></td>
        </tr>
		<tr>
            <td class="fqcq">पाठ्यक्रमों की नामांकन प्रक्रिया क्या है?</td>
            <td class="fqc"><p align="justify">
           CyTrain पोर्टल पर पंजीकृत उपयोगकर्ता डिफ़ॉल्ट रूप से उपयोगकर्ता श्रेणी के अनुसार बेसिक स्तर के पाठ्यक्रमों में नामांकन प्राप्त करता है। उदाहरण के लिए, "राज्य / केंद्रशासित प्रदेश" पुलिस और "सीपीओ / सीएपीएफ" के उपयोगकर्ता को रिस्पॉन्डर ट्रैक, फोरेंसिक ट्रैक, इंटेलिजेंस ट्रैक और इन्वेस्टिगेशन ट्रैक के बेसिक पाठ्यक्रमों में डिफ़ॉल्ट रूप से नामांकन मिलता है।
इसी प्रकार न्यायपालिका/अभियोजन श्रेणी के उपयोगकर्ता डिफ़ॉल्ट रूप से "न्यायपालिका/अभियोजन ट्रैक" का नामांकन प्राप्त करते हैं। एसपी और उससे ऊपर के रैंक के पुलिस अधिकारी को मैनेजमेंट ट्रैक के बेसिक कोर्स में डिफ़ॉल्ट रूप से नामांकन मिल जाता है।

            </p></td>
        </tr>
		<tr>
            <td class="fqcq">इंटरमीडिएट और एडवांस पाठ्यक्रमों में नामांकन के लिए पात्रता मानदंड क्या हैं?</td>
            <td class="fqc"><p align="justify">
           उपयोगकर्ता को उस ट्रैक के इंटरमीडिएट पाठ्यक्रम में नामांकन के लिए पात्र बनने के लिए प्रत्येक ट्रैक के बेसिक स्तर के पाठ्यक्रमों को सफलतापूर्वक पूरा करने की आवश्यकता है।
इसी प्रकार, इंटरमीडिएट स्तर के सफलतापूर्वक पूरा करने के बाद उपयोगकर्ता एडवांस स्तर के पाठ्यक्रमों में नामांकन के लिए पात्र होंगे।

            </p></td>
        </tr>
			
		
		<tr>
            <td class="fqcq">पाठ्यक्रमों की अवधि क्या है?</td>
            <td class="fqc"><p align="justify"> प्रत्येक पाठ्यक्रम के शुरुआती पृष्ठ पर घंटों में लगभग अवधि का उल्लेख किया गया है, हालांकि साइट्रेन पोर्टल पर सभी पाठ्यक्रम स्वयं रखे गए हैं, जिसका अर्थ है कि उपयोगकर्ता अपनी सुविधा के अनुसार पाठ्यक्रम ले सकते हैं। लेकिन यह सलाह दी जाती है कि उपयोगकर्ता उस कोर्स में दाखिला लेने के बाद 6 महीने के भीतर एक कोर्स पूरा कर लें।</p>
                                    </td>
        </tr> 
       
        <tr>
            <td class="fqcq">प्रमाण पत्र कैसे प्राप्त करें?</td>
            <td class="fqc"><p align="justify">उपयोगकर्ता को प्रत्येक पाठ्यक्रम के अंत में एक ऑनलाइन परीक्षा में उपस्थित होना होगा। सफलतापूर्वक परीक्षा उत्तीर्ण करने के बाद उपयोगकर्ता उस पाठ्यक्रम के पाठ्यक्रम पूर्णता प्रमाण पत्र को डाउनलोड करने के लिए पात्र होगा।</p></td>
        </tr>
        <tr>
            <td class="fqcq">CyTrain पोर्टल पर प्रमाणपत्र कितने प्रकार के होते हैं?</td>
            <td class="fqc"><p align="justify">
            CyTrain पोर्टल पर मुख्य रूप से दो प्रकार के प्रमाण पत्र जारी किए गए हैं:
            <ol>
                    <li><b>I4C स्पेशलिस्ट प्रमाणपत्र: </b> यह एक ट्रैक के सभी तीन पाठ्यक्रमों को पूरा करने के बाद जारी किया जाता है, जैसे यदि कोई उपयोगकर्ता जांच ट्रैक का बेसिक, इंटरमीडिएट और एडवांस पाठ्यक्रम पूरा करता है तो उपयोगकर्ता को “I4C स्पेशलिस्ट इन्वेस्टीगेशन ट्रैक” प्रमाण पत्र प्राप्त होगा।</li>
                    <li><b>I4C एक्सपर्ट प्रमाणपत्र: </b> यह सभी चार ट्रैक यानी रिस्पॉन्डर ट्रैक, फोरेंसिक ट्रैक, इन्वेस्टिगेशन् और इंटेलिजेंस ट्रैक के सभी पाठ्यक्रमों को पूरा करने के बाद जारी किया जाता है।</li>
			</ol></p>
<p align="justify">हालांकि प्रत्येक कोर्स को पूरा करने के बाद यूजर को <b>कोर्स कंप्लीशन सर्टिफिकेट</b> मिलेगा।</p>


</td>
        </tr>
        <tr>
            <td class="fqcq">CyTrain पोर्टल के माध्यम से जारी प्रमाण पत्र के क्या लाभ हैं?</td>
            <td class="fqc"><p align="justify">
           CyTrain भारत सरकार के गृह मंत्रालय (MHA) के I4C के तहत राष्ट्रीय साइबर अपराध प्रशिक्षण केंद्र का एक मैसिव ऑपेन ऑनलाइन पाठ्यक्रम (MOOCs) मंच है। यह कानून प्रवर्तन एजेंसियों को साइबर अपराध जांच पर ऑनलाइन प्रशिक्षण प्रदान करने के लिए भारत सरकार द्वारा अपनी तरह की पहली पहल है। अधिकांश राज्यों ने अपने राज्य में नए भर्ती हुए प्रशिक्षु पुलिस अधिकारियों के लिए CyTrain पोर्टल पर पाठ्यक्रम लेना अनिवार्य कर दिया है। पुलिस कार्यालयों के लिए साइबर पुलिस स्टेशन, सीआईडी, साइबर फोरेंसिक लैब आदि में पोस्टिंग प्राप्त करने के लिए पाठ्यक्रम पूरा होने का प्रमाण पत्र अनिवार्य है।
            </p></td>
        </tr>
    </tbody></table>





<?php
}
echo $OUTPUT->footer();
?>
<style>
.fqcq {
    border: 1px solid #000000;
    text-align: left;
    padding: 8px;
    background-color: #ffffff;
    width: 30%;
}
.fqc {
    border: 1px solid #000000;
    text-align: left;
    padding: 8px;
    background-color: #ffffff;
    width: 70%;
}
 .fqchedq{
	border: 1px solid #000000;
    text-align: center;
    padding: 8px;
    background-color: #ffffff;
    width: 30%;
	font-size: 1.2rem;
	}
	.fqched{
	border: 1px solid #000000;
    text-align: center;
    padding: 8px;
    background-color: #ffffff;
    width: 70%;
font-size: 1.2rem;
	}
	ol{
		
		padding-left: 15px;
	}
</style>