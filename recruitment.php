<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['feature'])) {
    $feature = $_GET['feature']; 
} else {
    $feature = 'OrganizationalStructure';
}

if ($feature == 'OrganizationalStructure') { $title = 'View Organization Structure'; $page_num = 1; 
} elseif ($feature == 'AddStructure') { $title = 'Add Department Structure'; $page_num = 1; 
} elseif ($feature == 'UpdateStructure') { $title = 'Update Department Structure'; $page_num = 1; 
} elseif ($feature == 'DeleteStructure') { $title = 'Delete Department Structure'; $page_num = 1; 
} elseif ($feature == 'AddDepartment') { $title = 'Add Department'; $page_num = 1; 
} elseif ($feature == 'EditDepartment') { $title = 'Update Department'; $page_num = 1; 
} elseif ($feature == 'DeleteDepartment') { $title = 'Delete Department'; $page_num = 1; 
} elseif ($feature == 'BrowseRequisitions') { $title = 'Browse Personnel Requests'; $page_num = 2; 
} elseif ($feature == 'FilteredRequests') { $title = 'Browse Personnel Requests'; $page_num = 2; 
} elseif ($feature == 'PositionRequests') { $title = 'Browse Personnel Requests'; $page_num = 2; 
} elseif ($feature == 'ViewRequisition') { $title = 'View Personnel Request Details'; $page_num = 2; 
} elseif ($feature == 'AddRequisition') { $title = 'Add Personnel Request'; $page_num = 2; 
} elseif ($feature == 'EditRequisition') { $title = 'Update Personnel Request'; $page_num = 2; 
} elseif ($feature == 'DeleteRequisition') { $title = 'Delete Personnel Request'; $page_num = 2; 
} elseif ($feature == 'BrowsePostings') { $title = 'Browse Job Postings'; $page_num = 3; 
} elseif ($feature == 'ViewPosting') { $title = 'View Job Posting Details'; $page_num = 3; 
} elseif ($feature == 'BrowseApplications') { $title = 'Browse Applications'; $page_num = 4; 
} elseif ($feature == 'NewApplications') { $title = 'Browse New Applications'; $page_num = 4; 
} elseif ($feature == 'EndorsedApplications') { $title = 'Browse Endorsed Applications'; $page_num = 4; 
} elseif ($feature == 'ViewApplication') { $title = 'View Application Details'; $page_num = 4; 
} elseif ($feature == 'UpdateApplication') { $title = 'Update Application Results'; $page_num = 4; 
} elseif ($feature == 'ApproveApplication') { $title = 'Endorse Application'; $page_num = 4; 
} elseif ($feature == 'BrowseApplicants') { $title = 'Approve Applicants'; $page_num = 5; 
} elseif ($feature == 'ViewApplicant') { $title = 'View Applicant Details'; $page_num = 5; 
} elseif ($feature == 'BrowseHirings') { $title = 'Browse Hirings'; $page_num = 6; 
}

include("db.php");
include("html.php");
include("modules/recruitment_module.php");

//session_start();

if (isset($_SESSION['UserID'])) {
    html_header($title);
    html_sidebar(4, $page_num);
    html_navbar($title);

    if ($feature == 'OrganizationalStructure') {

        if (validate_feature($feature) == true) {

            OrganizationalStructure();

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddStructure') {

        if (validate_feature($feature) == true) {

            AddStructure();

        } else {

            access_denied();

        }

    } elseif ($feature == 'UpdateStructure') {

        if (validate_feature($feature) == true) {

            UpdateStructure();

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteStructure') {

        if (validate_feature($feature) == true) {

            DeleteStructure();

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

            EditDepartment();

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteDepartment') {

        if (validate_feature($feature) == true) {

            DeleteDepartment();

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseRequisitions') {

        if (validate_feature($feature) == true) {

            BrowseRequisitions();

        } else {

            access_denied();

        }

    } elseif ($feature == 'FilteredRequests') {

        if (validate_feature($feature) == true) {

            FilteredRequests();

        } else {

            access_denied();

        }

    } elseif ($feature == 'PositionRequests') {

        if (validate_feature($feature) == true) {

            PositionRequests();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewRequisition') {

        if (validate_feature($feature) == true) {

            ViewRequisition($_GET['RequestID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddRequisition') {

        if (validate_feature($feature) == true) {

            AddRequisition();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditRequisition') {

        if (validate_feature($feature) == true) {

            EditRequisition($_GET['RequestID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteRequisition') {

        if (validate_feature($feature) == true) {

            DeleteRequisition($_GET['RequestID']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowsePostings') {

        if (validate_feature($feature) == true) {

            BrowsePostings();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewPosting') {

        if (validate_feature($feature) == true) {

            ViewPosting();

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseApplications') {

        if (validate_feature($feature) == true) {

            BrowseApplications();

        } else {

            access_denied();

        }

    } elseif ($feature == 'NewApplications') {

        if (validate_feature($feature) == true) {

            NewApplications();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EndorsedApplications') {

        if (validate_feature($feature) == true) {

            EndorsedApplications();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewApplication') {

        if (validate_feature($feature) == true) {

            ViewApplication($_GET['aid']); 

        } else {

            access_denied();

        }

    } elseif ($feature == 'UpdateApplication') {

        if (validate_feature($feature) == true) {

            UpdateApplication($_GET['aid']); 

        } else {

            access_denied();

        }
    } elseif ($feature == 'ApproveApplication') {

        if (validate_feature($feature) == true) {

            ApproveApplication($_GET['aid']); 

        } else {

            access_denied();

        }


    } elseif ($feature == 'BrowseApplicants') {

        if (validate_feature($feature) == true) {

            BrowseApplicants();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewApplicant') {

        if (validate_feature($feature) == true) {

            ViewApplicant();

        } else {

            access_denied();

        }

    } elseif ($feature == 'BrowseHirings') {

        if (validate_feature($feature) == true) {

            BrowseHirings();

        } else {

            access_denied();

        }

    }

    html_footer();
} else {
	header('Location: login.php');	
}
