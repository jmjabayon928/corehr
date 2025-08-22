<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include("fxns.php");

$DirectoryName = $_POST['DirectoryName'];


include("../".$DirectoryName."/db.php");

if (isset ($_POST['SubmitApplication'])) {

    $RequestID = clean_input($_POST['RequestID']);
    $desired_salary = clean_input($_POST['desired_salary']);
    $fname = clean_input($_POST['fname']);
    $mname = clean_input($_POST['mname']);
    $lname = clean_input($_POST['lname']);
    $ename = clean_input($_POST['ename']);
    
    $sex = clean_input($_POST['sex']);
    $bdate = clean_input($_POST['bdate']);
    $bplace = clean_input($_POST['bplace']);
    $civil_stat = clean_input($_POST['civil_stat']);
    $st_addr = clean_input($_POST['st_addr']);
    $brgy_addr = clean_input($_POST['brgy_addr']);
    $city_addr = clean_input($_POST['city_addr']);
    $perm_addr = clean_input($_POST['perm_addr']);
    $pds_tel_no = clean_input($_POST['pds_tel_no']);
    $pds_cp_no = clean_input($_POST['pds_cp_no']);
    $email = clean_input($_POST['email'], FILTER_SANITIZE_EMAIL);
    $tin = clean_input($_POST['tin']);
    $sss_id = clean_input($_POST['sss_id']);
    $philhealth = clean_input($_POST['philhealth']);
    $pagibig = clean_input($_POST['pagibig']);
    $prc_num = clean_input($_POST['prc_num']);
    $cse_num = clean_input($_POST['cse_num']);
    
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
    
    $elem_school = clean_input($_POST['elem_school']);
    $elem_grad = clean_input($_POST['elem_grad']);
    $hs_school = clean_input($_POST['hs_school']);
    $hs_grad = clean_input($_POST['hs_grad']);
    $voc_school = clean_input($_POST['voc_school']);
    $voc_grad = clean_input($_POST['voc_grad']);
    $coll_school = clean_input($_POST['coll_school']);
    $coll_degree = clean_input($_POST['coll_degree']);
    $coll_grad = clean_input($_POST['coll_grad']);
    
    // check if first name is given
    if ($fname != "") { $a = TRUE; } 
    else { $a = FALSE; $message[] = "Please enter the first name."; }
    // check if middle name is given
    if ($mname != "") { $b = TRUE; } 
    else { $b = FALSE; $message[] = "Please enter the middle name."; }
    // check if last name is given
    if ($lname != "") { $c = TRUE; } 
    else { $c = FALSE; $message[] = "Please enter the last name."; }
    // check if bdate is given
    if ($bdate != "0000-00-00") { $d = TRUE; } 
    else { $d = FALSE; $message[] = "Please enter the last name."; }
    
    // If data pass all tests, proceed
    if ( $a && $b && $c && $d ) {
        
        // check for double entry first
        $sql = "SELECT aid 
                FROM applicants 
                WHERE FirstName = '$fname' AND MiddleName = '$mname' AND LastName = '$lname'";
        $res = query($sql); 
        $num = num_rows($res); 
        
        if ($num > 0) {
            $row = fetch_array($res); 
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Applicant <?php echo $lname.', '.$fname.', '.$mname ?> already exists! </strong><br /><br />
            </div>
            <?php
        } else {
            // get the pid from RequestID 
            $sql = "SELECT PositionID FROM requisitions WHERE RequestID = '$RequestID'";
            $pres = query($sql); $prow = fetch_array($pres); $PositionID = $prow[0]; 
            
            $sql = "INSERT INTO applicants( RequestID, PositionID, desired_salary, FirstName, MiddleName, LastName, ExtensionName, sex, st_addr, brgy_addr, city_addr, perm_addr, tel_no, cp_no, email, bdate, bplace, civil_stat, tin, sss_id, philhealth, pagibig, prc_num, cse_num )
                    VALUES( '$RequestID', '$PositionID', '$desired_salary', '$fname', '$mname', '$lname', '$ename', '$sex', '$st_addr', '$brgy_addr', '$city_addr', '$perm_addr', '$pds_tel_no', '$pds_cp_no', '$email', '$bdate', '$bplace', '$civil_stat', '$tin', '$sss_id', '$philhealth', '$pagibig', '$prc_num', '$cse_num' )";
            $sql.'<br />';
            if (query($sql)) {
                $aid = mysqli_insert_id($connection); 
                
                $sql = "INSERT INTO applications(RequestID, aaid, adtime)
                        VALUES('$RequestID', '$aid', NOW())";
                query($sql); 
                
                if ($elem_school != '') {
                    $sql = "INSERT INTO applicants_schools( aid, slevel, school, degree, grad_yr )
                            VALUES( '$aid', '1', '$elem_school', 'Elementary', '$elem_grad' )";
                    query($sql); 
                }
                
                if ($hs_school != '') {
                    $sql = "INSERT INTO applicants_schools( aid, slevel, school, degree, grad_yr )
                            VALUES( '$aid', '2', '$hs_school', 'High School', '$hs_grad' )";
                    query($sql); 
                }
                
                if ($voc_school != '') {
                    $sql = "INSERT INTO applicants_schools( aid, slevel, school, degree, grad_yr )
                            VALUES( '$aid', '3', '$voc_school', 'Vocational', '$voc_grad' )";
                    query($sql); 
                }
                
                if ($coll_school != '') {
                    $sql = "INSERT INTO applicants_schools( aid, slevel, school, degree, grad_yr )
                            VALUES( '$aid', '4', '$coll_school', '$coll_degree', '$coll_grad' )";
                    query($sql); 
                }
                
                $sql = "INSERT INTO applicants_families( 
                            aid, s_lname, s_fname, s_mname, s_ename, s_bdate, s_bplace, s_occupation, s_employer, s_employer_addr, 
                            s_employer_num, f_lname, f_fname, f_mname, f_ename, m_lname, m_fname, m_mname, m_ename
                        )
                        VALUES( 
                            '$aid', '$s_lname', '$s_fname', '$s_mname', '$s_ename', '$s_bdate', '$s_bplace', '$s_occupation', '$s_employer', '$s_employer_addr', 
                            '$s_employer_num', '$f_lname', '$f_fname', '$f_mname', '$f_ename', '$m_lname', '$m_fname', '$m_mname', '$m_ename'
                        )";
                //echo $sql.'<br />'; 
                query($sql); 

                // attachment 
                if ($_FILES['myfile']['name'] != '') {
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
                            $sql = "SELECT MAX(aid) FROM applicants_attachments"; 
                            $res = query($sql); $row = fetch_array($res);
                            $attid = $row[0] + 1; $attid = md5($attid);
                            
                            // upload
                            $uploadfile = '../' . $DirectoryName . '/applicants/' . $attid .  '.' . $ext;
                            $final_name = $attid . $ext;
                            if (move_uploaded_file($_FILES['myfile']['tmp_name'], $uploadfile)) {
                                $sql = "INSERT INTO applicants_attachments( appID, efile ) VALUES( '$aid', '$final_name' )";
                                query($sql); 
                            }
                        } else {
                            echo 'File too large!<br />';
                        }
                    } else {
                        echo 'Invalid file type!<br />';
                    }
                }

                header("Location: ../".$DirectoryName."/public.php?feature=ViewApplicant&aid=".$aid."&SubmitApplication=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not add applicant because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        }
    } else {
        $serialized_message = serialize($message);
        // redirect the user to index page
        header("location: ../".$DirectoryName."/public.php?feature=ApplyForJob&RequestID=".$RequestID."serialized_message=".$serialized_message);
        exit();
    }

}
