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
 * User sign-up form.
 *
 * @package    core
 * @subpackage auth
 * @copyright  1999 onwards Martin Dougiamas  http://dougiamas.com
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir.'/formslib.php');
require_once($CFG->dirroot.'/user/profile/lib.php');
require_once($CFG->dirroot . '/user/editlib.php');
require_once('lib.php');
require_once('otp_lib.php');

class login_signup_form extends moodleform implements renderable, templatable {
    function definition() {
        global $USER, $CFG;

        $mform = $this->_form;

        $mform->addElement('text', 'username', get_string('username'), 'maxlength="100" size="12" autocapitalize="none"');
        $mform->setType('username', PARAM_RAW);
        $mform->addRule('username', get_string('missingusername'), 'required', null, 'client');

        if (!empty($CFG->passwordpolicy)){
            $mform->addElement('static', 'passwordpolicyinfo', '', print_password_policy());
        }
        $mform->addElement('password', 'password', get_string('password'), [
            'size' => 12,
            'autocomplete' => 'off'
        ]);
        $mform->setType('password', core_user::get_property_type('password'));
        $mform->addRule('password', get_string('missingpassword'), 'required', null, 'client');

        $mform->addElement('text', 'email', get_string('email'), 'maxlength="100" size="25"');
        $mform->setType('email', core_user::get_property_type('email'));
        $mform->addRule('email', get_string('missingemail'), 'required', null, 'client');
        $mform->setForceLtr('email');

        $mform->addElement('text', 'email2', get_string('emailagain'), 'maxlength="100" size="25"');
        $mform->setType('email2', core_user::get_property_type('email'));
        $mform->addRule('email2', get_string('missingemail'), 'required', null, 'client');
        $mform->setForceLtr('email2');

        // Add OTP verification if enabled
        if (is_signup_otp_enabled()) {
            if (!isset($_SESSION['otp_sent'])) {

                $mform->addElement('html', '<div id="send_otp_wrapper">');

                $mform->addElement(
                    'button',
                    'send_otp_btn',
                    get_string('sendotp', 'auth'),
                    [
                        'id' => 'id_send_otp_btn',
                        'onclick' => 'sendOTP(); return false;'
                    ]
                );

                // ?? Loader
                $mform->addElement('html',
                    '<span id="otp_loader" style="display:none; margin-left:10px;">
                        <i class="fa fa-spinner fa-spin"></i> ' . get_string('sending', 'auth') . '
                    </span>'
                );

                $mform->addElement('html', '</div>');

                // OTP section
                $mform->addElement('html', '<div id="otp_section" style="display:none;">');

                $mform->addElement(
                    'text',
                    'otp_verification',
                    get_string('enterotp', 'auth'),
                    'maxlength="6" size="10" placeholder="000000"'
                );

                $mform->setType('otp_verification', PARAM_ALPHANUM);
                $mform->addRule('otp_verification', get_string('missingotp', 'auth'), 'required', null, 'client');
                $mform->addRule('otp_verification', get_string('invalidotpformat', 'auth'), 'regex', '/^\d{6}$/', 'client');
                $mform->addHelpButton('otp_verification', 'emailotp', 'auth');

                $mform->addElement(
                    'button',
                    'resend_otp_btn',
                    get_string('resendotp', 'auth'),
                    [
                        'id' => 'id_resend_otp_btn',
                        'onclick' => 'sendOTP(); return false;'
                    ]
                );

                $mform->addElement('html', '</div>');

            } else {

                $mform->addElement(
                    'text',
                    'otp_verification',
                    get_string('enterotp', 'auth'),
                    'maxlength="6" size="10" placeholder="000000"'
                );

                $mform->setType('otp_verification', PARAM_ALPHANUM);
                $mform->addRule('otp_verification', get_string('missingotp', 'auth'), 'required', null, 'client');
                $mform->addRule('otp_verification', get_string('invalidotpformat', 'auth'), 'regex', '/^\d{6}$/', 'client');
                $mform->addHelpButton('otp_verification', 'emailotp', 'auth');

                $mform->addElement(
                    'button',
                    'resend_otp_btn',
                    get_string('resendotp', 'auth'),
                    [
                        'id' => 'id_resend_otp_btn',
                        'onclick' => 'sendOTP(); return false;'
                    ]
                );
            }

        }

        // OTP message div
        if (is_signup_otp_enabled()) {
            $mform->addElement('html', '<div id="otp_message" style="display:none;" class="alert"></div>');
        }

        $namefields = useredit_get_required_name_fields();
        foreach ($namefields as $field) {
            $mform->addElement('text', $field, get_string($field), 'maxlength="100" size="30"');
            $mform->setType($field, core_user::get_property_type('firstname'));
            $stringid = 'missing' . $field;
            if (!get_string_manager()->string_exists($stringid, 'moodle')) {
                $stringid = 'required';
            }
            $mform->addRule($field, get_string($stringid), 'required', null, 'client');
        }

        $mform->addElement('text', 'city', get_string('city'), 'maxlength="120" size="20"');
        $mform->setType('city', core_user::get_property_type('city'));
        if (!empty($CFG->defaultcity)) {
            $mform->setDefault('city', $CFG->defaultcity);
        }

        $country = get_string_manager()->get_list_of_countries();
        $default_country[''] = get_string('selectacountry');
        $country = array_merge($default_country, $country);
        $mform->addElement('select', 'country', get_string('country'), $country);

        if( !empty($CFG->country) ){
            $mform->setDefault('country', $CFG->country);
        }else{
            $mform->setDefault('country', '');
        }

        profile_signup_fields($mform);

        if (signup_captcha_enabled()) {
            $mform->addElement('recaptcha', 'recaptcha_element', get_string('security_question', 'auth'));
            $mform->addHelpButton('recaptcha_element', 'recaptcha', 'auth');
            $mform->closeHeaderBefore('recaptcha_element');
        }

        // Hook for plugins to extend form definition.
        core_login_extend_signup_form($mform);

        // Add "Agree to sitepolicy" controls. By default it is a link to the policy text and a checkbox but
        // it can be implemented differently in custom sitepolicy handlers.
        $manager = new \core_privacy\local\sitepolicy\manager();
        $manager->signup_form($mform);

        // buttons
        $this->set_display_vertical();
        $this->add_action_buttons(true, get_string('createaccount'));

    }

