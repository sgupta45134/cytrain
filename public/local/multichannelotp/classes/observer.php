<?php
namespace local_multichannelotp;

defined('MOODLE_INTERNAL') || die();

class observer {
    public static function user_loggedin($event) {
        global $USER, $SESSION, $CFG, $DB;
        
        // Skip if guest or already verified OTP
        if (isguestuser($USER)) {
            return;
        }
        
        if (!empty($SESSION->otp_verified)) {
            return;
        }
        
        // Check if any OTP channel is enabled
        $enablesms = get_config('local_multichannelotp', 'enablesms');
        $enableemail = get_config('local_multichannelotp', 'enableemail');
        
        if (empty($enablesms) && empty($enableemail)) {
            // No channels enabled, skip OTP requirement
            return;
        }
        
        // Mark OTP as pending (prevents user access until verified)
        $SESSION->otp_pending = true;
        
        // Generate new OTP
        $otp = \local_multichannelotp\otp_manager::generate($USER->id);
        $message = get_string('otpmessage', 'local_multichannelotp', ['otp' => $otp]);
        
        // Send via Email if enabled
        if (!empty($enableemail)) {
            self::send_otp_email($USER, $message);
        }
        
        // Send via SMS if enabled and phone number exists
        if (!empty($enablesms) && !empty($USER->phone1)) {
            \local_multichannelotp\sms_service::send($USER->phone1, $message);
        }
        
        // Redirect to OTP verification
        redirect(new \moodle_url('/local/multichannelotp/verify.php'));
    }
    
    /**
     * Handler for user password update events.
     * Ensures OTP verification is still required after password change.
     */
    public static function user_password_updated($event) {
        global $USER, $SESSION, $CFG;
        
        // Skip if guest user
        if (isguestuser($USER)) {
            return;
        }
        
        // If OTP is already verified, don't require it again
        if (!empty($SESSION->otp_verified)) {
            return;
        }
        
        // Check if any OTP channel is enabled
        $enablesms = get_config('local_multichannelotp', 'enablesms');
        $enableemail = get_config('local_multichannelotp', 'enableemail');
        
        if (empty($enablesms) && empty($enableemail)) {
            return;
        }
        
        // Mark OTP as pending - must verify after password change
        $SESSION->otp_pending = true;
        
        // Set flag to indicate password was just changed
        $SESSION->otp_password_just_changed = time();
        
        // Generate new OTP
        $otp = \local_multichannelotp\otp_manager::generate($USER->id);
        $message = get_string('otpmessage', 'local_multichannelotp', ['otp' => $otp]);
        
        // Send via Email if enabled
        if (!empty($enableemail)) {
            self::send_otp_email($USER, $message);
        }
        
        // Send via SMS if enabled and phone number exists
        if (!empty($enablesms) && !empty($USER->phone1)) {
            \local_multichannelotp\sms_service::send($USER->phone1, $message);
        }
    }
    
    private static function send_otp_email($user, $message) {
        $subject = get_string('otpemailsubject', 'local_multichannelotp');
        $messagehtml = \html_writer::div($message);
        
        email_to_user(
            $user,
            \core_user::get_support_user(),
            $subject,
            $message,
            $messagehtml
        );
    }
}
