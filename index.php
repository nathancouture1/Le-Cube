<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
//phpinfo();

//Application du routage. A laisser en dernier
require 'application/core/main.php';
?>
