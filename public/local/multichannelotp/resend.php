<?php
require('../../config.php');
require_once($CFG->dirroot . '/local/multichannelotp/classes/otp_manager.php');
require_once($CFG->dirroot . '/local/multichannelotp/classes/sms_service.php');

require_login();

if (isguestuser($USER)) {
    redirect($CFG->wwwroot . '/login/index.php');
}

// Ensure OTP is pending (security check)
if (empty($SESSION->otp_pending)) {
    redirect(new moodle_url('/local/multichannelotp/verify.php'));
}

$userid = $USER->id;

$url = new moodle_url('/local/multichannelotp/resend.php');
$PAGE->set_url($url);
$PAGE->set_context(context_system::instance());
$PAGE->set_title(get_string('resendotp', 'local_multichannelotp'));

echo $OUTPUT->header();

// Delete old OTP and generate new one
\local_multichannelotp\otp_manager::delete($userid);
$otp = \local_multichannelotp\otp_manager::generate($userid);
$message = get_string('otpmessage', 'local_multichannelotp', ['otp' => $otp]);

// Send via Email
$enableemail = get_config('local_multichannelotp', 'enableemail');
if (!empty($enableemail)) {
    $subject = get_string('otpemailsubject', 'local_multichannelotp');
    $messagehtml = html_writer::div($message);
    email_to_user(
        $USER,
        core_user::get_support_user(),
        $subject,
        $message,
        $messagehtml
    );
}

// Send via SMS if phone number exists and SMS is enabled
$enablesms = get_config('local_multichannelotp', 'enablesms');
if (!empty($enablesms) && !empty($USER->phone1)) {
    \local_multichannelotp\sms_service::send($USER->phone1, $message);
}

echo html_writer::div(get_string('otpresent', 'local_multichannelotp'), 'alert alert-success');
echo html_writer::tag('a', get_string('verifyotp', 'local_multichannelotp'), [
    'href' => new moodle_url('/local/multichannelotp/verify.php'),
    'class' => 'btn btn-primary'
]);

echo $OUTPUT->footer();
