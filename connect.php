<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'recepti_db');

define('UPLPATH', 'uploads/');

$dbc = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$dbc) {
    die('<p style="color:red;font-family:Arial;padding:20px;">Greška pri spajanju na bazu podataka: ' . mysqli_connect_error() . '</p>');
}

mysqli_set_charset($dbc, 'utf8');
?>
