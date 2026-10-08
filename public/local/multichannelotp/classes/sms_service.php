<?php
namespace local_multichannelotp;

defined('MOODLE_INTERNAL') || die();

class sms_service {

    public static function send($mobile, $message) {
        global $CFG;
        
        // Get SMS configuration
        $apikey = get_config('local_multichannelotp', 'smsapikey');
        $apiurl = get_config('local_multichannelotp', 'smsapiurl');
        
        // Skip if SMS API not configured
        if (empty($apiurl)) {
            debugging('SMS API URL not configured', DEBUG_DEVELOPER);
            return false;
        }
        
        if (empty($mobile)) {
            return false;
        }
        
        // Format mobile number (remove country code if present, add 91 for India)
        $mobile = preg_replace('/[^0-9]/', '', $mobile);
        if (strlen($mobile) == 10) {
            $mobile = '91' . $mobile;
        }
        
        $payload = [
            'mobile' => $mobile,
            'message' => $message,
            'apikey' => $apikey
        ];
        
        try {
            $ch = curl_init($apiurl);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            
            $response = curl_exec($ch);
            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            return $httpcode == 200;
        } catch (\Exception $e) {
            debugging('SMS sending failed: ' . $e->getMessage(), DEBUG_DEVELOPER);
            return false;
        }
    }
}