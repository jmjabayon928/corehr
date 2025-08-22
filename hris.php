<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['feature'])) {
    $feature = $_GET['feature']; 
} else {
    $feature = 'BrowseEmployees';
}

if ($feature == 'BrowseEmployees') { $title = 'Browse Employees'; $page_num = 1; 
} elseif ($feature == 'AddEmployee') { $title = 'Add Employee'; $page_num = 1; 
} elseif ($feature == 'EditEmployee') { $title = 'Update Employee'; $page_num = 1; 
} elseif ($feature == 'DeleteEmployee') { $title = 'Delete Employee'; $page_num = 1; 
} elseif ($feature == 'ViewEmployee') { $title = 'View Employee Details'; $page_num = 1; 
} elseif ($feature == 'AddEmployeePhoto') { $title = 'Add Employee Photo'; $page_num = 1; 
} elseif ($feature == 'DeleteEmployeePhoto') { $title = 'Delete Employee Photo'; $page_num = 1; 
} elseif ($feature == 'AddBank') { $title = 'Add Employee Bank Details'; $page_num = 1; 
} elseif ($feature == 'EditBank') { $title = 'Update Employee Bank Details'; $page_num = 1; 
} elseif ($feature == 'AddEmployeePDS') { $title = 'Add Employee Personal Data'; $page_num = 1; 
} elseif ($feature == 'EditEmployeePDS') { $title = 'Update'; $page_num = 1; 
} elseif ($feature == 'AddEmergencyContact') { $title = 'Add Emergency Contact Person'; $page_num = 1; 
} elseif ($feature == 'EditEmergencyContact') { $title = 'Update Emergency Contact Person'; $page_num = 1; 
} elseif ($feature == 'AddFamilyBackground') { $title = 'Add Employee Family Background'; $page_num = 1; 
} elseif ($feature == 'EditFamilyBackground') { $title = 'Update Employee Family Background'; $page_num = 1; 
} elseif ($feature == 'AddDependent') { $title = 'Add Employee Dependent'; $page_num = 1; 
} elseif ($feature == 'EditDependent') { $title = 'Update Employee Dependent'; $page_num = 1; 
} elseif ($feature == 'DeleteDependent') { $title = 'Delete Employee Dependent'; $page_num = 1; 
} elseif ($feature == 'AddEducation') { $title = 'Add Employee Educational Background'; $page_num = 1; 
} elseif ($feature == 'EditEducation') { $title = 'Update Employee Educational Background'; $page_num = 1; 
} elseif ($feature == 'DeleteEducation') { $title = 'Delete Employee Educational Background'; $page_num = 1; 
} elseif ($feature == 'AddWorkExperience') { $title = 'Add Employee Work Experience'; $page_num = 1; 
} elseif ($feature == 'EditWorkExperience') { $title = 'Update Employee Work Experience'; $page_num = 1; 
} elseif ($feature == 'DeleteWorkExperience') { $title = 'Delete Employee Work Experience'; $page_num = 1; 
} elseif ($feature == 'AddTraining') { $title = 'Add Employee Training'; $page_num = 1; 
} elseif ($feature == 'EditTraining') { $title = 'Update Employee Training'; $page_num = 1; 
} elseif ($feature == 'DeleteTraining') { $title = 'Delete Employee Training'; $page_num = 1; 
} elseif ($feature == 'AddRestDay') { $title = 'Add Employee Rest Day'; $page_num = 1; 
} elseif ($feature == 'DeleteRestDay') { $title = 'Delete Employee Rest Day'; $page_num = 1; 
} elseif ($feature == 'Add201Attachment') { $title = 'Add Employee Attachment'; $page_num = 1; 
} elseif ($feature == 'View201Attachment') { $title = 'View Employee Attachment'; $page_num = 1; 
} elseif ($feature == 'Edit201Attachment') { $title = 'Update Employee Attachment'; $page_num = 1; 
} elseif ($feature == 'Delete201Attachment') { $title = 'Delete Employee Attachment'; $page_num = 1; 
} elseif ($feature == 'BrowsePromotions') { $title = 'Browse Employee Promotions'; $page_num = 2; 
} elseif ($feature == 'AddPromotion') { $title = 'Add Employee Promotion'; $page_num = 2; 
} elseif ($feature == 'EditPromotion') { $title = 'Update Employee Promotion'; $page_num = 2; 
} elseif ($feature == 'DeletePromotion') { $title = 'Delete Employee Promotion'; $page_num = 2; 
} elseif ($feature == 'BrowseSeparations') { $title = 'Browse Employee Separations'; $page_num = 3; 
} elseif ($feature == 'AddSeparation') { $title = 'Add Employee Separation'; $page_num = 3; 
} elseif ($feature == 'EditSeparation') { $title = 'Edit Employee Separation'; $page_num = 3; 
} elseif ($feature == 'DeleteSeparation') { $title = 'Delete Employee Separation'; $page_num = 3; 
} elseif ($feature == 'BrowseActions') { $title = 'Browse Disciplinary Actions'; $page_num = 4; 
} elseif ($feature == 'AddAction') { $title = 'Add Disciplinary Action'; $page_num = 4; 
} elseif ($feature == 'EditAction') { $title = 'Update Disciplinary Action'; $page_num = 4; 
} elseif ($feature == 'DeleteAction') { $title = 'Delete Disciplinary Action'; $page_num = 4; 
}

