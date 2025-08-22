<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['feature'])) {
    $feature = $_GET['feature']; 
} else {
    $feature = 'BrowseAttendance';
}

if ($feature == 'BrowseAttendance') { $title = 'Browse Attendance'; $page_num = 1; 
} elseif ($feature == 'ViewAttendance') { $title = 'View Attendance Details'; $page_num = 1; 
} elseif ($feature == 'AddAttendance') { $title = 'Add Attendance'; $page_num = 1; 
} elseif ($feature == 'AddMassAttendance') { $title = 'Add Mass Attendance'; $page_num = 1; 
} elseif ($feature == 'EditAttendance') { $title = 'Update Attendance'; $page_num = 1; 
} elseif ($feature == 'DeleteAttendance') { $title = 'Delete Attendance'; $page_num = 1; 
} elseif ($feature == 'BrowseOutputs') { $title = 'Browse Output'; $page_num = 2; 
} elseif ($feature == 'ViewOutput') { $title = 'View Output Details'; $page_num = 2; 
} elseif ($feature == 'AddOutput') { $title = 'Add Output'; $page_num = 2; 
} elseif ($feature == 'DeleteOutput') { $title = 'Delete Output'; $page_num = 2; 
} elseif ($feature == 'AddOutputEntry') { $title = 'Add Output Entry'; $page_num = 2; 
} elseif ($feature == 'EditOutputEntry') { $title = 'Update Output Entry'; $page_num = 2; 
} elseif ($feature == 'DeleteOutputEntry') { $title = 'Delete Output Entry'; $page_num =2; 
} elseif ($feature == 'BrowseOvertime') { $title = 'Browse Overtime'; $page_num = 3; 
} elseif ($feature == 'ViewOvertime') { $title = 'View Overtime Details'; $page_num = 3; 
} elseif ($feature == 'AddOvertime') { $title = 'Add Overtime'; $page_num = 3; 
} elseif ($feature == 'EditOvertime') { $title = 'Edit Overtime'; $page_num = 3; 
} elseif ($feature == 'DeleteOvertime') { $title = 'Delete Overtime'; $page_num = 3; 
} elseif ($feature == 'BrowseLeaveApplications') { $title = 'Browse Leave Applications'; $page_num = 4; 
} elseif ($feature == 'ViewLeaveApplication') { $title = 'View Leave Application Details'; $page_num = 4; 
} elseif ($feature == 'AddLeaveApplication') { $title = 'Add Leave Application'; $page_num = 4; 
} elseif ($feature == 'EditLeaveApplication') { $title = 'Update Leave Application'; $page_num = 4; 
} elseif ($feature == 'DeleteLeaveApplication') { $title = 'Delete Leave Application'; $page_num = 4; 
} elseif ($feature == 'ApproveLeaveApplication') { $title = 'Approve Leave Application'; $page_num = 4; 
} elseif ($feature == 'BrowseLeaveCredits') { $title = 'Browse Leave Credits'; $page_num = 5; 
} elseif ($feature == 'AddLeaveCredits') { $title = 'Add Leave Credits'; $page_num = 5; 
} elseif ($feature == 'EditLeaveCredits') { $title = 'Update Leave Credits'; $page_num = 5; 
} elseif ($feature == 'DeleteLeaveCredits') { $title = 'Delete Leave Credits'; $page_num = 5; 
} elseif ($feature == 'BrowseLoans') { $title = 'Browse Employee Loans'; $page_num = 6; 
} elseif ($feature == 'ViewLoan') { $title = 'View Employee Loan Details'; $page_num = 6; 
} elseif ($feature == 'AddLoan') { $title = 'Add Employee Loan'; $page_num = 6; 
} elseif ($feature == 'EditLoan') { $title = 'Update Employee Loan'; $page_num = 6; 
} elseif ($feature == 'DeleteLoan') { $title = 'Delete Employee Loan'; $page_num = 8; 
} elseif ($feature == 'BrowseDisbursements') { $title = 'Browse Employee Disbursements'; $page_num = 7; 
} elseif ($feature == 'ViewDisbursement') { $title = 'View Employee Disbursement Details'; $page_num = 7; 
} elseif ($feature == 'AddDisbursement') { $title = 'Add Employee Disbursement'; $page_num = 7; 
} elseif ($feature == 'EditDisbursement') { $title = 'Update Employee Disbursement'; $page_num = 7; 
} elseif ($feature == 'DeleteDisbursement') { $title = 'Delete Employee Disbursement'; $page_num = 7; 
} elseif ($feature == 'AddDisbursementEntry') { $title = 'Add Disbursement Entry'; $page_num = 7; 
} elseif ($feature == 'EditDisbursementEntry') { $title = 'Update Disbursement Entry'; $page_num = 7; 
} elseif ($feature == 'DeleteDisbursementEntry') { $title = 'Delete Disbursement Entry'; $page_num = 7; 
} elseif ($feature == 'BrowseBenefits') { $title = 'Browse Employee Benefits'; $page_num = 8; 
} elseif ($feature == 'AddBenefit') { $title = 'Add Employee Benefit'; $page_num = 8; 
} elseif ($feature == 'EditBenefit') { $title = 'Update Employee Benefit'; $page_num = 8; 
} elseif ($feature == 'DeleteBenefit') { $title = 'Delete Employee Benefit'; $page_num = 8; 
} elseif ($feature == 'BrowseAdjustments') { $title = 'Browse Payroll Adjustments'; $page_num = 9; 
} elseif ($feature == 'ViewAdjustment') { $title = 'View Adjustment Details'; $page_num = 9; 
} elseif ($feature == 'AddAdjustment') { $title = 'Add Payroll Adjustment'; $page_num = 9; 
} elseif ($feature == 'EditAdjustment') { $title = 'Update Payroll Adjustment'; $page_num = 9; 
} elseif ($feature == 'DeleteAdjustment') { $title = 'Delete Payroll Adjustment'; $page_num = 9; 
} elseif ($feature == 'BrowseContributions') { $title = 'Government Contributions'; $page_num = 10; 
} elseif ($feature == 'BrowsePayrolls') { $title = 'Browse Payrolls'; $page_num = 11; 
} elseif ($feature == 'ViewPayroll') { $title = 'View Payroll Details'; $page_num = 11; 
} elseif ($feature == 'DeletePayroll') { $title = 'Delete Payroll'; $page_num = 11; 
} elseif ($feature == 'PreparePayroll') { $title = 'Prepare Payroll'; $page_num = 11; 
} elseif ($feature == 'ApprovePayroll') { $title = 'Approve Payroll'; $page_num = 11; 
} elseif ($feature == 'PayrollReports') { $title = 'View Payroll Reports'; $page_num = 12; 
}

