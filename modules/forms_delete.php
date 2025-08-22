<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include("../".$_SESSION['DirectoryName']."/db.php");
include("capstone-db.php");
include("fxns.php");

if (isset($_SESSION['UserID'])) {

    if (isset ($_POST['SubmitDeleteCategory'])) {

        $cid = clean_input($_POST['cid']);

        // check if there are existing assets under this category
        $sql = "SELECT aid FROM assets WHERE cid = '$cid'";
        $ares = query($sql); $anum = num_rows($ares); 

        if ( $anum > 0 ) {

            // do not allow
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete asset category because: </strong><br />
                <b>There are records connected with this asset category</b><br />
            </div>
            <?PHP

        } else {

            // delete from categories
            $sql = "DELETE FROM categories WHERE cid = '$cid'";
            if (query($sql)) {

                // log the activity
                log_user(3, 'categories', $cid);

                // redirect
                header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseCategories&DeleteCategory=1");
                exit();

            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete asset category because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }

        }

    }

    if (isset ($_POST['SubmitDeleteAsset'])) {

        $aid = clean_input($_POST['aid']);

        // check if aid is given
        if ($aid != '' && $aid != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of company assets."; }
        
        // If data pass all tests, proceed
        if ( $a ) {

            // delete from assets
            $sql = "DELETE FROM assets WHERE aid = '$aid'";
            if (query($sql)) {

                // log the activity
                log_user(3, 'assets', $aid);

                // redirect
                header("Location: ../".$_SESSION['DirectoryName']."/assets.php?feature=BrowseAssets&DeleteAsset=1");
                exit();

            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete company asset because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }

        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/assets.php?feature=DeleteAsset&serialized_message=".$serialized_message."&aid=".$aid);
            exit();
        }

    }

    if (isset ($_POST['SubmitDeleteAdjustment'])) {

        $PAID = clean_input($_POST['PAID']);

        // check if PAID is given
        if ($PAID != '' && $PAID != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of payroll adjustments."; }
        
        // If data pass all tests, proceed
        if ( $a ) {

            // delete from assets
            $sql = "DELETE FROM payrolls_adjustments WHERE PAID = '$PAID'";
            if (query($sql)) {

                // log the activity
                log_user(3, 'payrolls_adjustments', $PAID);

                // redirect
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseAdjustments&DeleteAdjustment=1");
                exit();

            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete payroll adjustment because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }

        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=DeleteAdjustment&serialized_message=".$serialized_message."&PAID=".$PAID);
            exit();
        }

    }

    if (isset ($_POST['SubmitDeleteAction'])) {

        $did = clean_input($_POST['did']);

        // check if did is given
        if ($did != '' && $did != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of employee-disciplinary actions."; }
        
        // If data pass all tests, proceed
        if ( $a ) {

            // delete from employees_disciplinaries
            $sql = "DELETE FROM employees_disciplinaries WHERE did = '$did'";
            if (query($sql)) {

                // log the activity
                log_user(3, 'employees_disciplinaries', $did);

                // redirect
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=BrowseActions&DeleteAction=1");
                exit();

            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete employee-disciplinary action because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }

        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=DeleteAction&serialized_message=".$serialized_message."&did=".$did);
            exit();
        }

    }

    if (isset ($_POST['SubmitDeleteSeparation'])) {

        $sid = clean_input($_POST['sid']);

        // check if sid is given
        if ($sid != '' && $sid != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of employee-separations."; }
        
        // If data pass all tests, proceed
        if ( $a ) {

            // delete from departments
            $sql = "DELETE FROM employees_separations WHERE sid = '$sid'";
            if (query($sql)) {

                // log the activity
                log_user(3, 'employees_separations', $sid);

                // redirect
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=BrowseSeparations&DeleteSeparation=1");
                exit();

            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete employee-separation because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }

        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=DeleteSeparation&serialized_message=".$serialized_message."&sid=".$sid);
            exit();
        }

    }

    if (isset ($_POST['SubmitDeleteDepartment'])) {

        $DepartmentID = clean_input($_POST['DepartmentID']);

        // check if there are no existing employees and requisitions under this department
        $sql = "SELECT EmployeeID FROM employees WHERE DepartmentID = '$DepartmentID'";
        $eres = query($sql); $enum = num_rows($eres); 

        if ( $enum > 0 ) {

            // do not allow
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete department because: </strong><br />
                <b>There are records connected with this department</b><br />
            </div>
            <?PHP

        } else {

            // delete from departments
            $sql = "DELETE FROM departments WHERE DepartmentID = '$DepartmentID'";
            if (query($sql)) {

                // log the activity
                log_user(3, 'departments', $DepartmentID);

                // redirect
                header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseDepartments&DeleteDepartment=1");
                exit();

            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete department because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }

        }

    }

    if (isset ($_POST['SubmitDeletePosition'])) {

        $PositionID = clean_input($_POST['PositionID']);

        // check if there are no existing employees and requisitions under this department
        $sql = "SELECT EmployeeID FROM employees WHERE PositionID = '$PositionID'";
        $eres = query($sql); $enum = num_rows($eres); 

        if ( $enum > 0 ) {
            
            // do not allow
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete position because: </strong><br />
                <b>There are records connected with this position</b><br />
            </div>
            <?PHP

        } else {

            // delete from position
            $sql = "DELETE FROM positions WHERE PositionID = '$PositionID'";
            if (query($sql)) {

                // log the activity
                log_user(3, 'positions', $PositionID);

                // redirect
                header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowsePositions&DeletePosition=1");
                exit();

            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete position because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }

        }

    }

    if (isset ($_POST['SubmitDeleteCycle'])) {

        $CycleID = clean_input($_POST['CycleID']);

        // check if there are no existing payroll cycles and employees' output with this cycle
        $sql = "SELECT pid FROM payrolls WHERE CycleID = '$CycleID'";
        $pres = query($sql); $pnum = num_rows($pres); 

        $sql = "SELECT oid FROM outputs WHERE CycleID = '$CycleID'";
        $ores = query($sql); $onum = num_rows($ores); 

        if ( $pnum > 0 || $onum > 0 ) {

            // do not allow
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete payroll cycle because: </strong><br />
                <b>There are records connected with this payroll cycle</b><br />
            </div>
            <?PHP

        } else {

            // delete from payroll cycles
            $sql = "DELETE FROM payrolls_cycles WHERE CycleID = '$CycleID'";
            if (query($sql)) {

                // log the activity
                log_user(3, 'payrolls_cycles', $CycleID);

                // redirect
                header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseCycles&DeleteCycle=1");
                exit();

            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete payroll cycle because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }

        }

    }

    if (isset ($_POST['SubmitDeleteEmployeePhoto'])) {

        $EmployeeID = clean_input($_POST['EmployeeID']);

        // check if EmployeeID is given
        if ($EmployeeID != '' && $EmployeeID != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of employees."; }
        
        // If data pass all tests, proceed
        if ( $a ) {
            // get the name of the picture of this employee
            $sql = "SELECT Picture FROM employees WHERE EmployeeID = '$EmployeeID'";
            $res = query($sql); $row = fetch_array($res); $Picture = $row[0]; 

            $uploadPicture = '../' . $_SESSION['DirectoryName'] . '/employees/' . $Picture;

			if (unlink($uploadPicture)) {
                // delete the structure
                $sql = "UPDATE employees 
                        SET Picture = '', UserID = '$_SESSION[UserID]', UserDTime = NOW() 
                        WHERE EmployeeID = '$EmployeeID' LIMIT 1";
                if (query($sql)) {
                    // log the activity
                    log_user(2, 'employees', $EmployeeID);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&DeleteEmployeePhoto=1&EmployeeID=".$EmployeeID);
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not delete employee photo because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete employee image! </strong>
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("location: ../".$_SESSION['DirectoryName']."/hris.php?feature=DeleteEmployeePhoto&serialized_message=".$serialized_message."&EmployeeID=".$EmployeeID);
            exit();
        }
    }

    if (isset ($_POST['SubmitDeletePayroll'])) {

        $pid = clean_input($_POST['pid']);

        // check if pid is given
        if ($pid != 0 && $pid != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of payrolls."; }

        // If data pass all tests, proceed
        if ( $a ) {  
            // delete the payroll
            $sql = "DELETE FROM payrolls WHERE pid = '$pid' LIMIT 1";
            if (query($sql)) {

                // delete the payroll entries
                $sql = "DELETE FROM payrolls_details WHERE pid = '$pid'";
                query($sql); 

                // log the activity
                log_user(3, 'payrolls', $pid);
                
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowsePayrolls&DeletePayroll=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete payroll because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=DeletePayroll&serialized_message=".$serialized_message."&pid=".$pid);
            exit();
        }

    }

    if (isset ($_POST['SubmitDeleteWorkHours'])) {

        $WorkSchedID = clean_input($_POST['WorkSchedID']);

        $sql = "SELECT EmployeeID FROM employees WHERE WorkSchedID = '$WorkSchedID'";
        $eres = query($sql); $enum = num_rows($eres); 

        if ( $enum > 0 ) {

            // do not allow
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete work hours / shift because: </strong><br />
                <b>There are records connected with this work hours / shift</b><br />
            </div>
            <?PHP

        } else {

            // delete the structure
            $sql = "DELETE FROM work_hours WHERE WorkSchedID = '$WorkSchedID' LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(3, 'work_hours', $WorkSchedID);
                
                header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseWorkHours&DeleteWorkHours=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete work hours / shift because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }

        }

    }

    if (isset ($_POST['SubmitDeleteUserPicture'])) {

        $UserID = clean_input($_POST['UserID']);

        // check if UserID is given
        if ($UserID != 0 && $UserID != '') { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of active system-users."; }

        // If data pass all tests, proceed
        if ( $a ) {  

            // get the picture of the user
            $sql = "SELECT UserPicture FROM users WHERE UserID = '$UserID'";
            $ures = query($sql); $urow = fetch_array($ures); 

            $UserPicture = '../' . $_SESSION['DirectoryName'] . '/users/' . $urow[0];

			if (unlink($UserPicture)) {
				$sql = "UPDATE users 
						SET UserPicture = NULL
						WHERE UserID = '$UserID'
						LIMIT 1";
				if (query($sql)) {
					// log the activity
					log_user(3, 'users_pictures', $UserID);
					
                    header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseUsers");
                    exit();
				} else {
					?>
					<div class="error">Could not delete image from database because: <b><?PHP echo mysqli_error($connection) ?></b>.
						<br />The query was <?PHP echo $sql ?>.</div><br />
					<?PHP
				}
			} else {
				?>
				<div class="error"><b>Could not delete image file</b>.<br />
				<?PHP
			}


        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=DeleteUserPicture&serialized_message=".$serialized_message);
            exit();
        }

    }

    if (isset ($_POST['SubmitDeleteAccessDetails'])) {
        
        $afID = clean_input($_POST['afID']);
        
        // check if afID is given
        if ($afID != "" && $afID != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of access-features."; }
        
        // If data pass all tests, proceed
        if ( $a ) {

            $sql = "DELETE FROM accesses_features WHERE afID = '$afID' LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(3, 'accesses_features', $afID);
                
                header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseUsers&tab=4");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete access-feature because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=DeleteAccessDetails&afID=".$afID."&serialized_message=".$serialized_message);
            exit();
        }

    }

    if (isset ($_POST['SubmitDeleteUserAccess'])) {

        $uaID = clean_input($_POST['uaID']);
        
        // check if uaID is given
        if ($uaID != "" && $uaID != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of users-accesses."; }
        
        // If data pass all tests, proceed
        if ( $a ) {

            $sql = "DELETE FROM users_accesses WHERE uaID = '$uaID' LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(3, 'users_accesses', $uaID);
                
                header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseUsers&tab=3");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete users-access because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
            
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=DeleteUserAccess&uaID=".$uaID."&serialized_message=".$serialized_message);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitDeleteEmployee'])) {

        $EmployeeID = clean_input($_POST['EmployeeID']);

        // check if there are no existing records for this employee - payroll, output, org_structure, leave applications, overtime
        $sql = "SELECT did FROM payrolls_details WHERE EmployeeID = '$EmployeeID'";
        $pres = query($sql); $pnum = num_rows($pres); 

        $sql = "SELECT oid FROM outputs WHERE EmployeeID = '$EmployeeID'";
        $ores = query($sql); $onum = num_rows($ores); 

        $sql = "SELECT elid FROM employees_leaves WHERE EmployeeID = '$EmployeeID'";
        $lres = query($sql); $lnum = num_rows($lres); 

        if ( $pnum > 0 || $onum > 0 || $lnum > 0 ) {

            // do not allow
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete employee because: </strong><br />
                <b>There are records connected with this employee</b><br />
            </div>
            <?PHP

        } else {

            // delete from employees
            $sql = "DELETE FROM employees WHERE EmployeeID = '$EmployeeID'";
            if (query($sql)) {

                // log the activity
                log_user(3, 'employees', $EmployeeID);

                // redirect
                header("Location: ../".$_SESSION['DirectoryName']."/settings.php?feature=BrowseEmployees&DeleteEmployee=1");
                exit();

            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete employee because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }

        }

    }

    if (isset ($_POST['SubmitDeleteDependent'])) {

        $did = clean_input($_POST['did']);
        
        // check if did is given
        if ($did != "" && $did != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of dependents."; }
        
        // If data pass all tests, proceed
        if ( $a ) {
            // get the EmployeeID
            $sql = "SELECT EmployeeID FROM employees_dependents WHERE did = '$did'";
            $res = query($sql); $row = fetch_array($res); $EmployeeID = $row[0]; 

            $sql = "DELETE FROM employees_dependents WHERE did = '$did' LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(3, 'employees_dependents', $EmployeeID);
                
                header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&DeleteDependent=1");
                exit();
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete dependent because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
            
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=DeleteDependent&serialized_message=".$serialized_message."&did=".$did);
            exit();
        }
        
    }

    if (isset ($_POST['SubmitDeleteEducation'])) {

        $sid = clean_input($_POST['sid']);
        
        // get the cid of cbid 
        $sql = "SELECT EmployeeID FROM employees_schools WHERE sid = '$sid'";
        $cres = query($sql); 
        $crow = fetch_array($cres); 
        $EmployeeID = $crow[0]; 
        
        $sql = "DELETE FROM employees_schools
                WHERE sid = '$sid'
                LIMIT 1";
        if (query($sql)) {
            // log the activity
            log_user(3, 'employees_schools', $EmployeeID);
            
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&DeleteEducation=1");
            exit();
        } else {
            ?>
            <div class="error">Could not delete employee-education information because: <b><?PHP echo mysqli_error($connection) ?></b>.
                <br />The query was <?PHP echo $sql ?>.</div><br />
            <?PHP
        }

    }

    if (isset ($_POST['SubmitDeleteWorkExperience'])) {

        $eeid = clean_input($_POST['eeid']);
        
        // get the cid of cbid 
        $sql = "SELECT EmployeeID FROM employees_experiences WHERE eeid = '$eeid'";
        $cres = query($sql); 
        $crow = fetch_array($cres); 
        $EmployeeID = $crow[0]; 
        
        $sql = "DELETE FROM employees_experiences
                WHERE eeid = '$eeid'
                LIMIT 1";
        if (query($sql)) {
            // log the activity
            log_user(3, 'employees_experiences', $eeid);
            
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&DeleteWorkExperience=1");
            exit();
        } else {
            ?>
            <div class="error">Could not delete employee-experience because: <b><?PHP echo mysqli_error($connection) ?></b>.
                <br />The query was <?PHP echo $sql ?>.</div><br />
            <?PHP
        }

    }

    if (isset ($_POST['SubmitDeleteTraining'])) {

        $tid = clean_input($_POST['tid']);
        
        // get the cid of cbid 
        $sql = "SELECT EmployeeID FROM employees_trainings WHERE tid = '$tid'";
        $cres = query($sql); 
        $crow = fetch_array($cres); 
        $EmployeeID = $crow[0]; 
        
        $sql = "DELETE FROM employees_trainings
                WHERE tid = '$tid'
                LIMIT 1";
        if (query($sql)) {
            // log the activity
            log_user(3, 'employees_trainings', $EmployeeID);
            
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&DeleteTraining=1");
            exit();
        } else {
            ?>
            <div class="error">Could not delete employee's training because: <b><?PHP echo mysqli_error($connection) ?></b>.
                <br />The query was <?PHP echo $sql ?>.</div><br />
            <?PHP
        }

    }

    if (isset ($_POST['SubmitDeleteRestDay'])) {

        $EmployeeID = clean_input($_POST['EmployeeID']);
        $ryear = clean_input($_POST['ryear']);
        $rmonth = clean_input($_POST['rmonth']);

        $sql = "DELETE FROM employees_restdays
                WHERE EmployeeID = '$EmployeeID' AND ryear = '$ryear' AND rmonth = '$rmonth'";
        if (query($sql)) {
            // log the activity
            log_user(3, 'employees_restdays', $EmployeeID);
            
            // redirect
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&EmployeeID=".$EmployeeID."&DeleteRestDay=1");
            exit();
        } else {
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete employee-rest day because: </strong><br />
                <b><?php echo mysqli_error($connection) ?></b><br />
                The query was <?php echo $sql ?>.<br />
            </div>
            <?PHP
        }

    }

    if (isset ($_POST['SubmitDelete201Attachment'])) {

        $aid = clean_input($_POST['aid']);

        // check if aid is given
        if ($aid != '' && $aid != 0) { $a = TRUE; } 
        else { $a = FALSE; $message[] = "Please select from the list of attachments."; }
        
        // If data pass all tests, proceed
        if ( $a ) {
            // get the employeeid of attachment
            $sql = "SELECT EmployeeID FROM employees_attachments WHERE aid = '$aid'";
            $eres = query($sql); $erow = fetch_array($eres); $EmployeeID = $erow[0];

            // get the file name of attachment
            $sql = "SELECT efile from attachments_files WHERE aid = '$aid'";
            $ares = query($sql); $arow = fetch_array($ares); $filename = $arow[0]; 

            $uploadFile = '../' . $_SESSION['DirectoryName'] . '/attachments/' . $filename;

			if (unlink($uploadFile)) {
                // delete from table employees_attachments
                $sql = "DELETE FROM employees_attachments WHERE aid = '$aid' LIMIT 1";
                if (query($sql)) {
                    // delete from table attachments_files
                    $sql = "DELETE FROM attachments_files WHERE aid = '$aid'";
                    query($sql); 

                    // log the activity
                    log_user(3, 'employees_attachments', $aid);
                    
                    header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=ViewEmployee&Delete201Attachment=1&EmployeeID=".$EmployeeID);
                    exit();
                } else {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <strong>Could not delete 201 attachment because: </strong><br />
                        <b><?php echo mysqli_error($connection) ?></b><br />
                        The query was <?php echo $sql ?>.<br />
                    </div>
                    <?PHP
                }
            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete employee image! </strong>
                </div>
                <?PHP
            }
        } else {
            $serialized_message = serialize($message);
            // redirect the user to index page
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=Delete201Attachment&serialized_message=".$serialized_message."&aid=".$aid);
            exit();
        }
    }

    if (isset ($_POST['SubmitDeletePromotion'])) {

        $epid = clean_input($_POST['epid']);
        
        // get the epid of employees_promotions
        $sql = "SELECT EmployeeID FROM employees_promotions WHERE epid = '$epid'";
        $cres = query($sql); 
        $crow = fetch_array($cres); 
        $EmployeeID = $crow[0]; 
        
        $sql = "DELETE FROM employees_promotions
                WHERE epid = '$epid'
                LIMIT 1";
        if (query($sql)) {
            // log the activity
            log_user(3, 'employees_promotions', $EmployeeID);
            
            header("Location: ../".$_SESSION['DirectoryName']."/hris.php?feature=BrowsePromotions&DeletePromotion=1");
            exit();
        } else {
            ?>
            <div class="error">Could not delete promotion because: <b><?PHP echo mysqli_error($connection) ?></b>.
                <br />The query was <?PHP echo $sql ?>.</div><br />
            <?PHP
        }

    }

    if (isset ($_POST['SubmitDeleteAttendance'])) {

        $aid = clean_input($_POST['aid']);
        
        // get the date of the attendance
        $sql = "SELECT EmployeeID, adate FROM attendance WHERE aid = '$aid'";
        $ares = query($sql); $arow = fetch_array($ares); 
        $EmployeeID = $arow[0]; $adate = $arow[1]; 
        
        $sql = "DELETE FROM attendance
                WHERE aid = '$aid'
                LIMIT 1";
        if (query($sql)) {

            // summarize attendance of old date
            SummarizeAttendance($EmployeeID, $adate); 

            // log the activity
            log_user(3, 'attendance', $aid);
            
            // redirect
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseAttendance&DeleteAttendance=1");
            exit();
        } else {
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete employee-attendance because: </strong><br />
                <b><?php echo mysqli_error($connection) ?></b><br />
                The query was <?php echo $sql ?>.<br />
            </div>
            <?PHP
        }

    }

    if (isset ($_POST['SubmitDeleteOutput'])) {

        $oid = clean_input($_POST['oid']);

        // delete from outputs_details
        $sql = "DELETE FROM outputs_details WHERE oid = '$oid'";
        if (query($sql)) {
            // delete from outputs 
            $sql = "DELETE FROM outputs WHERE oid = '$oid' LIMIT 1";
            if (query($sql)) {
                // log the activity
                log_user(3, 'outputs', $oid);

                // redirect
                header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseOutputs&DeleteOutput=1");
                exit();

            } else {
                ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <strong>Could not delete employee output because: </strong><br />
                    <b><?php echo mysqli_error($connection) ?></b><br />
                    The query was <?php echo $sql ?>.<br />
                </div>
                <?PHP
            }
        } else {
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete employee output entries because: </strong><br />
                <b><?php echo mysqli_error($connection) ?></b><br />
                The query was <?php echo $sql ?>.<br />
            </div>
            <?PHP
        }

    }

    if (isset ($_POST['SubmitDeleteOutputEntry'])) {

        $odid = clean_input($_POST['odid']);

        // get oid from outputs_details
        $sql = "SELECT oid FROM outputs_details WHERE odid = '$odid'";
        $ores = query($sql); $orow = fetch_array($ores); $oid = $orow[0]; 

        // delete from outputs_details
        $sql = "DELETE FROM outputs_details WHERE odid = '$odid' LIMIT 1";
        if (query($sql)) {
            // get the sum of points
            $sql = "SELECT SUM(target_points), SUM(actual_points) FROM outputs_details WHERE oid = '$oid'";
            $sres = query($sql); $srow = fetch_array($sres); 
            $target_points = $srow[0]; $actual_points = $srow[1]; 
            // update the output
            $sql = "UPDATE outputs SET target_points = '$target_points', actual_points = '$actual_points' WHERE oid = '$oid' LIMIT 1";
            query($sql); 

            // log the activity
            log_user(3, 'outputs_details', $odid);
            
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewOutput&oid=".$oid."&DeleteOutputEntry=1");
            exit();

            // update output
        } else {
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not remove employee-output entry because: </strong><br />
                <b><?php echo mysqli_error($connection) ?></b><br />
                The query was <?php echo $sql ?>.<br />
            </div>
            <?PHP
          
        }
			
    }

    if (isset ($_POST['SubmitDeleteOvertime'])) {

        $eoid = clean_input($_POST['eoid']);

        // get the old date of the overtime
        $sql = "SELECT odate FROM employees_overtime WHERE eoid = '$eoid'";
        $ores = query($sql); $orow = fetch_array($ores); $old_date = $orow[0]; 
        free_result($ores); 

        $sql = "DELETE FROM employees_overtime
                WHERE eoid = '$eoid'
                LIMIT 1";
        if (query($sql)) {

            // summarize overtime of old date
            SummarizeOvertime($EmployeeID, $old_date); 

            // log the activity
            log_user(3, 'employees_overtime', $eoid);
            
            // redirect
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseOvertime&DeleteOvertime=1");
            exit();
        } else {
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete employee-overtime because: </strong><br />
                <b><?php echo mysqli_error($connection) ?></b><br />
                The query was <?php echo $sql ?>.<br />
            </div>
            <?PHP
        }

    }

    if (isset ($_POST['SubmitDeleteLeaveCredits'])) {

        $lcid = clean_input($_POST['lcid']);
            
        $sql = "DELETE FROM leave_credits
                WHERE lcid = '$lcid'
                LIMIT 1";
        if (query($sql)) {
            // log the activity
            log_user(3, 'leave_credits', $lcid);
            
            // redirect
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseLeaveCredits&DeleteLeaveCredits=1");
            exit();
        } else {
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete employee-loan because: </strong><br />
                <b><?php echo mysqli_error($connection) ?></b><br />
                The query was <?php echo $sql ?>.<br />
            </div>
            <?PHP
        }
        
    }

    if (isset ($_POST['SubmitDeleteLeaveApplication'])) {

        $elid = clean_input($_POST['elid']);
			
        // get the details of the leave
        $sql = "SELECT l.EmployeeID, l.ldate, l.stats, e.UnitID
                FROM employees_leaves l INNER JOIN employees e ON l.EmployeeID = e.EmployeeID
                WHERE l.elid = '$elid'";
        $res = query($sql); 
        $row = fetch_array($res); 
        
        $EmployeeID = $row[0]; $ldate = $row[1]; $stats = $row[2]; $UnitID = $row[3]; 
        
        $sql = "DELETE FROM employees_leaves
                WHERE elid = '$elid'
                LIMIT 1";
        if (query($sql)) {
            // log the activity
            log_user(3, 'employees_leaves', $elid);
            
            if ($stats == 1) { // if status is approved, then there is an attendance to delete
                // check if an attendance already exists
                $sql = "SELECT aid FROM attendance 
                        WHERE EmployeeID = '$EmployeeID' AND TO_DAYS(adate) = TO_DAYS('$ldate')";
                $rres = query($sql); $rnum = num_rows($rres); 
                
                if ($rnum > 0) {
                    $rrow = fetch_array($rres); 
                    $aid = $rrow[0]; 

                    $sql = "DELETE FROM attendance WHERE aid = '$aid'";
                    query($sql); 

                }
            }
            
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseLeaveApplications&UnitID=".$UnitID."&DeleteLeaveApplication=1");
            exit();
        } else {
            ?>
            <div class="error">Could not delete leave application because: <b><?PHP echo mysqli_error($connection) ?></b>.
                <br />The query was <?PHP echo $sql ?>.</div><br />
            <?PHP
        }

    }

    if (isset ($_POST['SubmitDeleteLoan'])) {

        $lid = clean_input($_POST['lid']);

        // get the UnitID
        $sql = "SELECT agency FROM employees_loans WHERE lid = '$lid'";
        $res = query($sql); $row = fetch_array($res); 
        $agency = $row[0]; 

        $sql = "DELETE FROM employees_loans
                WHERE lid = '$lid'
                LIMIT 1";
        if (query($sql)) {
            // log the activity
            log_user(3, 'employees_loans', $lid);
            
            // redirect
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseLoans&DeleteLoan=1&tab=".$agency);
            exit();
        } else {
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete employee-loan because: </strong><br />
                <b><?php echo mysqli_error($connection) ?></b><br />
                The query was <?php echo $sql ?>.<br />
            </div>
            <?PHP
        }

    }

    if (isset ($_POST['SubmitDeleteBenefit'])) {

        $eaid = clean_input($_POST['eaid']);

        // get the UnitID
        $sql = "SELECT e.UnitID 
                FROM employees_benefits eb INNER JOIN employees e ON eb.EmployeeID = e.EmployeeID
                WHERE eb.eaid = '$eaid'";
        $res =query($sql); $row = fetch_array($res); 
        $UnitID = $row[0]; 

        $sql = "DELETE FROM employees_benefits
                WHERE eaid = '$eaid'
                LIMIT 1";
        if (query($sql)) {
            // log the activity
            log_user(3, 'employees_benefits', $eaid);
            
            // redirect
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseBenefits&UnitID=".$UnitID."&DeleteBenefit=1");
            exit();
        } else {
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete employee-loan because: </strong><br />
                <b><?php echo mysqli_error($connection) ?></b><br />
                The query was <?php echo $sql ?>.<br />
            </div>
            <?PHP
        }

    }

    if (isset ($_POST['SubmitDeleteDisbursementEntry'])) {

        $did = clean_input($_POST['did']);
        $ddid = clean_input($_POST['ddid']);

        $sql = "DELETE FROM disbursements_details
                WHERE ddid = '$ddid'
                LIMIT 1";
        if (query($sql)) {
            // log the activity
            log_user(3, 'disbursements_details', $ddid);
            
            // update the value of the disbursement 
            $sql = "SELECT SUM(amount) FROM disbursements_details WHERE did = '$did'";
            $dres = query($sql); $drow = fetch_array($dres); 
            
            $sql = "UPDATE employees_disbursements SET total = '$drow[0]' WHERE did = '$did' LIMIT 1";
            query($sql); 
            
            // redirect
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=ViewDisbursement&did=".$did."&DeleteDisbursementEntry=1");
            exit();
        } else {
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete disbursement entry because: </strong><br />
                <b><?php echo mysqli_error($connection) ?></b><br />
                The query was <?php echo $sql ?>.<br />
            </div>
            <?PHP
        }

    }

    if (isset ($_POST['SubmitDeleteDisbursement'])) {

        $did = clean_input($_POST['did']);

        // get the UnitID from employees_disbursements
        $sql = "SELECT e.UnitID
                FROM employees_disbursements d INNER JOIN employees e ON d.EmployeeID = e.EmployeeID 
                WHERE d.did = '$did'";
        $ures = query($sql); $urow = fetch_array($ures); $UnitID = $urow[0]; 

        $sql = "DELETE FROM employees_disbursements
                WHERE did = '$did'
                LIMIT 1";
        if (query($sql)) {
            // log the activity
            log_user(3, 'employees_disbursements', $did);
            
            // delete 
            $sql = "DELETE FROM disbursements_details WHERE did = '$did'";
            query($sql); 
            
            // redirect
            header("Location: ../".$_SESSION['DirectoryName']."/payrolls.php?feature=BrowseDisbursements&UnitID=".$UnitID."&DeleteDisbursement=1");
            exit();
        } else {
            ?>
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <strong>Could not delete disbursement entry because: </strong><br />
                <b><?php echo mysqli_error($connection) ?></b><br />
                The query was <?php echo $sql ?>.<br />
            </div>
            <?PHP
        }

    }

} else {
	header('Location: login.php');	
}
