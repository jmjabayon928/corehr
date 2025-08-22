<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['feature'])) {
    $feature = $_GET['feature'];

}
else {
    $feature = 'AdminBrowseClients';
}

if ($feature == 'AdminBrowseClients') {
    $title = 'Browse Clients';
    $page_grp = 2;
    $page_num = 1;
}
elseif ($feature == 'AdminClient') {
    $title = 'View Client Details';
    $page_grp = 2;
    $page_num = 1;
}
elseif ($feature == 'AdminAddClient') {
    $title = 'Add Client';
    $page_grp = 2;
    $page_num = 1;
}
elseif ($feature == 'AdminEditClient') {
    $title = 'Update Client';
    $page_grp = 2;
    $page_num = 1;
}
elseif ($feature == 'AdminBIR') {
    $title = 'BIR Tax Table';
    $page_grp = 3;
    $page_num = 1;
}
elseif ($feature == 'AdminAddBIR') {
    $title = 'Add Tax Entry';
    $page_grp = 3;
    $page_num = 1;
}
elseif ($feature == 'AdminEditBIR') {
    $title = 'Update Tax Entry';
    $page_grp = 3;
    $page_num = 1;
}
elseif ($feature == 'AdminDeleteBIR') {
    $title = 'Delete Tax Entry';
    $page_grp = 3;
    $page_num = 1;
}
elseif ($feature == 'AdminSSS') {
    $title = 'SSS Contribution';
    $page_grp = 3;
    $page_num = 2;
}
elseif ($feature == 'AdminAddSSS') {
    $title = 'Add SSS Contribution';
    $page_grp = 3;
    $page_num = 2;
}
elseif ($feature == 'AdminEditSSS') {
    $title = 'Update SSS Contribution';
    $page_grp = 3;
    $page_num = 2;
}
elseif ($feature == 'AdminDeleteSSS') {
    $title = 'Delete SSS Contribution';
    $page_grp = 3;
    $page_num = 2;
}
elseif ($feature == 'AdminPHIC') {
    $title = 'PHIC Contribution';
    $page_grp = 3;
    $page_num = 3;
}
elseif ($feature == 'AdminAddPHIC') {
    $title = 'Add PHIC Contribution';
    $page_grp = 3;
    $page_num = 3;
}
elseif ($feature == 'AdminEditPHIC') {
    $title = 'Update PHIC Contribution';
    $page_grp = 3;
    $page_num = 3;
}
elseif ($feature == 'AdminDeletePHIC') {
    $title = 'Delete PHIC Contribution';
    $page_grp = 3;
    $page_num = 3;
}
elseif ($feature == 'AdminHDMF') {
    $title = 'HDMF Contribution';
    $page_grp = 3;
    $page_num = 4;
}
elseif ($feature == 'AdminAddHDMF') {
    $title = 'Add HDMF Contribution';
    $page_grp = 3;
    $page_num = 4;
}
elseif ($feature == 'AdminEditHDMF') {
    $title = 'Update HDMF Contribution';
    $page_grp = 3;
    $page_num = 4;
}
elseif ($feature == 'AdminDeleteHDMF') {
    $title = 'Delete HDMF Contribution';
    $page_grp = 3;
    $page_num = 4;
}
elseif ($feature == 'AdminRates') {
    $title = 'Work Rates';
    $page_grp = 3;
    $page_num = 5;
}
elseif ($feature == 'AdminAddRates') {
    $title = 'Add Work Rate';
    $page_grp = 3;
    $page_num = 5;
}
elseif ($feature == 'AdminEditRates') {
    $title = 'Update Work Rate';
    $page_grp = 3;
    $page_num = 5;
}
elseif ($feature == 'AdminDeleteRates') {
    $title = 'Delete Work Rate';
    $page_grp = 3;
    $page_num = 5;
}
elseif ($feature == 'AdminHolidays') {
    $title = 'Holidays';
    $page_grp = 3;
    $page_num = 6;
}
elseif ($feature == 'AdminAddHoliday') {
    $title = 'Add Holiday';
    $page_grp = 3;
    $page_num = 6;
}
elseif ($feature == 'AdminEditHoliday') {
    $title = 'Update Holiday';
    $page_grp = 3;
    $page_num = 6;
}
elseif ($feature == 'AdminDeleteHoliday') {
    $title = 'Delete Holiday';
    $page_grp = 3;
    $page_num = 6;
}
elseif ($feature == 'AdminBenefits') {
    $title = 'Types of Benefits';
    $page_grp = 3;
    $page_num = 7;
}
elseif ($feature == 'AdminAddBenefit') {
    $title = 'Add Benefit';
    $page_grp = 3;
    $page_num = 7;
}
elseif ($feature == 'AdminEditBenefit') {
    $title = 'Update Benefit';
    $page_grp = 3;
    $page_num = 7;
}
elseif ($feature == 'AdminDeleteBenefit') {
    $title = 'Delete Benefit';
    $page_grp = 3;
    $page_num = 7;
}
elseif ($feature == 'AdminLeaves') {
    $title = 'Types of Leaves';
    $page_grp = 3;
    $page_num = 8;
}
elseif ($feature == 'AdminAddLeave') {
    $title = 'Add Leave';
    $page_grp = 3;
    $page_num = 8;
}
elseif ($feature == 'AdminEditLeave') {
    $title = 'Update Leave';
    $page_grp = 3;
    $page_num = 8;
}
elseif ($feature == 'AdminDeleteLeave') {
    $title = 'Delete Leave';
    $page_grp = 3;
    $page_num = 8;
}
elseif ($feature == 'AdminWorkingDays') {
    $title = 'Working Days';
    $page_grp = 3;
    $page_num = 9;
}
elseif ($feature == 'AdminAddWorkingDay') {
    $title = 'Add Working Day';
    $page_grp = 3;
    $page_num = 9;
}
elseif ($feature == 'AdminEditWorkingDay') {
    $title = 'Update Working Day';
    $page_grp = 3;
    $page_num = 9;
}
elseif ($feature == 'AdminDeleteWorkingDay') {
    $title = 'Delete Working Day';
    $page_grp = 3;
    $page_num = 9;
}
elseif ($feature == 'AdminUsers') {
    $title = 'System Users';
    $page_grp = 4;
    $page_num = 1;
}

