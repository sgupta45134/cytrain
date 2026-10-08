<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {

    $settings = new admin_settingpage(
        'local_multichannelotp',
        get_string('pluginname', 'local_multichannelotp')
    );
    
    // SMS API URL Configuration
    $settings->add(new admin_setting_configtext(
        'local_multichannelotp/smsapiurl',
        get_string('smsapiurl', 'local_multichannelotp'),
        get_string('smsapiurl_desc', 'local_multichannelotp'),
        ''
    ));

    // SMS API Key Configuration
    $settings->add(new admin_setting_configtext(
        'local_multichannelotp/smsapikey',
        get_string('smsapikey', 'local_multichannelotp'),
        get_string('smsapikey_desc', 'local_multichannelotp'),
        ''
    ));

    // OTP Expiry Time Configuration
    $settings->add(new admin_setting_configtext(
        'local_multichannelotp/otpexpiry',
        get_string('otpexpiry', 'local_multichannelotp'),
        get_string('otpexpiry_desc', 'local_multichannelotp'),
        300
    ));
    
    // Enable/Disable SMS
    $settings->add(new admin_setting_configcheckbox(
        'local_multichannelotp/enablesms',
        get_string('enablesms', 'local_multichannelotp'),
        get_string('enablesms_desc', 'local_multichannelotp'),
        1
    ));
    
    // Enable/Disable Email
    $settings->add(new admin_setting_configcheckbox(
        'local_multichannelotp/enableemail',
        get_string('enableemail', 'local_multichannelotp'),
        get_string('enableemail_desc', 'local_multichannelotp'),
        1
    ));

    $ADMIN->add('localplugins', $settings);
}
