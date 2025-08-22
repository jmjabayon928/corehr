<?php

include("db.php");
include("fxns.php");
include("html.php");
define('PAGE', 'manual.php'); 

session_start();

if (isset($_SESSION['UserID'])) {
    html_header('iHire Users\' Manual');
    html_sidebar('7', PAGE);
    html_navbar('iHire Users\' Manual');

    if (isset($_GET['feature'])) {
        $feature = $_GET['feature']; 
    } else {
        $feature = 'iHireManual';
    }

    if ($feature == 'iHireManual') {

        ?>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                    <div class="card-icon">
                    <i class="material-icons">book</i>
                    </div>
                    <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">CoreHR Users' Manual</h3>
                </div>
                <div class="card-body">
                    <object data="CoreHR-Users-Manual.pdf" type="application/pdf" width="100%" height="800">
                    <p><b>Example fallback content</b>: This browser does not support PDFs. Please download the PDF to view it: 
                    <a href="<?php echo $row[1] ?>">Download PDF</a>.</p>
                    </object>
                </div>
            </div>
        </div>
        <?php

    } elseif ($feature == '') {

        if (validate_feature($feature) == true) {

        } else {

            access_denied();

        }

    }

    html_footer();
} else {
	header('Location: login.php');	
}
