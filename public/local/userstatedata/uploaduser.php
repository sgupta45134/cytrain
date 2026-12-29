<?php
// This file is part of Moodle - http://moodle.org/
//
// Web interface to upload users and populate local_userstatedata table.

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once(__DIR__ . '/lib.php');

// Sample CSV Download request
if (optional_param('download', 0, PARAM_INT) == 1) {
    require_login();
    $context = context_system::instance();
    require_capability('local/userstatereport:view', $context);

    $isadmin = is_siteadmin();
    [$allowed_typeid, $allowed_stateid] = local_userstatedata_get_user_allowed_type_and_state($USER->id);

    $sample_state = 'Maharashtra';
    if (!$isadmin && $allowed_stateid > 0) {
        $sobj = $DB->get_record('userstatedata_states', ['id' => $allowed_stateid]);
        if ($sobj) {
            $sample_state = $sobj->name;
        }
    }

    $all_types = $DB->get_records('userstatedata_type_of_user', null, 'id ASC');
    $sample_types = [];
    if (!$isadmin && $allowed_typeid > 0 && isset($all_types[$allowed_typeid])) {
        $sample_types[] = $all_types[$allowed_typeid]->type;
    } else if (!empty($all_types)) {
        foreach ($all_types as $tobj) {
            $sample_types[] = $tobj->type;
        }
    } else {
        $sample_types[] = 'Police';
    }

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=upload_users_template.csv');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['username', 'firstname', 'lastname', 'email', 'password', 'phone1', 'idtype', 'idnumber', 'typeofuser', 'typeofuserothervalue', 'department', 'designation', 'state', 'district', 'posting', 'spabove']);
    $idx = 1;
    foreach ($sample_types as $typename) {
        $num = str_pad((string) $idx, 3, '0', STR_PAD_LEFT);
        $isother = (stripos(trim($typename), 'other') !== false);
        $iscpocapf = (stripos($typename, 'cpo') !== false || stripos($typename, 'capf') !== false);
        $sample_idtype = (stripos($typename, 'police') !== false) ? 'police' : 'govt_id';
        fputcsv($out, [
            'user' . $num,
            'John',
            'Doe' . $idx,
            'john.doe' . $num . '@example.com',
            'Welcome@123',
            '9876543210',
            $sample_idtype,
            ($sample_idtype === 'police' ? 'POL1234' : 'GOVT1234') . $idx,
            $typename,
            $isother ? 'Specify Other User Type' : '',
            $iscpocapf ? 'Headquarters' : '',
            'Inspector',
            $sample_state,
            'Mumbai',
            'Zone 1',
            'No',
        ]);
        $idx++;
    }
    fclose($out);
    exit;
}

// Form Definition
class local_userstatedata_upload_form extends moodleform
{
    public function definition()
    {
        $mform = $this->_form;

        $mform->addElement('header', 'uploadheader', get_string('uploadusers', 'local_userstatedata'));

        $mform->addElement('filepicker', 'userfile', get_string('csvfile', 'local_userstatedata'), null, ['accepted_types' => ['.csv', '.txt']]);
        $mform->addRule('userfile', null, 'required', null, 'client');

        if (is_siteadmin()) {
            $mform->addElement('checkbox', 'updateexisting', get_string('updateexisting', 'local_userstatedata'));
            $mform->setDefault('updateexisting', 0);
        }

        $mform->addElement('text', 'defaultpassword', get_string('defaultpassword', 'local_userstatedata'));
        $mform->setType('defaultpassword', PARAM_RAW);
        $mform->setDefault('defaultpassword', 'Welcome@123');

        $this->add_action_buttons(false, get_string('uploadusers', 'local_userstatedata'));
    }
}

require_login();
$context = context_system::instance();
require_capability('local/userstatereport:view', $context);

$isadmin = is_siteadmin();
[$allowed_typeid, $allowed_stateid] = local_userstatedata_get_user_allowed_type_and_state($USER->id);

