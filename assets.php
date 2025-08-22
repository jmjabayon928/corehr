<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['feature'])) {
    $feature = $_GET['feature']; 
} else {
    $feature = 'BrowseAssets';
}

if ($feature == 'BrowseAssets') { $title = 'Browse Company Assets'; $page_num = 1; 
} elseif ($feature == 'ViewAsset') { $title = 'View Asset Details'; $page_num = 1; 
} elseif ($feature == 'AddAsset') { $title = 'Add Company Asset'; $page_num = 1; 
} elseif ($feature == 'EditAsset') { $title = 'Update Company Asset'; $page_num = 1; 
} elseif ($feature == 'DeleteAsset') { $title = 'Delete Company Asset'; $page_num = 1; 
}

include("db.php");
include("html.php");
include("modules/assets_module.php");

if (isset($_SESSION['UserID'])) {
    html_header($title);
    html_sidebar(5, $page_num);
    html_navbar($title);

    if ($feature == 'BrowseAssets') {

        if (validate_feature($feature) == true) {

            BrowseAssets();

        } else {

            access_denied();

        }

    } elseif ($feature == 'ViewAsset') {

        if (validate_feature($feature) == true) {

            ViewAsset($_GET['aid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'AddAsset') {

        if (validate_feature($feature) == true) {

            AddAsset();

        } else {

            access_denied();

        }

    } elseif ($feature == 'EditAsset') {

        if (validate_feature($feature) == true) {

            EditAsset($_GET['aid']);

        } else {

            access_denied();

        }

    } elseif ($feature == 'DeleteAsset') {

        if (validate_feature($feature) == true) {

            DeleteAsset($_GET['aid']);

        } else {

            access_denied();

        }

    }

    html_footer();

} else {
	
    header('Location: login.php');	

}
