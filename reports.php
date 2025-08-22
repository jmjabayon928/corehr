<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['feature'])) {
    $feature = $_GET['feature']; 
} else {
    $feature = 'BrowseAttendance';
}

if ($feature == 'ReportsHRIS') { $title = 'Workforce Management Reports'; $page_num = 1; 
} elseif ($feature == 'ReportsPayroll') { $title = 'Payroll Management Reports'; $page_num = 2; 
} elseif ($feature == 'ReportsRecruitment') { $title = 'Jobs Management Reports'; $page_num = 3; 
} elseif ($feature == 'ReportsAsset') { $title = 'Assets Management Reports'; $page_num = 4; 
}

include("db.php");
include("html.php");
include("modules/reports_module.php");

//session_start();

if (isset($_SESSION['UserID'])) {
    html_header($title);
    html_sidebar(6, $page_num);
    html_navbar($title);

    if ($feature == 'ReportsHRIS') {

        if (validate_feature($feature) == true) {

            ReportsHRIS();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ReportsPayroll') {

        if (validate_feature($feature) == true) {

            ReportsPayroll();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ReportsRecruitment') {

        if (validate_feature($feature) == true) {

            ReportsRecruitment();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ReportsAsset') {

        if (validate_feature($feature) == true) {

            ReportsAsset();

        } else {

            access_denied();

        }

    }

    html_footer();
} else {
	header('Location: login.php');	
}

