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
    require_capability('moodle/site:config', $context);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=upload_users_template.csv');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['username', 'firstname', 'lastname', 'email', 'password', 'phone1', 'idtype', 'idnumber', 'typeofuser', 'department', 'designation', 'state', 'district', 'posting']);
    fputcsv($out, ['user001', 'John', 'Doe', 'john.doe@example.com', 'Welcome@123', '9876543210', 'govt_id', 'GOVT12345', 'Police', 'Headquarters', 'Inspector', 'Maharashtra', 'Mumbai', 'Zone 1']);
    fclose($out);
    exit;
}

// Form Definition
class local_userstatedata_upload_form extends moodleform {
    public function definition() {
        $mform = $this->_form;

        $mform->addElement('header', 'uploadheader', get_string('uploadusers', 'local_userstatedata'));

        $mform->addElement('filepicker', 'userfile', get_string('csvfile', 'local_userstatedata'), null, ['accepted_types' => ['.csv', '.txt']]);
        $mform->addRule('userfile', null, 'required', null, 'client');

        $mform->addElement('checkbox', 'updateexisting', get_string('updateexisting', 'local_userstatedata'));
        $mform->setDefault('updateexisting', 1);

        $mform->addElement('text', 'defaultpassword', get_string('defaultpassword', 'local_userstatedata'));
        $mform->setType('defaultpassword', PARAM_RAW);
        $mform->setDefault('defaultpassword', 'Welcome@123');

        $this->add_action_buttons(false, get_string('uploadusers', 'local_userstatedata'));
    }
}

admin_externalpage_setup('local_userstatedata_uploaduser');

$PAGE->set_url(new moodle_url('/local/userstatedata/uploaduser.php'));
$PAGE->set_context(context_system::instance());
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
            'errors' => 0,
            'details' => [],
        ];

        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $content);
        rewind($stream);

        $headers = fgetcsv($stream);
        if ($headers) {
            $headers = array_map(function($h) {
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

                $username  = $data['username'] ?? '';
                $email     = $data['email'] ?? '';
                $firstname = $data['firstname'] ?? '';
                $lastname  = $data['lastname'] ?? '';
                $password  = !empty($data['password']) ? $data['password'] : $formdata->defaultpassword;

                if (empty($username) || empty($email)) {
                    $results['errors']++;
                    $results['details'][] = [
                        'row' => $row_count,
                        'username' => $username ?: '-',
                        'status' => 'Skipped',
                        'info' => 'Missing username or email.'
                    ];
                    continue;
                }

                $existinguser = $DB->get_record('user', ['username' => $username, 'mnethostid' => $CFG->mnet_localhost_id]);
                if (!$existinguser) {
                    $existinguser = $DB->get_record('user', ['email' => $email, 'mnethostid' => $CFG->mnet_localhost_id]);
                }

                $status_msg = '';
                if ($existinguser) {
                    if (!empty($formdata->updateexisting)) {
                        $existinguser->firstname = $firstname ?: $existinguser->firstname;
                        $existinguser->lastname  = $lastname ?: $existinguser->lastname;
                        if (!empty($data['phone1'])) {
                            $existinguser->phone1 = $data['phone1'];
                        } else if (!empty($data['mobile'])) {
                            $existinguser->phone1 = $data['mobile'];
                        }
                        if (!empty($data['idnumber'])) {
                            $existinguser->idnumber = $data['idnumber'];
                        }
                        user_update_user($existinguser, false, false);
                        $userid = $existinguser->id;
                        $results['updated']++;
                        $status_msg = 'Updated user account & state data.';
                    } else {
                        $userid = $existinguser->id;
                        $results['updated']++;
                        $status_msg = 'User account exists (update skipped), state data updated.';
                    }
                } else {
                    $user = new stdClass();
                    $user->username   = $username;
                    $user->email      = $email;
                    $user->firstname  = $firstname ?: $username;
                    $user->lastname   = $lastname ?: 'User';
                    $user->password   = hash_internal_user_password($password, true);
                    $user->confirmed  = 1;
                    $user->auth       = 'manual';
                    $user->mnethostid = $CFG->mnet_localhost_id;
                    if (!empty($data['phone1'])) {
                        $user->phone1 = $data['phone1'];
                    } else if (!empty($data['mobile'])) {
                        $user->phone1 = $data['mobile'];
                    }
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
                local_userstatedata_resolve_and_save_user_data((int)$userid, $data);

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

// Display sample CSV download link button
$downloadurl = new moodle_url('/local/userstatedata/uploaduser.php', ['download' => 1]);
echo html_writer::div(
    html_writer::link($downloadurl, get_string('downloadsamplecsv', 'local_userstatedata'), ['class' => 'btn btn-secondary mb-3']),
    'mb-3'
);

if ($results !== null) {
    echo $OUTPUT->heading(get_string('uploadresults', 'local_userstatedata'), 3);
    echo html_writer::div(
        get_string('userscreated', 'local_userstatedata') . ': <strong>' . $results['created'] . '</strong> | ' .
        get_string('usersupdated', 'local_userstatedata') . ': <strong>' . $results['updated'] . '</strong> | ' .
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
