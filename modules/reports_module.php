<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include("../".$_SESSION['DirectoryName']."/db.php");
include("capstone-db.php");
include("fxns.php");

function ReportsHRIS() {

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
                    ?><option value="reports.php?feature=ReportsHRIS&gyear=<?php echo $i ?>&gmonth=<?php echo $gmonth ?>" Selected><?PHP echo $i ?></option><?PHP
                } else {
                    ?><option value="reports.php?feature=ReportsHRIS&gyear=<?php echo $i ?>&gmonth=<?php echo $gmonth ?>"><?PHP echo $i ?></option><?PHP
                }
            }
            ?>
        </select>
        &nbsp; &nbsp; 
        <select class="selectpicker" data-style="btn btn-info btn-round" title="Month" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
            <?php
            if ($gmonth == 0) {
                ?><option value="reports.php?feature=ReportsHRIS&gyear=<?php echo $gyear ?>&gmonth=0" Selected>All Months</option><?php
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

                    ?><option value="reports.php?feature=ReportsHRIS&gyear=<?php echo $gyear ?>&gmonth=<?php echo $i ?>"><?PHP echo $monthname ?></option><?PHP
                }
            } else {
                ?><option value="reports.php?feature=ReportsHRIS&gyear=<?php echo $gyear ?>&gmonth=0">All Months</option><?php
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
                        ?><option value="reports.php?feature=ReportsHRIS&gyear=<?php echo $gyear ?>&gmonth=<?php echo $i ?>" Selected><?PHP echo $monthname ?></option><?PHP
                    } else {
                        ?><option value="reports.php?feature=ReportsHRIS&gyear=<?php echo $gyear ?>&gmonth=<?php echo $i ?>"><?PHP echo $monthname ?></option><?PHP
                    }
                }
            }
            ?>
        </select>
    </div>
    <br />
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Workforce Management Reports</h4>
            </div>
            <div class="card-body">
                <div id="accordion" role="tablist">
                    <div class="card-collapse">
                        <div class="card-header" role="tab" id="headingOne">
                            <h5 class="mb-0">
                                <a data-toggle="collapse" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="collapsed">Promotions<i class="material-icons">keyboard_arrow_down</i></a>
                            </h5>
                        </div>
                        <div id="collapseOne" class="collapse show" role="tabpanel" aria-labelledby="headingOne" data-parent="#accordion" style="">
                            <div class="card-body">

                                <div class="material-datatables">
                                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                        <thead>
                                            <tr>
                                            <th width="10%" class="disabled-sorting text-center"></th>
                                            <th width="08%">Date</th>
                                            <th width="13%">Employee</th>
                                            <th width="23%">Position</th>
                                            <th width="10%">Status</th>
                                            <th width="08%">Salary</th>
                                            <th width="08%">Benefits</th>
                                            <th width="10%">Encoder</th>
                                            <th width="10%">Date Updated</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($gmonth == 0) {
                                                $sql = "SELECT pr.epid, DATE_FORMAT(pr.adate, '%m/%d/%Y'), 
                                                            CONCAT(e.LastName,', ',e.FirstName), p.PositionName, 
                                                            et.EmployeeTypeName, pr.salary, pr.benefits, 
                                                            u.LastName, DATE_FORMAT(pr.UserDTime, '%m/%d/%Y'), pr.EmployeeID
                                                        FROM employees_promotions pr
                                                            INNER JOIN employees e ON pr.EmployeeID = e.EmployeeID
                                                            INNER JOIN positions p ON pr.PositionID = p.PositionID
                                                            INNER JOIN employees_types et ON pr.EmployeeTypeID = et.EmployeeTypeID
                                                            INNER JOIN users u ON pr.UserID = u.UserID
                                                        WHERE YEAR(pr.UserDTime) = '$gyear' 
                                                        ORDER BY pr.adate DESC";
                                            } else {
                                                $sql = "SELECT pr.epid, DATE_FORMAT(pr.adate, '%m/%d/%Y'), 
                                                            CONCAT(e.LastName,', ',e.FirstName), p.PositionName, 
                                                            et.EmployeeTypeName, pr.salary, pr.benefits, 
                                                            u.LastName, DATE_FORMAT(pr.UserDTime, '%m/%d/%Y'), pr.EmployeeID
                                                        FROM employees_promotions pr
                                                            INNER JOIN employees e ON pr.EmployeeID = e.EmployeeID
                                                            INNER JOIN positions p ON pr.PositionID = p.PositionID
                                                            INNER JOIN employees_types et ON pr.EmployeeTypeID = et.EmployeeTypeID
                                                            INNER JOIN users u ON pr.UserID = u.UserID
                                                        WHERE MONTH(pr.UserDTime) = '$gmonth' AND YEAR(pr.UserDTime) = '$gyear' 
                                                        ORDER BY pr.adate DESC";
                                            }
                                            $res = query($sql); 
                                            while ($row = fetch_array($res)) {
                                            ?>
                                            <tr>
                                                <td class="td-actions text-center">
                                                    <button type="button" rel="tooltip" title="Update Promotion" class="btn btn-warning btn-link">
                                                        <a class="text-warning" href="hris.php?feature=EditPromotion&epid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                                    </button>
                                                    <button type="button" rel="tooltip" title="Delete Promotion" class="btn btn-danger btn-link">
                                                        <a class="text-danger" href="hris.php?feature=DeletePromotion&epid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                                    </button>
                                                </td>
                                                <td class="text-center"><?php echo $row[1] ?></td>
                                                <td><a class="text-info" href="hris.php?ViewEmployee&EmployeeID=<?php echo $row[9] ?>"><?php echo $row[2] ?></a></td>
                                                <td><?php echo $row[3] ?></td>
                                                <td><?php echo $row[4] ?></td>
                                                <td class="text-right"><?php echo number_format($row[5], 2) ?></td>
                                                <td class="text-right"><?php echo number_format($row[6], 2) ?></td>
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
                <div class="card-collapse">
                    <div class="card-header" role="tab" id="headingTwo">
                        <h5 class="mb-0">
                            <a class="collapsed" data-toggle="collapse" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Separations<i class="material-icons">keyboard_arrow_down</i></a>
                        </h5>
                    </div>
                    <div id="collapseTwo" class="collapse" role="tabpanel" aria-labelledby="headingTwo" data-parent="#accordion">
                        <div class="card-body">

                            <div class="material-datatables">
                                <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                    <thead>
                                        <tr>
                                        <th width="10%" class="disabled-sorting text-center"></th>
                                        <th width="12%">Employee</th>
                                        <th width="15%">Position</th>
                                        <th width="08%">Salary</th>
                                        <th width="10%">Benefits</th>
                                        <th width="08%">Date</th>
                                        <th width="10%">Mode</th>
                                        <th width="15%">Encoder</th>
                                        <th width="12%">Updated</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                        $sql = "SELECT s.sid, CONCAT(e.LastName,', ',e.FirstName), p.PositionName, 
                                                    s.salary, s.benefits, DATE_FORMAT(s.sdate, '%m/%d/%y'),
                                                    s.mode, CONCAT(u.LastName,', ',u.FirstName), 
                                                    DATE_FORMAT(s.UserDTime, '%m/%d/%y %h:%i%p'), s.EmployeeID 
                                                FROM employees_separations s
                                                    INNER JOIN employees e ON s.EmployeeID = e.EmployeeID
                                                    INNER JOIN positions p ON s.PositionID = p.PositionID
                                                    INNER JOIN users u ON s.UserID = u.UserID
                                                ORDER BY s.sdate DESC";
                                        $res = query($sql); 
                                        while ($row = fetch_array($res)) {
                                        ?>
                                        <tr>
                                            <td class="td-actions text-center">
                                                <button type="button" rel="tooltip" title="Update Separation" class="btn btn-warning btn-link">
                                                    <a class="text-warning" href="hris.php?feature=EditSeparation&sid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                                </button>
                                                <button type="button" rel="tooltip" title="Delete Separation" class="btn btn-danger btn-link">
                                                    <a class="text-danger" href="hris.php?feature=DeleteSeparation&sid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                                </button>
                                            </td>
                                            <td><a href="hris.php?EmployeeID=<?php echo $row[9] ?>"><?php echo $row[1] ?></a></td>
                                            <td><?php echo $row[2] ?></td>
                                            <td class="text-right"><?php echo number_Format($row[3], 2) ?></td>
                                            <td class="text-right"><?php echo number_Format($row[4], 2) ?></td>
                                            <td class="text-center"><?php echo $row[5] ?></td>
                                            <td><?php 
                                                if ($row[6] == 1) { echo 'Transfer';
                                                } elseif ($row[6] == 2) { echo 'Retirement';
                                                } elseif ($row[6] == 3) { echo 'Resignation';
                                                } elseif ($row[6] == 4) { echo 'Termination';
                                                } elseif ($row[6] == 5) { echo 'Dismissal';
                                                } elseif ($row[6] == 6) { echo 'Dropped';
                                                }
                                                ?></td>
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
                <div class="card-collapse">
                    <div class="card-header" role="tab" id="headingThree">
                        <h5 class="mb-0">
                            <a class="collapsed" data-toggle="collapse" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Disciplinary Actions<i class="material-icons">keyboard_arrow_down</i></a>
                        </h5>
                    </div>
                    <div id="collapseThree" class="collapse" role="tabpanel" aria-labelledby="headingThree" data-parent="#accordion">
                        <div class="card-body">

                            <div class="material-datatables">
                                <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th width="14%" class="disabled-sorting text-center"></th>
                                            <th width="10%">Issued On</th>
                                            <th width="15%">Employee</th>
                                            <th width="15%">Violation</th>
                                            <th width="10%">Date</th>
                                            <th width="18%">Place</th>
                                            <th width="18%">Decision</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = "SELECT d.did, DATE_FORMAT(d.ddate, '%b %e, %Y'), 
                                                CONCAT(e.Lastname,', ',e.FirstName), v.vname, 
                                                DATE_FORMAT(d.vdtime, '%b %e, %Y'), 
                                                d.vplace, d.decision, d.EmployeeID
                                                FROM employees_disciplinaries d 
                                                INNER JOIN employees e ON d.EmployeeID = e.EmployeeID 
                                                INNER JOIN violation_types v ON d.vid = v.vid 
                                                ORDER BY d.vdtime DESC";
                                        $res = query($sql); 
                                        while ($row = fetch_array($res)) {

                                        if ($row[6] == 1) { $decision = 'Justified'; 
                                        } elseif ($row[6] == 2) { $decision = 'Reprimanded'; 
                                        } elseif ($row[6] == 3) { $decision = '1st Warning'; 
                                        } elseif ($row[6] == 4) { $decision = '2nd Warning'; 
                                        } elseif ($row[6] == 5) { $decision = 'Suspension'; 
                                        } elseif ($row[6] == 6) { $decision = 'Dismissal'; 
                                        }

                                        ?>
                                        <tr>
                                            <td class="td-actions text-center">
                                                <button type="button" rel="tooltip" title="Update Disciplinary Action" class="btn btn-warning btn-link">
                                                    <a class="text-warning" href="hris.php?feature=EditAction&sid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                                </button>
                                                <button type="button" rel="tooltip" title="Delete Disciplinary Action" class="btn btn-danger btn-link">
                                                    <a class="text-danger" href="hris.php?feature=DeleteAction&sid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                                </button>
                                            </td>
                                            <td class="text-center"><?php echo $row[1] ?></td>
                                            <td><a class="text-info" href="hris.php?EmployeeID=<?php echo $row[7] ?>"><?php echo $row[2] ?></a></td>
                                            <td><?php echo $row[3] ?></td>
                                            <td class="text-center"><?php echo $row[4] ?></td>
                                            <td><?php echo $row[5] ?></td>
                                            <td><?php echo $decision ?></td>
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
                </div>
            </div>
        </div>
    </div>
    <?php
}

function ReportsPayroll() {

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
                    ?><option value="reports.php?feature=ReportsPayroll&gyear=<?php echo $i ?>&gmonth=<?php echo $gmonth ?>" Selected><?PHP echo $i ?></option><?PHP
                } else {
                    ?><option value="reports.php?feature=ReportsPayroll&gyear=<?php echo $i ?>&gmonth=<?php echo $gmonth ?>"><?PHP echo $i ?></option><?PHP
                }
            }
            ?>
        </select>
        &nbsp; &nbsp; 
        <select class="selectpicker" data-style="btn btn-info btn-round" title="Month" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
            <?php
            if ($gmonth == 0) {
                ?><option value="reports.php?feature=ReportsPayroll&gyear=<?php echo $gyear ?>&gmonth=0" Selected>All Months</option><?php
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

                    ?><option value="reports.php?feature=ReportsPayroll&gyear=<?php echo $gyear ?>&gmonth=<?php echo $i ?>"><?PHP echo $monthname ?></option><?PHP
                }
            } else {
                ?><option value="reports.php?feature=ReportsPayroll&gyear=<?php echo $gyear ?>&gmonth=0">All Months</option><?php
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
                        ?><option value="reports.php?feature=ReportsPayroll&gyear=<?php echo $gyear ?>&gmonth=<?php echo $i ?>" Selected><?PHP echo $monthname ?></option><?PHP
                    } else {
                        ?><option value="reports.php?feature=ReportsPayroll&gyear=<?php echo $gyear ?>&gmonth=<?php echo $i ?>"><?PHP echo $monthname ?></option><?PHP
                    }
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
                        <i class="material-icons">people</i> Gross & Net Salaries
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#link2" role="tablist">
                        <i class="material-icons">person</i> SSS Premiums
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#link3" role="tablist">
                        <i class="material-icons">info</i> PagIbig Premiums
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#link4" role="tablist">
                        <i class="material-icons">work</i> PhilHealth Premiums
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#link5" role="tablist">
                        <i class="material-icons">attach_money</i> BIR Taxes
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-space tab-subcategories">
                    <div class="tab-pane active" id="link1">

                        <?php
                        gross_salaries($gyear, $gmonth);
                        ?>

                    </div>
                    <div class="tab-pane" id="link2">

                        <?php
                        sss_premium($gyear, $gmonth);
                        ?>

                    </div>
                    <div class="tab-pane" id="link3">

                        <?php
                        hdmf_premium($gyear, $gmonth);
                        ?>

                    </div>
                    <div class="tab-pane" id="link4">

                        <?php
                        phic_premium($gyear, $gmonth);
                        ?>

                    </div>
                    <div class="tab-pane" id="link5">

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

