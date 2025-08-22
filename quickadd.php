<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['feature'])) {
    $feature = $_GET['feature']; 
} else {
    $feature = 'AddDepartment';
}

if ($feature == 'AddDepartment') { $title = 'Add Department'; $page_num = 1; 
} elseif ($feature == 'AddPosition') { $title = 'Add New Position'; $page_num = 3; 
} elseif ($feature == 'AddWorkHours') { $title = 'Add Work Hours'; $page_num = 4; 
} elseif ($feature == 'AddCycle') { $title = 'Add Payroll Cycle'; $page_num = 5; 
} elseif ($feature == 'AddCategory') { $title = 'Add Asset Category'; $page_num = 7; 
}

include("db.php");
include("html.php");
include("modules/settings_module.php");

//session_start();

if (isset($_SESSION['UserID'])) {
    html_header2($title);

    if ($feature == 'AddDepartment') {

        if (validate_feature($feature) == true) {

            AddDepartment();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddPosition') {

        if (validate_feature($feature) == true) {

            AddPosition();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddWorkHours') {

        if (validate_feature($feature) == true) {

            AddWorkHours();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddCycle') {

        if (validate_feature($feature) == true) {

            AddCycle();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddCategory') {

        if (validate_feature($feature) == true) {

            AddCategory();

        } else {

            access_denied();

        }

    }

    html_footer2();
}
