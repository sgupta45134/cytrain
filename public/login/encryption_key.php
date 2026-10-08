<?php
// (keep the GPL header)

/**
 * Returns the session-bound public key material used by the browser for password encryption.
 *
 * @package    core
 * @subpackage auth
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Must be defined before config.php: Moodle then returns JSON errors and never redirects or renders HTML.
define('AJAX_SCRIPT', true);

require_once('../config.php');
require_once('lib.php');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

/**
 * Stop with a small JSON error.
 *
 * @param int $status HTTP status code.
 * @param string $message Error message.
 * @return void
 */
function core_login_encryption_key_deny(int $status, string $message): void {
    http_response_code($status);
    echo json_encode(['error' => $message]);
    die;
}

// Only GET.
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    core_login_encryption_key_deny(405, 'Method not allowed');
}

// Must be an XHR/fetch call that sends our header.
if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'XMLHttpRequest') {
    core_login_encryption_key_deny(400, 'Bad request');
}

// Reject direct navigation (address bar, link click, iframe). Browsers send these headers on their own.
$dest = $_SERVER['HTTP_SEC_FETCH_DEST'] ?? '';
$site = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? '';
if (($dest !== '' && $dest !== 'empty') || ($site !== '' && $site !== 'same-origin')) {
    core_login_encryption_key_deny(400, 'Bad request');
}

$keydata = core_login_session_encryption_keypair();

echo json_encode([
    'keyid' => $keydata['keyid'],
    'publickey' => $keydata['publickey'],
]);