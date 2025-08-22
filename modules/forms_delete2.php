<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include("capstone-db.php");
include("fxns.php");

if (isset($_SESSION['UserID'])) {

    if (isset ($_POST['SubmitDeleteBIR'])) {

        $bid = clean_input2($_POST['bid']);

        // delete from bir
        $sql = "DELETE FROM bir WHERE bid = '$bid'";
        if (query2($sql)) {

            // redirect
            header("Location: ../admin/admin.php?feature=AdminBIR&DeleteBIR=1");
            exit();

        } else {
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete BIR bracket because: </strong><br />
                <b><?php echo mysqli_error($connection) ?></b><br />
                The query was <?php echo $sql ?>.<br />
            </div>
            <?PHP
        }

    }


} else {
	header('Location: login.php');	
}
