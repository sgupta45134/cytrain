<?php
defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Multichannel OTP';
$string['otp'] = 'One Time Password';
$string['verifyotp'] = 'Verify OTP';
$string['resendotp'] = 'Resend OTP';
$string['otpchannel'] = 'OTP Channel';
$string['otpverified'] = 'OTP verified successfully! You can now access Moodle.';
$string['otpinvalid'] = 'Invalid or expired OTP. Please try again.';
$string['otprequired'] = 'Two-factor authentication is required. Please verify your OTP.';
$string['otpsent'] = 'OTP has been sent to your email and phone number.';
$string['otpresent'] = 'A new OTP has been sent to your email and phone number.';
$string['otpnotreceived'] = 'Didn\'t receive OTP?';
$string['manageotp'] = 'Manage OTP';
$string['otpmessage'] = 'Your Moodle OTP is: {$a->otp}. This OTP will expire in 5 minutes.';
$string['otpemailsubject'] = 'Your Moodle One-Time Password (OTP)';
$string['securityverification'] = 'Security Verification Required: Please enter the OTP sent to your email and phone';
$string['attemptsremaining'] = 'Attempts remaining: {$a}';
$string['otpattemptsexceeded'] = 'Maximum verification attempts exceeded. Please request a new OTP.';

// Settings
$string['smsapiurl'] = 'SMS API URL';
$string['smsapiurl_desc'] = 'The URL of your SMS gateway API endpoint. Example: https://api.smsprovider.com/send';
$string['smsapikey'] = 'SMS API Key';
$string['smsapikey_desc'] = 'Your SMS gateway API key for authentication.';
$string['otpexpiry'] = 'OTP Expiry (seconds)';
$string['otpexpiry_desc'] = 'Number of seconds before OTP expires. Default is 300 seconds (5 minutes).';
$string['enablesms'] = 'Enable SMS OTP';
$string['enablesms_desc'] = 'Send OTP via SMS to user\'s phone number.';
$string['enableemail'] = 'Enable Email OTP';
$string['enableemail_desc'] = 'Send OTP via email to user\'s email address.';
$string['cancelconfirm'] = 'Do you really want to cancel?';
