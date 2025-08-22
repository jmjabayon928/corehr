<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include("../".$_SESSION['DirectoryName']."/db.php");
include("capstone-db.php");
include("fxns.php");

if (isset($_SESSION['UserID'])) {

    if (isset ($_POST['SubmitAddCategory'])) {

        $cname = clean_input($_POST['cname']);

        // check if cname is given
        if ($cname != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the category name."; }
        
        // If data pass all tests, proceed
        if ( $a ) {
            // check for double entry first
            $sql = "SELECT cid FROM categories WHERE cname = '$cname'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?><div class="alert alert-danger alert-dismissible fade in" role="alert"><strong>A record already exists! </strong></div><?php
            } else {
                // INSERT INTO TABLE                
                $sql = "INSERT INTO categories( cname ) VALUES( '$cname' )";
                if (query($sql)) {
                    $cid = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'categories', $cid);
                    
                    if (isset ($_POST['QuickAdd'])) {

                        ?>
                        <script type="text/javascript">
                            window.opener.location.reload();
                            window.close();
                        </script>
                        <?php

                    } else {

                        header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseCategories&AddCategory=1");
                        exit();

                    }
                    
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add asset category because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=AddCategory&serialized_message=".$serialized_message."&cname=".$cname);
            exit();
        }
    }

    if (isset ($_POST['SubmitAddAdjustment'])) {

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
            // check for double entry first
            $sql = "SELECT PAID FROM payrolls_adjustments WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeID'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?><div class="alert alert-danger alert-dismissible fade in" role="alert"><strong>A record already exists! </strong></div><?php
            } else {
                // INSERT INTO TABLE                
                $sql = "INSERT INTO payrolls_adjustments( CycleID, EmployeeID, adjustment, cash_bond, mp2, remarks, UserID, UserDTime ) 
                        VALUES( '$CycleID', '$EmployeeID', '$adjustment', '$cash_bond', '$mp2', '$remarks', '$_SESSION[UserID]', NOW() )";
                if (query($sql)) {
                    $PAID = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'payrolls_adjustments', $PAID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseAdjustments&AddAdjustment=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add payroll adjustment because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddAdjustment&serialized_message=".$serialized_message."&CycleID=".$CycleID."&EmployeeID=".$EmployeeID."&adjustment=".$adjustment."&cash_bond=".$cash_bond."&mp2=".$mp2."&remarks=".$remarks);
            exit();
        }
    }

    if (isset ($_POST['SubmitAddAsset'])) {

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

            // check for double entry first
            $sql = "SELECT aid FROM assets 
                    WHERE anum = '$anum' AND brand_name = '$brand_name' AND model_name = '$model_name'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>A record already exists! </strong>
                </div>
                <?php
            } else {
                // INSERT INTO TABLE                
                $sql = "INSERT INTO assets( DepartmentID, cid, adesc, anum, brand_name, model_name, serial, acquired_date, acquired_value, depreciated_date, depreciated_value, EmployeeID, remarks, UserID, UserDTime )
                        VALUES( '$DepartmentID', '$cid', '$adesc', '$anum', '$brand_name', '$model_name', '$serial', '$acquired_date', '$acquired_value', '$depreciated_date', '$depreciated_value', '$EmployeeID', '$remarks', '$_SESSION[UserID]', NOW() )";
                if (query($sql)) {
                    $aid = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'assets', $aid);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/assets.php?feature=ViewAsset&aid=".$aid."&AddAsset=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add company asset because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }

        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/assets.php?feature=AddAsset&serialized_message=".$serialized_message.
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

    if (isset ($_POST['SubmitAddEmployeePhoto'])) {

        $EmployeeID = clean_input($_POST['EmployeeID']);

        // check if EmployeeID is given
        if ($EmployeeID != '' && $EmployeeID != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of employees."; }
        
        // If data pass all tests, proceed
        if ( $a ) {
            // picture 
            if ($_FILES['file']['name'] != '') {
                $filename = $_FILES['file']['name'];

                // set the allowed file types
                $allowed_file_types = array('image/jpeg', 'image/jpg', 'image/png');
                // set the max file size - 2MB
                $allowed_file_size = 2000000;

                if (in_array($_FILES['file']['type'], $allowed_file_types)) {
                    if ($_FILES['file']['size'] <= $allowed_file_size) {
                        
                        $file_info = explode(".", $filename); 
                        $file_type = end($file_info);
        
                        $Picture = md5($EmployeeID) . '.' . $file_type;
                        // upload
                        $uploadfile = '../' . $_SESSION['DirectoryName'] . '/employees/' . md5($EmployeeID) . '.' . $file_type;
                        if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadfile)) {
                            $sql = "UPDATE employees 
                                    SET Picture = '$Picture', UserID = '$_SESSION[UserID]', UserDTime = NOW() 
                                    WHERE EmployeeID = '$EmployeeID' LIMIT 1";
                            query($sql); 
                        } else echo 'Failed to upload';
                    } else {
                        echo 'File too large!<br />';
                    }
                } else {
                    echo 'Invalid file type!<br />';
                }
            } else echo 'No file present';

            // log the activity
            log_user(1, 'employees', $EmployeeID);
            // redirect
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&AddEmployeePhoto=1&EmployeeID=".$EmployeeID);
            exit();
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=AddEmployeePhoto&serialized_message=".$serialized_message."&EmployeeID=".$EmployeeID);
            exit();
        }
    }

    if (isset ($_POST['SubmitAddWorkHours'])) {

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
            $sql = "SELECT WorkSchedID FROM work_hours WHERE in1 = '$in1' AND out1 = '$out1' AND in2 = '$in2' AND out2 = '$out2'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>A record already exists! </strong>
                </div>
                <?php
            } else {
                // INSERT INTO TABLE                
                $sql = "INSERT INTO work_hours( in1, out1, in2, out2, NumHrs, OutNxtDay )
                        VALUES( '$in1', '$out1', '$in2', '$out2', '$NumHrs', '$OutNxtDay' )";
                if (query($sql)) {
                    $WorkSchedID = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'work_hours', $WorkSchedID);

                    if (isset ($_POST['QuickAdd'])) {

                        ?>
                        <script type="text/javascript">
                            window.opener.location.reload();
                            window.close();
                        </script>
                        <?php

                    } else {

                        header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseWorkHours&AddWorkHours=1");
                        exit();
                    }

                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add employee-basic information because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to add_pds.php page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=AddWorkHours&serialized_message=".$serialized_message."&in1=".$in1."&out1=".$out1."&in2=".$in2."&out2=".$out2."&NumHrs=".$NumHrs."&OutNxtDay=".$OutNxtDay);
            exit();
        }
    }

    if (isset ($_POST['SubmitAddEmployeePDS'])) {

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

            // check for double entry first
            $sql = "SELECT pid 
                    FROM employees_pds 
                    WHERE EmployeeID = '$EmployeeID'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>A record already exists! </strong><br /><br />
                    <a href="../<?php echo $_SESSION['DirectoryName'] ?>/hris.php?feature=ViewEmployee&EmployeeID=<?php echo $EmployeeID ?>">Click here to view the record</a>
                </div>
                <?php
            } else {
                $height = floatval($height);
                $weight = floatval($weight);
                
                $sql = "INSERT INTO employees_pds( 
                            EmployeeID, sex, bdate, bplace, civil_stat, citizenship, height, weight, blood_type, st_addr, brgy_addr, city_addr, 
                            perm_addr, tel_no, cp_no, email, tin, gsis_id, sss_id, philhealth, pagibig, prc_num, cse_num, facebook, linkedin
                        )
                        VALUES( 
                            '$EmployeeID', '$sex', '$bdate', '$bplace', '$civil_stat', '$citizenship', '$height', '$weight', '$blood_type', '$st_addr', '$brgy_addr', '$city_addr', 
                            '$perm_addr', '$tel_no', '$cp_no', '$email', '$tin', '$gsis_id', '$sss_id', '$philhealth', '$pagibig', '$prc_num', '$cse_num', '$facebook', '$linkedin'
                        )";
                if (query($sql)) {
                    $pid = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'employees_pds', $EmployeeID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&AddEmployeePDS=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add employee-basic information because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to add_pds.php page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=AddEmployeePDS&serialized_message=".$serialized_message."&EmployeeID=".$EmployeeID."&sex=".$sex."&bdate=".$bdate."&bplace=".$bplace."&civil_stat=".$civil_stat."&citizenship=".$citizenship."&height=".$height."&weight=".$weight."&blood_type=".$blood_type."&st_addr=".$st_addr."&brgy_addr=".$brgy_addr."&city_addr=".$city_addr."&perm_addr=".$perm_addr."&tel_no=".$tel_no."&cp_no=".$cp_no."&email=".$email."&tin=".$tin."&gsis_id=".$gsis_id."&sss_id=".$sss_id."&philhealth=".$philhealth."&pagibig=".$pagibig."&prc_num=".$prc_num."&cse_num=".$cse_num);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitAddEmergencyContact'])) {
			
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
            // check for double entry
            $sql = "SELECT cid
                    FROM employees_emergency
                    WHERE EmployeeID = '$EmployeeID' AND cname = '$cname' AND relationship = '$relationship' AND address = '$address'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Record already exists! </strong><br /><br />
                    <a href="../<?php echo $_SESSION['DirectoryName'] ?>/hris.php?feature=ViewEmployee&EmployeeID=<?php echo $EmployeeID ?>">Click here to view the record</a>
                </div>
                <?php
            } else {
                $sql = "INSERT INTO employees_emergency( EmployeeID, cname, relationship, address, tel_no )
                        VALUES( '$EmployeeID', '$cname', '$relationship', '$address', '$tel_no' )";
                if (query($sql)) {
                    $cid = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'employees_emergency', $EmployeeID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&AddEmergencyContact=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add employee's emergency contact person because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=AddEmergencyContact&EmployeeID=".$EmployeeID."&serialized_message=".$serialized_message."&cname=".$cname."&relationship=".$relationship."&address=".$address."&tel_no=".$tel_no);
            exit();
        }
			
    }

    if (isset ($_POST['SubmitAddFamilyBackground'])) {
			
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
            
            // check for double entry first
            $sql = "SELECT fid 
                    FROM employees_families 
                    WHERE EmployeeID = '$EmployeeID'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Record already exists! </strong><br /><br />
                    <a href="../<?php echo $_SESSION['DirectoryName'] ?>/hris.php?feature=ViewEmployee&EmployeeID=<?php echo $EmployeeID ?>">Click here to view the record</a>
                </div>
                <?php
            } else {
                $sql = "INSERT INTO employees_families( 
                            EmployeeID, s_lname, s_fname, s_mname, s_ename, s_bdate, s_bplace, s_occupation, s_employer, s_employer_addr, 
                            s_employer_num, f_lname, f_fname, f_mname, f_ename, m_lname, m_fname, m_mname, m_ename
                        )
                        VALUES( 
                            '$EmployeeID', '$s_lname', '$s_fname', '$s_mname', '$s_ename', '$s_bdate', '$s_bplace', '$s_occupation', '$s_employer', '$s_employer_addr', 
                            '$s_employer_num', '$f_lname', '$f_fname', '$f_mname', '$f_ename', '$m_lname', '$m_fname', '$m_mname', '$m_ename'
                        )";
                if (query($sql)) {
                    $fid = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'employees_families', $EmployeeID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&AddFamilyBackground=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add family background because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?&feature=AddFamilyBackground&EmployeeID=".$EmployeeID."&serialized_message=".$serialized_message."&s_lname=".$s_lname."&s_fname=".$s_fname."&s_mname=".$s_mname."&s_ename=".$s_ename."&s_bdate=".$s_bdate."&s_bplace=".$s_bplace."&s_occupation=".$s_occupation."&s_employer=".$s_employer."&s_employer_addr=".$s_employer_addr."&s_employer_num=".$s_employer_num."&f_lname=".$f_lname."&f_fname=".$f_fname."&f_mname=".$f_mname."&f_ename=".$f_ename."&m_lname=".$m_lname."&m_fname=".$m_fname."&m_mname=".$m_mname."&m_ename=".$m_ename);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitAddDependent'])) {
			
        $EmployeeID = clean_input($_POST['EmployeeID']);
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
            // check for double entry
            $sql = "SELECT did
                    FROM employees_dependents 
                    WHERE EmployeeID = '$EmployeeID' AND dname = '$dname' AND relationship = '$relationship' AND bdate = '$bdate' AND bplace = '$bplace'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Record already exists! </strong><br /><br />
                    <a href="../<?php echo $_SESSION['DirectoryName'] ?>/hris.php?feature=ViewEmployee&EmployeeID=<?php echo $EmployeeID ?>">Click here to view the record</a>
                </div>
                <?php
            } else {
                $sql = "INSERT INTO employees_dependents( EmployeeID, dname, relationship, bdate, bplace )
                        VALUES( '$EmployeeID', '$dname', '$relationship', '$bdate', '$bplace' )";
                if (query($sql)) {
                    $cid = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'employees_dependents', $EmployeeID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&AddDependent=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add child because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=AddDependent&EmployeeID=".$EmployeeID."&serialized_message=".$serialized_message."&dname=".$dname."&relationship=".$relationship."&bdate=".$bdate."&bplace=".$bplace);
            exit();
        }
			
    }

    if (isset ($_POST['SubmitAddEducation'])) {

        $EmployeeID = clean_input($_POST['EmployeeID']);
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
            // check for double entry first
            $sql = "SELECT sid 
                    FROM employees_schools 
                    WHERE EmployeeID = '$EmployeeID' 
                        AND slevel = '$slevel' AND school = '$school' 
                        AND sstart = '$sstart' AND send = '$send'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Record already exists! </strong><br /><br />
                    <a href="../<?php echo $_SESSION['DirectoryName'] ?>/hris.php?feature=AddEducation&EmployeeID=<?php echo $EmployeeID ?>&tab=2">Click here to view the record</a>
                </div>
                <?php
            } else {
                if ($slevel == 1) { $degree = 'Elementary'; $level_earned = ''; 
                } elseif ($slevel == 2) { $degree = 'Secondary'; $level_earned = ''; 
                } elseif ($slevel == 3) { $degree = 'Vocational'; $level_earned = ''; 
                }

                $sql = "INSERT INTO employees_schools( EmployeeID, slevel, school, degree, sstart, send, level_earned, grad_yr, honors )
                        VALUES( '$EmployeeID', '$slevel', '$school', '$degree', '$sstart', '$send', '$level_earned', '$grad_yr', '$honors' )";
                if (query($sql)) {
                    $sid = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'employees_schools', $EmployeeID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&AddEducation=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add employee-education because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=AddEducation&EmployeeID=".$EmployeeID."&serialized_message=".$serialized_message."&slevel=".$slevel."&school=".$school."&degree=".$degree."&sstart=".$sstart."&send=".$send."&level_earned=".$level_earned."&grad_yr=".$grad_yr."&honors=".$honors);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitAddWorkExperience'])) {
			
        $EmployeeID = clean_input($_POST['EmployeeID']);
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
            
            // check for double entry first
            $sql = "SELECT eeid 
                    FROM employees_experiences 
                    WHERE EmployeeID = '$EmployeeID' AND estart = '$estart' AND eend = '$eend' AND position = '$position' AND company = '$company'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Record already exists! </strong><br /><br />
                    <a href="../<?php  echo $_SESSION['DirectoryName'] ?>/hris.php?feature=ViewEmployee&EmployeeID=<?php echo $EmployeeID ?>">Click here to view the record</a>
                </div>
                <?php
            } else {
                $sql = "INSERT INTO employees_experiences( EmployeeID, estart, eend, position, company, salary, status )
                        VALUES( '$EmployeeID', '$estart', '$eend', '$position', '$company', '$salary', '$status' )";
                if (query($sql)) {
                    $eeid = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'employees_experiences', $EmployeeID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&AddWorkExperience=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add employee's work experience because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=AddWorkExperience&serialized_message=".$serialized_message."&EmployeeID=".$EmployeeID."&estart=".$estart."&eend=".$eend."&position=".$position."&company=".$company."&salary=".$salary."&status=".$status);
            exit();
        }
    }

    if (isset ($_POST['SubmitAddTraining'])) {
			
        $EmployeeID = clean_input($_POST['EmployeeID']);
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
            
            // check for double entry first
            $sql = "SELECT tid 
                    FROM employees_trainings 
                    WHERE EmployeeID = '$EmployeeID' AND tname = '$tname' AND tstart = '$tstart' AND tend = '$tend'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>A record with the same employee, training, start & end dates of training already exists! </strong><br /><br />
                    <a href="../<?php echo $_SESSION['DirectoryName'] ?>/hris.php?feature=ViewEmployee&EmployeeID=<?php echo $EmployeeID ?>">Click here to view the record</a>
                </div>
                <?php
            } else {
                $sql = "INSERT INTO employees_trainings( EmployeeID, tname, tstart, tend, nhours, ttype, sponsor )
                        VALUES( '$EmployeeID', '$tname', '$tstart', '$tend', '$nhours', '$ttype', '$sponsor' )";
                if (query($sql)) {
                    $tid = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'employees_trainings', $EmployeeID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&AddTraining=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add employee's training because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=AddTraining&serialized_message=".$serialized_message."&EmployeeID=".$EmployeeID."&tname=".$tname."&tstart=".$tstart."&tend=".$tend."&nhours=".$nhours."&ttype=".$ttype."&sponsor=".$sponsor);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitAddRestDay'])) {

        $EmployeeID = clean_input($_POST['EmployeeID']);
        $ryear = clean_input($_POST['ryear']);
        $rmonth = clean_input($_POST['rmonth']);
        $wday = $_POST['wday'];
        $remarks = clean_input($_POST['remarks']);
        
        if(!empty($_POST['wday'])) { $a = TRUE; }
        else { $a = FALSE; $message[] = "Please select from the list of working days."; }

        // If data pass all tests, proceed
        if ( $a ) {
            
            foreach($_POST['wday'] as $wday){
                $sql = "INSERT INTO employees_restdays( EmployeeID, ryear, rmonth, rday, remarks, UserID, UserDTime )
                        VALUES( '$EmployeeID', '$ryear', '$rmonth', '$wday', '$remarks', '$_SESSION[UserID]', NOW() )";
                query($sql); 
                $rdid = mysqli_insert_id($connection);
                // log the activity
                log_user(1, 'employees_restdays', $EmployeeID);
            }

            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&AddRestDay=1");
            exit();

        } else {
            $serialized_message = serialize($message);
            // redirect the user to PHP_SELF
            header("location: ../".$_SESSION['DirectoryName']."/hris.php?feature=AddRestDay&serialized_message=".$serialized_message."&EmployeeID=".$EmployeeID."&ryear=".$ryear."&rmonth=".$rmonth."&remarks=".$remarks);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitAdd201Attachment'])) {

        $EmployeeID = clean_input($_POST['EmployeeID']);
        $ddate = clean_input($_POST['ddate']);
        $tid = clean_input($_POST['tid']);
        $atitle = clean_input($_POST['atitle']);
        $adesc = clean_input($_POST['adesc']);

        // check if ddate is given
        if ($ddate != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the document date."; }
        // check if tid is given
        if ($tid != 0 && $tid != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please select from the list of document types."; }
        // check if atitle is given
        if ($atitle != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the document title."; }
        // check if adesc is given
        if ($adesc != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the document description."; }

        // If data pass all tests, proceed
        if ( $a && $b && $c && $d ) {  
            // check for double entry first
            $sql = "SELECT aid 
                    FROM employees_attachments 
                    WHERE ddate = '$ddate' AND tid = '$tid' AND atitle = '$atitle' 
                        AND adesc = '$adesc' AND EmployeeID = '$EmployeeID'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>A data entry with the same date, type of document, title and description already exists! </strong><br /><br />
                    <a href="../<?php echo $_SESSION['DirectoryName'] ?>/hris.php?feature=View201Attachment&aid=<?php echo $row[0] ?>">Click here to view the record</a>
                </div>
                <?php
            } else {
                $sql = "INSERT INTO employees_attachments( ddate, tid, EmployeeID, atitle, adesc, UserID, UserDTime )
                        VALUES( '$ddate', '$tid', '$EmployeeID', '$atitle', '$adesc', '$_SESSION[UserID]', NOW() )";
                if (query($sql)) {
                    $aid = mysqli_insert_id($connection); 
                    
                    // attachment 
                    if ($_FILES['myfile']['name'] != '') {
                        $filename = $_FILES['myfile']['name'];
                        
                        // set the allowed file types
                        $allowed_file_types = array('application/pdf');
                        // set the max file size - 2MB
                        $allowed_file_size = 2000000;

                        if (in_array($_FILES['myfile']['type'], $allowed_file_types)) {
                            if ($_FILES['myfile']['size'] <= $allowed_file_size) {
                                
                                $file_info = explode(".", $filename); 
                                $file_type = end($file_info);

                                // get the next number
                                $sql = "SELECT MAX(eaid) FROM attachments_files"; 
                                $res = query($sql); $row = fetch_array($res);
                                $eaid = $row[0] + 1; $eaid = md5($eaid);
                                
                                // upload
                                $uploadfile = '../' . $_SESSION['DirectoryName'] . '/attachments/' . $eaid . '.' . $file_type;
                                $final_name = $eaid . '.' . $file_type;
                                if (move_uploaded_file($_FILES['myfile']['tmp_name'], $uploadfile)) {
                                    $sql = "INSERT INTO attachments_files( aid, efile ) VALUES( '$aid', '$final_name' )";
                                    query($sql); 
                                } else echo 'Failed to upload';
                            } else {
                                echo 'File too large!<br />';
                            }
                        } else {
                            echo 'Invalid file type!<br />';
                        }
        
                    }
                    
                    // log the activity
                    log_user(1, 'employees_attachments', $aid);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=View201Attachment&aid=".$aid."&Add201Attachment=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add attachment because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=Add201Attachment&EmployeeID=".$EmployeeID."&serialized_message=".$serialized_message);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitAddBank'])) {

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
            // check for double entry
            $sql = "SELECT BankID
                    FROM employees_banks
                    WHERE EmployeeID = '$EmployeeID' AND BankName = '$BankName' AND AccountNo = '$AccountNo' AND AccountName = '$AccountName'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Record already exists! </strong><br /><br />
                    <a href="../<?php echo $_SESSION['DirectoryName'] ?>/hris.php?feature=ViewEmployee&EmployeeID=<?php echo $EmployeeID ?>">Click here to view the record</a>
                </div>
                <?php
            } else {
                $sql = "INSERT INTO employees_banks( EmployeeID, BankName, Branch, AccountNo, AccountName, SwiftCode )
                        VALUES( '$EmployeeID', '$BankName', '$Branch', '$AccountNo', '$AccountName', '$SwiftCode' )";
                if (query($sql)) {
                    $BankID = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'employees_banks', $BankID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&AddBank=1&EmployeeID=".$EmployeeID);
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add employee's bank details because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=AddBank&serialized_message=".$serialized_message);
            exit();
        }

    }

    if (isset ($_POST['SubmitAddDepartment'])) {

        $DepartmentName = clean_input($_POST['DepartmentName']);
        $DepartmentCode = clean_input($_POST['DepartmentCode']);
        $DepartmentHead = clean_input($_POST['DepartmentHead']);

        // check if DepartmentCode is given
        if ($DepartmentCode != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the department code."; }
        // check if DepartmentName is given
        if ($DepartmentName != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the deparment name."; }

        // If data pass all tests, proceed
        if ( $a && $b ) {  
            // check for double entry of usernames
            $sql = "SELECT DepartmentID
                    FROM departments   
                    WHERE DepartmentCode = '$DepartmentCode' OR DepartmentName = '$DepartmentName'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Department already exists! </strong><br /><br />
                    <a href="../<?php echo $_SESSION['DirectoryName'] ?>/recruitment.php?feature=OrganizationalStructure">Click here to the department</a>
                </div>
                <?php
            } else {
                $sql = "INSERT INTO departments( DepartmentCode, DepartmentName, DepartmentHead ) 
                        VALUES( '$DepartmentCode', '$DepartmentName', '$DepartmentHead' )";
                if (query($sql)) {
                    $DepartmentID = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'departments', $DepartmentID);
                    
                    // update employee-department
                    $sql = "UPDATE employees 
                            SET DepartmentID = '$DepartmentID' 
                            WHERE EmployeeID = '$DepartmentHead' LIMIT 1";
                    query($sql); 

                    if (isset ($_POST['QuickAdd'])) {

                        ?>
                        <script type="text/javascript">
                            window.opener.location.reload();
                            window.close();
                        </script>
                        <?php

                    } else {

                        header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseDepartments&AddDepartment=1");
                        exit();

                    }
                    
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add department because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=AddDepartment&serialized_message=".$serialized_message);
            exit();
        }
    }

    if (isset ($_POST['SubmitAddUser'])) {

        // get the number of active users
        $sql = "SELECT UserID FROM users WHERE Active = 1 AND UserLevel != 1";
        $ares = query($sql); $anum = num_rows($ares); 

        // get the company name
        $sql = "SELECT ClientID FROM account";
        $cres = query($sql); $crow = fetch_array($cres); 
        $ClientID = $crow[0]; 
        free_result($cres); 

        // get the max number of users allowed
        $sql = "SELECT MaxUsers FROM clients WHERE ClientID = '$ClientID'";
        $res = query2($sql); $row = fetch_array($res); $allowedUsers = $row[0];
        free_result($res); 

        if ( $anum < $allowedUsers ) {

            $FirstName = clean_input($_POST['FirstName']);
            $LastName = clean_input($_POST['LastName']);
            $Username = clean_input($_POST['Username']);
            $Password1 = clean_input($_POST['Password1']);
            $Password2 = clean_input($_POST['Password2']);
            $EmployeeID = clean_input($_POST['EmployeeID']);
            $UserTheme = clean_input($_POST['UserTheme']);

            // check if FirstName is given
            if ($FirstName != '') { $a = TRUE; } 
            else { $a = FALSE; $message[] = "Please enter the User-First Name."; }
            // check if LastName is given
            if ($LastName != '') { $b = TRUE; } 
            else { $b = FALSE; $message[] = "Please enter the User-Last Name."; }
            // check if Username is given
            if ($Username != '') { $c = TRUE; } 
            else { $c = FALSE; $message[] = "Please enter the Username."; }
            // check if Password1 == Password2 is given
            if ($Password1 != '' && $Password2 != '' && ($Password1 == $Password2)) { $d = TRUE; } 
            else { $d = FALSE; $message[] = "Passwords do NOT match."; }
            // check if UserTheme is given
            if ($UserTheme != '') { $e = TRUE; } 
            else { $e = FALSE; $message[] = "Please enter the Theme for the user."; }

            // If data pass all tests, proceed
            if ( $a && $b && $c && $d && $e ) {  

                // check for double entry of usernames
                $sql = "SELECT UserID FROM users WHERE Username = '$Username'";
                $res = query($sql); 
                $num = num_rows($res); 
                
                if ($num > 0) {
                    $row = fetch_array($res); 
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Username already exists! </strong><br /><br />Press the back button to go back. 
                    </div>
                    <?php
                } else {
                    // check for double entry of names
                    $sql = "SELECT UserID FROM users WHERE FirstName = '$FirstName' AND LastName = '$LastName'";
                    $res = query($sql); 
                    $num = num_rows($res); 
                    
                    if ($num > 0) {
                        ?>
                        <div class="alert alert-danger alert-dismissible fade in" role="alert">
                            <strong>User with the same first and last names already exists! </strong><br /><br />Press the back button to go back. 
                        </div>
                        <?php
                    } else {
                        $sql = "INSERT INTO users( FirstName, LastName, Username, Password, UserLevel, UserPicture, EmployeeID, LoginErrors, LastLogin, LastIP, UserTheme, Active )
                                VALUES( '$FirstName', '$LastName', '$Username', md5('$Password1'), '2', NULL, '$EmployeeID', 0, NULL, NULL, '$UserTheme', 1 )";
                        if (query($sql)) {
                            $UserID = mysqli_insert_id($connection);
                            // log the activity
                            log_user(1, 'users', $UserID);

                            // attachment 
                            if ($_FILES['myfile']['name'] != '') {
                                $filename = $_FILES['myfile']['name'];
                                
                                // set the allowed file types
                                $allowed_file_types = array('image/gif', 'image/png', 'image/jpeg', 'image/jpg');
                                // set the max file size - 2MB
                                $allowed_file_size = 2000000;
                                
                                if (in_array($_FILES['myfile']['type'], $allowed_file_types)) {
                                    if ($_FILES['myfile']['size'] <= $allowed_file_size) {

                                        $file_details = explode(".", $filename); 
                                        $ext = end($file_details); 

                                        if (strlen($UserID) == 1) {
                                            $temp_name = '000'.$UserID;
                                        } elseif (strlen($UserID) == 2) {
                                            $temp_name = '00'.$UserID;
                                        } elseif (strlen($UserID) == 3) {
                                            $temp_name = '0'.$UserID;
                                        }
                                        
                                        // upload
                                        $uploadfile = '../' . $_SESSION['DirectoryName'] . '/users/' . $temp_name .  '.' . $ext;
                                        $final_name = $temp_name . '.' . $ext;
                                        
                                        if (move_uploaded_file($_FILES['myfile']['tmp_name'], $uploadfile)) {
                                            $sql = "UPDATE users SET UserPicture = '$final_name' WHERE UserID = '$UserID' LIMIT 1";
                                            query($sql); 
                                        }
                                    } else {
                                        echo 'File too large!<br />';
                                    }
                                } else {
                                    echo 'Invalid file type!<br />';
                                }
                            }

                            
                            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseUsers&AddUser=1");
                            exit();
                            
                        } else {
                            ?>
                            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                                <strong>Could not add user because: </strong><br />
                                <b><?php echo mysqli_error($connection) ?></b><br />
                                The query was <?php echo $sql ?>.<br />
                            </div>
                            <?PHP
                        }
                    }
                }

            } else {

                $serialized_message = serialize($message);
                // redirect the user to index page
                header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=AddUser&serialized_message=".$serialized_message);
                exit();

            }

        } else {
            ?>
            <div class="alert alert-danger alert-with-icon" data-notify="container">
                <i class="material-icons" data-notify="icon">notifications</i>
                <span data-notify="icon" class="now-ui-icons ui-1_bell-53"></span>
                <span data-notify="message">You have reached the maximum amount of active users!</span>
            </div>
            <?php
        }

    }

    if (isset ($_POST['SubmitAddUserPicture'])) {

        $UserID = clean_input($_POST['UserID']);

        // check if UserID is given
        if ($UserID != 0 && $UserID != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of active system-users."; }

        // If data pass all tests, proceed
        if ( $a ) {  

            // attachment 
            if ($_FILES['myfile']['name'] != '') {
                $filename = $_FILES['myfile']['name'];
                
                // set the allowed file types
                $allowed_file_types = array('image/gif', 'image/png', 'image/jpeg', 'image/jpg');
                // set the max file size - 2MB
                $allowed_file_size = 2000000;
                
                if (in_array($_FILES['myfile']['type'], $allowed_file_types)) {
                    if ($_FILES['myfile']['size'] <= $allowed_file_size) {

                        $file_details = explode(".", $filename); 
                        $ext = end($file_details); 

                        if (strlen($UserID) == 1) {
                            $temp_name = '000'.$UserID;
                        } elseif (strlen($UserID) == 2) {
                            $temp_name = '00'.$UserID;
                        } elseif (strlen($UserID) == 3) {
                            $temp_name = '0'.$UserID;
                        }
                        
                        // upload
                        $uploadfile = '../' . $_SESSION['DirectoryName'] . '/users/' . $temp_name .  '.' . $ext;
                        $final_name = $temp_name . '.' . $ext;
                        
                        if (move_uploaded_file($_FILES['myfile']['tmp_name'], $uploadfile)) {
                            $sql = "UPDATE users SET UserPicture = '$final_name' WHERE UserID = '$UserID' LIMIT 1";
                            query($sql); 
                        }
                    } else {
                        echo 'File too large!<br />';
                    }
                } else {
                    echo 'Invalid file type!<br />';
                }
            }

            
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseUsers");
            exit();

        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=AddUserPicture&serialized_message=".$serialized_message);
            exit();
        }

    }

    if (isset ($_POST['SubmitAddAccessDetails'])) {

        $AccessID = clean_input($_POST['AccessID']);
        $FeatureID = clean_input($_POST['FeatureID']);

        // check if AccessID is given
        if ($AccessID != 0 && $AccessID != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of Access-Rights."; }
        // check if FeatureID is given
        if ($FeatureID != 0 && $FeatureID != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please select from the list of System-Features."; }

        // If data pass all tests, proceed
        if ( $a && $b ) {
            // check for double entries
            $sql = "SELECT afID FROM accesses_features 
                    WHERE AccessID = '$AccessID' AND FeatureID = '$FeatureID'";
            $res = query($sql); 
            $num = num_rows($res); 

            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Access-Feature already exists! </strong><br /><br />
                <a href="../<?php echo $_SESSION['DirectoryName'] ?>/settings.php?feature=BrowseUsers&tab=4">Click here to view all access-features</a>
                </div>
                <?php
            } else {
                // insert into positions
                $sql = "INSERT INTO accesses_features( AccessID, FeatureID ) VALUES( '$AccessID', '$FeatureID' )";
                if (@query($sql)) {
                    $afID = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'accesses_features', $afID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseUsers&tab=4");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add access-feature because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=AddAccessDetails&serialized_message=".$serialized_message);
            exit();
        }
    }

    if (isset ($_POST['SubmitAddPosition'])) {

        $PositionName = clean_input($_POST['PositionName']);
        $PositionLevel = clean_input($_POST['PositionLevel']);
        $Overview = clean_input($_POST['Overview']);
        $JobDesc = clean_input($_POST['JobDesc']);
        $Qualification = clean_input($_POST['Qualification']);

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
                    WHERE PositionName = '$PositionName'";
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
                // insert into positions
                $sql = "INSERT INTO positions( PositionName, PositionLevel, Overview, JobDesc, Qualification, active )
                        VALUES( '$PositionName', '$PositionLevel', '$Overview', '$JobDesc', '$Qualification', '1' )";
                if (@query($sql)) {
                    $PositionID = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'positions', $PositionID);

                    if (isset ($_POST['QuickAdd'])) {

                        ?>
                        <script type="text/javascript">
                            window.opener.location.reload();
                            window.close();
                        </script>
                        <?php

                    } else {
                    
                        header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=ViewPosition&AddPosition=1&PositionID=".$PositionID);
                        exit();

                    }
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add position because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }

            }

        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=AddPosition&serialized_message=".$serialized_message);
            exit();
        }

    }

    if (isset ($_POST['SubmitAddEmployee'])) {
        /*
        TO FOLLOW --- update field 'EmployeesNum' in capstone.clients table
        */
        
        $DepartmentID = clean_input($_POST['DepartmentID']);
        $PositionID = clean_input($_POST['PositionID']);
        $EmployeeTypeID = clean_input($_POST['EmployeeTypeID']);
        $EmployeeCode = clean_input($_POST['EmployeeCode']);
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
        if ($DepartmentID != 0 && $DepartmentID != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please select from the list of departments."; }
        // check if PositionID is given
        if ($PositionID != 0 && $PositionID != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please select from the list of positions."; }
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

            // check for double entry first
            $sql = "SELECT EmployeeID 
                    FROM employees 
                    WHERE EmployeeCode = '$EmployeeCode' OR (FirstName = '$FirstName' AND MiddleName = '$MiddleName' AND LastName = '$LastName')";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Record already exists! </strong><br /><br />
                <a href="../<?php echo $_SESSION['DirectoryName'] ?>/hris.php?feature=ViewEmployee&EmployeeID=<?php echo $row[0] ?>">Click here to view the record</a>
                </div>
                <?php
            } else {

                if ($contract == 1) {
                    $MonthlyRate = $salary; 
                    $DailyRate = 0.00; 
                } elseif ($contract == 2) {
                    $DailyRate = $salary; 
                    $MonthlyRate = 0.00; 
                }
    
                $sql = "INSERT INTO employees( EmployeeCode, EmployeeTypeID, HireDate, FirstName, MiddleName, LastName, ExtensionName, DepartmentID, PositionID, DailyRate, MonthlyRate, PayPeriod, TimeBased, wdtype, SSSPremium, HDMFPremium, PHICPremium, BIRTax, WorkSchedID, UserID, UserDTime )
                        VALUES( '$EmployeeCode', '$EmployeeTypeID', '$HireDate', '$FirstName', '$MiddleName', '$LastName', '$ExtensionName', '$DepartmentID', '$PositionID', '$DailyRate', '$MonthlyRate', '$period', '$TimeBased', '$wdtype', '$sss_prem', '$hdmf_prem', '$phic_prem', '$BIRTax', '$WorkSchedID', '$_SESSION[UserID]', NOW() )";
                if (query($sql)) {
                    $EmployeeID = mysqli_insert_id($connection); 
                    // log the activity
                    log_user(1, 'employees', $EmployeeID);

                    // attachment 
                    if ($_FILES['myfile']['name'] != '') {
                        $filename = $_FILES['myfile']['name'];
                        
                        // set the allowed file types
                        $allowed_file_types = array('image/gif', 'image/png', 'image/jpeg', 'image/jpg');
                        // set the max file size - 2MB
                        $allowed_file_size = 2000000;
                        
                        if (in_array($_FILES['myfile']['type'], $allowed_file_types)) {
                            if ($_FILES['myfile']['size'] <= $allowed_file_size) {

                                $file_details = explode(".", $filename); 
                                $ext = end($file_details); 

                                if (strlen($EmployeeID) == 1) {
                                    $temp_name = '000'.$EmployeeID;
                                } elseif (strlen($EmployeeID) == 2) {
                                    $temp_name = '00'.$EmployeeID;
                                } elseif (strlen($EmployeeID) == 3) {
                                    $temp_name = '0'.$EmployeeID;
                                }
                                
                                // upload
                                $uploadfile = '../' . $_SESSION['DirectoryName'] . '/employees/' . $temp_name .  '.' . $ext;
                                $final_name = $temp_name . '.' . $ext;

                                if (move_uploaded_file($_FILES['myfile']['tmp_name'], $uploadfile)) {
                                    $sql = "UPDATE employees SET Picture = '$final_name' WHERE EmployeeID = '$EmployeeID' LIMIT 1";
                                    query($sql); 
                                }
                            } else {
                                echo 'File too large!<br />';
                            }
                        } else {
                            echo 'Invalid file type!<br />';
                        }
                    }
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&AddEmployee=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add employee because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=AddEmployee&serialized_message=".$serialized_message."&DepartmentID=".$DepartmentID."&PositionID=".$PositionID."&EmployeeTypeID=".$EmployeeTypeID."&EmployeeCode=".$EmployeeCode."&OJTDate=".$OJTDate."&HireDate=".$HireDate."&FirstName=".$FirstName."&MiddleName=".$MiddleName."&LastName=".$LastName."&Extension=".$Extension."&WorkSchedID=".$WorkSchedID."&salary=".$salary."&period=".$period."&contract=".$contract."&sss_prem=".$sss_prem."&hdmf_prem=".$hdmf_prem."&phic_prem=".$phic_prem."&wdtype=".$wdtype);
            exit();
        }
    }

    if (isset ($_POST['SubmitAddPromotion'])) {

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
            // check for double entry first
            $sql = "SELECT epid
                    FROM employees_promotions
                    WHERE EmployeeID = '$EmployeeID' AND PositionID = '$PositionID' AND EmployeeTypeID = '$EmployeeTypeID' AND adate = '$adate'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Record already exists! </strong><br /><br />
                </div>
                <?php
            } else {
                // get the old position of employee
                $sql = "SELECT p.PositionName FROM employees e INNER JOIN positions p ON e.PositionID = p.PositionID WHERE e.EmployeeID = '$EmployeeID'";
                $old_res = query($sql); $old_row = fetch_array($old_res); $fr_position = $old_row[0]; 
                // get the new position of employee
                $sql = "SELECT PositionName FROM positions WHERE PositionID = '$PositionID'";
                $new_res = query($sql); $new_row = fetch_array($new_res); $to_position = $new_row[0]; 

                // insert into promotions
                $sql = "INSERT INTO employees_promotions( EmployeeID, PositionID, salary, benefits, EmployeeTypeID, adate, UserID, UserDTime )
                        VALUES( '$EmployeeID', '$PositionID', '$salary', '$benefits', '$EmployeeTypeID', '$adate', '$_SESSION[UserID]', NOW() )";
                if (query($sql)) {
                    $epid = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'employees_promotions', $epid);

                    // update employee pid
                    $sql = "UPDATE employees SET PositionID = '$PositionID' WHERE EmployeeID = '$EmployeeID' LIMIT 1";
                    query($sql); 

                    // insert employee history
                    $sql = "INSERT INTO employees_histories( htype, EmployeeID, details1, details2, UserID, UserDTime )
                            VALUES( 3, '$EmployeeID', '$fr_position', '$to_position', '$_SESSION[UserID]', NOW() )";
                    query($sql); 

                    // attachment 
                    if ($_FILES['myfile']['name'] != '') {

                        // insert into employees_attachments
                        $sql = "INSERT INTO employees_attachments( EmployeeID, ddate, tid, atitle, adesc, UserID, UserDTime )
                                VALUES( '$EmployeeID', CURDATE(), 6, 'Promotion', 'From ".$fr_position." to ".$to_position."', '$_SESSION[UserID]', NOW() )";
                        if (query($sql)) {
                            $aid = mysqli_insert_id($connection); 

                            $filename = $_FILES['myfile']['name'];
                            
                            // set the allowed file types
                            $allowed_file_types = array('application/pdf');
                            // set the max file size - 2MB
                            $allowed_file_size = 2000000;
                            
                            if (in_array($_FILES['myfile']['type'], $allowed_file_types)) {
                                if ($_FILES['myfile']['size'] <= $allowed_file_size) {
                                    
                                    $file_details = explode(".", $filename); 
                                    $ext = end($file_details); 
                                    
                                    // get the next number
                                    $sql = "SELECT MAX(aid) FROM employees_attachments"; 
                                    $res = query($sql); $row = fetch_array($res);
                                    $attid = $row[0] + 1; $attid = md5($attid).".";
                                    
                                    // upload
                                    $uploadfile = 'assets/img/attachments/' . $attid . $ext;
                                    $final_name = $attid . $ext;
                                    if (move_uploaded_file($_FILES['myfile']['tmp_name'], $uploadfile)) {
                                        $sql = "INSERT INTO attachments_files( aid, efile ) VALUES( '$aid', '$final_name' )";
                                        query($sql); 
                                    }
                                } else {
                                    echo 'File too large!<br />';
                                }
                            } else {
                                echo 'Invalid file type!<br />';
                            }

                        } else {
                            ?>
                            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                                <strong>Could not attach files to promotion because: </strong><br />
                                <b><?php echo mysqli_error($connection) ?></b><br />
                                The query was <?php echo $sql ?>.<br />
                            </div>
                            <?PHP
                        }

                    }

                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=BrowsePromotions&AddPromotion=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add promotion because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/recruitment.php?feature=AddPromotion&serialized_message=".$serialized_message."&EmployeeID=".$EmployeeID."&pid=".$pid."&salary=".$salary."&benefits=".$benefits."&EmployeeTypeID=".$EmployeeTypeID."&adate=".$adate);
            exit();
        }
            
    }

    if (isset ($_POST['SubmitAddSeparation'])) {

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
            // check for double entry first
            $sql = "SELECT sid
                    FROM employees_separations
                    WHERE EmployeeID = '$EmployeeID' AND sdate = '$sdate' AND mode = '$mode'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Record already exists! </strong><br /><br />
                </div>
                <?php
            } else {
                // get the old employment status of employee
                $sql = "SELECT et.EmployeeTypeName, e.DailyRate, e.MonthlyRate, e.PositionID
                        FROM employees e INNER JOIN employees_types et ON e.EmployeeTypeID = et.EmployeeTypeID 
                        WHERE e.EmployeeID = '$EmployeeID'";
                $eres = query($sql); $erow = fetch_array($eres); 
                $fr_status = $erow[0]; $DailyRate = $erow[1]; $MonthlyRate = $erow[2]; $PositionID = $erow[3]; 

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
                
                // insert into separations
                $sql = "INSERT INTO employees_separations( EmployeeID, PositionID, salary, benefits, sdate, mode, UserID, UserDTime )
                        VALUES( '$EmployeeID', '$PositionID', '$salary', '$benefits', '$sdate', '$mode', '$_SESSION[UserID]', NOW() )";
                if (query($sql)) {
                    $sid = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'employees_separations', $sid);

                    // update employee-type
                    if ($mode == 2) { 
                        $to_status = 'Retired';
                        $sql = "UPDATE employees SET EmployeeTypeID = 7 WHERE EmployeeID = '$EmployeeID' LIMIT 1";
                        query($sql); 
                    } elseif ($mode == 3) { 
                        $to_status = 'Resigned';
                        $sql = "UPDATE employees SET EmployeeTypeID = 5 WHERE EmployeeID = '$EmployeeID' LIMIT 1";
                        query($sql); 
                    } elseif ($mode == 4 || $mode == 5 || $mode == 6) { 
                        $to_status = 'Terminated';
                        $sql = "UPDATE employees SET EmployeeTypeID = 10 WHERE EmployeeID = '$EmployeeID' LIMIT 1";
                        query($sql); 
                    }
                    
                    // update employee history
                    $sql = "INSERT INTO employees_histories( htype, EmployeeID, details1, details2, UserID, UserDTime )
                            VALUES( 2, '$EmployeeID', '$fr_status', '$to_status', '$_SESSION[UserID]', NOW() )";
                    query($sql); 
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=BrowseSeparations&AddSeparation=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add separation because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=AddSeparation&serialized_message=".$serialized_message."&EmployeeID=".$EmployeeID."&sdate=".$sdate."&mode=".$mode);
            exit();
        }
            
    }

    if (isset ($_POST['SubmitAddAction'])) {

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
            
            // check for double entry first 
            $sql = "SELECT did  
                    FROM employees_disciplinaries 
                    WHERE ddate = '$ddate' AND EmployeeID = '$EmployeeID' AND vid = '$vid' 
                        AND vdtime = '$vdtime' AND vplace = '$vplace'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Record already exists! </strong><br /><br />
                </div>
                <?php
            } else {
                // get the old employment status of employee
                $sql = "SELECT et.EmployeeTypeName 
                        FROM employees e INNER JOIN employees_types et ON e.EmployeeTypeID = et.EmployeeTypeID 
                        WHERE e.EmployeeID = '$EmployeeID'";
                $eres = query($sql); $erow = fetch_array($eres); $fr_status = $erow[0]; 
                // get the violation
                $sql = "SELECT vname FROM violation_types WHERE vid = '$vid'";
                $vres = query($sql); $vrow = fetch_array($vres); $violation = $vrow[0]; 

                // insert into disciplinary actions
                $sql = "INSERT INTO employees_disciplinaries( ddate, EmployeeID, vid, v_others, vdtime, vplace, stmt_er, stmt_ee, decision, UserID, UserDTime, ee_signed, sup_signed )
                        VALUES( '$ddate', '$EmployeeID', '$vid', '$v_others', '$vdtime', '$vplace', '$stmt_er', '$stmt_ee', '$decision', '$_SESSION[UserID]', NOW(), '$ee_signed', '$sup_signed' )";
                if (query($sql)) {
                    $did = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'employees_disciplinaries', $did);
                    
                    if ($decision == 1) { $decision_details = 'Justified'; 
                    } elseif ($decision == 2) { $decision_details = 'Reprimanded'; 
                    } elseif ($decision == 3) { $decision_details = '1st Warning'; 
                    } elseif ($decision == 4) { $decision_details = '2nd Warning'; 
                    } elseif ($decision == 5) { $decision_details = 'Suspension'; 
                    } elseif ($decision == 6) { 
                        $decision_details = 'Dismissal'; 
                        // update employee-type
                        $sql = "UPDATE employees SET EmployeeTypeID = 10 WHERE EmployeeID = '$EmployeeID' LIMIT 1";
                        query($sql); 
                        // insert employee history for change in status
                        $sql = "INSERT INTO employees_histories( htype, EmployeeID, details1, details2, UserID, UserDTime )
                                VALUES( 2, '$EmployeeID', '$fr_status', 'Terminated', '$_SESSION[UserID]', NOW() )";
                        query($sql); 
                    }

                    // insert employee history for disciplinary action
                    $sql = "INSERT INTO employees_histories( htype, EmployeeID, details1, details2, UserID, UserDTime )
                            VALUES( 6, '$EmployeeID', '$violation', '$decision_details', '$_SESSION[UserID]', NOW() )";
                    query($sql); 
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=BrowseActions&AddAction=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add disciplinary action because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
            
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=AddAction&serialized_message=".$serialized_message."&ddate=".$ddate."&EmployeeID=".$EmployeeID."&vid=".$vid."&v_others=".$v_others."&vdtime=".$vdtime."&vplace=".$vplace."&stmt_er=".$stmt_er."&stmt_ee=".$stmt_ee."&decision=".$decision."&ee_signed=".$ee_signed."&sup_signed=".$sup_signed);
            exit();
        }
            
    }

    if (isset ($_POST['SubmitAddMassAttendance'])) {
        $DateEmployeeID = $_POST['DateEmployeeID'];
        
        // initialize inserted records
        $inserted = 0; 

        foreach($DateEmployeeID as $DateEmployeeIDValue) {
            $parts = explode('-', $DateEmployeeIDValue); 
            $int_date = $parts[0]; $EmployeeID = $parts[1]; 

            if (AddAttendance2($EmployeeID, $int_date) == true) $inserted++; 

        }

        if ($inserted > 0) {
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseAttendance&tab=1&&AddAttendance=1");
            exit();
        } else {
            $message[] = "Failed to insert any attendance.";
            $serialized_message = serialize($message);
            // redirect the user to PHP_SELF
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddMassAttendance&serialized_message=".$serialized_message);
            exit();
        }
    }

    if (isset ($_POST['SubmitAddAttendance'])) {

        $adate = clean_input($_POST['adate']);
        $in1 = clean_input($_POST['in1']);
        $out1 = clean_input($_POST['out1']);
        $in2 = clean_input($_POST['in2']);
        $out2 = clean_input($_POST['out2']);
        $remarks = clean_input($_POST['remarks']);
        $EmployeeID1 = clean_input($_POST['EmployeeID1']);
        $EmployeeID2 = clean_input($_POST['EmployeeID2']);
        $EmployeeID3 = clean_input($_POST['EmployeeID3']);
        $EmployeeID4 = clean_input($_POST['EmployeeID4']);
        $EmployeeID5 = clean_input($_POST['EmployeeID5']);
        
        // check if employee is given
        if ($EmployeeID1 != "" && $EmployeeID1 != 0) { $a = TRUE; } 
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

            // initialize inserted records
            $inserted = 0; 

            if ($EmployeeID1 != 0) {
                if (AddEmployeeAttendance($EmployeeID1, $adate, $in1, $out1, $in2, $out2, $remarks) == true) $inserted++; 
            }
            if ($EmployeeID2 != 0) {
                if (AddEmployeeAttendance($EmployeeID2, $adate, $in1, $out1, $in2, $out2, $remarks) == true) $inserted++; 
            }
            if ($EmployeeID3 != 0) {
                if (AddEmployeeAttendance($EmployeeID3, $adate, $in1, $out1, $in2, $out2, $remarks) == true) $inserted++; 
            }
            if ($EmployeeID4 != 0) {
                if (AddEmployeeAttendance($EmployeeID4, $adate, $in1, $out1, $in2, $out2, $remarks) == true) $inserted++; 
            }
            if ($EmployeeID5 != 0) {
                if (AddEmployeeAttendance($EmployeeID5, $adate, $in1, $out1, $in2, $out2, $remarks) == true) $inserted++; 
            }

            if ($inserted > 0) { // show the attendance
                // log the activity
                // log_user(1, 'attendance', $aid);
                
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseAttendance&tab=3&adate=".$adate."&AddAttendance=1");
                exit();
            } else { // return to attendance form
                $message[] = "Failed to insert any attendance.";
                $serialized_message = serialize($message);
                // redirect the user to PHP_SELF
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddAttendance&serialized_message=".$serialized_message."&EmployeeID1=".$EmployeeID1."&EmployeeID2=".$EmployeeID2."&EmployeeID3=".$EmployeeID3."&EmployeeID4=".$EmployeeID4."&EmployeeID5=".$EmployeeID5."&adate=".$adate."&in1=".$in1."&out1=".$out1."&in2=".$in2."&out2=".$out2."&remarks=".$remarks);
                exit();
            }
            
        } else {
            $serialized_message = serialize($message);
            // redirect the user to PHP_SELF
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddAttendance&serialized_message=".$serialized_message."&EmployeeID1=".$EmployeeID1."&EmployeeID2=".$EmployeeID2."&EmployeeID3=".$EmployeeID3."&EmployeeID4=".$EmployeeID4."&EmployeeID5=".$EmployeeID5."&adate=".$adate."&in1=".$in1."&out1=".$out1."&in2=".$in2."&out2=".$out2."&remarks=".$remarks);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitAddOutput'])) {

        $CycleID = clean_input($_POST['CycleID']);
        $EmployeeID = clean_input($_POST['EmployeeID']);
        $objective1 = clean_input($_POST['objective1']);
        $points1 = clean_input($_POST['points1']);
        $objective2 = clean_input($_POST['objective2']);
        $points2 = clean_input($_POST['points2']);
        $objective3 = clean_input($_POST['objective3']);
        $points3 = clean_input($_POST['points3']);
        $objective4 = clean_input($_POST['objective4']);
        $points4 = clean_input($_POST['points4']);
        $objective5 = clean_input($_POST['objective5']);
        $points5 = clean_input($_POST['points5']);

        // check if CycleID is given
        if ($CycleID != '' && $CycleID != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of payroll cycles."; }
        // check if EmployeeID is given
        if ($EmployeeID != '' && $EmployeeID != 0) { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please select from the list of employees."; }
        // check if objective1 is given
        if ($objective1 != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please enter the first target output."; }
        // check if points1 is given
        if ($points1 != '' && $points1 != 0) { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the target points for first output."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d ) {
            // check for double entry
            $sql = "SELECT oid FROM outputs WHERE EmployeeID = '$EmployeeID' AND CycleID = '$CycleID'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Record already exists! </strong><br /><br />
                </div>
                <?php
            } else {
                // insert into database
                $sql = "INSERT INTO outputs( CycleID, EmployeeID, target_points, actual_points, UserID, UserDTime )
                        VALUES( '$CycleID', '$EmployeeID', '0', '0', '$_SESSION[UserID]', NOW() )";
                if (query($sql)) {
                    $oid = mysqli_insert_id($connection);

                    // insert the first entry
                    $sql = "INSERT INTO outputs_details( oid, target_objective, target_points, actual_output, actual_points )
                            VALUES( '$oid', '$objective1', '$points1', '', '0' )";
                    query($sql); 

                    // if 2nd entry is available
                    if ($objective2 != '' && $points2 != 0 && $points2 != '') {
                        $sql = "INSERT INTO outputs_details( oid, target_objective, target_points, actual_output, actual_points )
                                VALUES( '$oid', '$objective2', '$points2', '', '0' )";
                        query($sql); 
                    }

                    // if 3rd entry is available
                    if ($objective3 != '' && $points3 != 0 && $points3 != '') {
                        $sql = "INSERT INTO outputs_details( oid, target_objective, target_points, actual_output, actual_points )
                                VALUES( '$oid', '$objective3', '$points3', '', '0' )";
                        query($sql); 
                    }

                    // if 4th entry is available
                    if ($objective4 != '' && $points4 != 0 && $points4 != '') {
                        $sql = "INSERT INTO outputs_details( oid, target_objective, target_points, actual_output, actual_points )
                                VALUES( '$oid', '$objective4', '$points4', '', '0' )";
                        query($sql); 
                    }

                    // if 5th entry is available
                    if ($objective5 != '' && $points5 != 0 && $points5 != '') {
                        $sql = "INSERT INTO outputs_details( oid, target_objective, target_points, actual_output, actual_points )
                                VALUES( '$oid', '$objective5', '$points5', '', '0' )";
                        query($sql); 
                    }

                    // get the sum of points
                    $sql = "SELECT SUM(target_points) FROM outputs_details WHERE oid = '$oid'";
                    $sres = query($sql); $srow = fetch_array($sres); $target_points = $srow[0]; 
                    // update the output
                    $sql = "UPDATE outputs SET target_points = '$target_points' WHERE oid = '$oid' LIMIT 1";
                    query($sql); 

                    // log the activity
                    log_user(1, 'outputs', $oid);
                    // redirect
                    header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewOutput&oid=".$oid."&AddOutput=1");
                    exit();

                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not employee output because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddOutput&serialized_message=".$serialized_message."&sid=".$sid."&EmployeeID=".$EmployeeID."&objective1=".$objective1."&points1=".$points1);
            exit();
        }

    }

    if (isset ($_POST['SubmitAddOutputEntry'])) {

        $oid = clean_input($_POST['oid']);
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

            // insert data 
            $sql = "INSERT INTO outputs_details( oid, target_objective, target_points, actual_output, actual_points )
                    VALUES( '$oid', '$target_objective', '$target_points', '', '0' )";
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
                
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewOutput&oid=".$oid."&AddOutputEntry=1");
                exit();

            } else {
                ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add employee-output entry because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                <?PHP
            }


        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddOutputEntry&serialized_message=".$serialized_message."&oid=".$oid);
            exit();
        }

    }

    if (isset ($_POST['SubmitAddOvertime'])) {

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
            // check for double entry first
            $sql = "SELECT eoid
                    FROM employees_overtime 
                    WHERE EmployeeID = '$EmployeeID' AND hours = '$hours' AND odate = '$odate'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Record already exists! </strong><br /><br />
                    <a href="../<?php echo $_SESSION['DirectoryName'] ?>/payrolls.php?feature=ViewOvertime&eoid=<?php echo $eoid ?>">Click here to view the record</a>
                </div>
                <?php
            } else {
                // get the day of the date of overtime
                $sql = "SELECT YEAR('$odate'), MONTH('$odate'), DAYOFWEEK('$odate')";
                $dres = query($sql); $drow = fetch_array($dres); 
                $oyear = $drow[0]; $rmonth = $drow[1]; $DayOfWeek = $drow[2]; 
                
                // get the next control number for overtime 
                $sql = "SELECT eoid FROM employees_overtime WHERE YEAR(odate) = YEAR('$odate')";
                $ores = query($sql); $onum = num_rows($ores); $nxt_onum = $onum + 1; 
                
                if (strlen($nxt_onum) == 1) { $new_onum = $oyear.'-000'.$nxt_onum; 
                } elseif (strlen($nxt_onum) == 2) { $new_onum = $oyear.'-00'.$nxt_onum; 
                } elseif (strlen($nxt_onum) == 3) { $new_onum = $oyear.'-0'.$nxt_onum; 
                } else {  $new_onum = $oyear.'-'.$nxt_onum; 
                }
                
                // check if overtime date is a rest day for that employee 
                $sql = "SELECT rdid FROM employees_restdays 
                        WHERE EmployeeID = '$EmployeeID' AND ryear = '$ryear' AND rmonth = '$rmonth' AND rday = '$DayOfWeek'";
                $er_res = query($sql); $er_num = num_rows($er_res); 
                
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
                
                // get the number of work days of the salary cycle the overtime date falls into
                $sql = "SELECT WorkDaysNum FROM payrolls_cycles WHERE TO_DAYS(CycleStart) <= TO_DAYS('$odate') AND TO_DAYS('$odate') <= TO_DAYS(CycleEnd)";
                $wres = query($sql); $wrow = fetch_array($wres); $wdays = $wrow[0]; 
                
                // get the daily and monthly rates of the employee
                $sql = "SELECT DailyRate, MonthlyRate, wdtype FROM employees WHERE EmployeeID = '$EmployeeID'";
                $rres = query($sql); $rrow = fetch_array($rres); 
                $DailyRate = $rrow[0]; $MonthlyRate = $rrow[1]; $wdtype = $rrow[2]; 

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
                
                $sql = "INSERT INTO employees_overtime( onum, EmployeeID, odate, hours, hourly_rate, wdid, wsid, multiplier, ot_value, remarks, UserID, UserDTime )
                        VALUES( '$new_onum', '$EmployeeID', '$odate', '$hours', '$hr_rate', '$wdid', '$wsid', '$multiplier', '$ot_value', '$remarks', '$_SESSION[UserID]', NOW() )";
                if (query($sql)) {
                    $eoid = mysqli_insert_id($connection);

                    // summarize overtime
                    SummarizeOvertime($EmployeeID, $odate); 

                    // log the activity
                    log_user(1, 'employees_overtime', $eoid);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewOvertime&eoid=".$eoid."&AddOvertime=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add overtime because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddOvertime&serialized_message=".$serialized_message."&EmployeeID=".$EmployeeID."&hours=".$hours."&odate=".$odate."&wsid=".$wsid."&remarks=".$remarks);
            exit();
        }
            
    }

    if (isset ($_POST['SubmitAddLeaveCredits'])) {

        $lcyear = clean_input($_POST['lcyear']);
        $vacation = clean_input($_POST['vacation']);
        $sick = clean_input($_POST['sick']);
        $incentive = clean_input($_POST['incentive']);
        $maternity = clean_input($_POST['maternity']);
        $paternity = clean_input($_POST['paternity']);
        $parental = clean_input($_POST['parental']);

        // check if lcyear is given
        if ($lcyear != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the year."; }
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

            // check for double entry first
            $sql = "SELECT lcid FROM leave_credits WHERE lcyear = '$lcyear'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Record already exists! </strong><br /><br />
                </div>
                <?php
            } else {
                $sql = "INSERT INTO leave_credits( lcyear, vacation, sick, incentive, maternity, paternity, parental )
                        VALUES( '$lcyear', '$vacation', '$sick', '$incentive', '$maternity', '$paternity', '$parental' )";
                if (query($sql)) {
                    $lcid = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'leave_credits', $lcid);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseLeaveCredits&AddLeaveCredits=1");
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
            }

        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddLeaveCredits&serialized_message=".$serialized_message."&lcyear=".$lcyear."&vacation=".$vacation."&sick=".$sick."&incentive=".$incentive."&maternity=".$maternity."&paternity=".$paternity."&parental=".$parental);
            exit();
        }

    }

    if (isset ($_POST['SubmitAddLeaveApplication'])) {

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
            // check for double entry first
            $sql = "SELECT elid
                    FROM employees_leaves
                    WHERE elnum = '$elnum' OR (EmployeeID = '$EmployeeID' AND lid = '$lid' AND ldate = '$ldate')";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Record already exists! </strong><br /><br />
                </div>
                <?php
            } else {
                if ($lid == 1) { $column_name = 'vacation'; 
                } elseif ($lid == 2) { $column_name = 'sick'; 
                } elseif ($lid == 3) { $column_name = 'incentive'; 
                } elseif ($lid == 4) { $column_name = 'maternity'; 
                } elseif ($lid == 5) { $column_name = 'paternity'; 
                } elseif ($lid == 6) { $column_name = 'parental'; 
                } elseif ($lid == 7) { $column_name = 'unpaid'; 
                }

                // get the max leaves for the given year
                $sql = "SELECT " .$column_name. " FROM leave_credits WHERE lcyear = YEAR('$ldate')";
                $limit_res = query($sql); $limit_row = fetch_array($limit_res); $limit = $limit_row[0]; 
                // get the total leaves for this year
                $sql = "SELECT COUNT(elid) FROM employees_leaves 
                        WHERE EmployeeID = '$EmployeeID' AND lid = '$lid' AND YEAR(ldate) = YEAR('$ldate') AND ApproveID != 0";
                $count_res = query($sql); $count_row = fetch_array($count_res); $leave_count = $count_row[0]; 

                // check if max leave has been reached
                if ($leave_count < $limit) {
                    $sql = "INSERT INTO employees_leaves( elnum, EmployeeID, lid, ldate, credit, remarks, UserID, UserDTime )
                            VALUES( '$elnum', '$EmployeeID', '$lid', '$ldate', '$credit', '$remarks', '$_SESSION[UserID]', NOW() )";
                    if (query($sql)) {
                        $elid = mysqli_insert_id($connection);
                        // log the activity
                        log_user(1, 'employees_leaves', $elid);

                        SummarizeLeaves($EmployeeID, $ldate);
                        
                        header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewLeaveApplication&elid=".$elid."&AddLeaveApplication=1");
                        exit();
                    } else {
                        ?>
                        <div class="alert alert-danger alert-dismissible fade in" role="alert">
                            <strong>Could not add Leave Application because: </strong><br />
                            <b><?php echo mysqli_error($connection) ?></b><br />
                            The query was <?php echo $sql ?>.<br />
                        </div>
                        <?PHP
                    }
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Maximum number of leaves already reached!</strong><br /><br />
                    </div>
                    <?php
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddLeaveApplication&serialized_message=".$serialized_message."&elnum=".$elnum."&EmployeeID=".$EmployeeID."&lid=".$lid."&ldate=".$ldate."&remarks=".$remarks);
            exit();
        }
            
    }

    if (isset ($_POST['SubmitAddLoan'])) {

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
        else { $e = FALSE; $message[] = "Please enter the description of loan."; }
        // check if amount is given
        if ($amount != '' && $amount != 0.00) { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please enter the amount of loan."; }
        // check if nmonths is given
        if ($nmonths != '' && $nmonths != 0) { $g = TRUE; } 
        else { $g = FALSE; $message[] = "Please enter the number of months of amortization."; }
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
            
            // check for double entry first
            $sql = "SELECT lid 
                    FROM employees_loans  
                    WHERE lnum = '$lnum' OR (EmployeeID = '$EmployeeID' AND ldate = '$ldate' AND agency = '$agency' AND ldesc = '$ldesc')";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Employee-loan already exists! </strong><br /><br />
                    <a href="../<?php echo $_SESSION['DirectoryName'] ?>/payrolls.php?feature=ViewLoan&lid=<?php echo $row[0] ?>">Click here to view the record</a>
                </div>
                <?php
                free_result($res); 
            } else {
                $amortization = round((($amount * $interest) / $nmonths), 2);
                
                $sql = "INSERT INTO employees_loans( lnum, EmployeeID, ldate, agency, ldesc, amount, nmonths, amortization, start_date, end_date, balance, UserID, UserDTime )
                        VALUES( '$lnum', '$EmployeeID', '$ldate', '$agency', '$ldesc', '$amount', '$nmonths', '$amortization', '$start_date', '$end_date', '$amount', '$_SESSION[UserID]', NOW() )";
                if (@query($sql)) {
                    $lid = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'employees_loans', $lid);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewLoan&lid=".$lid."&AddLoan=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add employee-loan because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to PHP_SELF
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddLoan&serialized_message=".$serialized_message."&lnum=".$lnum."&EmployeeID=".$EmployeeID."&ldate=".$ldate."&agency=".$agency."&ldesc=".$ldesc."&amount=".$amount."&nmonths=".$nmonths."&amortization=".$amortization);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitAddBenefit'])) {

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
            
            // check for double entry first
            $sql = "SELECT eaid 
                    FROM employees_benefits  
                    WHERE EmployeeID = '$EmployeeID' AND ebenefit = '$ebenefit' AND bstart = '$bstart' AND bend = '$bend'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Employee-benefit already exists! </strong><br /><br />
                </div>
                <?php
                free_result($res); 
            } else {
                $sql = "INSERT INTO employees_benefits( bid, EmployeeID, ebenefit, given_full, bstart, bend, UserID, UserDTime )
                        VALUES( '$bid', '$EmployeeID', '$ebenefit', '$given_full', '$bstart', '$bend', '$_SESSION[UserID]', NOW() )";
                if (@query($sql)) {
                    $eaid = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'employees_benefits', $eaid);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseBenefits&AddBenefit=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add employee-benefit because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to PHP_SELF
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddBenefit&serialized_message=".$serialized_message."&bid=".$bid."&EmployeeID=".$EmployeeID."&ebenefit=".$ebenefit."&bstart=".$bstart."&bend=".$bend);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitAddDisbursement'])) {

        $dnum = clean_input($_POST['dnum']);
        $ddate = clean_input($_POST['ddate']);
        $EmployeeID = clean_input($_POST['EmployeeID']);
        
        $ref_num1 = clean_input($_POST['ref_num1']);
        $supplier1 = clean_input($_POST['supplier1']);
        $dtid1 = clean_input($_POST['dtid1']);
        $ddesc1 = clean_input($_POST['ddesc1']);
        $amount1 = clean_input($_POST['amount1']);
        
        $ref_num2 = clean_input($_POST['ref_num2']);
        $supplier2 = clean_input($_POST['supplier2']);
        $dtid2 = clean_input($_POST['dtid2']);
        $ddesc2 = clean_input($_POST['ddesc2']);
        $amount2 = clean_input($_POST['amount2']);
        
        // check if dnum is given
        if ($dnum != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please enter the control/reference number."; }
        // check if ddate is given
        if ($ddate != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "Please enter the date of disbursement."; }
        // check if EmployeeID is given
        if ($EmployeeID != 0) { $c = TRUE; } 
        else { $c = FALSE; $message[] = "Please select from the list of employees."; }
        // check if ref_num1 is given
        if ($ref_num1 != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the receipt/reference number for entry #1."; }
        // check if supplier1 is given
        if ($supplier1 != '') { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the supplier for entry #1."; }
        // check if dtid1 is given
        if ($dtid1 != 0) { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please select from the list of types of disbursement for entry #1."; }
        // check if ddesc1 is given
        if ($ddesc1 != '') { $g = TRUE; } 
        else { $g = FALSE; $message[] = "Please enter the description of disbursement for entry #1."; }
        // check if amount1 is given
        if ($amount1 != '' && $amount1 != 0) { $h = TRUE; } 
        else { $h = FALSE; $message[] = "Please enter the disbursement amount for entry #1."; }
        
        // If data pass all tests, proceed
        if ( $a && $b && $c && $d && $e && $f && $g && $h ) {
            
            // check for double entry first
            $sql = "SELECT did 
                    FROM employees_disbursements  
                    WHERE dnum = '$dnum' AND EmployeeID = '$EmployeeID' AND ddate = '$ddate'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Employee-disbursement already exists! </strong><br /><br />
                </div>
                <?php
                free_result($res); 
            } else {
                $sql = "INSERT INTO employees_disbursements( dnum, ddate, EmployeeID, UserID, UserDTime )
                        VALUES( '$dnum', '$ddate', '$EmployeeID', '$_SESSION[UserID]', NOW() )";
                if (@query($sql)) {
                    $did = mysqli_insert_id($connection);
                    
                    $sql = "INSERT INTO disbursements_details( did, ref_num, supplier, dtid, ddesc, amount )
                            VALUES( '$did', '$ref_num1', '$supplier1', '$dtid1', '$ddesc1', '$amount1' )";
                    query($sql); 
                    
                    if ($ref_num2 != '' && $supplier2 != '' && $dtid2 != 0 && $amount2 != '') {
                        $sql = "INSERT INTO disbursements_details( did, ref_num, supplier, dtid, ddesc, amount )
                                VALUES( '$did', '$ref_num2', '$supplier2', '$dtid2', '$ddesc2', '$amount2' )";
                        query($sql); 
                    }
                    
                    // update the value of the disbursement 
                    $sql = "SELECT SUM(amount) FROM disbursements_details WHERE did = '$did'";
                    $dres = query($sql); $drow = fetch_array($dres); 
                    
                    $sql = "UPDATE employees_disbursements SET total = '$drow[0]' WHERE did = '$did' LIMIT 1";
                    query($sql); 
                    
                    // log the activity
                    log_user(1, 'disbursements', $did);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewDisbursement&did=".$did."&AddDisbursement=1");
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add employee-disbursement because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to PHP_SELF
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddDisbursement&serialized_message=".$serialized_message."EmployeeID=".$EmployeeID."&ebenefit=".$ebenefit."&bstart=".$bstart."&bend=".$bend);
            exit();
        }
            
        } else {
            
    }

    if (isset ($_POST['SubmitAddDisbursementEntry'])) {

        $did = clean_input($_POST['did']);
        $ref_num1 = clean_input($_POST['ref_num1']);
        $supplier1 = clean_input($_POST['supplier1']);
        $dtid1 = clean_input($_POST['dtid1']);
        $ddesc1 = clean_input($_POST['ddesc1']);
        $amount1 = clean_input($_POST['amount1']);
        
        $ref_num2 = clean_input($_POST['ref_num2']);
        $supplier2 = clean_input($_POST['supplier2']);
        $dtid2 = clean_input($_POST['dtid2']);
        $ddesc2 = clean_input($_POST['ddesc2']);
        $amount2 = clean_input($_POST['amount2']);
        
        // check if ref_num1 is given
        if ($ref_num1 != '') { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the receipt/reference number for entry #1."; }
        // check if supplier1 is given
        if ($supplier1 != '') { $e = TRUE; } 
        else { $e = FALSE; $message[] = "Please enter the supplier for entry #1."; }
        // check if dtid1 is given
        if ($dtid1 != 0) { $f = TRUE; } 
        else { $f = FALSE; $message[] = "Please select from the list of types of disbursement for entry #1."; }
        // check if ddesc1 is given
        if ($ddesc1 != '') { $g = TRUE; } 
        else { $g = FALSE; $message[] = "Please enter the description of disbursement for entry #1."; }
        // check if amount1 is given
        if ($amount1 != '' && $amount1 != 0) { $h = TRUE; } 
        else { $h = FALSE; $message[] = "Please enter the disbursement amount for entry #1."; }
        
        // If data pass all tests, proceed
        if ( $d && $e && $f && $g && $h ) {

            $sql = "INSERT INTO disbursements_details( did, ref_num, supplier, dtid, ddesc, amount )
                    VALUES( '$did', '$ref_num1', '$supplier1', '$dtid1', '$ddesc1', '$amount1' )";
            query($sql); 
            
            if ($ref_num2 != '' && $supplier2 != '' && $dtid2 != 0 && $amount2 != '') {
                $sql = "INSERT INTO disbursements_details( did, ref_num, supplier, dtid, ddesc, amount )
                        VALUES( '$did', '$ref_num2', '$supplier2', '$dtid2', '$ddesc2', '$amount2' )";
                query($sql); 
            }
            
            // update the value of the disbursement 
            $sql = "SELECT SUM(amount) FROM disbursements_details WHERE did = '$did'";
            $dres = query($sql); $drow = fetch_array($dres); 
            
            $sql = "UPDATE employees_disbursements SET total = '$drow[0]' WHERE did = '$did' LIMIT 1";
            query($sql); 
            
            // log the activity
            log_user(1, 'disbursements', $did);
            
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewDisbursement&did=".$did."&AddDisbursementEntry=1");
            exit();

        } else {
            $serialized_message = serialize($message);
            // redirect the user to PHP_SELF
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=AddDisbursementEntry&serialized_message=".$serialized_message."&did=".$did."&EmployeeID=".$EmployeeID."&ebenefit=".$ebenefit."&bstart=".$bstart."&bend=".$bend);
            exit();
        }

    }

    if (isset ($_POST['SubmitAddCycle'])) {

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
        // check if WorkDaysNum is given
        if ($WorkDaysNum > 0) { $d = TRUE; } 
        else { $d = FALSE; $message[] = "Please enter the number of working days."; }

        // If data pass all tests, proceed
        if ( $a && $b && $c && $d ) {
            // check for double entry first
            $sql = "SELECT CycleID  
                    FROM payrolls_cycles  
                    WHERE PayPeriod = '$PayPeriod' AND CycleStart = '$CycleStart' AND PayDate = '$PayDate'";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Payroll cycle already exists! </strong><br /><br />
                </div>
                <?php
                free_result($res); 
            } else {
                $sql = "INSERT INTO payrolls_cycles( PayPeriod, CycleStart, CycleEnd, WorkDaysNum, CycleMonth, CycleYear, PayDate )
                        VALUES( '$PayPeriod', '$CycleStart', '$CycleEnd', '$WorkDaysNum', '$CycleMonth', '$CycleYear', '$PayDate' )";
                if (@query($sql)) {
                    $CycleID = mysqli_insert_id($connection);
                    // log the activity
                    log_user(1, 'payrolls_cycles', $CycleID);
                    
                    if (isset ($_POST['QuickAdd'])) {

                        ?>
                        <script type="text/javascript">
                            window.opener.location.reload();
                            window.close();
                        </script>
                        <?php

                    } else {

                        header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseCycles&AddCycle=1");
                        exit();

                    }

                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not add employee-benefit because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to PHP_SELF
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=AddCycle&serialized_message=".$serialized_message."&PayPeriod=".$PayPeriod."&CycleStart=".$CycleStart."&CycleEnd=".$CycleEnd."&CycleMonth=".$CycleMonth."&CycleYear=".$CycleYear);
            exit();
        }
    }

    if (isset ($_POST['SubmitPreparePayroll'])) {

        /*
        Terms and Computations:
        Salary Earned: Gross salary - (Late + Undertime);
        Overtime: worked beyond office hour
        Night Differential: Amount paid between 10pm to 6am the next morning (10%)
        Taxable 13th month pay: (Annual Basic - 90k) / 12

        Gross Taxable Income: Salary Earned + Overtime + Night differential + taxable 13 month pay

        Contriutions: SSS + PHIC + HDMF
        SSS = Gross taxable income against SSS table
        PHIC = Salary Earned agains PHIC table
        HDMF = P100 monthly

        Net taxable income = (Gross taxable income - Contributions) against BIR table

        BIR modeID: 1 daily, 2 weekly, 3 bi-monthly, 4 monthly
        */

        $PayPeriod = clean_input($_POST['PayPeriod']);
        $CycleID = clean_input($_POST['CycleID']);
        $CycleStart = clean_input($_POST['CycleStart']);
        $CycleEnd = clean_input($_POST['CycleEnd']);
        $PayDate = clean_input($_POST['PayDate']);
        $EmployeeID = $_POST['EmployeeID'];

        $EmployeeCount = count($EmployeeID);

        // check if CycleStart is given
        if ($CycleStart != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "No Start Date selected."; }
        // check if CycleEnd is given
        if ($CycleEnd != '') { $b = TRUE; } 
        else { $b = FALSE; $message[] = "No End Date selected."; }
        // check if PayDate is given
        if ($PayDate != '') { $c = TRUE; } 
        else { $c = FALSE; $message[] = "No Pay Date selected."; }
        // check if atleast one (1) employee is selected
        if ($EmployeeCount > 0) { $d = TRUE; }
        else { $d = FALSE; $message[] = "No Employee was selected."; }

        // If data pass all tests, proceed
        if ( $a && $b && $c && $d ) {
            // check for double entry first
            $sql = "SELECT pid 
                    FROM payrolls 
                    WHERE (PayPeriod = 1 AND CycleID = '$CycleID') 
                        OR (PayPeriod = 2 AND CycleID = '$CycleID')
                        OR (PayPeriod = 3 AND CycleID = '$CycleID')
                        OR (PayPeriod = 4 AND CycleStart = '$CycleStart' AND CycleEnd = '$CycleEnd')";
            $res = query($sql); 
            $num = num_rows($res); 
            
            if ($num > 0) {
                $row = fetch_array($res); 
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Payroll already exists!</strong>
                </div>
                <?php
                free_result($res); 
            } else {

                if ($CycleID != 0 && $CycleID != '') {

                    // get details of the cycle
                    $sql = "SELECT CycleMonth, CycleYear, TO_DAYS(CycleStart), TO_DAYS(CycleEnd), TO_DAYS(PayDate), WorkDaysNum
                            FROM payrolls_cycles WHERE CycleID = '$CycleID'";
                    $cres = query($sql); $cnum = num_rows($cres); 

                    if ($cnum > 0) {
                        $crow = fetch_array($cres); 
                        $PMonth = $crow[0]; $PYear = $crow[1]; $int_start = $crow[2]; 
                        $int_end = $crow[3]; $int_paydate = $crow[4]; $mwdays = $crow[5]; 
                    } else {
                        $sql = "SELECT MONTH('$CycleEnd'), YEAR('$CycleEnd'), TO_DAYS('$CycleStart'), TO_DAYS('$CycleEnd'), TO_DAYS('$PayDate')";
                        $pres = query($sql); $prow = fetch_array($pres); 
                        $PMonth = $prow[0]; $PYear = $prow[1]; $int_start = $prow[2]; $int_end = $prow[3]; $int_paydate = $prow[4]; 
                    }

                } else {

                    $sql = "SELECT MONTH('$CycleEnd'), YEAR('$CycleEnd'), TO_DAYS('$CycleStart'), TO_DAYS('$CycleEnd'), TO_DAYS('$PayDate')";
                    $pres = query($sql); $prow = fetch_array($pres); 
                    $PMonth = $prow[0]; $PYear = $prow[1]; $int_start = $prow[2]; $int_end = $prow[3]; $int_paydate = $prow[4]; 

                }

                // insert into payroll 
                $sql = "INSERT INTO payrolls( PayPeriod, PYear, PMonth, CycleID, PayDate, CycleStart, CycleEnd ) 
                        VALUES( '$PayPeriod', '$PYear', '$PMonth', '$CycleID', '$PayDate', '$CycleStart', '$CycleEnd' )";
                if (@query($sql)) {
                    $pid = mysqli_insert_id($connection);
                }

                if ($PayPeriod == 1) { // Pay Period is Monthly

                    foreach($EmployeeID as $EmployeeIDValue) {

                        // ******************************************************************
                        // Summarize attendance, leaves, overtime, adjustments
                        // ******************************************************************
                        // SummarizeEmployeeAttendanceByCycle($EmployeeIDValue, $CycleID, $PYear);
                        // SummarizeEmployeeLeavesByCycle($EmployeeIDValue, $CycleID, $PYear, $int_start, $int_end);
                        // SummarizeEmployeeOvertimeByCycle($EmployeeIDValue, $CycleID, $PYear, $int_start, $int_end);
                        // SummarizeEmployeeAdjustmentsByCycle($EmployeeIDValue, $CycleID, $PYear);

                        // get details of Employee
                        $sql = "SELECT DailyRate, MonthlyRate, TimeBased, SSSPremium, HDMFPremium, PHICPremium, BIRTax 
                                FROM employees 
                                WHERE EmployeeID = '$EmployeeIDValue'";
                        $eres = query($sql); $erow = fetch_array($eres); 
                        $DailyRate = $erow[0];
                        $MonthlyRate = $erow[1];
                        $TimeBased = $erow[2];
                        $SSSPremium = $erow[3];
                        $HDMFPremium = $erow[4];
                        $PHICPremium = $erow[5];
                        $BIRTax = $erow[6];

                        // check if employee is time-based or output-based
                        if ($TimeBased == 1) { // employee is time-based

                            $sql = "SELECT month_rate, 
                                        day_rate, 
                                        hr_rate, 
                                        min_rate, 
                                        wd1 + wd2, 
                                        paid_nwh, 

                                        wd3 + wd4 + wd5 + wd6 + wd7 + wd8, 
                                        paid_leave, 
                                        (wd1 * wd_mul1 * day_rate) + 
                                        (wd2 * wd_mul2 * day_rate) + 
                                        (wd3 * wd_mul3 * day_rate) + 
                                        (wd4 * wd_mul4 * day_rate) + 
                                        (wd5 * wd_mul5 * day_rate) + 
                                        (wd6 * wd_mul6 * day_rate) + 
                                        (wd7 * wd_mul7 * day_rate) + 
                                        (wd8 * wd_mul8 * day_rate),
                                        wd_ut1 + wd_ut2 + wd_ut3 + wd_ut4 + wd_ut5 + wd_ut6 + wd_ut7 + wd_ut8, 
                                        (wd_ut1 * wd_mul1 * min_rate) + 
                                        (wd_ut2 * wd_mul2 * min_rate) + 
                                        (wd_ut3 * wd_mul3 * min_rate) + 
                                        (wd_ut4 * wd_mul4 * min_rate) + 
                                        (wd_ut5 * wd_mul5 * min_rate) + 
                                        (wd_ut6 * wd_mul6 * min_rate) + 
                                        (wd_ut7 * wd_mul7 * min_rate) + 
                                        (wd_ut8 * wd_mul8 * min_rate), 

                                        ot1 + ot2 + ot3 + ot4 + ot5 + ot6 + ot7 + ot8, 
                                        (ot1 * ot_mul1 * hr_rate) +
                                        (ot2 * ot_mul2 * hr_rate) +
                                        (ot3 * ot_mul3 * hr_rate) +
                                        (ot4 * ot_mul4 * hr_rate) +
                                        (ot5 * ot_mul5 * hr_rate) +
                                        (ot6 * ot_mul6 * hr_rate) +
                                        (ot7 * ot_mul7 * hr_rate) +
                                        (ot8 * ot_mul8 * hr_rate),
                                        adjustments, 
                                        cash_bond, 
                                        mp2, sid 
                                    FROM payrolls_summary 
                                    WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeIDValue'";
                            $sres = query($sql); $srow = fetch_array($sres); 
                            $monthly = $srow[0];
                            $daily = $srow[1];
                            $hr_rate = $srow[2];
                            $min_rate = $srow[3];
                            $wdays = $srow[4];
                            $nw_holidays = $srow[5];
                            $whdays = $srow[6];
                            $leaves = $srow[7];
                            $tut_min = $srow[9];
                            $tut_value = $srow[10];
                            $overtime = $srow[11];
                            $ot_value = $srow[12];
                            $adjustments = $srow[13];
                            $cash_bond = $srow[14];
                            $mp2 = $srow[15];
                            $sid = $srow[16];
                            $NightDiff = 0.00;

                            // ******************************************************************************************
                            // get the benefits 
                            // ******************************************************************************************
                            $benefits = 0.00;
                            $sql = "SELECT bid, ebenefit, given_full
                                    FROM employees_benefits 
                                    WHERE EmployeeID = '$EmployeeIDValue' AND TO_DAYS(bstart) <= '$int_paydate' AND '$int_end' <= TO_DAYS(bend)";
                            $ben_res = query($sql); 
                            while ($ben_row = fetch_array($ben_res)) {
                                if ($ben_row[2] == 1) {
                                    $benefits += $ben_row[1]; 
                                } else {
                                    $benefits += ($ben_row[1] / $mwdays) * ($wdays + $whdays + $leaves); 
                                }
                                // insert into payrolls_benefits
                                $sql = "INSERT INTO payrolls_benefits( pid, EmployeeID, bid, benefit ) VALUES( '$pid', '$EmployeeIDValue', '$ben_row[0]', '$ben_row[1]' )";
                                query($sql); 
                            }
                            free_result($ben_res); 

                            // update summary table 
                            $sql = "UPDATE payrolls_summary SET benefits = '$benefits' WHERE sid = '$sid'"; 
                            query($sql); 
                            // ******************************************************************************************
                            // end of benefits 
                            // ******************************************************************************************

                            // basic salary = (worked days + paid no work holidays + paid leaves) - (late + undertime)
                            $basic_salary = ($srow[8] + ($nw_holidays * $daily) + ($leaves * $daily)) - $tut_value;
                            // gross salary = basic salary + regular overtime + overtime on holidays + night differential + benefits (allowances) + adjustments 
                            $gross_salary = $basic_salary + $ot_value + $benefits + $adjustments; 

                            free_result($sres); 

                        } else { // employee is output-based

                            $monthly = $erow[1]; 
                            $daily = 0.00; 
                            // get the adjustments for this employee
                            $sql = "SELECT adjustments, cash_bond, mp2 FROM payrolls_summary 
                                    WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeIDValue'";
                            $sres = query($sql); $srow = fetch_array($sres); 
                            $adjustments = $srow[0]; 
                            $cash_bond = $srow[1]; 
                            $mp2 = $srow[2]; 

                            // get the output of this employee
                            $sql = "SELECT actual_points / target_points FROM outputs 
                                    WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeIDValue'";
                            $ores = query($sql); $orow = fetch_array($ores); 
                            if ($orow[0] == NULL || $orow[0] == 0.00) $output = '0.00'; else $output = floatval($orow[0]);
                            free_result($ores); 

                            $wdays = $output * $mwdays;

                            // ******************************************************************************************
                            // get the benefits 
                            // ******************************************************************************************
                            $benefits = 0.00;
                            $sql = "SELECT bid, ebenefit, given_full
                                    FROM employees_benefits 
                                    WHERE EmployeeID = '$EmployeeIDValue' AND TO_DAYS(bstart) <= '$int_paydate' AND '$int_paydate' <= TO_DAYS(bend)";
                            $ben_res = query($sql); 
                            while ($ben_row = fetch_array($ben_res)) {
                                if ($ben_row[2] == 1) {
                                    $benefits += $ben_row[1]; 
                                } else {
                                    $benefits += ($ben_row[1] / $mwdays) * ($wdays + $whdays + $leaves); 
                                }
                                // insert into payrolls_benefits
                                $sql = "INSERT INTO payrolls_benefits( pid, EmployeeID, bid, benefit ) VALUES( '$pid', '$EmployeeIDValue', '$ben_row[0]', '$ben_row[1]' )";
                                query($sql); 
                            }
                            free_result($ben_res); 

                            // update summary table 
                            $sql = "UPDATE payrolls_summary SET benefits = '$benefits' WHERE sid = '$sid'"; 
                            query($sql); 
                            // ******************************************************************************************
                            // end of benefits 
                            // ******************************************************************************************

                            $nw_holidays = 0.00;
                            $whdays = 0.00;
                            $leaves = 0.00;
                            $overtime = 0.00;
                            $tut_min = 0;
                            $tut_value = 0.00;
                            $NightDiff = 0.00;

                            // get the salary earned, gross taxable income, net income
                            $basic_salary = ($erow[1] / 2) * $output;
                            $gross_salary = $basic_salary + $benefits; 

                        }

                        // get the disbursements
                        $sql = "SELECT SUM(total) FROM employees_disbursements 
                                WHERE EmployeeID = '$EmployeeIDValue' AND TO_DAYS(ddate) >= '$int_start' AND TO_DAYS(ddate) <= '$int_end'";
                        $disburse_res = query($sql); $disburse_row = fetch_array($disburse_res);
                        if ($disburse_row[0] == NULL || $disburse_row[0] == 0.00) $disbursements = '0.00'; else $disbursements = floatval($disburse_row[0]);
                        free_result($disburse_res); 

                        // ******************************************************************************************
                        // LOANS --> SSS, PAGIBIG, COMPANY LOANS
                        // ******************************************************************************************
                        // check for SSS Loans
                        $sss_loans = 0.00; 
                        $sql = "SELECT ldesc, amortization FROM employees_loans
                                WHERE agency = 1 AND EmployeeID = '$EmployeeIDValue' AND '$int_paydate' >= TO_DAYS(start_date) AND '$int_paydate' <= TO_DAYS(end_date)";
                        $sss_res = query($sql); 
                        while ($sss_row = fetch_array($sss_res)) {
                            $sss_loans += $sss_row[1]; 
                            // insert into payrolls deductions
                            $sql = "INSERT INTO payrolls_loans( pid, EmployeeID, agency, ldesc, amount ) 
                                    VALUES( '$pid', '$EmployeeIDValue', '1', '$sss_row[0]', '$sss_row[1]' )";
                            query($sql); 
                        }
                        free_result($sss_res); 

                        // check for HDMF Loans 
                        $hdmf_loans = 0.00; 
                        $sql = "SELECT ldesc, amortization FROM employees_loans
                                WHERE agency = 2 AND EmployeeID = '$EmployeeIDValue' AND '$int_paydate' >= TO_DAYS(start_date) AND '$int_paydate' <= TO_DAYS(end_date)";
                        $hdmf_res = query($sql); 
                        while ($hdmf_row = fetch_array($hdmf_res)) {
                            $hdmf_loans += $hdmf_row[1]; 
                            // insert into payrolls deductions
                            $sql = "INSERT INTO payrolls_loans( pid, EmployeeID, agency, ldesc, amount ) 
                                    VALUES( '$pid', '$EmployeeIDValue', '2', '$hdmf_row[0]', '$hdmf_row[1]' )";
                            query($sql); 
                        }
                        free_result($hdmf_res); 

                        // get the company loans 
                        $loans = 0.00;
                        $sql = "SELECT ldesc, amortization FROM employees_loans
                                WHERE agency = 3 AND EmployeeID = '$EmployeeIDValue' AND '$int_paydate' >= TO_DAYS(start_date) AND '$int_paydate' <= TO_DAYS(end_date)";
                        $loans_res = query($sql); 
                        while ($loans_row = fetch_array($loans_res)) {
                            $loans += $loans_row[1]; 
                            // insert into payrolls deductions
                            $sql = "INSERT INTO payrolls_loans( pid, EmployeeID, agency, ldesc, amount ) 
                                    VALUES( '$pid', '$EmployeeIDValue', '3', '$loans_row[0]', '$loans_row[1]' )";
                            query($sql); 
                        }
                        free_result($loans_res); 

                        // get the cash bond loans 
                        $cb_loans = 0.00; 
                        $sql = "SELECT ldesc, amortization FROM employees_loans
                                WHERE agency = 4 AND EmployeeID = '$EmployeeIDValue' AND '$int_paydate' >= TO_DAYS(start_date) AND '$int_paydate' <= TO_DAYS(end_date)";
                        $cb_res = query($sql); 
                        while ($cb_row = fetch_array($cb_res)) {
                            $cb_loans += $cb_row[1]; 
                            // insert into payrolls deductions
                            $sql = "INSERT INTO payrolls_loans( pid, EmployeeID, agency, ldesc, amount ) 
                                    VALUES( '$pid', '$EmployeeIDValue', '4', '$cb_row[0]', '$cb_row[1]' )";
                            query($sql); 
                        }
                        free_result($cb_res); 
                        // ******************************************************************************************
                        // END OF LOANS --> SSS, PAGIBIG, COMPANY LOANS
                        // ******************************************************************************************

                        // ******************************************************************************************
                        // CONTRIBUTIONS --> SSS, PHILHEALTH, PAGIBIG
                        // ******************************************************************************************

                        // check if auto-compute for SSSPremium 
                        if ($SSSPremium == 1) {
                            // get the sss premiums 
                            $sql = "SELECT ee + ecee, er + ecer, mpf_ee, mpf_er FROM sss 
                                    WHERE syear = '$PYear' AND min <= '$gross_salary' AND '$gross_salary' <= max";
                            $sss_res = query2($sql); $sss_row = fetch_array($sss_res); 
                            if ($sss_row[0] == NULL && $sss_row[1] == NULL) {
                                $sss_ee = '0.00';
                                $sss_er = '0.00';
                                $sss_pee = '0.00';
                                $sss_per = '0.00';
                            } else {
                                $sss_ee = floatval($sss_row[0]);
                                $sss_er = floatval($sss_row[1]);
                                $sss_pee = floatval($sss_row[2]);
                                $sss_per = floatval($sss_row[3]);
                            }
                            free_result($sss_res);
                        } else {
                            $sss_ee = 0.00; 
                            $sss_er = 0.00; 
                            $sss_pee = 0.00; 
                            $sss_per = 0.00; 
                        }

                        // check if auto-compute for PHICPremium 
                        if ($PHICPremium == 1) {
                            // get the phic premiums 
                            $sql = "SELECT phic_lower, phic_upper, prate FROM phic WHERE pyear = '$PYear'"; 
                            $phic_res = query2($sql); $phic_row = fetch_array($phic_res); 
                            if ($phic_row[0] == NULL && $phic_row[1] == NULL) {
                                $phic_lower = '0.00';
                                $phic_upper = '0.00';
                                $phic_rate = '0.00';
                            } else {
                                $phic_lower = floatval($phic_row[0]);
                                $phic_upper = floatval($phic_row[1]);
                                $phic_rate = floatval($phic_row[2]);
                            }
                            free_result($phic_res); 

                            if ($basic_salary < $phic_lower) {
                                $phic_ee = '0.00';
                                $phic_er = '0.00';
                            } elseif ($basic_salary >= $phic_upper) {
                                $phic_ee = ($phic_upper * $phic_rate); 
                                $phic_er = ($phic_upper * $phic_rate); 
                            } else {
                                $phic_ee = ($basic_salary * $phic_rate); 
                                $phic_er = ($basic_salary * $phic_rate); 
                            }
                        } else {
                            $phic_ee = 0.00; 
                            $phic_er = '0.00';
                        }

                        // check if auto-compute for HDMFPremium 
                        if ($HDMFPremium == 1) {
                            $sql = "SELECT min, max, under_ee, under_er, over_ee, over_er 
                                    FROM hdmf WHERE hyear = '$PYear'"; 
                            $hres = query2($sql); $hrow = fetch_array($hres); 
                            if ($hrow[0] == NULL && $hrow[2] == NULL) {
                                $hdmf_ee = '0.00';
                                $hdmf_er = '0.00';
                            } else {
                                if ($basic_salary > $hrow[0]) {
                                    if ($basic_salary >= $hrow[1]) {
                                        $hdmf_ee = floatval($hrow[1] * $hrow[4]);
                                        $hdmf_er = floatval($hrow[1] * $hrow[5]);
                                    } else {
                                        $hdmf_ee = floatval($basic_salary * $hrow[4]);
                                        $hdmf_er = floatval($basic_salary * $hrow[5]);
                                    }
                                } else {
                                    $hdmf_ee = floatval($basic_salary * $hrow[2]);
                                    $hdmf_er = floatval($basic_salary * $hrow[3]);
                                }
                            }
                            free_result($hres); 
                        } else {
                            $hdmf_ee = '0.00'; 
                            $hdmf_er = '0.00';
                        }
                        // ******************************************************************************************
                        // END OF CONTRIBUTIONS --> SSS, PHILHEALTH, PAGIBIG
                        // ******************************************************************************************


                        // check if auto-compute for BIRTax
                        if ($BIRTax == 1) {
                            // get the taxable income and withholding tax for monthly pay period
                            $taxable_income = $gross_salary - ($sss_ee + $hdmf_ee + $phic_ee); 
                            $sql = "SELECT min, tax, excess_mul FROM bir 
                                    WHERE byear = '$PYear' AND mid = 4 
                                        AND min <= '$taxable_income' AND '$taxable_income' <= max";
                            $tax_res = query2($sql); $tax_num = num_rows($tax_res); 

                            if ($tax_num > 0) {
                                $tax_row = fetch_array($tax_res); 
                                $min_income = $tax_row[0]; $base_tax = $tax_row[1]; $tax_multiplier = $tax_row[2]; 
                                $wtax = $base_tax + (($taxable_income - $min_income) * $tax_multiplier); 
                            } else {
                                $wtax = 0; 
                            }
                            free_result($tax_res); 
                        } else {
                            $wtax = 0.00; 
                        }
                        // ******************************************************************************************

                        // net pay = gross salary - (gov't & company loans + gov't contributions + BIR TAX + cash bonds + mp2) + disbursements/claims
                        $deductions = $sss_loans + $hdmf_loans + $loans + $cb_loans + $sss_ee + $sss_pee + $hdmf_ee + $phic_ee + $wtax + $cash_bond + $mp2; 
                        $payable = ($gross_salary + $disbursements) - $deductions; 

                        // insert into payroll_details
                        $sql = "INSERT INTO payrolls_details( 
                                    pid, EmployeeID, daily, monthly, wdays, 
                                    nw_holidays, whdays, leaves, overtime, tut_min, 
                                    tut_value, basic, ot_value, NightDiff, benefits, 
                                    adjustments, gross, claims, sss_ee, sss_er, sss_pee, sss_per, 
                                    hdmf_ee, hdmf_er, phic_ee, phic_er, cash_bond, 
                                    mp2, sss_loans, hdmf_loans, loans, cb_loans, 
                                    wtax, deductions, payable )
                                VALUES( 
                                    '$pid', '$EmployeeIDValue', '$DailyRate', '$MonthlyRate', '$wdays', 
                                    '$nw_holidays', '$whdays', '$leaves', '$overtime', '$tut_min', 
                                    '$tut_value', '$basic_salary', '$ot_value', '$NightDiff', '$benefits', 
                                    '$adjustments', '$gross_salary', '$disbursements', '$sss_ee', '$sss_er', '$sss_pee', '$sss_per', 
                                    '$hdmf_ee', '$hdmf_er', '$phic_ee', '$phic_er', '$cash_bond', 
                                    '$mp2', '$sss_loans', '$hdmf_loans', '$loans', '$cb_loans',
                                    '$wtax', '$deductions', '$payable' )"; 
                        query($sql); 
                        $did = mysqli_insert_id($connection);
                    }

                    // update the payrolls table
                    $sql = "SELECT SUM(basic), SUM(gross), SUM(benefits), SUM(sss_ee + sss_pee), 
                                SUM(sss_er + sss_per), SUM(hdmf_ee), SUM(hdmf_er), 
                                SUM(phic_ee), SUM(phic_er), SUM(sss_loans), 
                                SUM(hdmf_loans), SUM(loans), SUM(wtax), SUM(payable)
                            FROM payrolls_details 
                            WHERE pid = '$pid'"; 
                    $pres = query($sql); $prow = fetch_array($pres); 
                    
                    $total_basic = $prow[0]; $total_gross = $prow[1]; $benefits = $prow[2]; 
                    $total_sss_ee = $prow[3]; $total_sss_er = $prow[4]; $hdmf_ee = $prow[5]; 
                    $hdmf_er = $prow[6]; $phic_ee = $prow[7]; $phic_er = $prow[8]; 
                    $sss_loans = $prow[9]; $hdmf_loans = $prow[10]; $loans = $prow[11]; 
                    $wtax = $prow[12]; $payable = $prow[13]; 
                    
                    $sql = "UPDATE payrolls 
                            SET total_basic = '$total_basic',
                                total_gross = '$total_gross', 
                                benefits = '$benefits', 
                                sss_ee = '$total_sss_ee', 
                                sss_er = '$total_sss_er', 
                                hdmf_ee = '$hdmf_ee', 
                                hdmf_er = '$hdmf_er', 
                                phic_ee = '$phic_ee', 
                                phic_er = '$phic_er', 
                                sss_loans = '$sss_loans', 
                                hdmf_loans = '$hdmf_loans', 
                                loans = '$loans', 
                                wtax = '$wtax', 
                                payable = '$payable', 
                                UserID = '$_SESSION[UserID]',
                                UserDTime = NOW()
                            WHERE pid = '$pid' 
                            LIMIT 1";
                    query($sql); 

                    // log the activity
                    log_user(1, 'payrolls', $pid);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewPayroll&pid=".$pid);
                    exit();
                
                } elseif ($PayPeriod == 2) { // Pay Period is Bi-Monthly

                    foreach($EmployeeID as $EmployeeIDValue) {

                        // get details of Employee
                        $sql = "SELECT DailyRate, MonthlyRate, TimeBased, SSSPremium, HDMFPremium, PHICPremium, BIRTax 
                                FROM employees 
                                WHERE EmployeeID = '$EmployeeIDValue'";
                        $eres = query($sql); $erow = fetch_array($eres); 
                        $DailyRate = $erow[0];
                        $MonthlyRate = $erow[1];
                        $TimeBased = $erow[2];
                        $SSSPremium = $erow[3];
                        $HDMFPremium = $erow[4];
                        $PHICPremium = $erow[5];
                        $BIRTax = $erow[6];

                        // check if employee is time-based or output-based
                        if ($TimeBased == 1) { // employee is time-based

                            /*
                            basic salary = (regular worked days + holiday worked days + paid no work holidays + leaves) - (absences + late + undertime)
                            gross salary = basic salary + regular overtime + overtime on holidays + night differential + benefits (allowances)
                            net pay = gross salary - (gov't contributions + gov't & company loans + cash bonds) + disbursements/claims

                            $basic_salary = $d1_amt + $d2_amt + $d3_amt + $d4_amt + $d5_amt + $d6_amt + $no_work_holidays_amt + $leave_amt;
                            $gross_salary = $basic_salary + $ot1_amt + $ot2_amt + $nd_amt + $benefits; 
                            */

                            $sql = "SELECT month_rate, 
                                        day_rate, 
                                        hr_rate, 
                                        min_rate, 
                                        wd1 + wd2, 
                                        paid_nwh, 

                                        wd3 + wd4 + wd5 + wd6 + wd7 + wd8, 
                                        paid_leave, 
                                        (wd1 * wd_mul1 * day_rate) + 
                                        (wd2 * wd_mul2 * day_rate) + 
                                        (wd3 * wd_mul3 * day_rate) + 
                                        (wd4 * wd_mul4 * day_rate) + 
                                        (wd5 * wd_mul5 * day_rate) + 
                                        (wd6 * wd_mul6 * day_rate) + 
                                        (wd7 * wd_mul7 * day_rate) + 
                                        (wd8 * wd_mul8 * day_rate),
                                        wd_ut1 + wd_ut2 + wd_ut3 + wd_ut4 + wd_ut5 + wd_ut6 + wd_ut7 + wd_ut8, 
                                        (wd_ut1 * wd_mul1 * min_rate) + 
                                        (wd_ut2 * wd_mul2 * min_rate) + 
                                        (wd_ut3 * wd_mul3 * min_rate) + 
                                        (wd_ut4 * wd_mul4 * min_rate) + 
                                        (wd_ut5 * wd_mul5 * min_rate) + 
                                        (wd_ut6 * wd_mul6 * min_rate) + 
                                        (wd_ut7 * wd_mul7 * min_rate) + 
                                        (wd_ut8 * wd_mul8 * min_rate), 

                                        ot1 + ot2 + ot3 + ot4 + ot5 + ot6 + ot7 + ot8, 
                                        (ot1 * ot_mul1 * hr_rate) +
                                        (ot2 * ot_mul2 * hr_rate) +
                                        (ot3 * ot_mul3 * hr_rate) +
                                        (ot4 * ot_mul4 * hr_rate) +
                                        (ot5 * ot_mul5 * hr_rate) +
                                        (ot6 * ot_mul6 * hr_rate) +
                                        (ot7 * ot_mul7 * hr_rate) +
                                        (ot8 * ot_mul8 * hr_rate),
                                        adjustments, 
                                        cash_bond, 
                                        mp2, sid 
                                    FROM payrolls_summary 
                                    WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeIDValue'";
                            $sres = query($sql); $snum = num_rows($sres); 

                            if ($snum > 0) {
                                $srow = fetch_array($sres); 
                                $monthly = $srow[0];
                                $daily = $srow[1];
                                $hr_rate = $srow[2];
                                $min_rate = $srow[3];
                                $wdays = $srow[4];
                                $nw_holidays = $srow[5];
                                $whdays = $srow[6];
                                $leaves = $srow[7];
                                $tut_min = $srow[9];
                                $tut_value = $srow[10];
                                $overtime = $srow[11];
                                $ot_value = $srow[12];
                                $adjustments = $srow[13];
                                $cash_bond = $srow[14];
                                $mp2 = $srow[15];
                                $sid = $srow[16];
                                $NightDiff = 0.00;

                                // ******************************************************************************************
                                // get the benefits 
                                // ******************************************************************************************
                                $benefits = 0.00;
                                $sql = "SELECT bid, ebenefit, given_full
                                        FROM employees_benefits 
                                        WHERE EmployeeID = '$EmployeeIDValue' AND TO_DAYS(bstart) <= '$int_paydate' AND '$int_end' <= TO_DAYS(bend)";
                                $ben_res = query($sql); 
                                while ($ben_row = fetch_array($ben_res)) {
                                    if ($ben_row[2] == 1) {
                                        $benefits += $ben_row[1] / 2; 
                                    } else {
                                        $benefits += (($ben_row[1] / 2) / $mwdays) * ($wdays + $whdays + $leaves); 
                                    }
                                    // insert into payrolls_benefits
                                    $sql = "INSERT INTO payrolls_benefits( pid, EmployeeID, bid, benefit ) VALUES( '$pid', '$EmployeeIDValue', '$ben_row[0]', '$ben_row[1]' )";
                                    query($sql); 
                                }
                                free_result($ben_res); 

                                // update summary table 
                                $sql = "UPDATE payrolls_summary SET benefits = '$benefits' WHERE sid = '$sid'"; 
                                query($sql); 
                                // ******************************************************************************************
                                // end of benefits 
                                // ******************************************************************************************

                                // basic salary = (worked days + paid no work holidays + paid leaves) - (late + undertime)
                                $basic_salary = ($srow[8] + ($nw_holidays * $daily) + ($leaves * $daily)) - $tut_value;
                                // gross salary = basic salary + regular overtime + overtime on holidays + night differential + benefits (allowances) + adjustments 
                                $gross_salary = $basic_salary + $ot_value + $benefits + $adjustments; 

                                free_result($sres); 

                            } else {
                                $wdays = '0.00';
                                $nw_holidays = '0.00';
                                $whdays = '0.00';
                                $leaves = '0.00';
                                $tut_min = 0;
                                $tut_value = '0.00';
                                $overtime = '0.00';
                                $ot_value = '0.00';
                                $adjustments = '0.00';
                                $cash_bond = '0.00';
                                $mp2 = '0.00';
                                $NightDiff = 0.00;
                                $basic_salary = 0.00;
                                $gross_salary = 0.00;
                                $benefits = 0.00;
                            }

                        } else { // employee is output-based

                            $monthly = $erow[1]; 
                            $daily = 0.00; 
                            // get the adjustments for this employee
                            $sql = "SELECT adjustments, cash_bond, mp2 FROM payrolls_summary 
                                    WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeIDValue'";
                            $sres = query($sql); $srow = fetch_array($sres); 
                            $adjustments = $srow[0]; 
                            $cash_bond = $srow[1]; 
                            $mp2 = $srow[2]; 

                            // get the output of this employee
                            $sql = "SELECT actual_points / target_points FROM outputs 
                                    WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeIDValue'";
                            $ores = query($sql); $orow = fetch_array($ores); 
                            if ($orow[0] == NULL || $orow[0] == 0.00) $output = '0.00'; else $output = floatval($orow[0]);
                            free_result($ores); 

                            $wdays = $output * $mwdays;

                            // ******************************************************************************************
                            // get the benefits 
                            // ******************************************************************************************
                            $benefits = 0.00;
                            $sql = "SELECT bid, ebenefit, given_full
                                    FROM employees_benefits 
                                    WHERE EmployeeID = '$EmployeeIDValue' AND TO_DAYS(bstart) <= '$int_paydate' AND '$int_paydate' <= TO_DAYS(bend)";
                            $ben_res = query($sql); 
                            while ($ben_row = fetch_array($ben_res)) {
                                if ($ben_row[2] == 1) {
                                    $benefits += $ben_row[1] / 2; 
                                } else {
                                    $benefits += (($ben_row[1] / 2) / $mwdays) * ($wdays + $whdays + $leaves); 
                                }
                                // insert into payrolls_benefits
                                $sql = "INSERT INTO payrolls_benefits( pid, EmployeeID, bid, benefit ) VALUES( '$pid', '$EmployeeIDValue', '$ben_row[0]', '$ben_row[1]' )";
                                query($sql); 
                            }
                            free_result($ben_res); 

                            // update summary table 
                            $sql = "UPDATE payrolls_summary SET benefits = '$benefits' WHERE sid = '$sid'"; 
                            query($sql); 
                            // ******************************************************************************************
                            // end of benefits 
                            // ******************************************************************************************

                            $nw_holidays = 0.00;
                            $whdays = 0.00;
                            $leaves = 0.00;
                            $overtime = 0.00;
                            $tut_min = 0;
                            $tut_value = 0.00;
                            $NightDiff = 0.00;

                            // get the salary earned, gross taxable income, net income
                            $basic_salary = ($erow[1] / 2) * $output;
                            $gross_salary = $basic_salary + $benefits; 

                        }

                        // ******************************************************************************************
                        // get the disbursements
                        $sql = "SELECT SUM(total) FROM employees_disbursements 
                                WHERE EmployeeID = '$EmployeeIDValue' AND TO_DAYS(ddate) >= '$int_start' AND TO_DAYS(ddate) <= '$int_end'";
                        $disburse_res = query($sql); $disburse_row = fetch_array($disburse_res);
                        if ($disburse_row[0] == NULL || $disburse_row[0] == 0.00) $disbursements = '0.00'; else $disbursements = floatval($disburse_row[0]);
                        free_result($disburse_res); 
                        // ******************************************************************************************

                        // ******************************************************************************************
                        // LOANS --> SSS, PAGIBIG, COMPANY LOANS, CASH BOND LOANS
                        // ******************************************************************************************
                        // check for SSS Loans
                        $sss_loans = 0.00; 
                        $sql = "SELECT ldesc, amortization / 2 FROM employees_loans
                                WHERE agency = 1 AND EmployeeID = '$EmployeeIDValue' AND '$int_paydate' >= TO_DAYS(start_date) AND '$int_paydate' <= TO_DAYS(end_date)";
                        $sss_res = query($sql); 
                        while ($sss_row = fetch_array($sss_res)) {
                            $sss_loans += $sss_row[1]; 
                            // insert into payrolls deductions
                            $sql = "INSERT INTO payrolls_loans( pid, EmployeeID, agency, ldesc, amount ) 
                                    VALUES( '$pid', '$EmployeeIDValue', '1', '$sss_row[0]', '$sss_row[1]' )";
                            query($sql); 
                        }
                        free_result($sss_res); 

                        // check for HDMF Loans 
                        $hdmf_loans = 0.00; 
                        $sql = "SELECT ldesc, amortization / 2 FROM employees_loans
                                WHERE agency = 2 AND EmployeeID = '$EmployeeIDValue' AND '$int_paydate' >= TO_DAYS(start_date) AND '$int_paydate' <= TO_DAYS(end_date)";
                        $hdmf_res = query($sql); 
                        while ($hdmf_row = fetch_array($hdmf_res)) {
                            $hdmf_loans += $hdmf_row[1]; 
                            // insert into payrolls deductions
                            $sql = "INSERT INTO payrolls_loans( pid, EmployeeID, agency, ldesc, amount ) 
                                    VALUES( '$pid', '$EmployeeIDValue', '2', '$hdmf_row[0]', '$hdmf_row[1]' )";
                            query($sql); 
                        }
                        free_result($hdmf_res); 

                        // get the company loans 
                        $loans = 0.00;
                        $sql = "SELECT ldesc, amortization / 2 FROM employees_loans
                                WHERE agency = 3 AND EmployeeID = '$EmployeeIDValue' AND '$int_paydate' >= TO_DAYS(start_date) AND '$int_paydate' <= TO_DAYS(end_date)";
                        $loans_res = query($sql); 
                        while ($loans_row = fetch_array($loans_res)) {
                            $loans += $loans_row[1]; 
                            // insert into payrolls deductions
                            $sql = "INSERT INTO payrolls_loans( pid, EmployeeID, agency, ldesc, amount ) 
                                    VALUES( '$pid', '$EmployeeIDValue', '3', '$loans_row[0]', '$loans_row[1]' )";
                            query($sql); 
                        }
                        free_result($loans_res); 

                        // get the cash bond loans 
                        $cb_loans = 0.00; 
                        $sql = "SELECT ldesc, amortization / 2 FROM employees_loans
                                WHERE agency = 4 AND EmployeeID = '$EmployeeIDValue' AND '$int_paydate' >= TO_DAYS(start_date) AND '$int_paydate' <= TO_DAYS(end_date)";
                        $cb_res = query($sql); 
                        while ($cb_row = fetch_array($cb_res)) {
                            $cb_loans += $cb_row[1]; 
                            // insert into payrolls deductions
                            $sql = "INSERT INTO payrolls_loans( pid, EmployeeID, agency, ldesc, amount ) 
                                    VALUES( '$pid', '$EmployeeIDValue', '4', '$cb_row[0]', '$cb_row[1]' )";
                            query($sql); 
                        }
                        free_result($cb_res); 
                        // ******************************************************************************************
                        // END OF LOANS --> SSS, PAGIBIG, COMPANY LOANS
                        // ******************************************************************************************


                        /*
                        CHECK FOR EXISTING PAYROLLS FOR THIS MONTH AND YEAR CLYCLE FOR THIS EMPLOYEE
                        if there exists, add adjustments in sss and philhealth contributions
                        */
                        $sql = "SELECT SUM(pd.basic), SUM(pd.ot_value), SUM(pd.NightDiff), SUM(pd.benefits), 
                                    SUM(pd.gross), SUM(pd.sss_ee), SUM(pd.sss_er), SUM(pd.hdmf_ee), SUM(pd.phic_ee), 
                                    SUM(pd.phic_er), SUM(pd.sss_pee), SUM(pd.sss_per)
                                FROM payrolls_details pd INNER JOIN payrolls p ON pd.pid = p.pid 
                                WHERE pd.EmployeeID = '$EmployeeIDValue' AND p.PayPeriod = 2 AND p.PYear = '$PYear' AND p.PMonth = '$PMonth'";
                        $op_res = query($sql); $op_row = fetch_array($op_res); 

                        if ($op_row[0] == NULL) {
                            $op_basic = 0.00;
                            $op_ot = 0.00;
                            $op_NightDiff = 0.00;
                            $op_benefits = 0.00;
                            $op_gross = 0.00;
                            $op_sss_ee = 0.00;
                            $op_sss_er = 0.00;
                            $op_hdmf_ee = 0.00;
                            $op_hdmf_er = 0.00;
                            $op_phic_ee = 0.00;
                            $op_phic_er = 0.00;
                            $op_sss_pee = 0.00;
                            $op_sss_per = 0.00;
                        } else {
                            $op_basic = floatval($op_row[0]); 
                            $op_ot = floatval($op_row[1]); 
                            $op_NightDiff = floatval($op_row[2]); 
                            $op_benefits = floatval($op_row[3]); 
                            $op_gross = floatval($op_row[4]); 
                            $op_sss_ee = floatval($op_row[5]); 
                            $op_sss_er = floatval($op_row[6]);
                            $op_hdmf_ee = floatval($op_row[7]); 
                            $op_hdmf_er = floatval($op_row[7]); 
                            $op_phic_ee = floatval($op_row[8]); 
                            $op_phic_er = floatval($op_row[9]); 
                            $op_sss_pee = floatval($op_row[10]); 
                            $op_sss_per = floatval($op_row[11]);
                        }
                        free_result($op_res);


                        // ******************************************************************************************
                        // CONTRIBUTIONS --> SSS, PHILHEALTH, PAGIBIG
                        // ******************************************************************************************
                        // check if auto-compute for SSSPremium 
                        if ($SSSPremium == 1) {
                            // add the previous and current gross salaries to get the SSS contribution
                            $total_gross = $op_gross + $gross_salary; 
                            // get the sss premiums 
                            $sql = "SELECT ee + ecee, er + ecer, mpf_ee, mpf_er FROM sss 
                                    WHERE syear = '$PYear' AND min <= '$total_gross' AND '$total_gross' <= max";
                            $sss_res = query2($sql); $sss_row = fetch_array($sss_res); 
                            if ($sss_row[0] == NULL && $sss_row[1] == NULL) {
                                $sss_ee = 0.00 - $op_sss_ee;
                                $sss_er = 0.00 - $op_sss_er;
                                $sss_pee = 0.00 - $op_sss_pee;
                                $sss_per = 0.00 - $op_sss_per;
                            } else {
                                $sss_ee = floatval($sss_row[0]) - $op_sss_ee;
                                $sss_er = floatval($sss_row[1]) - $op_sss_er;
                                $sss_pee = floatval($sss_row[2]) - $op_sss_pee;
                                $sss_per = floatval($sss_row[3]) - $op_sss_per;
                            }
                            free_result($sss_res);
                        } else {
                            $sss_ee = 0.00; 
                            $sss_er = 0.00; 
                            $sss_pee = 0.00; 
                            $sss_per = 0.00; 
                        }

                        // check if auto-compute for PHICPremium 
                        if ($PHICPremium == 1) {
                            // add the previous and current basic salaries to get the PHIC contribution
                            $total_basic = $op_basic + $basic_salary; 
                            // get the phic premiums 
                            $sql = "SELECT phic_lower, phic_upper, prate FROM phic WHERE pyear = '$PYear'"; 
                            $phic_res = query2($sql); $phic_row = fetch_array($phic_res); 
                            if ($phic_row[0] == NULL && $phic_row[1] == NULL) {
                                $phic_lower = '0.00';
                                $phic_upper = '0.00';
                                $phic_rate = '0.00';
                            } else {
                                $phic_lower = floatval($phic_row[0]);
                                $phic_upper = floatval($phic_row[1]);
                                $phic_rate = floatval($phic_row[2]);
                            }
                            free_result($phic_res); 

                            if ($total_basic < $phic_lower) {
                                $phic_ee = 0.00;
                                $phic_er = 0.00;
                            } elseif ($total_basic >= $phic_upper) {
                                $phic_ee = ($phic_upper * $phic_rate) - $op_phic_ee; 
                                $phic_er = ($phic_upper * $phic_rate) - $op_phic_er; 
                            } else {
                                $phic_ee = ($total_basic * $phic_rate) - $op_phic_ee; 
                                $phic_er = ($total_basic * $phic_rate) - $op_phic_er; 
                            }
                        } else {
                            $phic_ee = 0.00; 
                            $phic_er = 0.00;
                        }

                        // check if auto-compute for HDMFPremium 
                        if ($HDMFPremium == 1) {
                            // add the previous and current basic salaries to get the HDMF contribution
                            $total_basic = $op_basic + $basic_salary; 
                            // get the hdmf premiums
                            $sql = "SELECT min, max, under_ee, under_er, over_ee, over_er 
                                    FROM hdmf WHERE hyear = '$PYear'"; 
                            $hres = query2($sql); $hrow = fetch_array($hres); 
                            if ($hrow[0] == NULL && $hrow[2] == NULL) {
                                $hdmf_ee = '0.00';
                                $hdmf_er = '0.00';
                            } else {
                                if ($total_basic > $hrow[0]) {
                                    if ($basic_salary >= $hrow[1]) {
                                        $hdmf_ee = floatval($hrow[1] * $hrow[4]) - $op_hdmf_ee;
                                        $hdmf_er = floatval($hrow[1] * $hrow[5]) - $op_hdmf_er;
                                    } else {
                                        $hdmf_ee = floatval($basic_salary * $hrow[4]) - $op_hdmf_ee;
                                        $hdmf_er = floatval($basic_salary * $hrow[5]) - $op_hdmf_er;
                                    }
                                } else {
                                    $hdmf_ee = floatval($basic_salary * $hrow[2]) - $op_hdmf_ee;
                                    $hdmf_er = floatval($basic_salary * $hrow[3]) - $op_hdmf_er;
                                }
                            }
                            free_result($hres); 
                        } else {
                            $hdmf_ee = '0.00'; 
                            $hdmf_er = '0.00';
                        }
                        // ******************************************************************************************
                        // END OF CONTRIBUTIONS --> SSS, PHILHEALTH, PAGIBIG
                        // ******************************************************************************************

                        // ******************************************************************************************
                        // check if auto-compute for BIRTax
                        if ($BIRTax == 1) {
                            // get the taxable income and withholding tax for bi-monthly pay period
                            $taxable_income = $gross_salary - ($sss_ee + $hdmf_ee + $phic_ee); 
                            $sql = "SELECT min, tax, excess_mul FROM bir 
                                    WHERE byear = '$PYear' AND mid = 3 
                                        AND min <= '$taxable_income' AND '$taxable_income' <= max";
                            $tax_res = query2($sql); $tax_num = num_rows($tax_res); 

                            if ($tax_num > 0) {
                                $tax_row = fetch_array($tax_res); 
                                $min_income = $tax_row[0]; $base_tax = $tax_row[1]; $tax_multiplier = $tax_row[2]; 
                                $wtax = $base_tax + (($taxable_income - $min_income) * $tax_multiplier); 
                            } else {
                                $wtax = 0; 
                            }
                            free_result($tax_res); 
                        } else {
                            $wtax = 0.00; 
                        }
                        // ******************************************************************************************

                        // net pay = gross salary - (gov't & company loans + gov't contributions + BIR TAX + cash bonds + mp2) + disbursements/claims
                        $deductions = $sss_loans + $hdmf_loans + $loans + $cb_loans + $sss_ee + $sss_pee + $hdmf_ee + $phic_ee + $wtax + $cash_bond + $mp2; 
                        $payable = ($gross_salary + $disbursements) - $deductions; 

                        // insert into payroll_details
                        $sql = "INSERT INTO payrolls_details( 
                                    pid, EmployeeID, daily, monthly, wdays, 
                                    nw_holidays, whdays, leaves, overtime, tut_min, 
                                    tut_value, basic, ot_value, NightDiff, benefits, 
                                    adjustments, gross, claims, sss_ee, sss_er, sss_pee, sss_per, 
                                    hdmf_ee, hdmf_er, phic_ee, phic_er, cash_bond, 
                                    mp2, sss_loans, hdmf_loans, loans, cb_loans, 
                                    wtax, deductions, payable )
                                VALUES( 
                                    '$pid', '$EmployeeIDValue', '$DailyRate', '$MonthlyRate', '$wdays', 
                                    '$nw_holidays', '$whdays', '$leaves', '$overtime', '$tut_min', 
                                    '$tut_value', '$basic_salary', '$ot_value', '$NightDiff', '$benefits', 
                                    '$adjustments', '$gross_salary', '$disbursements', '$sss_ee', '$sss_er', '$sss_pee', '$sss_per', 
                                    '$hdmf_ee', '$hdmf_er', '$phic_ee', '$phic_er', '$cash_bond', 
                                    '$mp2', '$sss_loans', '$hdmf_loans', '$loans', '$cb_loans',
                                    '$wtax', '$deductions', '$payable' )"; 
                        //echo $sql.'<br />'; 
                        query($sql); 
                        $did = mysqli_insert_id($connection);

                    }

                    // update the payrolls table
                    $sql = "SELECT SUM(basic), SUM(gross), SUM(benefits), SUM(sss_ee + sss_pee), 
                                SUM(sss_er + sss_pee), SUM(hdmf_ee), SUM(hdmf_er), 
                                SUM(phic_ee), SUM(phic_er), SUM(sss_loans), 
                                SUM(hdmf_loans), SUM(loans), SUM(wtax), SUM(payable)
                            FROM payrolls_details 
                            WHERE pid = '$pid'"; 
                    $pres = query($sql); $prow = fetch_array($pres); 
                    
                    $total_basic = $prow[0]; $total_gross = $prow[1]; $benefits = $prow[2]; 
                    $total_sss_ee = $prow[3]; $total_sss_er = $prow[4]; $hdmf_ee = $prow[5]; 
                    $hdmf_er = $prow[6]; $phic_ee = $prow[7]; $phic_er = $prow[8]; 
                    $sss_loans = $prow[9]; $hdmf_loans = $prow[10]; $loans = $prow[11]; 
                    $wtax = $prow[12]; $payable = $prow[13]; 
                    
                    $sql = "UPDATE payrolls 
                            SET total_basic = '$total_basic',
                                total_gross = '$total_gross', 
                                benefits = '$benefits', 
                                sss_ee = '$total_sss_ee', 
                                sss_er = '$total_sss_er', 
                                hdmf_ee = '$hdmf_ee', 
                                hdmf_er = '$hdmf_er', 
                                phic_ee = '$phic_ee', 
                                phic_er = '$phic_er', 
                                sss_loans = '$sss_loans', 
                                hdmf_loans = '$hdmf_loans', 
                                loans = '$loans', 
                                wtax = '$wtax', 
                                payable = '$payable', 
                                UserID = '$_SESSION[UserID]',
                                UserDTime = NOW()
                            WHERE pid = '$pid' 
                            LIMIT 1";
                    query($sql); 

                    // log the activity
                    log_user(1, 'payrolls', $pid);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewPayroll&pid=".$pid);
                    exit();

                } elseif ($PayPeriod == 3) { // Pay Period is Weekly

                    foreach($EmployeeID as $EmployeeIDValue) {

                        // get details of Employee
                        $sql = "SELECT DailyRate, MonthlyRate, TimeBased, SSSPremium, HDMFPremium, PHICPremium, BIRTax
                                FROM employees 
                                WHERE EmployeeID = '$EmployeeIDValue'";
                        $eres = query($sql); $erow = fetch_array($eres); 
                        $DailyRate = $erow[0];
                        $MonthlyRate = $erow[1];
                        $TimeBased = $erow[2];
                        $SSSPremium = $erow[3];
                        $HDMFPremium = $erow[4];
                        $PHICPremium = $erow[5];
                        $BIRTax = $erow[6];

                        // check if employee is time-based or output-based
                        if ($TimeBased == 1) { // employee is time-based

                            $sql = "SELECT month_rate, 
                                        day_rate, 
                                        hr_rate, 
                                        min_rate, 
                                        wd1 + wd2, 
                                        paid_nwh, 

                                        wd3 + wd4 + wd5 + wd6 + wd7 + wd8, 
                                        paid_leave, 
                                        (wd1 * wd_mul1 * day_rate) + 
                                        (wd2 * wd_mul2 * day_rate) + 
                                        (wd3 * wd_mul3 * day_rate) + 
                                        (wd4 * wd_mul4 * day_rate) + 
                                        (wd5 * wd_mul5 * day_rate) + 
                                        (wd6 * wd_mul6 * day_rate) + 
                                        (wd7 * wd_mul7 * day_rate) + 
                                        (wd8 * wd_mul8 * day_rate),
                                        wd_ut1 + wd_ut2 + wd_ut3 + wd_ut4 + wd_ut5 + wd_ut6 + wd_ut7 + wd_ut8, 
                                        (wd_ut1 * wd_mul1 * min_rate) + 
                                        (wd_ut2 * wd_mul2 * min_rate) + 
                                        (wd_ut3 * wd_mul3 * min_rate) + 
                                        (wd_ut4 * wd_mul4 * min_rate) + 
                                        (wd_ut5 * wd_mul5 * min_rate) + 
                                        (wd_ut6 * wd_mul6 * min_rate) + 
                                        (wd_ut7 * wd_mul7 * min_rate) + 
                                        (wd_ut8 * wd_mul8 * min_rate), 

                                        ot1 + ot2 + ot3 + ot4 + ot5 + ot6 + ot7 + ot8, 
                                        (ot1 * ot_mul1 * hr_rate) +
                                        (ot2 * ot_mul2 * hr_rate) +
                                        (ot3 * ot_mul3 * hr_rate) +
                                        (ot4 * ot_mul4 * hr_rate) +
                                        (ot5 * ot_mul5 * hr_rate) +
                                        (ot6 * ot_mul6 * hr_rate) +
                                        (ot7 * ot_mul7 * hr_rate) +
                                        (ot8 * ot_mul8 * hr_rate),
                                        adjustments, 
                                        cash_bond, 
                                        mp2, sid 
                                    FROM payrolls_summary 
                                    WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeIDValue'";
                            $sres = query($sql); $srow = fetch_array($sres); 
                            $monthly = $srow[0];
                            $daily = $srow[1];
                            $hr_rate = $srow[2];
                            $min_rate = $srow[3];
                            $wdays = $srow[4];
                            $nw_holidays = $srow[5];
                            $whdays = $srow[6];
                            $leaves = $srow[7];
                            $tut_min = $srow[9];
                            $tut_value = $srow[10];
                            $overtime = $srow[11];
                            $ot_value = $srow[12];
                            $adjustments = $srow[13];
                            $cash_bond = $srow[14];
                            $mp2 = $srow[15];
                            $sid = $srow[16];
                            $NightDiff = 0.00;

                            // ******************************************************************************************
                            // get the benefits 
                            // ******************************************************************************************
                            $benefits = 0.00;
                            $sql = "SELECT bid, ebenefit, given_full
                                    FROM employees_benefits 
                                    WHERE EmployeeID = '$EmployeeIDValue' AND TO_DAYS(bstart) <= '$int_paydate' AND '$int_end' <= TO_DAYS(bend)";
                            $ben_res = query($sql); 
                            while ($ben_row = fetch_array($ben_res)) {
                                if ($ben_row[2] == 1) {
                                    $benefits += $ben_row[1] / 4; 
                                } else {
                                    $benefits += (($ben_row[1] / 4) / $mwdays) * ($wdays + $whdays + $leaves); 
                                }
                                // insert into payrolls_benefits
                                $sql = "INSERT INTO payrolls_benefits( pid, EmployeeID, bid, benefit ) VALUES( '$pid', '$EmployeeIDValue', '$ben_row[0]', '$ben_row[1]' )";
                                query($sql); 
                            }
                            free_result($ben_res); 

                            // update summary table 
                            $sql = "UPDATE payrolls_summary SET benefits = '$benefits' WHERE sid = '$sid'"; 
                            query($sql); 
                            // ******************************************************************************************
                            // end of benefits 
                            // ******************************************************************************************

                            // basic salary = (worked days + paid no work holidays + paid leaves) - (late + undertime)
                            $basic_salary = ($srow[8] + ($nw_holidays * $daily) + ($leaves * $daily)) - $tut_value;
                            // gross salary = basic salary + regular overtime + overtime on holidays + night differential + benefits (allowances) + adjustments 
                            $gross_salary = $basic_salary + $ot_value + $benefits + $adjustments; 

                            free_result($sres); 

                        } else { // employee is output-based

                            $monthly = $erow[1]; 
                            $daily = 0.00; 
                            // get the adjustments for this employee
                            $sql = "SELECT adjustments, cash_bond, mp2 FROM payrolls_summary 
                                    WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeIDValue'";
                            $sres = query($sql); $srow = fetch_array($sres); 
                            $adjustments = $srow[0]; 
                            $cash_bond = $srow[1]; 
                            $mp2 = $srow[2]; 

                            // get the output of this employee
                            $sql = "SELECT actual_points / target_points FROM outputs 
                                    WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeIDValue'";
                            $ores = query($sql); $orow = fetch_array($ores); 
                            if ($orow[0] == NULL || $orow[0] == 0.00) $output = '0.00'; else $output = floatval($orow[0]);
                            free_result($ores); 

                            $wdays = $output * $mwdays;

                            // ******************************************************************************************
                            // get the benefits 
                            // ******************************************************************************************
                            $benefits = 0.00;
                            $sql = "SELECT bid, ebenefit, given_full
                                    FROM employees_benefits 
                                    WHERE EmployeeID = '$EmployeeIDValue' AND TO_DAYS(bstart) <= '$int_paydate' AND '$int_paydate' <= TO_DAYS(bend)";
                            $ben_res = query($sql); 
                            while ($ben_row = fetch_array($ben_res)) {
                                if ($ben_row[2] == 1) {
                                    $benefits += $ben_row[1] / 4; 
                                } else {
                                    $benefits += (($ben_row[1] / 4) / $mwdays) * ($wdays + $whdays + $leaves); 
                                }
                                // insert into payrolls_benefits
                                $sql = "INSERT INTO payrolls_benefits( pid, EmployeeID, bid, benefit ) VALUES( '$pid', '$EmployeeIDValue', '$ben_row[0]', '$ben_row[1]' )";
                                query($sql); 
                            }
                            free_result($ben_res); 

                            // update summary table 
                            $sql = "UPDATE payrolls_summary SET benefits = '$benefits' WHERE sid = '$sid'"; 
                            query($sql); 
                            // ******************************************************************************************
                            // end of benefits 
                            // ******************************************************************************************

                            $nw_holidays = 0.00;
                            $whdays = 0.00;
                            $leaves = 0.00;
                            $overtime = 0.00;
                            $tut_min = 0;
                            $tut_value = 0.00;
                            $NightDiff = 0.00;

                            // get the salary earned, gross taxable income, net income
                            $basic_salary = ($erow[1] / 2) * $output;
                            $gross_salary = $basic_salary + $benefits; 

                        }

                        // get the disbursements
                        $sql = "SELECT SUM(total) FROM employees_disbursements 
                                WHERE EmployeeID = '$EmployeeIDValue' AND TO_DAYS(ddate) >= '$int_start' AND TO_DAYS(ddate) <= '$int_end'";
                        $disburse_res = query($sql); $disburse_row = fetch_array($disburse_res);
                        if ($disburse_row[0] == NULL || $disburse_row[0] == 0.00) $disbursements = '0.00'; else $disbursements = floatval($disburse_row[0]);
                        free_result($disburse_res); 

                        // ******************************************************************************************
                        // LOANS --> SSS, PAGIBIG, COMPANY LOANS, CASH BOND LOANS
                        // ******************************************************************************************
                        // check for SSS Loans
                        $sss_loans = 0.00; 
                        $sql = "SELECT ldesc, amortization / 4 FROM employees_loans
                                WHERE agency = 1 AND EmployeeID = '$EmployeeIDValue' AND '$int_paydate' >= TO_DAYS(start_date) AND '$int_paydate' <= TO_DAYS(end_date)";
                        $sss_res = query($sql); 
                        while ($sss_row = fetch_array($sss_res)) {
                            $sss_loans += $sss_row[1]; 
                            // insert into payrolls deductions
                            $sql = "INSERT INTO payrolls_loans( pid, EmployeeID, agency, ldesc, amount ) 
                                    VALUES( '$pid', '$EmployeeIDValue', '1', '$sss_row[0]', '$sss_row[1]' )";
                            query($sql); 
                        }
                        free_result($sss_res); 

                        // check for HDMF Loans 
                        $hdmf_loans = 0.00; 
                        $sql = "SELECT ldesc, amortization / 4 FROM employees_loans
                                WHERE agency = 2 AND EmployeeID = '$EmployeeIDValue' AND '$int_paydate' >= TO_DAYS(start_date) AND '$int_paydate' <= TO_DAYS(end_date)";
                        $hdmf_res = query($sql); 
                        while ($hdmf_row = fetch_array($hdmf_res)) {
                            $hdmf_loans += $hdmf_row[1]; 
                            // insert into payrolls deductions
                            $sql = "INSERT INTO payrolls_loans( pid, EmployeeID, agency, ldesc, amount ) 
                                    VALUES( '$pid', '$EmployeeIDValue', '2', '$hdmf_row[0]', '$hdmf_row[1]' )";
                            query($sql); 
                        }
                        free_result($hdmf_res); 

                        // get the company loans 
                        $loans = 0.00;
                        $sql = "SELECT ldesc, amortization / 4 FROM employees_loans
                                WHERE agency = 3 AND EmployeeID = '$EmployeeIDValue' AND '$int_paydate' >= TO_DAYS(start_date) AND '$int_paydate' <= TO_DAYS(end_date)";
                        $loans_res = query($sql); 
                        while ($loans_row = fetch_array($loans_res)) {
                            $loans += $loans_row[1]; 
                            // insert into payrolls deductions
                            $sql = "INSERT INTO payrolls_loans( pid, EmployeeID, agency, ldesc, amount ) 
                                    VALUES( '$pid', '$EmployeeIDValue', '3', '$loans_row[0]', '$loans_row[1]' )";
                            query($sql); 
                        }
                        free_result($loans_res); 

                        // get the cash bond loans 
                        $cb_loans = 0.00; 
                        $sql = "SELECT ldesc, amortization / 4 FROM employees_loans
                                WHERE agency = 4 AND EmployeeID = '$EmployeeIDValue' AND '$int_paydate' >= TO_DAYS(start_date) AND '$int_paydate' <= TO_DAYS(end_date)";
                        $cb_res = query($sql); 
                        while ($cb_row = fetch_array($cb_res)) {
                            $cb_loans += $cb_row[1]; 
                            // insert into payrolls deductions
                            $sql = "INSERT INTO payrolls_loans( pid, EmployeeID, agency, ldesc, amount ) 
                                    VALUES( '$pid', '$EmployeeIDValue', '4', '$cb_row[0]', '$cb_row[1]' )";
                            query($sql); 
                        }
                        free_result($cb_res); 
                        // ******************************************************************************************
                        // END OF LOANS --> SSS, PAGIBIG, COMPANY LOANS
                        // ******************************************************************************************

                        /*
                        CHECK FOR EXISTING PAYROLLS FOR THIS MONTH AND YEAR CLYCLE FOR THIS EMPLOYEE
                        if there exists, add adjustments in sss and philhealth contributions
                        */
                        $sql = "SELECT SUM(pd.basic), SUM(pd.ot_value), SUM(pd.NightDiff), SUM(pd.benefits), 
                                    SUM(pd.gross), SUM(pd.sss_ee), SUM(pd.sss_er), SUM(pd.hdmf_ee), SUM(pd.phic_ee), 
                                    SUM(pd.phic_er), SUM(pd.sss_pee), SUM(pd.sss_per) 
                                FROM payrolls_details pd INNER JOIN payrolls p ON pd.pid = p.pid 
                                WHERE pd.EmployeeID = '$EmployeeIDValue' AND p.PayPeriod = 3 AND p.PYear = '$PYear' AND p.PMonth = '$PMonth'";
                        $op_res = query($sql); $op_row = fetch_array($op_res); 

                        if ($op_row[0] == NULL) {
                            $op_basic = 0.00;
                            $op_ot = 0.00;
                            $op_NightDiff = 0.00;
                            $op_benefits = 0.00;
                            $op_gross = 0.00;
                            $op_sss_ee = 0.00;
                            $op_sss_er = 0.00;
                            $op_hdmf_ee = 0.00;
                            $op_hdmf_er = 0.00;
                            $op_phic_ee = 0.00;
                            $op_phic_er = 0.00;
                            $op_sss_pee = 0.00;
                            $op_sss_per = 0.00;
                        } else {
                            $op_basic = floatval($op_row[0]); 
                            $op_ot = floatval($op_row[1]); 
                            $op_NightDiff = floatval($op_row[2]); 
                            $op_benefits = floatval($op_row[3]); 
                            $op_gross = floatval($op_row[4]); 
                            $op_sss_ee = floatval($op_row[5]); 
                            $op_sss_er = floatval($op_row[6]);
                            $op_hdmf_ee = floatval($op_row[7]); 
                            $op_hdmf_er = floatval($op_row[7]); 
                            $op_phic_ee = floatval($op_row[8]); 
                            $op_phic_er = floatval($op_row[9]); 
                            $op_sss_pee = floatval($op_row[10]); 
                            $op_sss_per = floatval($op_row[11]);
                        }
                        free_result($op_res);

                        // **************************************************************************

                        // ******************************************************************************************
                        // CONTRIBUTIONS --> SSS, PHILHEALTH, PAGIBIG
                        // ******************************************************************************************
                        // check if auto-compute for SSSPremium 
                        if ($SSSPremium == 1) {
                            // add the previous and current gross salaries to get the SSS contribution
                            $total_gross = $op_gross + $gross_salary; 
                            // get the sss premiums 
                            $sql = "SELECT ee, er + ecer FROM sss 
                                    WHERE syear = '$PYear' AND min <= '$total_gross' AND '$total_gross' <= max";
                            $sss_res = query2($sql); $sss_row = fetch_array($sss_res); 
                            if ($sss_row[0] == NULL) {
                                $sss_ee = 0.00 - $op_sss_ee;
                                $sss_er = 0.00 - $op_sss_er;
                                $sss_pee = 0.00 - $op_sss_pee;
                                $sss_per = 0.00 - $op_sss_per;
                            } else {
                                $sss_ee = floatval($sss_row[0]) - $op_sss_ee;
                                $sss_er = floatval($sss_row[1]) - $op_sss_er;
                                $sss_pee = floatval($sss_row[2]) - $op_sss_pee;
                                $sss_per = floatval($sss_row[3]) - $op_sss_per;
                            }
                            free_result($sss_res);
                        } else {
                            $sss_ee = 0.00; 
                            $sss_er = 0.00; 
                            $sss_pee = 0.00; 
                            $sss_per = 0.00; 
                        }

                        // check if auto-compute for PHICPremium 
                        if ($PHICPremium == 1) {
                            // add the previous and current basic salaries to get the PHIC contribution
                            $total_basic = $op_basic + $basic_salary; 
                            // get the phic premiums 
                            $sql = "SELECT phic_lower, phic_upper, prate FROM phic WHERE pyear = '$PYear'"; 
                            $phic_res = query2($sql); $phic_row = fetch_array($phic_res); 
                            if ($phic_row[0] == NULL && $phic_row[1] == NULL) {
                                $phic_lower = '0.00';
                                $phic_upper = '0.00';
                                $phic_rate = '0.00';
                            } else {
                                $phic_lower = floatval($phic_row[0]);
                                $phic_upper = floatval($phic_row[1]);
                                $phic_rate = floatval($phic_row[2]);
                            }
                            free_result($phic_res); 

                            if ($total_basic < $phic_lower) {
                                $phic_ee = 0.00;
                                $phic_er = 0.00;
                            } elseif ($total_basic >= $phic_upper) {
                                $phic_ee = ($phic_upper * $phic_rate) - $op_phic_ee; 
                                $phic_er = ($phic_upper * $phic_rate) - $op_phic_er; 
                            } else {
                                $phic_ee = ($total_basic * $phic_rate) - $op_phic_ee; 
                                $phic_er = ($total_basic * $phic_rate) - $op_phic_er; 
                            }
                        } else {
                            $phic_ee = 0.00; 
                            $phic_er = 0.00;
                        }

                        // check if auto-compute for HDMFPremium 
                        if ($HDMFPremium == 1) {
                            // add the previous and current basic salaries to get the HDMF contribution
                            $total_basic = $op_basic + $basic_salary; 
                            // get the hdmf premiums
                            $sql = "SELECT min, max, under_ee, under_er, over_ee, over_er 
                                    FROM hdmf WHERE hyear = '$PYear'"; 
                            $hres = query2($sql); $hrow = fetch_array($hres); 
                            if ($hrow[0] == NULL) {
                                $hdmf_ee = '0.00';
                                $hdmf_er = '0.00';
                            } else {
                                if ($total_basic > $hrow[0]) {
                                    if ($basic_salary >= $hrow[1]) {
                                        $hdmf_ee = floatval($hrow[1] * $hrow[4]) - $op_hdmf_ee;
                                        $hdmf_er = floatval($hrow[1] * $hrow[5]) - $op_hdmf_er;
                                    } else {
                                        $hdmf_ee = floatval($basic_salary * $hrow[4]) - $op_hdmf_ee;
                                        $hdmf_er = floatval($basic_salary * $hrow[5]) - $op_hdmf_er;
                                    }
                                } else {
                                    $hdmf_ee = floatval($basic_salary * $hrow[2]) - $op_hdmf_ee;
                                    $hdmf_er = floatval($basic_salary * $hrow[3]) - $op_hdmf_er;
                                }
                            }
                            free_result($hres); 
                        } else {
                            $hdmf_ee = '0.00'; 
                            $hdmf_er = '0.00';
                        }
                        // ******************************************************************************************
                        // END OF CONTRIBUTIONS --> SSS, PHILHEALTH, PAGIBIG
                        // ******************************************************************************************

                        // ******************************************************************************************
                        // check if auto-compute for BIRTax
                        if ($BIRTax == 1) {
                            // get the taxable income and withholding tax for weekly pay period
                            $taxable_income = $gross_salary - ($sss_ee + $hdmf_ee + $phic_ee); 
                            $sql = "SELECT min, tax, excess_mul FROM bir 
                                    WHERE byear = '$PYear' AND mid = 2 
                                        AND min <= '$taxable_income' AND '$taxable_income' <= max";
                            $tax_res = query2($sql); $tax_num = num_rows($tax_res); 

                            if ($tax_num > 0) {
                                $tax_row = fetch_array($tax_res); 
                                $min_income = $tax_row[0]; $base_tax = $tax_row[1]; $tax_multiplier = $tax_row[2]; 
                                $wtax = $base_tax + (($taxable_income - $min_income) * $tax_multiplier); 
                            } else {
                                $wtax = 0; 
                            }
                            free_result($tax_res); 
                        } else {
                            $wtax = 0.00; 
                        }
                        // ******************************************************************************************

                        // net pay = gross salary - (gov't & company loans + gov't contributions + BIR TAX + cash bonds + mp2) + disbursements/claims
                        $deductions = $sss_loans + $hdmf_loans + $loans + $cb_loans + $sss_ee + $sss_pee + $hdmf_ee + $phic_ee + $wtax + $cash_bond + $mp2; 
                        $payable = ($gross_salary + $disbursements) - $deductions; 

                        // insert into payroll_details
                        $sql = "INSERT INTO payrolls_details( 
                                    pid, EmployeeID, daily, monthly, wdays, 
                                    nw_holidays, whdays, leaves, overtime, tut_min, 
                                    tut_value, basic, ot_value, NightDiff, benefits, 
                                    adjustments, gross, claims, sss_ee, sss_er, sss_pee, sss_per, 
                                    hdmf_ee, hdmf_er, phic_ee, phic_er, cash_bond, 
                                    mp2, sss_loans, hdmf_loans, loans, cb_loans, 
                                    wtax, deductions, payable )
                                VALUES( 
                                    '$pid', '$EmployeeIDValue', '$DailyRate', '$MonthlyRate', '$wdays', 
                                    '$nw_holidays', '$whdays', '$leaves', '$overtime', '$tut_min', 
                                    '$tut_value', '$basic_salary', '$ot_value', '$NightDiff', '$benefits', 
                                    '$adjustments', '$gross_salary', '$disbursements', '$sss_ee', '$sss_er', '$sss_pee', '$sss_per', 
                                    '$hdmf_ee', '$hdmf_er', '$phic_ee', '$phic_er', '$cash_bond', 
                                    '$mp2', '$sss_loans', '$hdmf_loans', '$loans', '$cb_loans',
                                    '$wtax', '$deductions', '$payable' )"; 
                        query($sql); 
                        $did = mysqli_insert_id($connection);

                    }

                    // update the payrolls table
                    $sql = "SELECT SUM(basic), SUM(gross), SUM(benefits), SUM(sss_ee + sss_pee), 
                                SUM(sss_er + sss_per), SUM(hdmf_ee), SUM(hdmf_er), 
                                SUM(phic_ee), SUM(phic_er), SUM(sss_loans), 
                                SUM(hdmf_loans), SUM(loans), SUM(wtax), SUM(payable)
                            FROM payrolls_details 
                            WHERE pid = '$pid'"; 
                    $pres = query($sql); $prow = fetch_array($pres); 
                    
                    $total_basic = $prow[0]; $total_gross = $prow[1]; $benefits = $prow[2]; 
                    $total_sss_ee = $prow[3]; $total_sss_er = $prow[4]; $hdmf_ee = $prow[5]; 
                    $hdmf_er = $prow[6]; $phic_ee = $prow[7]; $phic_er = $prow[8]; 
                    $sss_loans = $prow[9]; $hdmf_loans = $prow[10]; $loans = $prow[11]; 
                    $wtax = $prow[12]; $payable = $prow[13]; 
                    
                    $sql = "UPDATE payrolls 
                            SET total_basic = '$total_basic',
                                total_gross = '$total_gross', 
                                benefits = '$benefits', 
                                sss_ee = '$total_sss_ee', 
                                sss_er = '$total_sss_er', 
                                hdmf_ee = '$hdmf_ee', 
                                hdmf_er = '$hdmf_er', 
                                phic_ee = '$phic_ee', 
                                phic_er = '$phic_er', 
                                sss_loans = '$sss_loans', 
                                hdmf_loans = '$hdmf_loans', 
                                loans = '$loans', 
                                wtax = '$wtax', 
                                payable = '$payable', 
                                UserID = '$_SESSION[UserID]',
                                UserDTime = NOW()
                            WHERE pid = '$pid' 
                            LIMIT 1";
                    query($sql); 

                    // log the activity
                    log_user(1, 'payrolls', $pid);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewPayroll&pid=".$pid);
                    exit();
                
                } elseif ($PayPeriod == 4) { // Pay Period is Daily

                    foreach($EmployeeID as $EmployeeIDValue) {

                        // get details of Employee
                        $sql = "SELECT h.NumHrs, e.DailyRate 
                                FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
                                WHERE e.EmployeeID = '$EmployeeID'";
                        $hres = query($sql); $hrow = fetch_array($hres); 
                        $NumHrs = $hrow[0];
                        $DailyRate = $hrow[1];
                        $hr_rate = $DailyRate / $NumHrs; 
                        $min_rate = $hr_rate / 60; 

                        // get the day rates for this year
                        $sql = "SELECT wdid1, wdid2, wdid3, wdid4, wdid5, wdid6, wdid7, wdid8 
                                FROM rates WHERE RYear = '$PYear' AND RName = 'WRate'";
                        $rres = query2($sql); $rrow = fetch_array($rres); 
                        $wd_mul1 = $rrow[0];
                        $wd_mul2 = $rrow[1];
                        $wd_mul3 = $rrow[2];
                        $wd_mul4 = $rrow[3];
                        $wd_mul5 = $rrow[4];
                        $wd_mul6 = $rrow[5];
                        $wd_mul7 = $rrow[6];
                        $wd_mul8 = $rrow[7];
                        free_result($rres); 

                        // get the attendance on a regular day
                        $sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
                                WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 1 AND status < 3";
                        $d1_res = query($sql); $d1_row = fetch_array($d1_res); 
                        if ($d1_row[0] == NULL || $d1_row[0] == 0.00) $wd1 = 0.00; else $wd1 = $d1_row[0]; 
                        if ($d1_row[1] == NULL || $d1_row[1] == 0.00) $wd_ut1 = 0.00; else $wd_ut1 = $d1_row[1]; 
                        free_result($d1_res); 

                        // get the attendance on a rest day
                        $sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
                                WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 2 AND status < 3";
                        $d2_res = query($sql); $d2_row = fetch_array($d2_res); 
                        if ($d2_row[0] == NULL || $d2_row[0] == 0.00) $wd2 = 0.00; else $wd2 = $d2_row[0]; 
                        if ($d2_row[1] == NULL || $d2_row[1] == 0.00) $wd_ut2 = 0.00; else $wd_ut2 = $d2_row[1]; 
                        free_result($d2_res); 

                        // get the attendance on a special non-working holiday
                        $sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
                                WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 3 AND status < 3";
                        $d3_res = query($sql); $d3_row = fetch_array($d3_res); 
                        if ($d3_row[0] == NULL || $d3_row[0] == 0.00) $wd3 = 0.00; else $wd3 = $d3_row[0]; 
                        if ($d3_row[1] == NULL || $d3_row[1] == 0.00) $wd_ut3 = 0.00; else $wd_ut3 = $d3_row[1]; 
                        free_result($d3_res); 

                        // get the attendance on a special non-working holiday and also a rest day
                        $sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
                                WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 4 AND status < 3";
                        $d4_res = query($sql); $d4_row = fetch_array($d4_res); 
                        if ($d4_row[0] == NULL || $d4_row[0] == 0.00) $wd4 = 0.00; else $wd4 = $d4_row[0]; 
                        if ($d4_row[1] == NULL || $d4_row[1] == 0.00) $wd_ut4 = 0.00; else $wd_ut4 = $d4_row[1]; 
                        free_result($d4_res); 
                        
                        // get the attendance on a regular holiday
                        $sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
                                WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 5 AND status < 3";
                        $d5_res = query($sql); $d5_row = fetch_array($d5_res); 
                        if ($d5_row[0] == NULL || $d5_row[0] == 0.00) $wd5 = 0.00; else $wd5 = $d5_row[0]; 
                        if ($d5_row[1] == NULL || $d5_row[1] == 0.00) $wd_ut5 = 0.00; else $wd_ut5 = $d5_row[1]; 
                        free_result($d5_res); 
                        
                        // get the attendance on a regular holiday and also a rest day
                        $sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
                                WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 6 AND status < 3";
                        $d6_res = query($sql); $d6_row = fetch_array($d6_res); 
                        if ($d6_row[0] == NULL || $d6_row[0] == 0.00) $wd6 = 0.00; else $wd6 = $d6_row[0]; 
                        if ($d6_row[1] == NULL || $d6_row[1] == 0.00) $wd_ut6 = 0.00; else $wd_ut6 = $d6_row[1]; 
                        free_result($d6_res); 

                        // get the attendance on a double holiday
                        $sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
                                WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 7 AND status < 3";
                        $d7_res = query($sql); $d7_row = fetch_array($d7_res); 
                        if ($d7_row[0] == NULL || $d7_row[0] == 0.00) $wd7 = 0.00; else $wd7 = $d7_row[0]; 
                        if ($d7_row[1] == NULL || $d7_row[1] == 0.00) $wd_ut7 = 0.00; else $wd_ut7 = $d7_row[1]; 
                        free_result($d7_res); 
                        
                        // get the attendance on a double holiday and also a rest day
                        $sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
                                WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 8 AND status < 3";
                        $d8_res = query($sql); $d8_row = fetch_array($d8_res); 
                        if ($d8_row[0] == NULL || $d8_row[0] == 0.00) $wd8 = 0.00; else $wd8 = $d8_row[0]; 
                        if ($d8_row[1] == NULL || $d8_row[1] == 0.00) $wd_ut8 = 0.00; else $wd_ut8 = $d8_row[1]; 
                        free_result($d8_res); 

                        $wdays = $wd1 + $wd2; 
                        $whdays =  $wd3 + $wd4 + $wd5 + $wd6 + $wd7 + $wd8;
                        $tut_min = $wd_ut1 + $wd_ut2 + $wd_ut3 + $wd_ut4 + $wd_ut5 + $wd_ut6 + $wd_ut7 + $wd_ut8;
                        $tut_value = (($wd_ut1 * $wd_mul1 * $min_rate) + 
                                    ($wd_ut2 * $wd_mul2 * $min_rate) + 
                                    ($wd_ut3 * $wd_mul3 * $min_rate) + 
                                    ($wd_ut4 * $wd_mul4 * $min_rate) + 
                                    ($wd_ut5 * $wd_mul5 * $min_rate) + 
                                    ($wd_ut6 * $wd_mul6 * $min_rate) + 
                                    ($wd_ut7 * $wd_mul7 * $min_rate) + 
                                    ($wd_ut8 * $wd_mul8 * $min_rate) );

                        // get the salary earned, gross taxable income, net income
                        $basic_salary = (($wd1 * $wd_mul1 * $DailyRate) + 
                                        ($wd2 * $wd_mul2 * $DailyRate) + 
                                        ($wd3 * $wd_mul3 * $DailyRate) + 
                                        ($wd4 * $wd_mul4 * $DailyRate) + 
                                        ($wd5 * $wd_mul5 * $DailyRate) + 
                                        ($wd6 * $wd_mul6 * $DailyRate) + 
                                        ($wd7 * $wd_mul7 * $DailyRate) + 
                                        ($wd8 * $wd_mul8 * $DailyRate) ) - 
                                        (($wd_ut1 * $min_rate1) + 
                                        ($wd_ut2 * $min_rate2) + 
                                        ($wd_ut3 * $min_rate3) + 
                                        ($wd_ut4 * $min_rate4) + 
                                        ($wd_ut5 * $min_rate5) + 
                                        ($wd_ut6 * $min_rate6) + 
                                        ($wd_ut7 * $min_rate7) + 
                                        ($wd_ut8 * $min_rate8) );

                        // get the day rates for this year
                        $sql = "SELECT wdid1, wdid2, wdid3, wdid4, wdid5, wdid6, wdid7, wdid8 
                                FROM rates WHERE RYear = '$PYear' AND RName = 'OT'";
                        $rres = query2($sql); $rrow = fetch_array($rres); 
                        $ot_mul1 = $rrow[0];
                        $ot_mul2 = $rrow[1];
                        $ot_mul3 = $rrow[2];
                        $ot_mul4 = $rrow[3];
                        $ot_mul5 = $rrow[4];
                        $ot_mul6 = $rrow[5];
                        $ot_mul7 = $rrow[6];
                        $ot_mul8 = $rrow[7];
                        free_result($rres); 

                        // get the overtime in regular days
                        $sql = "SELECT SUM(hours) FROM employees_overtime 
                                WHERE EmployeeID = '$EmployeeID' AND wdid = 1 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
                        $ot1_res = query($sql); $ot1_row = fetch_array($ot1_res); 
                        if ($ot1_row[0] == NULL || $ot1_row[0] == 0.00) $ot1 = 0.00; else $ot1 = $ot1_row[0]; 
                        free_result($ot1_res); 

                        // get the overtime in rest days days
                        $sql = "SELECT SUM(hours) FROM employees_overtime 
                                WHERE EmployeeID = '$EmployeeID' AND wdid = 2 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
                        $ot2_res = query($sql); $ot2_row = fetch_array($ot2_res); 
                        if ($ot2_row[0] == NULL || $ot2_row[0] == 0.00) $ot2 = 0.00; else $ot2 = $ot2_row[0]; 
                        free_result($ot2_res); 

                        // get the overtime on a special non-working holiday
                        $sql = "SELECT SUM(hours) FROM employees_overtime 
                                WHERE EmployeeID = '$EmployeeID' AND wdid = 3 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
                        $ot3_res = query($sql); $ot3_row = fetch_array($ot3_res); 
                        if ($ot3_row[0] == NULL || $ot3_row[0] == 0.00) $ot3= 0.00; else $ot3 = $ot3_row[0]; 
                        free_result($ot3_res); 

                        // get the overtime on a special non-working holiday and rest day
                        $sql = "SELECT SUM(hours) FROM employees_overtime 
                                WHERE EmployeeID = '$EmployeeID' AND wdid = 4 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
                        $ot4_res = query($sql); $ot4_row = fetch_array($ot4_res); 
                        if ($ot4_row[0] == NULL || $ot4_row[0] == 0.00) $ot4 = 0.00; else $ot4 = $ot4_row[0]; 
                        free_result($ot4_res); 

                        // get the overtime on a regular holiday
                        $sql = "SELECT SUM(hours) FROM employees_overtime 
                                WHERE EmployeeID = '$EmployeeID' AND wdid = 5 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
                        $ot5_res = query($sql); $ot5_row = fetch_array($ot5_res); 
                        if ($ot5_row[0] == NULL || $ot5_row[0] == 0.00) $ot5 = 0.00; else $ot5 = $ot5_row[0]; 
                        free_result($ot5_res); 

                        // get the overtime on a regular holiday and rest day
                        $sql = "SELECT SUM(hours) FROM employees_overtime 
                                WHERE EmployeeID = '$EmployeeID' AND wdid = 6 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
                        $ot6_res = query($sql); $ot6_row = fetch_array($ot6_res); 
                        if ($ot6_row[0] == NULL || $ot6_row[0] == 0.00) $ot6 = 0.00; else $ot6 = $ot6_row[0]; 
                        free_result($ot6_res); 

                        // get the overtime on a double holiday
                        $sql = "SELECT SUM(hours) FROM employees_overtime 
                                WHERE EmployeeID = '$EmployeeID' AND wdid = 7 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
                        $ot7_res = query($sql); $ot7_row = fetch_array($ot7_res); 
                        if ($ot7_row[0] == NULL || $ot7_row[0] == 0.00) $ot7 = 0.00; else $ot7 = $ot7_row[0]; 
                        free_result($ot7_res); 

                        // get the overtime on a double holiday and rest day
                        $sql = "SELECT SUM(hours) FROM employees_overtime 
                                WHERE EmployeeID = '$EmployeeID' AND wdid = 8 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
                        $ot8_res = query($sql); $ot8_row = fetch_array($ot8_res); 
                        if ($ot8_row[0] == NULL || $ot8_row[0] == 0.00) $ot8 = 0.00; else $ot8 = $ot8_row[0]; 
                        free_result($ot8_res); 

                        $overtime = $ot1 + $ot2 + $ot3 + $ot4 + $ot5 + $ot6 + $ot7 + $ot8;
                        $ot_value = ( ($ot1 * $hr_rate * $ot_mul1) + 
                                    ($ot2 * $hr_rate * $ot_mul2) + 
                                    ($ot3 * $hr_rate * $ot_mul3) + 
                                    ($ot4 * $hr_rate * $ot_mul4) + 
                                    ($ot5 * $hr_rate * $ot_mul5) + 
                                    ($ot6 * $hr_rate * $ot_mul6) + 
                                    ($ot7 * $hr_rate * $ot_mul7) + 
                                    ($ot8 * $hr_rate * $ot_mul8) );
                        $gross_salary = $basic_salary + 
                                        ( ($ot1 * $hr_rate * $ot_mul1) + 
                                        ($ot2 * $hr_rate * $ot_mul2) + 
                                        ($ot3 * $hr_rate * $ot_mul3) + 
                                        ($ot4 * $hr_rate * $ot_mul4) + 
                                        ($ot5 * $hr_rate * $ot_mul5) + 
                                        ($ot6 * $hr_rate * $ot_mul6) + 
                                        ($ot7 * $hr_rate * $ot_mul7) + 
                                        ($ot8 * $hr_rate * $ot_mul8) ); 

                        // compute the total deductions and amount payable
                        $deductions = 0.00; 
                        $payable = $gross_salary - $deductions; 

                        // insert into payroll_details
                        $sql = "INSERT INTO payrolls_details( 
                                    pid, EmployeeID, daily, monthly, wdays, 
                                    nw_holidays, whdays, leaves, overtime, tut_min, 
                                    tut_value, basic, ot_value, NightDiff, benefits, 
                                    adjustments, gross, claims, sss_ee, sss_er, sss_pee, sss_per, 
                                    hdmf_ee, hdmf_er, phic_ee, phic_er, cash_bond, 
                                    mp2, sss_loans, hdmf_loans, loans, cb_loans, 
                                    wtax, deductions, payable )
                                VALUES( 
                                    '$pid', '$EmployeeIDValue', '$DailyRate', '0.00', '$wdays', 
                                    '0.00', '$whdays', '0.00', '$overtime', '$tut_min', 
                                    '$tut_value', '$basic_salary', '$ot_value', '0.00', '0.00', 
                                    '0.00', '$gross_salary', '0.00', '0.00', '0.00', '0.00', '0.00', 
                                    '0.00', '0.00', '0.00', '0.00', '0.00', 
                                    '0.00', '0.00', '0.00', '0.00', '0.00', 
                                    '0.00', '$deductions', '$payable' )"; 

                        query($sql); 
                        $did = mysqli_insert_id($connection);

                    }

                    // update the payrolls table
                    $sql = "SELECT SUM(basic), SUM(gross), SUM(benefits), SUM(sss_ee + sss_pee), 
                                SUM(sss_er + sss_per), SUM(hdmf_ee), SUM(hdmf_er), 
                                SUM(phic_ee), SUM(phic_er), SUM(sss_loans), 
                                SUM(hdmf_loans), SUM(loans), SUM(wtax), SUM(payable)
                            FROM payrolls_details 
                            WHERE pid = '$pid'"; 
                    $pres = query($sql); $prow = fetch_array($pres); 
                    
                    $total_basic = $prow[0]; $total_gross = $prow[1]; $benefits = $prow[2]; 
                    $total_sss_ee = $prow[3]; $total_sss_er = $prow[4]; $hdmf_ee = $prow[5]; 
                    $hdmf_er = $prow[6]; $phic_ee = $prow[7]; $phic_er = $prow[8]; 
                    $sss_loans = $prow[9]; $hdmf_loans = $prow[10]; $loans = $prow[11]; 
                    $wtax = $prow[12]; $payable = $prow[13]; 
                    
                    $sql = "UPDATE payrolls 
                            SET total_basic = '$total_basic',
                                total_gross = '$total_gross', 
                                benefits = '$benefits', 
                                sss_ee = '$total_sss_ee', 
                                sss_er = '$total_sss_er', 
                                hdmf_ee = '$hdmf_ee', 
                                hdmf_er = '$hdmf_er', 
                                phic_ee = '$phic_ee', 
                                phic_er = '$phic_er', 
                                sss_loans = '$sss_loans', 
                                hdmf_loans = '$hdmf_loans', 
                                loans = '$loans', 
                                wtax = '$wtax', 
                                payable = '$payable', 
                                UserID = '$_SESSION[UserID]',
                                UserDTime = NOW()
                            WHERE pid = '$pid' 
                            LIMIT 1";
                    query($sql); 

                    // log the activity
                    log_user(1, 'payrolls', $pid);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewPayroll&pid=".$pid);
                    exit();
                
                }

            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to PHP_SELF
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=PreparePayroll&serialized_message=".$serialized_message."&CycleID=".$CycleID."&PayPeriod=".$PayPeriod);
            exit();
        }

    }

} else {
	header('Location: login.php');	
}