function ReportsRecruitment() {

}

function ReportsAsset() {

}





function gross_salaries($gyear, $gmonth) {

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
                            <th width="14%">Employee ID</th>
                            <th width="14%">Last Name</th>
                            <th width="14%">First Name</th>
                            <th width="14%">Middle Name</th>
                            <th width="14%">Birthdate</th>
                            <th width="14%">Gross Salary</th>
                            <th width="14%">Net Pay</th>
                        </thead>
                        <tbody>
                            <?php
                            $gross_salary = 0; $net_pay = 0; 
                            
                            if ($gmonth == 0) {
                                $sql = "SELECT DISTINCT pd.EmployeeID, e.EmployeeCode, e.LastName, 
                                            e.FirstName, e.MiddleName, SUM(pd.gross), SUM(pd.payable) 
                                        FROM payrolls_details pd 
                                            INNER JOIN payrolls p ON pd.pid = p.pid
                                            INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                        WHERE p.PYear = '$gyear'
                                        GROUP BY pd.EmployeeID 
                                        ORDER BY e.LastName, e.FirstName";
                            } else {
                                $sql = "SELECT DISTINCT pd.EmployeeID, e.EmployeeCode, e.LastName, 
                                            e.FirstName, e.MiddleName, SUM(pd.gross), SUM(pd.payable) 
                                        FROM payrolls_details pd 
                                            INNER JOIN payrolls p ON pd.pid = p.pid
                                            INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                        WHERE p.PMonth = '$gmonth' AND p.PYear = '$gyear'
                                        GROUP BY pd.EmployeeID 
                                        ORDER BY e.LastName, e.FirstName";
                            }
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                $sql = "SELECT DATE_FORMAT(bdate, '%b %e, %Y') 
                                        FROM employees_pds 
                                        WHERE EmployeeID = '$row[0]'";
                                $pres = query($sql); $pnum = num_rows($pres); 
                                if ($pnum > 0) {
                                    $prow = fetch_array($pres); 
                                    $birthdate = $prow[0]; 
                                } else {
                                    $birthdate = '<i>Not Given</i>';
                                }
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $row[1] ?></td>
                                    <td><?php echo $row[2] ?></td>
                                    <td><?php echo $row[3] ?></td>
                                    <td><?php echo $row[4] ?></td>
                                    <td class="text-center"><?php echo $birthdate ?></td>
                                    <td class="text-right"><?php echo number_format($row[5], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 2) ?></td>
                                </tr>
                                <?php
                                $gross_salary += $row[5]; 
                                $net_pay += $row[6]; 
                            }
                            free_result($res); 
                            ?>
                            <tr>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td class="text-right"><b><?php echo number_format($gross_salary, 2) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($net_pay, 2) ?></b></td>
                            </tr>
                        </tbody>
                    </table>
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
                            
                            if ($gmonth == 0) {
                                $sql = "SELECT DISTINCT pd.EmployeeID, e.LastName, e.FirstName, 
                                            e.MiddleName, SUM(pd.sss_ee), SUM(pd.sss_er), SUM(pd.sss_loans),
                                            SUM(pd.sss_ee) + SUM(pd.sss_er) + SUM(pd.sss_loans)
                                        FROM payrolls_details pd 
                                            INNER JOIN payrolls p ON pd.pid = p.pid
                                            INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                        WHERE p.PYear = '$gyear'
                                        GROUP BY pd.EmployeeID 
                                        ORDER BY e.LastName, e.FirstName";
                            } else {
                                $sql = "SELECT DISTINCT pd.EmployeeID, e.LastName, e.FirstName, 
                                            e.MiddleName, SUM(pd.sss_ee), SUM(pd.sss_er), SUM(pd.sss_loans),
                                            SUM(pd.sss_ee) + SUM(pd.sss_er) + SUM(pd.sss_loans)
                                        FROM payrolls_details pd 
                                            INNER JOIN payrolls p ON pd.pid = p.pid
                                            INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                        WHERE p.PMonth = '$gmonth' AND p.PYear = '$gyear'
                                        GROUP BY pd.EmployeeID 
                                        ORDER BY e.LastName, e.FirstName";
                            }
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
                            
                            if ($gmonth == 0) {
                                $sql = "SELECT DISTINCT pd.EmployeeID, e.LastName, e.FirstName, 
                                            e.MiddleName, SUM(pd.hdmf_ee), SUM(pd.hdmf_er), SUM(pd.hdmf_loans),
                                            SUM(pd.hdmf_ee) + SUM(pd.hdmf_er) + SUM(pd.hdmf_loans)
                                        FROM payrolls_details pd 
                                            INNER JOIN payrolls p ON pd.pid = p.pid
                                            INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                        WHERE p.PYear = '$gyear'
                                        GROUP BY pd.EmployeeID 
                                        ORDER BY e.LastName, e.FirstName";
                            } else {
                                $sql = "SELECT DISTINCT pd.EmployeeID, e.LastName, e.FirstName, 
                                            e.MiddleName, SUM(pd.hdmf_ee), SUM(pd.hdmf_er), SUM(pd.hdmf_loans),
                                            SUM(pd.hdmf_ee) + SUM(pd.hdmf_er) + SUM(pd.hdmf_loans)
                                        FROM payrolls_details pd 
                                            INNER JOIN payrolls p ON pd.pid = p.pid
                                            INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                        WHERE p.PMonth = '$gmonth' AND p.PYear = '$gyear'
                                        GROUP BY pd.EmployeeID 
                                        ORDER BY e.LastName, e.FirstName";
                            }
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
                            
                            if ($gmonth == 0) {
                                $sql = "SELECT DISTINCT pd.EmployeeID, e.LastName, e.FirstName, 
                                            e.MiddleName, SUM(pd.phic_ee), SUM(pd.phic_er), 
                                            SUM(pd.phic_ee) + SUM(pd.phic_er) 
                                        FROM payrolls_details pd 
                                            INNER JOIN payrolls p ON pd.pid = p.pid
                                            INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                        WHERE p.PYear = '$gyear'
                                        GROUP BY pd.EmployeeID 
                                        ORDER BY e.LastName, e.FirstName";
                            } else {
                                $sql = "SELECT DISTINCT pd.EmployeeID, e.LastName, e.FirstName, 
                                            e.MiddleName, SUM(pd.phic_ee), SUM(pd.phic_er), 
                                            SUM(pd.phic_ee) + SUM(pd.phic_er) 
                                        FROM payrolls_details pd 
                                            INNER JOIN payrolls p ON pd.pid = p.pid
                                            INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
                                        WHERE p.PMonth = '$gmonth' AND p.PYear = '$gyear'
                                        GROUP BY pd.EmployeeID 
                                        ORDER BY e.LastName, e.FirstName";
                            }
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
                            
                            if ($gmonth == 0) {
                                $sql = "SELECT d.EmployeeID, e.LastName, e.FirstName, e.MiddleName, SUM(d.wtax) 
                                        FROM payrolls_details d 
                                            INNER JOIN payrolls p ON d.pid = p.pid
                                            INNER JOIN payrolls_cycles c ON p.CycleID = c.CycleID
                                            INNER JOIN employees e ON d.EmployeeID = e.EmployeeID 
                                            INNER JOIN employees_pds ep ON e.EmployeeID = ep.EmployeeID 
                                        WHERE YEAR(c.PayDate) = '$gyear'
                                        GROUP BY d.EmployeeID 
                                        ORDER BY e.LastName, e.FirstName";
                            } else {
                                $sql = "SELECT d.EmployeeID, e.LastName, e.FirstName, e.MiddleName, SUM(d.wtax) 
                                        FROM payrolls_details d 
                                            INNER JOIN payrolls p ON d.pid = p.pid
                                            INNER JOIN payrolls_cycles c ON p.CycleID = c.CycleID
                                            INNER JOIN employees e ON d.EmployeeID = e.EmployeeID 
                                            INNER JOIN employees_pds ep ON e.EmployeeID = ep.EmployeeID 
                                        WHERE MONTH(c.PayDate) = '$gmonth' AND YEAR(c.PayDate) = '$gyear'
                                        GROUP BY d.EmployeeID 
                                        ORDER BY e.LastName, e.FirstName";
                            }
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

