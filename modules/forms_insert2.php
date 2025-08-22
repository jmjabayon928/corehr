<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include("capstone-db.php");
include("fxns.php");

if (isset($_SESSION['UserID'])) {

    if (isset ($_POST['SubmitAddClient'])) {

        $BusinessName = clean_input2($_POST['BusinessName']);
        $BusinessNature = clean_input2($_POST['BusinessNature']);
        $ContactPerson = clean_input2($_POST['ContactPerson']);
        $BusinessAddress = clean_input2($_POST['BusinessAddress']);
        $ContactNumbers = clean_input2($_POST['ContactNumbers']);
        $BusinessEmail = clean_input2($_POST['BusinessEmail']);
        $FBPage = clean_input2($_POST['FBPage']);
        $WebSite = clean_input2($_POST['WebSite']);
        $DateApproved = clean_input2($_POST['DateApproved']);
        $MaxUsers = clean_input2($_POST['MaxUsers']);
        $MaxEmployees = clean_input2($_POST['MaxEmployees']);
        $PaymentDetails = clean_input2($_POST['PaymentDetails']);
        $ValidUntil = clean_input2($_POST['ValidUntil']);

        // check if BusinessName is given
        if ($BusinessName != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the Business Name."; }
        // check if BusinessNature is given
        if ($BusinessNature != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the Business Nature."; }
        // check if ContactPerson is given
        if ($ContactPerson != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the Contact Person."; }
        // check if BusinessAddress is given
        if ($BusinessAddress != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the Business Address."; }
        // check if ContactNumbers is given
        if ($ContactNumbers != '') { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the Contact Numbers."; }
        // check if BusinessEmail is given
        if ($BusinessEmail != '') { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please enter the Business Email."; }
        // check if DateApproved is given
        if ($DateApproved != '') { $g = TRUE; } 
        else { $g = FALSE; $message[] = "Please enter the Date of Approval."; }
        // check if MaxUsers is given
        if ($MaxUsers != '') { $h = TRUE; } 
        else { $h = FALSE; $message[] = "Please enter the Maximum number of Users allowed."; }
        // check if MaxEmployees is given
        if ($MaxEmployees != '') { $i = TRUE; } 
        else { $i = FALSE; $message[] = "Please enter the Maximum number of Employees allowed."; }
        // check if PaymentDetails is given
        if ($PaymentDetails != '') { $j = TRUE; } 
        else { $j = FALSE; $message[] = "Please enter the Payment Details."; }
        // check if ValidUntil is given
        if ($ValidUntil != '') { $k = TRUE; } 
        else { $k = FALSE; $message[] = "Please enter the validity date."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e && $f && $g && $h && $i && $j && $k ) {
            // check for double entry first
            $sql = "SELECT ClientID FROM clients WHERE BusinessName = '$BusinessName' OR BusinessEmail = '$BusinessEmail'";
            $res = query2($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?><div class="alert alert-danger alert-dismissible fade in" role="alert"><strong>A record already exists! </strong></div><?php
            } else {
                // INSERT INTO TABLE                
                $sql = "INSERT INTO clients( 
                            BusinessName, BusinessNature, ContactPerson, BusinessAddress, ContactNumbers, 
                            BusinessEmail, FBPage, WebSite, EmployeesNum, DateApproved, 
                            LastLogin, MaxUsers, MaxEmployees, PaymentDetails, ValidUntil ) 
                        VALUES( 
                            '$BusinessName', '$BusinessNature', '$ContactPerson', '$BusinessAddress', '$ContactNumbers',
                            '$BusinessEmail', '$FBPage', '$WebSite', '0', '$DateApproved',
                            NULL, '$MaxUsers', '$MaxEmployees', '$PaymentDetails', '$ValidUntil' )";
                if (query2($sql)) {

                    header("Location: ../admin/admin.php?feature=AdminBrowseClients&AddClient=1");
                    exit();

                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add client because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../admin/admin.php?feature=AdminAddClient&serialized_message=".$serialized_message
                ."&BusinessName=".$BusinessName."&BusinessNature=".$BusinessNature."&ContactPerson=".$ContactPerson."&BusinessAddress="
                .$BusinessAddress."&ContactNumbers=".$ContactNumbers."&BusinessEmail=".$BusinessEmail."&FBPage=".$FBPage."&WebSite=".$WebSite
                ."&DateApproved=".$DateApproved."&MaxUsers=".$MaxUsers."&MaxEmployees=".$MaxEmployees."&PaymentDetails=".$PaymentDetails."&ValidUntil=".$ValidUntil);
            exit();
        }

    }

    if (isset ($_POST['SubmitAddBIR'])) {

        $byear = clean_input2($_POST['byear']);
        $mid = clean_input2($_POST['mid']);
        $min = clean_input2($_POST['min']);
        $max = clean_input2($_POST['max']);
        $tax = clean_input2($_POST['tax']);
        $excess_mul = clean_input2($_POST['excess_mul']);

        // check if byear is given
        if ($byear != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the Taxation year."; }
        // check if mid is given
        if ($mid != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please select from the list of taxation modes."; }
        // check if min is given
        if ($min != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the lower limit."; }
        // check if max is given
        if ($max != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the upper limit."; }
        // check if tax is given
        if ($tax != '') { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the base tax."; }
        // check if excess_mul is given
        if ($excess_mul != '') { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please enter the tax multiplier."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e && $f ) {
            // check for double entry first
            $sql = "SELECT bid FROM bir WHERE byear = '$byear' AND mid = '$mid' AND min = '$min' AND max = '$max'";
            $res = query2($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?><div class="alert alert-danger alert-dismissible fade in" role="alert"><strong>A record already exists! </strong></div><?php
            } else {
                // INSERT INTO TABLE                
                $sql = "INSERT INTO bir( byear, mid, min, max, tax, excess_mul ) 
                        VALUES( '$byear', '$mid', '$min', '$max', '$tax', '$excess_mul' )";
        if (query2($sql)) {

            header("Location: ../admin/admin.php?feature=AdminBIR&AddBIR=1");
            exit();

        } else {
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not add BIR bracket because: </strong><br />
                <b><?php echo mysqli_error($connection) ?></b><br />
                The query was <?php echo $sql ?>.<br />
            </div>
            <?PHP
        }
    }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../admin/admin.php?feature=AdminAddBIR&serialized_message=".$serialized_message."&byear=".$byear."&mid=".$mid."&min=".$min."&max=".$max."&tax=".$tax."&excess_mul=".$excess_mul);
            exit();
        }
    }

    if (isset ($_POST['SubmitAddSSS'])) {

        $syear = clean_input2($_POST['syear']);
        $min = clean_input2($_POST['min']);
        $max = clean_input2($_POST['max']);
        $credit = clean_input2($_POST['credit']);
        $credit_mpf = clean_input2($_POST['credit_mpf']);
        $er = clean_input2($_POST['er']);
        $ee = clean_input2($_POST['ee']);
        $ecer = clean_input2($_POST['ecer']);
        $ecee = clean_input2($_POST['ecee']);
        $mpf_er = clean_input2($_POST['mpf_er']);
        $mpf_ee = clean_input2($_POST['mpf_ee']);

        // check if syear is given
        if ($syear != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the contribution year."; }
        // check if min is given
        if ($min != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the lower limit."; }
        // check if max is given
        if ($max != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the upper limit."; }
        // check if credit is given
        if ($credit != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the employees' compensation credit."; }
        // check if credit_mpf is given
        if ($credit_mpf != '') { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the provident fund credit."; }
        // check if er is given
        if ($er != '') { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please enter the employer contribution."; }
        // check if er is given
        if ($er != '') { $g = TRUE; } 
        else { $g = FALSE; $message[] = "Please enter the employer contribution."; }
        // check if er is given
        if ($er != '') { $h = TRUE; } 
        else { $h = FALSE; $message[] = "Please enter the employer contribution."; }
        // check if er is given
        if ($er != '') { $i = TRUE; } 
        else { $i = FALSE; $message[] = "Please enter the employer contribution."; }
        // check if er is given
        if ($er != '') { $j = TRUE; } 
        else { $j = FALSE; $message[] = "Please enter the employer contribution."; }
        // check if er is given
        if ($er != '') { $k = TRUE; } 
        else { $k = FALSE; $message[] = "Please enter the employer contribution."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e && $f && $g && $h && $i && $j && $k ) {
            // check for double entry first
            $sql = "SELECT bid FROM bir WHERE byear = '$byear' AND mid = '$mid' AND min = '$min' AND max = '$max'";
            $res = query2($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?><div class="alert alert-danger alert-dismissible fade in" role="alert"><strong>A record already exists! </strong></div><?php
            } else {
                // INSERT INTO TABLE                
                $sql = "INSERT INTO bir( byear, mid, min, max, tax, excess_mul ) 
                        VALUES( '$byear', '$mid', '$min', '$max', '$tax', '$excess_mul' )";
        if (query2($sql)) {

            header("Location: ../admin/admin.php?feature=AdminBIR&AddBIR=1");
            exit();

        } else {
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not add BIR bracket because: </strong><br />
                <b><?php echo mysqli_error($connection) ?></b><br />
                The query was <?php echo $sql ?>.<br />
            </div>
            <?PHP
        }
    }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../admin/admin.php?feature=AdminAddBIR&serialized_message=".$serialized_message."&byear=".$byear."&mid=".$mid."&min=".$min."&max=".$max."&tax=".$tax."&excess_mul=".$excess_mul);
            exit();
        }
    }

} else {
	header('Location: login.php');	
}


