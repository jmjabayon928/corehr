<?php

$config = parse_ini_file('capstone-config.ini'); 

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$connection2 = mysqli_connect('localhost', $config['username'], $config['password'], $config['dbname']);
if (mysqli_connect_errno()) {
	die("Database connection failed: ".mysqli_connect_error());
}