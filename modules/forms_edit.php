<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include("../".$_SESSION['DirectoryName']."/db.php");
include("capstone-db.php");
include("fxns.php");

if (isset($_SESSION['UserID'])) {

    if (isset ($_POST['SubmitEditCategory'])) {

        $cid = clean_input($_POST['cid']);
        $cname = clean_input($_POST['cname']);

        // check if cid is given
        if ($cid != '' && $cid != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of asset categories."; }
        // check if cname is given
        if ($cname != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the category name."; }
        
        // If data pass all tests, proceed
        if ( $a && $b ) {
            // update record             
            $sql = "UPDATE categories
                    SET cname = '$cname' 
                    WHERE cid = '$cid' 
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'categories', $cid);
                
                header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseCategories&EditCategory=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update category because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/assets.php?feature=EditCategory&serialized_message=".$serialized_message."&cid=".$cid."&cname=".$cname);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditAdjustment'])) {

        $PAID = clean_input($_POST['PAID']);
        $CycleID = clean_input($_POST['CycleID']);
        $EmployeeID = clean_input($_POST['EmployeeID']);
        $adjustment = clean_input($_POST['adjustment']);
        $cash_bond = clean_input($_POST['cash_bond']);
        $mp2 = clean_input($_POST['mp2']);
        $remarks = clean_input($_POST['remarks']);

        // check if CycleID is given
        if ($CycleID != '' && $CycleID != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of payroll cycles."; }
        // check if EmployeeID is given
        if ($EmployeeID != '' && $EmployeeID != 0) { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please select from the list of employees."; }
        // check if adjustment / cash_bond is given
        if ( ($adjustment != '' && $adjustment != 0) || ($cash_bond != '' && $cash_bond != 0) || ($mp2 != '' && $mp2 != 0) ) { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Adjustment, Cash bond and HDMF MP2 cannot be all NULL."; }
        // check if remarks is given
        if ($remarks != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the remarks"; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d ) {
            // update record             
            $sql = "UPDATE payrolls_adjustments
                    SET CycleID = '$CycleID', 
                        EmployeeID = '$CycleID', 
                        adjustment = '$adjustment', 
                        cash_bond = '$cash_bond', 
                        mp2 = '$mp2', 
                        remarks = '$remarks' 
                    WHERE PAID = '$PAID' 
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'payrolls_adjustments', $PAID);
                
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseAdjustments&EditAdjustment=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update payroll adjustment because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=EditAdjustments&serialized_message=".$serialized_message."&PAID=".$PAID."&CycleID=".$CycleID."&EmployeeID=".$EmployeeID."&adjustment=".$adjustment."&cash_bond=".$cash_bond."&mp2=".$mp2."&remarks=".$remarks);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditAsset'])) {

        $aid = clean_input($_POST['aid']);
        $DepartmentID = clean_input($_POST['DepartmentID']);
        $cid = clean_input($_POST['cid']);
        $adesc = clean_input($_POST['adesc']);
        $anum = clean_input($_POST['anum']);
        $brand_name = clean_input($_POST['brand_name']);
        $model_name = clean_input($_POST['model_name']);
        $serial = clean_input($_POST['serial']);
        $acquired_date = clean_input($_POST['acquired_date']);
        $acquired_value = clean_input($_POST['acquired_value']);
        $depreciated_date = clean_input($_POST['depreciated_date']);
        $depreciated_value = clean_input($_POST['depreciated_value']);
        $EmployeeID = clean_input($_POST['EmployeeID']);
        $remarks = clean_input($_POST['remarks']);

        // check if DepartmentID is given
        if ($DepartmentID != '' && $DepartmentID != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of departments."; }
        // check if cid is given
        if ($cid != '' && $cid != 0) { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please select from the list of categories."; }
        // check if adesc is given
        if ($adesc != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the asset description."; }
        // check if anum is given
        if ($anum != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the asset number."; }
        // check if brand_name is given
        if ($brand_name != '') { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the brand name."; }
        // check if model_name is given
        if ($model_name != '') { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please enter the model name."; }
        // check if acquired_date is given
        if ($acquired_date != '') { $g = TRUE; } 
        else { $g = FALSE; $message[] = "Please enter the date of aquisition."; }
        // check if acquired_value is given
        if ($acquired_value != '' && $acquired_value != 0.00) { $h = TRUE; } 
        else { $h = FALSE; $message[] = "Please enter the aquisition value."; }
        // check if depreciated_date is given
        if ($depreciated_date != '') { $i = TRUE; } 
        else { $i = FALSE; $message[] = "Please enter the depreciated date."; }
        // check if depreciated_value is given
        if ($depreciated_value != '' && $depreciated_value != 0.00) { $j = TRUE; } 
        else { $j = FALSE; $message[] = "Please enter the depreciated value."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e && $f && $g && $h && $i && $j ) {

            // update record             
            $sql = "UPDATE assets
                    SET DepartmentID = '$DepartmentID',
                        cid = '$cid', 
                        adesc = '$adesc', 
                        anum = '$anum', 
                        brand_name = '$brand_name', 
                        model_name = '$model_name', 
                        serial = '$serial', 
                        acquired_date = '$acquired_date', 
                        acquired_value = '$acquired_value', 
                        depreciated_date = '$depreciated_date', 
                        depreciated_value = '$depreciated_value', 
                        EmployeeID = '$EmployeeID', 
                        remarks = '$remarks', 
                        UserID = '$_SESSION[UserID]', 
                        UserDTime = NOW() 
                    WHERE aid = '$aid' 
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'assets', $aid);
                
                header("Location: ../".$_SESSION['DirectoryName']."/assets.php?feature=ViewAsset&aid=".$aid."&EditAsset=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update company asset because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }

        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/assets.php?feature=EditAsset&serialized_message=".$serialized_message.
                            "&aid=".$aid.
                            "&DepartmentID=".$DepartmentID.
                            "&cid=".$cid.
                            "&adesc=".$adesc.
                            "&anum=".$anum.
                            "&brand_name=".$brand_name.
                            "&model_name=".$model_name.
                            "&serial=".$serial.
                            "&acquired_date=".$acquired_date.
                            "&acquired_value=".$acquired_value.
                            "&depreciated_date=".$depreciated_date.
                            "&depreciated_value=".$depreciated_value.
                            "&EmployeeID=".$EmployeeID.
                            "&remarks=".$remarks);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditSeparation'])) {

        $sid = clean_input($_POST['sid']);
        $EmployeeID = clean_input($_POST['EmployeeID']);
        $sdate = clean_input($_POST['sdate']);
        $mode = clean_input($_POST['mode']);
        
        // check if EmployeeID is given
        if ($EmployeeID != 0 && $EmployeeID != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of employees."; }
        // check if sdate is given
        if ($sdate != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the date of separation."; }
        // check if mode is given
        if ($mode != 0 && $mode != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please select from the list of modes of separation."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c ) {

            // get the old employment status of employee
            $sql = "SELECT PositionID, DailyRate, MonthlyRate 
                    FROM employees 
                    WHERE EmployeeID = '$EmployeeID'";
            $eres = query($sql); $erow = fetch_array($eres); 
            $PositionID = $erow[0]; $DailyRate = $erow[1]; $MonthlyRate = $erow[2]; 

            if ($DailyRate == 0.00 && $MonthlyRate != 0.00) {
                $salary = $MonthlyRate; 
            } elseif ($DailyRate != 0.00 && $MonthlyRate == 0.00) {
                $salary = $DailyRate; 
            }
            // get the benefits
            $sql = "SELECT SUM(ebenefit) FROM employees_benefits 
                    WHERE EmployeeID = '$EmployeeID' AND TO_DAYS(CURDATE()) >= TO_DAYS(bstart) AND TO_DAYS(CURDATE()) <= TO_DAYS(bend)";
            $bres = query($sql); $brow = fetch_array($bres); $benefits = $brow[0]; 
            if ($benefits == '') $benefits = '0.00';

            // update record             
            $sql = "UPDATE employees_separations
                    SET EmployeeID = '$EmployeeID',
                        PositionID = '$PositionID', 
                        salary = '$salary', 
                        benefits = '$benefits', 
                        sdate = '$sdate', 
                        mode = '$mode', 
                        UserID = '$_SESSION[UserID]', 
                        UserDTime = NOW() 
                    WHERE sid = '$sid' 
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'account', 0);
                
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=BrowseSeparations&EditSeparation=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update separation because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=EditSeparation&serialized_message=".$serialized_message."&sid=".$sid."&EmployeeID=".$EmployeeID."&sdate=".$sdate."&mode=".$mode);
            exit();
        }
    }

    if (isset ($_POST['SubmitApprovePayroll'])) {

        $pid = clean_input($_POST['pid']);
			
        // check if sid is given
        if ($pid != '' && $pid != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "No Payroll ID given."; }
        
        // If data pass all tests, proceed
        if ( $a ) {

            // check if payroll isn't approved yet
            $sql = "SELECT p.User2ID, TO_DAYS(c.PayDate), c.PayDate
                    FROM payrolls p INNER JOIN payrolls_cycles c ON p.CycleID = c.CycleID 
                    WHERE p.pid = '$pid'";
            $res = query($sql); $row = fetch_array($res); 
            $User2ID = $row[0]; $int_PayDate = $row[1]; $PayDate = $row[2]; 
            
            if ($User2ID != 0) {
                ?>
                <div class="alert alert-danger">
                    <span><b> Error!!! </b> Payroll already approved.</span>
                </div>
                <?php
            } else {
                $sql = "UPDATE payrolls
                        SET User2ID = '$_SESSION[UserID]', User2DTime = NOW()
                        WHERE pid = '$pid'
                        LIMIT 1";
                if (query($sql)) {
                    // insert into loan payments
                    $sql = "SELECT did, EmployeeID, sss_loans, hdmf_loans, loans, cb_loans
                            FROM payrolls_details 
                            WHERE pid = '$pid' AND (sss_loans > 0 OR hdmf_loans > 0 OR loans > 0 OR cb_loans > 0)";
                    $dres = query($sql); 
                    while ($drow = fetch_array($dres)) {
                        $did = $drow[0]; $EmployeeID = $drow[1]; $sss_loans = $drow[2]; $hdmf_loans = $drow[3]; $loans = $drow[4]; $cb_loans = $drow[5]; 
                        
                        if ($sss_loans > 0) {
                            $sql = "SELECT lid, EmployeeID, balance
                                    FROM employees_loans 
                                    WHERE agency = 1 AND EmployeeID = '$EmployeeID' 
                                    AND '$int_PayDate' >= TO_DAYS(start_date) AND '$int_PayDate' <= TO_DAYS(end_date)";
                            $sss_res = query($sql); 
                            $sss_num = num_rows($sss_res); 
                            $payment_amt = $sss_loans / $sss_num; 
                            while ($sss_row = fetch_array($sss_res)) {
                                $lid = $sss_row[0]; $EmployeeID = $sss_row[1]; 
                                $balance = $sss_row[2]; $new_balance = $balance - $payment_amt; 
                                // insert into payments
                                $sql = "INSERT INTO employees_payments( lid, did, EmployeeID, ldate, amount, UserID, UserDTime )
                                        VALUES( '$lid', '$did', '$EmployeeID', '$PayDate', '$payment_amt', '$_SESSION[UserID]', NOW() )";
                                query($sql); 
                                // update loan
                                $sql = "UPDATE employees_loans SET balance = '$new_balance' WHERE lid ='$lid' LIMIT 1";
                                query($sql); 
                            }
                            free_result($sss_res); 
                        }
                        if ($hdmf_loans > 0) {
                            $sql = "SELECT lid, EmployeeID, balance
                                    FROM employees_loans 
                                    WHERE agency = 2 AND EmployeeID = '$EmployeeID' 
                                    AND '$int_PayDate' >= TO_DAYS(start_date) AND '$int_PayDate' <= TO_DAYS(end_date)";
                            $hdmf_res = query($sql); 
                            $hdmf_num = num_rows($hdmf_res); 
                            $payment_amt = $hdmf_loans / $hdmf_num; 
                            while ($hdmf_row = fetch_array($hdmf_res)) {
                                $lid = $hdmf_row[0]; $EmployeeID = $hdmf_row[1]; 
                                $balance = $hdmf_row[2]; $new_balance = $balance - $payment_amt; 
                                // insert into payments
                                $sql = "INSERT INTO employees_payments( lid, did, EmployeeID, ldate, amount, UserID, UserDTime )
                                        VALUES( '$lid', '$did', '$EmployeeID', '$PayDate', '$payment_amt', '$_SESSION[UserID]', NOW() )";
                                query($sql); 
                                // update loan
                                $sql = "UPDATE employees_loans SET balance = '$new_balance' WHERE lid ='$lid' LIMIT 1";
                                query($sql); 
                            }
                            free_result($hdmf_res); 
                        }
                        if ($loans > 0) {
                            $sql = "SELECT lid, EmployeeID, balance
                                    FROM employees_loans 
                                    WHERE agency = 3 AND EmployeeID = '$EmployeeID' 
                                    AND '$int_PayDate' >= TO_DAYS(start_date) AND '$int_PayDate' <= TO_DAYS(end_date)";
                            $loan_res = query($sql); 
                            $loan_num = num_rows($loan_res); 
                            $payment_amt = $loans / $loan_num; 
                            while ($loan_row = fetch_array($loan_res)) {
                                $lid = $loan_row[0]; $EmployeeID = $loan_row[1]; 
                                $balance = $loan_row[2]; $new_balance = $balance - $payment_amt; 
                                // insert into payments
                                $sql = "INSERT INTO employees_payments( lid, did, EmployeeID, ldate, amount, UserID, UserDTime )
                                        VALUES( '$lid', '$did', '$EmployeeID', '$PayDate', '$payment_amt', '$_SESSION[UserID]', NOW() )";
                                query($sql); 
                                // update loan
                                $sql = "UPDATE employees_loans SET balance = '$new_balance' WHERE lid ='$lid' LIMIT 1";
                                query($sql); 
                            }
                            free_result($loan_res); 
                        }
                        if ($cb_loans > 0) {
                            $sql = "SELECT lid, EmployeeID, balance
                                    FROM employees_loans 
                                    WHERE agency = 4 AND EmployeeID = '$EmployeeID' 
                                    AND '$int_PayDate' >= TO_DAYS(start_date) AND '$int_PayDate' <= TO_DAYS(end_date)";
                            $cb_res = query($sql); 
                            $cb_num = num_rows($cb_res); 
                            $payment_amt = $cb_loans / $cb_num; 
                            while ($cb_row = fetch_array($cb_res)) {
                                $lid = $cb_row[0]; $EmployeeID = $cb_row[1]; 
                                $balance = $cb_row[2]; $new_balance = $balance - $payment_amt; 
                                // insert into payments
                                $sql = "INSERT INTO employees_payments( lid, did, EmployeeID, ldate, amount, UserID, UserDTime )
                                        VALUES( '$lid', '$did', '$EmployeeID', '$PayDate', '$payment_amt', '$_SESSION[UserID]', NOW() )";
                                query($sql); 
                                // update loan
                                $sql = "UPDATE employees_loans SET balance = '$new_balance' WHERE lid ='$lid' LIMIT 1";
                                query($sql); 
                            }
                            free_result($cb_res); 
                        }
                        
                    }
                    free_result($dres); 
                    
                    // log the activity
                    log_user(2, 'payrolls', $pid);
                    
                    // redirect to communication details
                    header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewPayroll&pid=".$pid."&ApprovePayroll=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not approve payroll because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }

        } else {
            $serialized_message = serialize($message);
            // redirect the user to PHP_SELF
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ApprovePayroll&pid=".$pid."&serialized_message=".$serialized_message);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditAction'])) {

        $did = clean_input($_POST['did']);
        $ddate = clean_input($_POST['ddate']);
        $EmployeeID = clean_input($_POST['EmployeeID']);
        $vid = clean_input($_POST['vid']);
        $v_others = clean_input($_POST['v_others']);
        $vdtime = clean_input($_POST['vdtime']);
        $vplace = clean_input($_POST['vplace']);
        $stmt_er = clean_input($_POST['stmt_er']);
        $stmt_ee = clean_input($_POST['stmt_ee']);
        $decision = clean_input($_POST['decision']);
        $ee_signed = clean_input($_POST['ee_signed']);
        $sup_signed = clean_input($_POST['sup_signed']);
    
        // check if ddate is given
        if ($ddate != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the date of warning."; }
        // check if EmployeeID is given
        if ($EmployeeID != 0) { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please select from the list of employees."; }
        // check if vid is given
        if ($vid != 0) { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please select from the list of violations."; }
        // check if vdtime is given
        if ($vdtime != "") { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the date/time of violation."; }
        // check if vplace is given
        if ($vplace != "") { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the place of violation."; }
        // check if stmt_er is given
        if ($stmt_er != "") { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please enter the statement of employer."; }
        // check if stmt_ee is given
        if ($stmt_ee != "") { $g = TRUE; } 
        else { $g = FALSE; $message[] = "Please enter the statement of employee."; }
        // check if decision is given
        if ($decision != "") { $h = TRUE; } 
        else { $h = FALSE; $message[] = "Please enter the decision for warning."; }
        // check if ee_signed is given
        if ($ee_signed != "") { $i = TRUE; } 
        else { $i = FALSE; $message[] = "Please enter the date of signing of employee."; }
        // check if sup_signed is given
        if ($sup_signed != "") { $j = TRUE; } 
        else { $j = FALSE; $message[] = "Please enter the date of signing of supervisor."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e && $f && $g && $h && $i && $j ) {
            // update record             
            $sql = "UPDATE employees_disciplinaries
                    SET ddate = '$ddate',
                        EmployeeID = '$EmployeeID', 
                        vid = '$vid', 
                        v_others = '$v_others', 
                        vdtime = '$vdtime', 
                        vplace = '$vplace', 
                        stmt_er = '$stmt_er', 
                        stmt_ee = '$stmt_ee', 
                        decision = '$decision', 
                        ee_signed = '$ee_signed', 
                        sup_signed = '$sup_signed', 
                        UserID = '$_SESSION[UserID]', 
                        UserDTime = NOW() 
                    WHERE did = '$did' 
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'employees_disciplinaries', $did);
                
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=BrowseActions&EditAction=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update employee-disciplinary action because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=EditAction&did=".$did."&serialized_message=".$serialized_message."&ddate=".$ddate."&EmployeeID=".$EmployeeID."&vid=".$vid."&v_others=".$v_others."&vdtime=".$vdtime."&vplace=".$vplace."&stmt_er=".$stmt_er."&stmt_ee=".$stmt_ee."&decision=".$decision."&ee_signed=".$ee_signed."&sup_signed=".$sup_signed);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditAccount'])) {

        $ContactPerson = clean_input($_POST['ContactPerson']);
        $BusinessName = clean_input($_POST['BusinessName']);
        $BusinessNature = clean_input($_POST['BusinessNature']);
        $BusinessAddress = clean_input($_POST['BusinessAddress']);
        $BusinessEmail = clean_input($_POST['BusinessEmail']);
        $ContactNumbers = clean_input($_POST['ContactNumbers']);
        $FBPage = clean_input($_POST['FBPage']);
        $WebSite = clean_input($_POST['WebSite']);
        $EmployeesNum = clean_input($_POST['EmployeesNum']);

        // check if ContactPerson is given
        if ($ContactPerson != "") { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the Contact Person."; }
        // check if BusinessName is given
        if ($BusinessName != "") { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the Business Name."; }
        // check if BusinessNature is given
        if ($BusinessNature != "") { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the Business Nature."; }
        // check if BusinessAddress is given
        if ($BusinessAddress != "") { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the Business Address."; }
        // check if BusinessEmail is given
        if ($BusinessEmail != "") { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the Email Address."; }
        // check if ContactNumbers is given
        if ($ContactNumbers != "") { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please enter the Contact Numbers."; }
        // check if FBPage is given
        if ($FBPage != "") { $g = TRUE; } 
        else { $g = FALSE; $message[] = "Please enter the Facebook page."; }
        // check if EmployeesNum is given
        if ($EmployeesNum != "") { $h = TRUE; } 
        else { $h = FALSE; $message[] = "Please enter the number of employees."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e && $f && $g && $h ) {
            // update record             
            $sql = "UPDATE account
                    SET ContactPerson = '$ContactPerson',
                        BusinessName = '$BusinessName', 
                        BusinessNature = '$BusinessNature', 
                        BusinessAddress = '$BusinessAddress', 
                        BusinessEmail = '$BusinessEmail', 
                        ContactNumbers = '$ContactNumbers', 
                        FBPage = '$FBPage', 
                        WebSite = '$WebSite', 
                        EmployeesNum = '$EmployeesNum' 
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'account', 0);
                
                header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=ViewAccount");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update account details because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=EditAccount&serialized_message=".$serialized_message);
            exit();
        }
    }

    if (isset ($_POST['SubmitEditWorkHours'])) {

        $WorkSchedID = clean_input($_POST['WorkSchedID']);
        $in1 = clean_input($_POST['in1']);
        $out1 = clean_input($_POST['out1']);
        $in2 = clean_input($_POST['in2']);
        $out2 = clean_input($_POST['out2']);
        $NumHrs = clean_input($_POST['NumHrs']);
        $OutNxtDay = clean_input($_POST['OutNxtDay']);

        // check if in1 is given
        if ($in1 != "") { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the in1 time."; }
        // check if out1 is given
        if ($out1 != "") { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the out1 time."; }
        // check if in2 is given
        if ($in2 != "") { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the in2 time."; }
        // check if out2 is given
        if ($out2 != "") { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the out2 time."; }
        // check if NumHrs is given
        if ($NumHrs != "0.00") { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the number of work hours."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e ) {
            // check for double entry first
            $sql = "SELECT WorkSchedID FROM work_hours 
                    WHERE in1 = '$in1' AND out1 = '$out1' AND in2 = '$in2' AND out2 = '$out2' AND WorkSchedID != '$WorkSchedID'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Another record already exists! </strong>
                </div>
                <?php
            } else {
                // update record             
                $sql = "UPDATE work_hours
                        SET in1 = '$in1', 
                            out1 = '$out1', 
                            in2 = '$in2', 
                            out2 = '$out2', 
                            NumHrs = '$NumHrs', 
                            OutNxtDay = '$OutNxtDay'
                        WHERE WorkSchedID = '$WorkSchedID'
                        LIMIT 1";
                if (query($sql)) {
                    // log the activity
                    log_user(2, 'work_hours', $WorkSchedID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseWorkHours&EditWorkHours=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not update work-hours because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=EditWorkHours&serialized_message=".$serialized_message);
            exit();
        }
    }

    if (isset ($_POST['SubmitChangePassword'])) {

        $tmp_UserID = clean_input($_POST['tmp_UserID']);
        $current_pass = clean_input($_POST['current_pass']);
        $password1 = clean_input($_POST['password1']);
        $password2 = clean_input($_POST['password2']);

        // check if current_pass is given
        if ($current_pass != "") { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the current password."; }
        // check if password1 is given
        if ($password1 != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the new password."; }
        // check if password2 is given
        if ($password2 != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please confirm your new password."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c ) {

            // check if current password is correct
            $sql = "SELECT UserID
                    FROM users 
                    WHERE password = md5('$current_pass') AND UserID = '$_SESSION[UserID]'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                // correct current password. compare if password1 and password2 are the same
                if ($password1 == $password2) {
                    $sql = "UPDATE users SET password = md5('$password1') WHERE UserID = '$_SESSION[UserID]' LIMIT 1";
                    if (@query($sql)) {
                        header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=ChangePassword&success=1");
                        exit();
                    } else {
                        ?>
                        <div class="alert alert-danger alert-dismissible fade in" role="alert">
                            <strong>Could not change password because: </strong><br />
                            <b><?php echo mysqli_error($connection) ?></b><br />
                            The query was <?php echo $sql ?>.<br />
                        </div>
                        <?PHP
                    }
                } else {
                    // password1 and password2 are not the same
                    header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=ChangePassword&error_message=2");
                    exit();
                }
            } else {
                // wrong current password. redirect to change password page
                header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=ChangePassword&error_message=1");
                exit();
            }

        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=UpdatePassword&serialized_message=".$serialized_message);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditDepartment'])) {

        $DepartmentID = clean_input($_POST['DepartmentID']);
        $DepartmentName = clean_input($_POST['DepartmentName']);
        $DepartmentCode = clean_input($_POST['DepartmentCode']);
        $DepartmentHead = clean_input($_POST['DepartmentHead']);

        // check if DepartmentCode is given
        if ($DepartmentCode != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the department code."; }
        // check if DepartmentName is given
        if ($DepartmentName != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the deparment name."; }

        // If data pass all tests, proceed
        if ( $b && $c ) {  
            // check for double entry of usernames
            $sql = "SELECT DepartmentID 
                    FROM departments   
                    WHERE DepartmentID != '$DepartmentID' AND (DepartmentCode = '$DepartmentCode' OR DepartmentName = '$DepartmentName')";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Department already exists! </strong><br /><br />
                    <a href="../<?php echo $_SESSION['DirectoryName'] ?>/recruitment.php?feature=OrganizationalStructure&">Click here to the org structure</a>
                </div>
                <?php
            } else {
                // update the department
                $sql = "UPDATE departments
                        SET DepartmentCode = '$DepartmentCode',
                            DepartmentName = '$DepartmentName',
                            DepartmentHead = '$DepartmentHead'
                        WHERE DepartmentID = '$DepartmentID'
                        LIMIT 1";
                if (query($sql)) {
                    // log the activity
                    log_user(2, 'departments', $DepartmentID);
                    
                    // update employee-department
                    $sql = "UPDATE employees 
                            SET DepartmentID = '$DepartmentID' 
                            WHERE EmployeeID = '$DepartmentHead' LIMIT 1";
                    query($sql); 
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseDepartments&EditDepartment=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not update department because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=EditDepartment&serialized_message=".$serialized_message."&DepartmentID=".$DepartmentID);
            exit();
        }
    }

    if (isset ($_POST['SubmitUpdatePassword'])) {

        $tmp_UserID = clean_input($_POST['tmp_UserID']);
        $Username = clean_input($_POST['Username']);
        $password1 = clean_input($_POST['password1']);
        $password2 = clean_input($_POST['password2']);

        // check if Username is given
        if ($Username != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the username."; }
        // check if passwords match
        if ($password1 == $password2) { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Passwords do not match."; }
        
        // If data pass all tests, proceed
        if ( $a && $b ) {
            // check for double entry of usernames
            $sql = "SELECT UserID
                    FROM users
                    WHERE Username = '$Username' AND UserID != '$tmp_UserID'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Username already exists! </strong><br /><br />Press the back button to go back. 
                </div>
                <?php
            } else {
                // update data
                $sql = "UPDATE users
                        SET Username = '$Username',
                            Password = md5('$password1')
                        WHERE UserID = '$tmp_UserID'
                        LIMIT 1";
                if (query($sql)) {
                    // log the activity
                    log_user(2, 'users_passwords', $tmp_UserID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseUsers&UpdatePassword=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not update system user because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=UpdatePassword&serialized_message=".$serialized_message."&tmp_UserID=".$tmp_UserID);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditUser'])) {

        $tmp_UserID = clean_input($_POST['tmp_UserID']);
        $FirstName = clean_input($_POST['FirstName']);
        $LastName = clean_input($_POST['LastName']);
        $UserLevel = clean_input($_POST['UserLevel']);
        $EmployeeID = clean_input($_POST['EmployeeID']);
        $UserTheme = clean_input($_POST['UserTheme']);
        $Active = clean_input($_POST['Active']);

        // check if FirstName is given
        if ($FirstName != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the First Name."; }
        // check if LastName is given
        if ($LastName != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the Last Name."; }
        // check if UserTheme is given
        if ($UserTheme != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please select from the list of user themes."; }

        // If data pass all tests, proceed
        if ( $a && $b && $c ) { 
            // check for double entry
            $sql = "SELECT UserID 
                    FROM users 
                    WHERE FirstName = '$FirstName' AND LastName = '$LastName' AND UserID != '$tmp_UserID'";
            $res = query($sql); 
            $num = num_rows($res); 

            if ($num > 0) {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>User already exists! </strong><br /><br />
                    <a href="../<?php echo $_SESSION['DirectoryName']?>/settings.php?feature=BrowseUsers&tab=1">Click here to view system-users</a>
                </div>
                <?php
            } else {
                // update user
                $sql = "UPDATE users  
                        SET FirstName = '$FirstName',
                            LastName = '$LastName',
                            UserLevel = '$UserLevel',
                            EmployeeID = '$EmployeeID',
                            UserTheme = '$UserTheme',
                            Active = '$Active' 
                        WHERE UserID = '$tmp_UserID'
                        LIMIT 1";
                if (@query($sql)) {
                    // log the activity
                    log_user(2, 'users', $tmp_UserID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseUsers&EditUser=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not update user details because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }

        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=EditUser&serialized_message=".$serialized_message);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditPosition'])) {

        $PositionID = clean_input($_POST['PositionID']);
        $PositionName = clean_input($_POST['PositionName']);
        $PositionLevel = clean_input($_POST['PositionLevel']);
        $Overview = clean_input($_POST['Overview']);
        $JobDesc = clean_input($_POST['JobDesc']);
        $Qualification = clean_input($_POST['Qualification']);
        $active = clean_input($_POST['active']);

        // check if PositionName is given
        if ($PositionName != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the position title."; }
        // check if Overview is given
        if ($Overview != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the position overview."; }
        // check if JobDesc is given
        if ($JobDesc != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the job description."; }
        // check if Qualification is given
        if ($Qualification != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the qualification."; }

        // If data pass all tests, proceed
        if ( $a && $b && $c && $d ) {
            // check for double entries
            $sql = "SELECT PositionID 
                    FROM positions 
                    WHERE PositionName = '$PositionName' AND PositionID != '$PositionID'";
            $res = query($sql); 
            $num = num_rows($res); 

            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Position already exists! </strong><br /><br />
                <a href="../<?php echo $_SESSION['DirectoryName'] ?>/settings.php?feature=ViewPosition&PositionID=<?php echo $row[0] ?>">Click here to view the record</a>
                </div>
                <?php
            } else {
                // update position
                $sql = "UPDATE positions 
                        SET PositionName = '$PositionName',
                            PositionLevel = '$PositionLevel',
                            Overview = '$Overview',
                            JobDesc = '$JobDesc',
                            Qualification = '$Qualification',
                            active = '$active' 
                        WHERE PositionID = '$PositionID'
                        LIMIT 1";
                if (@query($sql)) {
                    // log the activity
                    log_user(2, 'positions', $PositionID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=ViewPosition&EditPosition=1&PositionID=".$PositionID);
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not update position details because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }

            }

        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=EditPosition&serialized_message=".$serialized_message);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditEmployee'])) {
        
        $EmployeeID = clean_input($_POST['EmployeeID']);
        $DepartmentID = clean_input($_POST['DepartmentID']);
        $PositionID = clean_input($_POST['PositionID']);
        $EmployeeTypeID = clean_input($_POST['EmployeeTypeID']);
        $EmployeeCode = clean_input($_POST['EmployeeCode']);
        $OJTDate = clean_input($_POST['OJTDate']);
        $HireDate = clean_input($_POST['HireDate']);
        $FirstName = clean_input($_POST['FirstName']);
        $MiddleName = clean_input($_POST['MiddleName']);
        $LastName = clean_input($_POST['LastName']);
        $ExtensionName = clean_input($_POST['ExtensionName']);
        $salary = clean_input($_POST['salary']);
        $contract = clean_input($_POST['contract']);
        $period = clean_input($_POST['period']);
        $TimeBased = clean_input($_POST['TimeBased']);
        $wdtype = clean_input($_POST['wdtype']);
  
        $sss_prem = clean_input($_POST['sss_prem']);
        $hdmf_prem = clean_input($_POST['hdmf_prem']);
        $phic_prem = clean_input($_POST['phic_prem']);
        $BIRTax = clean_input($_POST['BIRTax']);
        $WorkSchedID = clean_input($_POST['WorkSchedID']);
        
        // check if DepartmentID is given
        if ($DepartmentID == 0) { 
          $NewDepartmentName = clean_input($_POST['NewDepartmentName']);
          if ($NewDepartmentName != '') { $b = TRUE; 
          } else { $b = FALSE; $message[] = "Please enter the name of NEW Department."; }
        } elseif ($DepartmentID != 0) { $b = TRUE;
        }
        // check if PositionID is given
        if ($PositionID == 0) { $c = TRUE; 
          $NewPositionName = clean_input($_POST['NewPositionName']);
          if ($NewPositionName != '') { $c = TRUE; 
          } else { $c = FALSE; $message[] = "Please enter the name of NEW Position."; }
        } elseif ($PositionID != 0) { $c = TRUE;
        } 
        // check if EmployeeTypeID is given
        if ($EmployeeTypeID != 0 && $EmployeeTypeID != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please select from the list of types of employment."; }
        // check if employeecode is given
        if ($EmployeeCode != "") { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the employee number."; }
        // check if first name is given
        if ($FirstName != "") { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please enter the first name."; }
        // check if middle name is given
        if ($MiddleName != "") { $g = TRUE; } 
        else { $g = FALSE; $message[] = "Please enter the middle name."; }
        // check if last name is given
        if ($LastName != "") { $h = TRUE; } 
        else { $h = FALSE; $message[] = "Please enter the last name."; }
        // check if employee type is given
        if ($salary != 0 && $salary != '') { $i = TRUE; } 
        else { $i = FALSE; $message[] = "Please enter the salary."; }
        // check if hire_date is given
        if ($HireDate != '') { $j = TRUE; } 
        else { $j = FALSE; $message[] = "Please enter the date of hiring."; }
        
        // If data pass all tests, proceed
        if ( $b && $c && $d && $e && $f && $g && $h && $i && $j ) {

            if ($contract == 1) {
                $MonthlyRate = $salary; 
                $DailyRate = 0.00; 
            } elseif ($contract == 2) {
                $DailyRate = $salary; 
                $MonthlyRate = 0.00; 
            }
    
            // get the old etype, did, pid, daily, monthly of employee
            $sql = "SELECT EmployeeTypeID, PositionID, DepartmentID, DailyRate, MonthlyRate 
                    FROM employees 
                    WHERE EmployeeID = '$EmployeeID'";
            $ores = query($sql); $orow = fetch_array($ores); 
            $old_EmployeeTypeID = $orow[0]; 
            $old_PositionID = $orow[1]; 
            $old_DepartmentID = $orow[2]; 
            $old_DailyRate = $orow[3]; 
            $old_MonthlyRate = $orow[4]; 

            if ( $OJTDate == '') {
                $sql = "UPDATE employees
                        SET EmployeeCode = '$EmployeeCode',
                            EmployeeTypeID = '$EmployeeTypeID',
                            OJTDate = NULL,
                            HireDate = '$HireDate',
                            FirstName = '$FirstName',
                            MiddleName = '$MiddleName',
                            LastName = '$LastName', 
                            ExtensionName = '$ExtensionName',
                            DepartmentID = '$DepartmentID',
                            PositionID = '$PositionID',
                            DailyRate = '$DailyRate',
                            MonthlyRate = '$MonthlyRate',
                            PayPeriod = '$period',
                            TimeBased = '$TimeBased',
                            wdtype = '$wdtype',
                            SSSPremium = '$sss_prem',
                            HDMFPremium = '$hdmf_prem',
                            PHICPremium = '$phic_prem',
                            BIRTax = '$BIRTax',
                            WorkSchedID = '$WorkSchedID',
                            UserID = '$_SESSION[UserID]',
                            UserDTime = NOW()
                        WHERE EmployeeID = '$EmployeeID'
                        LIMIT 1";
            } else {
                $sql = "UPDATE employees
                        SET EmployeeCode = '$EmployeeCode',
                            EmployeeTypeID = '$EmployeeTypeID',
                            OJTDate = $OJTDate,
                            HireDate = '$HireDate',
                            FirstName = '$FirstName',
                            MiddleName = '$MiddleName',
                            LastName = '$LastName', 
                            ExtensionName = '$ExtensionName',
                            DepartmentID = '$DepartmentID',
                            PositionID = '$PositionID',
                            DailyRate = '$DailyRate',
                            MonthlyRate = '$MonthlyRate',
                            PayPeriod = '$period',
                            TimeBased = '$TimeBased',
                            wdtype = '$wdtype',
                            SSSPremium = '$sss_prem',
                            HDMFPremium = '$hdmf_prem',
                            PHICPremium = '$phic_prem',
                            BIRTax = '$BIRTax',
                            WorkSchedID = '$WorkSchedID',
                            UserID = '$_SESSION[UserID]',
                            UserDTime = NOW()
                        WHERE EmployeeID = '$EmployeeID'
                        LIMIT 1";
            }
            if (query($sql)) {
                // log the activity
                log_user(2, 'employees', $EmployeeID);
    
                if ($old_EmployeeTypeID != $EmployeeTypeID) {
                    // get the old type of employee
                    $sql = "SELECT EmployeeTypeName FROM employees_types WHERE EmployeeTypeID  = '$old_EmployeeTypeID'";
                    $ot_res = query($sql); $ot_row = fetch_array($ot_res); $fr_status = $ot_row[0]; 
                    // get the new type of employee
                    $sql = "SELECT EmployeeTypeName FROM employees_types WHERE EmployeeTypeID  = '$EmployeeTypeID'";
                    $nt_res = query($sql); $nt_row = fetch_array($nt_res); $to_status = $nt_row[0]; 
        
                    // update employee history
                    $sql = "INSERT INTO employees_histories( htype, EmployeeID, details1, details2, UserID, UserDTime )
                        VALUES( 2, '$EmployeeID', '$fr_status', '$to_status', '$_SESSION[UserID]', NOW() )";
                    query($sql); 
                }
                if ($old_PositionID != $PositionID) {
                    // get the old position of employee
                    $sql = "SELECT PositionName FROM positions WHERE PositionID = '$old_PositionID'";
                    $op_res = query($sql); $op_row = fetch_array($op_res); $fr_position = $op_row[0]; 
                    // get the new position of employee
                    $sql = "SELECT PositionName FROM positions WHERE PositionID = '$PositionID'";
                    $np_res = query($sql); $np_row = fetch_array($np_res); $to_position = $np_row[0]; 
    
                    // insert employee history
                    $sql = "INSERT INTO employees_histories( htype, EmployeeID, details1, details2, UserID, UserDTime )
                            VALUES( 3, '$EmployeeID', '$fr_position', '$to_position', '$_SESSION[UserID]', NOW() )";
                query($sql); 
                }
                if ($old_DepartmentID != $DepartmentID) {
                    // get the old department of employee
                    $sql = "SELECT DepartmentName FROM departments WHERE DepartmentID = '$old_DepartmentID'";
                    $od_res = query($sql); $od_row = fetch_array($od_res); $fr_department = $od_row[0]; 
                    // get the new department of employee
                    $sql = "SELECT DepartmentName FROM departments WHERE DepartmentID = '$DepartmentID'";
                    $nd_res = query($sql); $nd_row = fetch_array($nd_res); $to_department = $nd_row[0]; 
        
                    // insert employee history
                    $sql = "INSERT INTO employees_histories( htype, eid, details1, details2, UserID, UserDTime )
                        VALUES( 4, '$eid', '$fr_department', '$to_department', '$_SESSION[UserID]', NOW() )";
                    query($sql); 
                }
                if ($old_DailyRate != $DailyRate) {
                    // insert employee history
                    $sql = "INSERT INTO employees_histories( htype, EmployeeID, details1, details2, UserID, UserDTime )
                        VALUES( 5, '$EmployeeID', 'From ".$old_DailyRate." daily', 'To ".$DailyRate." daily', '$_SESSION[UserID]', NOW() )";
                    query($sql); 
                }
                if ($old_MonthlyRate != $MonthlyRate) {
                    // insert employee history
                    $sql = "INSERT INTO employees_histories( htype, EmployeeID, details1, details2, UserID, UserDTime )
                        VALUES( 5, '$EmployeeID', 'From ".$old_MonthlyRate." monthly', 'To ".$MonthlyRate." monthly', '$_SESSION[UserID]', NOW() )";
                    query($sql); 
                }
                
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&EditEmployee=1");
                exit();
                
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not update employee details because: </strong><br />
                <b><?php echo mysqli_error($connection) ?></b><br />
                The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }

        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=EditEmployee&serialized_message=".$serialized_message."&EmployeeID=".$EmployeeID);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditEmployee2'])) {

        $EmployeeID = clean_input($_POST['EmployeeID']);
        $DepartmentID = clean_input($_POST['DepartmentID']);
        $PositionID = clean_input($_POST['PositionID']);
        $EmployeeTypeID = clean_input($_POST['EmployeeTypeID']);
        $EmployeeCode = clean_input($_POST['EmployeeCode']);
        $OJTDate = clean_input($_POST['OJTDate']);
        $HireDate = clean_input($_POST['HireDate']);
        $FirstName = clean_input($_POST['FirstName']);
        $MiddleName = clean_input($_POST['MiddleName']);
        $LastName = clean_input($_POST['LastName']);
        $ExtensionName = clean_input($_POST['ExtensionName']);
        $salary = clean_input($_POST['salary']);
        $contract = clean_input($_POST['contract']);
        $PayPeriod = clean_input($_POST['PayPeriod']);

        $SSSPremium = clean_input($_POST['SSSPremium']);
        $HDMFPremium = clean_input($_POST['HDMFPremium']);
        $PHICPremium = clean_input($_POST['PHICPremium']);
        $WorkSchedID = clean_input($_POST['WorkSchedID']);
        
        // check if employee-code is given
        if ($EmployeeCode != "") { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the employee code."; }
        // check if employee type is given
        if ($EmployeeTypeID != 0 && $EmployeeTypeID != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please select from the list of employee-types."; }
        // check if first name is given
        if ($FirstName != "") { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the first name."; }
        // check if middle name is given
        if ($MiddleName != "") { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the middle name."; }
        // check if last name is given
        if ($LastName != "") { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the last name."; }
        // check if position is given
        if ($PositionID != 0 && $PositionID != '') { $g = TRUE; } 
        else { $g = FALSE; $message[] = "Please select from the list of positions."; }
        // check if department is given
        if ($DepartmentID != 0 && $DepartmentID != '') { $h = TRUE; } 
        else { $h = FALSE; $message[] = "Please select from the list of departments."; }
        // check if employee type is given
        if ($salary != 0 && $salary != '') { $i = TRUE; } 
        else { $i = FALSE; $message[] = "Please enter the salary."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e && $g && $h && $i ) {
            if ($contract == 1) {
                $MonthlyRate = $salary; 
                $DailyRate = 0.00; 
            } elseif ($contract == 2) {
                $DailyRate = $salary; 
                $MonthlyRate = 0.00; 
            }

            // get the old etype, did, pid, daily, monthly of employee
            $sql = "SELECT EmployeeTypeID, PositionID, DepartmentID, DailyRate, MonthlyRate 
                    FROM employees 
                    WHERE EmployeeID = '$EmployeeID'";
            $ores = query($sql); $orow = fetch_array($ores); 
            $old_EmployeeTypeID = $orow[0]; $old_PositionID = $orow[1]; 
            $old_DepartmentID = $orow[2]; $old_daily = $orow[3]; $old_monthly = $orow[4]; 

            // update data
            $sql = "UPDATE employees
                    SET EmployeeCode = '$EmployeeCode',
                        EmployeeTypeID = '$EmployeeTypeID',
                        OJTDate = '$OJTDate',
                        HireDate = '$HireDate',
                        FirstName = '$FirstName',
                        MiddleName = '$MiddleName',
                        LastName = '$LastName', 
                        ExtensionName = '$ExtensionName',
                        DepartmentID = '$DepartmentID',
                        PositionID = '$PositionID',
                        DailyRate = '$DailyRate',
                        MonthlyRate = '$MonthlyRate',
                        PayPeriod = '$PayPeriod',
                        SSSPremium = '$SSSPremium',
                        HDMFPremium = '$HDMFPremium',
                        PHICPremium = '$PHICPremium',
                        WorkSchedID = '$WorkSchedID',
                        UserID = '$_SESSION[UserID]',
                        UserDTime = NOW()
                    WHERE EmployeeID = '$EmployeeID'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'employees', $EmployeeID);

                if ($old_etype != $etype) {
                    // get the old type of employee
                    $sql = "SELECT EmployeeTypeName FROM employees_types WHERE EmployeeTypeID = '$old_etype'";
                    $ot_res = query($sql); $ot_row = fetch_array($ot_res); $fr_status = $ot_row[0]; 
                    // get the new type of employee
                    $sql = "SELECT EmployeeTypeName FROM employees_types WHERE EmployeeTypeID = '$etype'";
                    $nt_res = query($sql); $nt_row = fetch_array($nt_res); $to_status = $nt_row[0]; 

                    // update employee history
                    $sql = "INSERT INTO employees_histories( htype, EmployeeID, details1, details2, UserID, UserDTime )
                            VALUES( 2, '$EmployeeID', '$fr_status', '$to_status', '$_SESSION[UserID]', NOW() )";
                    query($sql); 
                }
                if ($old_pid != $pid) {
                    // get the old position of employee
                    $sql = "SELECT PositionName FROM positions WHERE PositionID = '$old_pid'";
                    $op_res = query($sql); $op_row = fetch_array($op_res); $fr_position = $op_row[0]; 
                    // get the new position of employee
                    $sql = "SELECT PositionName FROM positions WHERE PositionID = '$pid'";
                    $np_res = query($sql); $np_row = fetch_array($np_res); $to_position = $np_row[0]; 

                    // insert employee history
                    $sql = "INSERT INTO employees_histories( htype, EmployeeID, details1, details2, UserID, UserDTime )
                            VALUES( 3, '$EmployeeID', '$fr_position', '$to_position', '$_SESSION[UserID]', NOW() )";
                    query($sql); 
                }
                if ($old_did != $did) {
                    // get the old department of employee
                    $sql = "SELECT DepartmentName FROM departments WHERE DepartmentID = '$old_did'";
                    $od_res = query($sql); $od_row = fetch_array($od_res); $fr_department = $od_row[0]; 
                    // get the new department of employee
                    $sql = "SELECT DepartmentName FROM departments WHERE DepartmentID = '$did'";
                    $nd_res = query($sql); $nd_row = fetch_array($nd_res); $to_department = $nd_row[0]; 

                    // insert employee history
                    $sql = "INSERT INTO employees_histories( htype, EmployeeID, details1, details2, UserID, UserDTime )
                            VALUES( 4, '$EmployeeID', '$fr_department', '$to_department', '$_SESSION[UserID]', NOW() )";
                    query($sql); 
                }
                if ($old_daily != $daily_rate) {
                    // insert employee history
                    $sql = "INSERT INTO employees_histories( htype, EmployeeID, details1, details2, UserID, UserDTime )
                            VALUES( 5, '$EmployeeID', 'From ".$old_daily." daily', 'To ".$daily_rate." daily', '$_SESSION[UserID]', NOW() )";
                    query($sql); 
                }
                if ($old_monthly != $monthly_rate) {
                    // insert employee history
                    $sql = "INSERT INTO employees_histories( htype, EmployeeID, details1, details2, UserID, UserDTime )
                            VALUES( 5, '$EmployeeID', 'From ".$old_monthly." monthly', 'To ".$monthly_rate." monthly', '$_SESSION[UserID]', NOW() )";
                    query($sql); 
                }
                
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&UpdateEmployee=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update employee details because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=EditEmployee&serialized_message=".$serialized_message."&EmployeeID=".$EmployeeID);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditBank'])) {

        $EmployeeID = clean_input($_POST['EmployeeID']);
        $BankName = clean_input($_POST['BankName']);
        $Branch = clean_input($_POST['Branch']);
        $AccountNo = clean_input($_POST['AccountNo']);
        $AccountName = clean_input($_POST['AccountName']);
        $SwiftCode = clean_input($_POST['SwiftCode']);

        // check if BankName is given
        if ($BankName != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the Bank Name."; }
        // check if Branch is given
        if ($Branch != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the Branch Name."; }
        // check if AccountNo is given
        if ($AccountNo != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the Account Number."; }
        // check if AccountName is given
        if ($AccountName != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the Account Name."; }

        // If data pass all tests, proceed
        if ( $a && $b && $c && $d ) {  
            $sql = "UPDATE employees_banks
                    SET BankName = '$BankName',
                        Branch = '$Branch',
                        AccountNo = '$AccountNo',
                        AccountName = '$AccountName',
                        SwiftCode = '$SwiftCode'
                    WHERE EmployeeID = '$EmployeeID'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'employees_banks', $BankID);
                
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EditBank=1&EmployeeID=".$EmployeeID);
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update employee's bank details because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=EditBank&serialized_message=".$serialized_message);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditEmployeePDS'])) {

        $EmployeeID = clean_input($_POST['EmployeeID']);
        $sex = clean_input($_POST['sex']);
        $bdate = clean_input($_POST['bdate']);
        $bplace = clean_input($_POST['bplace']);
        $civil_stat = clean_input($_POST['civil_stat']);
        $citizenship = clean_input($_POST['citizenship']);
        $height = clean_input($_POST['height']);
        $weight = clean_input($_POST['weight']);
        $blood_type = clean_input($_POST['blood_type']);
        $st_addr = clean_input($_POST['st_addr']);
        $brgy_addr = clean_input($_POST['brgy_addr']);
        $city_addr = clean_input($_POST['city_addr']);
        $perm_addr = clean_input($_POST['perm_addr']);
        $tel_no = clean_input($_POST['tel_no']);
        $cp_no = clean_input($_POST['cp_no']);
        $email = clean_input($_POST['email']);
        $tin = clean_input($_POST['tin']);
        $sss_id = clean_input($_POST['sss_id']);
        $philhealth = clean_input($_POST['philhealth']);
        $pagibig = clean_input($_POST['pagibig']);
        $prc_num = clean_input($_POST['prc_num']);
        $cse_num = clean_input($_POST['cse_num']);
        $pagibig = clean_input($_POST['pagibig']);
        $gsis_id = clean_input($_POST['gsis_id']);
        $facebook = clean_input($_POST['facebook']);
        $linkedin = clean_input($_POST['linkedin']);
        
        // check if sex is given
        if ($sex != "") { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the sex."; }
        // check if bdate is given
        if ($bdate != "") { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the birth date."; }
        // check if bplace is given
        if ($bplace != "") { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the birth place."; }
        // check if civil_stat is given
        if ($civil_stat != "") { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the civil status."; }
        // check if citizenship is given
        if ($citizenship != "") { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the citizenship."; }
        // check if brgy_addr is given
        if ($brgy_addr != "") { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please enter the barangay address."; }
        // check if city_addr is given
        if ($city_addr != "") { $g = TRUE; } 
        else { $g = FALSE; $message[] = "Please enter the city/municipal address."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e && $f && $g ) {
            // update data
            $sql = "UPDATE employees_pds
                    SET sex = '$sex',
                        bdate = '$bdate',
                        bplace = '$bplace',
                        civil_stat = '$civil_stat',
                        citizenship = '$citizenship', 
                        height = '$height',
                        weight = '$weight',
                        blood_type = '$blood_type',
                        st_addr = '$st_addr',
                        brgy_addr = '$brgy_addr',
                        city_addr = '$city_addr',
                        perm_addr = '$perm_addr',
                        tel_no = '$tel_no',
                        cp_no = '$cp_no',
                        email = '$email',
                        tin = '$tin',
                        sss_id = '$sss_id',
                        philhealth = '$philhealth',
                        pagibig = '$pagibig',
                        prc_num = '$prc_num',
                        cse_num = '$cse_num',
                        gsis_id = '$gsis_id',
                        facebook = '$facebook',
                        linkedin = '$linkedin'
                    WHERE EmployeeID = '$EmployeeID'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'employees_pds', $EmployeeID);
                
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&EditEmployeePDS=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update employee-information because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to add_pds.php page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=EditEmployeePDS&serialized_message=".$serialized_message."&EmployeeID=".$EmployeeID);
            exit();
        }
    }

    if (isset ($_POST['SubmitEditEmergencyContact'])) {

        $EmployeeID = clean_input($_POST['EmployeeID']);
        $cname = clean_input($_POST['cname']);
        $relationship = clean_input($_POST['relationship']);
        $address = clean_input($_POST['address']);
        $tel_no = clean_input($_POST['tel_no']);
        
        // check if cname is given
        if ($cname != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the name of contact."; }
        // check if source of routing is given
        if ($relationship != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the relationship of contact person."; }
        // check if recipient of routing is given
        if ($address != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the address of contact person."; }
        // check if recipient of routing is given
        if ($tel_no != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the contact number."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d ) {
            // update data
            $sql = "UPDATE employees_emergency
                    SET cname = '$cname',
                        relationship = '$relationship',
                        address = '$address',
                        tel_no = '$tel_no'
                    WHERE EmployeeID = '$EmployeeID'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'employees_emergency', $EmployeeID);
                
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&EditEmergencyContact=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update employee's emergency contact person because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=EditEmergencyContact&serialized_message=".$serialized_message."&EmployeeID=".$EmployeeID);
            exit();
        }
            
    }

    if (isset ($_POST['SubmitEditFamilyBackground'])) {

        $EmployeeID = clean_input($_POST['EmployeeID']);
        $s_lname = clean_input($_POST['s_lname']);
        $s_fname = clean_input($_POST['s_fname']);
        $s_mname = clean_input($_POST['s_mname']);
        $s_ename = clean_input($_POST['s_ename']);
        $s_bdate = clean_input($_POST['s_bdate']);
        $s_bplace = clean_input($_POST['s_bplace']);
        $s_occupation = clean_input($_POST['s_occupation']);
        $s_employer = clean_input($_POST['s_employer']);
        $s_employer_addr = clean_input($_POST['s_employer_addr']);
        $s_employer_num = clean_input($_POST['s_employer_num']);
        $f_lname = clean_input($_POST['f_lname']);
        $f_fname = clean_input($_POST['f_fname']);
        $f_mname = clean_input($_POST['f_mname']);
        $f_ename = clean_input($_POST['f_ename']);
        $m_lname = clean_input($_POST['m_lname']);
        $m_fname = clean_input($_POST['m_fname']);
        $m_mname = clean_input($_POST['m_mname']);
        $m_ename = clean_input($_POST['m_ename']);
        
        // check if father's first name is given
        if ($f_fname != "") { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the first name of father."; }
        // check if father's middle name is given
        if ($f_mname != "") { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the middle name of father."; }
        // check if father's last name is given
        if ($f_lname != "") { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the last name of father."; }
        // check if mother's first name is given
        if ($m_fname != "") { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the first name of mother."; }
        // check if mother's middle name is given
        if ($m_mname != "") { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the middle name of mother."; }
        // check if mother's last name is given
        if ($m_lname != "") { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please enter the last name of mother."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e && $f ) {
            // update data
            $sql = "UPDATE employees_families
                    SET s_lname = '$s_lname',
                        s_fname = '$s_fname',
                        s_mname = '$s_mname',
                        s_ename = '$s_ename',
                        s_bdate = '$s_bdate',
                        s_bplace = '$s_bplace',
                        s_occupation = '$s_occupation', 
                        s_employer = '$s_employer',
                        s_employer_addr = '$s_employer_addr',
                        s_employer_num = '$s_employer_num',
                        f_lname = '$f_lname',
                        f_fname = '$f_fname',
                        f_mname = '$f_mname',
                        f_ename = '$f_ename',
                        m_lname = '$m_lname',
                        m_fname = '$m_fname',
                        m_mname = '$m_mname',
                        m_ename = '$m_ename'
                    WHERE EmployeeID = '$EmployeeID'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'employees_families', $EmployeeID);
                
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&EditFamilyBackground=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update employee's family background because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=EditFamilyBackground&serialized_message=".$serialized_message."&EmployeeID=".$EmployeeID);
            exit();
        }
    }

    if (isset ($_POST['SubmitEditEducation'])) {

        $sid = clean_input($_POST['sid']);
        $slevel = clean_input($_POST['slevel']);
        $school = clean_input($_POST['school']);
        $sstart = clean_input($_POST['sstart']);
        $send = clean_input($_POST['send']);
        $grad_yr = clean_input($_POST['grad_yr']);
        $honors = clean_input($_POST['honors']);

        if ($slevel > 3) {
            $degree = clean_input($_POST['degree']);
            $level_earned = clean_input($_POST['level_earned']);
        }

        // check if education level is given
        if ($slevel != 0 && $slevel != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the level of education."; }
        // check if name of school is given
        if ($school != "") { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the name of school."; }
        // check if start date is given
        if ($sstart != "") { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the start date of school."; }
        // check if end date is given
        if ($send != "") { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the end date of school."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d ) {
            if ($slevel == 1) { $degree = 'Elementary'; $level_earned = ''; 
            } elseif ($slevel == 2) { $degree = 'Secondary'; $level_earned = ''; 
            } elseif ($slevel == 3) { $degree = 'Vocational'; $level_earned = ''; 
            }

            // update data
            $sql = "UPDATE employees_schools
                    SET slevel = '$slevel',
                        school = '$school',
                        degree = '$degree',
                        sstart = '$sstart',
                        send = '$send', 
                        level_earned = '$level_earned',
                        grad_yr = '$grad_yr',
                        honors = '$honors' 
                    WHERE sid = '$sid'
                    LIMIT 1";
            echo $sql; 
            if (query($sql)) {
                $sql = "SELECT EmployeeID FROM employees_schools WHERE sid = '$sid'";
                $res = query($sql); 
                $row = fetch_array($res); 
                $EmployeeID = $row[0]; 
                
                // log the activity
                log_user(2, 'employees_schools', $EmployeeID);
                
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&EditEducation=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update employee's educational background because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=EditEducation&serialized_message=".$serialized_message."&sid=".$sid);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitEditDependent'])) {

        $did = clean_input($_POST['did']);
        $dname = clean_input($_POST['dname']);
        $relationship = clean_input($_POST['relationship']);
        $bdate = clean_input($_POST['bdate']);
        $bplace = clean_input($_POST['bplace']);
    
        // check if dname is given
        if ($dname != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the name of dependent."; }
        // check if relationship is given
        if ($relationship != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the relationship with employee."; }
        // check if bdate is given
        if ($bdate != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the birth date."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c ) {
            // get the EmployeeID
            $sql = "SELECT EmployeeID FROM employees_dependents WHERE did = '$did'";
            $res = query($sql); $row = fetch_array($res); $EmployeeID = $row[0]; 

            // update data
            $sql = "UPDATE employees_dependents
                    SET dname = '$dname',
                        relationship = '$relationship',
                        bdate = '$bdate',
                        bplace = '$bplace'
                    WHERE did = '$did'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'employees_dependents', $EmployeeID);
                
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&EditDependent=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update dependent because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=EditDependent&serialized_message=".$serialized_message."&did=".$did);
            exit();
        }
            
    }

    if (isset ($_POST['SubmitEditWorkExperience'])) {

        $eeid = clean_input($_POST['eeid']);
        $estart = clean_input($_POST['estart']);
        $eend = clean_input($_POST['eend']);
        $position = clean_input($_POST['position']);
        $company = clean_input($_POST['company']);
        $salary = real_escape_string($_POST['salary']);
        $status = clean_input($_POST['status']);
        
        // check if start date is given
        if ($estart != "") { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the start date of work."; }
        // check if end date is given
        if ($eend != "") { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the end date of work."; }
        // check if position is given
        if ($position != "") { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter position."; }
        // check if company name is given
        if ($company != "") { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the company name."; }
        // check if salary is given
        if ($salary != '0.00' && $salary != '') { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the salary."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e ) {
            // update data
            $sql = "UPDATE employees_experiences
                    SET estart = '$estart',
                        eend = '$eend',
                        position = '$position',
                        company = '$company',
                        salary = '$salary', 
                        status = '$status' 
                    WHERE eeid = '$eeid'
                    LIMIT 1";
            if (query($sql)) {
                $sql = "SELECT EmployeeID FROM employees_experiences WHERE eeid = '$eeid'";
                $res = query($sql); 
                $row = fetch_array($res); 
                $EmployeeID = $row[0]; 
                
                // log the activity
                log_user(2, 'employees_experiences', $EmployeeID);
                
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&EditWorkExperience=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update employee's work experience because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=EditWorkExperience&serialized_message=".$serialized_message."&eeid=".$eeid);
            exit();
        }
    }

    if (isset ($_POST['SubmitEditTraining'])) {

        $tid = clean_input($_POST['tid']);
        $tname = clean_input($_POST['tname']);
        $tstart = clean_input($_POST['tstart']);
        $tend = clean_input($_POST['tend']);
        $nhours = clean_input($_POST['nhours']);
        $ttype = clean_input($_POST['ttype']);
        $sponsor = clean_input($_POST['sponsor']);
        
        // check if tname is given
        if ($tname != "") { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the name of training."; }
        // check if tstart is given
        if ($tstart != "") { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the start date of training."; }
        // check if tend is given
        if ($tend != "") { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the end date of training."; }
        // check if nhours is given
        if ($nhours != "") { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the number of hours of training."; }
        // check if ttype is given
        if ($ttype != "") { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the type of training."; }
        // check if sponsor is given
        if ($sponsor != "") { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please enter the sponsor of training."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e && $f ) {
            // update data
            $sql = "UPDATE employees_trainings
                    SET tname = '$tname',
                        tstart = '$tstart',
                        tend = '$tend',
                        nhours = '$nhours',
                        ttype = '$ttype', 
                        sponsor = '$sponsor' 
                    WHERE tid = '$tid'
                    LIMIT 1";
            if (query($sql)) {
                $sql = "SELECT EmployeeID FROM employees_trainings WHERE tid = '$tid'";
                $res = query($sql); 
                $row = fetch_array($res); 
                $EmployeeID = $row[0]; 
                
                // log the activity
                log_user(2, 'employees_trainings', $EmployeeID);
                
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&EditTraining=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update employee's training because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=EditTraining&serialized_message=".$serialized_message."&tid=".$tid);
            exit();
        }

    }

    if (isset ($_POST['SubmitEdit201Attachment'])) {

        $aid = clean_input($_POST['aid']);
        $ddate = clean_input($_POST['ddate']);
        $tid = clean_input($_POST['tid']);
        $atitle = clean_input($_POST['atitle']);
        $adesc = clean_input($_POST['adesc']);
        
        // check if aid is given
        if ($aid != 0 && $aid != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of attachments."; }
        // check if ddate is given
        if ($ddate != "") { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the document date."; }
        // check if file type is given
        if ($tid != 0 && $tid != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please select from the list of types of documents."; }
        // check if atitle is given
        if ($atitle != "") { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the title of document."; }
        // check if adesc is given
        if ($adesc != "") { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the description of document."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e ) {
            $sql = "UPDATE employees_attachments
                    SET ddate = '$ddate',
                        tid = '$tid',
                        atitle = '$atitle',
                        adesc = '$adesc'
                    WHERE aid = '$aid'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'employees_attachments', $aid);
                
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=View201Attachment&aid=".$aid."&Edit201Attachment=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update document because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=Edit201Attachment&serialized_message=".$serialized_message."&aid=".$aid);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditPromotion'])) {

        $epid = clean_input($_POST['epid']);
        $PositionID = clean_input($_POST['PositionID']);
        $EmployeeID = clean_input($_POST['EmployeeID']);
        $salary = clean_input($_POST['salary']);
        $benefits = clean_input($_POST['benefits']);
        $EmployeeTypeID = clean_input($_POST['EmployeeTypeID']);
        $adate = clean_input($_POST['adate']);
        
        // check if EmployeeID is given
        if ($EmployeeID != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of employees."; }
        // check if PositionID is given
        if ($PositionID != 0) { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please select from the list of positions."; }
        // check if salary is given
        if ($salary != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the salary."; }
        // check if EmployeeTypeID is given
        if ($EmployeeTypeID != 0) { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please select from the list of status of promotion."; }
        // check if adate is given
        if ($adate != '') { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the date of promotion."; }
        
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e ) {
            // get the old position of employee
            $sql = "SELECT p.PositionName FROM employees e INNER JOIN positions p ON e.PositionID = p.PositionID WHERE e.EmployeeID = '$EmployeeID'";
            $old_res = query($sql); $old_row = fetch_array($old_res); $fr_position = $old_row[0]; 
            // get the new position of employee
            $sql = "SELECT PositionName FROM positions WHERE PositionID = '$PositionID'";
            $new_res = query($sql); $new_row = fetch_array($new_res); $to_position = $new_row[0]; 

            // update record
            $sql = "UPDATE employees_promotions
                    SET EmployeeID = '$EmployeeID',
                        PositionID = '$PositionID',
                        salary = '$salary',
                        benefits = '$benefits',
                        adate = '$adate',
                        EmployeeTypeID = '$EmployeeTypeID',
                        UserID = '$_SESSION[UserID]',
                        UserDTime = NOW()
                    WHERE epid = '$epid'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'activities', $epid);
                
                // update employee pid
                $sql = "UPDATE employees SET PositionID = '$PositionID' WHERE EmployeeID = '$EmployeeID' LIMIT 1";
                query($sql); 
                
                // update employee history
                $sql = "INSERT INTO employees_histories( htype, EmployeeID, details1, details2, UserID, UserDTime )
                        VALUES( 3, '$EmployeeID', '$fr_position', '$to_position', '$_SESSION[UserID]', NOW() )";
                query($sql); 
                
                // redirect to hris.php
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=BrowsePromotions&EditPromotion=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update promotion because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=EditPromotion&serialized_message=".$serialized_message."&epid=".$epid);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitEditAttendance'])) {

        $aid = clean_input($_POST['aid']);
        $EmployeeID = clean_input($_POST['EmployeeID']);
        $adate = clean_input($_POST['adate']);
        $in1 = clean_input($_POST['in1']);
        $out1 = clean_input($_POST['out1']);
        $in2 = clean_input($_POST['in2']);
        $out2 = clean_input($_POST['out2']);
        $remarks = clean_input($_POST['remarks']);
        
        // check if employee is given
        if ($EmployeeID != "" && $EmployeeID != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of employees."; }
        // check if adate is given
        if ($adate != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the date of Attendance."; }
        // check if in1 is given
        if ( ($in1 != '' && $out1 != '' && $in2 == '' && $out2 == '') // half day morning
            || ($in1 == '' && $out1 == '' && $in2 != '' && $out2 != '') // half day afternoon
            || ($in1 != '' && $out1 != '' && $in2 != '' && $out2 != '') // FULL Attendance 
            || ($in1 != '' && $out1 == '' && $in2 == '' && $out2 != '') // full attendance without break
            ) { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Invalid Attendance."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c ) {

            // get the previous date of attendance 
            $sql = "SELECT adate FROM attendance WHERE aid = '$aid'";
            $ares = query($sql); $arow = fetch_array($ares); 
            $old_adate = $arow[0]; 
            free_result($ares); 

            $sql = "SELECT DAYOFWEEK('$adate')";
            $gres = query($sql); $grow = fetch_array($gres); 
            $DayOfWeek = $grow[0]; 

            // check if attendance date is a rest day for that employee 
            $sql = "SELECT rdid FROM employees_restdays 
                    WHERE EmployeeID = '$EmployeeID' AND YEAR('$adate') = ryear AND MONTH('$adate') = rmonth AND rday = '$DayOfWeek'";
            $er_res = query($sql); $er_num = num_rows($er_res); 

            // check if attendance date is a holiday
            $sql = "SELECT htype FROM holidays WHERE TO_DAYS('$adate') = TO_DAYS(hdate)";
            $hres = query2($sql); $hnum = num_rows($hres); 
            if ($hnum > 1) { // double holiday
                if ($er_num > 0) { $wdid = 8; $wdid_field = 'wdid8'; 
                } else { $wdid = 7; $wdid_field = 'wdid7'; 
                }
            } elseif ($hnum > 0) {
                $hrow = fetch_array(($hres)); 
                $htype = $hrow[0]; 

                if ($htype == 1) {
                    if ($er_num > 0) { $wdid = 6; $wdid_field = 'wdid6'; 
                    } else { $wdid = 5; $wdid_field = 'wdid5'; 
                    }
                } elseif ($htype == 2) {
                    if ($er_num > 0) { $wdid = 4; $wdid_field = 'wdid4'; 
                    } else { $wdid = 3; $wdid_field = 'wdid3'; 
                    }
                }
            } else {
                // just a normal working day. 
                if ($er_num > 0) { $wdid = 2; $wdid_field = 'wdid2'; 
                } else { $wdid = 1; $wdid_field = 'wdid1'; 
                }
            }

            // get the rate for this work day
            $sql = "SELECT ".$wdid_field." FROM rates WHERE RName = 'WRate' AND RYear = YEAR('$adate')";
            $rres = query2($sql); $rrow = fetch_array($rres); 
            $multiplier = $rrow[0]; 
            free_result($rres); 

            // get the work hours payroll type of employee
            $sql = "SELECT h.in1, h.in1, h.in2, h.in2, h.NumHrs, h.OutNxtDay, e.PayPeriod, e.DailyRate, e.MonthlyRate, e.wdtype 
                    FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
                    WHERE e.EmployeeID = '$EmployeeID'";
            $hres = query($sql); $hrow = fetch_array($hres); 
            
            $intended_in1 = $hrow[0]; 
            $intended_out1 = $hrow[1]; 
            $intended_in2 = $hrow[2]; 
            $intended_out2 = $hrow[3]; 
            $NumHrs = $hrow[4]; 
            $OutNxtDay = $hrow[5]; 
            $PayPeriod = $hrow[6]; 
            $DailyRate = $hrow[7]; 
            $MonthlyRate = $hrow[8]; 
            $wdtype = $hrow[9]; 
            $credit = 0.00; 
            $tardiness = 0; 
            $undertime = 0; 

            if ($in1 != '' && $out1 != '' && $in2 == '' && $out2 == '') { // half day morning

                $status = 2; $credit = 0.5; $NightDiff = '0.00'; $remarks = 'Half-day AM'; $tardiness = 0; $undertime = 0; 
                $sql = "SELECT TIMESTAMPDIFF(MINUTE, '".$adate." ".$intended_in1."', '".$adate." ".$in1."'), 
                            TIMESTAMPDIFF(MINUTE, '".$adate." ".$out1."', '".$adate." ".$intended_out1."')";
                $td_res = query($sql); $td_row = fetch_array($td_res); 
                
                if ($td_row[0] > 0) $tardiness += $td_row[0]; 
                if ($td_row[1] > 0) $undertime += $td_row[1]; 
                
            } elseif ($in1 == '' && $out1 == '' && $in2 != '' && $out2 != '') { // half day afternoon
    
                $status = 2; $credit = 0.5; $NightDiff = '0.00'; $remarks = 'Half-day PM'; $tardiness = 0; $undertime = 0; 
                $sql = "SELECT TIMESTAMPDIFF(MINUTE, '".$adate." ".$intended_in2."', '".$adate." ".$in2."' ),
                            TIMESTAMPDIFF(MINUTE, '".$adate." ".$out2."', '".$adate." ".$intended_out2."')";
                $td_res = query($sql); $td_row = fetch_array($td_res); 
                
                if ($td_row[0] > 0) $tardiness += $td_row[0]; 
                if ($td_row[1] > 0) $undertime += $td_row[1]; 
    
            } elseif ($in1 != '' && $out1 != '' && $in2 != '' && $out2 != '') { // full attendance
    
                $status = 1; $credit = 1.0; $NightDiff = '0.00'; $remarks = 'Full Attendance'; $tardiness = 0; $undertime = 0; 
                $sql = "SELECT TIMESTAMPDIFF(MINUTE, '".$adate." ".$intended_in1."', '".$adate." ".$in1."'), 
                            TIMESTAMPDIFF(MINUTE, '".$adate." ".$out1."', '".$adate." ".$intended_out1."'),
                            TIMESTAMPDIFF(MINUTE, '".$adate." ".$intended_in2."', '".$adate." ".$in2."'), 
                            TIMESTAMPDIFF(MINUTE, '".$adate." ".$out2."', '".$adate." ".$intended_out2."')";
                $td_res = query($sql); $td_row = fetch_array($td_res); 
                
                if ($td_row[0] > 0) $tardiness += $td_row[0];
                if ($td_row[1] > 0) $undertime += $td_row[1]; 
                if ($td_row[2] > 0) $tardiness += $td_row[2];
                if ($td_row[3] > 0) $undertime += $td_row[3]; 
                
            } elseif ($in1 != '' && $out1 == '' && $in2 == '' && $out2 != '') { // full attendance without break
    
                $status = 1; $credit = 1.0; $NightDiff = '0.00'; $remarks = 'Full Attendance w/out break'; $tardiness = 0; $undertime = 0; 
                $sql = "SELECT TIMESTAMPDIFF(MINUTE, '".$adate." ".$intended_in1."', '".$adate." ".$in1."'), 
                            TIMESTAMPDIFF(MINUTE, '".$adate." ".$out2."', '".$adate." ".$intended_out2."')";
                $td_res = query($sql); $td_row = fetch_array($td_res); 
                
                if ($td_row[0] > 0) $tardiness += $td_row[0];
                if ($td_row[1] > 0) $undertime += $td_row[3]; 
                $out1 = $intended_out1;
                $in2 = $intended_in2; 
                
            }
    
            // update attendance
            $sql = "UPDATE attendance
                    SET EmployeeID = '$EmployeeID',
                        adate = '$adate',
                        in1 = '$in1',
                        out1 = '$out1',
                        in2 = '$in2',
                        out2 = '$out2',
                        wdid = '$wdid',
                        status = '$status',
                        credit = '$credit',
                        multiplier = '$multiplier',
                        tardiness = '$tardiness',
                        undertime = '$undertime',
                        NightDiff = '$NightDiff',
                        remarks = '$remarks',
                        UserID = '$_SESSION[UserID]',
                        UserDTime = NOW()
                    WHERE aid = '$aid'
                    LIMIT 1";
            
            if (query($sql)) {
                // if cycleid of old date != cycleid of new date, summarize attendance for both cycles fo this employee

                // summarize attendance of old date
                SummarizeAttendance($EmployeeID, $old_adate); 
                // summarize attendance of new date
                SummarizeAttendance($EmployeeID, $adate); 
                
                // log the activity
                log_user(2, 'attendance', $aid);
                
                // redirect to communication details
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewAttendance&aid=".$aid."&EditAttendance=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update employee-attendance because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=EditAttendance=&aid=".$aid."&serialized_message=".$serialized_message);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitEditOutputEntry'])) {

        $odid = clean_input($_POST['odid']);
        $target_objective = clean_input($_POST['target_objective']);
        $target_points = clean_input($_POST['target_points']);
        $actual_output = clean_input($_POST['actual_output']);
        $actual_points = clean_input($_POST['actual_points']);

        // check if target_objective is given
        if ($target_objective != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the work objective."; }
        // check if target_points is given
        if ($target_points != '' && $target_points != 0) { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the target points."; }
        
        // If data pass all tests, proceed
        if ( $a && $b ) {
            // get oid from outputs_details
            $sql = "SELECT oid FROM outputs_details WHERE odid = '$odid'";
            $ores = query($sql); $orow = fetch_array($ores); $oid = $orow[0]; 

            // update data 
            $sql = "UPDATE outputs_details 
                    SET target_objective = '$target_objective', 
                        target_points = '$target_points', 
                        actual_output = '$actual_output', 
                        actual_points = '$actual_points'
                    WHERE odid = '$odid'
                    LIMIT 1";
            if (query($sql)) {

                // get the sum of points
                $sql = "SELECT SUM(target_points), SUM(actual_points) FROM outputs_details WHERE oid = '$oid'";
                $sres = query($sql); $srow = fetch_array($sres); 
                $target_points = $srow[0]; $actual_points = $srow[1]; 
                // update the output
                $sql = "UPDATE outputs SET target_points = '$target_points', actual_points = '$actual_points' WHERE oid = '$oid' LIMIT 1";
                query($sql); 

                // log the activity
                log_user(2, 'outputs_details', $odid);
                
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewOutput&oid=".$oid."&EditOutputEntry=1");
                exit();

            } else {
                ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not update employee-output entry because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                <?PHP
            }


        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=EditOutputEntry&serialized_message=".$serialized_message."&odid=".$odid);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditOvertime'])) {

        $eoid = clean_input($_POST['eoid']);
        $EmployeeID = clean_input($_POST['EmployeeID']);
        $hours = clean_input($_POST['hours']);
        $odate = clean_input($_POST['odate']);
        $wsid = clean_input($_POST['wsid']);
        $remarks = clean_input($_POST['remarks']);
        
        // check if EmployeeID is given
        if ($EmployeeID != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of employees."; }
        // check if hours is given
        if ($hours != '' && $hours != 0) { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the number of hours of overtime."; }
        // check if odate is given
        if ($odate != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the date of overtime."; }
        // check if wsid is given
        if ($wsid != 0) { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please select from the list of work shifts."; }
        
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d ) {
            // get the old date of the overtime
            $sql = "SELECT odate FROM employees_overtime WHERE eoid = '$eoid'";
            $ores = query($sql); $orow = fetch_array($ores); $old_date = $orow[0]; 
            free_result($ores); 

            // get the day of the date of overtime
            $sql = "SELECT TO_DAYS('$odate'), DAYOFWEEK('$odate')";
            $dres = query($sql); $drow = fetch_array($dres); 
            $int_ot = $drow[0]; $DayOfWeek = $drow[1];
            free_result($dres); 
        
            // check if overtime date is a rest day for that employee 
            $sql = "SELECT rdid FROM employees_restdays 
                    WHERE EmployeeID = '$EmployeeID' AND YEAR('$odate') = ryear AND MONTH('$odate') = rmonth AND rday = '$DayOfWeek'";
            $er_res = query($sql); $er_num = num_rows($er_res); 
            free_result($er_res); 
            
            // check if overtime date is a holiday
            $sql = "SELECT htype FROM holidays WHERE TO_DAYS('$odate') = TO_DAYS(hdate)";
            $hres = query2($sql); $hnum = num_rows($hres); 
            if ($hnum > 1) { // double holiday
                if ($er_num > 0) { $wdid = 8; $wdid_field = 'wdid8'; 
                } else { $wdid = 7; $wdid_field = 'wdid7'; 
                }
            } elseif ($hnum == 1) { // only one holiday
                $hrow = fetch_array($hres); 
                $htype = $hrow[0]; 
                if ($htype == 1) {
                    if ($er_num > 0) { $wdid = 6; $wdid_field = 'wdid6'; 
                    } else { $wdid = 5; $wdid_field = 'wdid5'; 
                    }
                } elseif ($htype == 2) {
                    if ($er_num > 0) { $wdid = 4; $wdid_field = 'wdid4'; 
                    } else { $wdid = 3; $wdid_field = 'wdid3'; 
                    }
                }
            } else {
                // just a normal working day. 
                if ($er_num > 0) { $wdid = 2; $wdid_field = 'wdid2'; 
                } else { $wdid = 1; $wdid_field = 'wdid1'; 
                }
            }
            free_result($hres); 
            
            // get the number of work days of the salary cycle the overtime date falls into
            $sql = "SELECT WorkDaysNum FROM payrolls_cycles WHERE TO_DAYS(CycleStart) <= TO_DAYS('$odate') AND TO_DAYS('$odate') <= TO_DAYS(CycleEnd)";
            $wres = query($sql); $wrow = fetch_array($wres); $wdays = $wrow[0]; 
            free_result($wres); 
            
            // get the daily and monthly rates of the employee
            $sql = "SELECT DailyRate, MonthlyRate, wdtype FROM employees WHERE EmployeeID = '$EmployeeID'";
            $rres = query($sql); $rrow = fetch_array($rres); 
            $DailyRate = $rrow[0]; $MonthlyRate = $rrow[1]; $wdtype = $rrow[2]; 
            free_result($rres); 

            if ($DailyRate > 0.00 && $MonthlyRate == 0.00) {
                $day_rate = $DailyRate; 
                $hr_rate = $DailyRate / $NumHrs; 
            } elseif ($DailyRate == 0.00 && $MonthlyRate > 0.00) {
                // get the number of work days in a year for this employee
                $sql = "SELECT wdays FROM working_days WHERE wdtype = '$wdtype' AND YEAR(wdyear) = YEAR('$odate')";
                $wd_res = query2($sql); $wd_row = fetch_array($wd_res); 
                $wdays = $wd_row[0]; 
                free_result($wd_res); 
                $day_rate = ( $MonthlyRate * 12 ) / $wdays; 
                $hr_rate = $DailyRate / $NumHrs; 
            }
            
            // get the multiplier for the rate
            if ($wsid == 1) {
                $sql = "SELECT ".$wdid_field." FROM rates WHERE RName = 'OT' AND RYear = YEAR('$odate')";
            } elseif ($wsid == 2) {
                $sql = "SELECT ".$wdid_field." FROM rates WHERE RName = 'NDOT' AND RYear = YEAR('$odate')";
            }
            $mul_res = query2($sql); $mul_row = fetch_array($mul_res); 
            $multiplier = $mul_row[0]; 
            free_result($mul_res); 
            
            // get the value of overtime 
            $ot_value = $hours * ($hr_rate * $multiplier); 

            $sql = "UPDATE employees_overtime
                    SET EmployeeID = '$EmployeeID',
                        odate = '$odate',
                        hours = '$hours',
                        hourly_rate = '$hr_rate',
                        wdid = '$wdid',
                        wsid = '$wsid', 
                        multiplier = '$multiplier',
                        ot_value = '$ot_value',
                        remarks = '$remarks',
                        UserID = '$_SESSION[UserID]',
                        UserDTime = NOW()
                    WHERE eoid = '$eoid'
                    LIMIT 1";
            if (query($sql)) {

                // summarize overtime of old date
                SummarizeOvertime($EmployeeID, $old_date); 
                // summarize overtime of new date
                SummarizeOvertime($EmployeeID, $odate); 

                // log the activity
                log_user(2, 'employees_overtime', $eoid);
                
                // redirect to communication details
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewOvertime&eoid=".$eoid."&EditOvertime=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update employee-overtime because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=EditOvertime&serialized_message=".$serialized_message."&eoid=".$eoid);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitEditLeaveCredits'])) {

        $lcid = clean_input($_POST['lcid']);
        $vacation = clean_input($_POST['vacation']);
        $sick = clean_input($_POST['sick']);
        $incentive = clean_input($_POST['incentive']);
        $maternity = clean_input($_POST['maternity']);
        $paternity = clean_input($_POST['paternity']);
        $parental = clean_input($_POST['parental']);

        // check if lcid is given
        if ($lcid != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of leave credits."; }
        // check if vacation is given
        if ($vacation != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the vacation leaves."; }
        // check if sick is given
        if ($sick != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the sick leave."; }
        // check if incentive is given
        if ($incentive != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the service incentive leave."; }
        // check if maternity is given
        if ($maternity != '') { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the maternity leave."; }
        // check if paternity is given
        if ($paternity != '') { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please enter the paternity leave."; }
        // check if parental is given
        if ($parental != '') { $g = TRUE; } 
        else { $g = FALSE; $message[] = "Please enter the parental leave."; }
        
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e && $f && $g ) {

            $sql = "INSERT INTO leave_credits( lcyear, vacation, sick, incentive, maternity, paternity, parental )
                    VALUES( '$lcyear', '$vacation', '$sick', '$incentive', '$maternity', '$paternity', '$parental' )";
            $sql = "UPDATE leave_credits
                    SET vacation = '$vacation',
                        sick = '$sick',
                        incentive = '$incentive',
                        maternity = '$maternity',
                        paternity = '$paternity',
                        parental = '$parental'
                    WHERE lcid = '$lcid'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'leave_credits', $lcid);
                
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseLeaveCredits&EditLeaveCredits=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not add Leave Credits because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }

        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddLeaveCredits&serialized_message=".$serialized_message."&lcyear=".$lcyear."&vacation=".$vacation."&sick=".$sick."&incentive=".$incentive."&maternity=".$maternity."&paternity=".$paternity."&parental=".$parental);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditLeaveApplication'])) {

        $elid = clean_input($_POST['elid']);
        $elnum = clean_input($_POST['elnum']);
        $EmployeeID = clean_input($_POST['EmployeeID']);
        $lid = clean_input($_POST['lid']);
        $credit = clean_input($_POST['credit']);
        $ldate = clean_input($_POST['ldate']);
        $remarks = clean_input($_POST['remarks']);
        
        // check if elnum is given
        if ($elnum != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the control number."; }
        // check if EmployeeID is given
        if ($EmployeeID != 0) { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please select from the list of employees."; }
        // check if lid is given
        if ($lid != 0) { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please select from the list of types of leave."; }
        // check if ldate is given
        if ($ldate != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the start date of leave."; }
        // check if credit is given
        if ($credit != 0) { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please select from the list of leave credits."; }
        
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e ) {
            // get the details of the leave
            $sql = "SELECT EmployeeID, TO_DAYS(ldate), stats 
                    FROM employees_leaves
                    WHERE elid = '$elid'";
            $res = query($sql); 
            $row = fetch_array($res); 
            
            $old_EmployeeID = $row[0]; $old_start = $row[1]; $old_stats = $row[2]; 
            
            // update data
            $sql = "UPDATE employees_leaves
                    SET elnum = '$elnum',
                        EmployeeID = '$EmployeeID',
                        lid = '$lid',
                        credit = '$credit',
                        ldate = '$ldate',
                        remarks = '$remarks' 
                    WHERE elid = '$elid'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'employees_leaves', $elid);
                
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewLeaveApplication&elid=".$elid."&EditLeaveApplication=1");
                exit();
            } else {
                ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not update leave application because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=EditLeaveApplication&serialized_message=".$serialized_message."&elid=".$elid);
            exit();
        }

    }

    if (isset ($_POST['SubmitApproveLeaveApplication'])) {

        $elid = clean_input($_POST['elid']);
        $stats = clean_input($_POST['stats']);
        $remarks = clean_input($_POST['remarks']);

        if ($stats == 1) { // check if max leave has been reached

            $sql = "UPDATE employees_leaves
                    SET stats = '$stats',
                        remarks = '$remarks',
                        ApproveID = '$_SESSION[UserID]',
                        ApproveDTime = NOW()
                    WHERE elid = '$elid'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'employees_leaves', $elid);
                
                $sql = "SELECT EmployeeID, elnum, lid, ldate, ApproveID, ApproveDTime, credit 
                        FROM employees_leaves 
                        WHERE elid = '$elid'";
                $res = query($sql); 
                $row = fetch_array($res); 
                
                $EmployeeID = $row[0]; $elnum = $row[1]; $lid = $row[2]; $ldate = $row[3]; 
                $ApproveID = $row[4]; $ApproveDTime = $row[5]; $credit = $row[6]; 
                
                if ($lid == 1) { $status = 4;
                } elseif ($lid == 2) { $status = 5;
                } elseif ($lid == 3) { $status = 6;
                } elseif ($lid == 4) { $status = 7;
                } elseif ($lid == 5) { $status = 8;
                } elseif ($lid == 6) { $status = 9;
                } elseif ($lid == 7) { $status = 3;
                }

                // get the work hours payroll type of employee
                $sql = "SELECT h.in1, h.in1, h.in2, h.in2, h.NumHrs
                        FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
                        WHERE e.EmployeeID = '$EmployeeID'";
                $hres = query($sql); $hrow = fetch_array($hres); 
                
                $intended_in1 = $hrow[0]; 
                $intended_out1 = $hrow[1]; 
                $intended_in2 = $hrow[2]; 
                $intended_out2 = $hrow[3]; 
                $NumHrs = $hrow[4]; 

                free_result($hres); 

                // look for existing attendance for this date
                $sql = "SELECT aid, in1, out1, in2, out2 
                        FROM attendance 
                        WHERE EmployeeID = '$EmployeeID' AND TO_DAYS(adate) = TO_DAYS('$ldate')";
                $ares = query($sql); $anum = num_rows($ares); 

                if ($anum > 0) {
                    $arow = fetch_array($ares); 

                    $ain1 = $arow[0]; 
                    $aout1 = $arow[1];
                    $ain2 = $arow[2];
                    $aout2 = $arow[3]; 

                    if ($credit == 1) {
                        $in1 = $intended_in1; 
                        $out1 = $intended_out1; 
                        $in2 = $intended_in2; 
                        $out2 = $intended_out2; 
                    } elseif ($credit == 2) {
                        $in1 = $intended_in1; 
                        $out1 = $intended_out1; 
                        $in2 = $ain2; 
                        $out2 = $aout2; 
                    } elseif ($credit == 3) {
                        $in1 = $ain1; 
                        $out1 = $aout1; 
                        $in2 = $intended_in2; 
                        $out2 = $intended_out2; 
                    }
    
                    // update attendance 
                    $sql = "UPDATE attendance
                            SET in1 = '$in1',
                                out1 = '$out1', 
                                in2 = '$in2', 
                                out2 = '$out2', 
                                status = '$status',
                                credit = '1.0', 
                                multiplier = '1.0', 
                                remarks = 'Leave Application ".$elnum."',
                                UserID = '$ApproveID',
                                UserDTime = '$ApproveDTime'
                            WHERE aid = '$aid'
                            LIMIT 1";
                    query($sql); 
                } else {
                    $sql = "INSERT INTO attendance(EmployeeID, in1, out1, in2, out2, status, credit, multiplier, remarks, UserID, UserDTime)
                            VALUES('$EmployeeID', '$intended_in1', '$intended_out1', '$intended_in2', '$intended_out2', '$status', '1.0', 'Leave Application ".$elnum."', '$ApproveID', '$ApproveDTime')";
                    query($sql); 
                }
                
                // redirect
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewLeaveApplication&elid=".$elid."&ApproveLeaveApplication=".$stats);
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not approve leave application because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }

        } else { // just update the status of leave application

            $sql = "UPDATE employees_leaves
                    SET stats = '$stats',
                        remarks = '$remarks',
                        ApproveID = '$_SESSION[UserID]',
                        ApproveDTime = NOW()
                    WHERE elid = '$elid'
                    LIMIT 1";

            if (query($sql)) {

                // log the activity
                log_user(2, 'employees_leaves', $elid);
                // redirect
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewLeaveApplication&elid=".$elid."&ApproveLeaveApplication=".$stats);
                exit();

            } else {

                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not approve leave application because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
    
            }

        }

    }

    if (isset ($_POST['SubmitEditLoan'])) {

        $lid = clean_input($_POST['lid']);
        $lnum = clean_input($_POST['lnum']);
        $EmployeeID = clean_input($_POST['EmployeeID']);
        $ldate = clean_input($_POST['ldate']);
        $agency = clean_input($_POST['agency']);
        $ldesc = clean_input($_POST['ldesc']);
        $amount = clean_input($_POST['amount']);
        $nmonths = clean_input($_POST['nmonths']);
        $interest = clean_input($_POST['interest']);
        $start_date = clean_input($_POST['start_date']);
        $end_date = clean_input($_POST['end_date']);
        
        // check if reference number is given
        if ($lnum != "") { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the reference number."; }
        // check if employee is given
        if ($EmployeeID != 0) { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please select from the list of employee."; }
        // check if loan date is given
        if ($ldate != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the date of loan."; }
        // check if agency is given
        if ($agency != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please select from the sources of loan."; }
        // check if ldesc is given
        if ($ldesc != '') { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the description of loan ."; }
        // check if amount is given
        if ($amount != '' && $amount != 0.00) { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please enter the amount of loan ."; }
        // check if nmonths is given
        if ($nmonths != '' && $nmonths != 0) { $g = TRUE; } 
        else { $g = FALSE; $message[] = "Please enter the description of loan ."; }
        // check if interest is given
        if ($interest != '' && $interest != 0) { $h = TRUE; } 
        else { $h = FALSE; $message[] = "Please enter the interest of loan ."; }
        // check if start_date is given
        if ($start_date != '') { $i = TRUE; } 
        else { $i = FALSE; $message[] = "Please enter the start of amortization."; }
        // check if end_date is given
        if ($end_date != '') { $j = TRUE; } 
        else { $j = FALSE; $message[] = "Please enter the end of amortization."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e && $f && $g && $h && $i && $j ) {
            $amortization = round((($amount * $interest) / $nmonths), 2);
            $get_nmonths = $nmonths - 1; 
            
            $sql = "UPDATE employees_loans
                    SET lnum = '$lnum',
                        EmployeeID = '$EmployeeID',
                        ldate = '$ldate',
                        agency = '$agency',
                        amount = '$amount',
                        nmonths = '$nmonths', 
                        interest = '$interest',
                        amortization = '$amortization',
                        start_date = '$start_date',
                        end_date = '$end_date',
                        UserID = '$_SESSION[UserID]',
                        UserDTime = NOW()
                    WHERE lid = '$lid'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'employees_loans', $lid);
                
                // redirect to communication details
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewLoan&lid=".$lid."&EditLoan=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update employee-loan because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=EditLoan&serialized_message=".$serialized_message."&lid=".$lid);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditBenefit'])) {

        $eaid = clean_input($_POST['eaid']);
        $bid = clean_input($_POST['bid']);
        $EmployeeID = clean_input($_POST['EmployeeID']);
        $ebenefit = clean_input($_POST['ebenefit']);
        $given_full = clean_input($_POST['given_full']);
        $bstart = clean_input($_POST['bstart']);
        $bend = clean_input($_POST['bend']);
        
        // check if benefit is given
        if ($bid != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of benefits."; }
        // check if employee is given
        if ($EmployeeID != 0) { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please select from the list of employees."; }
        // check if amount of benefit is given
        if ($ebenefit != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the amount of benefit."; }
        // check if bstart is given
        if ($bstart != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the start date of benefit."; }
        // check if bend is given
        if ($bend != '') { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the end date of benefit."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e ) {

            // update benefits
            $sql = "UPDATE employees_benefits
                    SET EmployeeID = '$EmployeeID',
                        bid = '$bid', 
                        ebenefit = '$ebenefit', 
                        given_full = '$given_full', 
                        bstart = '$bstart', 
                        bend = '$bend', 
                        UserID = '$_SESSION[UserID]',
                        UserDTime = NOW()
                    WHERE eaid = '$eaid' 
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'employees_benefits', $eaid);
                
                // redirect to communication details
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseBenefits&UnitID=".$UnitID."&EditBenefit=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update employee-loan because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
            
        } else {
            $serialized_message = serialize($message);
            // redirect the user to PHP_SELF
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddBenefit&serialized_message=".$serialized_message."&bid=".$bid."&EmployeeID=".$EmployeeID."&ebenefit=".$ebenefit."&bstart=".$bstart."&bend=".$bend);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitEditDisbursement'])) {

        $did = clean_input($_POST['did']);
        $dnum = clean_input($_POST['dnum']);
        $ddate = clean_input($_POST['ddate']);
        $EmployeeID = clean_input($_POST['EmployeeID']);
        
        // check if dnum is given
        if ($dnum != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the control/reference number."; }
        // check if ddate is given
        if ($ddate != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the date of disbursement."; }
        // check if EmployeeID is given
        if ($EmployeeID != 0) { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please select from the list of employees."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c ) {
            $sql = "UPDATE employees_disbursements
                    SET dnum = '$dnum',
                        ddate = '$ddate',
                        EmployeeID = '$EmployeeID',
                        UserID = '$_SESSION[UserID]',
                        UserDTime = NOW()
                    WHERE did = '$did'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'disbursements', $did);
                
                // redirect to communication details
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewDisbursement&did=".$did."&EditDisbursement=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update disbursement because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=EditDisbursement&serialized_message=".$serialized_message."&did=".$did);
            exit();
        }

    }

    if (isset ($_POST['SubmitEditDisbursementEntry'])) {

        $did = clean_input($_POST['did']);
        $ddid = clean_input($_POST['ddid']);
        $ref_num = clean_input($_POST['ref_num']);
        $supplier = clean_input($_POST['supplier']);
        $dtid = clean_input($_POST['dtid']);
        $ddesc = clean_input($_POST['ddesc']);
        $amount = clean_input($_POST['amount']);
        
        // check if ref_num is given
        if ($ref_num != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the receipt/reference number for entry #1."; }
        // check if supplier is given
        if ($supplier != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the supplier for entry #1."; }
        // check if dtid is given
        if ($dtid != 0) { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please select from the list of types of disbursement for entry #1."; }
        // check if ddesc is given
        if ($ddesc != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the description of disbursement for entry #1."; }
        // check if amount is given
        if ($amount != '' && $amount != 0) { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the disbursement amount for entry #1."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e ) {
            $sql = "UPDATE disbursements_details
                    SET ref_num = '$ref_num',
                        supplier = '$supplier',
                        dtid = '$dtid',
                        ddesc = '$ddesc',
                        amount = '$amount' 
                    WHERE ddid = '$ddid'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'disbursements_details', $ddid);
                
                // update the value of the disbursement 
                $sql = "SELECT SUM(amount) FROM disbursements_details WHERE did = '$did'";
                $dres = query($sql); $drow = fetch_array($dres); 
                
                $sql = "UPDATE employees_disbursements SET total = '$drow[0]' WHERE did = '$did' LIMIT 1";
                query($sql); 
                
                // redirect to communication details
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewDisbursement&did=".$did."&EditDisbursementEntry=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update disbursement because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=EditDisbursementEntry&serialized_message=".$serialized_message."&ddid=".$ddid);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitEditCycle'])) {

        $CycleID = clean_input($_POST['CycleID']);
        $UnitID = clean_input($_POST['UnitID']);
        $PayPeriod = clean_input($_POST['PayPeriod']);
        $CycleStart = clean_input($_POST['CycleStart']);
        $CycleEnd = clean_input($_POST['CycleEnd']);
        $WorkDaysNum = clean_input($_POST['WorkDaysNum']);
        $CycleMonth = clean_input($_POST['CycleMonth']);
        $CycleYear = clean_input($_POST['CycleYear']);
        $PayDate = clean_input($_POST['PayDate']);
        
        // check if CycleStart is given
        if ($CycleStart != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the Cycle Start Date."; }
        // check if CycleEnd is given
        if ($CycleEnd != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the Cycle End Date."; }
        // check if CycleEnd is given
        if ($CycleEnd != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the Pay Date."; }

        // If data pass all tests, proceed
        if ( $a && $b && $c ) {
            // update payroll cycle
            $sql = "UPDATE payrolls_cycles
                    SET PayPeriod = '$PayPeriod',
                        CycleStart = '$CycleStart',
                        CycleEnd = '$CycleEnd',
                        WorkDaysNum = '$WorkDaysNum',
                        CycleMonth = '$CycleMonth',
                        CycleYear = '$CycleYear',
                        PayDate = '$PayDate'
                    WHERE CycleID = '$CycleID'
                    LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(2, 'payrolls_cycles', $CycleID);
                
                // redirect to communication details
                header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseCycles&EditCycle=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update disbursement because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=EditCycle&serialized_message=".$serialized_message."&CycleID=".$CycleID);
            exit();
           
        }
    }

    if (isset ($_POST['SubmitEditClient'])) {

        $BusinessName = clean_input($_POST['BusinessName']);
        $BusinessNature = clean_input($_POST['BusinessNature']);
        $ContactPerson = clean_input($_POST['ContactPerson']);
        $BusinessAddress = clean_input($_POST['BusinessAddress']);
        $ContactNumbers = clean_input($_POST['ContactNumbers']);
        $BusinessEmail = clean_input($_POST['BusinessEmail']);
        $FBPage = clean_input($_POST['FBPage']);
        $WebSite = clean_input($_POST['WebSite']);
        $DateApproved = clean_input($_POST['DateApproved']);
        $MaxUsers = clean_input($_POST['MaxUsers']);
        $MaxEmployees = clean_input($_POST['MaxEmployees']);
        $PaymentDetails = clean_input($_POST['PaymentDetails']);
        $ValidUntil = clean_input($_POST['ValidUntil']);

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
            // update payroll cycle
            $sql = "UPDATE clients
                    SET BusinessName = '$BusinessName',
                        BusinessNature = '$BusinessNature',
                        ContactPerson = '$ContactPerson',
                        BusinessAddress = '$BusinessAddress',
                        ContactNumbers = '$ContactNumbers',
                        BusinessEmail = '$BusinessEmail',
                        FBPage = '$FBPage',
                        WebSite = '$WebSite',
                        DateApproved = '$DateApproved',
                        MaxUsers = '$MaxUsers',
                        MaxEmployees = '$MaxEmployees',
                        PaymentDetails = '$PaymentDetails',
                        ValidUntil = '$ValidUntil'
                    WHERE CycleID = '$CycleID'
                    LIMIT 1";
            if (query2($sql)) {
                // redirect to communication details
                header("Location: ../admin.php?feature=AdminBrowseClients&EditClient=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not update client because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../admin.php?feature=AdminEditClient&serialized_message=".$serialized_message
                ."&BusinessName=".$BusinessName."&BusinessNature=".$BusinessNature."&ContactPerson=".$ContactPerson."&BusinessAddress="
                .$BusinessAddress."&ContactNumbers=".$ContactNumbers."&BusinessEmail=".$BusinessEmail."&FBPage=".$FBPage."&WebSite=".$WebSite
                ."&DateApproved=".$DateApproved."&MaxUsers=".$MaxUsers."&MaxEmployees=".$MaxEmployees."&PaymentDetails=".$PaymentDetails."&ValidUntil=".$ValidUntil);
            exit();
        }

    }

} else {
	header('Location: login.php');	
}
