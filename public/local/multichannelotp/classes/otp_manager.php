<?php
namespace local_multichannelotp;

defined('MOODLE_INTERNAL') || die();

class otp_manager {

    // Maximum attempts before locking the OTP
    const MAX_ATTEMPTS = 5;

    /**
     * Generate and store OTP for a user
     * 
     * @param int $userid User ID
     * @return string The generated OTP (6 digits)
     */
    public static function generate($userid) {
        global $DB;

        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Hash the OTP for secure storage
        $hashedotp = password_hash($otp, PASSWORD_DEFAULT);

        $record = new \stdClass();
        $record->userid = $userid;
        $record->otp = $hashedotp;
        $record->attempts = 0;
        $record->expiresat = time() + get_config('local_multichannelotp', 'otpexpiry');
        $record->timecreated = time();

        // Delete any previous OTP records for this user
        $DB->delete_records('local_multichannelotp', ['userid' => $userid]);
        
        // Insert the new OTP record
        $DB->insert_record('local_multichannelotp', $record);

        return $otp;
    }

    /**
     * Verify OTP entered by the user
     * 
     * @param int $userid User ID
     * @param string $enteredotp The OTP entered by user
     * @return bool True if OTP is valid, false otherwise
     */
    public static function verify($userid, $enteredotp) {
        global $DB;

        $record = $DB->get_record('local_multichannelotp', ['userid' => $userid]);

        // Check if record exists
        if (!$record) {
            return false;
        }

        // Check if OTP has expired
        if (time() > $record->expiresat) {
            $DB->delete_records('local_multichannelotp', ['userid' => $userid]);
            return false;
        }

        // Check if maximum attempts exceeded
        if ($record->attempts >= self::MAX_ATTEMPTS) {
            $DB->delete_records('local_multichannelotp', ['userid' => $userid]);
            return false;
        }

        // Sanitize input
        $enteredotp = trim($enteredotp);

        // Verify the OTP using password_verify
        if (!password_verify($enteredotp, $record->otp)) {
            $record->attempts++;
            $DB->update_record('local_multichannelotp', $record);
            return false;
        }

        // OTP is valid - delete the record
        $DB->delete_records('local_multichannelotp', ['userid' => $userid]);
        return true;
    }

    /**
     * Get remaining OTP attempts for a user
     * 
     * @param int $userid User ID
     * @return int Number of remaining attempts
     */
    public static function get_remaining_attempts($userid) {
        global $DB;

        $record = $DB->get_record('local_multichannelotp', ['userid' => $userid]);

        if (!$record) {
            return self::MAX_ATTEMPTS;
        }

        return max(0, self::MAX_ATTEMPTS - $record->attempts);
    }

    /**
     * Check if OTP is still valid (not expired)
     * 
     * @param int $userid User ID
     * @return bool True if OTP exists and is not expired
     */
    public static function is_valid($userid) {
        global $DB;

        $record = $DB->get_record('local_multichannelotp', ['userid' => $userid]);

        if (!$record) {
            return false;
        }

        return time() <= $record->expiresat;
    }

    /**
     * Delete OTP record for a user
     * 
     * @param int $userid User ID
     * @return bool
     */
    public static function delete($userid) {
        global $DB;
        return $DB->delete_records('local_multichannelotp', ['userid' => $userid]);
    }
}
