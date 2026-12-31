<?php
defined('MOODLE_INTERNAL') || die();

/**
 * Hook called after require_login().
 * Forces user to OTP verification page if OTP is pending.
 */
function local_multichannelotp_after_require_login11() {
    global $USER, $SESSION, $CFG, $PAGE;
    
    // Skip for guest users
    if (isguestuser($USER)) {
        return;
    }
    
    // Skip if user is not really logged in
    if (!isloggedin()) {
        return;
    }
    
    // Check if OTP verification is pending
    if (!empty($SESSION->otp_pending) && empty($SESSION->otp_verified)) {
        
        // If password was just changed, redirect to OTP verification immediately
        if (!empty($SESSION->otp_password_just_changed)) {
            unset($SESSION->otp_password_just_changed);
            redirect(new moodle_url('/local/multichannelotp/verify.php'), 
                    get_string('otprequired', 'local_multichannelotp'));
        }
        
        // Allow access to OTP-related pages and forced password change pages
        $allowed_pages = [
            '/local/multichannelotp/verify.php',
            '/local/multichannelotp/resend.php',
            '/login/logout.php',
            '/user/edit.php',  // User profile page (may contain password change)
        ];
        
        $current_page = $PAGE->url->out_as_local_url(false);
        
        // Check if current page is in allowed list
        $is_allowed = false;
        foreach ($allowed_pages as $allowed) {
            if (strpos($current_page, $allowed) !== false) {
                $is_allowed = true;
                break;
            }
        }
        
        // If not allowed, force redirect to verify page
        if (!$is_allowed) {
            redirect(new moodle_url('/local/multichannelotp/verify.php'), 
                    get_string('otprequired', 'local_multichannelotp'));
        }
    }
}

/**
 * Hook called when extending navigation.
 */
function local_multichannelotp_extend_navigation(global_navigation $navigation) {
    // Not used for login
}