    function definition_after_data(){
        $mform = $this->_form;
        $mform->applyFilter('username', 'trim');

        // Trim required name fields.
        foreach (useredit_get_required_name_fields() as $field) {
            $mform->applyFilter($field, 'trim');
        }
    }

    /**
     * Validate user supplied data on the signup form.
     *
     * @param array $data array of ("fieldname"=>value) of submitted data
     * @param array $files array of uploaded files "element_name"=>tmp_file_path
     * @return array of "element_name"=>"error_description" if there are errors,
     *         or an empty array if everything is OK (true allowed for backwards compatibility too).
     */
    public function validation($data, $files) {
        $data['password'] = core_login_decrypt_value(urldecode($data['password'] ?? ''));
        $data['profile_field_EIN'] = core_login_decrypt_value(urldecode($data['profile_field_EIN'] ?? ''));
        if ($data['password'] === false) {
            $this->_form->_submitValues['password'] = '';
            $this->_form->getElement('password')->setValue('');
            return ['password' => get_string('invalidlogin')];
        }
        if (core_text::strlen($data['password']) > MAX_PASSWORD_CHARACTERS) {
            $this->_form->_submitValues['password'] = '';
            $this->_form->getElement('password')->setValue('');
            return ['password' => get_string('maximumchars', '', MAX_PASSWORD_CHARACTERS)];
        }
        if ($data['profile_field_EIN'] === false) {
            $this->_form->_submitValues['profile_field_EIN'] = '';
            if ($this->_form->elementExists('profile_field_EIN')) {
                $this->_form->getElement('profile_field_EIN')->setValue('');
            }
            return ['profile_field_EIN' => get_string('invalidlogin')];
        }

        // Keep the values returned by get_data() plaintext too; otherwise the encrypted
        // payload would reach password hashing and exceed Moodle's password length limit.
        $this->_form->_submitValues['password'] = $data['password'];
        $this->_form->_submitValues['profile_field_EIN'] = $data['profile_field_EIN'];
        $this->_form->getElement('password')->setValue($data['password']);
        if ($this->_form->elementExists('profile_field_EIN')) {
            $this->_form->getElement('profile_field_EIN')->setValue($data['profile_field_EIN']);
        }

        $errors = parent::validation($data, $files);

        // Validate OTP if sent
        if (is_signup_otp_enabled() && isset($_SESSION['otp_sent'])) {
            if (empty($data['otp_verification'])) {
                $errors['otp_verification'] = get_string('missingotp', 'auth');
            } else {
                $result = verify_signup_otp($_SESSION['otp_email'], $data['otp_verification']);
                if ($result['success']) {
                    // OTP correct, validate other fields
                    $errors = array_merge($errors, core_login_validate_extend_signup_form($data));
                } else {
                    $errors['otp_verification'] = $result['message'];
                }
            }
        } else {
            // If OTP not sent, still validate other fields
            $errors = array_merge($errors, core_login_validate_extend_signup_form($data));
        }

        if (signup_captcha_enabled()) {
            $recaptchaelement = $this->_form->getElement('recaptcha_element');
            if (!empty($this->_form->_submitValues['g-recaptcha-response'])) {
                $response = $this->_form->_submitValues['g-recaptcha-response'];
                if (!$recaptchaelement->verify($response)) {
                    $errors['recaptcha_element'] = get_string('incorrectpleasetryagain', 'auth');
                }
            } else {
                $errors['recaptcha_element'] = get_string('missingrecaptchachallengefield');
            }
        }
        if (!isset($errors['otp_verification'])) {
            $errors += signup_validate_data($data, $files);
        }
        return $errors;
    }

    /**
     * Export this data so it can be used as the context for a mustache template.
     *
     * @param renderer_base $output Used to do a final render of any components that need to be rendered for export.
     * @return array
     */
    public function export_for_template(renderer_base $output) {
        ob_start();
        $this->display();
        $formhtml = ob_get_contents();
        ob_end_clean();
        $context = [
            'formhtml' => $formhtml
        ];
        return $context;
    }
}