include("db.php");
include("html.php");
include("modules/hris_module.php");

//session_start();

if (isset($_SESSION['UserID'])) {
    html_header($title);
    html_sidebar('2', $page_num);
    html_navbar($title);

    if ($feature == 'BrowseEmployees') {

        if (validate_feature($feature) == true) {

            BrowseEmployees();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddEmployee') {

        if (validate_feature($feature) == true) {

            AddEmployee();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditEmployee') {

        if (validate_feature($feature) == true) {

            EditEmployee($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteEmployee') {

        if (validate_feature($feature) == true) {

            DeleteEmployee($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewEmployee') {

        if (validate_feature($feature) == true) {

            ViewEmployee($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddEmployeePhoto') {

        if (validate_feature($feature) == true) {

            AddEmployeePhoto($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteEmployeePhoto') {

        if (validate_feature($feature) == true) {

            DeleteEmployeePhoto($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddBank') {

        if (validate_feature($feature) == true) {

            AddBank($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditBank') {

        if (validate_feature($feature) == true) {

            EditBank($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddEmployeePDS') {

        if (validate_feature($feature) == true) {

            AddEmployeePDS($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditEmployeePDS') {

        if (validate_feature($feature) == true) {

            EditEmployeePDS($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddEmergencyContact') {

        if (validate_feature($feature) == true) {

            AddEmergencyContact($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditEmergencyContact') {

        if (validate_feature($feature) == true) {

            EditEmergencyContact($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddFamilyBackground') {

        if (validate_feature($feature) == true) {

            AddFamilyBackground($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditFamilyBackground') {

        if (validate_feature($feature) == true) {

            EditFamilyBackground($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddDependent') {

        if (validate_feature($feature) == true) {

            AddDependent($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditDependent') {

        if (validate_feature($feature) == true) {

            EditDependent($_GET['did']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteDependent') {

        if (validate_feature($feature) == true) {

            DeleteDependent($_GET['did']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddEducation') {

        if (validate_feature($feature) == true) {

            AddEducation($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditEducation') {

        if (validate_feature($feature) == true) {

            EditEducation($_GET['sid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteEducation') {

        if (validate_feature($feature) == true) {

            DeleteEducation($_GET['sid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddWorkExperience') {

        if (validate_feature($feature) == true) {

            AddWorkExperience($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditWorkExperience') {

        if (validate_feature($feature) == true) {

            EditWorkExperience($_GET['eeid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteWorkExperience') {

        if (validate_feature($feature) == true) {

            DeleteWorkExperience($_GET['eeid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddTraining') {

        if (validate_feature($feature) == true) {

            AddTraining($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditTraining') {

        if (validate_feature($feature) == true) {

            EditTraining($_GET['tid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteTraining') {

        if (validate_feature($feature) == true) {

            DeleteTraining($_GET['tid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddRestDay') {

        if (validate_feature($feature) == true) {

            AddRestDay($_GET['EmployeeID'], $_GET['ryear'], $_GET['rmonth']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteRestDay') {

        if (validate_feature($feature) == true) {

            DeleteRestDay($_GET['EmployeeID'], $_GET['ryear'], $_GET['rmonth']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'Add201Attachment') {

        if (validate_feature($feature) == true) {

            Add201Attachment($_GET['EmployeeID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'View201Attachment') {

        if (validate_feature($feature) == true) {

            View201Attachment($_GET['aid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'Edit201Attachment') {

        if (validate_feature($feature) == true) {

            Edit201Attachment($_GET['aid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'Delete201Attachment') {

        if (validate_feature($feature) == true) {

            Delete201Attachment($_GET['aid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowsePromotions') {

        if (validate_feature($feature) == true) {

            BrowsePromotions();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddPromotion') {

        if (validate_feature($feature) == true) {

            AddPromotion();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditPromotion') {

        if (validate_feature($feature) == true) {

            EditPromotion($_GET['epid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeletePromotion') {

        if (validate_feature($feature) == true) {

            DeletePromotion($_GET['epid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseSeparations') {

        if (validate_feature($feature) == true) {

            BrowseSeparations();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddSeparation') {

        if (validate_feature($feature) == true) {

            AddSeparation();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditSeparation') {

        if (validate_feature($feature) == true) {

            EditSeparation($_GET['sid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteSeparation') {

        if (validate_feature($feature) == true) {

            DeleteSeparation($_GET['sid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseActions') {

        if (validate_feature($feature) == true) {

            BrowseActions();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddAction') {

        if (validate_feature($feature) == true) {

            AddAction();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditAction') {

        if (validate_feature($feature) == true) {

            EditAction($_GET['did']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteAction') {

        if (validate_feature($feature) == true) {

            DeleteAction($_GET['did']);

        } else {

            access_denied();

        }

    }

    html_footer();
} else {
	header('Location: login.php');	
}
