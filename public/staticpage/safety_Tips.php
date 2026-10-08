<?php
 require_once('../config.php');
$PAGE->set_url('/staticpage/usermenual.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('report');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('Online Safety Tips');
$PAGE->set_heading('Online Safety Tips');
$PAGE->navbar->add('Online Safety Tips');
//$PAGE->set_heading('How To USE NCTC Portal');
global $CFG,$DB;

echo $OUTPUT->header();

echo'<p class="head" style="text-align: center;font-size: 22px;font-weight: 600;color: #07294a;">Online Safety Tips</p><div style="text-align:right"><a class="btn btn-secondary" href="r0.php">< Back</a></div>';
?>
<h3 class="pagetitle"><i class="fa fa-hand-o-right"></i> Cyber awareness and hygiene for parents</h3>
<p></p>
<p align="justify">Internet has become one of the integral part of our daily life. It has transformed the way we communicate, make friends, share updates, play games, and shop. They are impacting most aspects of our day-to-day life.</p>
<p align="justify">Cyberspace connects us virtually with crores of online users from across the globe. With increasing use of cyberspace, cybercrimes especially against women and children such as cyber stalking, cyber bullying, cyber harassment, child pornography, rape
    content, etc. are also increasing rapidly. To stay safe in the online world, it is important to follow some cyber safe practices which may help in making our online experience is pleasant and productive.</p>
<p align="justify"><b>Cyber awareness and hygiene for parents</b></p>
<p align="justify"><b>Talk to your children&nbsp;</b>about the potential online threats such as grooming, bullying, and stalking, keep track of their online activities. Set clear guidelines for internet and online games usage.</p>
<p align="justify"><b>Notice indicators of change in behaviour:</b>&nbsp;If your child begins to spend more time online and starts being defensive or secretive about their online activities, it may be an indicator of cyber grooming. Talk to your child about spending less
    time online or engage your child in other activities.</p>
<p align="justify"><b>Protect your child from Cyber Grooming:</b>&nbsp;Grooming is a practice where someone builds an emotional bond with a child through social media or chat window with an objective of gaining their trust for sexual exploitation.</p>
<p align="justify">Children may remove privacy settings on social media to make more friends. Parents should discuss with them responsible use of social media. Also, they should educate and help them in selecting strong privacy settings.</p>
<p align="justify"><b>Never click suspicious links or attachments:</b>&nbsp;Never click on links or files received in e-mail, text message or social media from an unknown person. This may be an attempt to infect your computer with a malware.</p>
<p align="justify"><b>Cover your webcams:</b>&nbsp;A web camera (default in laptops) if hacked/compromised can be leveraged as a medium to observe/watch and record your day to day activities. It is a recommended to cover your webcam when not in use.</p>
<p align="justify"><b>Install anti-virus software’s with parental control</b>&nbsp;functionality or parental control software’s on the devices that children use and review the privacy settings of social media sites used by them.</p>
<p align="justify"><b>Keep software updated:&nbsp;</b>Keep your software and Operating system up-to-date. Hackers target software vulnerabilities to access your private information and putting you at risk, so make sure you have updated all your software with the latest
    security patches. Never install software, games, music and apps from unknown sources.</p>
<p align="justify"><b>Set Secure browser settings:&nbsp;</b>Always choose updated version of the browser and install safe browsing tools to protect yourself from hackers and malware.</p><br>
<p></p>

<h3 class="pagetitle"><i class="fa fa-hand-o-right"></i> Cyber awareness and hygiene for teens and young adults</h3>
<p></p>
<p align="justify"><b>Secure your online presence just like you secure yourself:</b>&nbsp;If we have not selected the right settings on our social media accounts, then photos and videos posted by us can be viewed, downloaded and then used by others without our knowledge.</p>
<p
    align="justify">Select the right privacy settings and content sharing filters on social media so that you are sharing your information, photos and videos only with your trusted ones.</p>
    <p align="justify">Be selective about accepting friend request of strangers on social media</p>
    <p align="justify">Learn how to block someone who is making you uncomfortable</p>
    <p align="justify">Learn how to remove someone from your friends list</p>
    <p align="justify">Remember to logout from social media websites after use</p>
    <p align="justify">Secure your phone with password</p>
    <p align="justify">If you notice your fake account has been created, you can immediately inform social media service provider so that the account can be blocked</p>
    <p align="justify"><b>Be mindful of your appearance on video chat &amp; video calls</b></p>
    <p align="justify">Your video chats on social media sites can be recorded by the person on the other side</p>
    <p align="justify">There have been instances where video chats which were supposed to be private in nature have been recorded and shared on social media groups and websites</p>
    <p align="justify">Be careful while accepting chat requests from strangers</p>
    <p align="justify"><b>Do not use Smartphone for taking sensitive personal photographs and videos</b></p>
    <p align="justify">Do not use Smartphone to take sensitive personal photographs and videos. Most of the smartphones are connected to internet and cloud storage. If a picture or video has been clicked by using Smartphone connected with the cloud, it may get saved automatically
        into the cloud. Even if users delete their photos or videos from their phone, the same photo or video can be recovered from the cloud account or any other device/ PC connected to the cloud using same account.</p>
    <p align="justify">If someone known has taken such photograph of yours using Smartphone, then take it seriously and make sure to get it deleted from their Smartphone, the cloud and any other device connected using the same account.</p>
    <p align="justify"><b>Protect yourself from Cyber stalking:</b>&nbsp;Cyber stalkers show advances on a person repeatedly despite clear indication of disinterest by such person. They use internet, email, social media or any other form of electronic communication for
        stalking</p>
    <p align="justify">Disable location services for social media sites, mobile devices etc.</p>
    <p align="justify">Refrain from sharing your personal information like Phone number, e-mail address, photographs with unknown persons</p>
    <p align="justify">Consult your relatives and friends, if you think you are a victim of Cyber stalking</p>
    <p align="justify"><b>Beware of fake social media accounts! Not all the accounts are real and not all information provided on accounts are true</b></p>
    <p align="justify">Be cautious while accepting friend requests from strangers.</p>
    <p align="justify"><b>Be Cautious with Sensitive Browsing</b></p>
    <p align="justify">You should browse shopping or banking websites or apps only on a device that belongs to you or on a network that you trust. Avoid using a friend’s phone, a public computer, or a cafe’s free Wi-Fi for sensitive browsing as your data can be stolen or
        copied.</p>
    <p align="justify"><b>The deleted data on your communication devices can be recovered</b></p>
    <p align="justify"><b>Be careful while you give your mobile devices, PC’s for servicing/repairing/selling:</b>&nbsp;Personal commuters and mobile devices consists private information’s which needs to be erased before sending it for repairing, servicing or selling.</p>
    <p
        align="justify"><b>Protect your communication devices:</b>&nbsp;Prevent others from accessing your devices by providing password, PIN, Pattern or biometric information. Always install applications to your mobile phones, computers, etc. from a trusted source only
        e.g. Play store, App store or from official company websites</p>
        <p align="justify"><b>Report if you find content related to of Child Pornography (CP)/Child Sexual Abuse Material (CSAM) or sexually explicit material</b></p>
        <p align="justify">If you find any content related to of Child Pornography (CP)/ Child Sexual Abuse Material (CSAM) or sexually explicit material such as Rape/ Gang Rape (CP/RGR) content, you should report it to the concerned social media website</p>
        <p align="justify">If anybody of your acquaintance shares Child Pornography (CP)/ Child Sexual Abuse Material (CSAM) or sexually explicit material with you, it is your duty as a responsible digital citizen to inform the concerned person that publication, collection
            and distribution of Child Pornography (CP)/ Child Sexual Abuse Material (CSAM) or sexually explicit material is illegal and he should refrain from doing such activities.</p>
        <p align="justify">You can also report it on Cyber Crime Reporting Portal&nbsp;<a target="_ " href="https://cybercrime.gov.in/cybercitizen/www.cybercrime.gov.in">(www.cybercrime.gov.in)</a></p>
        <p></p>
		
		<h3 class="pagetitle"><i class="fa fa-hand-o-right"></i> Cyber awareness and hygiene for organizations</h3>
		
		<p></p>
		<p align="justify"><b>How to deal with Child Pornography (CP)/ Child Sexual Abuse Material (CSAM) or sexually explicit material in workplace?</b></p>
		<p align="justify">All organisations should have clear and strong HR policies on how to deal with content on Child Pornography (CP)/ Child Sexual Abuse Material (CSAM) or sexually explicit material</p>
		<p align="justify">Organisations should have clear rules for use of electronic devices provided by the organisation</p>
		<p align="justify">If any employee is found possessing obscene or indecent content, proper investigation and action should be taken against them</p>
		<p align="justify">The organisation should report any incidence of sharing and storage of obscene content within the organisation to the police. The copy of the content should be saved as an evidence with restricted access</p>
		<p align="justify">All other copies of the content should be deleted</p>
		<p align="justify">They can also report through Cyber Crime Reporting Portal&nbsp;<a target="_ " href="https://cybercrime.gov.in/cybercitizen/www.cybercrime.gov.in">(www.cybercrime.gov.in)</a>.</p>
		<p align="justify"><b>Publication, Collection and Distribution of Child Pornography (CP)/Child Sexual Abuse Material (CSAM) or sexually explicit material is illegal</b></p>
		<p align="justify">Under Section 67 and 67A of Information Technology Act, 2000 makes publication and distribution of any material containing sexually explicit act or conduct in electronic form a punishable offence</p>
		<p align="justify">Section 67B of IT Act, criminalizes browsing, downloading, creation, publication and distribution of child pornography</p>
		<p></p><br>
		<p></p>
<?php
echo $OUTPUT->footer();