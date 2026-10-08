<?php
// Simple AJAX endpoint to return the current CAPTCHA code stored in session.
// It bootstraps Moodle so $SESSION is available and includes the plugin lib
// to ensure helper functions are available.

require_once(__DIR__ . '/../../../config.php');
require_once(__DIR__ . '/lib.php');

defined('MOODLE_INTERNAL') || die();

global $SESSION;
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

$SESSION->local_captcha_code = generate_captcha_code();

echo $SESSION->local_captcha_code;
exit;
