<?php

// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * OTP (One-Time Password) library functions for email verification during signup.
 *
 * @package    core
 * @subpackage auth
 * @copyright  2025 Moodle
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// OTP validity period in seconds (10 minutes)
define('OTP_VALIDITY_PERIOD', 600);
// OTP length (6 digits)
define('OTP_LENGTH', 6);

/**
 * Generate a random OTP code.
 *
 * @return string A 6-digit OTP code
 */
function generate_otp() {
    return str_pad(random_int(0, 999999), OTP_LENGTH, '0', STR_PAD_LEFT);
}

/**
 * Send OTP to user's email during signup.
 *
 * @param string $email The email address to send OTP to
 * @return array Array with keys: success (bool), message (string), otp (string)
 */
function send_signup_otp($email) {
    global $DB, $CFG;
    
    // Clean up old OTP records for this email
    $DB->delete_records('signup_otp', array('email' => $email));
    
    // Generate new OTP
    $otp = generate_otp();
    $hash = hash('sha256', $otp);
    $time = time();
    
    // Store OTP in database
    $record = new stdClass();
    $record->email = $email;
    $record->otp_hash = $hash;
    $record->timecreated = $time;
    
    try {
        $DB->insert_record('signup_otp', $record);
    } catch (Exception $e) {
        return array(
            'success' => false,
            'message' => get_string('otpsenderfailed', 'auth'),
            'otp' => ''
        );
    }
    
    // Send email with OTP
    $subject = get_string('emailotpsubject', 'auth');
    $body = get_string('emailotpbody', 'auth', array('otp' => $otp, 'validity' => OTP_VALIDITY_PERIOD / 60));
    
    // Create a simple user object for email sending
    $user = new stdClass();
    $user->id = -1;
    $user->email = $email;
    $user->firstname = 'User';
    $user->lastname = '';
    $user->firstnamephonetic = '';
    $user->lastnamephonetic = '';
    $user->middlename = '';
    $user->alternatename = '';
    $sender = clone $user;
    $sender->email = 'support@cytrain.com';
    $sender->firstname = 'Cytrain Support';
    
    // Send the email
    $messagehtml = nl2br($body);
    $success = email_to_user($user, $sender, $subject, $body, $messagehtml);
    
    if ($success) {
        return array(
            'success' => $otp,
            'message' => get_string('otpsent', 'auth', $email),
            'otp' => $otp
        );
    } else {
         $logdata = [
        'email' => $email,
        'subject' => $subject,
        'ip' => getremoteaddr(),
        'time' => time()
    ];
         error_log('[OTP EMAIL FAILED] ' . json_encode($logdata));
        return array(
            'success' => false,
            'message' => get_string('otpsenderfailed', 'auth'),
            'otp' => ''
        );
    }
}

/**
 * Verify the OTP code provided by user.
 *
 * @param string $email The email address
 * @param string $otp The OTP code submitted by user
 * @return array Array with keys: success (bool), message (string)
 */
function verify_signup_otp($email, $otp) {
    global $DB;
    
    // Validate OTP format
    if (empty($otp) || !preg_match('/^\d{6}$/', $otp)) {
        return array(
            'success' => false,
            'message' => get_string('invalidotpformat', 'auth')
        );
    }
    
    // Get the OTP record from database
    $record = $DB->get_record('signup_otp', array('email' => $email));
    
    if (!$record) {
        return array(
            'success' => false,
            'message' => get_string('otpnotfound', 'auth')
        );
    }
    
    // Check if OTP has expired
    if (time() - $record->timecreated > OTP_VALIDITY_PERIOD) {
        $DB->delete_records('signup_otp', array('email' => $email));
        return array(
            'success' => false,
            'message' => get_string('otpexpired', 'auth')
        );
    }
    
    // Verify OTP hash
    $hash = hash('sha256', $otp);
    if ($hash !== $record->otp_hash) {
        return array(
            'success' => false,
            'message' => get_string('incorrectotp', 'auth')
        );
    }
    
    // OTP is valid, delete the record
    $DB->delete_records('signup_otp', array('email' => $email));
    
    return array(
        'success' => true,
        'message' => get_string('otpverified', 'auth')
    );
}

/**
 * Check if OTP verification is enabled globally.
 *
 * @return bool True if OTP verification is enabled
 */
function is_signup_otp_enabled() {
    global $CFG;
    return isset($CFG->signup_otp_enabled) && $CFG->signup_otp_enabled;
}

?>
