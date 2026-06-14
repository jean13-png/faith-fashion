<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
echo "Hello admin test 123<br>";

session_start();
echo "Session started<br>";

require_once '../includes/db.php';
echo "DB included<br>";

require_once '../includes/functions.php';
echo "Functions included<br>";
?>