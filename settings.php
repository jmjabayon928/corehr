<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['feature'])) {
    $feature = $_GET['feature']; 
} else {
    $feature = 'ViewAccount';
}

if ($feature == 'ViewAccount') { $title = 'View Account'; $page_num = 1; 
} elseif ($feature == 'EditAccount') { $title = 'Update Account'; $page_num = 1; 
} elseif ($feature == 'BrowseDepartments') { $title = 'Browse Departments'; $page_num = 2; 
} elseif ($feature == 'AddDepartment') { $title = 'Add Department'; $page_num = 2; 
} elseif ($feature == 'EditDepartment') { $title = 'Update Department'; $page_num = 2; 
} elseif ($feature == 'DeleteDepartment') { $title = 'Delete Department'; $page_num = 2; 
} elseif ($feature == 'BrowsePositions') { $title = 'Browse Positions'; $page_num = 3; 
} elseif ($feature == 'ViewPosition') { $title = 'View Position Details'; $page_num = 3; 
} elseif ($feature == 'AddPosition') { $title = 'Add New Position'; $page_num = 3; 
} elseif ($feature == 'EditPosition') { $title = 'Update Position'; $page_num = 3; 
} elseif ($feature == 'DeletePosition') { $title = 'Delete Position'; $page_num = 3; 
} elseif ($feature == 'BrowseWorkHours') { $title = 'Browse Work Hours / Shifts'; $page_num = 4; 
} elseif ($feature == 'AddWorkHours') { $title = 'Add Work Hours'; $page_num = 4; 
} elseif ($feature == 'EditWorkHours') { $title = 'Update Work Hours'; $page_num = 4; 
} elseif ($feature == 'DeleteWorkHours') { $title = 'Update Work Hours'; $page_num = 4; 
} elseif ($feature == 'BrowseCycles') { $title = 'Browse Payroll Cycles'; $page_num = 5; 
} elseif ($feature == 'AddCycle') { $title = 'Add Payroll Cycle'; $page_num = 5; 
} elseif ($feature == 'EditCycle') { $title = 'Update Payroll Cycle'; $page_num = 5; 
} elseif ($feature == 'DeleteCycle') { $title = 'Delete Payroll Cycle'; $page_num = 5; 
} elseif ($feature == 'BrowseUsers') { $title = 'Browse System Users'; $page_num = 6; 
} elseif ($feature == 'AddUser') { $title = 'Add System User'; $page_num = 6; 
} elseif ($feature == 'EditUser') { $title = 'Update System User'; $page_num = 6; 
} elseif ($feature == 'DeleteUser') { $title = 'Delete System User'; $page_num = 6; 
} elseif ($feature == 'UpdatePassword') { $title = 'Update User Password'; $page_num = 6; 
} elseif ($feature == 'AddUserPicture') { $title = 'Add System-User Picture'; $page_num = 6; 
} elseif ($feature == 'DeleteUserPicture') { $title = 'Delete System-User Picture'; $page_num = 6; 
} elseif ($feature == 'BrowseCategories') { $title = 'Browse Asset Categories'; $page_num = 7; 
} elseif ($feature == 'AddCategory') { $title = 'Add Asset Category'; $page_num = 7; 
} elseif ($feature == 'EditCategory') { $title = 'Update Asset Category'; $page_num = 7; 
} elseif ($feature == 'DeleteCategory') { $title = 'Delete Asset Category'; $page_num = 7; 
} elseif ($feature == 'ChangePassword') { $title = 'Change Password'; $page_num = 7; 
}

include("db.php");
include("html.php");
include("modules/settings_module.php");

//session_start();

if (isset($_SESSION['UserID'])) {
    html_header($title);
    html_sidebar(8, $page_num);
    html_navbar($title);

    if ($feature == 'ViewAccount') {

        if (validate_feature($feature) == true) {

            ViewAccount();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditAccount') {

        if (validate_feature($feature) == true) {

            EditAccount();

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseDepartments') {

        if (validate_feature($feature) == true) {

            BrowseDepartments();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddDepartment') {

        if (validate_feature($feature) == true) {

            AddDepartment();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditDepartment') {

        if (validate_feature($feature) == true) {

            EditDepartment($_GET['DepartmentID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteDepartment') {

        if (validate_feature($feature) == true) {

            DeleteDepartment($_GET['DepartmentID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowsePositions') {

        if (validate_feature($feature) == true) {

            BrowsePositions();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewPosition') {

        if (validate_feature($feature) == true) {

            ViewPosition($_GET['PositionID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddPosition') {

        if (validate_feature($feature) == true) {

            AddPosition();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditPosition') {

        if (validate_feature($feature) == true) {

            EditPosition($_GET['PositionID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeletePosition') {

        if (validate_feature($feature) == true) {

            DeletePosition($_GET['PositionID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseWorkHours') {

        if (validate_feature($feature) == true) {

            BrowseWorkHours();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddWorkHours') {

        if (validate_feature($feature) == true) {

            AddWorkHours();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditWorkHours') {

        if (validate_feature($feature) == true) {

            EditWorkHours($_GET['WorkSchedID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteWorkHours') {

        if (validate_feature($feature) == true) {

            DeleteWorkHours($_GET['WorkSchedID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseCycles') {

        if (validate_feature($feature) == true) {

            BrowseCycles();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddCycle') {

        if (validate_feature($feature) == true) {

            AddCycle();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditCycle') {

        if (validate_feature($feature) == true) {

            EditCycle($_GET['CycleID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteCycle') {

        if (validate_feature($feature) == true) {

            DeleteCycle($_GET['CycleID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseUsers') {

        if (validate_feature($feature) == true) {

            BrowseUsers();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddUser') {

        if (validate_feature($feature) == true) {

            AddUser();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditUser') {

        if (validate_feature($feature) == true) {

            EditUser($_GET['UserID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteUser') {

        if (validate_feature($feature) == true) {

            DeleteUser($_GET['UserID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'ChangePassword') {

        ChangePassword($_SESSION['UserID']);

    } elseif ($feature == 'UpdatePassword') {

        UpdatePassword($_GET['UserID']);

    } elseif ($feature == 'AddUserPicture') {

        if (validate_feature($feature) == true) {

            AddUserPicture($_GET['UserID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteUserPicture') {

        if (validate_feature($feature) == true) {

            DeleteUserPicture($_GET['UserID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseCategories') {

        if (validate_feature($feature) == true) {

            BrowseCategories();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddCategory') {

        if (validate_feature($feature) == true) {

            AddCategory();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditCategory') {

        if (validate_feature($feature) == true) {

            EditCategory($_GET['cid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteCategory') {

        if (validate_feature($feature) == true) {

            DeleteCategory($_GET['cid']);

        } else {

            access_denied();

        }

    }

    html_footer();
} else {
	header('Location: login.php');	
}
