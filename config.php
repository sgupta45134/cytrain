<?php  // Moodle configuration file

unset($CFG);
global $CFG;
$CFG = new stdClass();

$CFG->dbtype    = 'mariadb';
$CFG->dblibrary = 'native';
$CFG->dbhost    = 'localhost';
$CFG->dbname    = 'moodle';
$CFG->dbuser    = 'root';
$CFG->dbpass    = '123';
$CFG->prefix    = 'mdl_';
$CFG->dboptions = array (
  'dbpersist' => 0,
  'dbport' => '',
  'dbsocket' => '',
  'dbcollation' => 'utf8mb4_unicode_ci',
);

$CFG->wwwroot   = 'http://10.25.205.87';
$CFG->dataroot  = '/var/www/moodledata';
$CFG->admin     = 'admin';

$CFG->directorypermissions = 0777;
ini_set('session.cookie_samesite', 'Lax');
$CFG->allowedhostnames = [
    '10.25.205.87'
];
$CFG->sessionregenerate = true;
$CFG->rememberusername = false;
$CFG->signup_otp_enabled = true;

require_once(__DIR__ . '/lib/setup.php');

if (
    !headers_sent()
    && empty($_SERVER['HTTP_X_REQUESTED_WITH'])   // not AJAX
    && isset($_SERVER['HTTP_ACCEPT'])
    && strpos($_SERVER['HTTP_ACCEPT'], 'text/html') !== false
    && (!isloggedin() || isguestuser())
) {
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');
    header(
      "Content-Security-Policy: ".
      "default-src 'self'; ".
      "script-src 'self' 'unsafe-inline' 'unsafe-eval' https:; ".
      "style-src 'self' 'unsafe-inline' https:; ".
      "img-src 'self' data: blob: https:; ".
      "font-src 'self' data: https:; ".
      "connect-src 'self' https:; ".
      "frame-src 'self' https:;"
  );
}



// There is no php closing tag in this file,
// it is intentional because it prevents trailing whitespace problems!