include("db.php");
include("html.php");
include("modules/payroll_module.php");

//session_start();

if (isset($_SESSION['UserID'])) {
    html_header($title);
    html_sidebar(3, $page_num);
    html_navbar($title);

    if ($feature == 'BrowseAttendance') {

        if (validate_feature($feature) == true) {

            BrowseAttendance();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewAttendance') {

        if (validate_feature($feature) == true) {

            ViewAttendance($_GET['aid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddMassAttendance') {

        if (validate_feature($feature) == true) {

            AddMassAttendance();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddAttendance') {

        if (validate_feature($feature) == true) {

            AddAttendance();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditAttendance') {

        if (validate_feature($feature) == true) {

            EditAttendance($_GET['aid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteAttendance') {

        if (validate_feature($feature) == true) {

            DeleteAttendance($_GET['aid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseOutputs') {

        if (validate_feature($feature) == true) {

            BrowseOutputs();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewOutput') {

        if (validate_feature($feature) == true) {

            ViewOutput($_GET['oid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddOutput') {

        if (validate_feature($feature) == true) {

            AddOutput();

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteOutput') {

        if (validate_feature($feature) == true) {

            DeleteOutput($_GET['oid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddOutputEntry') {

        if (validate_feature($feature) == true) {

            AddOutputEntry($_GET['oid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditOutputEntry') {

        if (validate_feature($feature) == true) {

            EditOutputEntry($_GET['odid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteOutputEntry') {

        if (validate_feature($feature) == true) {

            DeleteOutputEntry($_GET['odid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseOvertime') {

        if (validate_feature($feature) == true) {

            BrowseOvertime();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewOvertime') {

        if (validate_feature($feature) == true) {

            ViewOvertime($_GET['eoid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddOvertime') {

        if (validate_feature($feature) == true) {

            AddOvertime();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditOvertime') {

        if (validate_feature($feature) == true) {

            EditOvertime($_GET['eoid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteOvertime') {

        if (validate_feature($feature) == true) {

            DeleteOvertime($_GET['eoid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseLeaveApplications') {

        if (validate_feature($feature) == true) {

            BrowseLeaveApplications();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewLeaveApplication') {

        if (validate_feature($feature) == true) {

            ViewLeaveApplication($_GET['elid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddLeaveApplication') {

        if (validate_feature($feature) == true) {

            AddLeaveApplication();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditLeaveApplication') {

        if (validate_feature($feature) == true) {

            EditLeaveApplication($_GET['elid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteLeaveApplication') {

        if (validate_feature($feature) == true) {

            DeleteLeaveApplication($_GET['elid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'ApproveLeaveApplication') {

        if (validate_feature($feature) == true) {

            ApproveLeaveApplication($_GET['elid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseLeaveCredits') {

        if (validate_feature($feature) == true) {

            BrowseLeaveCredits();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddLeaveCredits') {

        if (validate_feature($feature) == true) {

            AddLeaveCredits();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditLeaveCredits') {

        if (validate_feature($feature) == true) {

            EditLeaveCredits();

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteLeaveCredits') {

        if (validate_feature($feature) == true) {

            DeleteLeaveCredits();

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseLoans') {

        if (validate_feature($feature) == true) {

            BrowseLoans();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewLoan') {

        if (validate_feature($feature) == true) {

            ViewLoan($_GET['lid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddLoan') {

        if (validate_feature($feature) == true) {

            AddLoan();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditLoan') {

        if (validate_feature($feature) == true) {

            EditLoan($_GET['lid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteLoan') {

        if (validate_feature($feature) == true) {

            DeleteLoan($_GET['lid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseBenefits') {

        if (validate_feature($feature) == true) {

            BrowseBenefits();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddBenefit') {

        if (validate_feature($feature) == true) {

            AddBenefit();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditBenefit') {

        if (validate_feature($feature) == true) {

            EditBenefit($_GET['eaid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteBenefit') {

        if (validate_feature($feature) == true) {

            DeleteBenefit($_GET['eaid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseDisbursements') {

        if (validate_feature($feature) == true) {

            BrowseDisbursements();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewDisbursement') {

        if (validate_feature($feature) == true) {

            ViewDisbursement($_GET['did']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddDisbursement') {

        if (validate_feature($feature) == true) {

            AddDisbursement();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditDisbursement') {

        if (validate_feature($feature) == true) {

            EditDisbursement($_GET['did']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteDisbursement') {

        if (validate_feature($feature) == true) {

            DeleteDisbursement($_GET['did']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddDisbursementEntry') {

        if (validate_feature($feature) == true) {

            AddDisbursementEntry($_GET['did']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditDisbursementEntry') {

        if (validate_feature($feature) == true) {

            EditDisbursementEntry($_GET['ddid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteDisbursementEntry') {

        if (validate_feature($feature) == true) {

            DeleteDisbursementEntry($_GET['ddid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseAdjustments') {

        if (validate_feature($feature) == true) {

            BrowseAdjustments();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewAdjustment') {

        if (validate_feature($feature) == true) {

            ViewAdjustment($_GET['PAID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddAdjustment') {

        if (validate_feature($feature) == true) {

            AddAdjustment();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditAdjustment') {

        if (validate_feature($feature) == true) {

            EditAdjustment($_GET['PAID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteAdjustment') {

        if (validate_feature($feature) == true) {

            DeleteAdjustment($_GET['PAID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseContributions') {

        if (validate_feature($feature) == true) {

            BrowseContributions();

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowsePayrolls') {

        if (validate_feature($feature) == true) {

            BrowsePayrolls();

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeletePayroll') {

        if (validate_feature($feature) == true) {

            DeletePayroll($_GET['pid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewPayroll') {

        if (validate_feature($feature) == true) {

            ViewPayroll($_GET['pid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'PreparePayroll') {

        if (validate_feature($feature) == true) {

            PreparePayroll();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ApprovePayroll') {

        if (validate_feature($feature) == true) {

            ApprovePayroll($_GET['pid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'PayrollReports') {

        if (validate_feature($feature) == true) {

            PayrollReports();

        } else {

            access_denied();

        }

    }

    html_footer();
} else {
	header('Location: login.php');	
}