//include("db.php");
include("html.php");
include("../capstone/admin_module.php");

//session_start();

if (isset($_SESSION['UserID'])) {
    html_header($title);
    html_sidebar($page_grp, $page_num);
    html_navbar($title);

    if ($feature == 'AdminBrowseClients') {
        AdminBrowseClients();
    }
    elseif ($feature == 'AdminClient') {
        AdminClient();
    }
    elseif ($feature == 'AdminAddClient') {
        AdminAddClient();
    }
    elseif ($feature == 'AdminEditClient') {
        AdminEditClient();
    }
    elseif ($feature == 'AdminBIR') {
        AdminBIR();
    }
    elseif ($feature == 'AdminAddBIR') {
        AdminAddBIR();
    }
    elseif ($feature == 'AdminEditBIR') {
        AdminEditBIR();
    }
    elseif ($feature == 'AdminDeleteBIR') {
        AdminDeleteBIR();
    }
    elseif ($feature == 'AdminSSS') {
        AdminSSS();
    }
    elseif ($feature == 'AdminAddSSS') {
        AdminAddSSS();
    }
    elseif ($feature == 'AdminEditSSS') {
        AdminEditSSS();
    }
    elseif ($feature == 'AdminDeleteSSS') {
        AdminDeleteSSS();
    }
    elseif ($feature == 'AdminPHIC') {
        AdminPHIC();
    }
    elseif ($feature == 'AdminAddPHIC') {
        AdminAddPHIC();
    }
    elseif ($feature == 'AdminEditPHIC') {
        AdminEditPHIC();
    }
    elseif ($feature == 'AdminDeletePHIC') {
        AdminDeletePHIC();
    }
    elseif ($feature == 'AdminHDMF') {
        AdminHDMF();
    }
    elseif ($feature == 'AdminAddHDMF') {
        AdminAddHDMF();
    }
    elseif ($feature == 'AdminEditHDMF') {
        AdminEditHDMF();
    }
    elseif ($feature == 'AdminDeleteHDMF') {
        AdminDeleteHDMF();
    }
    elseif ($feature == 'AdminRates') {
        AdminRates();
    }
    elseif ($feature == 'AdminAddRates') {
        AdminAddRates();
    }
    elseif ($feature == 'AdminEditRates') {
        AdminEditRates();
    }
    elseif ($feature == 'AdminDeleteRates') {
        AdminDeleteRates();
    }
    elseif ($feature == 'AdminHolidays') {
        AdminHolidays();
    }
    elseif ($feature == 'AdminAddHoliday') {
        AdminAddHoliday();
    }
    elseif ($feature == 'AdminEditHoliday') {
        AdminEditHoliday();
    }
    elseif ($feature == 'AdminDeleteHoliday') {
        AdminDeleteHoliday();
    }
    elseif ($feature == 'AdminBenefits') {
        AdminBenefits();
    }
    elseif ($feature == 'AdminAddBenefit') {
        AdminAddBenefit();
    }
    elseif ($feature == 'AdminEditBenefit') {
        AdminEditBenefit();
    }
    elseif ($feature == 'AdminDeleteBenefit') {
        AdminDeleteBenefit();
    }
    elseif ($feature == 'AdminLeaves') {
        AdminLeaves();
    }
    elseif ($feature == 'AdminAddLeave') {
        AdminAddLeave();
    }
    elseif ($feature == 'AdminEditLeave') {
        AdminEditLeave();
    }
    elseif ($feature == 'AdminDeleteLeave') {
        AdminDeleteLeave();
    }
    elseif ($feature == 'AdminWorkingDays') {
        AdminWorkingDays();
    }
    elseif ($feature == 'AdminAddWorkingDay') {
        AdminAddWorkingDay();
    }
    elseif ($feature == 'AdminEditWorkingDay') {
        AdminEditWorkingDay();
    }
    elseif ($feature == 'AdminDeleteWorkingDay') {
        AdminDeleteWorkingDay();
    }
    elseif ($feature == 'AdminUsers') {
        AdminUsers();
    }

    html_footer();
}
else {
    header('Location: login.php');

}
