<?php
define('CLI_SCRIPT', true);

require_once(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once(__DIR__ . '/../lib.php');

list($options, $unrecognized) = cli_get_params(
    ['help' => false, 'file' => ''],
    ['h' => 'help', 'f' => 'file']
);

if ($options['help'] || empty($options['file'])) {
    $help = "Upload users from CSV and populate local_userstatedata table.

Options:
 -f, --file=PATH     Path to CSV file
 -h, --help          Print this help

CSV Headers:
 username,firstname,lastname,email,password,typeofuser,designation,state,district,posting

Example:
 php local/userstatedata/cli/upload_users.php --file=users.csv
";
    echo $help;
    exit(0);
}

$filepath = $options['file'];
if (!file_exists($filepath)) {
    cli_error("File not found: " . $filepath);
}

$handle = fopen($filepath, 'r');
if (!$handle) {
    cli_error("Could not open file: " . $filepath);
}

$headers = fgetcsv($handle);
if (!$headers) {
    cli_error("CSV file is empty or invalid format.");
}

// Clean headers
$headers = array_map(function($h) {
    return strtolower(trim(preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', $h)));
}, $headers);

local_userstatedata_ensure_profile_fields();

$created = 0;
$updated = 0;
$errors = 0;
$row_count = 1;

while (($row = fgetcsv($handle)) !== false) {
    $row_count++;
    if (count($row) < count($headers)) {
        continue;
    }

    $data = array_combine(array_slice($headers, 0, count($row)), array_map('trim', $row));

    $username  = $data['username'] ?? '';
    $email     = $data['email'] ?? '';
    $firstname = $data['firstname'] ?? '';
    $lastname  = $data['lastname'] ?? '';
    $password  = $data['password'] ?? 'Welcome@123';

    if (empty($username) || empty($email)) {
        cli_writeln("Row {$row_count}: Skipped - missing username or email.");
        $errors++;
        continue;
    }

    // Check existing user
    $user = $DB->get_record('user', ['username' => $username, 'mnethostid' => $CFG->mnet_localhost_id]);
    if (!$user) {
        $user = $DB->get_record('user', ['email' => $email, 'mnethostid' => $CFG->mnet_localhost_id]);
    }

    if ($user) {
        $user->firstname = $firstname ?: $user->firstname;
        $user->lastname  = $lastname ?: $user->lastname;
        user_update_user($user, false, false);
        $updated++;
    } else {
        $user = new stdClass();
        $user->username  = $username;
        $user->email     = $email;
        $user->firstname = $firstname ?: $username;
        $user->lastname  = $lastname ?: 'User';
        $user->password  = hash_internal_user_password($password, true);
        $user->confirmed = 1;
        $user->auth      = 'manual';
        $user->mnethostid = $CFG->mnet_localhost_id;

        $user->id = user_create_user($user, false, false);
        $created++;

        // Send welcome email with login credentials
        local_userstatedata_send_welcome_email($user, $password);
    }

    // Resolve & Save user state data
    local_userstatedata_resolve_and_save_user_data((int)$user->id, $data);

    // Note: Saving into user_info_data custom profile fields disabled.
    // Data is saved exclusively into userstatedata_complete_data via local_userstatedata_resolve_and_save_user_data().

    cli_writeln("Processed user: {$username} (ID: {$user->id})");
}

fclose($handle);

cli_writeln("\nDone! Created: {$created}, Updated: {$updated}, Errors/Skipped: {$errors}");