$allowed_type_name = '';
if ($allowed_typeid > 0) {
    $tobj = $DB->get_record('userstatedata_type_of_user', ['id' => $allowed_typeid]);
    $allowed_type_name = $tobj ? $tobj->type : ('ID ' . $allowed_typeid);
}

$allowed_state_name = '';
if ($allowed_stateid > 0) {
    $sobj = $DB->get_record('userstatedata_states', ['id' => $allowed_stateid]);
    $allowed_state_name = $sobj ? $sobj->name : ('ID ' . $allowed_stateid);
}

$PAGE->set_url(new moodle_url('/local/userstatedata/uploaduser.php'));
$PAGE->set_context($context);
$PAGE->set_title(get_string('uploadusers', 'local_userstatedata'));
$PAGE->set_heading(get_string('uploadusers', 'local_userstatedata'));

$mform = new local_userstatedata_upload_form();
$results = null;

if ($mform->is_cancelled()) {
    redirect(new moodle_url('/local/userstatedata/uploaduser.php'));
} else if ($formdata = $mform->get_data()) {
    $content = $mform->get_file_content('userfile');
    if (!empty($content)) {
        $results = [
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
            'errors' => 0,
            'details' => [],
        ];

        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $content);
        rewind($stream);

        $headers = fgetcsv($stream);
        if ($headers) {
            $headers = array_map(function ($h) {
                return strtolower(trim(preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', $h)));
            }, $headers);

            $row_count = 1;
            while (($row = fgetcsv($stream)) !== false) {
                $row_count++;
                if (array_filter($row) === []) {
                    continue;
                }

                if (count($row) < count($headers)) {
                    $results['errors']++;
                    $results['details'][] = [
                        'row' => $row_count,
                        'username' => '-',
                        'status' => 'Error',
                        'info' => 'Malformed row or mismatched columns count.'
                    ];
                    continue;
                }

                $data = array_combine(array_slice($headers, 0, count($row)), array_map('trim', $row));

                // Resolve spabove from CSV row if present
                if (!isset($data['spabove'])) {
                    if (isset($data['sp_above'])) {
                        $data['spabove'] = $data['sp_above'];
                    } else if (isset($data['profile_field_spabove'])) {
                        $data['spabove'] = $data['profile_field_spabove'];
                    } else if (isset($data['profile_field_sp_above'])) {
                        $data['spabove'] = $data['profile_field_sp_above'];
                    }
                }

                $username = trim($data['username'] ?? '');
                $email = preg_replace('/[\s\x{00a0}\x{200b}]+/u', '', (string) ($data['email'] ?? ''));
                $data['email'] = $email;
                $firstname = trim($data['firstname'] ?? '');
                $lastname = trim($data['lastname'] ?? '');
                $password = trim((string) ($data['password'] ?? ''));

                // Validate that every required field is present and non-blank.
                $required_fields = [
                    'username'    => ['username'],
                    'firstname'   => ['firstname'],
                    'lastname'    => ['lastname'],
                    'email'       => ['email'],
                    'password'    => ['password'],
                    'phone1'      => ['phone1', 'mobile', 'phone', 'mobile_number', 'phonenumber', 'profile_field_phone1', 'profile_field_mobile'],
                    'idtype'      => ['idtype', 'profile_field_idtype'],
                    'idnumber'    => ['idnumber', 'profile_field_idnumber'],
                    'typeofuser'  => ['typeofuser', 'profile_field_typeofuser', 'type_of_user', 'profile_field_type_of_user', 'typeofuserid', 'user_type', 'usertype'],
                    'designation' => ['designation', 'profile_field_designation', 'designationid', 'designationothervalue'],
                    'state'       => ['state', 'states', 'profile_field_state', 'profile_field_states', 'statesid', 'statesothervalue'],
                    'district'    => ['district', 'profile_field_district', 'districtid', 'districtothervalue'],
                    'posting'     => ['posting', 'profile_field_posting', 'postingid', 'postingothervalue'],
                    'spabove'     => ['spabove', 'sp_above', 'profile_field_spabove', 'profile_field_sp_above'],
                ];

                $missing_fields = [];
                foreach ($required_fields as $fieldname => $aliases) {
                    $hasvalue = false;
                    foreach ($aliases as $alias) {
                        if (isset($data[$alias]) && trim((string) $data[$alias]) !== '') {
                            $hasvalue = true;
                            break;
                        }
                    }
                    if (!$hasvalue) {
                        $missing_fields[] = $fieldname;
                    }
                }

                if (!empty($missing_fields)) {
                    $results['errors']++;
                    $results['details'][] = [
                        'row' => $row_count,
                        'username' => $username ?: '-',
                        'status' => 'Skipped',
                        'info' => 'All fields are mandatory. Missing or blank field(s): ' . implode(', ', $missing_fields) . '.'
                    ];
                    continue;
                }

                // Mobile number validation (must start with 6, 7, 8, or 9 and have exactly 10 digits)
                $rawmobile = '';
                foreach (['phone1', 'mobile', 'phone', 'mobile_number', 'phonenumber', 'profile_field_phone1', 'profile_field_mobile'] as $mkey) {
                    if (isset($data[$mkey]) && trim((string) $data[$mkey]) !== '') {
                        $rawmobile = trim((string) $data[$mkey]);
                        break;
                    }
                }

                [$isvalidmobile, $cleanmobile, $mobileerr] = local_userstatedata_validate_mobile($rawmobile);
                if (!$isvalidmobile) {
                    $results['errors']++;
                    $results['details'][] = [
                        'row' => $row_count,
                        'username' => $username ?: '-',
                        'status' => 'Skipped',
                        'info' => $mobileerr
                    ];
                    continue;
                }

                $data['phone1'] = $cleanmobile;
                $data['mobile'] = $cleanmobile;

                // Validate idtype (must be strictly 'police' or 'govt_id').
                $rawidtype = trim((string) ($data['idtype'] ?? $data['profile_field_idtype'] ?? ''));
                $cleanidtype = strtolower($rawidtype);
                if (!in_array($cleanidtype, ['police', 'govt_id'], true)) {
                    $results['errors']++;
                    $results['details'][] = [
                        'row' => $row_count,
                        'username' => $username ?: '-',
                        'status' => 'Error',
                        'info' => 'Invalid idtype ("' . $rawidtype . '"). Allowed values are "police" or "govt_id".'
                    ];
                    continue;
                }
                $data['idtype'] = $cleanidtype;

                // Validate Type of User against mdl_userstatedata_type_of_user (exact match on id or type, no fuzzy/like matching).
                $rawtype = '';
                foreach (['typeofuser', 'profile_field_typeofuser', 'type_of_user', 'profile_field_type_of_user', 'typeofuserid', 'user_type', 'usertype'] as $tkey) {
                    if (isset($data[$tkey]) && trim((string) $data[$tkey]) !== '') {
                        $rawtype = trim((string) $data[$tkey]);
                        break;
                    }
                }

                $matched_type_record = false;
                if ($rawtype !== '') {
                    if (ctype_digit($rawtype) && (int) $rawtype > 0) {
                        $matched_type_record = $DB->get_record('userstatedata_type_of_user', ['id' => (int) $rawtype]);
                    }
                    if (!$matched_type_record) {
                        $matched_type_record = $DB->get_record_select(
                            'userstatedata_type_of_user',
                            'LOWER(TRIM(type)) = LOWER(TRIM(:type))',
                            ['type' => $rawtype]
                        );
                    }
                }

                if (!$matched_type_record || (int) $matched_type_record->id <= 0) {
                    $results['errors']++;
                    $results['details'][] = [
                        'row' => $row_count,
                        'username' => $username ?: '-',
                        'status' => 'Error',
                        'info' => 'Type of user mismatch: "' . $rawtype . '" does not match any valid record in user types.'
                    ];
                    continue;
                }

                $data['typeofuserid'] = (int) $matched_type_record->id;
                $data['typeofuser'] = $matched_type_record->type;

                // Resolve optional/conditional typeofuserothervalue column.
                $rawtypeother = '';
                foreach (['typeofuserothervalue', 'typeofuser_other', 'other_typeofuser', 'type_of_user_other', 'profile_field_typeofuserothervalue'] as $tokey) {
                    if (isset($data[$tokey]) && trim((string) $data[$tokey]) !== '') {
                        $rawtypeother = trim((string) $data[$tokey]);
                        break;
                    }
                }

                $is_other_type = (stripos(trim($matched_type_record->type), 'other') !== false);
                if ($is_other_type && $rawtypeother === '') {
                    $results['errors']++;
                    $results['details'][] = [
                        'row' => $row_count,
                        'username' => $username ?: '-',
                        'status' => 'Error',
                        'info' => 'For "' . $matched_type_record->type . '" type of user, typeofuserothervalue is mandatory and cannot be blank.'
                    ];
                    continue;
                }
                if (!$is_other_type && $rawtypeother !== '') {
                    $results['errors']++;
                    $results['details'][] = [
                        'row' => $row_count,
                        'username' => $username ?: '-',
                        'status' => 'Error',
                        'info' => 'typeofuserothervalue is only allowed when typeofuser is Other (got "' . $matched_type_record->type . '").'
                    ];
                    continue;
                }

                $data['typeofuserothervalue'] = $is_other_type ? $rawtypeother : null;

                // Department is only allowed (and required) when typeofuser is CPO / CAPF.
                $deptkeys = ['department', 'profile_field_department', 'departmentid', 'deartmentid', 'departmentothervalue', 'departementothervalue'];
                $rawdept = '';
                foreach ($deptkeys as $dkey) {
                    if (isset($data[$dkey]) && trim((string) $data[$dkey]) !== '') {
                        $rawdept = trim((string) $data[$dkey]);
                        break;
                    }
                }

                $is_cpo_capf = (stripos($matched_type_record->type, 'cpo') !== false || stripos($matched_type_record->type, 'capf') !== false);
                if ($is_cpo_capf && $rawdept === '') {
                    $results['errors']++;
                    $results['details'][] = [
                        'row' => $row_count,
                        'username' => $username ?: '-',
                        'status' => 'Error',
                        'info' => 'For "' . $matched_type_record->type . '" type of user, department is mandatory and cannot be blank.'
                    ];
                    continue;
                }
                if (!$is_cpo_capf && $rawdept !== '') {
                    $results['errors']++;
                    $results['details'][] = [
                        'row' => $row_count,
                        'username' => $username ?: '-',
                        'status' => 'Error',
                        'info' => 'Department is not allowed for this typeofuser ("' . $matched_type_record->type . '").'
                    ];
                    continue;
                }
                if (!$is_cpo_capf) {
                    foreach ($deptkeys as $dkey) {
                        unset($data[$dkey]);
                    }
                }

                // For non-admin users, restrict upload strictly to their assigned user type and state.
                if (!$isadmin) {
                    if ($allowed_typeid <= 0 || $allowed_stateid <= 0) {
                        $results['errors']++;
                        $results['details'][] = [
                            'row' => $row_count,
                            'username' => $username,
                            'status' => 'Skipped',
                            'info' => 'Your account does not have an assigned user type or state configured.'
                        ];
                        continue;
                    }

                    // 1. Validate Type of User against user's allowed type
                    if ((int) $matched_type_record->id !== $allowed_typeid) {
                        $results['errors']++;
                        $results['details'][] = [
                            'row' => $row_count,
                            'username' => $username,
                            'status' => 'Error',
                            'info' => 'Type of user mismatch: "' . $rawtype . '" does not match your allowed type ("' . $allowed_type_name . '").'
                        ];
                        continue;
                    }

                    // 2. Validate State
                    $rawstate = trim($data['state'] ?? $data['states'] ?? $data['profile_field_state'] ?? $data['profile_field_states'] ?? $data['statesid'] ?? '');
                    if ($rawstate !== '') {
                        $row_stateid = local_userstatedata_resolve_state($rawstate, $allowed_typeid);
                        if ($row_stateid !== $allowed_stateid) {
                            $results['errors']++;
                            $results['details'][] = [
                                'row' => $row_count,
                                'username' => $username,
                                'status' => 'Skipped',
                                'info' => 'State ("' . $rawstate . '") does not match your allowed state ("' . $allowed_state_name . '").'
                            ];
                            continue;
                        }
                    }

                    // 3. Prevent modifying existing users belonging to other types or states
                    $checkuser = $DB->get_record('user', ['username' => $username, 'mnethostid' => $CFG->mnet_localhost_id]);
                    if (!$checkuser) {
                        $checkuser = $DB->get_record('user', ['email' => $email, 'mnethostid' => $CFG->mnet_localhost_id]);
                    }
                    if ($checkuser) {
                        $existing_statedata = $DB->get_record('userstatedata_complete_data', ['userid' => $checkuser->id]);
                        if ($existing_statedata) {
                            if (!empty($existing_statedata->typeofuserid) && (int)$existing_statedata->typeofuserid !== $allowed_typeid) {
                                $results['errors']++;
                                $results['details'][] = [
                                    'row' => $row_count,
                                    'username' => $username,
                                    'status' => 'Skipped',
                                    'info' => 'Existing user belongs to a different user type.'
                                ];
                                continue;
                            }
                            if (!empty($existing_statedata->statesid) && (int)$existing_statedata->statesid !== $allowed_stateid) {
                                $results['errors']++;
                                $results['details'][] = [
                                    'row' => $row_count,
                                    'username' => $username,
                                    'status' => 'Skipped',
                                    'info' => 'Existing user belongs to a different state.'
                                ];
                                continue;
                            }
                        }
                    }

                    // Enforce the allowed type and state in $data
                    $data['typeofuserid'] = $allowed_typeid;
                    $data['typeofuser'] = $allowed_type_name;
                    $data['statesid'] = $allowed_stateid;
                    $data['state'] = $allowed_state_name;
                }

                $existinguser = $DB->get_record('user', ['username' => $username, 'mnethostid' => $CFG->mnet_localhost_id]);
                if (!$existinguser) {
                    $existinguser = $DB->get_record('user', ['email' => $email, 'mnethostid' => $CFG->mnet_localhost_id]);
                }

                $status_msg = '';
                if ($existinguser) {
                    if ($isadmin && !empty($formdata->updateexisting)) {
                        $existinguser->firstname = $firstname ?: $existinguser->firstname;
                        $existinguser->lastname = $lastname ?: $existinguser->lastname;
                        $existinguser->email = $email;
                        $existinguser->phone1 = $cleanmobile;
                        if (!empty($data['idnumber'])) {
                            $existinguser->idnumber = $data['idnumber'];
                        }
                        user_update_user($existinguser, false, false);
                        $userid = $existinguser->id;
                        $results['updated']++;
                        $status_msg = 'Updated user account & state data.';
                    } else {
                        $results['skipped']++;
                        $results['details'][] = [
                            'row' => $row_count,
                            'username' => $username,
                            'status' => 'Skipped',
                            'info' => 'User account already exists (update skipped).'
                        ];
                        continue;
                    }
                } else {
                    $user = new stdClass();
                    $user->username = $username;
                    $user->email = $email;
                    $user->firstname = $firstname ?: $username;
                    $user->lastname = $lastname ?: 'User';
                    $user->password = hash_internal_user_password($password, true);
                    $user->confirmed = 1;
                    $user->auth = 'manual';
                    $user->mnethostid = $CFG->mnet_localhost_id;
                    $user->phone1 = $cleanmobile;
                    if (!empty($data['idnumber'])) {
                        $user->idnumber = $data['idnumber'];
                    }

                    $userid = user_create_user($user, false, false);
                    $user->id = $userid;
                    $results['created']++;
                    $status_msg = 'Created new user account & state data.';

                    // Send welcome email with login credentials
                    local_userstatedata_send_welcome_email($user, $password);
                }

                // Resolve & Save state data in mdl_userstatedata_complete_data
                local_userstatedata_resolve_and_save_user_data((int) $userid, $data);

                $results['details'][] = [
                    'row' => $row_count,
                    'username' => $username,
                    'status' => 'Success',
                    'info' => $status_msg
                ];
            }
        }
        fclose($stream);
    }
}

echo $OUTPUT->header();

if (!$isadmin) {
    if ($allowed_typeid > 0 && $allowed_stateid > 0) {
        echo html_writer::div(
            '<strong>Notice:</strong> You are authorized to upload users only for <strong>' . s($allowed_type_name) . '</strong> in <strong>' . s($allowed_state_name) . '</strong>. Rows specifying any other user type or state will be automatically skipped.',
            'alert alert-warning mb-3'
        );
    } else {
        echo html_writer::div(
            '<strong>Warning:</strong> Your account does not have an assigned user type or state configured. Bulk user uploads will be blocked/skipped.',
            'alert alert-danger mb-3'
        );
    }
}

// Display sample CSV download link button
$downloadurl = new moodle_url('/local/userstatedata/uploaduser.php', ['download' => 1]);
echo html_writer::div(
    html_writer::link($downloadurl, get_string('downloadsamplecsv', 'local_userstatedata'), ['class' => 'btn btn-secondary mb-2']) .
    html_writer::div(
        'Please do not change any column names in the template. All fields are mandatory (typeofuserothervalue is required only when typeofuser is Other; department is allowed and required only when typeofuser is CPO / CAPF); rows failing validation will be skipped. Allowed idtype values: police or govt_id. The mobile number must be exactly 10 digits long and should start with 6, 7, 8, or 9.',
        'text-danger mt-1',
        ['style' => 'color: #dc3545 !important; font-weight: 500;']
    ),
    'mb-3'
);

if ($results !== null) {
    echo $OUTPUT->heading(get_string('uploadresults', 'local_userstatedata'), 3);
    echo html_writer::div(
        get_string('userscreated', 'local_userstatedata') . ': <strong>' . $results['created'] . '</strong> | ' .
        get_string('usersupdated', 'local_userstatedata') . ': <strong>' . $results['updated'] . '</strong> | ' .
        'Skipped: <strong>' . $results['skipped'] . '</strong> | ' .
        get_string('userserrors', 'local_userstatedata') . ': <strong>' . $results['errors'] . '</strong>',
        'alert alert-info'
    );

    if (!empty($results['details'])) {
        $table = new html_table();
        $table->head = [
            get_string('row', 'local_userstatedata'),
            'Username',
            get_string('status', 'local_userstatedata'),
            get_string('details', 'local_userstatedata')
        ];
        foreach ($results['details'] as $det) {
            $table->data[] = [
                $det['row'],
                s($det['username']),
                s($det['status']),
                s($det['info'])
            ];
        }
        echo html_writer::table($table);
    }

    echo html_writer::div(
        html_writer::link(new moodle_url('/local/userstatedata/uploaduser.php'), 'Upload Another File', ['class' => 'btn btn-primary mt-3']),
        'mt-3 mb-4'
    );
} else {
    $mform->display();
}

echo $OUTPUT->footer();
