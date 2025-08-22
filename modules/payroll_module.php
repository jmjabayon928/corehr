<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include("../".$_SESSION['DirectoryName']."/db.php");
include("capstone-db.php");
include("fxns.php");

function BrowseAttendance() {

    if (isset($_GET['tab'])) {
        $tab = $_GET['tab'];
    } else $tab = 1; 

    if (isset ($_GET['gmonth'])) {
        $gmonth = $_GET['gmonth']; 
    } else {
        $sql = "SELECT MONTH(CURDATE())";
        $res = query($sql); 
        $row = fetch_array($res); 
        $gmonth = $row[0]; 
    }
    if (strlen($gmonth) == 1) $gmonth = '0'.$gmonth;
    
    if (isset ($_GET['gyear'])) {
        $gyear = $_GET['gyear']; 
    } else {
        $sql = "SELECT YEAR(CURDATE())";
        $res = query($sql); 
        $row = fetch_array($res); 
        $gyear = $row[0]; 
    }
    
    // get the current year
    $sql = "SELECT YEAR(CURDATE())";
    $res = query($sql); 
    $row = fetch_array($res); 
    $cyear = $row[0]; 
    
    // get the first and last day of the month in integer
    $sql = "SELECT TO_DAYS('".$gyear."-".$gmonth."-01'), TO_DAYS(LAST_DAY('".$gyear."-".$gmonth."-01'))";
    $ires = query($sql); 
    $irow = fetch_array($ires); 
    
    $int_start = $irow[0];
    $int_end = $irow[1];

    ?>
    <div class="row">
        <div class="col-12">
            <?php
            if (isset ($_GET['DeleteAttendance']) && $_GET['DeleteAttendance'] == 1) {
                $message = 'Employee-attendance deleted from the system.'; 
                success_message($message); 
            }
            ?>
        </div>
        <div class="col-md-6">
            <select class="selectpicker" data-style="btn btn-info btn-round" title="Year" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                <option>Select</option>
                <?php
                for ($i=$cyear; $i>=2019; $i--) {
                    if ($gyear == $i) {
                        ?><option value="payrolls.php?feature=BrowseAttendance&tab=<?php echo $tab ?>&gyear=<?php echo $i ?>&gmonth=<?php echo $gmonth ?>" Selected><?PHP echo $i ?></option><?PHP
                    } else {
                        ?><option value="payrolls.php?feature=BrowseAttendance&tab=<?php echo $tab ?>&gyear=<?php echo $i ?>&gmonth=<?php echo $gmonth ?>"><?PHP echo $i ?></option><?PHP
                    }
                }
                ?>
            </select>
            &nbsp; &nbsp; 
            <select class="selectpicker" data-style="btn btn-info btn-round" title="Month" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                <option>Select</option>
                <?php
                for ($i=1; $i<13; $i++) {
                    if ($i == 1) { $monthname = 'January';
                    } elseif ($i == 2) { $monthname = 'February';
                    } elseif ($i == 3) { $monthname = 'March';
                    } elseif ($i == 4) { $monthname = 'April';
                    } elseif ($i == 5) { $monthname = 'May';
                    } elseif ($i == 6) { $monthname = 'June';
                    } elseif ($i == 7) { $monthname = 'July';
                    } elseif ($i == 8) { $monthname = 'August';
                    } elseif ($i == 9) { $monthname = 'September';
                    } elseif ($i == 10) { $monthname = 'October';
                    } elseif ($i == 11) { $monthname = 'November';
                    } elseif ($i == 12) { $monthname = 'December'; }

                    if ($gmonth == $i) {
                        ?><option value="payrolls.php?feature=BrowseAttendance&tab=<?php echo $tab ?>&gyear=<?php echo $gyear ?>&gmonth=<?php echo $i ?>" Selected><?PHP echo $monthname ?></option><?PHP
                    } else {
                        ?><option value="payrolls.php?feature=BrowseAttendance&tab=<?php echo $tab ?>&gyear=<?php echo $gyear ?>&gmonth=<?php echo $i ?>"><?PHP echo $monthname ?></option><?PHP
                    }
                }
                ?>
            </select>
        </div>
        <div class="col-md-6">
            <select class="selectpicker" data-style="btn btn-info btn-round" title="Filter By" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                <?php
                if ($tab == 1) {
                    ?>
                    <option value="payrolls.php?feature=BrowseAttendance&gyear=<?php echo $gyear ?>&gmonth=<?php echo $gmonth ?>&tab=1" Selected>Detailed</option>
                    <option value="payrolls.php?feature=BrowseAttendance&gyear=<?php echo $gyear ?>&gmonth=<?php echo $gmonth ?>&tab=2">Summary</option>
                    <?php
                } elseif ($tab == 2) {
                    ?>
                    <option value="payrolls.php?feature=BrowseAttendance&gyear=<?php echo $gyear ?>&gmonth=<?php echo $gmonth ?>&tab=1">Detailed</option>
                    <option value="payrolls.php?feature=BrowseAttendance&gyear=<?php echo $gyear ?>&gmonth=<?php echo $gmonth ?>&tab=2" Selected>Summary</option>
                    <?php
                } elseif ($tab == 3) {
                    ?><option value="3">Particular Date</option><?php
                }
                ?>
            </select>
        </div>
    </div>
    <br />
    <div class="row">
        &nbsp; &nbsp; &nbsp; 
        <button class="btn btn-success btn-round">
            <a class="text-white" href="payrolls.php?feature=AddAttendance"><i class="fa fa-plus"></i> Add Attendance</a>
        </button>
        &nbsp; &nbsp; &nbsp; 
        <button class="btn btn-success btn-round">
            <a class="text-white" href="payrolls.php?feature=AddMassAttendance"><i class="fa fa-plus"></i> Add Mass Attendance</a>
        </button>
    </div>
    <br />

    <?php

    if ($tab == 1) {

        for ($x=$int_start; $x<=$int_end; $x++) {
            $sql = "SELECT DATE_FORMAT(FROM_DAYS('$x'), '%b %e, %Y - %W')"; 
            $fres = query($sql); $frow = fetch_array($fres); 
            
            ?>
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                        <div class="card-icon">
                            <i class="fa fa-calendar" aria-hidden="true"></i>
                        </div>
                        <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>"><?php echo $frow[0] ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="material-datatables">
                            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                <thead>
                                    <tr>
                                        <th rowspan="2" width="10%"></th>
                                        <th rowspan="2" width="16%">Employee</th>
                                        <th colspan="2">AM</th>
                                        <th colspan="2">PM</th>
                                        <th rowspan="2" width="08%">Tardiness</th>
                                        <th rowspan="2" width="08%">Undertime</th>
                                        <th rowspan="2" width="10%">Status</th>
                                        <th rowspan="2" width="16%">Remarks</th>
                                    </tr>
                                    <tr>
                                        <th width="08%">IN</th>
                                        <th width="08%">OUT</th>
                                        <th width="08%">IN</th>
                                        <th width="08%">OUT</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT a.aid, a.EmployeeID, CONCAT(e.LastName,', ',e.FirstName), DATE_FORMAT(a.in1, '%h:%i %p'), 
                                                DATE_FORMAT(a.out1, '%h:%i %p'), DATE_FORMAT(a.in2, '%h:%i %p'), 
                                                DATE_FORMAT(a.out2, '%h:%i %p'), a.tardiness, a.undertime, a.status, a.remarks
                                            FROM attendance a INNER JOIN employees e ON a.EmployeeID = e.EmployeeID
                                            WHERE TO_DAYS(a.adate) = '$x' 
                                            ORDER BY e.LastName, e.FirstName";
                                    $res = query($sql); 
                                    while ($row = fetch_array($res)) {
                                        ?>
                                        <tr>
                                            <td class="td-actions text-center">
                                                <button type="button" rel="tooltip" title="View Attendance" class="btn btn-info btn-link">
                                                    <a class="text-info" href="payrolls.php?feature=ViewAttendance&aid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                                </button>
                                                <button type="button" rel="tooltip" title="Update Attendance" class="btn btn-warning btn-link">
                                                    <a class="text-warning" href="payrolls.php?feature=EditAttendance&aid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                                </button>
                                                <button type="button" rel="tooltip" title="Delete Attendance" class="btn btn-danger btn-link">
                                                    <a class="text-danger" href="payrolls.php?feature=DeleteAttendance&aid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                                </button>
                                            </td>
                                            <td><?PHP echo $row[2] ?></td>
                                                <td class="td-actions text-center"><?PHP echo $row[3] == '12:00 AM' ? '' : $row[3] ?></td>
                                                <td class="td-actions text-center"><?PHP echo $row[4] == '12:00 AM' ? '' : $row[4] ?></td>
                                                <td class="td-actions text-center"><?PHP echo $row[5] == '12:00 AM' ? '' : $row[5] ?></td>
                                                <td class="td-actions text-center"><?PHP echo $row[6] == '12:00 AM' ? '' : $row[6] ?></td>
                                                <td class="td-actions text-center"><?PHP echo $row[7] ?></td>
                                                <td class="td-actions text-center"><?PHP echo $row[8] ?></td>
                                                <td class="td-actions text-center"><?PHP 
                                                    if ($row[9] == 1) { echo 'Present';
                                                    } elseif ($row[9] == 2) { echo 'Half-Day';
                                                    } elseif ($row[9] == 3) { echo 'Unpaid Leave';
                                                    } elseif ($row[9] == 4) { echo 'Vacation Leave';
                                                    } elseif ($row[9] == 5) { echo 'Sick Leave';
                                                    } elseif ($row[9] == 6) { echo 'Service Incentive Leave';
                                                    } elseif ($row[9] == 7) { echo 'Maternity Leave';
                                                    } elseif ($row[9] == 8) { echo 'Paternity Leave';
                                                    } elseif ($row[9] == 9) { echo 'Parental Leave';
                                                    } ?></td>
                                                <td><?PHP echo $row[10] ?></td>
                                        </tr>
                                        <?php
                                    }
                                    free_result($res); 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <br />
            <?php
            free_result($fres); 
        }

    } elseif ($tab == 2) {

        // get the number of days for the selected month
        $sql = "SELECT DAY(LAST_DAY('".$gyear."-".$gmonth."-01'))";
        $dres = query($sql); 
        $drow = fetch_array($dres); 
        $month_days = $drow[0]; 

        $column_width = 90 / $month_days; 

        $sql = "SELECT DepartmentID, DepartmentName, DepartmentCode FROM departments ORDER BY DepartmentName";
        $dres = query($sql); 
        while ($drow = fetch_array($dres)) {
            ?>
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                        <div class="card-icon">
                            <i class="fa fa-calendar" aria-hidden="true"></i>
                        </div>
                        <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>"><?php echo $drow[1] ?> (<?php echo $drow[2] ?>)</h3>
                    </div>
                    <div class="card-body">
                        <div class="material-datatables">
                            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width="10%">Employee</th>
                                        <?php
                                        for ($i=1; $i<=$month_days; $i++) {
                                            ?><th width="<?php echo $column_width ?>%"><?php echo $i ?></th><?php
                                        }
                                        ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT EmployeeID, LastName, FirstName FROM employees WHERE DepartmentID = '$drow[0]'";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?>
                                        <tr>
                                            <td><a href="hris.php?feature=ViewEmployee&EmployeeID=<?php echo $erow[0] ?>"><?php echo ucwords(strtolower($erow[1])) ?>, <?php echo ucwords(strtolower($erow[2])) ?></a></td>
                                            <?php
                                            $sql = "SELECT * FROM attendance2 WHERE EmployeeID = '$erow[0]' AND amonth = '$gmonth' AND ayear = '$gyear'";
                                            $ares = query($sql); 
                                            $anum = num_rows($ares); 

                                            if ($anum > 0) {
                                                while ($arow = fetch_array($ares)) {
                                                    if ($month_days == 28) {
                                                        for ($j=4; $j<=31; $j++) {
                                                            ?>
                                                            <td class="td-actions text-center">
                                                                <?php 
                                                                    if ($arow[$j] == 1.0) {
                                                                        ?><i class='fa fa-star' style='color: #f3da35'></i><?php
                                                                    } elseif ($arow[$j] == 0.5) {
                                                                        ?><i class='fa fa-star-half-full'></i><?php
                                                                    } elseif ($arow[$j] == 0.0) {
                                                                        ?>&nbsp;<?php
                                                                    }
                                                                    //echo $arow[$j] 
                                                                ?>
                                                            </td>
                                                            <?php
                                                        }
                                                    } elseif ($month_days == 29) {
                                                        for ($j=4; $j<=32; $j++) {
                                                            ?>
                                                            <td class="td-actions text-center">
                                                                <?php 
                                                                    if ($arow[$j] == 1.0) {
                                                                        ?><i class='fa fa-star' style='color: #f3da35'></i><?php
                                                                    } elseif ($arow[$j] == 0.5) {
                                                                        ?><i class='fa fa-star-half-full'></i><?php
                                                                    } elseif ($arow[$j] == 0.0) {
                                                                        ?>&nbsp;<?php
                                                                    }
                                                                    //echo $arow[$j] 
                                                                ?>
                                                            </td>
                                                            <?php
                                                        }
                                                    } elseif ($month_days == 30) {
                                                        for ($j=4; $j<=33; $j++) {
                                                            ?>
                                                            <td class="td-actions text-center">
                                                                <?php 
                                                                    if ($arow[$j] == 1.0) {
                                                                        ?><i class='fa fa-star' style='color: #f3da35'></i><?php
                                                                    } elseif ($arow[$j] == 0.5) {
                                                                        ?><i class='fa fa-star-half-full'></i><?php
                                                                    } elseif ($arow[$j] == 0.0) {
                                                                        ?>&nbsp;<?php
                                                                    }
                                                                    //echo $arow[$j] 
                                                                ?>
                                                            </td>
                                                            <?php
                                                        }
                                                    } elseif ($month_days == 31) {
                                                        for ($j=4; $j<=34; $j++) {
                                                            ?>
                                                            <td class="td-actions text-center">
                                                                <?php 
                                                                    if ($arow[$j] == 1.0) {
                                                                        ?><i class='fa fa-star' style='color: #f3da35'></i><?php
                                                                    } elseif ($arow[$j] == 0.5) {
                                                                        ?><i class='fa fa-star-half-full'></i><?php
                                                                    } elseif ($arow[$j] == 0.0) {
                                                                        ?>&nbsp;<?php
                                                                    }
                                                                    //echo $arow[$j] 
                                                                ?>
                                                            </td>
                                                            <?php
                                                        }
                                                    }
                                                }
                                                free_result($ares); 
                                            } else {
                                                if ($month_days == 28) {
                                                    for ($j=1; $j<=28; $j++) {
                                                        ?><td>&nbsp;</td><?php
                                                    }
                                                } elseif ($month_days == 29) {
                                                    for ($j=1; $j<=29; $j++) {
                                                        ?><td>&nbsp;</td><?php
                                                    }
                                                } elseif ($month_days == 30) {
                                                    for ($j=1; $j<=30; $j++) {
                                                        ?><td>&nbsp;</td><?php
                                                    }
                                                } elseif ($month_days == 31) {
                                                    for ($j=1; $j<=31; $j++) {
                                                        ?><td>&nbsp;</td><?php
                                                    }
                                                }
                                            }
                                            ?>
                                        </tr>
                                        <?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <br />
            <?php
        }
        free_result($dres); 
        /*
        $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName,', ',MiddleName)
                FROM employees
                WHERE EmployeeTypeID NOT IN (5, 7, 10)
                ORDER BY LastName, FirstName";
        $eres = query($sql); 
        while ($erow = fetch_array($eres)) {

            ?>
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                        <div class="card-icon">
                            <i class="fa fa-calendar" aria-hidden="true"></i>
                        </div>
                        <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>"><?php echo $erow[1] ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="material-datatables">
                            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                <thead>
                                    <tr>
                                        <th rowspan="2" width="10%"></th>
                                        <th rowspan="2" width="08%">Date</th>
                                        <th colspan="2">AM</th>
                                        <th colspan="2">PM</th>
                                        <th rowspan="2" width="09%">Tardiness</th>
                                        <th rowspan="2" width="09%">Undertime</th>
                                        <th rowspan="2" width="10%">Status</th>
                                        <th rowspan="2" width="18%">Remarks</th>
                                    </tr>
                                    <tr>
                                        <th width="09%">In</th>
                                        <th width="09%">Out</th>
                                        <th width="09%">In</th>
                                        <th width="09%">Out</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    for ($x=$int_start; $x<=$int_end; $x++) {
                                        $sql = "SELECT DATE_FORMAT(FROM_DAYS('$x'), '%m/%d/%Y')"; 
                                        $fres = query($sql); $frow = fetch_array($fres); 
                                        
                                        $sql = "SELECT aid, DATE_FORMAT(adate, '%m/%d/%y'), 
                                                    DATE_FORMAT(in1, '%h:%i %p'), DATE_FORMAT(out1, '%h:%i %p'), 
                                                    DATE_FORMAT(in2, '%h:%i %p'), DATE_FORMAT(out2, '%h:%i %p'), 
                                                    tardiness, undertime, status, remarks
                                                FROM attendance 
                                                WHERE TO_DAYS(adate) = '$x' AND EmployeeID = '$erow[0]'";
                                        $ares = query($sql); 
                                        $anum = num_rows($ares); 
                                        
                                        if ($anum > 0) {
                                            $arow = fetch_array($ares); 
                                            ?>
                                            <tr>
                                                <td class="td-actions text-center">
                                                    <button type="button" rel="tooltip" title="View Attendance" class="btn btn-info btn-link">
                                                        <a class="text-info" href="payrolls.php?feature=ViewAttendance&aid=<?php echo $arow[0] ?>"><i class="material-icons">visibility</i></a>
                                                    </button>
                                                    <button type="button" rel="tooltip" title="Update Attendance" class="btn btn-warning btn-link">
                                                        <a class="text-warning" href="payrolls.php?feature=EditAttendance&aid=<?php echo $arow[0] ?>"><i class="material-icons">edit</i></a>
                                                    </button>
                                                    <button type="button" rel="tooltip" title="Delete Attendance" class="btn btn-danger btn-link">
                                                        <a class="text-danger" href="payrolls.php?feature=DeleteAttendance&aid=<?php echo $arow[0] ?>"><i class="material-icons">delete</i></a>
                                                    </button>
                                                </td>
                                                <td class="td-actions text-center"><?php echo $frow[0] ?></td>
                                                <td class="td-actions text-center"><?PHP echo $arow[1] == '12:00 AM' ? '' : $arow[1] ?></td>
                                                <td class="td-actions text-center"><?PHP echo $arow[2] == '12:00 AM' ? '' : $arow[2] ?></td>
                                                <td class="td-actions text-center"><?PHP echo $arow[3] == '12:00 AM' ? '' : $arow[3] ?></td>
                                                <td class="td-actions text-center"><?PHP echo $arow[4] == '12:00 AM' ? '' : $arow[4] ?></td>
                                                <td class="td-actions text-center"><?PHP echo $arow[5] ?></td>
                                                <td class="td-actions text-center"><?PHP echo $arow[6] ?></td>
                                                <td class="td-actions text-center"><?PHP 
                                                    if ($arow[7] == -1) { echo 'Absent';
                                                    } elseif ($arow[7] == 0) { echo 'For Checking';
                                                    } elseif ($arow[7] == 1) { echo 'Present';
                                                    } elseif ($arow[7] == 2) { echo 'Half-Day';
                                                    } elseif ($arow[7] == 3) { echo 'Official Business';
                                                    } elseif ($arow[7] == 4) { echo 'Holiday';
                                                    } elseif ($arow[7] == 5) { echo 'Unpaid Leave';
                                                    } elseif ($arow[7] == 6) { echo 'Vacation Leave';
                                                    } elseif ($arow[7] == 7) { echo 'Sick Leave';
                                                    } elseif ($arow[7] == 8) { echo 'Service Incentive Leave';
                                                    } elseif ($arow[7] == 9) { echo 'Maternity Leave';
                                                    } elseif ($arow[7] == 10) { echo 'Paternity Leave';
                                                    } elseif ($arow[7] == 11) { echo 'Parental Leave';
                                                    } ?></td>
                                                <td><?PHP echo $arow[8] ?></td>
                                            </tr>
                                            <?php
                                        } else {
                                            // check if there are VLs, SLs, FL, SPL, CTO, UML, USPL
                                            ?>
                                            <tr>
                                                <td class="td-actions text-center"></td>
                                                <td class="td-actions text-center"><?php echo $frow[0] ?></td>
                                                <td class="td-actions text-center"></td>
                                                <td class="td-actions text-center"></td>
                                                <td class="td-actions text-center"></td>
                                                <td class="td-actions text-center"></td>
                                                <td class="td-actions text-center"></td>
                                                <td class="td-actions text-center"></td>
                                                <td class="td-actions text-center"></td>
                                                <td class="td-actions text-center"></td>
                                            </tr>
                                            <?php
                                        }
                                        free_result($ares); 
                                        free_result($fres); 
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <br />
            <?php
        }
        */

    } elseif ($tab == 3) {
        $adate = $_GET['adate'];
        $sql = "SELECT DATE_FORMAT('$adate', '%b %e, %Y')";
        $dres = query($sql); $drow = fetch_array($dres); $date = $drow[0];
        free_result($res); 

        if (isset ($_GET['AddAttendance']) && $_GET['AddAttendance'] == 1) {
            $message = 'Employee-attendance added into the system.'; 
            success_message($message); 
        }

        ?>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                    <div class="card-icon">
                        <i class="fa fa-calendar" aria-hidden="true"></i>
                    </div>
                    <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>"><?php echo $date ?></h3>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <thead>
                                <tr>
                                    <th rowspan="2" width="10%"></th>
                                    <th rowspan="2" width="16%">Employee</th>
                                    <th colspan="2">AM</th>
                                    <th colspan="2">PM</th>
                                    <th rowspan="2" width="08%">Tardiness</th>
                                    <th rowspan="2" width="08%">Undertime</th>
                                    <th rowspan="2" width="10%">Status</th>
                                    <th rowspan="2" width="16%">Remarks</th>
                                </tr>
                                <tr>
                                    <th width="08%">IN</th>
                                    <th width="08%">OUT</th>
                                    <th width="08%">IN</th>
                                    <th width="08%">OUT</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT a.aid, a.EmployeeID, CONCAT(e.LastName,', ',e.FirstName), DATE_FORMAT(a.in1, '%h:%i %p'), 
                                            DATE_FORMAT(a.out1, '%h:%i %p'), DATE_FORMAT(a.in2, '%h:%i %p'), 
                                            DATE_FORMAT(a.out2, '%h:%i %p'), a.tardiness, a.undertime, a.status, a.remarks
                                        FROM attendance a INNER JOIN employees e ON a.EmployeeID = e.EmployeeID
                                        WHERE TO_DAYS(a.adate) = TO_DAYS('$adate') 
                                        ORDER BY e.LastName, e.FirstName";
                                $res = query($sql); 
                                while ($row = fetch_array($res)) {
                                    ?>
                                    <tr>
                                        <td class="td-actions text-center">
                                            <button type="button" rel="tooltip" title="View Attendance" class="btn btn-info btn-link">
                                                <a class="text-info" href="payrolls.php?feature=ViewAttendance&aid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                            </button>
                                            <button type="button" rel="tooltip" title="Update Attendance" class="btn btn-warning btn-link">
                                                <a class="text-warning" href="payrolls.php?feature=EditAttendance&aid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                            </button>
                                            <button type="button" rel="tooltip" title="Delete Attendance" class="btn btn-danger btn-link">
                                                <a class="text-danger" href="payrolls.php?feature=DeleteAttendance&aid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                            </button>
                                        </td>
                                        <td><?PHP echo $row[2] ?></td>
                                            <td class="td-actions text-center"><?PHP echo $row[3] == '12:00 AM' ? '' : $row[3] ?></td>
                                            <td class="td-actions text-center"><?PHP echo $row[4] == '12:00 AM' ? '' : $row[4] ?></td>
                                            <td class="td-actions text-center"><?PHP echo $row[5] == '12:00 AM' ? '' : $row[5] ?></td>
                                            <td class="td-actions text-center"><?PHP echo $row[6] == '12:00 AM' ? '' : $row[6] ?></td>
                                            <td class="td-actions text-center"><?PHP echo $row[7] ?></td>
                                            <td class="td-actions text-center"><?PHP echo $row[8] ?></td>
                                            <td class="td-actions text-center"><?PHP 
                                                if ($row[9] == -1) { echo 'Absent';
                                                } elseif ($row[9] == 0) { echo 'For Checking';
                                                } elseif ($row[9] == 1) { echo 'Present';
                                                } elseif ($row[9] == 2) { echo 'Half-Day';
                                                } elseif ($row[9] == 3) { echo 'Official Business';
                                                } elseif ($row[9] == 4) { echo 'Holiday';
                                                } elseif ($row[9] == 5) { echo 'Unpaid Leave';
                                                } elseif ($row[9] == 6) { echo 'Vacation Leave';
                                                } elseif ($row[9] == 7) { echo 'Sick Leave';
                                                } elseif ($row[9] == 8) { echo 'Service Incentive Leave';
                                                } elseif ($row[9] == 9) { echo 'Maternity Leave';
                                                } elseif ($row[9] == 10) { echo 'Paternity Leave';
                                                } elseif ($row[9] == 11) { echo 'Parental Leave';
                                                } ?></td>
                                            <td><?PHP echo $row[10] ?></td>
                                    </tr>
                                    <?php
                                }
                                free_result($res); 
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

}

function ViewAttendance($aid) {

    $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), DATE_FORMAT(a.adate, '%b %e, %Y'), 
                DATE_FORMAT(a.in1, '%h:%i %p'), DATE_FORMAT(a.out1, '%h:%i %p'), 
                DATE_FORMAT(a.in2, '%h:%i %p'), DATE_FORMAT(a.out2, '%h:%i %p'), 
                a.status, a.tardiness, a.undertime, a.remarks, a.UserID, 
                DATE_FORMAT(a.UserDTime, '%b %e, %Y %h:%i %p')
            FROM attendance a INNER JOIN employees e ON a.EmployeeID = e.EmployeeID
            WHERE a.aid = '$aid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['AddAttendance']) && $_GET['AddAttendance'] == 1) {
            $message = 'Employee-attendance added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditAttendance']) && $_GET['EditAttendance'] == 1) {
            $message = 'Employee-attendance updated in the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-6">
        &nbsp; &nbsp; 
        <button class="btn btn-warning btn-round">
            <a class="text-white" href="payrolls.php?feature=EditAttendance&aid=<?php echo $aid ?>"><i class="fa fa-pencil"></i> Update</a>
        </button>
        &nbsp; &nbsp; 
        <button class="btn btn-danger btn-round">
            <a class="text-white" href="payrolls.php?feature=DeleteAttendance&aid=<?php echo $aid ?>"><i class="fa fa-trash"></i> Delete</a>
        </button>
        <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h4 class="card-title">Attendance Details</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="40%">Employee</td>
                                    <td width="60%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>AM In</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>AM Out</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>PM In</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>PM Out</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td><b><?php 
                                        if ($row[6] == -1) { echo 'For Checking';
                                        } elseif ($row[6] == 1) { echo 'Present';
                                        } elseif ($row[6] == 2) { echo 'Unauthorized Absent';
                                        } elseif ($row[6] == 3) { echo 'Vacation Leave';
                                        } elseif ($row[6] == 4) { echo 'Sick Leave';
                                        } elseif ($row[6] == 5) { echo 'Forced Leave';
                                        } elseif ($row[6] == 6) { echo 'Special Leave';
                                        } elseif ($row[6] == 7) { echo 'Compensatory Time Off';
                                        } elseif ($row[6] == 8) { echo 'Maternity Leave';
                                        } elseif ($row[6] == 9) { echo 'Paternity Leave';
                                        } elseif ($row[6] == 10) { echo 'UML';
                                        } elseif ($row[6] == 11) { echo 'USPL';
                                        } elseif ($row[6] == 12) { echo 'Travel Order';
                                        } elseif ($row[6] == 13) { echo 'DMS';
                                        } elseif ($row[6] == 14) { echo 'Half-Day';
                                        } elseif ($row[6] == 15) { echo 'Regular Holiday';
                                        } elseif ($row[6] == 16) { echo 'Special Non-Working Holiday';
                                        } elseif ($row[6] == 17) { echo 'Memorandum Order';
                                        } elseif ($row[6] == 18) { echo 'Special Order';
                                        }
                                        ?></b></td>
                                </tr>
                                <tr>
                                    <td>Tardiness</td>
                                    <td><b><?php echo $row[7] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Undertime</td>
                                    <td><b><?php echo $row[8] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Remarks</td>
                                    <td><b><?php echo $row[9] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Last Updated By</td>
                                    <td><b><?php 
                                        if ($row[10] != 0) {
                                            $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM users WHERE UserID = '$row[10]'";
                                            $ures = query($sql); $urow = fetch_array($ures); 
                                            echo $urow[0]; 
                                            free_result($ures); 
                                        } else {
                                            echo $row[0]; 
                                        }
                                        ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Last Updated</td>
                                    <td><b><?php echo $row[11] ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function AddMassAttendance() {

    if (isset ($_GET['PayPeriod'])) {
        $PayPeriod = $_GET['PayPeriod'];
    } else $PayPeriod = 2;

    if (isset ($_GET['DepartmentID'])) {
        $DepartmentID = $_GET['DepartmentID'];
    } else $DepartmentID = 1;

    if (isset ($_GET['CycleID'])) {
        $CycleID = $_GET['CycleID'];
        $sql = "SELECT TO_DAYS(CycleStart), TO_DAYS(CycleEnd)
                FROM payrolls_cycles 
                WHERE CycleID = '$CycleID'";
        $cres = query($sql); $crow = fetch_array($cres); 
        $int_start = $crow[0]; $int_end = $crow[1]; 
        $num_days = ($int_end - $int_start) + 1; 
        free_result($cres); 
    } else {
        $sql = "SELECT CycleID, TO_DAYS(CycleStart), TO_DAYS(CycleEnd)
                FROM payrolls_cycles 
                WHERE PayPeriod = '$PayPeriod' AND TO_DAYS(CURDATE()) >= TO_DAYS(CycleStart) AND TO_DAYS(CURDATE()) <= TO_DAYS(CycleEnd)";
        $cres = query($sql); $crow = fetch_array($cres); 
        $CycleID = $crow[0]; $int_start = $crow[1]; $int_end = $crow[2]; 
        $num_days = ($int_end - $int_start) + 1; 
        free_result($cres); 
    }
    $col_width = 85 / $num_days; 

    ?>
    <div class="col-md-12">
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-success">Add Mass Attendance</h3>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <div class="row">
                            <label class="col-2 col-form-label">Cycle</label>
                            <div class="col-4">
                                <div class="form-group">
                                    <select class="custom-select" name="CycleID" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                                        <option value="0">--- Select ---</option>
                                        <?php
                                        $sql = "SELECT CycleID, DATE_FORMAT(CycleStart, '%b %e, %Y'), DATE_FORMAT(CycleEnd, '%b %e, %Y')
                                                FROM payrolls_cycles 
                                                WHERE PayPeriod = '$PayPeriod'
                                                ORDER BY CycleStart DESC";
                                        $cres = query($sql); 
                                        while ($crow = fetch_array($cres)) {
                                            if ($CycleID == $crow[0]) {
                                                ?><option value="payrolls.php?feature=AddMassAttendance&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=<?php echo $PayPeriod ?>&CycleID=<?php echo $crow[0] ?>" Selected><?php echo $crow[1].' to '.$crow[2] ?></option><?php
                                            } else {
                                                ?><option value="payrolls.php?feature=AddMassAttendance&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=<?php echo $PayPeriod ?>&CycleID=<?php echo $crow[0] ?>"><?php echo $crow[1].' to '.$crow[2] ?></option><?php
                                            }
                                        }
                                        free_result($cres); 
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <label class="col-2 col-form-label">Pay Period</label>
                            <div class="col-4">
                                <div class="form-group">
                                    <select class="custom-select" name="FormPayPeriod" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                                        <?php
                                        if ($PayPeriod == 1) {
                                            ?>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=1" Selected>Monthly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=2">Bi-Monthly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=3">Weekly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=4">Daily</option>
                                            <?php
                                        } elseif ($PayPeriod == 2) {
                                            ?>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=1">Monthly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=2" Selected>Bi-Monthly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=3">Weekly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=4">Daily</option>
                                            <?php
                                        } elseif ($PayPeriod == 3) {
                                            ?>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=1">Monthly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=2">Bi-Monthly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=3" Selected>Weekly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=4">Daily</option>
                                            <?php
                                        } elseif ($PayPeriod == 4) {
                                            ?>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=1">Monthly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=2">Bi-Monthly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=3">Weekly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=4" Selected>Daily</option>
                                            <?php
                                        } else {
                                            ?>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=1">Monthly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=2">Bi-Monthly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=3">Weekly</option>
                                            <option value="payrolls.php?feature=AddMassAttendance&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=4">Daily</option>
                                            <?php
                                        }
                                        ?>
                                    </select>                    
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-2 col-form-label">Department</label>
                            <div class="col-4">
                                <select class="custom-select" name="DepartmentID" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                                    <?php
                                    $sql = "SELECT DepartmentID, DepartmentName FROM departments ORDER BY DepartmentID";
                                    $dres = query($sql); 
                                    while ($drow = fetch_array($dres)) {
                                        if ($DepartmentID == $drow[0]) {
                                            ?><option value="payrolls.php?feature=AddMassAttendance&PayPeriod=<?php echo $PayPeriod ?>&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $drow[0] ?>" Selected><?php echo $drow[1] ?></option><?php
                                        } else {
                                            ?><option value="payrolls.php?feature=AddMassAttendance&PayPeriod=<?php echo $PayPeriod ?>&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $drow[0] ?>"><?php echo $drow[1] ?></option><?php
                                        }
                                    }
                                    free_result($dres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <thead>
                                <tr>
                                    <th width="15%">Employee</th>
                                    <?php 
                                    for ($i=$int_start; $i<=$int_end; $i++) {
                                        $sql = "SELECT DATE_FORMAT(FROM_DAYS('$i'), '%m/%d')";
                                        $dres = query($sql); 
                                        while ($drow = fetch_array($dres)) {
                                            ?><th width="<?php echo $col_width ?>%"><?php echo $drow[0] ?></th><?php
                                        }
                                        free_result($dres); 
                                    }
                                    ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                        FROM employees 
                                        WHERE EmployeeTypeID NOT IN (5, 7, 10) AND DepartmentID = '$DepartmentID'
                                        ORDER BY DepartmentID, LastName, FirstName";
                                $res = query($sql); 
                                while ($row = fetch_array($res)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $row[1] ?></td>
                                        <?php 
                                        for ($i=$int_start; $i<=$int_end; $i++) {
                                            ?>
                                            <td class="text-center">
                                                <div class="form-check">
                                                    <label class="form-check-label">
                                                        <input class="form-check-input" type="checkbox" name="DateEmployeeID[]" value="<?php echo $i.'-'.$row[0] ?>" Checked>
                                                        <span class="form-check-sign">
                                                        <span class="check"></span>
                                                        </span>
                                                    </label>
                                                </div>
                                            </td>
                                            <?php
                                        }
                                        ?>
                                    </tr>
                                    <?php
                                }
                                free_result($res); 
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddMassAttendance" value="1">
                        <button type="submit" class="btn btn-success">Submit Mass Attendance</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function AddAttendance() {

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-success">Add Attendance</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Date *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="adate" required="true" <?php if (isset($_GET['adate'])) { ?>value="<?php echo $_GET['adate'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">In </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="time" name="in1" <?php if (isset($_GET['in1'])) { ?>value="<?php echo $_GET['in1'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Out </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="time" name="out1" <?php if (isset($_GET['out1'])) { ?>value="<?php echo $_GET['out1'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">In </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="time" name="in2" <?php if (isset($_GET['in2'])) { ?>value="<?php echo $_GET['in2'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Out </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="time" name="out2" <?php if (isset($_GET['out2'])) { ?>value="<?php echo $_GET['out2'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Remarks</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="remarks" <?php if (isset($_GET['remarks'])) { ?>value="<?php echo $_GET['remarks'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee 1</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID1">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE TimeBased = 1 AND EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee 2</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID2">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE TimeBased = 1 AND EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee 3</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID3">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE TimeBased = 1 AND EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee 4</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID4">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE TimeBased = 1 AND EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee 5</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID5">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE TimeBased = 1 AND EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddAttendance" value="1">
                        <button type="submit" class="btn btn-success">Submit Attendance</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditAttendance($aid) {

    // check if it is still allowed to edit this attendance 
    $sql = "SELECT a.EmployeeID, a.in1, a.out1, a.in2, a.out2, a.remarks, e.PayPeriod, a.adate 
            FROM attendance a INNER JOIN employees e ON a.EmployeeID = e.EmployeeID 
            WHERE a.aid = '$aid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    $PayPeriod = $row[6]; 
    $adate = $row[7]; 
    // look for CycleID which this attendance fall into 
    $sql = "SELECT CycleID FROM payrolls_cycles 
            WHERE PayPeriod = '$PayPeriod' AND TO_DAYS('$adate') >= TO_DAYS(CycleStart) AND TO_DAYS('$adate') <= TO_DAYS(CycleEnd)";
    $cres = query($sql); $cres = fetch_array($cres); 
    $CycleID = $crow[0]; 

    // look for approved payroll with this cycle
    $sql = "SELECT pid FROM payrolls WHERE CycleID = '$CycleID' AND User2ID != 0";
    $pres = query($sql); $pnum = num_rows($pres); 

    if ($pnum == 0) {
        ?>
        <div class="col-md-6">
            <?php
            if (isset ($_GET['serialized_message'])) {
                form_error($_GET['serialized_message']); 
            }
            ?>
            <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
                <div class="card ">
                    <div class="card-header card-header-icon card-header-warning">
                        <div class="card-icon">
                            <i class="material-icons">access_time</i>
                        </div>
                        <h3 class="card-title text-warning">Update Attendance</h3>
                    </div>
                    <div class="card-body">

                        <div class="row">
                            <label class="col-sm-4 col-form-label">Employee</label>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <select class="custom-select" name="EmployeeID">
                                        <option value="0">--- Select ---</option>
                                        <?php
                                        $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                                FROM employees 
                                                WHERE EmployeeTypeID NOT IN (5, 7, 10) AND TimeBased = 1 
                                                ORDER BY LastName, FirstName";
                                        $eres = query($sql); 
                                        while ($erow = fetch_array($eres)) {
                                            if ($row[0] == $erow[0]) {
                                                ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                            } else {
                                                ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                            }
                                        }
                                        free_result($eres); 
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Date *</label>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <input class="form-control" type="date" name="adate" required="true" value="<?php echo $row[7] ?>" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">In *</label>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <input class="form-control" type="time" name="in1" required="true" value="<?php echo $row[1] ?>" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Out </label>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <input class="form-control" type="time" name="out1" value="<?php echo $row[2] ?>" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">In *</label>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <input class="form-control" type="time" name="in2" required="true" value="<?php echo $row[3] ?>" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Out </label>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <input class="form-control" type="time" name="out2" value="<?php echo $row[4] ?>" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Remarks</label>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <input class="form-control" type="text" name="remarks" value="<?php echo $row[5] ?>" />
                                </div>
                            </div>
                        </div>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="aid" value="<?php echo $aid ?>">
                            <input type="hidden" name="SubmitEditAttendance" value="1">
                            <button type="submit" class="btn btn-warning">Update Attendance</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <?php
    } else {
        ?>
        <div class="alert alert-danger alert-with-icon" data-notify="container">
            <i class="material-icons" data-notify="icon">notifications</i>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <i class="material-icons">close</i>
            </button>
            <span data-notify="icon" class="now-ui-icons ui-1_bell-53"></span>
            <span data-notify="message">
                <h4>There exists an approved payroll covering this attendance. This attendance is LOCKED.</h4>
            </span>
        </div>
        <?php
    }

}

function DeleteAttendance($aid) {

    $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), DATE_FORMAT(a.adate, '%b %e, %Y'), 
                DATE_FORMAT(a.in1, '%h:%i %p'), DATE_FORMAT(a.out1, '%h:%i %p'), 
                DATE_FORMAT(a.in2, '%h:%i %p'), DATE_FORMAT(a.out2, '%h:%i %p'), 
                a.status, a.tardiness, a.undertime, a.remarks, a.UserID, 
                DATE_FORMAT(a.UserDTime, '%b %e, %Y %h:%i %p'), e.PayPeriod, a.adate 
            FROM attendance a INNER JOIN employees e ON a.EmployeeID = e.EmployeeID
            WHERE a.aid = '$aid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    $PayPeriod = $row[12];
    $adate = $row[13];

    // look for CycleID which this attendance fall into 
    $sql = "SELECT CycleID FROM payrolls_cycles 
            WHERE PayPeriod = '$PayPeriod' AND TO_DAYS('$adate') >= TO_DAYS(CycleStart) AND TO_DAYS('$adate') <= TO_DAYS(CycleEnd)";
    $cres = query($sql); $crow = fetch_array($cres); 
    $CycleID = $crow[0]; 

    // look for approved payroll with this cycle
    $sql = "SELECT pid FROM payrolls WHERE CycleID = '$CycleID' AND User2ID != 0";
    $pres = query($sql); $pnum = num_rows($pres); 

    if ($pnum == 0) {
        ?>
        <div class="col-md-6">
            <?php
            if (isset ($_GET['serialized_message'])) {
                form_error($_GET['serialized_message']); 
            }
            ?>
            <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
                <div class="card ">
                    <div class="card-header card-header-icon card-header-danger">
                        <div class="card-icon">
                            <i class="material-icons">access_time</i>
                        </div>
                        <h4 class="card-title">Delete Attendance</h4>
                    </div>
                    <div class="card-body">
                        <div class="material-datatables">
                            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                <tbody>
                                <tr>
                                        <td width="40%">Employee</td>
                                        <td width="60%"><b><?php echo $row[0] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Date</td>
                                        <td><b><?php echo $row[1] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>AM In</td>
                                        <td><b><?php echo $row[2] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>AM Out</td>
                                        <td><b><?php echo $row[3] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>PM In</td>
                                        <td><b><?php echo $row[4] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>PM Out</td>
                                        <td><b><?php echo $row[5] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Status</td>
                                        <td><b><?php 
                                            if ($row[6] == -1) { echo 'For Checking';
                                            } elseif ($row[6] == 1) { echo 'Present';
                                            } elseif ($row[6] == 2) { echo 'Unauthorized Absent';
                                            } elseif ($row[6] == 3) { echo 'Vacation Leave';
                                            } elseif ($row[6] == 4) { echo 'Sick Leave';
                                            } elseif ($row[6] == 5) { echo 'Forced Leave';
                                            } elseif ($row[6] == 6) { echo 'Special Leave';
                                            } elseif ($row[6] == 7) { echo 'Compensatory Time Off';
                                            } elseif ($row[6] == 8) { echo 'Maternity Leave';
                                            } elseif ($row[6] == 9) { echo 'Paternity Leave';
                                            } elseif ($row[6] == 10) { echo 'UML';
                                            } elseif ($row[6] == 11) { echo 'USPL';
                                            } elseif ($row[6] == 12) { echo 'Travel Order';
                                            } elseif ($row[6] == 13) { echo 'DMS';
                                            } elseif ($row[6] == 14) { echo 'Half-Day';
                                            } elseif ($row[6] == 15) { echo 'Regular Holiday';
                                            } elseif ($row[6] == 16) { echo 'Special Non-Working Holiday';
                                            } elseif ($row[6] == 17) { echo 'Memorandum Order';
                                            } elseif ($row[6] == 18) { echo 'Special Order';
                                            }
                                            ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Tardiness</td>
                                        <td><b><?php echo $row[7] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Undertime</td>
                                        <td><b><?php echo $row[8] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Remarks</td>
                                        <td><b><?php echo $row[9] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Last Updated By</td>
                                        <td><b><?php 
                                            if ($row[10] != 0) {
                                                $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM users WHERE UserID = '$row[10]'";
                                                $ures = query($sql); $urow = fetch_array($ures); 
                                                echo $urow[0]; 
                                                free_result($ures); 
                                            } else {
                                                echo $row[0]; 
                                            }
                                            ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Date Last Updated</td>
                                        <td><b><?php echo $row[11] ?></b></td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="card-footer ml-auto mr-auto">
                                <input type="hidden" name="aid" value="<?php echo $aid ?>">
                                <input type="hidden" name="SubmitDeleteAttendance" value="1">
                                <button type="submit" class="btn btn-danger">Delete Attendance</button>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </div>
        <?php
    } else {
        ?>
        <div class="alert alert-danger alert-with-icon" data-notify="container">
            <i class="material-icons" data-notify="icon">notifications</i>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <i class="material-icons">close</i>
            </button>
            <span data-notify="icon" class="now-ui-icons ui-1_bell-53"></span>
            <span data-notify="message">
                <h4>There exists an approved payroll covering this attendance. This attendance is LOCKED.</h4>
            </span>
        </div>
        <?php
    }

}

function BrowseOutputs() {

    if (isset ($_GET['gmonth'])) {
        $gmonth = $_GET['gmonth']; 
    } else {
        $sql = "SELECT MONTH(CURDATE())";
        $res = query($sql); 
        $row = fetch_array($res); 
        $gmonth = $row[0]; 
    }
    if (strlen($gmonth) == 1) $gmonth = '0'.$gmonth;
    
    if (isset ($_GET['gyear'])) {
        $gyear = $_GET['gyear']; 
    } else {
        $sql = "SELECT YEAR(CURDATE())";
        $res = query($sql); 
        $row = fetch_array($res); 
        $gyear = $row[0]; 
    }
    
    // get the current year
    $sql = "SELECT YEAR(CURDATE())";
    $res = query($sql); 
    $row = fetch_array($res); 
    $cyear = $row[0]; 
    
    ?>
    <div class="col-12">
        <?php
        if (isset ($_GET['DeleteOutput']) && $_GET['DeleteOutput'] == 1) {
            $message = 'Employee-output deleted from the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="row">
        <div class="col-md-6">
            <select class="selectpicker" data-style="btn btn-info btn-round" title="Year" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                <?php
                for ($i=$cyear; $i>=2019; $i--) {
                    if ($gyear == $i) {
                        ?><option value="payrolls.php?feature=BrowseOutputs&gyear=<?php echo $i ?>&gmonth=<?php echo $gmonth ?>" Selected><?PHP echo $i ?></option><?PHP
                    } else {
                        ?><option value="payrolls.php?feature=BrowseOutputs&gyear=<?php echo $i ?>&gmonth=<?php echo $gmonth ?>"><?PHP echo $i ?></option><?PHP
                    }
                }
                ?>
            </select>
            &nbsp; &nbsp; 
            <select class="selectpicker" data-style="btn btn-info btn-round" title="Month" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                <?php
                for ($i=1; $i<13; $i++) {
                    if ($i == 1) { $monthname = 'January';
                    } elseif ($i == 2) { $monthname = 'February';
                    } elseif ($i == 3) { $monthname = 'March';
                    } elseif ($i == 4) { $monthname = 'April';
                    } elseif ($i == 5) { $monthname = 'May';
                    } elseif ($i == 6) { $monthname = 'June';
                    } elseif ($i == 7) { $monthname = 'July';
                    } elseif ($i == 8) { $monthname = 'August';
                    } elseif ($i == 9) { $monthname = 'September';
                    } elseif ($i == 10) { $monthname = 'October';
                    } elseif ($i == 11) { $monthname = 'November';
                    } elseif ($i == 12) { $monthname = 'December'; }

                    if ($gmonth == $i) {
                        ?><option value="payrolls.php?feature=BrowseOutputs&gyear=<?php echo $gyear ?>&gmonth=<?php echo $i ?>" Selected><?PHP echo $monthname ?></option><?PHP
                    } else {
                        ?><option value="payrolls.php?feature=BrowseOutputs&gyear=<?php echo $gyear ?>&gmonth=<?php echo $i ?>"><?PHP echo $monthname ?></option><?PHP
                    }
                }
                ?>
            </select>
        </div>
        <div class="col-md-6">
            <button class="btn btn-success btn-round">
                <a class="text-white" href="payrolls.php?feature=AddOutput"><i class="fa fa-plus"></i> Add Employee-Output</a>
            </button>
        </div>
    </div>
    <br />

    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-calendar" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Employees' Output</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th width="10%"></th>
                                <th width="18%">Period</th>
                                <th width="21%">Employee</th>
                                <th width="12%">Target Points</th>
                                <th width="12%">Actual Points</th>
                                <th width="15%">Updated By</th>
                                <th width="12%">Date Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT o.oid, DATE_FORMAT(c.CycleStart, '%m/%d/%y'), DATE_FORMAT(c.CycleEnd, '%m/%d/%y'),
                                        CONCAT(e.LastName,', ',e.FirstName), o.target_points, o.actual_points, 
                                        CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(o.UserDTime, '%m/%d/%y')
                                    FROM outputs o 
                                        INNER JOIN payrolls_cycles c ON o.CycleID = c.CycleID
                                        INNER JOIN employees e ON o.EmployeeID = e.EmployeeID
                                        INNER JOIN users u ON o.UserID = u.UserID
                                    ORDER BY c.CycleStart DESC, e.LastName, e.FirstName";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="View Output" class="btn btn-info btn-link">
                                            <a class="text-info" href="payrolls.php?feature=ViewOutput&oid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Output" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="payrolls.php?feature=DeleteOutput&oid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td class="text-center"><?PHP echo $row[1].' to '.$row[2] ?></td>
                                    <td><?PHP echo $row[3] ?></td>
                                    <td class="text-right"><?PHP echo number_format($row[4], 0) ?></td>
                                    <td class="text-right"><?PHP echo number_format($row[5], 0) ?></td>
                                    <td><?PHP echo $row[6] ?></td>
                                    <td class="text-center"><?PHP echo $row[7] ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function ViewOutput($oid) {

    $sql = "SELECT DATE_FORMAT(c.CycleStart, '%m/%d/%y'), DATE_FORMAT(c.CycleEnd, '%m/%d/%y'),
                CONCAT(e.LastName,', ',e.FirstName), o.target_points, o.actual_points, 
                CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(o.UserDTime, '%m/%d/%y')
            FROM outputs o 
                INNER JOIN payrolls_cycles c ON o.CycleID = c.CycleID  
                INNER JOIN employees e ON o.EmployeeID = e.EmployeeID
                INNER JOIN users u ON o.UserID = u.UserID
            WHERE o.oid = '$oid'";
    $res = query($sql); $row = fetch_array($res); 

    ?>
    <div class="col-md-12">
        <?php
        if (isset ($_GET['AddOutput']) && $_GET['AddOutput'] == 1) {
            $message = 'Employee-output added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['AddOutputEntry']) && $_GET['AddOutputEntry'] == 1) {
            $message = 'Employee-output entry added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditOutputEntry']) && $_GET['EditOutputEntry'] == 1) {
            $message = 'Employee-output entry updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['DeleteOutputEntry']) && $_GET['DeleteOutputEntry'] == 1) {
            $message = 'Employee-output entry deleted from the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-12">
        &nbsp; &nbsp; 
        <button class="btn btn-danger btn-round">
            <a class="text-white" href="payrolls.php?feature=DeleteOutput&oid=<?php echo $oid ?>"><i class="fa fa-cross"></i> Delete Output</a>
        </button>
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-calendar" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Output Summary</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th width="20%">Period</th>
                                <th width="23%">Employee</th>
                                <th width="14%">Target Points</th>
                                <th width="14%">Actual Points</th>
                                <th width="15%">Updated By</th>
                                <th width="14%">Date Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="td-actions text-center"><?PHP echo $row[0].' to '.$row[1] ?></td>
                                <td><?PHP echo $row[2] ?></td>
                                <td class="text-right"><?PHP echo number_format($row[3], 0) ?></td>
                                <td class="text-right"><?PHP echo number_format($row[4], 0) ?></td>
                                <td><?PHP echo $row[5] ?></td>
                                <td class="td-actions text-center"><?PHP echo $row[6] ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <br />
    <div class="col-md-12">
        &nbsp; &nbsp; 
        <button class="btn btn-success btn-round">
            <a class="text-white" href="payrolls.php?feature=AddOutputEntry&oid=<?php echo $oid ?>"><i class="fa fa-plus"></i> Add Another Entry</a>
        </button>
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-calendar" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Output Details</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th width="10%"></th>
                                <th width="35%">Work Objective</th>
                                <th width="10%">Objective Points</th>
                                <th width="35%">Actual Output</th>
                                <th width="10%">Actual Points</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $target = 0; $actual = 0; 
                            $sql = "SELECT odid, target_objective, target_points, actual_output, actual_points
                                    FROM outputs_details
                                    WHERE oid = '$oid'";
                            $ores = query($sql); 
                            while ($orow = fetch_array($ores)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Edit Entry" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="payrolls.php?feature=EditOutputEntry&odid=<?php echo $orow[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Entry" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="payrolls.php?feature=DeleteOutputEntry&odid=<?php echo $orow[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td><?PHP echo $orow[1] ?></td>
                                    <td class="text-center"><?PHP echo number_format($orow[2], 0) ?></td>
                                    <td><?PHP echo $orow[3] ?></td>
                                    <td class="text-center"><?PHP echo number_format($orow[4], 0) ?></td>
                                </tr>
                                <?php
                                $target += $orow[2]; $actual += $orow[4]; 
                            }
                            free_result($ores); 
                            ?>
                            <tr>
                                <td class="text-center">&nbsp;</td>
                                <td><b>Total</b></td>
                                <td class="text-center"><b><?php echo $target ?></b></td>
                                <td class="text-center">&nbsp;</td>
                                <td class="text-center"><b><?php echo $actual ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function AddOutput() {

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-success">Add Output</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-3 col-form-label">Payroll Cycle *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="CycleID" required="true">
                                    <option value="0">Select</option>
                                    <?php
                                    for ($i=1; $i<5; $i++) {
                                        if ($i == 1) { $label_name = 'Monthly'; 
                                        } elseif ($i == 2) { $label_name = 'Bi-Monthly'; 
                                        } elseif ($i == 3) { $label_name = 'Weekly'; 
                                        } elseif ($i == 4) { $label_name = 'Daily'; 
                                        }
                                        ?>
                                        <optgroup label="<?php echo $label_name ?>">
                                            <?php
                                            $sql = "SELECT CycleID, DATE_FORMAT(CycleStart, '%b %e, %Y'), DATE_FORMAT(CycleEnd, '%b %e, %Y')
                                                    FROM payrolls_cycles  
                                                    WHERE PayPeriod = '$i'
                                                    ORDER BY CycleStart DESC";
                                            $sres = query($sql); 
                                            while ($srow = fetch_array($sres)) {
                                                ?><option value="<?php echo $srow[0] ?>"><?php echo $srow[1].' to '.$srow[2] ?></option><?php
                                            } 
                                            free_result($sres); 
                                            ?>
                                        </optgroup>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <button class="btn btn-success btn-round btn-sm" onClick="window.open('../<?php echo $_SESSION['DirectoryName'] ?>/quickadd.php?feature=AddCycle&QuickAdd=1', '', 'width=600, height=575, innerHeight=625, location=no, menubar=no, status=no, titlebar=no, scrollbars=no');">
                                    <i class="material-icons">add</i> New Payroll Cycle
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Employee *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID" required="true">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE TimeBased = 0 AND EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Target Output 1 *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="objective1" rows="3" required="true"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Points 1 *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="points1" step="1" min="0" max="100" required="true" <?php if (isset($_GET['points1'])) { ?>value="<?php echo $_GET['points1'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Target Output 2 </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="objective2" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Points 2 </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="points2" step="1" min="0" max="100" <?php if (isset($_GET['points2'])) { ?>value="<?php echo $_GET['points2'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Target Output 3 </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="objective3" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Points 3 </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="points3" step="1" min="0" max="100" <?php if (isset($_GET['points3'])) { ?>value="<?php echo $_GET['points3'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Target Output 4 </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="objective4" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Points 4 </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="points4" step="1" min="0" max="100" <?php if (isset($_GET['points4'])) { ?>value="<?php echo $_GET['points4'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Target Output 5 </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="objective5" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Points 5 </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="points5" step="1" min="0" max="100" <?php if (isset($_GET['points5'])) { ?>value="<?php echo $_GET['points5'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddOutput" value="1">
                        <button type="submit" class="btn btn-success">Submit Output</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeleteOutput($oid) {

    $sql = "SELECT DATE_FORMAT(c.CycleStart, '%b %e, %Y'), DATE_FORMAT(c.CycleEnd, '%b %e, %Y'), 
                CONCAT(e.LastName,', ',e.FirstName), o.target_points, o.actual_points, 
                CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(o.UserDTime, '%b %e, %Y %h:%i %p')
            FROM outputs o
                INNER JOIN payrolls_cycles c ON o.CycleID = c.CycleID 
                INNER JOIN employees e ON o.EmployeeID = e.EmployeeID 
                INNER JOIN users u ON o.UserID = u.UserID
            WHERE o.oid = '$oid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-danger">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h4 class="card-title">Delete Output</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                            <tr>
                                    <td width="40%">Salary Period</td>
                                    <td width="60%"><b><?php echo $row[0].' to '.$row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Employee</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Target Points</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Actual Points</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Last Updated By</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Last Updated</td>
                                    <td><b><?php echo $row[6] ?></b></td>
                                </tr>

                                <?php
                                $i = 1; 
                                $sql = "SELECT target_objective, target_points, actual_output, actual_points 
                                        FROM outputs_details 
                                        WHERE oid = '$oid'";
                                $ores = query($sql); 
                                while ($orow = fetch_array($ores)) {
                                    ?>
                                    <tr>
                                        <td colspan="2"><h4 class="text-danger">Output <?php echo $i ?></h4></td>
                                    </tr>
                                    <tr>
                                        <td>Work Objective</td>
                                        <td><b><?php echo $orow[0] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Objective Points</td>
                                        <td><b><?php echo $orow[1] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual Output</td>
                                        <td><b><?php echo $orow[2] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual Points</td>
                                        <td><b><?php echo $orow[3] ?></b></td>
                                    </tr>
                                    <?php
                                    $i++; 
                                }
                                free_result($ores); 
                                ?>
                            </tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="oid" value="<?php echo $oid ?>">
                            <input type="hidden" name="SubmitDeleteOutput" value="1">
                            <button type="submit" class="btn btn-danger">Delete Output</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function AddOutputEntry($oid) {

    $sql = "SELECT DATE_FORMAT(c.CycleStart, '%b %e, %Y'), DATE_FORMAT(c.CycleEnd, '%b %e, %Y'), 
                CONCAT(e.LastName,', ',e.FirstName)
            FROM outputs o
                INNER JOIN payrolls_cycles c ON o.CycleID = c.CycleID
                INNER JOIN employees e ON o.EmployeeID = e.EmployeeID
            WHERE o.oid = '$oid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-success">Add Output Entry</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Salary Period</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" readonly="true" value="<?php echo $row[0].' to '.$row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" readonly="true" value="<?php echo $row[2] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Target Output *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="target_objective" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Points *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="target_points" step="1" min="0" max="100" required="true" value="0" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Actual Output</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="actual_output" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Actual Points </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="actual_points" step="1" min="0" max="100" value="0" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="oid" value="<?php echo $oid ?>">
                        <input type="hidden" name="SubmitAddOutputEntry" value="1">
                        <button type="submit" class="btn btn-success">Add Output Entry</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditOutputEntry($odid) {

    $sql = "SELECT DATE_FORMAT(c.CycleStart, '%b %e, %Y'), DATE_FORMAT(c.CycleEnd, '%b %e, %Y'), 
                CONCAT(e.LastName,', ',e.FirstName), od.target_objective, 
                od.target_points, od.actual_output, od.actual_points
            FROM outputs_details od 
                INNER JOIN outputs o ON od.oid = o.oid 
                INNER JOIN payrolls_cycles c ON o.CycleID = c.CycleID
                INNER JOIN employees e ON o.EmployeeID = e.EmployeeID
            WHERE od.odid = '$odid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-warning">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-warning">Update Output Entry</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Salary Period</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" readonly="true" value="<?php echo $row[0].' to '.$row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" readonly="true" value="<?php echo $row[2] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Target Output *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="target_objective" rows="3"><?php echo $row[3] ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Points *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="target_points" step="1" min="0" max="100" required="true" value="<?php echo $row[4] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Actual Output</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="actual_output" rows="3"><?php echo $row[5] ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Actual Points </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="actual_points" step="1" min="0" max="100" value="<?php echo $row[6] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="odid" value="<?php echo $odid ?>">
                        <input type="hidden" name="SubmitEditOutputEntry" value="1">
                        <button type="submit" class="btn btn-warning">Update Output Entry</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeleteOutputEntry($odid) {

    $sql = "SELECT DATE_FORMAT(c.CycleStart, '%b %e, %Y'), DATE_FORMAT(c.CycleEnd, '%b %e, %Y'), 
                CONCAT(e.LastName,', ',e.FirstName), o.target_points, o.actual_points, 
                CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(o.UserDTime, '%b %e, %Y %h:%i %p'), 
                od.target_objective, od.target_points, od.actual_output, od.actual_points 
            FROM outputs_details od 
                INNER JOIN outputs o ON od.oid = o.oid 
                INNER JOIN payrolls_cycles c ON o.CycleID = c.CycleID 
                INNER JOIN employees e ON o.EmployeeID = e.EmployeeID 
                INNER JOIN users u ON o.UserID = u.UserID
            WHERE od.odid = '$odid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-danger">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h4 class="card-title">Delete Output</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                            <tr>
                                    <td width="40%">Salary Period</td>
                                    <td width="60%"><b><?php echo $row[0].' to '.$row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Employee</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Target Points</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Actual Points</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Last Updated By</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Last Updated</td>
                                    <td><b><?php echo $row[6] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Work Objective</td>
                                    <td><b><?php echo $row[7] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Objective Points</td>
                                    <td><b><?php echo $row[8] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Actual Output</td>
                                    <td><b><?php echo $row[9] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Actual Points</td>
                                    <td><b><?php echo $row[10] ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="odid" value="<?php echo $odid ?>">
                            <input type="hidden" name="SubmitDeleteOutputEntry" value="1">
                            <button type="submit" class="btn btn-danger">Delete Output</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowseOvertime() {

    ?>
    <div class="col-12">
        <?php
        if (isset ($_GET['DeleteOvertime']) && $_GET['DeleteOvertime'] == 1) {
            $message = 'Employee - overtime deleted from the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="payrolls.php?feature=AddOvertime"><i class="fa fa-plus"></i> Add Overtime</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Overtime</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="10%"></th>
                            <th width="10%">Control No</th>
                            <th width="10%">Date of OT</th>
                            <th width="15%">Employee</th>
                            <th width="10%">No. of Hours</th>
                            <th width="15%">Type of Work Day</th>
                            <th width="10%">Work Shift</th>
                            <th width="10%">Rate</th>
                            <th width="10%">OT Payable</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT ot.eoid, ot.onum, DATE_FORMAT(ot.odate, '%m/%d/%Y'), 
                                        CONCAT(e.LastName,', ',e.FirstName), ot.hours, ot.wdid, ws.wsname, 
                                        e.DailyRate, e.MonthlyRate, ot.odate, ot.multiplier, ot.ot_value, 
                                        YEAR(ot.odate), ot.EmployeeID, e.wdtype
                                    FROM employees_overtime ot 
                                        INNER JOIN employees e ON ot.EmployeeID = e.EmployeeID 
                                        INNER JOIN work_shifts ws ON ot.wsid = ws.wsid 
                                    ORDER BY ot.odate DESC";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                $sql = "SELECT h.NumHrs
                                        FROM employees e INNER JOIN work_hours h ON e.WorkSchedID = h.WorkSchedID 
                                        WHERE e.EmployeeID = '$row[13]'";
                                $nh_res = query($sql); $nh_row = fetch_array($nh_res); 

                                if ($row[7] > 0.00 && $row[8] == 0.00) {

                                    $daily_rate = $row[7]; 
                                    $hourly_rate = round(($row[7] / $nh_row[0]), 3);
    
                                } elseif ($row[7] == 0.00 && $row[8] > 0.00) {
                                    /*
                                    // get the total number of working days for this year
                                    $sql = "SELECT wdays FROM dole WHERE dyear = '$row[12]'";
                                    $dres = query2($sql); $drow = fetch_array($dres); $ydays = $drow[0]; 
                                    */
                                    // get the number of working days in a year
                                    $sql = "SELECT wddesc, wdays FROM working_days WHERE wdid = '$row[5]' AND wdyear = '$row[12]'";
                                    $wd_res = query2($sql); $wd_row =fetch_array($wd_res); 
                                    free_result($wd_res); 

                                    $monthly_rate = $row[8]; 
                                    $daily_rate = ($row[8] * 12) / $wd_row[1]; 
                                    $hourly_rate = round(($daily_rate / $nh_row[0]), 3);
    
                                } else {
    
                                    $daily_rate = 0.00; 
                                    $hourly_rate = 0.00; 
    
                                }
    
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="View Overtime" class="btn btn-info btn-link">
                                            <a class="text-info" href="payrolls.php?feature=ViewOvertime&eoid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Update Overtime" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="payrolls.php?feature=EditOvertime&eoid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Overtime" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="payrolls.php?feature=DeleteOvertime&eoid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td class="text-center"><?php echo $row[1] ?></td>
                                    <td class="text-center"><?php echo $row[2] ?></td>
                                    <td><?php echo $row[3] ?></td>
                                    <td class="text-center"><?php echo $row[4] ?></td>
                                    <td><?php echo $wd_row[0] ?></td>
                                    <td><?php echo $row[6] ?></td>
                                    <td class="text-right"><?php echo number_format(($hourly_rate * $row[10]), 3) ?></td>
                                    <td class="text-right"><?php echo number_format($row[11], 2) ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function ViewOvertime($eoid) {

    $sql = "SELECT ot.onum, DATE_FORMAT(ot.odate, '%b %e, %Y'), 
                CONCAT(e.LastName,', ',e.FirstName), ot.hours, wd.wdname, ws.wsname, 
                e.DailyRate, e.MonthlyRate, ot.odate, ot.multiplier, ot.ot_value,
                CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(ot.UserDTime, '%b %e, %Y %h:%i %p'), 
                YEAR(ot.odate), ot.EmployeeID
            FROM employees_overtime ot 
                INNER JOIN employees e ON ot.EmployeeID = e.EmployeeID 
                INNER JOIN work_days wd ON ot.wdid = wd.wdid 
                INNER JOIN work_shifts ws ON ot.wsid = ws.wsid 
                INNER JOIN users u ON ot.UserID = u.UserID
            WHERE ot.eoid = '$eoid'";
    $res = query($sql); 
    $row = fetch_array($res); 
    
    $sql = "SELECT h.NumHrs
            FROM employees e INNER JOIN work_hours h ON e.WorkSchedID = h.WorkSchedID 
            WHERE e.EmployeeID = '$row[14]'";
    $nh_res = query($sql); $nh_row = fetch_array($nh_res); 

    if ($row[6] > 0.00 && $row[7] == 0.00) {

        $daily_rate = $row[6]; 
        $hourly_rate = round(($row[6] / $nh_row[0]), 3);

    } elseif ($row[6] == 0.00 && $row[7] > 0.00) {

        // get the total number of working days for this year
        $sql = "SELECT wdays FROM dole WHERE dyear = '$row[13]'";
        $dres = query2($sql); $drow = fetch_array($dres); $ydays = $drow[0]; 

        $monthly_rate = $row[7]; 
        $daily_rate = ($row[7] * 12) / $ydays; 
        $hourly_rate = round(($daily_rate / $nh_row[0]), 3);

    } else {

        $daily_rate = 0.00; 
        $hourly_rate = 0.00; 

    }

    ?>
    <div class="col-12">
        <?php
        if (isset ($_GET['AddOvertime']) && $_GET['AddOvertime'] == 1) {
            $message = 'Employee - overtime added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditOvertime']) && $_GET['EditOvertime'] == 1) {
            $message = 'Employee - overtime updated in the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-6">
        &nbsp; &nbsp; 
        <button class="btn btn-warning btn-round">
            <a class="text-white" href="payrolls.php?feature=EditOvertime&eoid=<?php echo $eoid ?>"><i class="fa fa-pencil"></i> Update</a>
        </button>
        &nbsp; &nbsp; 
        <button class="btn btn-danger btn-round">
            <a class="text-white" href="payrolls.php?feature=DeleteOvertime&eoid=<?php echo $eoid ?>"><i class="fa fa-trash"></i> Delete</a>
        </button>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-success">Overtime Details</h3>
                </div>
                <div class="card-body">

                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Control No.</td>
                                    <td width="65%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date of Overtime</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Employee</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Hours of Overtime</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Type of Work Day</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Type of Work Shift</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Hourly Rate</td>
                                    <td><b><?php echo number_format($hourly_rate, 3) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Rate Multiplier</td>
                                    <td><b><?php echo $row[9] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Overtime Payable</td>
                                    <td><b><?php echo number_format($row[10], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Last Updated By</td>
                                    <td><b><?php echo $row[11] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Last Updated</td>
                                    <td><b><?php echo $row[12] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function AddOvertime() {

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-success">Add Overtime</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Date *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="odate" required="true" <?php if (isset($_GET['odate'])) { ?>value="<?php echo $_GET['odate'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="EmployeeID">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Work Shift *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="wsid">
                                    <option value="0">--- Select ---</option>
                                    <option value="1">Day Shift</option>
                                    <option value="2">Night Shift</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">No. of Hours *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" step="0.1" name="hours" required="true" <?php if (isset($_GET['hours'])) { ?>value="<?php echo $_GET['hours'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Remarks</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="remarks" <?php if (isset($_GET['remarks'])) { ?>value="<?php echo $_GET['remarks'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddOvertime" value="1">
                        <button type="submit" class="btn btn-success">Submit Overtime</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditOvertime($eoid) {

    $sql = "SELECT odate, EmployeeID, wsid, hours, remarks 
            FROM employees_overtime 
            WHERE eoid = '$eoid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-warning">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-warning">Update Overtime</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Date *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="odate" required="true" value="<?php echo $row[0] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="EmployeeID">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        if ($row[1] == $erow[0]) {
                                            ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                        } else {
                                            ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                        }
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Work Shift *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="wsid">
                                    <?php 
                                    if ($row[2] == 1) {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1" Selected>Day Shift</option>
                                        <option value="2">Night Shift</option>
                                        <?php
                                    } elseif ($row[2] == 2) {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1">Day Shift</option>
                                        <option value="2" Selected>Night Shift</option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1">Day Shift</option>
                                        <option value="2">Night Shift</option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">No. of Hours *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" step="0.1" name="hours" required="true" value="<?php echo $row[3] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Remarks</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="remarks" value="<?php echo $row[4] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitEditOvertime" value="1">
                        <input type="hidden" name="eoid" value="<?php echo $eoid ?>">
                        <button type="submit" class="btn btn-warning">Submit Overtime</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeleteOvertime($eoid) {

    $sql = "SELECT ot.onum, DATE_FORMAT(ot.odate, '%b %e, %Y'), 
                CONCAT(e.LastName,', ',e.FirstName), ot.hours, wd.wdname, ws.wsname, 
                e.DailyRate, e.MonthlyRate, ot.odate, ot.multiplier, ot.ot_value,
                CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(ot.UserDTime, '%b %e, %Y %h:%i %p'),
                YEAR(ot.odate), ot.EmployeeID
            FROM employees_overtime ot 
                INNER JOIN employees e ON ot.EmployeeID = e.EmployeeID 
                INNER JOIN work_days wd ON ot.wdid = wd.wdid 
                INNER JOIN work_shifts ws ON ot.wsid = ws.wsid 
                INNER JOIN users u ON ot.UserID = u.UserID
            WHERE ot.eoid = '$eoid'";
    $res = query($sql); 
    $row = fetch_array($res); 
    
    $sql = "SELECT h.NumHrs
            FROM employees e INNER JOIN work_hours h ON e.WorkSchedID = h.WorkSchedID 
            WHERE e.EmployeeID = '$row[14]'";
    $nh_res = query($sql); $nh_row = fetch_array($nh_res); 

    if ($row[6] > 0.00 && $row[7] == 0.00) {

        $daily_rate = $row[6]; 
        $hourly_rate = round(($row[6] / $nh_row[0]), 3);

    } elseif ($row[6] == 0.00 && $row[7] > 0.00) {

        // get the total number of working days for this year
        $sql = "SELECT wdays FROM dole WHERE dyear = '$row[13]'";
        $dres = query2($sql); $drow = fetch_array($dres); $ydays = $drow[0]; 

        $monthly_rate = $row[7]; 
        $daily_rate = ($row[7] * 12) / $ydays; 
        $hourly_rate = round(($daily_rate / $nh_row[0]), 3);

    } else {

        $daily_rate = 0.00; 
        $hourly_rate = 0.00; 

    }
    
    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-danger">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-danger">Delete Overtime</h3>
                </div>
                <div class="card-body">

                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Control No.</td>
                                    <td width="65%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date of Overtime</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Employee</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Hours of Overtime</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Type of Work Day</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Type of Work Shift</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Hourly Rate</td>
                                    <td><b><?php echo number_format($hourly_rate, 3) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Rate Multiplier</td>
                                    <td><b><?php echo $row[9] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Overtime Payable</td>
                                    <td><b><?php echo number_format($row[10], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Last Updated By</td>
                                    <td><b><?php echo $row[11] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Last Updated</td>
                                    <td><b><?php echo $row[12] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="eoid" value="<?php echo $eoid ?>">
                            <input type="hidden" name="SubmitDeleteOvertime" value="1">
                            <button type="submit" class="btn btn-danger">Delete Overtime</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowseLeaveApplications() {

    ?>
    <div class="col-12">
        <?php
        if (isset ($_GET['DeleteLeaveApplication']) && $_GET['DeleteLeaveApplication'] == 1) {
            $message = 'Employee - leave application deleted from the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="payrolls.php?feature=AddLeaveApplication"><i class="fa fa-plus"></i> Add Leave Application</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Leave Applications</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="14%"></th>
                            <th width="13%">Control #</th>
                            <th width="18%">Employee</th>
                            <th width="10%">Leave Type</th>
                            <th width="10%">Leave Date</th>
                            <th width="10%">Status</th>
                            <th width="20%">Remarks</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT l.elid, l.elnum, CONCAT(e.LastName,', ',e.FirstName), 
                                        lt.lname, DATE_FORMAT(l.ldate, '%m/%d/%Y'), 
                                        l.stats, l.remarks 
                                    FROM employees_leaves l
                                        INNER JOIN employees e ON l.EmployeeID = e.EmployeeID
                                        INNER JOIN leave_types lt ON l.lid = lt.lid
                                    ORDER BY l.ldate DESC";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="View Leave Application" class="btn btn-info btn-link">
                                            <a class="text-info" href="payrolls.php?feature=ViewLeaveApplication&elid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                        </button>
                                        <?php
                                        if ($row[5] == 0) {
                                            ?>
                                            <button type="button" rel="tooltip" title="Approve Leave Application" class="btn btn-success btn-link">
                                                <a class="text-success" href="payrolls.php?feature=ApproveLeaveApplication&elid=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                            </button>
                                            <button type="button" rel="tooltip" title="Update Leave Application" class="btn btn-warning btn-link">
                                                <a class="text-warning" href="payrolls.php?feature=EditLeaveApplication&elid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                            </button>
                                            <button type="button" rel="tooltip" title="Delete Leave Application" class="btn btn-danger btn-link">
                                                <a class="text-danger" href="payrolls.php?feature=DeleteLeaveApplication&elid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                            </button>
                                            <?php
                                        } else {
                                            ?>
                                            <button type="button" rel="tooltip" title="Update Leave Application" class="btn btn-warning btn-link">
                                                <a class="text-warning" href="payrolls.php?feature=EditLeaveApplication&elid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                            </button>
                                            <button type="button" rel="tooltip" title="Delete Leave Application" class="btn btn-danger btn-link">
                                                <a class="text-danger" href="payrolls.php?feature=DeleteLeaveApplication&elid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                            </button>
                                            <?php
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center"><?php echo $row[1] ?></td>
                                    <td><?php echo $row[2] ?></td>
                                    <td><?php echo $row[3] ?></td>
                                    <td class="text-center"><?php echo $row[4] ?></td>
                                    <td class="text-center"><?php 
                                        if ($row[5] == -1) { echo 'Disapproved';
                                        } elseif ($row[5] == 0) { echo 'Pending';
                                        } elseif ($row[5] == 1) { echo 'Approved';
                                        }
                                        ?></td>
                                    <td><?php echo $row[6] ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function ViewLeaveApplication($elid) {

    $sql = "SELECT l.elnum, CONCAT(e.LastName,', ',e.FirstName), lt.lname, 
                DATE_FORMAT(l.ldate, '%b %e, %Y'), l.stats, l.remarks, 
                CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(l.UserDTime, '%b %e, %Y %h:%i %p'),
                CONCAT(u2.LastName,', ',u2.FirstName), DATE_FORMAT(l.ApproveDTime, '%b %e, %Y %h:%i %p')
            FROM employees_leaves l 
                INNER JOIN employees e ON l.EmployeeID = e.EmployeeID
                INNER JOIN leave_types lt ON l.lid = lt.lid 
                INNER JOIN users u ON l.UserID = u.UserID 
                LEFT JOIN users u2 ON l.ApproveID = u2.UserID 
            WHERE l.elid = '$elid'";
    $res = query($sql); 
    $row = fetch_array($res); 
    
    if ($row[4] == -1) {
        $status = 'Disapproved';
    } elseif ($row[4] == 0) {
        $status = 'Pending';
    } elseif ($row[4] == 1) {
        $status = 'Approved'; 
    }

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['AddLeaveApplication']) && $_GET['AddLeaveApplication'] == 1) {
            $message = 'Employee - leave application added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditLeaveApplication']) && $_GET['EditLeaveApplication'] == 1) {
            $message = 'Employee - leave application updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['ApproveLeaveApplication']) && $_GET['ApproveLeaveApplication'] == 1) {
            $message = 'Employee - leave application has been approved / disapproved.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-6">
        <?php
        if ($row[4] == 0) {
            if (validate_feature('EditLeaveApplication') == true) {
                ?>
                &nbsp; &nbsp; 
                <button class="btn btn-warning btn-round">
                    <a class="text-white" href="payrolls.php?feature=EditLeaveApplication&elid=<?php echo $elid ?>"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</a>
                </button>
                <?php
            }

            if (validate_feature('DeleteLeaveApplication') == true) {
                ?>
                &nbsp; &nbsp; 
                <button class="btn btn-danger btn-round">
                    <a class="text-white" href="payrolls.php?feature=DeleteLeaveApplication&elid=<?php echo $elid ?>"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a>
                </button>
                <?php
            }

            if (validate_feature('ApproveLeaveApplication') == true) {
                ?>
                &nbsp; &nbsp; 
                <button class="btn btn-success btn-round">
                    <a class="text-white" href="payrolls.php?feature=ApproveLeaveApplication&elid=<?php echo $elid ?>"><i class="fa fa-check" aria-hidden="true"></i> Approve / <i class="fa fa-times" aria-hidden="true"></i> Disapprove</a>
                </button>
                <?php
            }

        }
        ?>
    </div>
    <div class="col-md-6">
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-success">Leave Application Details</h3>
                </div>
                <div class="card-body">

                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Control No.</td>
                                    <td width="65%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Employee</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Type of Leave</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date of Leave</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td><b><?php echo $status ?></b></td>
                                </tr>
                                <tr>
                                    <td>Remarks</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Updated By</td>
                                    <td><b><?php echo $row[6] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Updated</td>
                                    <td><b><?php echo $row[7] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Approved By</td>
                                    <td><b><?php echo $row[8] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Approved</td>
                                    <td><b><?php echo $row[9] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function AddLeaveApplication() {

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-success">Add Leave Application</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-3 col-form-label">Control No. *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="elnum" <?php if (isset($_GET['elnum'])) { ?>value="<?php echo $_GET['elnum'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Date of Leave *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="ldate" required="true" <?php if (isset($_GET['ldate'])) { ?>value="<?php echo $_GET['ldate'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Type of Leave *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="lid">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT lid, lname FROM leave_types";
                                    $lres = query($sql); 
                                    while ($lrow = fetch_array($lres)) {
                                        if (isset ($_GET['lid'])) {
                                            if ($_GET['lid'] == $lrow[0]) {
                                                ?><option value="<?php echo $lrow[0] ?>" Selected><?php echo $lrow[1] ?></option><?php
                                            } else {
                                                ?><option value="<?php echo $lrow[0] ?>"><?php echo $lrow[1] ?></option><?php
                                            }
                                        } else {
                                            ?><option value="<?php echo $lrow[0] ?>"><?php echo $lrow[1] ?></option><?php
                                        }
                                    }
                                    free_result($lres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Leave Credit *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="credit">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    if (isset ($_GET['credit'])) {
                                        if ($_GET['credit'] == 1) {
                                            ?>
                                            <option value="1" Selected>Full Day</option>
                                            <option value="2">Half-Day AM</option>
                                            <option value="3">Half-Day PM</option>
                                            <?php
                                        } elseif ($_GET['credit'] == 2) {
                                            ?>
                                            <option value="1">Full Day</option>
                                            <option value="2" Selected>Half-Day AM</option>
                                            <option value="3">Half-Day PM</option>
                                            <?php
                                        } elseif ($_GET['credit'] == 3) {
                                            ?>
                                            <option value="1">Full Day</option>
                                            <option value="2">Half-Day AM</option>
                                            <option value="3" Selected>Half-Day PM</option>
                                            <?php
                                        } else {
                                            ?>
                                            <option value="1">Full Day</option>
                                            <option value="2">Half-Day AM</option>
                                            <option value="3">Half-Day PM</option>
                                            <?php
                                            }
                                    } else {
                                        ?>
                                        <option value="1">Full Day</option>
                                        <option value="2">Half-Day AM</option>
                                        <option value="3">Half-Day PM</option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Employee *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="EmployeeID">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        if (isset($_GET['EmployeeID'])) {
                                            if ($_GET['EmployeeID'] == $erow[0]) {
                                                ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                            } else {
                                                ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                            }
                                        } else {
                                            ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                        }
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Remarks</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="remarks" <?php if (isset($_GET['remarks'])) { ?>value="<?php echo $_GET['remarks'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddLeaveApplication" value="1">
                        <button type="submit" class="btn btn-success">Submit Leave Application</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditLeaveApplication($elid) {

    $sql = "SELECT elnum, ldate, lid, credit, EmployeeID, remarks 
            FROM employees_leaves 
            WHERE elid = '$elid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-warning">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-warning">Update Leave Application</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-3 col-form-label">Control No. *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="elnum" value="<?php echo $row[0] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Date of Leave *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="ldate" required="true" value="<?php echo $row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Type of Leave *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="lid">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT lid, lname FROM leave_types";
                                    $lres = query($sql); 
                                    while ($lrow = fetch_array($lres)) {
                                        if ($row[2] == $lrow[0]) {
                                            ?><option value="<?php echo $lrow[0] ?>" Selected><?php echo $lrow[1] ?></option><?php
                                        } else {
                                            ?><option value="<?php echo $lrow[0] ?>"><?php echo $lrow[1] ?></option><?php
                                        }
                                    }
                                    free_result($lres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Leave Credit *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="credit">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    if ($row[3] == 1) {
                                        ?>
                                        <option value="1" Selected>Full Day</option>
                                        <option value="2">Half-Day AM</option>
                                        <option value="3">Half-Day PM</option>
                                        <?php
                                    } elseif ($row[3] == 2) {
                                        ?>
                                        <option value="1">Full Day</option>
                                        <option value="2" Selected>Half-Day AM</option>
                                        <option value="3">Half-Day PM</option>
                                        <?php
                                    } elseif ($row[3] == 3) {
                                        ?>
                                        <option value="1">Full Day</option>
                                        <option value="2">Half-Day AM</option>
                                        <option value="3" Selected>Half-Day PM</option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="1">Full Day</option>
                                        <option value="2">Half-Day AM</option>
                                        <option value="3">Half-Day PM</option>
                                        <?php
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Employee *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="EmployeeID">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        if ($row[4] == $erow[0]) {
                                            ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                        } else {
                                            ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                        }
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Remarks</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="remarks" value="<?php echo $row[5] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="elid" value="<?php echo $elid ?>">
                        <input type="hidden" name="SubmitEditLeaveApplication" value="1">
                        <button type="submit" class="btn btn-warning">Update Leave Application</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeleteLeaveApplication($elid) {

    $sql = "SELECT l.elnum, CONCAT(e.LastName,', ',e.FirstName), 
                lt.lname, DATE_FORMAT(l.ldate, '%m/%d/%Y'), 
                l.stats, l.remarks, CONCAT(u.LastName,', ',u.FirstName), 
                DATE_FORMAT(l.UserDTime, '%m/%d/%Y %h:%i %p')
            FROM employees_leaves l 
                INNER JOIN employees e ON l.EmployeeID = e.EmployeeID
                INNER JOIN leave_types lt ON l.lid = lt.lid
                INNER JOIN users u ON l.UserID = u.UserID
            WHERE elid = '$elid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-danger">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-danger">Delete Leave Application</h3>
                </div>
                <div class="card-body">

                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Control No.</td>
                                    <td width="65%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Employee</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Type of Leave</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date of Leave</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td><b><?php 
                                        if ($row[4] == -1) { echo 'Disapproved';
                                        } elseif ($row[4] == 0) { echo 'Pending';
                                        } elseif ($row[4] == 1) { echo 'Approved';
                                        } ?></b></td>
                                </tr>
                                <tr>
                                    <td>Remarks</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Encoder</td>
                                    <td><b><?php echo $row[6] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Encoded</td>
                                    <td><b><?php echo $row[7] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="elid" value="<?php echo $elid ?>">
                            <input type="hidden" name="SubmitDeleteLeaveApplication" value="1">
                            <button type="submit" class="btn btn-danger">Delete Leave Application</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function ApproveLeaveApplication($elid) {

    $sql = "SELECT l.elnum, CONCAT(e.LastName,', ',e.FirstName), 
                lt.lname, DATE_FORMAT(l.ldate, '%m/%d/%Y'), 
                l.stats, l.remarks 
            FROM employees_leaves l 
                INNER JOIN employees e ON l.EmployeeID = e.EmployeeID
                INNER JOIN leave_types lt ON l.lid = lt.lid
            WHERE elid = '$elid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-success">Approve Leave Application</h3>
                </div>
                <div class="card-body">

                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Control No.</td>
                                    <td width="65%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Employee</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Type of Leave</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date of Leave</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td>
                                        <select class="custom-select" name="stats">
                                            <?php
                                            if ($row[4] == -1) {
                                                ?>
                                                <option value="-1" Selected>Disapprove</option>
                                                <option value="0">Pending</option>
                                                <option value="1">Approve</option>
                                                <?php
                                            } elseif ($row[4] == 0) {
                                                ?>
                                                <option value="-1">Disapprove</option>
                                                <option value="0" Selected>Pending</option>
                                                <option value="1">Approve</option>
                                                <?php
                                            } elseif ($row[4] == 1) {
                                                ?>
                                                <option value="-1">Disapprove</option>
                                                <option value="0">Pending</option>
                                                <option value="1" Selected>Approve</option>
                                                <?php
                                            } else {
                                                ?>
                                                <option value="-1">Disapprove</option>
                                                <option value="0">Pending</option>
                                                <option value="1">Approve</option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Remarks</td>
                                    <td><input class="form-control" type="text" name="remarks" value="<?php echo $row[5] ?>" /></td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="elid" value="<?php echo $elid ?>">
                            <input type="hidden" name="SubmitApproveLeaveApplication" value="1">
                            <button type="submit" class="btn btn-success">Approve Leave Application</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowseLeaveCredits() {

    if (isset ($_GET['gyear'])) {
        $gyear = $_GET['gyear']; 
    } else {
        $sql = "SELECT YEAR(CURDATE())";
        $res = query($sql); 
        $row = fetch_array($res); 
        $gyear = $row[0]; 
    }
    
    // get the current year
    $sql = "SELECT YEAR(CURDATE())";
    $res = query($sql); 
    $row = fetch_array($res); 
    $cyear = $row[0]; 

    // get the leaves matrix for this year
    $sql = "SELECT vacation, sick, incentive, maternity, paternity, parental
            FROM leave_credits WHERE lcyear = '$gyear'";
    $lc_res = query($sql); 
    $lc_num = num_rows($lc_res); 
    if ($lc_num > 0) {
        $lc_row = fetch_array($lc_res); 
        $allowed_vl = $lc_row[0]; 
        $allowed_sl = $lc_row[1]; 
        $allowed_sil = $lc_row[2]; 
        $allowed_ml = $lc_row[3]; 
        $allowed_pl = $lc_row[4]; 
        $allowed_ppl = $lc_row[5]; 
    } else {
        $allowed_vl = 0; 
        $allowed_sl = 0; 
        $allowed_sil = 0; 
        $allowed_ml = 0; 
        $allowed_pl = 0; 
        $allowed_ppl = 0; 
    }
    free_result($lc_res); 

    ?>
    <div class="col-md-12">
        <select class="selectpicker" data-style="btn btn-info btn-round" title="Year" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
            <?php
            for ($i=$cyear; $i>=2019; $i--) {
                if ($gyear == $i) {
                    ?><option value="payrolls.php?feature=BrowseLeaveCredits&gyear=<?php echo $i ?>" Selected><?PHP echo $i ?></option><?PHP
                } else {
                    ?><option value="payrolls.php?feature=BrowseLeaveCredits&gyear=<?php echo $i ?>"><?PHP echo $i ?></option><?PHP
                }
            }
            ?>
        </select>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Leave Credits Monitoring</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th width="16%" rowspan="2">NAME</th>
                                <th width="14%" colspan="2">Vacation Leave</th>
                                <th width="14%" colspan="2">Sick Leave</th>
                                <th width="14%" colspan="2">Service Incentive Leave</th>
                                <th width="14%" colspan="2">Maternity Leave</th>
                                <th width="14%" colspan="2">Paternity Leave</th>
                                <th width="14%" colspan="2">Parental Leave</th>
                            </tr>
                            <tr>
                                <th width="07%">Used</th>
                                <th width="07%">Available</th>
                                <th width="07%">Used</th>
                                <th width="07%">Available</th>
                                <th width="07%">Used</th>
                                <th width="07%">Available</th>
                                <th width="07%">Used</th>
                                <th width="07%">Available</th>
                                <th width="07%">Used</th>
                                <th width="07%">Available</th>
                                <th width="07%">Used</th>
                                <th width="07%">Available</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                    FROM employees 
                                    WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                    ORDER BY LastName, FirstName";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                // get the number of VL
                                $sql = "SELECT COUNT(elid)
                                        FROM employees_leaves
                                        WHERE EmployeeID = '$row[0]' AND lid = 1 AND stats = 1 AND YEAR(ldate) = '$gyear'";
                                $vl_res = query($sql); $vl_row = fetch_array($vl_res); 
                                /*
                                // get the remaining VL
                                $sql = "SELECT SUM(balance)
                                        FROM employees_credits 
                                        WHERE EmployeeID = '$row[0]' AND lid = 1 AND TO_DAYS(lend) >= TO_DAYS(CURDATE())";
                                $rvl_res = query($sql); $rvl_row = fetch_array($rvl_res); 
                                */

                                // get the number of SL
                                $sql = "SELECT COUNT(elid)
                                        FROM employees_leaves
                                        WHERE EmployeeID = '$row[0]' AND lid = 2 AND stats = 1 AND YEAR(ldate) = '$gyear'";
                                $sl_res = query($sql); $sl_row = fetch_array($sl_res); 
                                /*
                                // get the remaining SL
                                $sql = "SELECT SUM(balance)
                                        FROM employees_credits 
                                        WHERE EmployeeID = '$row[0]' AND lid = 2 AND TO_DAYS(lend) >= TO_DAYS(CURDATE())";
                                $rsl_res = query($sql); $rsl_row = fetch_array($rsl_res); 
                                */

                                // get the number of SIL
                                $sql = "SELECT COUNT(elid)
                                        FROM employees_leaves
                                        WHERE EmployeeID = '$row[0]' AND lid = 3 AND stats = 1 AND YEAR(ldate) = '$gyear'";
                                $sil_res = query($sql); $sil_row = fetch_array($sil_res); 
                                /*
                                // get the remaining SIL
                                $sql = "SELECT SUM(balance)
                                        FROM employees_credits 
                                        WHERE EmployeeID = '$row[0]' AND lid = 3 AND TO_DAYS(lend) >= TO_DAYS(CURDATE())";
                                $rsil_res = query($sql); $rsil_row = fetch_array($rsil_res); 
                                */

                                // get the number of Maternity Leave
                                $sql = "SELECT COUNT(elid)
                                        FROM employees_leaves
                                        WHERE EmployeeID = '$row[0]' AND lid = 4 AND stats = 1 AND YEAR(ldate) = '$gyear'";
                                $mal_res = query($sql); $mal_row = fetch_array($mal_res); 
                                /*
                                // get the remaining Maternity Leave
                                $sql = "SELECT SUM(balance)
                                        FROM employees_credits 
                                        WHERE EmployeeID = '$row[0]' AND lid = 4 AND TO_DAYS(lend) >= TO_DAYS(CURDATE())";
                                $rmal_res = query($sql); $rmal_row = fetch_array($rmal_res); 
                                */

                                // get the number of Paternity Leave
                                $sql = "SELECT COUNT(elid)
                                        FROM employees_leaves
                                        WHERE EmployeeID = '$row[0]' AND lid = 5 AND stats = 1 AND YEAR(ldate) = '$gyear'";
                                $pal_res = query($sql); $pal_row = fetch_array($pal_res); 
                                /*
                                // get the remaining Paternity Leave
                                $sql = "SELECT SUM(balance)
                                        FROM employees_credits 
                                        WHERE EmployeeID = '$row[0]' AND lid = 5 AND TO_DAYS(lend) >= TO_DAYS(CURDATE())";
                                $rpal_res = query($sql); $rpal_row = fetch_array($rpal_res); 
                                */

                                // get the number of Parental Leave
                                $sql = "SELECT COUNT(elid)
                                        FROM employees_leaves
                                        WHERE EmployeeID = '$row[0]' AND lid = 6 AND stats = 1 AND YEAR(ldate) = '$gyear'";
                                $par_res = query($sql); $par_row = fetch_array($par_res); 
                                /*
                                // get the remaining Parental Leave
                                $sql = "SELECT SUM(balance)
                                        FROM employees_credits 
                                        WHERE EmployeeID = '$row[0]' AND lid = 6 AND TO_DAYS(lend) >= TO_DAYS(CURDATE())";
                                $rpar_res = query($sql); $rpar_row = fetch_array($rpar_res); 
                                */
                                ?>
                                <tr>
                                    <td><a class="text-primary" href="hris.php?feature=ViewEmployee&EmployeeID=<?php echo $row[0] ?>"><?php echo $row[1] ?></a></td>
                                    <td class="text-right"><?php echo number_format($vl_row[0], 0) ?></td>
                                    <td class="text-right"><?php echo number_format(($allowed_vl - $vl_row[0]), 0) ?></td>
                                    <td class="text-right"><?php echo number_format($sl_row[0], 0) ?></td>
                                    <td class="text-right"><?php echo number_format(($allowed_sl - $sl_row[0]), 0) ?></td>
                                    <td class="text-right"><?php echo number_format($sil_row[0], 0) ?></td>
                                    <td class="text-right"><?php echo number_format(($allowed_sil - $sil_row[0]), 0) ?></td>
                                    <td class="text-right"><?php echo number_format($mal_row[0], 0) ?></td>
                                    <td class="text-right"><?php echo number_format(($allowed_ml - $mal_row[0]), 0) ?></td>
                                    <td class="text-right"><?php echo number_format($pal_row[0], 0) ?></td>
                                    <td class="text-right"><?php echo number_format(($allowed_pl - $pal_row[0]), 0) ?></td>
                                    <td class="text-right"><?php echo number_format($par_row[0], 0) ?></td>
                                    <td class="text-right"><?php echo number_format(($allowed_ppl - $par_row[0]), 0) ?></td>
                                </tr>
                                <?php
                                free_result($vl_res); 
                                //free_result($rvl_res); 
                                free_result($sl_res); 
                                //free_result($rsl_res); 
                                free_result($sil_res); 
                                //free_result($rsil_res); 
                                free_result($mal_res); 
                                //free_result($rmal_res); 
                                free_result($pal_res); 
                                //free_result($rpal_res); 
                                free_result($par_res); 
                                //free_result($rpar_res); 
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <br />
    <div class="col-12">
        <?php
        if (isset ($_GET['AddLeaveCredits']) && $_GET['AddLeaveCredits'] == 1) {
            $message = 'Leave credits added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditLeaveCredits']) && $_GET['EditLeaveCredits'] == 1) {
            $message = 'Leave credits updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['DeleteLeaveCredits']) && $_GET['DeleteLeaveCredits'] == 1) {
            $message = 'Leave credits deleted from the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-12">
        &nbsp; &nbsp; 
        <button class="btn btn-success btn-round">
            <a class="text-white" href="payrolls.php?feature=AddLeaveCredits"><i class="fa fa-plus"></i> Add Leave Credits</a>
        </button>
        </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Leave Credits Matrix</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th width="12.5%"></th>
                                <th width="12.5%">Year</th>
                                <th width="12.5%">Vacation</th>
                                <th width="12.5%">Sick</th>
                                <th width="12.5%">Service Incentive</th>
                                <th width="12.5%">Maternity</th>
                                <th width="12.5%">Paternity</th>
                                <th width="12.5%">Parental</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT lcid, lcyear, vacation, sick, incentive, maternity, paternity, parental
                                    FROM leave_credits 
                                    ORDER BY lcyear DESC"; 
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Update Leave Credit" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="payrolls.php?feature=EditLeaveCredits&lcid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Leave Credit" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="payrolls.php?feature=DeleteLeaveCredits&lcid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td class="text-center"><?php echo $row[1] ?></td>
                                    <td class="text-center"><?php echo $row[2] ?></td>
                                    <td class="text-center"><?php echo $row[3] ?></td>
                                    <td class="text-center"><?php echo $row[4] ?></td>
                                    <td class="text-center"><?php echo $row[5] ?></td>
                                    <td class="text-center"><?php echo $row[6] ?></td>
                                    <td class="text-center"><?php echo $row[7] ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!--
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Leave Credits Created</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th width="08%"></th>
                                <th width="20%">Employee</th>
                                <th width="10%">Leave Type</th>
                                <th width="10%">Leave Created</th>
                                <th width="10%">Validity</th>
                                <th width="08%">Credit</th>
                                <th width="08%">Balance</th>
                                <th width="16%">Updated By</th>
                                <th width="10%">Date Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            /*
                            $sql = "SELECT ec.cid, ec.EmployeeID, CONCAT(e.LastName,', ',e.FirstName), 
                                        l.lname, DATE_FORMAT(ec.lstart, '%m/%d/%Y'), 
                                        DATE_FORMAT(ec.lend, '%m/%d/%Y'), 
                                        ec.credits, ec.balance, CONCAT(u.LastName,', ',u.FirstName), 
                                        DATE_FORMAT(ec.UserDTime, '%m/%d/%Y')
                                    FROM employees_credits ec 
                                        INNER JOIN employees e ON ec.EmployeeID = e.EmployeeID 
                                        INNER JOIN leave_types l ON ec.lid = l.lid 
                                        INNER JOIN users u ON ec.UserID = u.UserID 
                                    ORDER BY ec.lstart DESC, e.LastName, e.FirstName";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <?php
                                        if ($row[6] == $row[7]) {
                                            ?>
                                            <button type="button" rel="tooltip" title="Update Leave Credit" class="btn btn-warning btn-link">
                                                <a class="text-warning" href="payrolls.php?feature=EditLeaveCredit&cid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                            </button>
                                            <button type="button" rel="tooltip" title="Delete Leave Credit" class="btn btn-danger btn-link">
                                                <a class="text-danger" href="payrolls.php?feature=DeleteLeaveCredit&cid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                            </button>
                                            <?php
                                        }
                                        ?>
                                    </td>
                                    <td><a href="employee.php?eid=<?php echo $row[1] ?>"><?php echo $row[2] ?></a></td>
                                    <td><?php echo $row[3] ?></td>
                                    <td class="text-center"><?php echo $row[4] ?></td>
                                    <td class="text-center"><?php echo $row[5] ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[7], 2) ?></td>
                                    <td><?php echo $row[8] ?></td>
                                    <td class="text-center"><?php echo $row[9] ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            */
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    -->
    <?php

}

function AddLeaveCredits() {

    $sql = "SELECT YEAR(CURDATE()), YEAR(DATE_ADD(CURDATE(), INTERVAL 2 YEAR))";
    $res = query($sql); $row = fetch_array($res); 
    $current_year = $row[0]; $max_year = $row[1];

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-success">Add Leave Credits</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Year</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="lcyear" min="2019" max="<?php echo $max_year ?>" step="1" required="true" <?php if (isset($_GET['lcyear'])) { ?>value="<?php echo $_GET['lcyear'] ?>"<?php } else { ?>value="<?php echo $current_year ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Vacation Leave</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="vacation" min="0" max="20" step="1" required="true" <?php if (isset($_GET['vacation'])) { ?>value="<?php echo $_GET['vacation'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Sick Leave</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="sick" min="0" max="20" step="1" required="true" <?php if (isset($_GET['sick'])) { ?>value="<?php echo $_GET['sick'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Service Incentive Leave</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="incentive" min="0" max="20" step="1" required="true" <?php if (isset($_GET['incentive'])) { ?>value="<?php echo $_GET['incentive'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Maternity Leave</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="maternity" min="0" max="20" step="1" required="true" <?php if (isset($_GET['maternity'])) { ?>value="<?php echo $_GET['maternity'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Paternity Leave</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="paternity" min="0" max="20" step="1" required="true" <?php if (isset($_GET['paternity'])) { ?>value="<?php echo $_GET['paternity'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Parental Leave</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="parental" min="0" max="20" step="1" required="true" <?php if (isset($_GET['parental'])) { ?>value="<?php echo $_GET['parental'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddLeaveCredits" value="1">
                        <button type="submit" class="btn btn-success">Submit Leave Credits</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditLeaveCredits() {

    $lcid = $_GET['lcid']; 

    $sql = "SELECT YEAR(CURDATE()), YEAR(DATE_ADD(CURDATE(), INTERVAL 2 YEAR))";
    $yres = query($sql); $yrow = fetch_array($yres); 
    $current_year = $yrow[0]; $max_year = $yrow[1];

    $sql = "SELECT * FROM leave_credits WHERE lcid = '$lcid'";
    $res = query($sql); $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-warning">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-warning">Update Leave Credits</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Year</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="lcyear" required="true" readonly value="<?php echo $row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Vacation Leave</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="vacation" min="0" max="20" step="1" required="true" value="<?php echo $row[2] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Sick Leave</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="sick" min="0" max="20" step="1" required="true" value="<?php echo $row[3] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Service Incentive Leave</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="incentive" min="0" max="20" step="1" required="true" value="<?php echo $row[4] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Maternity Leave</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="maternity" min="0" max="20" step="1" required="true" value="<?php echo $row[5] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Paternity Leave</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="paternity" min="0" max="20" step="1" required="true" value="<?php echo $row[6] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Parental Leave</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="parental" min="0" max="20" step="1" required="true" value="<?php echo $row[7] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="lcid" value="<?php echo $lcid ?>">
                        <input type="hidden" name="SubmitEditLeaveCredits" value="1">
                        <button type="submit" class="btn btn-warning">Update Leave Credits</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeleteLeaveCredits() {

    $lcid = $_GET['lcid'];

    $sql = "SELECT * FROM leave_credits WHERE lcid = '$lcid'";
    $res = query($sql); $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-danger">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-danger">Delete Leave Credits</h3>
                </div>
                <div class="card-body">

                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Year</td>
                                    <td width="65%"><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Vacation Leave</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Sick Leave</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Service Incentive</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Maternity Leave</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Paternity Leave</td>
                                    <td><b><?php echo $row[6] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Parental Leave</td>
                                    <td><b><?php echo $row[7] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="lcid" value="<?php echo $lcid ?>">
                            <input type="hidden" name="SubmitDeleteLeaveCredits" value="1">
                            <button type="submit" class="btn btn-danger">Delete Leave Credits</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowseLoans() {

    if (isset($_GET['tab'])) {
        $tab = $_GET['tab'];
    } else $tab = 1; 

    if ($tab == 1) { $loan_type = 'SSS'; 
    } elseif ($tab == 2) { $loan_type = 'Pag-Ibig'; 
    } elseif ($tab == 3) { $loan_type = 'Company'; 
    } elseif ($tab == 4) { $loan_type = 'Cash Bond'; 
    }

    ?>
    <div class="col-12">
        <?php
        if (isset ($_GET['DeleteLoan']) && $_GET['DeleteLoan'] == 1) {
            $message = 'Employee - loan deleted from the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-12">
        <select class="selectpicker" data-style="btn btn-info btn-round" title="Filter By" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
            <?php
            if ($tab == 1) {
                ?>
                <option value="payrolls.php?feature=BrowseLoans&tab=1" Selected>SSS Loans</option>
                <option value="payrolls.php?feature=BrowseLoans&tab=2">Pag-Ibig Loans</option>
                <option value="payrolls.php?feature=BrowseLoans&tab=3">Company Loans</option>
                <option value="payrolls.php?feature=BrowseLoans&tab=4">Cash Bond Loans</option>
                <?php
            } elseif ($tab == 2) {
                ?>
                <option value="payrolls.php?feature=BrowseLoans&tab=1">SSS Loans</option>
                <option value="payrolls.php?feature=BrowseLoans&tab=2" Selected>Pag-Ibig Loans</option>
                <option value="payrolls.php?feature=BrowseLoans&tab=3">Company Loans</option>
                <option value="payrolls.php?feature=BrowseLoans&tab=4">Cash Bond Loans</option>
                <?php
            } elseif ($tab == 3) {
                ?>
                <option value="payrolls.php?feature=BrowseLoans&tab=1">SSS Loans</option>
                <option value="payrolls.php?feature=BrowseLoans&tab=2">Pag-Ibig Loans</option>
                <option value="payrolls.php?feature=BrowseLoans&tab=3" Selected>Company Loans</option>
                <option value="payrolls.php?feature=BrowseLoans&tab=4">Cash Bond Loans</option>
                <?php
            } elseif ($tab == 4) {
                ?>
                <option value="payrolls.php?feature=BrowseLoans&tab=1">SSS Loans</option>
                <option value="payrolls.php?feature=BrowseLoans&tab=2">Pag-Ibig Loans</option>
                <option value="payrolls.php?feature=BrowseLoans&tab=3">Company Loans</option>
                <option value="payrolls.php?feature=BrowseLoans&tab=4" Selected>Cash Bond Loans</option>
                <?php
            }
            ?>
        </select>
        &nbsp; &nbsp; &nbsp; 
        <button class="btn btn-success btn-round">
            <a class="text-white" href="payrolls.php?feature=AddLoan"><i class="fa fa-plus"></i> Add Loan</a>
        </button>
    </div>
    <br />

    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-calendar" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>"><?php echo $loan_type ?> Loans</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th width="10%"></th>
                                <th width="10%">Reference No</th>
                                <th width="08%">Loan Date</th>
                                <th width="15%">Employee</th>
                                <th width="15%">Description</th>
                                <th width="08%">Amount</th>
                                <th width="10%">Amortization</th>
                                <th width="08%">Start</th>
                                <th width="08%">End</th>
                                <th width="08%">Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT l.lid, l.lnum, DATE_FORMAT(l.ldate, '%b %e, %Y'), l.EmployeeID, 
                                        CONCAT(e.LastName,', ',e.FirstName), l.ldesc, l.amount, l.amortization, 
                                        DATE_FORMAT(l.start_date, '%b %e, %Y'), DATE_FORMAT(l.end_date, '%b %e, %Y'), l.balance
                                    FROM employees_loans l INNER JOIN employees e ON l.EmployeeID = e.EmployeeID
                                    WHERE l.agency = '$tab' 
                                    ORDER BY l.ldate DESC";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="View Loan" class="btn btn-info btn-link">
                                            <a class="text-info" href="payrolls.php?feature=ViewLoan&lid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Update Loan" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="payrolls.php?feature=EditLoan&lid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Loan" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="payrolls.php?feature=DeleteLoan&lid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td class="td-actions text-center"><?php echo $row[1] ?></td>
                                    <td class="td-actions text-center"><?php echo $row[2] ?></td>
                                    <td><a class="text-info" href="hris.php?feature=ViewEmployee&EmployeeID=<?php echo $row[3] ?>"><?php echo $row[4] ?></a></td>
                                    <td><?php echo $row[5] ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[7], 2) ?></td>
                                    <td class="td-actions text-center"><?php echo $row[8] ?></td>
                                    <td class="td-actions text-center"><?php echo $row[9] ?></td>
                                    <td class="text-right"><?php echo number_format($row[10], 2) ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function ViewLoan($lid) {

    $sql = "SELECT DATE_FORMAT(l.ldate, '%b %e, %Y'), l.lnum, 
                CONCAT(e.LastName,', ',e.FirstName), l.agency, l.ldesc, 
                l.amount, l.interest, l.amortization, DATE_FORMAT(l.start_date, '%M, %Y'), 
                DATE_FORMAT(l.end_date, '%M, %Y'), CONCAT(u.LastName,', ',u.FirstName), 
                DATE_FORMAT(l.UserDTime, '%b %e, %Y %h:%i %p')
            FROM employees_loans l 
                INNER JOIN employees e ON l.EmployeeID = e.EmployeeID
                INNER JOIN users u ON l.UserID = u.UserID 
            WHERE l.lid = '$lid'";
    $res = query($sql); 
    $row = fetch_array($res); 
    
    if ($row[3] == 1) { $source = 'Social Security System'; 
    } elseif ($row[3] == 2) { $source = 'Home Development Mutual Fund'; 
    } elseif ($row[3] == 3) { $source = 'Company'; 
    } elseif ($row[3] == 4) { $source = 'Cash Bond'; 
    }

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['AddLoan']) && $_GET['AddLoan'] == 1) {
            $message = 'Employee - loan added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditLoan']) && $_GET['EditLoan'] == 1) {
            $message = 'Employee - loan updated in the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-6">
        <?php
        if (validate_feature('EditLoan') == true) {
            ?>
            &nbsp; &nbsp; 
            <button class="btn btn-warning btn-round">
                <a class="text-white" href="payrolls.php?feature=EditLoan&lid=<?php echo $lid ?>"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</a>
            </button>
            <?php
        }
        if (validate_feature('DeleteLoan') == true) {
            ?>
            &nbsp; &nbsp; 
            <button class="btn btn-danger btn-round">
                <a class="text-white" href="payrolls.php?feature=DeleteLoan&lid=<?php echo $lid ?>"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a>
            </button>
            <?php
        }
        ?>
    </div>
    <div class="col-md-6">
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-success">Loan Details</h3>
                </div>
                <div class="card-body">

                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Date of Loan</td>
                                    <td width="65%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Reference Number</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Employee</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Source of Loan</td>
                                    <td><b><?php echo $source ?></b></td>
                                </tr>
                                <tr>
                                    <td>Description</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Loaned Amount</td>
                                    <td><b><?php echo number_format($row[5], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Interest</td>
                                    <td><b><?php echo number_format($row[6], 0) ?>%</b></td>
                                </tr>
                                <tr>
                                    <td>Monthly Amortization</td>
                                    <td><b><?php echo number_format($row[7], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Start of Amortization</td>
                                    <td><b><?php echo $row[8] ?></b></td>
                                </tr>
                                <tr>
                                    <td>End of Amortization</td>
                                    <td><b><?php echo $row[9] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Last Updated By</td>
                                    <td><b><?php echo $row[10] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Last Updated</td>
                                    <td><b><?php echo $row[11] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php
    $sql = "SELECT DATE_FORMAT(ep.ldate, '%b %e, %Y'), 
                CONCAT(DATE_FORMAT(c.CycleStart, '%b %e, %Y'),' to ',DATE_FORMAT(c.CycleEnd, '%b %e, %Y')), 
                p.pid, ep.amount, CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(ep.UserDTime, '%b %e, %Y')
            FROM employees_payments ep 
                INNER JOIN payrolls_details d ON ep.did = d.did 
                INNER JOIN payrolls p ON d.pid = p.pid 
                INNER JOIN payrolls_cycles c ON p.CycleID = c.CycleID 
                INNER JOIN users u ON ep.UserID = u.UserID 
            WHERE ep.lid = '$lid'";
    $pres = query($sql); $pnum = num_rows($pres); 

    if ($pnum > 0) {
        ?>
        <br />
        <div class="col-md-12">
            <div class="card">
                <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Payments Made</h3>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <thead>
                                <tr>
                                    <th width="16%">Payment Date</th>
                                    <th width="20%">Payroll Period</th>
                                    <th width="16%">Payroll</th>
                                    <th width="16%">Amount</th>
                                    <th width="16%">Updated By</th>
                                    <th width="16%">Date Updated</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                while ($prow = fetch_array($pres)) {
                                    ?>
                                    <tr>
                                        <td class="td-actions text-center"><?php echo $prow[0] ?></td>
                                        <td class="td-actions text-center"><?php echo $prow[1] ?></td>
                                        <td class="td-actions text-center"><a target="new" href="payrolls.php?feature=ViewPayroll&pid=<?php echo $prow[2] ?>">Payroll #<?php echo $prow[2] ?></a></td>
                                        <td class="text-right"><?php echo number_format($prow[3], 2) ?></td>
                                        <td class="td-actions text-center"><?php echo $prow[4] ?></td>
                                        <td class="td-actions text-center"><?php echo $prow[5] ?></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

}

function AddLoan() {

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-success">Add Loan</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-3 col-form-label">Control No. *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="lnum" required="true" <?php if (isset($_GET['lnum'])) { ?>value="<?php echo $_GET['lnum'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Date of Loan *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="ldate" required="true" <?php if (isset($_GET['ldate'])) { ?>value="<?php echo $_GET['ldate'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Source of Loan *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="agency">
                                    <?php
                                    if (isset ($_GET['agency'])) {
                                        if ($_GET['agency'] == 1) {
                                            ?>
                                            <option value="0">--- Select ---</option>
                                            <option value="1" Selected>Social Security Systems</option>
                                            <option value="2">Home Development Mutual Fund</option>
                                            <option value="3">Company</option>
                                            <option value="4">Cash Bond</option>
                                            <?php
                                        } elseif ($_GET['agency'] == 2) {
                                            ?>
                                            <option value="0">--- Select ---</option>
                                            <option value="1">Social Security Systems</option>
                                            <option value="2" Selected>Home Development Mutual Fund</option>
                                            <option value="3">Company</option>
                                            <option value="4">Cash Bond</option>
                                            <?php
                                        } elseif ($_GET['agency'] == 3) {
                                            ?>
                                            <option value="0">--- Select ---</option>
                                            <option value="1">Social Security Systems</option>
                                            <option value="2">Home Development Mutual Fund</option>
                                            <option value="3" Selected>Company</option>
                                            <option value="4">Cash Bond</option>
                                            <?php
                                        } elseif ($_GET['agency'] == 4) {
                                            ?>
                                            <option value="0">--- Select ---</option>
                                            <option value="1">Social Security Systems</option>
                                            <option value="2">Home Development Mutual Fund</option>
                                            <option value="3">Company</option>
                                            <option value="4" Selected>Cash Bond</option>
                                            <?php
                                        } else {
                                            ?>
                                            <option value="0">--- Select ---</option>
                                            <option value="1">Social Security Systems</option>
                                            <option value="2">Home Development Mutual Fund</option>
                                            <option value="3">Company</option>
                                            <option value="4">Cash Bond</option>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1">Social Security Systems</option>
                                        <option value="2">Home Development Mutual Fund</option>
                                        <option value="3">Company</option>
                                        <option value="4">Cash Bond</option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Loan Description *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ldesc" required="true" <?php if (isset($_GET['ldesc'])) { ?>value="<?php echo $_GET['ldesc'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Employee *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="EmployeeID">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        if (isset($_GET['EmployeeID'])) {
                                            if ($_GET['EmployeeID'] == $erow[0]) {
                                                ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                            } else {
                                                ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                            }
                                        } else {
                                            ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                        }
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Amount of Loan *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="amount" required="true" <?php if (isset($_GET['amount'])) { ?>value="<?php echo $_GET['amount'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Months to Pay *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="nmonths" min="1" max="60" step="1" required="true" <?php if (isset($_GET['nmonths'])) { ?>value="<?php echo $_GET['nmonths'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Start of Payment *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="start_date" required="true" <?php if (isset($_GET['start_date'])) { ?>value="<?php echo $_GET['start_date'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">End of Payment *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="end_date" required="true" <?php if (isset($_GET['end_date'])) { ?>value="<?php echo $_GET['end_date'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Interest *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="interest" min="1" max="60" step="1" required="true" <?php if (isset($_GET['interest'])) { ?>value="<?php echo $_GET['interest'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddLoan" value="1">
                        <button type="submit" class="btn btn-success">Submit Loan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditLoan($lid) {

    $sql = "SELECT lnum, ldate, agency, ldesc, EmployeeID, amount, nmonths, start_date, end_date, interest 
            FROM employees_loans 
            WHERE lid = '$lid'";
    $res = query($sql); 
    $row = fetch_array($res); 
    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-warning">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-warning">Update Loan</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-3 col-form-label">Reference No. *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" required="true" name="lnum" value="<?php echo $row[0] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Date of Loan *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="ldate" required="true" value="<?php echo $row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Source of Loan *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="agency">
                                    <?php
                                    if ($row[2] == 1) {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1" Selected>Social Security Systems</option>
                                        <option value="2">Home Development Mutual Fund</option>
                                        <option value="3">Company</option>
                                        <option value="4">Cash Bond</option>
                                        <?php
                                    } elseif ($row[2] == 2) {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1">Social Security Systems</option>
                                        <option value="2" Selected>Home Development Mutual Fund</option>
                                        <option value="3">Company</option>
                                        <option value="4">Cash Bond</option>
                                        <?php
                                    } elseif ($row[2] == 3) {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1">Social Security Systems</option>
                                        <option value="2">Home Development Mutual Fund</option>
                                        <option value="3" Selected>Company</option>
                                        <option value="4">Cash Bond</option>
                                        <?php
                                    } elseif ($row[2] == 4) {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1">Social Security Systems</option>
                                        <option value="2">Home Development Mutual Fund</option>
                                        <option value="3">Company</option>
                                        <option value="4" Selected>Cash Bond</option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1">Social Security Systems</option>
                                        <option value="2">Home Development Mutual Fund</option>
                                        <option value="3">Company</option>
                                        <option value="4">Cash Bond</option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Loan Description *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ldesc" required="true" value="<?php echo $row[3] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Employee *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="EmployeeID">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        if ($row[4] == $erow[0]) {
                                            ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                        } else {
                                            ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                        }
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Amount of Loan *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="amount" required="true" value="<?php echo $row[5] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Months to Pay *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="nmonths" min="1" max="60" step="1" required="true" value="<?php echo $row[6] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Start of Payment *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="start_date" required="true" <?php if (isset($_GET['start_date'])) { ?>value="<?php echo $_GET['start_date'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">End of Payment *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="end_date" required="true" <?php if (isset($_GET['end_date'])) { ?>value="<?php echo $_GET['end_date'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Interest *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="interest" min="1" max="60" step="1" required="true" <?php if (isset($_GET['interest'])) { ?>value="<?php echo $_GET['interest'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="lid" value="<?php echo $lid ?>">
                        <input type="hidden" name="SubmitEditLoan" value="1">
                        <button type="submit" class="btn btn-warning">Update Loan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeleteLoan($lid) {

    $sql = "SELECT DATE_FORMAT(l.ldate, '%b %e, %Y'), l.lnum, 
                CONCAT(e.LastName,', ',e.FirstName), l.agency, l.ldesc, 
                l.amount, l.interest, l.amortization, DATE_FORMAT(l.start_date, '%M, %Y'), 
                DATE_FORMAT(l.end_date, '%M, %Y'), CONCAT(u.LastName,', ',u.FirstName), 
                DATE_FORMAT(l.UserDTime, '%b %e, %Y %h:%i %p')
            FROM employees_loans l 
                INNER JOIN employees e ON l.EmployeeID = e.EmployeeID
                INNER JOIN users u ON l.UserID = u.UserID 
            WHERE l.lid = '$lid'";
    $res = query($sql); 
    $row = fetch_array($res); 
    
    if ($row[3] == 1) { $source = 'Social Security System'; 
    } elseif ($row[3] == 2) { $source = 'Home Development Mutual Fund'; 
    } elseif ($row[3] == 3) { $source = 'Company'; 
    } elseif ($row[3] == 4) { $source = 'Cash Bond'; 
    }

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-danger">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-danger">Delete Loan</h3>
                </div>
                <div class="card-body">

                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Date of Loan</td>
                                    <td width="65%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Reference Number</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Employee</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Source of Loan</td>
                                    <td><b><?php echo $source ?></b></td>
                                </tr>
                                <tr>
                                    <td>Description</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Loaned Amount</td>
                                    <td><b><?php echo number_format($row[5], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Interest</td>
                                    <td><b><?php echo number_format($row[6], 0) ?>%</b></td>
                                </tr>
                                <tr>
                                    <td>Monthly Amortization</td>
                                    <td><b><?php echo number_format($row[7], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Start of Amortization</td>
                                    <td><b><?php echo $row[8] ?></b></td>
                                </tr>
                                <tr>
                                    <td>End of Amortization</td>
                                    <td><b><?php echo $row[9] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Last Updated By</td>
                                    <td><b><?php echo $row[10] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Last Updated</td>
                                    <td><b><?php echo $row[11] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="lid" value="<?php echo $lid ?>">
                            <input type="hidden" name="SubmitDeleteLoan" value="1">
                            <button type="submit" class="btn btn-danger">Delete Loan</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowseBenefits() {

    ?>
    <div class="col-md-12">
        <?php
        if (isset ($_GET['AddBenefit']) && $_GET['AddBenefit'] == 1) {
            $message = 'Employee - benefits added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditBenefit']) && $_GET['EditBenefit'] == 1) {
            $message = 'Employee - benefits updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['DeleteBenefit']) && $_GET['DeleteBenefit'] == 1) {
            $message = 'Employee - benefits deleted from the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="payrolls.php?feature=AddBenefit"><i class="fa fa-plus"></i> Add Employee-Benefit</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="material-icons">account_balance</i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Employee - Benefits</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="09%"></th>
                            <th width="16%">Benefit</th>
                            <th width="16%">Employee</th>
                            <th width="10%">Amount</th>
                            <th width="09%">Given Full</th>
                            <th width="09%">Start</th>
                            <th width="09%">End</th>
                            <th width="12%">Updated By</th>
                            <th width="10%">Date Updated</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT eb.eaid, b.benefit, CONCAT(e.Lastname,', ',e.FirstName), eb.ebenefit, 
                                        eb.given_full, DATE_FORMAT(eb.bstart, '%m/%d/%Y'), DATE_FORMAT(eb.bend, '%m/%d/%Y'), 
                                        CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(eb.UserDTime, '%m/%d/%Y')
                                    FROM employees_benefits eb 
                                        INNER JOIN benefits b ON eb.bid = b.bid 
                                        INNER JOIN employees e ON eb.EmployeeID = e.EmployeeID
                                        INNER JOIN users u ON eb.UserID = u.UserID
                                    ORDER BY eb.bend DESC";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Edit Benefit" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="payrolls.php?feature=EditBenefit&eaid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Benefit" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="payrolls.php?feature=DeleteBenefit&eaid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td><?php echo $row[1] ?></td>
                                    <td><?php echo $row[2] ?></td>
                                    <td class="text-right"><?php echo number_format($row[3], 2) ?></td>
                                    <td class="text-center"><?php echo $row[4] == 1 ? 'Yes' : 'Attendance-based' ?></td>
                                    <td class="text-center"><?php echo $row[5] ?></td>
                                    <td class="text-center"><?php echo $row[6] ?></td>
                                    <td><?php echo $row[7] ?></td>
                                    <td class="text-center"><?php echo $row[8] ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function AddBenefit() {

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-success">Add Employee - Benefit</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-3 col-form-label">Type of Benefit *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="bid">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT bid, btype, benefit FROM benefits ORDER BY btype, benefit"; 
                                    $bres = query($sql); 
                                    while ($brow = fetch_array($bres)) {
                                        if ($brow[1] == 1) { $btype = ''; 
                                        } elseif ($brow[1] == 2) { $btype = 'De Minimis - '; 
                                        }
                                        if (isset ($_GET['bid'])) {
                                            if ($_GET['bid'] == $brow[0]) {
                                                ?><option value="<?php echo $brow[0] ?>" Selected><?php echo $btype.$brow[2] ?></option><?php
                                            } else {
                                                ?><option value="<?php echo $brow[0] ?>"><?php echo $btype.$brow[2] ?></option><?php
                                            }
                                        } else {
                                            ?><option value="<?php echo $brow[0] ?>"><?php echo $btype.$brow[2] ?></option><?php
                                        }
                                    }
                                    free_result($bres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Employee *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="EmployeeID">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        if (isset($_GET['EmployeeID'])) {
                                            if ($_GET['EmployeeID'] == $erow[0]) {
                                                ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                            } else {
                                                ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                            }
                                        } else {
                                            ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                        }
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Amount of Benefit *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="ebenefit" required="true" <?php if (isset($_GET['ebenefit'])) { ?>value="<?php echo $_GET['ebenefit'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Given in Full? *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="given_full">
                                    <option value="0">No. Attendance-based.</option>
                                    <option value="1">Yes. Given in full</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Start of Benefit *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="bstart" required="true" <?php if (isset($_GET['bstart'])) { ?>value="<?php echo $_GET['bstart'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">End of Benefit *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="bend" required="true" <?php if (isset($_GET['bend'])) { ?>value="<?php echo $_GET['bend'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddBenefit" value="1">
                        <button type="submit" class="btn btn-success">Submit Employee - Benefit</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditBenefit($eaid) {

    $sql = "SELECT bid, EmployeeID, ebenefit, given_full, bstart, bend 
            FROM employees_benefits 
            WHERE eaid = '$eaid'";
    $res = query($sql); $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-warning">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-warning">Update Employee - Benefit</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-3 col-form-label">Type of Benefit *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="bid">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT bid, btype, benefit FROM benefits ORDER BY btype, benefit"; 
                                    $bres = query($sql); 
                                    while ($brow = fetch_array($bres)) {
                                        if ($brow[1] == 1) { $btype = ''; 
                                        } elseif ($brow[1] == 2) { $btype = 'De Minimis - '; 
                                        }
                                        if ($row[0] == $brow[0]) {
                                            ?><option value="<?php echo $brow[0] ?>" Selected><?php echo $btype.$brow[2] ?></option><?php
                                        } else {
                                            ?><option value="<?php echo $brow[0] ?>"><?php echo $btype.$brow[2] ?></option><?php
                                        }
                                    }
                                    free_result($bres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Employee *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="EmployeeID">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        if ($row[1] == $erow[0]) {
                                            ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                        } else {
                                            ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                        }
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Amount of Benefit *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="ebenefit" required="true" value="<?php echo $row[2] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Given in Full? *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="given_full">
                                    <?php
                                    if ($row[3] == 0) {
                                        ?>
                                        <option value="0" Selected>No. Attendance-based.</option>
                                        <option value="1">Yes. Given in full</option>
                                        <?php
                                    } elseif ($row[3] == 1) {
                                        ?>
                                        <option value="0">No. Attendance-based.</option>
                                        <option value="1" Selected>Yes. Given in full</option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="0">No. Attendance-based.</option>
                                        <option value="1">Yes. Given in full</option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Start of Benefit *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="bstart" required="true" value="<?php echo $row[4] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">End of Benefit *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="bend" required="true" value="<?php echo $row[5] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="eaid" value="<?php echo $eaid ?>">
                        <input type="hidden" name="SubmitEditBenefit" value="1">
                        <button type="submit" class="btn btn-warning">Update Employee - Benefit</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeleteBenefit($eaid) {

    $sql = "SELECT b.btype, b.benefit, CONCAT(e.LastName,', ',e.FirstName), eb.ebenefit, 
                eb.given_full, DATE_FORMAT(eb.bstart, '%b %e, %Y'), DATE_FORMAT(eb.bend, '%b %e, %Y'), 
                CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(eb.UserDTime, '%b %e, %Y')
            FROM employees_benefits eb 
                INNER JOIN benefits b ON eb.bid = b.bid 
                INNER JOIN employees e ON eb.EmployeeID = e.EmployeeID 
                INNER JOIN users u ON eb.UserID = u.UserID 
            WHERE eb.eaid = '$eaid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    if ($row[0] == 1) { $btype = ''; 
    } elseif ($row[0] == 2) { $btype = 'De Minimis - '; 
    }

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-danger">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-danger">Delete Employee-Benefit</h3>
                </div>
                <div class="card-body">

                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Type of Benefit</td>
                                    <td width="65%"><b><?php echo $btype.$row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Employee</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Amount of Benefit</td>
                                    <td><b><?php echo number_format($row[3], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Given in Full?</td>
                                    <td><b><?php echo $row[4] == 1 ? 'Yes. Given in full.' : 'No. Attendance-based.' ?></b></td>
                                </tr>
                                <tr>
                                    <td>Start of Benefit</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>End of Benefit</td>
                                    <td><b><?php echo $row[6] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Updated By</td>
                                    <td><b><?php echo $row[7] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Updated</td>
                                    <td><b><?php echo $row[8] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="eaid" value="<?php echo $eaid ?>">
                            <input type="hidden" name="SubmitDeleteBenefit" value="1">
                            <button type="submit" class="btn btn-danger">Delete Benefit</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowseAdjustments() {

    ?>
    <div class="col-12">
        <?php
        if (isset ($_GET['AddAdjustment']) && $_GET['AddAdjustment'] == 1) {
            $message = 'Payroll adjustment inserted into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditAdjustment']) && $_GET['EditAdjustment'] == 1) {
            $message = 'Payroll adjustment updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['DeleteAdjustment']) && $_GET['DeleteAdjustment'] == 1) {
            $message = 'Payroll adjustment deleted from the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="payrolls.php?feature=AddAdjustment"><i class="fa fa-plus"></i> Add Adjustment</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Adjustments / Cash Bonds</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="10%"></th>
                            <th width="15%">Cycle</th>
                            <th width="15%">Employee</th>
                            <th width="10%">Adjustment</th>
                            <th width="10%">Cash Bond</th>
                            <th width="10%">HDMF MP2</th>
                            <th width="30%">Remarks</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT a.PAID, CONCAT(DATE_FORMAT(c.CycleStart, '%m/%d/%y'), ' - ', DATE_FORMAT(c.CycleEnd, '%m/%d/%y')),
                                        CONCAT(e.LastName,', ',e.FirstName), a.adjustment, a.cash_bond, a.mp2, a.remarks 
                                    FROM payrolls_adjustments a 
                                        INNER JOIN payrolls_cycles c ON a.CycleID = c.CycleID 
                                        INNER JOIN employees e ON a.EmployeeID = e.EmployeeID 
                                    ORDER BY c.CycleStart DESC";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="View Adjustment" class="btn btn-info btn-link">
                                            <a class="text-info" href="payrolls.php?feature=ViewAdjustment&PAID=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Update Adjustment" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="payrolls.php?feature=EditAdjustment&PAID=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Adjustment" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="payrolls.php?feature=DeleteAdjustment&PAID=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td class="text-center"><?php echo $row[1] ?></td>
                                    <td><?php echo $row[2] ?></td>
                                    <td class="text-right"><?php echo number_format($row[3], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[4], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[5], 2) ?></td>
                                    <td><?php echo $row[6] ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function ViewAdjustment($PAID) {

    $sql = "SELECT CONCAT(DATE_FORMAT(c.CycleStart, '%m/%d/%y'), ' - ', DATE_FORMAT(c.CycleEnd, '%m/%d/%y')),
                CONCAT(e.LastName,', ',e.FirstName), a.adjustment, a.cash_bond, a.mp2, a.remarks, 
                CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(a.UserDTime, '%m/%d/%y %h:%i%p')
            FROM payrolls_adjustments a 
                INNER JOIN payrolls_cycles c ON a.CycleID = c.CycleID 
                INNER JOIN employees e ON a.EmployeeID = e.EmployeeID 
                INNER JOIN users u ON a.UserID = u.UserID 
            WHERE a.PAID = '$PAID'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <div class="card ">
            <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
                <div class="card-icon">
                    <i class="material-icons">account_balance</i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Adjustment / Cash Bond / MP2</h3>
            </div>
            <div class="card-body">

                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <tbody>
                            <tr>
                                <td width="35%">Payroll Cycle</td>
                                <td width="65%"><b><?php echo $row[0] ?></b></td>
                            </tr>
                            <tr>
                                <td>Employee</td>
                                <td><b><?php echo $row[1] ?></b></td>
                            </tr>
                            <tr>
                                <td>Adjustment</td>
                                <td><b><?php echo number_format($row[2], 2) ?></b></td>
                            </tr>
                            <tr>
                                <td>Cash Bond</td>
                                <td><b><?php echo number_format($row[3], 2) ?></b></td>
                            </tr>
                            <tr>
                                <td>HDMF MP2</td>
                                <td><b><?php echo number_format($row[4], 2) ?></b></td>
                            </tr>
                            <tr>
                                <td>Remarks</td>
                                <td><b><?php echo $row[5] ?></b></td>
                            </tr>
                            <tr>
                                <td>Updated By</td>
                                <td><b><?php echo $row[6] ?></b></td>
                            </tr>
                            <tr>
                                <td>Date Updated</td>
                                <td><b><?php echo $row[7] ?></b></td>
                            </tr>
                        <tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
    <?php

}

function AddAdjustment() {

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-success">Add Adjustment / Cash Bond</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Cycle *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="CycleID">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT CycleID, CONCAT(DATE_FORMAT(CycleStart, '%m/%d/%y'), ' - ', DATE_FORMAT(CycleEnd, '%m/%d/%y'))
                                            FROM payrolls_cycles 
                                            ORDER BY CycleStart DESC";
                                    $cres = query($sql); 
                                    while ($crow = fetch_array($cres)) {
                                        if (isset($_GET['CycleID'])) {
                                            if ($_GET['CycleID'] == $crow[0]) {
                                                ?><option value="<?php echo $crow[0] ?>" Selected><?php echo $crow[1] ?></option><?php
                                            } else {
                                                ?><option value="<?php echo $crow[0] ?>"><?php echo $crow[1] ?></option><?php
                                            }
                                        } else {
                                            ?><option value="<?php echo $crow[0] ?>"><?php echo $crow[1] ?></option><?php
                                        }
                                    }
                                    free_result($cres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="EmployeeID">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        if (isset($_GET['EmployeeID'])) {
                                            if ($_GET['EmployeeID'] == $erow[0]) {
                                                ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                            } else {
                                                ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                            }
                                        } else {
                                            ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                        }
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Adjustment </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" step="any" name="adjustment" required="true" <?php if (isset($_GET['adjustment'])) { ?>value="<?php echo $_GET['adjustment'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Cash Bond</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" step="any" name="cash_bond" required="true" <?php if (isset($_GET['cash_bond'])) { ?>value="<?php echo $_GET['cash_bond'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">HDMF MP2</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" step="any" name="mp2" required="true" <?php if (isset($_GET['mp2'])) { ?>value="<?php echo $_GET['mp2'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Remarks *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="remarks" required="true" <?php if (isset($_GET['remarks'])) { ?>value="<?php echo $_GET['remarks'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddAdjustment" value="1">
                        <button type="submit" class="btn btn-success">Submit Adjustment / Cash Bond</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditAdjustment($PAID) {

    $sql = "SELECT CycleID, EmployeeID, adjustment, cash_bond, mp2, remarks FROM payrolls_adjustments WHERE PAID = '$PAID'";
    $res = query($sql); 
    $row = fetch_array($res); 
    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-warning">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-warning">Update Adjustment / Cash Bond</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Cycle *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="CycleID">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT CycleID, CONCAT(DATE_FORMAT(CycleStart, '%m/%d/%y'), ' - ', DATE_FORMAT(CycleEnd, '%m/%d/%y'))
                                            FROM payrolls_cycles 
                                            ORDER BY CycleStart DESC";
                                    $cres = query($sql); 
                                    while ($crow = fetch_array($cres)) {
                                        if ($row[0] == $crow[0]) {
                                            ?><option value="<?php echo $crow[0] ?>" Selected><?php echo $crow[1] ?></option><?php
                                        } else {
                                            ?><option value="<?php echo $crow[0] ?>"><?php echo $crow[1] ?></option><?php
                                        }
                                    }
                                    free_result($cres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="EmployeeID">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        if ($row[1] == $erow[0]) {
                                            ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                        } else {
                                            ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                        }
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Adjustment </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" step="any" name="adjustment" required="true" value="<?php echo $row[2] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Cash Bond </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" step="any" name="cash_bond" required="true" value="<?php echo $row[3] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">HDMF MP2</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" step="any" name="mp2" required="true" value="<?php echo $row[4] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Remarks *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="remarks" required="true" value="<?php echo $row[5] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="PAID" value="<?php echo $PAID ?>">
                        <input type="hidden" name="SubmitEditAdjustment" value="1">
                        <button type="submit" class="btn btn-warning">Update Adjustment / Cash Bond</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeleteAdjustment($PAID) {

    $sql = "SELECT CONCAT(DATE_FORMAT(c.CycleStart, '%m/%d/%y'), ' - ', DATE_FORMAT(c.CycleEnd, '%m/%d/%y')),
                CONCAT(e.LastName,', ',e.FirstName), a.adjustment, a.cash_bond, a.mp2, a.remarks, 
                CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(a.UserDTime, '%m/%d/%y %h:%i%p')
            FROM payrolls_adjustments a 
                INNER JOIN payrolls_cycles c ON a.CycleID = c.CycleID 
                INNER JOIN employees e ON a.EmployeeID = e.EmployeeID 
                INNER JOIN users u ON a.UserID = u.UserID 
            WHERE a.PAID = '$PAID'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-danger">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-danger">Delete Adjustment / Cash Bond</h3>
                </div>
                <div class="card-body">

                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Payroll Cycle</td>
                                    <td width="65%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Employee</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Adjustment</td>
                                    <td><b><?php echo number_format($row[2], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Cash Bond</td>
                                    <td><b><?php echo number_format($row[3], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>HDMF MP2</td>
                                    <td><b><?php echo number_format($row[4], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Remarks</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Updated By</td>
                                    <td><b><?php echo $row[6] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Updated</td>
                                    <td><b><?php echo $row[7] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="PAID" value="<?php echo $PAID ?>">
                            <input type="hidden" name="SubmitDeleteAdjustment" value="1">
                            <button type="submit" class="btn btn-danger">Delete Adjustment / Cash Bond</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowseDisbursements() {

    ?>
    <div class="col-md-12">
        <?php
        if (isset ($_GET['DeleteDisbursement']) && $_GET['DeleteDisbursement'] == 1) {
            $message = 'Employee - disbursement deleted from the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="payrolls.php?feature=AddDisbursement"><i class="fa fa-plus"></i> Add Disbursement</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Disbursements</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="10%"></th>
                            <th width="10%">Control No</th>
                            <th width="08%">Date</th>
                            <th width="15%">Employee</th>
                            <th width="24%">Disbursement Types</th>
                            <th width="08%">Total</th>
                            <th width="15%">Updated By</th>
                            <th width="10%">Date Updated</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT d.did, d.dnum, DATE_FORMAT(d.ddate, '%m/%d/%Y'), 
                                        CONCAT(e.LastName,', ',e.FirstName), d.total, 
                                        CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(d.UserDTime, '%b %e, %Y') 
                                    FROM employees_disbursements d 
                                        INNER JOIN employees e ON d.EmployeeID = e.EmployeeID
                                        INNER JOIN users u ON d.UserID = u.UserID
                                    ORDER BY d.ddate DESC, d.dnum";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="View Disbursement" class="btn btn-info btn-link">
                                            <a class="text-info" href="payrolls.php?feature=ViewDisbursement&did=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Update Disbursement" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="payrolls.php?feature=EditDisbursement&did=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Disbursement" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="payrolls.php?feature=DeleteDisbursement&did=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td class="text-center"><?php echo $row[1] ?></td>
                                    <td class="text-center"><?php echo $row[2] ?></td>
                                    <td><?php echo $row[3] ?></td>
                                    <td><?php
                                        $sql = "SELECT dt.dname
                                                FROM disbursements_details d INNER JOIN disbursement_types dt ON d.dtid = dt.dtid 
                                                WHERE d.did = '$row[0]'";
                                        $dres = query($sql); 
                                        while ($drow = fetch_array($dres)) {
                                            echo $drow[0].'<br />'; 
                                        } 
                                        free_result($dres); 
                                        ?></td>
                                    <td class="text-right"><?php echo number_format($row[4], 2) ?></td>
                                    <td><?php echo $row[5] ?></td>
                                    <td class="text-center"><?php echo $row[6] ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function ViewDisbursement($did) {

    $sql = "SELECT d.dnum, DATE_FORMAT(d.ddate, '%b %e, %Y'), 
                CONCAT(e.LastName,', ',e.FirstName), d.total, 
                CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(d.UserDTime, '%b %e, %Y') 
            FROM employees_disbursements d 
                INNER JOIN employees e ON d.EmployeeID = e.EmployeeID
                INNER JOIN users u ON d.UserID = u.UserID
            WHERE d.did = '$did'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['AddDisbursement']) && $_GET['AddDisbursement'] == 1) {
            $message = 'Employee - disbursement added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditDisbursement']) && $_GET['EditDisbursement'] == 1) {
            $message = 'Employee - disbursement updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['AddDisbursementEntry']) && $_GET['AddDisbursementEntry'] == 1) {
            $message = 'Disbursement entry added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditDisbursementEntry']) && $_GET['EditDisbursementEntry'] == 1) {
            $message = 'Disbursement entry updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['DeleteDisbursementEntry']) && $_GET['DeleteDisbursementEntry'] == 1) {
            $message = 'Disbursement entry deleted from the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-6">
        <?php
        if (validate_feature('EditDisbursement') == true) {
            ?>
            &nbsp; &nbsp; 
            <button class="btn btn-warning btn-round">
                <a class="text-white" href="payrolls.php?feature=EditDisbursement&did=<?php echo $did ?>"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</a>
            </button>
            <?php
        }
        if (validate_feature('DeleteDisbursement') == true) {
            ?>
            &nbsp; &nbsp; 
            <button class="btn btn-danger btn-round">
                <a class="text-white" href="payrolls.php?feature=DeleteDisbursement&did=<?php echo $did ?>"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a>
            </button>
            <?php
        }
        ?>
    </div>
    <div class="col-md-6">
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-success">Disbursement Details</h3>
                </div>
                <div class="card-body">

                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Reference No.</td>
                                    <td width="65%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date of Reimbursement</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Employee</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Total Reimbursement</td>
                                    <td><b><?php echo number_format($row[3], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Last Updated By</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Last Updated</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <br />
    <div class="col-6">
        &nbsp; &nbsp; 
        <button class="btn btn-info btn-round">
            <a class="text-white" href="payrolls.php?feature=AddDisbursementEntry&did=<?php echo $did ?>"><i class="fa fa-plus"></i> Add Entry</a>
        </button>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="material-icons">account_balance</i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Disbursement Entries</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th width="10%"></th>
                                <th width="12%">Reference No.</th>
                                <th width="18%">Supplier</th>
                                <th width="21%">Disbursement Type</th>
                                <th width="29%">Description</th>
                                <th width="10%">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // get the entries
                            $sql = "SELECT dd.ddid, dd.ref_num, dd.supplier, dt.dname, dd.ddesc, dd.amount
                                    FROM disbursements_details dd INNER JOIN disbursement_types dt ON dd.dtid = dt.dtid 
                                    WHERE dd.did = '$did'";
                            $dres = query($sql); 
                            while ($drow = fetch_array($dres)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Update Entry" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="payrolls.php?feature=EditDisbursementEntry&ddid=<?php echo $drow[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Entry" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="payrolls.php?feature=DeleteDisbursementEntry&ddid=<?php echo $drow[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td class="td-actions text-center"><?php echo $drow[1] ?></td>
                                    <td><?php echo $drow[2] ?></td>
                                    <td><?php echo $drow[3] ?></td>
                                    <td><?php echo $drow[4] ?></td>
                                    <td class="text-right"><?php echo number_format($drow[5], 2) ?></td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function AddDisbursement() {

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-success">Add Disbursement</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Control No. *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="dnum" required="true" <?php if (isset($_GET['dnum'])) { ?>value="<?php echo $_GET['dnum'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Disbursement Date *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="ddate" required="true" <?php if (isset($_GET['ddate'])) { ?>value="<?php echo $_GET['ddate'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="EmployeeID">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        if (isset($_GET['EmployeeID'])) {
                                            if ($_GET['EmployeeID'] == $erow[0]) {
                                                ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                            } else {
                                                ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                            }
                                        } else {
                                            ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                        }
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label"><h4 class="text-<?php echo $_SESSION['tbl_header'] ?>">1st Entry (Required)</h4></label>
                        <div class="col-sm-8">
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Reference No. *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ref_num1" required="true" <?php if (isset($_GET['ref_num1'])) { ?>value="<?php echo $_GET['ref_num1'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Supplier *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="supplier1" required="true" <?php if (isset($_GET['supplier1'])) { ?>value="<?php echo $_GET['supplier1'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Disbursement Type *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="dtid1">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT dtid, dname FROM disbursement_types ORDER BY dname";
                                    $dtres = query($sql); 
                                    while ($dtrow = fetch_array($dtres)) {
                                        if (isset ($_GET['dtid1'])) {
                                            if ($_GET['dtid1'] == $dtrow[0]) {
                                                ?><option value="<?php echo $dtrow[0] ?>" Selected><?php echo $dtrow[1] ?></option><?php
                                            } else {
                                                ?><option value="<?php echo $dtrow[0] ?>"><?php echo $dtrow[1] ?></option><?php
                                            }
                                        } else {
                                            ?><option value="<?php echo $dtrow[0] ?>"><?php echo $dtrow[1] ?></option><?php
                                        }
                                    }
                                    free_result($dtres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Description *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" required="true" name="ddesc1" <?php if (isset($_GET['ddesc1'])) { ?>value="<?php echo $_GET['ddesc1'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Amount *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" required="true" step="0.01" name="amount1" <?php if (isset($_GET['amount1'])) { ?>value="<?php echo $_GET['amount1'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label"><h4 class="text-<?php echo $_SESSION['tbl_header'] ?>">2nd Entry</h4></label>
                        <div class="col-sm-8">
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Reference No.</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ref_num2" <?php if (isset($_GET['ref_num2'])) { ?>value="<?php echo $_GET['ref_num2'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Supplier </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="supplier2" <?php if (isset($_GET['supplier2'])) { ?>value="<?php echo $_GET['supplier2'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Disbursement Type </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="dtid2">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT dtid, dname FROM disbursement_types ORDER BY dname";
                                    $dtres = query($sql); 
                                    while ($dtrow = fetch_array($dtres)) {
                                        if (isset ($_GET['dtid1'])) {
                                            if ($_GET['dtid1'] == $dtrow[0]) {
                                                ?><option value="<?php echo $dtrow[0] ?>" Selected><?php echo $dtrow[1] ?></option><?php
                                            } else {
                                                ?><option value="<?php echo $dtrow[0] ?>"><?php echo $dtrow[1] ?></option><?php
                                            }
                                        } else {
                                            ?><option value="<?php echo $dtrow[0] ?>"><?php echo $dtrow[1] ?></option><?php
                                        }
                                    }
                                    free_result($dtres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Description </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ddesc2" <?php if (isset($_GET['ddesc2'])) { ?>value="<?php echo $_GET['ddesc2'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Amount *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" step="0.01" name="amount2" <?php if (isset($_GET['amount2'])) { ?>value="<?php echo $_GET['amount2'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddDisbursement" value="1">
                        <button type="submit" class="btn btn-success">Submit Disbursement</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function AddDisbursementEntry($did) {

    $sql = "SELECT d.dnum, DATE_FORMAT(d.ddate, '%b %e, %Y'), 
                CONCAT(e.LastName,', ',e.FirstName), d.total, 
                CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(d.UserDTime, '%b %e, %Y') 
            FROM employees_disbursements d 
                INNER JOIN employees e ON d.EmployeeID = e.EmployeeID
                INNER JOIN users u ON d.UserID = u.UserID
            WHERE d.did = '$did'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-success">Add Disbursement Entry</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Control No. *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[0] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Disbursement Date *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                            <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                            <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[2] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label"><h4 class="text-<?php echo $_SESSION['tbl_header'] ?>">1st Entry (Required)</h4></label>
                        <div class="col-sm-8">
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Reference No. *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ref_num1" required="true" <?php if (isset($_GET['ref_num1'])) { ?>value="<?php echo $_GET['ref_num1'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Supplier *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="supplier1" required="true" <?php if (isset($_GET['supplier1'])) { ?>value="<?php echo $_GET['supplier1'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Disbursement Type *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="dtid1">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT dtid, dname FROM disbursement_types ORDER BY dname";
                                    $dtres = query($sql); 
                                    while ($dtrow = fetch_array($dtres)) {
                                        if (isset ($_GET['dtid1'])) {
                                            if ($_GET['dtid1'] == $dtrow[0]) {
                                                ?><option value="<?php echo $dtrow[0] ?>" Selected><?php echo $dtrow[1] ?></option><?php
                                            } else {
                                                ?><option value="<?php echo $dtrow[0] ?>"><?php echo $dtrow[1] ?></option><?php
                                            }
                                        } else {
                                            ?><option value="<?php echo $dtrow[0] ?>"><?php echo $dtrow[1] ?></option><?php
                                        }
                                    }
                                    free_result($dtres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Description *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" required="true" name="ddesc1" <?php if (isset($_GET['ddesc1'])) { ?>value="<?php echo $_GET['ddesc1'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Amount *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" required="true" step="0.01" name="amount1" <?php if (isset($_GET['amount1'])) { ?>value="<?php echo $_GET['amount1'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label"><h4 class="text-<?php echo $_SESSION['tbl_header'] ?>">2nd Entry</h4></label>
                        <div class="col-sm-8">
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Reference No.</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ref_num2" <?php if (isset($_GET['ref_num2'])) { ?>value="<?php echo $_GET['ref_num2'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Supplier </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="supplier2" <?php if (isset($_GET['supplier2'])) { ?>value="<?php echo $_GET['supplier2'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Disbursement Type </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="dtid2">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT dtid, dname FROM disbursement_types ORDER BY dname";
                                    $dtres = query($sql); 
                                    while ($dtrow = fetch_array($dtres)) {
                                        if (isset ($_GET['dtid1'])) {
                                            if ($_GET['dtid1'] == $dtrow[0]) {
                                                ?><option value="<?php echo $dtrow[0] ?>" Selected><?php echo $dtrow[1] ?></option><?php
                                            } else {
                                                ?><option value="<?php echo $dtrow[0] ?>"><?php echo $dtrow[1] ?></option><?php
                                            }
                                        } else {
                                            ?><option value="<?php echo $dtrow[0] ?>"><?php echo $dtrow[1] ?></option><?php
                                        }
                                    }
                                    free_result($dtres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Description </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ddesc2" <?php if (isset($_GET['ddesc2'])) { ?>value="<?php echo $_GET['ddesc2'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Amount *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" step="0.01" name="amount2" <?php if (isset($_GET['amount2'])) { ?>value="<?php echo $_GET['amount2'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddDisbursementEntry" value="1">
                        <input type="hidden" name="did" value="<?php echo $did ?>">
                        <button type="submit" class="btn btn-success">Add Disbursement Entry</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditDisbursement($did) {

    $sql = "SELECT dnum, ddate, EmployeeID 
            FROM employees_disbursements 
            WHERE did = '$did'"; 
    $res = query($sql); $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-warning">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-warning">Update Disbursement</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Control No. *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="dnum" required="true" value="<?php echo $row[0] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Disbursement Date *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="ddate" required="true" value="<?php echo $row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" required="true" name="EmployeeID">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        if ($row[2] == $erow[0]) {
                                            ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                        } else {
                                            ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                        }
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="did" value="<?php echo $did ?>">
                        <input type="hidden" name="SubmitEditDisbursement" value="1">
                        <button type="submit" class="btn btn-warning">Update Disbursement</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeleteDisbursement($did) {

    $sql = "SELECT d.dnum, DATE_FORMAT(d.ddate, '%b %e, %Y'), 
                CONCAT(e.LastName,', ',e.FirstName), d.total, 
                CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(d.UserDTime, '%b %e, %Y') 
            FROM employees_disbursements d 
                INNER JOIN employees e ON d.EmployeeID = e.EmployeeID
                INNER JOIN users u ON d.UserID = u.UserID
            WHERE d.did = '$did'";
    $res = query($sql); 
    $row = fetch_array($res); 
    
    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-danger">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-danger">Delete Disbursement</h3>
                </div>
                <div class="card-body">

                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Reference No.</td>
                                    <td width="65%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date of Disbursement</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Employee</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Total Disbursement</td>
                                    <td><b><?php echo number_format($row[3], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Updated By</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Updated</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="did" value="<?php echo $did ?>">
                            <input type="hidden" name="SubmitDeleteDisbursement" value="1">
                            <button type="submit" class="btn btn-danger">Delete Disbursement</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditDisbursementEntry($ddid) {

    $sql = "SELECT ref_num, supplier, dtid, ddesc, amount, did
            FROM disbursements_details 
            WHERE ddid = '$ddid'";
    $res = query($sql); 
    $row = fetch_array($res); 
    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-warning">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-warning">Update Disbursement Entry</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Reference No.</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ref_num" required="true" value="<?php echo $row[0] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Supplier </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="supplier" required="true" value="<?php echo $row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Disbursement Type </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="dtid">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT dtid, dname FROM disbursement_types ORDER BY dname";
                                    $dtres = query($sql); 
                                    while ($dtrow = fetch_array($dtres)) {
                                        if ($row[2] == $dtrow[0]) {
                                            ?><option value="<?php echo $dtrow[0] ?>" Selected><?php echo $dtrow[1] ?></option><?php
                                        } else {
                                            ?><option value="<?php echo $dtrow[0] ?>"><?php echo $dtrow[1] ?></option><?php
                                        }
                                    }
                                    free_result($dtres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Description </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ddesc" required="true" value="<?php echo $row[3] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Amount *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" step="0.01" name="amount" required="true" value="<?php echo $row[4] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="ddid" value="<?php echo $ddid ?>">
                        <input type="hidden" name="did" value="<?php echo $row[5] ?>">
                        <input type="hidden" name="SubmitEditDisbursementEntry" value="1">
                        <button type="submit" class="btn btn-warning">Update Disbursement Entry</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeleteDisbursementEntry($ddid) {

    $sql = "SELECT dd.ref_num, dd.supplier, dt.dname, dd.ddesc, dd.amount, dd.did
            FROM disbursements_details dd INNER JOIN disbursement_types dt ON dd.dtid = dt.dtid 
            WHERE dd.ddid = '$ddid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-danger">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-danger">Delete Disbursement Entry</h3>
                </div>
                <div class="card-body">

                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Reference No.</td>
                                    <td width="65%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Supplier</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Disbursement Type</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Description</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Amount</td>
                                    <td><b><?php echo number_format($row[4], 2) ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="ddid" value="<?php echo $ddid ?>">
                            <input type="hidden" name="did" value="<?php echo $row[5] ?>">
                            <input type="hidden" name="SubmitDeleteDisbursementEntry" value="1">
                            <button type="submit" class="btn btn-danger">Delete Disbursement Entry</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowseContributions() {

    ?>
    <div class="col-md-12 ml-auto mr-auto">
        <div class="page-categories">
            <ul class="nav nav-pills nav-pills-<?php echo $_SESSION['tbl_header'] ?> nav-pills-icons justify-content-center" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#link1" role="tablist">SSS</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link2" role="tablist">Pag-IBIG</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link3" role="tablist">PhilHealth</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link4" role="tablist">BIR</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link5" role="tablist">DOLE</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link6" role="tablist">Holidays</a>
                </li>
            </ul>
            <div class="tab-content tab-space tab-subcategories">
                <div class="tab-pane active" id="link1">
                    <?php
                    SSSContributions();
                    ?>
                </div>
                <div class="tab-pane" id="link2">
                    <?php
                    HDMFContributions();
                    ?>
                </div>
                <div class="tab-pane" id="link3">
                    <?php
                    PHICContributions();
                    ?>
                </div>
                <div class="tab-pane" id="link4">
                    <?php
                    BIRTaxTable();
                    ?>
                </div>
                <div class="tab-pane" id="link5">
                    <?php
                    DOLETable();
                    ?>
                </div>
                <div class="tab-pane" id="link6">
                    <?php
                    PHHolidays();
                    ?>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function SSSContributions() {

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">SSS Contributions</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th rowspan="2" width="10%">Range</th>
                                <th colspan="3">Salary Credit</th>
                                <th colspan="3">Regular Social Security</th>
                                <th colspan="3">EE Compensation</th>
                                <th colspan="3">Provident Fund</th>
                                <th colspan="3">Total</th>
                            </tr>
                            <tr>
                                <th width="06%">EE</th>
                                <th width="06%">MPF</th>
                                <th width="06%">Total</th>
                                <th width="06%">ER</th>
                                <th width="06%">EE</th>
                                <th width="06%">Total</th>
                                <th width="06%">ER</th>
                                <th width="06%">EE</th>
                                <th width="06%">Total</th>
                                <th width="06%">ER</th>
                                <th width="06%">EE</th>
                                <th width="06%">Total</th>
                                <th width="06%">ER</th>
                                <th width="06%">EE</th>
                                <th width="06%">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT min, max, credit, credit_mpf, credit + credit_mpf, 
                                        er, ee, er + ee, ecer, ecee, ecer + ecee, mpf_er, mpf_ee, mpf_er + mpf_ee,
                                        er + ecer + mpf_er, ee + ecee + mpf_ee, er + ee + ecer + ecee + mpf_er + mpf_ee
                                    FROM sss 
                                    WHERE syear = YEAR(CURDATE())
                                    ORDER BY sid";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo number_format($row[0], 2).' - '.number_format($row[1], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[2], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[3], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[4], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[5], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[7], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[8], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[9], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[10], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[11], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[12], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[13], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[14], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[15], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[16], 2) ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function HDMFContributions() {

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Pag-IBIG Contributions</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="25%">Year</th>
                            <th width="25%">ER</th>
                            <th width="25%">EE</th>
                            <th width="25%">Total</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT hyear, hdmf_er, hdmf_ee, hdmf_er + hdmf_ee 
                                    FROM hdmf 
                                    ORDER BY hid";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $row[0] ?></td>
                                    <td class="text-right"><?php echo number_format($row[1], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[2], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[3], 2) ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function PHICContributions() {

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">PhilHealth Contributions</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="25%">Year</th>
                            <th width="25%">From</th>
                            <th width="25%">To</th>
                            <th width="25%">Rate</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT pyear, phic_lower, phic_upper, prate
                                    FROM phic  
                                    ORDER BY pid";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $row[0] ?></td>
                                    <td class="text-right"><?php echo number_format($row[1], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[2], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[3], 3) ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function BIRTaxTable() {

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">BIR Withholding Tax Table</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="15%">Year</th>
                            <th width="15%">Mode</th>
                            <th width="15%">From</th>
                            <th width="15%">To</th>
                            <th width="15%">Base Tax</th>
                            <th width="25%">Rate</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT byear, mid, min, max, tax, excess_mul
                                    FROM bir  
                                    WHERE byear = YEAR(CURDATE())
                                    ORDER BY bid";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                if ($row[1] == 1) { $mode = 'Daily'; 
                                } elseif ($row[1] == 2) { $mode = 'Weekly'; 
                                } elseif ($row[1] == 3) { $mode = 'Bi-Monthly'; 
                                } elseif ($row[1] == 4) { $mode = 'Monthly'; 
                                }
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $row[0] ?></td>
                                    <td class="text-center"><?php echo $mode ?></td>
                                    <td class="text-right"><?php echo number_format($row[2], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[3], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[4], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[5], 2).' over '.number_format($row[2], 2) ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function DOLETable() {

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Department of Labor & Employment</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="20%">Category</th>
                            <th width="10%">RWD</th>
                            <th width="10%">RD</th>
                            <th width="10%">SH</th>
                            <th width="10%">SHRD</th>
                            <th width="10%">RH</th>
                            <th width="10%">RHRD</th>
                            <th width="10%">DH</th>
                            <th width="10%">DHRD</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT RName, wdid1, wdid2, wdid3, wdid4, wdid5, wdid6, wdid7, wdid8
                                    FROM rates   
                                    WHERE RYear = YEAR(CURDATE())
                                    ORDER BY RateID";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                if ($row[0] == 'WRate') { $category = 'Work Rates'; 
                                } elseif ($row[0] == 'OT') { $category = 'Overtime Rates'; 
                                } elseif ($row[0] == 'ND') { $category = 'Night Differential Rates'; 
                                } elseif ($row[0] == 'NDOT') { $category = 'Night Differential O.T. Rates'; 
                                }
                                ?>
                                <tr>
                                    <td><?php echo $category ?></td>
                                    <td class="text-center"><?php echo number_format($row[1], 3) ?></td>
                                    <td class="text-right"><?php echo number_format($row[2], 3) ?></td>
                                    <td class="text-right"><?php echo number_format($row[3], 3) ?></td>
                                    <td class="text-right"><?php echo number_format($row[4], 3) ?></td>
                                    <td class="text-right"><?php echo number_format($row[5], 3) ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 3) ?></td>
                                    <td class="text-right"><?php echo number_format($row[7], 3) ?></td>
                                    <td class="text-right"><?php echo number_format($row[8], 3) ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function PHHolidays() {

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Philippine Holidays</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="25%">Date</th>
                            <th width="25%">Type</th>
                            <th width="50%">RD</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT DATE_FORMAT(hdate, '%b %e, %Y'), htype, hname
                                    FROM holidays   
                                    WHERE YEAR(hdate) = YEAR(CURDATE())
                                    ORDER BY hdate";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                if ($row[1] == 1) { $type = 'Regular'; 
                                } elseif ($row[1] == 2) { $type = 'Special'; 
                                }
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $row[0] ?></td>
                                    <td class="text-center"><?php echo $type ?></td>
                                    <td class="text-center"><?php echo $row[2] ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function BrowsePayrolls() {

    ?>
    <div class="col-md-12">
        <?php
        if (isset ($_GET['DeletePayroll']) && $_GET['DeletePayroll'] == 1) {
            $message = 'Payroll deleted from the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="payrolls.php?feature=PreparePayroll"><i class="fa fa-plus"></i> Add Payroll</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Payrolls</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="12%"></th>
                            <th width="15%">Period</th>
                            <th width="08%">Type</th>
                            <th width="10%">Gross</th>
                            <th width="09%">SSS</th>
                            <th width="09%">HDMF</th>
                            <th width="09%">PHIC</th>
                            <th width="09%">EE Loans</th>
                            <th width="09%">Tax</th>
                            <th width="10%">Payable</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT pid, DATE_FORMAT(CycleStart, '%m/%d/%y'), 
                                        DATE_FORMAT(CycleEnd, '%m/%d/%y'), PayPeriod, total_gross, 
                                        sss_ee + sss_er, hdmf_ee + hdmf_er, 
                                        phic_ee + phic_er, sss_loans + hdmf_loans + loans, 
                                        wtax, payable, User2ID
                                    FROM payrolls 
                                    ORDER BY UserDTime DESC";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                if ($row[3] == 0) { $payperiod = 'Special'; 
                                } elseif ($row[3] == 1) { $payperiod = 'Monthly'; 
                                } elseif ($row[3] == 2) { $payperiod = 'Bi-Monthly'; 
                                } elseif ($row[3] == 3) { $payperiod = 'Weekly'; 
                                } elseif ($row[3] == 4) { $payperiod = 'Daily'; 
                                }
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <?php
                                        if ($row[11] == 0) {
                                            ?>
                                            <button type="button" rel="tooltip" title="Delete Payroll" class="btn btn-danger btn-link">
                                                <a class="text-danger" href="payrolls.php?feature=DeletePayroll&pid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                            </button>
                                            <button type="button" rel="tooltip" title="Approve Payroll" class="btn btn-success btn-link">
                                                <a class="text-success" href="payrolls.php?feature=ApprovePayroll&pid=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                            </button>
                                            <?php
                                        }
                                        ?>
                                        <button type="button" rel="tooltip" title="View Payroll" class="btn btn-info btn-link">
                                            <a class="text-info" href="payrolls.php?feature=ViewPayroll&pid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Print Payroll" class="btn btn-warning btn-link">
                                            <a class="text-warning" target="new" href="modules/assets/tcpdf/examples/pdf_payroll.php?pid=<?php echo $row[0] ?>"><i class="material-icons">print</i></a>
                                        </button>
                                    </td>
                                    <td class="text-center"><?php echo $row[1].' - '.$row[2] ?></td>
                                    <td class="text-center"><?php echo $payperiod ?></td>
                                    <td class="text-right"><?php echo number_format($row[4], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[5], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[7], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[8], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[9], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[10], 2) ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function ViewPayroll($pid) {

    // get the month and year of the payroll period
    $sql = "SELECT DATE_FORMAT(CycleStart, '%b %e, %Y'), 
                DATE_FORMAT(CycleEnd, '%b %e, %Y') 
            FROM payrolls 
            WHERE pid = '$pid'";
    $ires = query($sql); 
    $irow = fetch_array($ires); 
    
    $period_start = $irow[0]; $period_end = $irow[1]; 
    
    ?>
    <div class="col-md-12">
        <?php
        if (isset ($_GET['PreparePayroll']) && $_GET['PreparePayroll'] == 1) {
            $message = 'Payroll added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['ApprovePayroll']) && $_GET['ApprovePayroll'] == 1) {
            $message = 'Payroll approved.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-12 ml-auto mr-auto">
        <div class="page-categories">
            <ul class="nav nav-pills nav-pills-<?php echo $_SESSION['tbl_header'] ?> nav-pills-icons justify-content-center" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#link1" role="tablist">
                        <i class="material-icons">poll</i> Summary
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link2" role="tablist">
                        <i class="material-icons">work</i> Basic
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link3" role="tablist">
                        <i class="material-icons">paid</i> Benefits
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link4" role="tablist">
                        <i class="material-icons">more_time</i> Gross
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link5" role="tablist">
                        <i class="material-icons">savings</i> Contributions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link6" role="tablist">
                        <i class="material-icons">payment</i> Loans
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link7" role="tablist">
                        <i class="material-icons">info</i> Others
                    </a>
                </li>
            </ul>
            <div class="tab-content tab-space tab-subcategories">
                <div class="tab-pane active" id="link1">
                    <?php
                    PayrollSummary($pid);
                    ?>
                </div>
                <div class="tab-pane" id="link2">
                    <?php
                    PayrollBasic($pid);
                    ?>
                </div>
                <div class="tab-pane" id="link3">
                    <?php
                    PayrollBenefits($pid);
                    ?>
                </div>
                <div class="tab-pane" id="link4">
                    <?php
                    PayrollGross($pid);
                    ?>
                </div>
                <div class="tab-pane" id="link5">
                    <?php
                    PayrollContributions($pid);
                    ?>
                </div>
                <div class="tab-pane" id="link6">
                    <?php
                    PayrollLoans($pid);
                    ?>
                </div>
                <div class="tab-pane" id="link7">
                    <?php
                    PayrollOthers($pid);
                    ?>
                </div>
            </div>
        </div>
    </div>
    <?php
    
}

function ApprovePayroll($pid) {

    $sql = "SELECT DATE_FORMAT(CycleStart, '%m/%d/%y'), 
                DATE_FORMAT(CycleEnd, '%m/%d/%y'), PayPeriod, total_gross, 
                sss_ee + sss_er, hdmf_ee + hdmf_er, 
                phic_ee + phic_er, sss_loans + hdmf_loans + loans, 
                wtax, payable, User2ID 
            FROM payrolls 
            WHERE pid = '$pid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    if ($row[10] == NULL || $row[10] == 0) {

        if ($row[2] == 0) { $payperiod = 'Special'; 
        } elseif ($row[2] == 1) { $payperiod = 'Monthly'; 
        } elseif ($row[2] == 2) { $payperiod = 'Bi-Monthly'; 
        } elseif ($row[2] == 3) { $payperiod = 'Weekly'; 
        } elseif ($row[2] == 4) { $payperiod = 'Daily'; 
        }

        ?>
        <div class="col-md-6">
            <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
            ?>
            <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
                <div class="card ">
                    <div class="card-header card-header-success card-header-icon">
                        <div class="card-icon">
                            <i class="material-icons">person</i>
                        </div>
                        <h3 class="card-title text-success">Approve Payroll</h3>
                    </div>
                    <div class="card-body ">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="30%">Cycle</td>
                                    <td width="70%"><b><?php echo $row[0].' to '.$row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Pay Period</td>
                                    <td><b><?php echo $payperiod ?></b></td>
                                </tr>
                                <tr>
                                    <td>Gross Payroll</td>
                                    <td><b><?php echo number_format($row[3], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>SSS Contributions</td>
                                    <td><b><?php echo number_format($row[4], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>PagIbig Contributions</td>
                                    <td><b><?php echo number_format($row[5], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>PhilHealth Contributions</td>
                                    <td><b><?php echo number_format($row[6], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Total Loans</td>
                                    <td><b><?php echo number_format($row[7], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Total Withholding Tax</td>
                                    <td><b><?php echo number_format($row[8], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Total Payable</td>
                                    <td><b><?php echo number_format($row[9], 2) ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="pid" value="<?php echo $pid ?>">
                            <input type="hidden" name="SubmitApprovePayroll" value="1">
                            <button type="submit" class="btn btn-success">Approve Payroll</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <?php

    } else {
        // already approved
        ?>
        <div class="alert alert-danger">
            <span><b> Error!!! </b> Payroll already approved.</span>
        </div>
        <?php
    }

    free_result($res); 
}

function DeletePayroll($pid) {

    $sql = "SELECT DATE_FORMAT(CycleStart, '%m/%d/%y'), 
                DATE_FORMAT(CycleEnd, '%m/%d/%y'), PayPeriod, total_gross, 
                sss_ee + sss_er, hdmf_ee + hdmf_er, 
                phic_ee + phic_er, sss_loans + hdmf_loans + loans, 
                wtax, payable, User2ID 
            FROM payrolls 
            WHERE pid = '$pid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    if ($row[10] == NULL || $row[10] == 0) {

        if ($row[2] == 0) { $payperiod = 'Special'; 
        } elseif ($row[2] == 1) { $payperiod = 'Monthly'; 
        } elseif ($row[2] == 2) { $payperiod = 'Bi-Monthly'; 
        } elseif ($row[2] == 3) { $payperiod = 'Weekly'; 
        } elseif ($row[2] == 4) { $payperiod = 'Daily'; 
        }

        ?>
        <div class="row">
            <?php
            if (isset ($_GET['serialized_message'])) {
                form_error($_GET['serialized_message']); 
            }
            ?>
            <div class="col-md-6">
                <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
                    <div class="card ">
                        <div class="card-header card-header-danger card-header-icon">
                            <div class="card-icon">
                                <i class="material-icons">person</i>
                            </div>
                            <h3 class="card-title text-danger">Delete Payroll</h3>
                        </div>
                        <div class="card-body ">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                <tbody>
                                    <tr>
                                        <td width="30%">Cycle</td>
                                        <td width="70%"><b><?php echo $row[0].' to '.$row[1] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Pay Period</td>
                                        <td><b><?php echo $payperiod ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Gross Payroll</td>
                                        <td><b><?php echo number_format($row[3], 2) ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>SSS Contributions</td>
                                        <td><b><?php echo number_format($row[4], 2) ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>PagIbig Contributions</td>
                                        <td><b><?php echo number_format($row[5], 2) ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>PhilHealth Contributions</td>
                                        <td><b><?php echo number_format($row[6], 2) ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Total Loans</td>
                                        <td><b><?php echo number_format($row[7], 2) ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Total Withholding Tax</td>
                                        <td><b><?php echo number_format($row[8], 2) ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Total Payable</td>
                                        <td><b><?php echo number_format($row[9], 2) ?></b></td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="card-footer ml-auto mr-auto">
                                <input type="hidden" name="pid" value="<?php echo $pid ?>">
                                <input type="hidden" name="SubmitDeletePayroll" value="1">
                                <button type="submit" class="btn btn-danger">Delete Payroll</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php

    } else {
        // already approved, cannot delete
        ?>
        <div class="alert alert-danger">
            <span><b> Error!!! </b> Payroll already approved.</span>
        </div>
        <?php
    }

}

function PreparePayroll() {

    if (isset ($_GET['PayPeriod'])) {
        $PayPeriod = $_GET['PayPeriod']; 
    } else {
        $PayPeriod = 1; 
    }
    if (isset ($_GET['DepartmentID'])) {
        $DepartmentID = $_GET['DepartmentID']; 
    } else {
        $DepartmentID = 0; 
    }
    if (isset ($_GET['CycleID'])) {
        $CycleID = $_GET['CycleID']; 

        if ($CycleID != 0) {
            $sql = "SELECT CycleStart, CycleEnd, PayDate FROM payrolls_cycles WHERE CycleID = '$CycleID'";
            $cycle_res = query($sql); $cycle_row = fetch_array($cycle_res); 
            $CycleStart = $cycle_row[0]; $CycleEnd = $cycle_row[1]; $PayDate = $cycle_row[2]; 
        }
    } else {
        $CycleID = 0; 
    }
    if (isset ($_GET['Start'])) {
        $Start = $_GET['Start']; 
    } else {
        $Start = ''; 
    }
    if (isset ($_GET['End'])) {
        $End = $_GET['End']; 
    } else {
        $End = ''; 
    }

    ?>
    <div class="row">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <div class="col-md-6">
            <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
                <div class="card ">
                    <div class="card-header card-header-success card-header-icon">
                        <div class="card-icon">
                            <i class="material-icons">person</i>
                        </div>
                        <h3 class="card-title text-success">Prepare Payroll</h3>
                    </div>
                    <div class="card-body ">

                        <div class="row">
                            <label class="col-sm-4 col-form-label">Payroll Type</label>
                            <div class="col-sm-8">
                                <select class="custom-select" name="FormPayPeriod" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                                    <?php
                                    if ($PayPeriod == 1) {
                                        ?>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=1" Selected>Monthly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=2">Bi-Monthly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=3">Weekly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=4">Daily</option>
                                        <?php
                                    } elseif ($PayPeriod == 2) {
                                        ?>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=1">Monthly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=2" Selected>Bi-Monthly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=3">Weekly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=4">Daily</option>
                                        <?php
                                    } elseif ($PayPeriod == 3) {
                                        ?>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=1">Monthly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=2">Bi-Monthly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=3" Selected>Weekly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=4">Daily</option>
                                        <?php
                                    } elseif ($PayPeriod == 4) {
                                        ?>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=1">Monthly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=2">Bi-Monthly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=3">Weekly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=4" Selected>Daily</option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=1">Monthly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=2">Bi-Monthly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=3">Weekly</option>
                                        <option value="payrolls.php?feature=PreparePayroll&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $DepartmentID ?>&PayPeriod=4">Daily</option>
                                        <?php
                                    }
                                    ?>
                                </select>                    
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Period</label>
                            <div class="col-sm-8">
                                <?php
                                if ($PayPeriod != 4) {
                                    ?>
                                    <select class="custom-select" name="CycleID" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                                        <?php
                                        if ($CycleID == 0) {
                                            ?><option value="payrolls.php?feature=PreparePayroll&PayPeriod=<?php echo $PayPeriod ?>&DepartmentID=<?php echo $DepartmentID ?>&CycleID=0" Selected>Select Cycle</option><?php
                                        } else {
                                            ?><option value="payrolls.php?feature=PreparePayroll&PayPeriod=<?php echo $PayPeriod ?>&DepartmentID=<?php echo $DepartmentID ?>&CycleID=0">Select Cycle</option><?php
                                        }
                                        $sql = "SELECT CycleID, DATE_FORMAT(CycleStart, '%b %e, %Y'), DATE_FORMAT(CycleEnd, '%b %e, %Y')
                                                FROM payrolls_cycles 
                                                WHERE PayPeriod = '$PayPeriod'
                                                ORDER BY CycleStart DESC";
                                        $cres = query($sql); 
                                        while ($crow = fetch_array($cres)) {
                                            if ($CycleID == $crow[0]) {
                                                ?><option value="payrolls.php?feature=PreparePayroll&PayPeriod=<?php echo $PayPeriod ?>&DepartmentID=<?php echo $DepartmentID ?>&CycleID=<?php echo $crow[0] ?>" Selected><?php echo $crow[1].' to '.$crow[2] ?></option><?php
                                            } else {
                                                ?><option value="payrolls.php?feature=PreparePayroll&PayPeriod=<?php echo $PayPeriod ?>&DepartmentID=<?php echo $DepartmentID ?>&CycleID=<?php echo $crow[0] ?>"><?php echo $crow[1].' to '.$crow[2] ?></option><?php
                                            }
                                        }
                                        free_result($cres); 
                                        ?>
                                    </select>
                                    <?php
                                } else {
                                    ?>
                                    <select class="custom-select" name="CycleID" disabled="true">
                                        <option value="payrolls.php?feature=PreparePayroll&PayPeriod=<?php echo $PayPeriod ?>&DepartmentID=<?php echo $DepartmentID ?>&CycleID=0" Selected>Select Cycle</option>
                                    </select>
                                    <?php
                                }
                                ?>
                                <button class="btn btn-success btn-round btn-sm" onClick="window.open('../<?php echo $_SESSION['DirectoryName'] ?>/quickadd.php?feature=AddCycle&QuickAdd=1', '', 'width=600, height=575, innerHeight=625, location=no, menubar=no, status=no, titlebar=no, scrollbars=no');">
                                    <i class="material-icons">add</i> New Payroll Cycle
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Start Date</label>
                            <div class="col-sm-8">
                                <input class="form-control" type="date" name="CycleStart" required="true" <?php if (isset($CycleStart)) { ?>value="<?php echo $CycleStart ?>"<?php } ?> />
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">End Date</label>
                            <div class="col-sm-8">
                                <input class="form-control" type="date" name="CycleEnd" required="true" <?php if (isset($CycleEnd)) { ?>value="<?php echo $CycleEnd ?>"<?php } ?> />
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Pay Date *</label>
                            <div class="col-sm-8">
                                <input class="form-control" type="date" name="PayDate" required="true" <?php if (isset($PayDate)) { ?>value="<?php echo $PayDate ?>"<?php } ?> />
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Department</label>
                            <div class="col-sm-8">
                                <select class="custom-select" name="DepartmentID" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                                    <?php
                                    if ($DepartmentID == 0) {
                                        ?><option value="payrolls.php?feature=PreparePayroll&PayPeriod=<?php echo $PayPeriod ?>&CycleID=<?php echo $CycleID ?>&DepartmentID=0" Selected>All Departments</option><?php
                                        $sql = "SELECT DepartmentID, DepartmentName FROM departments ORDER BY DepartmentID";
                                        $dres = query($sql); 
                                        while ($drow = fetch_array($dres)) {
                                            ?><option value="payrolls.php?feature=PreparePayroll&PayPeriod=<?php echo $PayPeriod ?>&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $drow[0] ?>"><?php echo $drow[1] ?></option><?php
                                        }
                                        free_result($dres); 
                                    } else {
                                        ?><option value="payrolls.php?feature=PreparePayroll&PayPeriod=<?php echo $PayPeriod ?>&CycleID=<?php echo $CycleID ?>&DepartmentID=0">All Departments</option><?php
                                        $sql = "SELECT DepartmentID, DepartmentName FROM departments ORDER BY DepartmentID";
                                        $dres = query($sql); 
                                        while ($drow = fetch_array($dres)) {
                                            if ($DepartmentID == $drow[0]) {
                                                ?><option value="payrolls.php?feature=PreparePayroll&PayPeriod=<?php echo $PayPeriod ?>&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $drow[0] ?>" Selected><?php echo $drow[1] ?></option><?php
                                            } else {
                                                ?><option value="payrolls.php?feature=PreparePayroll&PayPeriod=<?php echo $PayPeriod ?>&CycleID=<?php echo $CycleID ?>&DepartmentID=<?php echo $drow[0] ?>"><?php echo $drow[1] ?></option><?php
                                            }
                                        }
                                        free_result($dres); 
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">&nbsp;</div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <h3 class="text-success">Employees</h3>
                            </div>
                        </div>
                        <div class="material-datatables">
                            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width="15%" class="disabled-sorting text-center"></th>
                                        <th width="25%">Code</th>
                                        <th width="35%">Name</th>
                                        <th width="25%">Salary</th>
                                    </tr>
                                </thead>
                                <body>
                                    <?php
                                    if ($DepartmentID == 0) {
                                        if ($PayPeriod == 0 || $PayPeriod == 4) {
                                            $sql = "SELECT EmployeeID, EmployeeCode, CONCAT(LastName,', ',FirstName), DailyRate, MonthlyRate
                                                    FROM employees 
                                                    WHERE PayPeriod = 4 AND EmployeeTypeID NOT IN (5, 7, 10)";
                                        } else {
                                            $sql = "SELECT EmployeeID, EmployeeCode, CONCAT(LastName,', ',FirstName), DailyRate, MonthlyRate
                                                    FROM employees 
                                                    WHERE PayPeriod = '$PayPeriod' AND EmployeeTypeID NOT IN (5, 7, 10)";
                                        } 
                                    } else {
                                        if ($PayPeriod == 0 || $PayPeriod == 4) {
                                            $sql = "SELECT EmployeeID, EmployeeCode, CONCAT(LastName,', ',FirstName), DailyRate, MonthlyRate
                                                    FROM employees 
                                                    WHERE DepartmentID = '$DepartmentID' AND PayPeriod = 4 AND EmployeeTypeID NOT IN (5, 7, 10)";
                                        } else {
                                            $sql = "SELECT EmployeeID, EmployeeCode, CONCAT(LastName,', ',FirstName), DailyRate, MonthlyRate
                                                    FROM employees 
                                                    WHERE DepartmentID = '$DepartmentID' AND PayPeriod = '$PayPeriod' AND EmployeeTypeID NOT IN (5, 7, 10)";
                                        } 
                                    }
                                    $res = query($sql); 
                                    while ($row = fetch_array($res)) {
                                        if ($row[3] > 0.00 && $row[4] == 0.00) {
                                            $salary = number_format($row[3], 2).'/day';
                                        } elseif ($row[3] == 0.00 && $row[4] > 0.00) {
                                            $salary = number_format($row[4], 2).'/mo';
                                        } else {
                                            $salary = 0; 
                                        }
                                        ?>
                                        <tr>
                                            <td class="text-center">
                                                <div class="form-check">
                                                    <label class="form-check-label">
                                                        <input class="form-check-input" type="checkbox" name="EmployeeID[]" value="<?php echo $row[0] ?>" checked>
                                                        <span class="form-check-sign">
                                                        <span class="check"></span>
                                                        </span>
                                                    </label>
                                                </div>
                                            </td>
                                            <td><?php echo $row[1] ?></td>
                                            <td><?php echo $row[2] ?></td>
                                            <td><?php echo $salary ?></td>
                                        </div>
                                        <?php
                                    }
                                    free_result($res); 
                                    ?>
                                </body>
                            </table>
                        </div>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="PayPeriod" value="<?php echo $PayPeriod ?>">
                            <input type="hidden" name="CycleID" value="<?php echo $CycleID ?>">
                            <input type="hidden" name="SubmitPreparePayroll" value="1">
                            <button type="submit" class="btn btn-success">Prepare Payroll</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php
    
}

function PayrollReports() {

    if (isset ($_GET['gmonth'])) {
        $gmonth = $_GET['gmonth']; 
    } else {
        $sql = "SELECT MONTH(CURDATE())";
        $res = query($sql); 
        $row = fetch_array($res); 
        $gmonth = $row[0]; 
    }
    if (strlen($gmonth) == 1) $gmonth = '0'.$gmonth;
    
    if (isset ($_GET['gyear'])) {
        $gyear = $_GET['gyear']; 
    } else {
        $sql = "SELECT YEAR(CURDATE())";
        $res = query($sql); 
        $row = fetch_array($res); 
        $gyear = $row[0]; 
    }
    
    // get the current year
    $sql = "SELECT YEAR(CURDATE())";
    $res = query($sql); 
    $row = fetch_array($res); 
    $cyear = $row[0]; 

    ?>
    <div class="col-md-9">
        <select class="selectpicker" data-style="btn btn-info btn-round" title="Year" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
            <?php
            for ($i=$cyear; $i>=2019; $i--) {
                if ($gyear == $i) {
                    ?><option value="payrolls.php?feature=PayrollReports&gyear=<?php echo $i ?>&gmonth=<?php echo $gmonth ?>" Selected><?PHP echo $i ?></option><?PHP
                } else {
                    ?><option value="payrolls.php?feature=PayrollReports&gyear=<?php echo $i ?>&gmonth=<?php echo $gmonth ?>"><?PHP echo $i ?></option><?PHP
                }
            }
            ?>
        </select>
        &nbsp; &nbsp; 
        <select class="selectpicker" data-style="btn btn-info btn-round" title="Month" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
            <?php
            for ($i=1; $i<13; $i++) {
                if ($i == 1) { $monthname = 'January';
                } elseif ($i == 2) { $monthname = 'February';
                } elseif ($i == 3) { $monthname = 'March';
                } elseif ($i == 4) { $monthname = 'April';
                } elseif ($i == 5) { $monthname = 'May';
                } elseif ($i == 6) { $monthname = 'June';
                } elseif ($i == 7) { $monthname = 'July';
                } elseif ($i == 8) { $monthname = 'August';
                } elseif ($i == 9) { $monthname = 'September';
                } elseif ($i == 10) { $monthname = 'October';
                } elseif ($i == 11) { $monthname = 'November';
                } elseif ($i == 12) { $monthname = 'December'; }

                if ($gmonth == $i) {
                    ?><option value="payrolls.php?feature=PayrollReports&gyear=<?php echo $gyear ?>&gmonth=<?php echo $i ?>" Selected><?PHP echo $monthname ?></option><?PHP
                } else {
                    ?><option value="payrolls.php?feature=PayrollReports&gyear=<?php echo $gyear ?>&gmonth=<?php echo $i ?>"><?PHP echo $monthname ?></option><?PHP
                }
            }
            ?>
        </select>
    </div>
    <br />
    <div class="row">
        <div class="col-md-12 ml-auto mr-auto">
            <div class="page-categories">
                <ul class="nav nav-pills nav-pills-<?php echo $_SESSION['tbl_header'] ?> nav-pills-icons justify-content-center" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#link1" role="tablist">
                        <i class="material-icons">person</i> SSS Premiums
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#link2" role="tablist">
                        <i class="material-icons">info</i> PagIbig Premiums
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#link3" role="tablist">
                        <i class="material-icons">work</i> PhilHealth Premiums
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#link4" role="tablist">
                        <i class="material-icons">attach_money</i> BIR Taxes
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-space tab-subcategories">
                    <div class="tab-pane active" id="link1">

                        <?php
                        sss_premium($gyear, $gmonth);
                        ?>

                    </div>
                    <div class="tab-pane" id="link2">

                        <?php
                        hdmf_premium($gyear, $gmonth);
                        ?>

                    </div>
                    <div class="tab-pane" id="link3">

                        <?php
                        phic_premium($gyear, $gmonth);
                        ?>

                    </div>
                    <div class="tab-pane" id="link4">

                        <?php
                        bir_tax($gyear, $gmonth);
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function sss_premium($gyear, $gmonth) {

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">SSS Premiums & Loans</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="11%">SSS ID</th>
                            <th width="11%">Last Name</th>
                            <th width="11%">First Name</th>
                            <th width="11%">Middle Name</th>
                            <th width="11%">Birthdate</th>
                            <th width="11%">EE Premium</th>
                            <th width="11%">ER Premium</th>
                            <th width="11%">SSS Loan</th>
                            <th width="12%">Total</th>
                        </thead>
                        <tbody>
                            <?php
                            $sss_ee = 0; $sss_er = 0; $sss_loans = 0; $sss_total = 0; 
                            
                            $sql = "SELECT DISTINCT pd.EmployeeID, e.LastName, e.FirstName, 
                                        e.MiddleName, SUM(pd.sss_ee), SUM(pd.sss_er), SUM(pd.sss_loans),
                                        SUM(pd.sss_ee) + SUM(pd.sss_er) + SUM(pd.sss_loans)
                                    FROM payrolls_details pd 
                                        INNER JOIN payrolls p ON pd.pid = p.pid
                                        INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                    WHERE p.PMonth = '$gmonth' AND p.PYear = '$gyear'
                                    GROUP BY pd.EmployeeID 
                                    ORDER BY e.LastName, e.FirstName";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                $sql = "SELECT sss_id, DATE_FORMAT(bdate, '%b %e, %Y') 
                                        FROM employees_pds 
                                        WHERE EmployeeID = '$row[0]'";
                                $pres = query($sql); $pnum = num_rows($pres); 
                                if ($pnum > 0) {
                                    $prow = fetch_array($pres); 
                                    $SSSID = $prow[0]; 
                                    $birthdate = $prow[1]; 
                                } else {
                                    $SSSID = '<i>Not Given</i>';
                                    $birthdate = '<i>Not Given</i>';
                                }
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $SSSID ?></td>
                                    <td><?php echo $row[1] ?></td>
                                    <td><?php echo $row[2] ?></td>
                                    <td><?php echo $row[3] ?></td>
                                    <td class="text-center"><?php echo $birthdate ?></td>
                                    <td class="text-right"><?php echo number_format($row[4], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[5], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[7], 2) ?></td>
                                </tr>
                                <?php
                                $sss_ee += $row[4]; 
                                $sss_er += $row[5]; 
                                $sss_loans += $row[6]; 
                                $sss_total += $row[7]; 
                            }
                            free_result($res); 
                            ?>
                            <tr>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td class="text-right"><b><?php echo number_format($sss_ee, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($sss_er, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($sss_loans, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($sss_total, 2) ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function hdmf_premium($gyear, $gmonth) {

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">PagIbig Premiums & Loans</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="12%">HDMF ID</th>
                            <th width="11%">Last Name</th>
                            <th width="11%">First Name</th>
                            <th width="11%">Middle Name</th>
                            <th width="11%">Birthdate</th>
                            <th width="11%">EE Premium</th>
                            <th width="11%">ER Premium</th>
                            <th width="11%">HDMF Loan</th>
                            <th width="11%">Total</th>
                        </thead>
                        <tbody>
                            <?php
                            $hdmf_ee = 0; $hdmf_er = 0; $hdmf_loans = 0; $hdmf_total = 0; 
                            
                            $sql = "SELECT DISTINCT pd.EmployeeID, e.LastName, e.FirstName, 
                                        e.MiddleName, SUM(pd.hdmf_ee), SUM(pd.hdmf_er), SUM(pd.hdmf_loans),
                                        SUM(pd.hdmf_ee) + SUM(pd.hdmf_er) + SUM(pd.hdmf_loans)
                                    FROM payrolls_details pd 
                                        INNER JOIN payrolls p ON pd.pid = p.pid
                                        INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                    WHERE p.PMonth = '$gmonth' AND p.PYear = '$gyear'
                                    GROUP BY pd.EmployeeID 
                                    ORDER BY e.LastName, e.FirstName";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                $sql = "SELECT pagibig, DATE_FORMAT(bdate, '%b %e, %Y') 
                                        FROM employees_pds 
                                        WHERE EmployeeID = '$row[0]'";
                                $pres = query($sql); $pnum = num_rows($pres); 
                                if ($pnum > 0) {
                                    $prow = fetch_array($pres); 
                                    $PagibigID = $prow[0]; 
                                    $birthdate = $prow[1]; 
                                } else {
                                    $PagibigID = '<i>Not Given</i>';
                                    $birthdate = '<i>Not Given</i>';
                                }
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $PagibigID ?></td>
                                    <td><?php echo $row[1] ?></td>
                                    <td><?php echo $row[2] ?></td>
                                    <td><?php echo $row[3] ?></td>
                                    <td class="text-center"><?php echo $birthdate ?></td>
                                    <td class="text-right"><?php echo number_format($row[4], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[5], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[7], 2) ?></td>
                                </tr>
                                <?php
                                $hdmf_ee += $row[4]; 
                                $hdmf_er += $row[5]; 
                                $hdmf_loans += $row[6]; 
                                $hdmf_total += $row[7]; 
                            }
                            free_result($res); 
                            ?>
                            <tr>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td class="text-right"><b><?php echo number_format($hdmf_ee, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($hdmf_er, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($hdmf_loans, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($hdmf_total, 2) ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function phic_premium($gyear, $gmonth) {

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">PhilHealth Premiums & Loans</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="12.5%">PHIC ID</th>
                            <th width="12.5">Last Name</th>
                            <th width="12.5">First Name</th>
                            <th width="12.5">Middle Name</th>
                            <th width="12.5">Birthdate</th>
                            <th width="12.5">EE Premium</th>
                            <th width="12.5">ER Premium</th>
                            <th width="12.5%">Total</th>
                        </thead>
                        <tbody>
                            <?php
                            $phic_ee = 0; $phic_er = 0; $phic_total = 0; 
                            
                            $sql = "SELECT DISTINCT pd.EmployeeID, e.LastName, e.FirstName, 
                                        e.MiddleName, SUM(pd.phic_ee), SUM(pd.phic_er), 
                                        SUM(pd.phic_ee) + SUM(pd.phic_er) 
                                    FROM payrolls_details pd 
                                        INNER JOIN payrolls p ON pd.pid = p.pid
                                        INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                    WHERE p.PMonth = '$gmonth' AND p.PYear = '$gyear'
                                    GROUP BY pd.EmployeeID 
                                    ORDER BY e.LastName, e.FirstName";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                $sql = "SELECT philhealth, DATE_FORMAT(bdate, '%b %e, %Y') 
                                        FROM employees_pds 
                                        WHERE EmployeeID = '$row[0]'";
                                $pres = query($sql); $pnum = num_rows($pres); 
                                if ($pnum > 0) {
                                    $prow = fetch_array($pres); 
                                    $PhilHealthID = $prow[0]; 
                                    $birthdate = $prow[1]; 
                                } else {
                                    $PhilHealthID = '<i>Not Given</i>';
                                    $birthdate = '<i>Not Given</i>';
                                }
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $PhilHealthID ?></td>
                                    <td><?php echo $row[1] ?></td>
                                    <td><?php echo $row[2] ?></td>
                                    <td><?php echo $row[3] ?></td>
                                    <td class="text-center"><?php echo $birthdate ?></td>
                                    <td class="text-right"><?php echo number_format($row[4], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[5], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 2) ?></td>
                                </tr>
                                <?php
                                $phic_ee += $row[4]; 
                                $phic_er += $row[5]; 
                                $phic_total += $row[6]; 
                            }
                            free_result($res); 
                            ?>
                            <tr>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td class="text-right"><b><?php echo number_format($phic_ee, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($phic_er, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($phic_total, 2) ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function bir_tax($gyear, $gmonth) {
    
    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">BIR Tax</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="20%">TIN</th>
                            <th width="16%">Last Name</th>
                            <th width="16%">First Name</th>
                            <th width="16%">Middle Name</th>
                            <th width="16%">Birthdate</th>
                            <th width="16%">Tax Withheld</th>
                        </thead>
                        <tbody>
                            <?php
                            $wtax = 0;
                            
                            $sql = "SELECT d.EmployeeID, e.LastName, e.FirstName, e.MiddleName, SUM(d.wtax) 
                                    FROM payrolls_details d 
                                        INNER JOIN payrolls p ON d.pid = p.pid
                                        INNER JOIN payrolls_cycles c ON p.CycleID = c.CycleID
                                        INNER JOIN employees e ON d.EmployeeID = e.EmployeeID 
                                        INNER JOIN employees_pds ep ON e.EmployeeID = ep.EmployeeID 
                                    WHERE MONTH(c.PayDate) = '$gmonth' AND YEAR(c.PayDate) = '$gyear'
                                    GROUP BY d.EmployeeID 
                                    ORDER BY e.LastName, e.FirstName";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                $sql = "SELECT sss_id, DATE_FORMAT(bdate, '%b %e, %Y') 
                                        FROM employees_pds 
                                        WHERE EmployeeID = '$row[0]'";
                                $pres = query($sql); $prow = fetch_array($pres); 
                                ?>
                                <tr>
                                <td class="td-actions text-center"><?php echo $prow[0] ?></td>
                                <td><?php echo $row[1] ?></td>
                                <td><?php echo $row[2] ?></td>
                                <td><?php echo $row[3] ?></td>
                                <td class="td-actions text-center"><?php echo $prow[1] ?></td>
                                <td class="text-right"><?php echo number_format($row[4], 2) ?></td>
                                </tr>
                                <?php
                                $wtax += $row[4]; 
                            }
                            free_result($res); 
                            ?>
                            <tr>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td class="text-right"><b><?php echo number_format($wtax, 2) ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
     <?php

}

function BrowsePayouts() {

    if (isset ($_GET['gmonth'])) {
        $gmonth = $_GET['gmonth']; 
    } else {
        $sql = "SELECT MONTH(CURDATE())";
        $res = query($sql); 
        $row = fetch_array($res); 
        $gmonth = $row[0]; 
    }
    if (strlen($gmonth) == 1) $gmonth = '0'.$gmonth;
    
    if (isset ($_GET['gyear'])) {
        $gyear = $_GET['gyear']; 
    } else {
        $sql = "SELECT YEAR(CURDATE())";
        $res = query($sql); 
        $row = fetch_array($res); 
        $gyear = $row[0]; 
    }
    
    // get the current year
    $sql = "SELECT YEAR(CURDATE())";
    $res = query($sql); 
    $row = fetch_array($res); 
    $cyear = $row[0]; 

    ?>
    <div class="row">
        <div class="col-12">
            <?php
            if (isset ($_GET['DeleteAttendance']) && $_GET['DeleteAttendance'] == 1) {
                $message = 'Employee-attendance deleted from the system.'; 
                success_message($message); 
            }
            ?>
        </div>
        <div class="col-md-6">
            <select class="selectpicker" data-style="btn btn-info btn-round" title="Year" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                <?php
                for ($i=$cyear; $i>=2019; $i--) {
                    if ($gyear == $i) {
                        ?><option value="payrolls.php?feature=BrowsePayouts&gyear=<?php echo $i ?>&gmonth=<?php echo $gmonth ?>" Selected><?PHP echo $i ?></option><?PHP
                    } else {
                        ?><option value="payrolls.php?feature=BrowsePayouts&gyear=<?php echo $i ?>&gmonth=<?php echo $gmonth ?>"><?PHP echo $i ?></option><?PHP
                    }
                }
                ?>
            </select>
            &nbsp; &nbsp; 
            <select class="selectpicker" data-style="btn btn-info btn-round" title="Month" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                <?php
                for ($i=1; $i<13; $i++) {
                    if ($i == 1) { $monthname = 'January';
                    } elseif ($i == 2) { $monthname = 'February';
                    } elseif ($i == 3) { $monthname = 'March';
                    } elseif ($i == 4) { $monthname = 'April';
                    } elseif ($i == 5) { $monthname = 'May';
                    } elseif ($i == 6) { $monthname = 'June';
                    } elseif ($i == 7) { $monthname = 'July';
                    } elseif ($i == 8) { $monthname = 'August';
                    } elseif ($i == 9) { $monthname = 'September';
                    } elseif ($i == 10) { $monthname = 'October';
                    } elseif ($i == 11) { $monthname = 'November';
                    } elseif ($i == 12) { $monthname = 'December'; }

                    if ($gmonth == $i) {
                        ?><option value="payrolls.php?feature=BrowsePayouts&gyear=<?php echo $gyear ?>&gmonth=<?php echo $i ?>" Selected><?PHP echo $monthname ?></option><?PHP
                    } else {
                        ?><option value="payrolls.php?feature=BrowsePayouts&gyear=<?php echo $gyear ?>&gmonth=<?php echo $i ?>"><?PHP echo $monthname ?></option><?PHP
                    }
                }
                ?>
            </select>
        </div>
        <div class="col-md-6">
            <button class="btn btn-success btn-round">
                <a class="text-white" href="payrolls.php?feature=AddPayout"><i class="fa fa-plus"></i> Add Pay Out</a>
            </button>
        </div>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Contractors' Payouts</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="10%"></th>
                            <th width="15%">Date</th>
                            <th width="20%">Payout Category</th>
                            <th width="20%">Leader</th>
                            <th width="20%">Approved By</th>
                            <th width="15%">Total</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT p.pid, DATE_FORMAT(p.pdate, '%b %e, %Y'), p.butler_category,
                                        p.payout_category, p.leader_name, CONCAT(e.LastName,', ',e.FirstName), p.ptotal
                                    FROM payouts p LEFT JOIN employees e ON p.approved_by = e.EmployeeID 
                                    WHERE MONTH(p.pdate) = '$gmonth' AND YEAR(p.pdate) = '$gyear'
                                    ORDER BY p.pdate DESC";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="View Payout" class="btn btn-info btn-link">
                                            <a class="text-info" href="payrolls.php?feature=ViewPayout&pid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Edit Payout" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="payrolls.php?feature=EditPayout&pid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Payout" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="payrolls.php?feature=DeletePayout&pid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td class="text-center"><?php echo $row[1] ?></td>
                                    <td class="text-center"><?php echo $row[3] == 1 ? 'Normal' : 'Adjustment' ?></td>
                                    <td><?php echo $row[4] ?></td>
                                    <td><?php echo $row[5] ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 2) ?></td>
                                </tr>
                                <?php
                            }
                            free_result($res); 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function ViewPayout($pid) {

    $sql = "SELECT DATE_FORMAT(p.pdate, '%b %e, %Y'), p.butler_category, p.leader_name, 
                p.payout_category, CONCAT(e1.LastName,', ',e1.FirstName), 
                CONCAT(e2.LastName,', ',e2.FirstName), DATE_FORMAT(p.reviewed_date, '%b %e, %Y'), 
                DATE_FORMAT(p.approved_date, '%b %e, %Y'), CONCAT(u.LastName,', ',u.FirstName), 
                DATE_FORMAT(p.UserDTime, '%b %e, %Y %h:%i %p')
            FROM payouts p 
                LEFT JOIN employees e1 ON p.reviewed_by = e1.EmployeeID
                LEFT JOIN employees e2 ON p.approved_by = e2.EmployeeID
                INNER JOIN users u ON p.UserID = u.UserID
            WHERE p.pid = '$pid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-12">
        <?php
        if (isset ($_GET['AddPayout']) && $_GET['AddPayout'] == 1) {
            $message = 'Contractors payout added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditPayout']) && $_GET['EditPayout'] == 1) {
            $message = 'Contractors payout updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['AddPayoutEntry']) && $_GET['AddPayoutEntry'] == 1) {
            $message = 'Payout entry added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditPayoutEntry']) && $_GET['EditPayoutEntry'] == 1) {
            $message = 'Payout entry updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['DeletePayoutEntry']) && $_GET['DeletePayoutEntry'] == 1) {
            $message = 'Payout entry deleted from the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-12">
        &nbsp; &nbsp; 
        <button class="btn btn-warning btn-round">
            <a class="text-white" href="payrolls.php?feature=EditPayout&pid=<?php echo $pid ?>"><i class="material-icons">edit</i> Update Payout</a>
        </button>
        &nbsp; &nbsp; 
        <button class="btn btn-danger btn-round">
            <a class="text-white" href="payrolls.php?feature=DeletePayout&pid=<?php echo $pid ?>"><i class="material-icons">delete</i> Delete Payout</a>
        </button>
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Payout Details</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <tbody>
                            <tr>
                                <td width="20%">Date</td>
                                <td width="30%"><b><?php echo $row[0] ?></b></td>
                                <td width="20%"></td>
                                <td width="30%"></td>
                            </tr>
                            <tr>
                                <td>Team Leader</td>
                                <td><b><?php echo $row[2] ?></b></td>
                                <td>Payout Category</td>
                                <td><b><?php echo $row[3] == 1 ? 'Normal' : 'Adjustment' ?></b></td>
                            </tr>
                            <tr>
                                <td>Reviewed By</td>
                                <td><b><?php echo $row[4] ?></b></td>
                                <td>Approved By</td>
                                <td><b><?php echo $row[5] ?></b></td>
                            </tr>
                            <tr>
                                <td>Date Reviewd</td>
                                <td><b><?php echo $row[6] ?></b></td>
                                <td>Date Approved</td>
                                <td><b><?php echo $row[7] ?></b></td>
                            </tr>
                            <tr>
                                <td>Updated By</td>
                                <td><b><?php echo $row[8] ?></b></td>
                                <td>Date Updated</td>
                                <td><b><?php echo $row[9] ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <br />
    <div class="col-md-12">
        &nbsp; &nbsp; 
        <button class="btn btn-success btn-round">
            <a class="text-white" href="payrolls.php?feature=AddPayoutEntry&pid=<?php echo $pid ?>"><i class="fa fa-plus"></i> Add Another Entry</a>
        </button>
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Payout Entries</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="10%"></th>
                            <th width="12%">Butler Name</th>
                            <th width="18%">Client Name</th>
                            <th width="20%">Work Done</th>
                            <th width="10%">Payout</th>
                            <th width="10%">Add On</th>
                            <th width="10%">Deductions</th>
                            <th width="10%">Total</th>
                        </thead>
                        <tbody>
                            <?php
                            $payout = 0; $addon = 0; $deductions = 0; $ptotal = 0; 

                            $sql = "SELECT pd.pdid, CONCAT(e.LastName,', ',e.FirstName), 
                                        pd.ClientName, pd.WorkDone, pd.payout, pd.addon, pd.deductions, pd.ptotal
                                    FROM payouts_details pd INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                    WHERE pd.pid = '$pid' 
                                    ORDER BY pd.pdid";
                            $pres = query($sql); 
                            while ($prow = fetch_array($pres)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Edit Payout Entry" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="payrolls.php?feature=EditPayoutEntry&pdid=<?php echo $prow[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Payout Entry" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="payrolls.php?feature=DeletePayoutEntry&pdid=<?php echo $prow[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td><?php echo $prow[1] ?></td>
                                    <td><?php echo $prow[2] ?></td>
                                    <td><?php echo $prow[3] ?></td>
                                    <td class="text-right"><?php echo number_format($prow[4], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($prow[5], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($prow[6], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($prow[7], 2) ?></td>
                                </tr>
                                <?php
                                $payout += $prow[4]; $addon += $prow[5]; $deductions += $prow[6]; $ptotal += $prow[7];
                            }
                            free_result($pres); 
                            ?>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td><b>TOTAL</b></td>
                                <td class="text-right"><b><?php echo number_format($payout, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($addon, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($deductions, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($ptotal, 2) ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php
}

function AddPayout() {

    // get the current date
    $sql = "SELECT CURDATE()";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-success">Add Payout</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-3 col-form-label">Date *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="pdate" required="true" <?php if (isset($_GET['pdate'])) { ?>value="<?php echo $_GET['pdate'] ?>"<?php } else { ?>value="<?php echo $row[0] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <!--
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Payout Category *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="payout_category" required="true">
                                    <option value="0">--- Select ---</option>
                                    <option value="1">Normal</option>
                                    <option value="2">Adjustment</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    -->
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Team Leader *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="leader_name" required="true" <?php if (isset($_GET['leader_name'])) { ?>value="<?php echo $_GET['leader_name'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Reviewed By *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="reviewed_by" required="true">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Date Reviewed *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="reviewed_date" required="true" <?php if (isset($_GET['reviewed_date'])) { ?>value="<?php echo $_GET['reviewed_date'] ?>"<?php } else { ?>value="<?php echo $row[0] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Approved By *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="approved_by" required="true">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Date Approved *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="approved_date" required="true" <?php if (isset($_GET['approved_date'])) { ?>value="<?php echo $_GET['approved_date'] ?>"<?php } else { ?>value="<?php echo $row[0] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-9">
                            <h3 class="text-success">1st Entry (Required)</h3>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Butler *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID1" required="true">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID = 11
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Client Name *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ClientName1" required="true" <?php if (isset($_GET['ClientName1'])) { ?>value="<?php echo $_GET['ClientName1'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Work Done *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="WorkDone1" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Payout *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="payout1" required="true" step="0.01" <?php if (isset($_GET['payout1'])) { ?>value="<?php echo $_GET['payout1'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Add On *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="addon1" step="0.01" <?php if (isset($_GET['addon1'])) { ?>value="<?php echo $_GET['addon1'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Deductions </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="deductions1" step="0.01" <?php if (isset($_GET['deductions1'])) { ?>value="<?php echo $_GET['deductions1'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-9">
                            <h3 class="text-success">2nd Entry (Optional)</h3>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Butler </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID2">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID = 11
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Client Name </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ClientName2" <?php if (isset($_GET['ClientName2'])) { ?>value="<?php echo $_GET['ClientName2'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Work Done </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="WorkDone2" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Payout </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="payout2" step="0.01" <?php if (isset($_GET['payout2'])) { ?>value="<?php echo $_GET['payout2'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Add On </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="addon2" step="0.01" <?php if (isset($_GET['addon2'])) { ?>value="<?php echo $_GET['addon2'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Deductions </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="deductions2" step="0.01" <?php if (isset($_GET['deductions2'])) { ?>value="<?php echo $_GET['deductions2'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-9">
                            <h3 class="text-success">3rd Entry (Optional)</h3>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Butler </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID3">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID = 11
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Client Name </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ClientName3" <?php if (isset($_GET['ClientName3'])) { ?>value="<?php echo $_GET['ClientName3'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Work Done </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="WorkDone3" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Payout </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="payout3" step="0.01" <?php if (isset($_GET['payout3'])) { ?>value="<?php echo $_GET['payout3'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Add On </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="addon3" step="0.01" <?php if (isset($_GET['addon3'])) { ?>value="<?php echo $_GET['addon3'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Deductions </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="deductions3" step="0.01" <?php if (isset($_GET['deductions3'])) { ?>value="<?php echo $_GET['deductions3'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddPayout" value="1">
                        <button type="submit" class="btn btn-success">Submit Payout</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditPayout($pid) {

    $sql = "SELECT pdate, butler_category, payout_category, leader_name, reviewed_by, reviewed_date, approved_by, approved_date
            FROM payouts 
            WHERE pid = '$pid'"; 
    $res = query($sql); 
    $row = fetch_array($res); 
    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-warning">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-warning">Update Payout</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-3 col-form-label">Date *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="pdate" required="true" value="<?php echo $row[0] ?>" />
                            </div>
                        </div>
                    </div>
                    <!--
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Butler Category *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="butler_category" required="true">
                                    <?php
                                    if ($row[1] == 1) {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1" Selected>Handyman</option>
                                        <option value="2">Cleaner</option>
                                        <?php
                                    } elseif ($row[1] == 2) {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1">Handyman</option>
                                        <option value="2" Selected>Cleaner</option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1">Handyman</option>
                                        <option value="2">Cleaner</option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    -->
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Payout Category *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="payout_category" required="true">
                                    <?php 
                                    if ($row[2] == 1) {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1" Selected>Normal</option>
                                        <option value="2">Adjustment</option>
                                        <?php
                                    } elseif ($row[2] == 2) {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1">Normal</option>
                                        <option value="2" Selected>Adjustment</option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="0">--- Select ---</option>
                                        <option value="1">Normal</option>
                                        <option value="2">Adjustment</option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Team Leader *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="leader_name" required="true" value="<?php echo $row[3] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Reviewed By *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="reviewed_by" required="true">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        if ($row[4] == $erow[0]) {
                                            ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                        } else {
                                            ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                        }
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Date Reviewed *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="reviewed_date" required="true" value="<?php echo $row[5] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Approved By *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="approved_by" required="true">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        if ($row[6] == $erow[0]) {
                                            ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                        } else {
                                            ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                        }
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Date Approved *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="approved_date" required="true" value="<?php echo $row[7] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="pid" value="<?php echo $pid ?>">
                        <input type="hidden" name="SubmitEditPayout" value="1">
                        <button type="submit" class="btn btn-warning">Update Payout</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeletePayout($pid) {

    $sql = "SELECT DATE_FORMAT(p.pdate, '%b %e, %Y'), p.butler_category, 
                p.payout_category, p.leader_name, CONCAT(e1.LastName,', ',e1.FirstName), 
                DATE_FORMAT(p.reviewed_date, '%b %e, %Y'), CONCAT(e2.LastName,', ',e2.FirstName), 
                DATE_FORMAT(p.approved_date, '%b %e, %Y'), p.ptotal, CONCAT(u.LastName,', ',u.FirstName), 
                DATE_FORMAT(p.UserDTime, '%b %e, %Y %h:%i %p')
            FROM payouts p 
                LEFT JOIN employees e1 ON p.reviewed_by = e1.EmployeeID
                LEFT JOIN employees e2 ON p.approved_by = e2.EmployeeID
                INNER JOIN users u ON p.UserID = u.UserID
            WHERE p.pid = '$pid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-danger">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h4 class="card-title">Delete Payout</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                            <tr>
                                    <td width="40%">Date</td>
                                    <td width="60%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Butler Category</td>
                                    <td><b><?php echo $row[1] == 1 ? 'Handyman' : 'Cleaner' ?></b></td>
                                </tr>
                                <tr>
                                    <td>Payout Category</td>
                                    <td><b><?php echo $row[2] == 1 ? 'Normal' : 'Adjustment' ?></b></td>
                                </tr>
                                <tr>
                                    <td>Team Leader</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Reviewed By</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Reviewed</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Approved By</td>
                                    <td><b><?php echo $row[6] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Approved</td>
                                    <td><b><?php echo $row[7] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Total Payout</td>
                                    <td><b><?php echo number_format($row[8], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Updated By</td>
                                    <td><b><?php echo $row[9] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Updated</td>
                                    <td><b><?php echo $row[10] ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="pid" value="<?php echo $pid ?>">
                            <input type="hidden" name="SubmitDeletePayout" value="1">
                            <button type="submit" class="btn btn-danger">Delete Payout</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function AddPayoutEntry($pid) {

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-success">Add Payout Entries</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-9">
                            <h3 class="text-success">1st Entry (Required)</h3>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Butler *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID1" required="true">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID = 11
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Client Name *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ClientName1" required="true" <?php if (isset($_GET['ClientName1'])) { ?>value="<?php echo $_GET['ClientName1'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Work Done *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="WorkDone1" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Payout *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="payout1" required="true" <?php if (isset($_GET['payout1'])) { ?>value="<?php echo $_GET['payout1'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Add On </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="addon1" <?php if (isset($_GET['addon1'])) { ?>value="<?php echo $_GET['addon1'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Deductions </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="deductions1" <?php if (isset($_GET['deductions1'])) { ?>value="<?php echo $_GET['deductions1'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-9">
                            <h3 class="text-success">2nd Entry (Optional)</h3>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Butler </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID2">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID = 11
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Client Name </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ClientName2" <?php if (isset($_GET['ClientName2'])) { ?>value="<?php echo $_GET['ClientName2'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Work Done </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="WorkDone2" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Payout </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="payout2" <?php if (isset($_GET['payout2'])) { ?>value="<?php echo $_GET['payout2'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Add On </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="addon2" <?php if (isset($_GET['addon2'])) { ?>value="<?php echo $_GET['addon2'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Deductions </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="deductions2" <?php if (isset($_GET['deductions2'])) { ?>value="<?php echo $_GET['deductions2'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-9">
                            <h3 class="text-success">3rd Entry (Optional)</h3>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Butler </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID3">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID = 11
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Client Name </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ClientName3" <?php if (isset($_GET['ClientName3'])) { ?>value="<?php echo $_GET['ClientName3'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Work Done </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="WorkDone3" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Payout </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="payout3" <?php if (isset($_GET['payout3'])) { ?>value="<?php echo $_GET['payout3'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Add On </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="addon3" <?php if (isset($_GET['addon3'])) { ?>value="<?php echo $_GET['addon3'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Deductions </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="deductions3" <?php if (isset($_GET['deductions3'])) { ?>value="<?php echo $_GET['deductions3'] ?>"<?php } else { ?>value="0"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="pid" value="<?php echo $pid ?>">
                        <input type="hidden" name="SubmitAddPayoutEntry" value="1">
                        <button type="submit" class="btn btn-success">Submit Payout Entry</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditPayoutEntry($pdid) {

    $sql = "SELECT EmployeeID, ClientName, WorkDone, payout, addon, deductions, pid
            FROM payouts_details 
            WHERE pdid = '$pdid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-warning">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h3 class="card-title text-warning">Update Payout Entry</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-3 col-form-label">Butler *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID" required="true">
                                    <option value="0">--- Select ---</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID = 11
                                            ORDER BY LastName, FirstName";
                                    $eres = query($sql); 
                                    while ($erow = fetch_array($eres)) {
                                        if ($row[0] == $erow[0]) {
                                            ?><option value="<?php echo $erow[0] ?>" Selected><?php echo $erow[1] ?></option><?php
                                        } else {
                                            ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                        }
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Client Name *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ClientName" required="true" value="<?php echo $row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Work Done *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" name="WorkDone" rows="3"><?php echo $row[2] ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Payout *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="payout" required="true" value="<?php echo $row[3] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Add On *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="addon" required="true" value="<?php echo $row[4] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Deductions </label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="deductions" value="<?php echo $row[5] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="pdid" value="<?php echo $pdid ?>">
                        <input type="hidden" name="pid" value="<?php echo $row[6] ?>">
                        <input type="hidden" name="SubmitEditPayoutEntry" value="1">
                        <button type="submit" class="btn btn-warning">Submit Payout Entry</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeletePayoutEntry($pdid) {

    $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), pd.ClientName, pd.WorkDone, pd.payout, pd.addon, pd.deductions, pd.ptotal, pd.pid 
            FROM payouts_details pd INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
            WHERE pd.pdid = '$pdid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_delete.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-danger">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h4 class="card-title">Delete Payout Entry</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                            <tr>
                                    <td width="40%">Butler</td>
                                    <td width="60%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Client Name</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Work Done</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Payout</td>
                                    <td><b><?php echo number_format($row[3], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Add On</td>
                                    <td><b><?php echo number_format($row[4], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Deductions</td>
                                    <td><b><?php echo number_format($row[5], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Net</td>
                                    <td><b><?php echo number_format($row[6], 2) ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="pdid" value="<?php echo $pdid ?>">
                            <input type="hidden" name="pid" value="<?php echo $row[7] ?>">
                            <input type="hidden" name="SubmitDeletePayoutEntry" value="1">
                            <button type="submit" class="btn btn-danger">Delete Payout Entry</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function PayrollSummary($pid) {

    // get the month and year of the payroll period
    $sql = "SELECT DATE_FORMAT(CycleStart, '%b %e, %Y'), 
                DATE_FORMAT(CycleEnd, '%b %e, %Y') 
            FROM payrolls 
            WHERE pid = '$pid'";
    $ires = query($sql); 
    $irow = fetch_array($ires); 
    
    $period_start = $irow[0]; $period_end = $irow[1]; 

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Payroll Summary</h3>
                <p class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Period: <?php echo $period_start.' to '.$period_end; ?></p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Employee</th>
                                <th>Salary</th>
                                <th>Days Payable</th>
                                <th>Basic</th>
                                <th>Allowances<br />& Overtime<br />& Adjustments</th>
                                <th>Gross</th>
                                <th>Contributions</th>
                                <th>Loans</th>
                                <th>Others</th>
                                <th>Deductions</th>
                                <th>Payable</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $basic = 0; 
                            $allowances = 0; 
                            $gross = 0; 
                            $contributions = 0; 
                            $loans = 0; 
                            $others = 0; 
                            $deductions = 0; 
                            $payable = 0; 
                            
                            $sql = "SELECT d.did, CONCAT(e.LastName,', ',e.FirstName), e.DailyRate, e.MonthlyRate,
                                        (d.wdays + d.nw_holidays + d.whdays + d.leaves), d.basic, (d.benefits + d.tut_value + d.adjustments), 
                                        d.gross, (d.sss_ee + d.sss_er + d.hdmf_ee + d.phic_ee), (d.sss_loans + d.hdmf_loans + d.loans + d.cb_loans), 
                                        (d.claims + d.cash_bond + d.mp2), d.deductions, d.payable 
                                    FROM payrolls_details d INNER JOIN employees e ON d.EmployeeID = e.EmployeeID
                                    WHERE d.pid = '$pid'
                                    ORDER BY e.DepartmentID, e.LastName, e.FirstName";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                if ($row[2] > 0 && $row[3] == 0) { 
                                    $salary = number_format($row[2], 2).'/day';
                                } elseif ($row[2] == 0 && $row[3] > 0) { 
                                    $salary = number_format($row[3], 2).'/mo.';
                                }		
                                
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Print Payslip" class="btn btn-info btn-link">
                                            <a class="text-info" target="new" href="modules/assets/tcpdf/examples/pdf_payslip.php?did=<?php echo $row[0] ?>"><i class="material-icons">print</i></a>
                                        </button>
                                    </td>
                                    <td><?php echo $row[1] ?></td>
                                    <td class="text-right"><?php echo $salary ?></td>
                                    <td class="text-right"><?php echo number_format($row[4], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[5], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[7], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[8], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[9], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[10], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[11], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[12], 2) ?></td>
                                </tr>
                                <?php
                                $basic += $row[5]; 
                                $allowances += $row[6]; 
                                $gross += $row[7]; 
                                $contributions += $row[8]; 
                                $loans += $row[9]; 
                                $others += $row[10]; 
                                $deductions += $row[11]; 
                                $payable += $row[12]; 
                            }
                            free_result($res); 
                            
                            ?>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td class="text-right"><b><?php echo number_format($basic, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($allowances, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($gross, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($contributions, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($loans, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($others, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($deductions, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($payable, 2) ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}


function PayrollBasic($pid) {

    // get the CycleID of this payroll
    $sql = "SELECT p.CycleID, DATE_FORMAT(pc.CycleStart, '%b %e, %Y'), DATE_FORMAT(pc.CycleEnd, '%b %e, %Y') 
            FROM payrolls p INNER JOIN payrolls_cycles pc ON p.CycleID = pc.CycleID 
            WHERE p.pid = '$pid'";
    $cres = query($sql); $crow = fetch_array($cres); 
    $CycleID = $crow[0]; 
    $period_start = $crow[1]; 
    $period_end = $crow[2]; 
    free_result($cres); 

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Basic Salaries</h3>
                <p class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Period: <?php echo $period_start.' to '.$period_end; ?></p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Daily Rate</th>
                                <th>RWD</th>
                                <th>RD</th>
                                <th>SH</th>
                                <th>SH+RD</th>
                                <th>RH</th>
                                <th>RH+RD</th>
                                <th>DD</th>
                                <th>DD+RD</th>
                                <th>Paid Hol</th>
                                <th>Paid Leaves</th>
                                <th>Late<br />Undertime</th>
                                <th>Basic</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $basic = 0; 
                            $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), 
                                        s.day_rate, s.wd1, s.wd2, s.wd3, s.wd4, s.wd5, s.wd6, s.wd7, s.wd8, 
                                        s.paid_nwh, s.paid_leave, 
                                        (s.wd_ut1 + s.wd_ut2 + s.wd_ut3 + s.wd_ut4 + s.wd_ut5 + s.wd_ut6 + s.wd_ut7 + s.wd_ut8), 
                                        ((
                                            (s.wd1 * s.wd_mul1 * s.day_rate) + 
                                            (s.wd2 * s.wd_mul2 * s.day_rate) + 
                                            (s.wd3 * s.wd_mul3 * s.day_rate) + 
                                            (s.wd4 * s.wd_mul4 * s.day_rate) + 
                                            (s.wd5 * s.wd_mul5 * s.day_rate) + 
                                            (s.wd6 * s.wd_mul6 * s.day_rate) + 
                                            (s.wd7 * s.wd_mul7 * s.day_rate) + 
                                            (s.wd8 * s.wd_mul8 * s.day_rate)
                                        ) + (s.paid_nwh * s.day_rate) + (s.paid_leave * s.day_rate) ) - 
                                        (
                                            (s.wd_ut1 * s.wd_mul1 * s.min_rate) + 
                                            (s.wd_ut2 * s.wd_mul2 * s.min_rate) + 
                                            (s.wd_ut3 * s.wd_mul3 * s.min_rate) + 
                                            (s.wd_ut4 * s.wd_mul4 * s.min_rate) + 
                                            (s.wd_ut5 * s.wd_mul5 * s.min_rate) + 
                                            (s.wd_ut6 * s.wd_mul6 * s.min_rate) + 
                                            (s.wd_ut7 * s.wd_mul7 * s.min_rate) + 
                                            (s.wd_ut8 * s.wd_mul8 * s.min_rate)
                                        ) 
                                    FROM payrolls_summary s INNER JOIN employees e ON s.EmployeeID = e.EmployeeID 
                                    WHERE s.CycleID = '$CycleID' AND s.EmployeeID IN (SELECT EmployeeID FROM payrolls_details WHERE pid = '$pid')
                                    ORDER BY e.DepartmentID, e.LastName, e.FirstName";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td><?php echo $row[0] ?></td>
                                    <td class="text-right"><?php echo number_format($row[1], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[2], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[3], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[4], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[5], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[7], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[8], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[9], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[10], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[11], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[12], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[13], 2) ?></td>
                                </tr>
                                <?php
                                $basic += $row[13]; 
                            }
                            free_result($res); 
                            
                            ?>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td class="text-right"><b><?php echo number_format($basic, 2) ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function PayrollBenefits($pid) {

    // get the CycleID of this payroll
    $sql = "SELECT p.CycleID, DATE_FORMAT(pc.CycleStart, '%b %e, %Y'), DATE_FORMAT(pc.CycleEnd, '%b %e, %Y') 
            FROM payrolls p INNER JOIN payrolls_cycles pc ON p.CycleID = pc.CycleID 
            WHERE p.pid = '$pid'";
    $cres = query($sql); $crow = fetch_array($cres); 
    $CycleID = $crow[0]; 
    $period_start = $crow[1]; 
    $period_end = $crow[2]; 
    free_result($cres); 

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Employees' Benefits</h3>
                <p class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Period: <?php echo $period_start.' to '.$period_end; ?></p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Type of Benefit</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $benefits = 0; 
                            $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), b.benefit, pb.benefit
                                    FROM payrolls_benefits pb 
                                        INNER JOIN employees e ON pb.EmployeeID = e.EmployeeID 
                                        INNER JOIN benefits b ON pb.bid = b.bid 
                                    WHERE pb.pid = '$pid'
                                    ORDER BY e.DepartmentID, e.LastName, e.FirstName";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td><?php echo $row[0] ?></td>
                                    <td><?php echo $row[1] ?></td>
                                    <td class="text-right"><?php echo number_format($row[2], 2) ?></td>
                                </tr>
                                <?php
                                $benefits += $row[2]; 
                            }
                            free_result($res); 
                            
                            ?>
                            <tr>
                                <td></td>
                                <td></td>
                                <td class="text-right"><b><?php echo number_format($benefits, 2) ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function PayrollGross($pid) {

    // get the CycleID of this payroll
    $sql = "SELECT p.CycleID, DATE_FORMAT(pc.CycleStart, '%b %e, %Y'), DATE_FORMAT(pc.CycleEnd, '%b %e, %Y') 
            FROM payrolls p INNER JOIN payrolls_cycles pc ON p.CycleID = pc.CycleID 
            WHERE p.pid = '$pid'";
    $cres = query($sql); $crow = fetch_array($cres); 
    $CycleID = $crow[0]; 
    $period_start = $crow[1]; 
    $period_end = $crow[2]; 
    free_result($cres); 

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Gross Salaries</h3>
                <p class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Period: <?php echo $period_start.' to '.$period_end; ?></p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th rowspan="2">Employee</th>
                                <th rowspan="2">Basic Salary</th>
                                <th colspan="8">OT</th>
                                <th rowspan="2">Total OT</th>
                                <th rowspan="2">Benefits</th>
                                <th rowspan="2">Adjustments</th>
                                <th rowspan="2">Gross</th>
                            </tr>
                            <tr>
                                <th>RWD</th>
                                <th>RD</th>
                                <th>SH</th>
                                <th>SH+RD</th>
                                <th>RH</th>
                                <th>RH+RD</th>
                                <th>DD</th>
                                <th>DD+RD</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $basic = 0; $overtime = 0; $benefits = 0; $adjustments = 0; $gross = 0; 

                            $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), 
                                        ((
                                            (s.wd1 * s.wd_mul1 * s.day_rate) + 
                                            (s.wd2 * s.wd_mul2 * s.day_rate) + 
                                            (s.wd3 * s.wd_mul3 * s.day_rate) + 
                                            (s.wd4 * s.wd_mul4 * s.day_rate) + 
                                            (s.wd5 * s.wd_mul5 * s.day_rate) + 
                                            (s.wd6 * s.wd_mul6 * s.day_rate) + 
                                            (s.wd7 * s.wd_mul7 * s.day_rate) + 
                                            (s.wd8 * s.wd_mul8 * s.day_rate)
                                        ) + (s.paid_nwh * s.day_rate) + (s.paid_leave * s.day_rate) ) - 
                                        (
                                            (s.wd_ut1 * s.wd_mul1 * s.min_rate) + 
                                            (s.wd_ut2 * s.wd_mul2 * s.min_rate) + 
                                            (s.wd_ut3 * s.wd_mul3 * s.min_rate) + 
                                            (s.wd_ut4 * s.wd_mul4 * s.min_rate) + 
                                            (s.wd_ut5 * s.wd_mul5 * s.min_rate) + 
                                            (s.wd_ut6 * s.wd_mul6 * s.min_rate) + 
                                            (s.wd_ut7 * s.wd_mul7 * s.min_rate) + 
                                            (s.wd_ut8 * s.wd_mul8 * s.min_rate)
                                        ), 
                                        s.ot1, s.ot2, s.ot3, s.ot4, s.ot5, s.ot6, s.ot7, s.ot8, 
                                        (
                                            (s.ot1 * s.ot_mul1 * s.hr_rate) + 
                                            (s.ot2 * s.ot_mul2 * s.hr_rate) + 
                                            (s.ot3 * s.ot_mul3 * s.hr_rate) + 
                                            (s.ot4 * s.ot_mul4 * s.hr_rate) + 
                                            (s.ot5 * s.ot_mul5 * s.hr_rate) + 
                                            (s.ot6 * s.ot_mul6 * s.hr_rate) + 
                                            (s.ot7 * s.ot_mul7 * s.hr_rate) + 
                                            (s.ot8 * s.ot_mul8 * s.hr_rate) 
                                        ), s.benefits, s.adjustments
                                    FROM payrolls_summary s INNER JOIN employees e ON s.EmployeeID = e.EmployeeID 
                                    WHERE s.CycleID = '$CycleID' AND s.EmployeeID IN (SELECT EmployeeID FROM payrolls_details WHERE pid = '$pid')
                                    ORDER BY e.DepartmentID, e.LastName, e.FirstName";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td><?php echo $row[0] ?></td>
                                    <td class="text-right"><?php echo number_format($row[1], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[2], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[3], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[4], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[5], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[7], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[8], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[9], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[10], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[11], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[12], 2) ?></td>
                                    <td class="text-right"><?php echo number_format(($row[1] + $row[10] + $row[11] + $row[12]), 2) ?></td>
                                </tr>
                                <?php
                                $basic += $row[1]; $overtime += $row[10]; $benefits += $row[11]; $adjustments += $row[12]; 
                                $gross += ( $row[1] + $row[10] + $row[11] + $row[12] ); 
                            }
                            free_result($res); 
                            ?>
                            <tr>
                                <td></td>
                                <td class="text-right"><b><?php echo number_format($basic, 2) ?></b></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td class="text-right"><b><?php echo number_format($overtime, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($benefits, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($adjustments, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($gross, 2) ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function PayrollContributions($pid) {

    // get the CycleID of this payroll
    $sql = "SELECT p.CycleID, DATE_FORMAT(pc.CycleStart, '%b %e, %Y'), DATE_FORMAT(pc.CycleEnd, '%b %e, %Y') 
            FROM payrolls p INNER JOIN payrolls_cycles pc ON p.CycleID = pc.CycleID 
            WHERE p.pid = '$pid'";
    $cres = query($sql); $crow = fetch_array($cres); 
    $CycleID = $crow[0]; 
    $period_start = $crow[1]; 
    $period_end = $crow[2]; 
    free_result($cres); 

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Contributions</h3>
                <p class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Period: <?php echo $period_start.' to '.$period_end; ?></p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th rowspan="2" width="12%">Employee</th>
                                <th colspan="2">SSS</th>
                                <th colspan="2">SSS Provident</th>
                                <th colspan="3">HDMF</th>
                                <th colspan="2">PHIC</th>
                                <th rowspan="2" width="08%">BIR Tax</th>
                                <th rowspan="2" width="08%">Cash Bond</th>
                            </tr>
                            <tr>
                                <th width="08%">EE</th>
                                <th width="08%">ER</th>
                                <th width="08%">EE</th>
                                <th width="08%">ER</th>
                                <th width="08%">EE</th>
                                <th width="08%">ER</th>
                                <th width="08%">MP2</th>
                                <th width="08%">EE</th>
                                <th width="08%">ER</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sss_ee = 0; $sss_er = 0; $sss_pee = 0; $sss_per = 0; $hdmf_ee = 0; $hdmf_er = 0; 
                            $mp2 = 0; $phic_ee = 0; $phic_er = 0; $birtax = 0; $cash_bond = 0; 

                            $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), pd.sss_ee, pd.sss_er, pd.sss_pee, pd.sss_per, 
                                        pd.hdmf_ee, pd.hdmf_er, pd.mp2, pd.phic_ee, pd.phic_er, pd.wtax, pd.cash_bond
                                    FROM payrolls_details pd INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                    WHERE pd.pid = '$pid'
                                    ORDER BY e.DepartmentID, e.LastName, e.FirstName";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td><?php echo $row[0] ?></td>
                                    <td class="text-right"><?php echo number_format($row[1], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[2], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[3], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[4], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[5], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[7], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[8], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[9], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[10], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[11], 2) ?></td>
                                </tr>
                                <?php
                                $sss_ee += $row[1]; $sss_er += $row[2]; $sss_pee += $row[3]; $sss_per += $row[4]; 
                                $hdmf_ee += $row[5]; $hdmf_er += $row[6]; $mp2 += $row[7]; 
                                $phic_ee += $row[8]; $phic_er += $row[9]; 
                                $birtax += $row[10]; $cash_bond += $row[11]; 
                            }
                            free_result($res); 
                            ?>
                            <tr>
                                <td></td>
                                <td class="text-right"><b><?php echo number_format($sss_ee, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($sss_er, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($sss_pee, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($sss_per, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($hdmf_ee, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($hdmf_er, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($mp2, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($phic_ee, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($phic_er, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($cash_bond, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($birtax, 2) ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function PayrollLoans($pid) {

    // get the CycleID of this payroll
    $sql = "SELECT p.CycleID, DATE_FORMAT(pc.CycleStart, '%b %e, %Y'), DATE_FORMAT(pc.CycleEnd, '%b %e, %Y') 
            FROM payrolls p INNER JOIN payrolls_cycles pc ON p.CycleID = pc.CycleID 
            WHERE p.pid = '$pid'";
    $cres = query($sql); $crow = fetch_array($cres); 
    $CycleID = $crow[0]; 
    $period_start = $crow[1]; 
    $period_end = $crow[2]; 
    free_result($cres); 

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Employees' Loans</h3>
                <p class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Period: <?php echo $period_start.' to '.$period_end; ?></p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th width="28%">Employee</th>
                                <th width="18%">SSS</th>
                                <th width="18%">HDMF</th>
                                <th width="18%">Company</th>
                                <th width="18%">Cash Bond</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sss_loans = 0; $hdmf_loans = 0; $loans = 0; $cb_loans = 0; 

                            $sql = "SELECT pd.EmployeeID, CONCAT(e.LastName,', ',e.FirstName), pd.sss_loans, pd.hdmf_loans, pd.loans, pd.cb_loans
                                    FROM payrolls_details pd INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                    WHERE pd.pid = '$pid'
                                    ORDER BY e.DepartmentID, e.LastName, e.FirstName";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td><?php echo $row[1] ?></td>
                                    <td class="text-right"><?php 
                                        $sql = "SELECT ldesc, amount FROM payrolls_loans 
                                                WHERE agency = 1 AND pid = '$pid' AND EmployeeID = '$row[0]'";
                                        $sss_res = query($sql); 
                                        while ($sss_row = fetch_array($sss_res)) {
                                            echo $sss_row[0].': '.number_format($sss_row[1], 2).'<br />';
                                        }
                                        free_result($sss_res); 
                                        if ($row[2] > 0) echo '<b>Total: '.number_format($row[2], 2).'</b>'; else echo '0.00';
                                        ?></td>
                                    <td class="text-right"><?php 
                                        $sql = "SELECT ldesc, amount FROM payrolls_loans 
                                                WHERE agency = 2 AND pid = '$pid' AND EmployeeID = '$row[0]'";
                                        $hdmf_res = query($sql); 
                                        while ($hdmf_row = fetch_array($hdmf_res)) {
                                            echo $hdmf_row[0].': '.number_format($hdmf_row[1], 2).'<br />';
                                        }
                                        free_result($hdmf_res); 
                                        if ($row[3] > 0) echo '<b>Total: '.number_format($row[3], 2).'</b>'; else echo '0.00';
                                        ?></td>
                                    <td class="text-right"><?php 
                                        $sql = "SELECT ldesc, amount FROM payrolls_loans 
                                                WHERE agency = 3 AND pid = '$pid' AND EmployeeID = '$row[0]'";
                                        $lres = query($sql); 
                                        while ($lrow = fetch_array($lres)) {
                                            echo $lrow[0].': '.number_format($lrow[1], 2).'<br />';
                                        }
                                        free_result($lres); 
                                        if ($row[4] > 0) echo '<b>Total: '.number_format($row[4], 2).'</b>'; else echo '0.00';
                                        ?></td>
                                    <td class="text-right"><?php 
                                        $sql = "SELECT ldesc, amount FROM payrolls_loans 
                                                WHERE agency = 4 AND pid = '$pid' AND EmployeeID = '$row[0]'";
                                        $cb_res = query($sql); 
                                        while ($cb_row = fetch_array($cb_res)) {
                                            echo $cb_row[0].': '.number_format($cb_row[1], 2).'<br />';
                                        }
                                        free_result($cb_res); 
                                        if ($row[5] > 0) echo '<b>Total: '.number_format($row[5], 2).'</b>'; else echo '0.00';
                                        ?></td>
                                </tr>
                                <?php
                                $sss_loans += $row[2]; $hdmf_loans += $row[3]; 
                                $loans += $row[4]; $cb_loans += $row[5]; 
                            }
                            free_result($res); 
                            ?>
                            <tr>
                                <td></td>
                                <td class="text-right"><b><?php echo number_format($sss_loans, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($hdmf_loans, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($loans, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($cb_loans, 2) ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function PayrollOthers($pid) {

    // get the CycleID of this payroll
    $sql = "SELECT p.CycleID, DATE_FORMAT(pc.CycleStart, '%b %e, %Y'), DATE_FORMAT(pc.CycleEnd, '%b %e, %Y') 
            FROM payrolls p INNER JOIN payrolls_cycles pc ON p.CycleID = pc.CycleID 
            WHERE p.pid = '$pid'";
    $cres = query($sql); $crow = fetch_array($cres); 
    $CycleID = $crow[0]; 
    $period_start = $crow[1]; 
    $period_end = $crow[2]; 
    free_result($cres); 

    ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Employees' Disbursements</h3>
                <p class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Period: <?php echo $period_start.' to '.$period_end; ?></p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th width="50%">Employee</th>
                                <th width="50%">Disbursements</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $disbursements = 0; 

                            $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), pd.claims
                                    FROM payrolls_details pd INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                    WHERE pd.pid = '$pid'
                                    ORDER BY e.DepartmentID, e.LastName, e.FirstName";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td><?php echo $row[0] ?></td>
                                    <td class="text-right"><?php echo number_format($row[1], 2) ?></td>
                                </tr>
                                <?php
                                $disbursements += $row[1]; 
                            }
                            free_result($res); 
                            ?>
                            <tr>
                                <td></td>
                                <td class="text-right"><b><?php echo number_format($disbursements, 2) ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}
