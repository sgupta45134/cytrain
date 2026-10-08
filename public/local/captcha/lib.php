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
 * Library functions for local_captcha plugin.
 *
 * @package   local_captcha
 * @copyright 2025 Your Name
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Hook to extend the signup form.
 *
 * @param MoodleQuickForm $mform The form to extend.
 */


function local_captcha_extend_signup_form($mform) {
    global $PAGE;
    if (!get_config('local_captcha', 'enablesignup')) {
        return;
    }

    $mform->addElement(
        'static',
        'captcha_display',
        get_string('captchadisplay', 'local_captcha'),
        local_captcha_render_ajax_display()
    );

    $mform->addElement(
        'text',
        'captcha_input',
        get_string('captchainput', 'local_captcha')
    );

    $mform->setType('captcha_input', PARAM_TEXT);
    $mform->addRule(
        'captcha_input',
        get_string('missingcaptcha', 'local_captcha'),
        'required',
        null,
        'client'
    );
}

/**
 * Hook to validate the extended signup form.
 *
 * @param array $data The form data.
 * @return array Array of errors.
 */
function local_captcha_validate_extend_signup_form($data)
{
    $errors = [];
    if (!local_captcha_validate_value($data['captcha_input'] ?? '')) {
        $errors['captcha_input'] = get_string('incorrectcaptcha', 'local_captcha');
    }
    return $errors;
}


/**
 * Validate forgot password captcha
 */
function local_captcha_validate_extend_forgot_password_form(array $data) {
    $errors = [];
    if (!local_captcha_validate_value($data['captcha_input'] ?? '')) {
        $errors['captcha_input'] = get_string('incorrectcaptcha', 'local_captcha');
    }
    return $errors;
}

/**
 * Generate a random alphanumeric CAPTCHA code.
 *
 * @return string The CAPTCHA code.
 */
function generate_captcha_code()
{
    $length = 6; // Length of the CAPTCHA.
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $code = '';
    $max = strlen($characters) - 1;
    for ($i = 0; $i < $length; $i++) {
        $code .= $characters[random_int(0, $max)];
    }
    return $code;
}

/**
 * Validate a given CAPTCHA value against the expected one.
 *
 * @param string $input The user input to validate.
 * @return bool True if valid, false otherwise.
 */
function local_captcha_validate_value($input): bool {
    global $SESSION;
    $expected = $SESSION->local_captcha_code ?? '';
    unset($SESSION->local_captcha_code);
    return !empty($expected) && strtoupper(trim($input)) === strtoupper($expected);
}

function local_captcha_render_ajax_display(): string {
    return '<div style="display:inline-flex;align-items:center;gap:10px;">
        <div id="local_captcha_display"
            style="font-size:18px;font-weight:bold;letter-spacing:3px;
            user-select:none;background:#f0f0f0;padding:10px 20px;
            border-radius:5px;min-width:150px;text-align:center;">
            Loading...
        </div>
        <button type="button" id="captcha_reload_btn"
            style="cursor:pointer;padding:8px 12px;background:#0f6cbf;
            color:white;border:none;border-radius:5px;font-size:14px;">
            Reload
        </button>
    </div>';
}

