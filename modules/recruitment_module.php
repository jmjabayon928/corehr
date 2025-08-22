<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include("../".$_SESSION['DirectoryName']."/db.php");
include("capstone-db.php");
include("fxns.php");

function OrganizationalStructure() {

    ?>
    <br />
    <?php
    $sql = "SELECT d.DepartmentID, d.DepartmentName, CONCAT(e.LastName,', ',e.FirstName), 
                e.picture, p.PositionName, p.Overview 
            FROM departments d 
                LEFT JOIN employees e ON d.DepartmentHead = e.EmployeeID
                LEFT JOIN positions p ON e.PositionID = p.PositionID";
    $dres = query($sql); 
    while ($drow = fetch_array($dres)) {
        if ($drow[3] == NULL) {
            $epicture = 'user.png';
        } else {
            $epicture = $drow[3]; 
        }

        ?>
        <div class="col-md-12">
            <?php
            if (isset ($_GET['AddStructure']) && $_GET['AddStructure'] == 1) {
                $message = 'Organizational Structure added into the system.'; 
                success_message($message); 
            }
            if (isset ($_GET['UpdateStructure']) && $_GET['UpdateStructure'] == 1) {
                $message = 'Organizational Structure updated in the system.'; 
                success_message($message); 
            }
            if (isset ($_GET['DeleteStructure']) && $_GET['DeleteStructure'] == 1) {
                $message = 'Organizational Structure deleted from the system.'; 
                success_message($message); 
            }
            ?>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="card card-profile">
                    <div class="card-avatar">
                    <a href="#pablo">
                        <img class="img" src="../<?php echo $_SESSION['DirectoryName'] ?>/employees/<?php echo $epicture ?>" />
                    </a>
                    </div>
                    <div class="card-body">
                    <h6 class="card-category text-gray"><?php echo $drow[4] ?></h6>
                    <h4 class="card-title"><?php echo $drow[2] ?></h4>
                    <p class="card-description"><?php echo $drow[5] ?></p>
                    <a class="btn btn-success btn-round" href="recruitment.php?feature=AddStructure&DepartmentID=<?php echo $drow[0] ?>"><i class="fa fa-plus" aria-hidden="true"></i> Structure</a>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
                        <div class="card-icon">
                            <i class="material-icons">perm_identity</i>
                        </div>
                        <h4 class="card-title"><?php echo $drow[1] ?></h4>
                    </div>
                    <div class="card-body">

                        <div class="material-datatables">
                            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">

                                <thead>
                                    <tr>
                                        <th width="15%" class="text-center"></th>
                                        <th width="35%">Position Name</th>
                                        <th width="30%">Employee Name</th>
                                        <th width="20%">Hire Date</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    $sql = "SELECT s.oid, p.PositionName, s.EmployeeID, 
                                                CONCAT(e.LastName,', ',e.FirstName), DATE_FORMAT(e.HireDate, '%b %e, %Y')
                                            FROM org_structures s 
                                                INNER JOIN positions p ON s.PositionID = p.PositionID
                                                LEFT JOIN employees e ON s.EmployeeID = e.EmployeeID
                                            WHERE s.DepartmentID = '$drow[0]'";
                                    $ores = query($sql); 
                                    while ($orow = fetch_array($ores)) {
                                        ?>
                                        <tr>
                                        <td class="td-actions text-center">
                                            <button type="button" rel="tooltip" title="Update Structure" class="btn btn-warning btn-link">
                                                <a class="text-warning" href="recruitment.php?feature=UpdateStructure&oid=<?php echo $orow[0] ?>"><i class="material-icons">edit</i></a>
                                            </button>
                                            <button type="button" rel="tooltip" title="Update Structure" class="btn btn-danger btn-link">
                                                <a class="text-danger" href="recruitment.php?feature=DeleteStructure&oid=<?php echo $orow[0] ?>"><i class="material-icons">delete</i></a>
                                            </button>
                                        </td>
                                        <td><?php echo $orow[1] ?></td>
                                        <td><a class="text-<?php echo $_SESSION['tbl_header'] ?>" href="hris.php?feature=ViewEmployee&EmployeeID=<?php echo $orow[2] ?>"><?php echo $orow[3] ?></a></td>
                                        <td class="text-center"><?php echo $orow[4] ?></td>
                                        </tr>
                                        <?php
                                    }
                                    free_result($ores); 
                                    ?>

                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <br /><br />
        <?php
    } 
    free_result($dres); 

}

function AddStructure() {

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
        <div class="card ">
            <div class="card-header card-header-success card-header-icon">
                <div class="card-icon">
                    <i class="material-icons">person</i>
                </div>
                <h3 class="card-title text-success">Update Department Structure</h3>
            </div>
            <div class="card-body ">

                <div class="row">
                    <label class="col-sm-4 col-form-label">Department </label>
                    <div class="col-sm-8">
                        <select class="custom-select" required="true" name="DepartmentID">
                            <option value="0">--- Select ---</option>
                            <?php
                            $sql = "SELECT DepartmentID, DepartmentName FROM departments ORDER BY DepartmentName";
                            $dres = query($sql); 
                            while ($drow = fetch_array($dres)) {
                                if (isset ($_GET['DepartmentID'])) {
                                    if ($_GET['DepartmentID'] == $drow[0]) {
                                        ?><option value="<?php echo $drow[0] ?>" Selected><?php echo $drow[1] ?></option><?php
                                    } else {
                                        ?><option value="<?php echo $drow[0] ?>"><?php echo $drow[1] ?></option><?php
                                    }
                                } else {
                                    ?><option value="<?php echo $drow[0] ?>"><?php echo $drow[1] ?></option><?php
                                }
                            }
                            free_result($dres); 
                            ?>
                        </select>                    
                        <button class="btn btn-success btn-round btn-sm" onClick="window.open('../<?php echo $_SESSION['DirectoryName'] ?>/quickadd.php?feature=AddDepartment&QuickAdd=1', '', 'width=600, height=350, innerHeight=400, location=no, menubar=no, status=no, titlebar=no, scrollbars=no');">
                            <i class="material-icons">add</i> New Department
                        </button>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Position *</label>
                    <div class="col-sm-8">
                        <select class="custom-select" required="true" name="PositionID">
                            <option value="0">--- Select ---</option>
                            <?php
                            $sql = "SELECT PositionID, PositionName 
                                    FROM positions  
                                    WHERE active = 1
                                    ORDER BY PositionName";
                            $pres = query($sql); 
                            while ($prow = fetch_array($pres)) {
                                if (isset ($_GET['PositionID'])) {
                                    if ($_GET['PositionID'] == $prow[0]) {
                                        ?><option value="<?php echo $prow[0] ?>" Selected><?php echo $prow[1] ?></option><?php
                                    } else {
                                        ?><option value="<?php echo $prow[0] ?>"><?php echo $prow[1] ?></option><?php
                                    }
                                } else {
                                    ?><option value="<?php echo $prow[0] ?>"><?php echo $prow[1] ?></option><?php
                                }
                            }
                            free_result($pres); 
                            ?>
                        </select>                    
                        <button class="btn btn-success btn-round btn-sm" onClick="window.open('../<?php echo $_SESSION['DirectoryName'] ?>/quickadd.php?feature=AddPosition&QuickAdd=1', '', 'width=600, height=775, innerHeight=825, location=no, menubar=no, status=no, titlebar=no, scrollbars=no');">
                            <i class="material-icons">add</i> New Position
                        </button>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Employee</label>
                    <div class="col-sm-8">
                        <select class="custom-select" name="EmployeeID">
                            <option value="0">--- Select ---</option>
                            <?php
                            $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                    FROM employees 
                                    WHERE EmployeeTypeID NOT IN (5, 7, 10)
                                    ORDER BY LastName, FirstName";
                            $eres = query($sql); 
                            while ($erow = fetch_array($eres)) {
                                if (isset ($_GET['EmployeeID'])) {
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
                <div class="card-footer ml-auto mr-auto">
                    <input type="hidden" name="SubmitAddStructure" value="1">
                    <button type="submit" class="btn btn-success">Update System-User</button>
                </div>

            </div>
        </form>
    </div>
    <?php

}

function UpdateStructure() {

    $oid = $_GET['oid'];

    $sql = "SELECT d.DepartmentName, o.PositionID, o.EmployeeID, o.DepartmentID
            FROM org_structures o INNER JOIN departments d ON o.DepartmentID = d.DepartmentID 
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
        <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
        <div class="card ">
            <div class="card-header card-header-warning card-header-icon">
                <div class="card-icon">
                    <i class="material-icons">person</i>
                </div>
                <h3 class="card-title text-warning">Update Department Structure</h3>
            </div>
            <div class="card-body ">

                <div class="row">
                    <label class="col-sm-4 col-form-label">Department </label>
                    <div class="col-sm-8"><input class="form-control" type="text" readonly value="<?php echo $row[0] ?>" /></div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Position *</label>
                    <div class="col-sm-8">
                        <select class="custom-select" required="true" name="PositionID">
                            <option value="0">--- Select ---</option>
                            <?php
                            $sql = "SELECT PositionID, PositionName 
                                    FROM positions  
                                    WHERE active = 1 
                                    ORDER BY PositionName";
                            $pres = query($sql); 
                            while ($prow = fetch_array($pres)) {
                                if ($row[1] == $prow[0]) {
                                    ?><option value="<?php echo $prow[0] ?>" Selected><?php echo $prow[1] ?></option><?php
                                } else {
                                    ?><option value="<?php echo $prow[0] ?>"><?php echo $prow[1] ?></option><?php
                                }
                            }
                            free_result($pres); 
                            ?>
                        </select>                    
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Employee *</label>
                    <div class="col-sm-8">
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
                <div class="card-footer ml-auto mr-auto">
                    <input type="hidden" name="DepartmentID" value="<?php echo $row[3] ?>">
                    <input type="hidden" name="oid" value="<?php echo $oid ?>">
                    <input type="hidden" name="SubmitUpdateStructure" value="1">
                    <button type="submit" class="btn btn-warning">Update System-User</button>
                </div>

            </div>
        </form>
    </div>
    <?php

}

function DeleteStructure() {

    $oid = $_GET['oid'];

    $sql = "SELECT d.DepartmentName, p.PositionName, CONCAT(e.LastName,', ',e.FirstName)
            FROM org_structures o 
                INNER JOIN departments d ON o.DepartmentID = d.DepartmentID
                INNER JOIN positions p ON o.PositionID = p.PositionID
                LEFT JOIN employees e ON o.EmployeeID = e.EmployeeID 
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
                        <i class="material-icons">perm_identity</i>
                    </div>
                    <h4 class="card-title">Delete Department Structure</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="40%">Department</td>
                                    <td width="60%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Position</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Employee</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="oid" value="<?php echo $oid ?>">
                            <input type="hidden" name="SubmitDeleteStructure" value="1">
                            <button type="submit" class="btn btn-danger">Delete Depertment Structure</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowseRequisitions() {

    ?>
    <div class="col-md-12">
        <?php
        if (isset ($_GET['DeleteRequisition']) && $_GET['DeleteRequisition'] == 1) {
            $message = 'Personnel requisition deleted from the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-6">
        &nbsp; &nbsp; 
        <button class="btn btn-success btn-round">
            <a class="text-white" href="recruitment.php?feature=AddRequisition"><i class="fa fa-plus"></i> Add Requisition</a>
        </button>
    </div>
    <div class="col-md-12">
        <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
                <i class="material-icons">person</i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Requistions</h3>
        </div>
        <div class="card-body">
            <div class="material-datatables">
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                <thead>
                    <tr>
                        <th width="10%" class="disabled-sorting text-center">Action</th>
                        <th width="12%">Code</th>
                        <th width="13%">Department</th>
                        <th width="20%">Position</th>
                        <th width="10%">Priority</th>
                        <th width="10%">Reason</th>
                        <th width="10%">Age</th>
                        <th width="08%">Needed</th>
                        <th width="07%">Filled</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th class="text-center">Action</th>
                        <th>Code</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Priority</th>
                        <th>Reason</th>
                        <th>Age</th>
                        <th>Needed</th>
                        <th>Filled</th>
                    </tr>
                </tfoot>
                <tbody>
                    <?php
                    $sql = "SELECT r.RequestID, r.rcode, d.DepartmentName, p.PositionName, r.priority, 
                                r.request_reason, CONCAT(r.age_min,' to ',r.age_max), 
                                TO_DAYS(CURDATE()), TO_DAYS(r.date_needed), 
                                DATE_FORMAT(r.date_needed, '%m/%d/%Y'), r.EmployeeID
                            FROM requisitions r 
                                LEFT JOIN departments d ON r.DepartmentID = d.DepartmentID
                                LEFT JOIN positions p ON r.PositionID = p.PositionID 
                            ORDER BY r.date_needed DESC";
                    $res = query($sql); 
                    while ($row = fetch_array($res)) {
                        if ($row[4] == 1) { $priority = 'high'; 
                        } elseif ($row[4] == 2) { $priority = 'medium'; 
                        } elseif ($row[4] == 3) { $priority = 'low'; 
                        }
                        ?>
                        <tr>
                            <td class="td-actions text-center">
                                <button type="button" rel="tooltip" title="View Requisition" class="btn btn-info btn-link">
                                    <a class="text-info" href="recruitment.php?feature=ViewRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                </button>
                                <!--
                                <button type="button" rel="tooltip" title="Edit Requisition" class="btn btn-warning btn-link">
                                    <a class="text-warning" href="recruitment.php?feature=EditRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                </button>
                                -->
                                <button type="button" rel="tooltip" title="Delete Requisition" class="btn btn-danger btn-link">
                                    <a class="text-danger" href="recruitment.php?feature=DeleteRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                </button>
                            </td>
                            <td class="text-center"><?php echo $row[1] ?></td>
                            <td><?php echo $row[2] ?></td>
                            <td><?php echo $row[3] ?></td>
                            <td class="text-center"><?php echo $priority ?></td>
                            <td><?php echo $row[5] ?></td>
                            <td class="text-center"><?php echo $row[6] ?></td>
                            <td class="text-center"><?php 
                                if ($row[7] >= $row[8] && $row[10] == 0) {
                                    echo '<font color=red>'.$row[9].'</font>';
                                } else echo $row[9]; 
                                ?></td>
                            <td class="text-center"><?php echo $row[10] == 0 ? 'No' : 'Yes' ?></td>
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

function FilteredRequests() {

    ?>
    <div class="col-md-12">
        <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
            <i class="material-icons">person</i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Requistions</h3>
        </div>
        <div class="card-body">
            <div class="material-datatables">
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                <thead>
                    <tr>
                        <th width="10%" class="disabled-sorting text-center">Action</th>
                        <th width="12%">Code</th>
                        <th width="07%">Department</th>
                        <th width="15%">Position</th>
                        <th width="10%">Reason</th>
                        <th width="15%">Requested By</th>
                        <th width="15%">Approved By</th>
                        <th width="08%">Needed</th>
                        <th width="08%">Filled</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th class="text-center">Action</th>
                        <th>Code</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Reason</th>
                        <th>Requested By</th>
                        <th>Approved By</th>
                        <th>Needed</th>
                        <th>Filled</th>
                    </tr>
                </tfoot>
                <tbody>
                    <?php
                    if ($tab == 1) { $filter = 'AND r.endorsed_by = 0 AND r.received_by = 0 '; 
                    } elseif ($tab == 2) { $filter = 'AND r.endorsed_by != 0 AND r.received_by = 0 AND r.approved_by = 0 '; 
                    } elseif ($tab == 3) { $filter = 'AND r.received_by != 0 AND r.approved_by = 0 '; 
                    } elseif ($tab == 4) { $filter = 'AND r.approved_by != 0 '; 
                    }

                    $sql = "SELECT r.RequestID, r.rcode, u.DepartmentCode, p.PositionName, 
                                r.request_reason, r.endorsed_by, r.received_by, r.approved_by, 
                                CONCAT(u1.LastName,', ',u1.FirstName), DATE_FORMAT(r.requested_dtime, '%m/%d/%Y'), 
                                CONCAT(u2.LastName,', ',u2.FirstName), DATE_FORMAT(r.approved_dtime, '%m/%d/%Y'), 
                                TO_DAYS(CURDATE()), TO_DAYS(r.date_needed), TO_DAYS(r.fill_date), 
                                DATE_FORMAT(r.date_needed, '%m/%d/%Y'), DATE_FORMAT(r.fill_date, '%m/%d/%Y'), r.cancelled_by
                            FROM requisitions r 
                                LEFT JOIN departments d ON r.DepartmentID = d.DepartmentID
                                LEFT JOIN positions p ON r.PositionID = p.PositionID 
                                LEFT JOIN users u1 ON r.requested_by = u1.UserID 
                                LEFT JOIN users u2 ON r.endorsed_by = u2.UserID 
                            WHERE 1 ".$filter."
                            ORDER BY r.requested_dtime DESC";
                    $res = query($sql); 
                    while ($row = fetch_array($res)) {
                        if ($row[17] == 0) {
                            ?>
                            <tr>
                                <td class="td-actions text-center">
                                    <button type="button" rel="tooltip" title="View Requisition" class="btn btn-info btn-link">
                                        <a class="text-info" href="recruitment.php?feature=ViewRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                    </button>
                                    <?php
                                    if ($row[5] == 0 && $row[6] == 0 && $row[7] == 0) { // not yet endorsed, received nor approved

                                        if (validate_feature('EndorseRequisition') == true) {
                                            ?>
                                            <button type="button" rel="tooltip" title="Endorse Requisition" class="btn btn-success btn-link">
                                                <a class="text-success" href="recruitment.php?feature=EndorseRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                            </button>
                                            <?php
                                        }
                
                                        if (validate_feature('DeleteRequisition') == true) {
                                            ?>
                                            <button type="button" rel="tooltip" title="Delete Requisition" class="btn btn-danger btn-link">
                                                <a class="text-danger" href="recruitment.php?feature=DeleteRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                            </button>
                                            <?php
                                        }
                
                                        ?>
                                        <?php
                                    } elseif ($row[5] != 0 && $row[6] == 0 && $row[7] == 0) { // endorsed, by not received nor approved

                                        if (validate_feature('ReceiveRequisition') == true) {
                                            ?>
                                            <button type="button" rel="tooltip" title="Receive Requisition" class="btn btn-success btn-link">
                                                <a class="text-success" href="recruitment.php?feature=ReceiveRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                            </button>
                                            <?php
                                        }
                
                                        if (validate_feature('CancelRequisition') == true) {
                                            ?>
                                            <button type="button" rel="tooltip" title="Cancel Requisition" class="btn btn-danger btn-link">
                                                <a class="text-danger" href="recruitment.php?feature=CancelRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">cancel</i></a>
                                            </button>
                                            <?php
                                        }
                
                                    } elseif ($row[5] != 0 && $row[6] != 0 && $row[7] == 0) { // endorsed and received but not approved

                                        if (validate_feature('ApproveRequisition') == true) {
                                            ?>
                                            <button type="button" rel="tooltip" title="Approve Requisition" class="btn btn-success btn-link">
                                                <a class="text-success" href="recruitment.php?feature=ApproveRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">thumbs_up</i></a>
                                            </button>
                                            <?php
                                        }
                
                                        if (validate_feature('DisapproveRequisition') == true) {
                                            ?>
                                            <button type="button" rel="tooltip" title="Disapprove Requisition" class="btn btn-success btn-link">
                                                <a class="text-success" href="recruitment.php?feature=DisapproveRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">thumbs_down</i></a>
                                            </button>
                                            <?php
                                        }
                
                                        ?>
                                        <?php
                                    }
                                    ?>
                                </td>
                                <td><?php echo $row[1] ?></td>
                                <td><?php echo $row[2] ?></td>
                                <td><?php echo $row[3] ?></td>
                                <td><?php echo $row[4] ?></td>
                                <td><?php echo $row[8].'<br />'.$row[9] ?></td>
                                <td><?php echo $row[10].'<br />'.$row[11] ?></td>
                                <td class="td-actions text-center"><?php 
                                    if ($row[12] >= $row[13] && $row[14] == NULL) {
                                        echo '<font color=red>'.$row[15].'</font>';
                                    } else echo $row[15]; 
                                    ?></td>
                                <td class="td-actions text-center"><?php echo $row[16] == '00/00/0000' ? '' : $row[16] ?></td>
                            </tr>
                            <?php
                        } else {
                            ?>
                            <tr style="background-color:#ffcccc;">
                                <td class="td-actions text-center">
                                    <button type="button" rel="tooltip" title="View Requisition" class="btn btn-info btn-link">
                                        <a class="text-info" href="recruitment.php?feature=ViewRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                    </button>
                                </td>
                                <td><?php echo $row[1] ?></td>
                                <td><?php echo $row[2] ?></td>
                                <td><?php echo $row[3] ?></td>
                                <td><?php echo $row[4] ?></td>
                                <td><?php echo $row[8].'<br />'.$row[9] ?></td>
                                <td><?php echo $row[10].'<br />'.$row[11] ?></td>
                                <td class="td-actions text-center"><?php echo $row[15] ?></td>
                                <td class="td-actions text-center"><?php echo $row[16] ?></td>
                            </tr>
                            <?php
                        }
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

function PositionRequests() {

    $tab = $_GET['tab']; 

    if ($tab == 1) { $active = 0; 
    } elseif ($tab == 2) $active = 1; 

    ?>
        <div class="col-md-12">
            <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                <i class="material-icons">person</i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Requistions</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                    <thead>
                        <tr>
                            <th width="10%" class="disabled-sorting text-center">Action</th>
                            <th width="12%">Code</th>
                            <th width="07%">Department</th>
                            <th width="15%">Position</th>
                            <th width="10%">Reason</th>
                            <th width="15%">Requested By</th>
                            <th width="15%">Approved By</th>
                            <th width="08%">Needed</th>
                            <th width="08%">Filled</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th class="text-center">Action</th>
                            <th>Code</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Reason</th>
                            <th>Requested By</th>
                            <th>Approved By</th>
                            <th>Needed</th>
                            <th>Filled</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        <?php
                        $sql = "SELECT r.RequestID, r.rcode, d.DepartmentCode, p.PositionName, 
                                    r.request_reason, r.endorsed_by, r.received_by, r.approved_by, 
                                    CONCAT(u1.LastName,', ',u1.FirstName), DATE_FORMAT(r.requested_dtime, '%m/%d/%Y'), 
                                    CONCAT(u2.LastName,', ',u2.FirstName), DATE_FORMAT(r.approved_dtime, '%m/%d/%Y'), 
                                    TO_DAYS(CURDATE()), TO_DAYS(r.date_needed), TO_DAYS(r.fill_date), 
                                    DATE_FORMAT(r.date_needed, '%m/%d/%Y'), DATE_FORMAT(r.fill_date, '%m/%d/%Y'), r.cancelled_by
                                FROM requisitions r 
                                    LEFT JOIN departments d ON r.DepartmentID = d.DepartmentID
                                    LEFT JOIN positions p ON r.PositionID = p.PositionID 
                                    LEFT JOIN users u1 ON r.requested_by = u1.UserID 
                                    LEFT JOIN users u2 ON r.endorsed_by = u2.UserID 
                                WHERE p.Approved = '$approved' 
                                ORDER BY r.requested_dtime DESC";
                        $res = query($sql); 
                        while ($row = fetch_array($res)) {
                            if ($row[17] == 0) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="View Requisition" class="btn btn-info btn-link">
                                            <a class="text-info" href="recruitment.php?feature=ViewRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                        </button>
                                        <?php
                                        if ($row[5] == 0 && $row[6] == 0 && $row[7] == 0) { // not yet endorsed, received nor approved

                                            if (validate_feature('EndorseRequisition') == true) {
                                                ?>
                                                <button type="button" rel="tooltip" title="Endorse Requisition" class="btn btn-success btn-link">
                                                    <a class="text-success" href="recruitment.php?feature=EndorseRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                                </button>
                                                <?php
                                            }
                    
                                            if (validate_feature('DeleteRequisition') == true) {
                                                ?>
                                                <button type="button" rel="tooltip" title="Delete Requisition" class="btn btn-danger btn-link">
                                                    <a class="text-danger" href="recruitment.php?feature=DeleteRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                                </button>
                                                <?php
                                            }
                    
                                            ?>
                                            <?php
                                        } elseif ($row[5] != 0 && $row[6] == 0 && $row[7] == 0) { // endorsed, by not received nor approved

                                            if (validate_feature('ReceiveRequisition') == true) {
                                                ?>
                                                <button type="button" rel="tooltip" title="Receive Requisition" class="btn btn-success btn-link">
                                                    <a class="text-success" href="recruitment.php?feature=ReceiveRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                                </button>
                                                <?php
                                            }
                    
                                            if (validate_feature('CancelRequisition') == true) {
                                                ?>
                                                <button type="button" rel="tooltip" title="Cancel Requisition" class="btn btn-danger btn-link">
                                                    <a class="text-danger" href="recruitment.php?feature=CancelRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">cancel</i></a>
                                                </button>
                                                <?php
                                            }
                    
                                        } elseif ($row[5] != 0 && $row[6] != 0 && $row[7] == 0) { // endorsed and received but not approved

                                            if (validate_feature('ApproveRequisition') == true) {
                                                ?>
                                                <button type="button" rel="tooltip" title="Approve Requisition" class="btn btn-success btn-link">
                                                    <a class="text-success" href="recruitment.php?feature=ApproveRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">thumbs_up</i></a>
                                                </button>
                                                <?php
                                            }
                    
                                            if (validate_feature('DisapproveRequisition') == true) {
                                                ?>
                                                <button type="button" rel="tooltip" title="Disapprove Requisition" class="btn btn-success btn-link">
                                                    <a class="text-success" href="recruitment.php?feature=DisapproveRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">thumbs_down</i></a>
                                                </button>
                                                <?php
                                            }
                    
                                            ?>
                                            <?php
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo $row[1] ?></td>
                                    <td><?php echo $row[2] ?></td>
                                    <td><?php echo $row[3] ?></td>
                                    <td><?php echo $row[4] ?></td>
                                    <td><?php echo $row[8].'<br />'.$row[9] ?></td>
                                    <td><?php echo $row[10].'<br />'.$row[11] ?></td>
                                    <td class="td-actions text-center"><?php 
                                        if ($row[12] >= $row[13] && $row[14] == NULL) {
                                            echo '<font color=red>'.$row[15].'</font>';
                                        } else echo $row[15]; 
                                        ?></td>
                                    <td class="td-actions text-center"><?php echo $row[16] == '00/00/0000' ? '' : $row[16] ?></td>
                                </tr>
                                <?php
                            } else {
                                ?>
                                <tr style="background-color:#ffcccc;">
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="View Requisition" class="btn btn-info btn-link">
                                            <a class="text-info" href="recruitment.php?feature=ViewRequisition&RequestID=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                        </button>
                                    </td>
                                    <td><?php echo $row[1] ?></td>
                                    <td><?php echo $row[2] ?></td>
                                    <td><?php echo $row[3] ?></td>
                                    <td><?php echo $row[4] ?></td>
                                    <td><?php echo $row[8].'<br />'.$row[9] ?></td>
                                    <td><?php echo $row[10].'<br />'.$row[11] ?></td>
                                    <td class="td-actions text-center"><?php echo $row[15] ?></td>
                                    <td class="td-actions text-center"><?php echo $row[16] ?></td>
                                </tr>
                                <?php
                            }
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

function ViewRequisition($RequestID) {

    $sql = "SELECT r.rcode, d.DepartmentName, p.PositionName, DATE_FORMAT(r.date_needed, '%m/%d/%Y'), 
                r.request_reason, r.priority, r.required_experience, r.age_min, r.age_max, 
                r.prefer_sex, p.overview, p.jobdesc, p.qualification, DATE_FORMAT(r.fill_date, '%m/%d/%Y %h:%i %p'), 
                CONCAT(e.LastName,', ',e.FirstName), CONCAT(us.LastName,', ',us.FirstName), DATE_FORMAT(r.UserDTime, '%m/%d/%Y %h:%i %p')
            FROM requisitions r 
                LEFT JOIN departments d ON r.DepartmentID = d.DepartmentID
                LEFT JOIN positions p ON r.PositionID = p.PositionID 
                LEFT JOIN users us ON r.UserID = us.UserID 
                LEFT JOIN employees e ON r.EmployeeID = e.EmployeeID
            WHERE r.RequestID = '$RequestID'";
    $res = query($sql); 
    $row = fetch_array($res); 

    if ($row[5] == 1) { $priority = 'High'; 
    } elseif ($row[5] == 2) { $priority = 'Medium'; 
    } elseif ($row[5] == 3) { $priority = 'Low'; 
    } else $priority = ''; 

    free_result($res);
    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['AddRequisition']) && $_GET['AddRequisition'] == 1) {
            $message = 'Personnel requisition added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['ApprovePayroll']) && $_GET['ApprovePayroll'] == 1) {
            $message = 'Personnel requisition updated in the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="row">
        <?php
        /*
        if (validate_feature('EditRequisition') == true) {
            ?>
            &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
            <button class="btn btn-warning btn-round">
                <a class="text-white" href="recruitment.php?feature=EditRequisition&RequestID=<?php echo $RequestID ?>"><i class="fa fa-pencil"></i> Edit</a>
            </button>
            <?php
        }
        */

        if (validate_feature('DeleteRequisition') == true) {
            ?>
            &nbsp; &nbsp; &nbsp; 
            <button class="btn btn-danger btn-round">
                <a class="text-white" href="recruitment.php?feature=DeleteRequisition&RequestID=<?php echo $RequestID ?>"><i class="fa fa-trash"></i> Delete
            </button>
            <?php
        }
        ?>
        &nbsp; &nbsp; &nbsp; 
        <button class="btn btn-success btn-round">
            <a class="text-white" target="new" href="modules/assets/tcpdf/examples/pdf_requisition.php?RequestID=<?php echo $RequestID ?>"><i class="fa fa-print" aria-hidden="true"></i> Print
        </button>
    </div>
    <div class="row">
        <div class="col-md-6">
            <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
                <div class="card ">
                    <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
                        <div class="card-icon">
                            <i class="material-icons">perm_identity</i>
                        </div>
                        <h4 class="card-title">Requisition Details</h4>
                    </div>
                    <div class="card-body">
                        <div class="material-datatables">
                            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                <tbody>
                                    <tr>
                                        <td width="40%">Requisition Code</td>
                                        <td width="60%"><b><?php echo $row[0] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Department</td>
                                        <td><b><?php echo $row[1] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Position Title</td>
                                        <td><b><?php echo $row[2] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Date Needed</td>
                                        <td><b><?php echo $row[3] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Reason for Requesting</td>
                                        <td><b><?php echo $row[4] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Priority</td>
                                        <td><b><?php echo $priority ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Required Education / Experience</td>
                                        <td><b><?php echo $row[6] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Age Range</td>
                                        <td><b><?php echo $row[7].' to '.$row[8] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Preferred Gender</td>
                                        <td><b><?php echo $row[9] == 'M' ? 'Male' : 'Female' ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Overview of the Position</td>
                                        <td><b><?php echo $row[10] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Specific Job Duties</td>
                                        <td><b><?php echo $row[11] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Competencies / Qualifications</td>
                                        <td><b><?php echo $row[12] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Date Filled</td>
                                        <td><b><?php echo $row[13] == '00/00/0000' ? '' : $row[13] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Hired Employee</td>
                                        <td><b><?php echo $row[14] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Last Updated By</td>
                                        <td><b><?php echo $row[15] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Date Last Updated</td>
                                        <td><b><?php echo $row[16] ?></b></td>
                                    </tr>
                                <tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </form>
        </div>
        <?php
        // get the number of applicants
        $sql = "SELECT aid FROM applications WHERE RequestID = '$RequestID'";
        $ares = query($sql); $anum = num_rows($ares); 

        if ($anum > 0) {

            ?>
            <div class="col-md-6">
                <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
                    <div class="card ">
                        <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
                            <div class="card-icon">
                                <i class="material-icons">perm_identity</i>
                            </div>
                            <h4 class="card-title">Applications</h4>
                        </div>
                        <div class="card-body">
                            <div class="material-datatables">
                                <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th width="10%" class="disabled-sorting text-center"></th>
                                            <th width="40%">Applicant</th>
                                            <th width="20%">Submitted</th>
                                            <th width="30%">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = "SELECT a.aid, CONCAT(ap.LastName,', ',ap.FirstName), DATE_FORMAT(a.adtime, '%m/%d/%Y'), 
                                                    a.endorsed_dtime, a.exam_sched, a.exam_pass, a.interview_sched, a.interview_pass, a.status
                                                FROM applications a INNER JOIN applicants ap ON a.aaid = ap.aid 
                                                WHERE a.RequestID = '$RequestID'"; 
                                        $res = query($sql); 
                                        while ($row = fetch_array($res)) {
                                            if ($row[3] == NULL && $row[4] == NULL) { $status = 'For Endorsement';
                                            } elseif ($row[3] != NULL && $row[4] == NULL) { $status = 'Endorsed';
                                            } elseif ($row[3] != NULL && $row[4] != NULL && $row[5] == 1) { $status = 'Passed Exam';
                                            } elseif ($row[3] != NULL && $row[4] != NULL && $row[5] == -1) { $status = 'Failed Exam';
                                            } elseif ($row[5] == 1 && $row[6] != NULL) { $status = 'For Interview';
                                            } elseif ($row[6] != NULL && $row[7] == 1) { $status = 'Passed Interview';
                                            } elseif ($row[6] != NULL && $row[7] == -1) { $status = 'Failed Interview';
                                            } elseif ($row[7] == 1 && $row[8] == 1) { $status = 'Accepted'; 
                                            } elseif ($row[7] == 1 && $row[8] == -1) { $status = 'Rejected'; 
                                            }
                                            ?>
                                            <tr>
                                                <td class="td-actions text-center">
                                                    <button type="button" rel="tooltip" title="View Application" class="btn btn-info btn-link">
                                                        <a class="text-info" href="recruitment.php?feature=ViewApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                                    </button>
                                                </td>
                                                <td><?php echo $row[1] ?></td>
                                                <td class="td-actions text-center"><?php echo $row[2] ?></td>
                                                <td><?php echo $status ?></td>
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
                </form>
            </div>
            <?php

        }
        ?>
    </div>
    <?php

}

function AddRequisition() {

    if (isset ($_GET['request_reason'])) {
        $request_reason = $_GET['request_reason']; 
    } else {
        $request_reason = 'R';
    }

    if (isset($_GET['PositionID'])) {
        $PositionID = $_GET['PositionID'];
    
        $sql = "SELECT RecruitmentDays, Overview, JobDesc, Qualification 
                FROM positions
                WHERE PositionID = '$PositionID'";
        $jres = query($sql); 
        $jrow = fetch_array($jres); 
        
        // get the date_needed 
        $days_needed = $jrow[0]; 
        $days_add = $jrow[0] + (($jrow[0] / 5) * 2); 
        
        $overview = $jrow[1]; 
        $jobdesc = $jrow[2]; 
        $qualification = $jrow[3]; 
        
        // get the date
        $sql = "SELECT DATE_ADD(CURDATE(), INTERVAL ".$days_add." DAY)";
        $dres = query($sql); $drow = fetch_array($dres); 
        
    } else {
        $overview = ''; 
        $jobdesc = ''; 
        $qualification = ''; 
    }

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
        <div class="card ">
            <div class="card-header card-header-success card-header-icon">
            <div class="card-icon">
                <i class="material-icons">person</i>
            </div>
            <h3 class="card-title text-success">Add Personnel Requisition</h3>
            </div>
            <div class="card-body ">

            <div class="row">
                <label class="col-sm-4 col-form-label">Reason for Requesting *</label>
                <div class="col-sm-8">
                <div class="form-group">
                    <select class="custom-select" id="form_request_reason" name="form_request_reason" onChange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                        <?php
                        if (isset ($_GET['request_reason'])) {
                            if ($_GET['request_reason'] == 'R') {
                                ?>
                                <option value="recruitment.php?feature=AddRequisition&request_reason=R" Selected>Replacement</option>
                                <option value="recruitment.php?feature=AddRequisition&request_reason=N">New Position</option>
                                <?php
                            } elseif ($_GET['request_reason'] == 'N') {
                                ?>
                                <option value="recruitment.php?feature=AddRequisition&request_reason=R">Replacement</option>
                                <option value="recruitment.php?feature=AddRequisition&request_reason=N" Selected>New Position</option>
                                <?php
                            } else {
                                ?>
                                <option value="recruitment.php?feature=AddRequisition&request_reason=R">Replacement</option>
                                <option value="recruitment.php?feature=AddRequisition&request_reason=N">New Position</option>
                                <?php
                            }
                        } else {
                            ?>
                            <option value="recruitment.php?feature=AddRequisition&request_reason=R">Replacement</option>
                            <option value="recruitment.php?feature=AddRequisition&request_reason=N">New Position</option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
                </div>
            </div>
            <?php
            if ($request_reason == 'N') {
                ?>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Position Title</label>
                    <div class="col-sm-8">
                        <div class="form-group">
                            <input class="form-control" type="text" id="PositionName" name="PositionName" <?php if (isset($_GET['PositionName'])) { ?>value="<?php echo $_GET['PositionName'] ?>"<?php } ?> />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Position Level</label>
                    <div class="col-sm-8">
                    <div class="form-group">
                        <select class="custom-select" id="PositionLevel" name="PositionLevel">
                            <option value="1">Entry Level</option>
                            <option value="2">Supervisory</option>
                            <option value="3">Managerial</option>
                        </select>
                    </div>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Days Needed *</label>
                    <div class="col-sm-8">
                        <div class="form-group">
                            <input class="form-control" type="number" name="days_needed" id="days_needed" required="true" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Justification *</label>
                    <div class="col-sm-8">
                        <div class="form-group">
                            <textarea class="form-control" rows="5" required="true" name="justification"></textarea>
                        </div>
                    </div>
                </div>
                <?php
            } elseif ($request_reason == 'R') {
                ?>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Position *</label>
                    <div class="col-sm-8">
                    <div class="form-group">
                        <select class="custom-select" name="Form_PositionID" id="Form_PositionID" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                            <option value="0">--- Select ---</option>
                            <?php
                            $sql = "SELECT PositionID, PositionName FROM positions WHERE Active = 1 ORDER BY PositionName";
                            $pres = query($sql); 
                            while ($prow = fetch_array($pres)) {
                                if (isset ($_GET['PositionID'])) {
                                    if ($_GET['PositionID'] == $prow[0]) {
                                        ?><option value="recruitment.php?feature=AddRequisition&request_reason=<?php echo $request_reason ?>&PositionID=<?php echo $prow[0] ?>" Selected><?php echo $prow[1] ?></option><?php
                                    } else {
                                        ?><option value="recruitment.php?feature=AddRequisition&request_reason=<?php echo $request_reason ?>&PositionID=<?php echo $prow[0] ?>"><?php echo $prow[1] ?></option><?php
                                    }
                                } else {
                                    ?><option value="recruitment.php?feature=AddRequisition&request_reason=<?php echo $request_reason ?>&PositionID=<?php echo $prow[0] ?>"><?php echo $prow[1] ?></option><?php
                                }
                            }
                            free_result($pres); 
                            ?>
                        </select>
                        <button class="btn btn-success btn-round btn-sm" onClick="window.open('../<?php echo $_SESSION['DirectoryName'] ?>/quickadd.php?feature=AddPosition&QuickAdd=1', '', 'width=600, height=775, innerHeight=825, location=no, menubar=no, status=no, titlebar=no, scrollbars=no');">
                            <i class="material-icons">add</i> New Position
                        </button>
                    </div>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Date Needed *</label>
                    <div class="col-sm-8">
                        <div class="form-group">
                            <input class="form-control" type="date" name="date_needed" id="date_needed" required="true" value="<?php echo $drow[0] ?>" />
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
            <div class="row">
                <label class="col-sm-4 col-form-label">Department *</label>
                <div class="col-sm-8">
                <div class="form-group">
                    <select class="custom-select" name="DepartmentID">
                        <option value="0">Select</option>
                        <?php
                        $sql = "SELECT DepartmentID, DepartmentName FROM departments ORDER BY DepartmentName";
                        $dres = query($sql); 
                        while ($drow = fetch_array($dres)) {
                            if (isset ($_GET['DepartmentID'])) {
                                if ($_GET['DepartmentID'] == $drow[0]) {
                                    ?><option value="<?php echo $drow[0] ?>" Selected><?php echo $drow[1] ?></option><?php
                                } else {
                                    ?><option value="<?php echo $drow[0] ?>"><?php echo $drow[1] ?></option><?php
                                }
                            } else {
                                ?><option value="<?php echo $drow[0] ?>"><?php echo $drow[1] ?></option><?php
                            }
                        }
                        free_result($dres); 
                        ?>
                    </select>
                </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Priority *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <select class="custom-select" name="priority">
                            <option value="">Select</option>
                            <?php
                            if (isset ($_GET['priority'])) {
                                if ($_GET['priority'] == 1) {
                                    ?>
                                    <option value="1" Selected>High</option>
                                    <option value="2">Medium</option>
                                    <option value="3">Low</option>
                                    <?php
                                } elseif ($_GET['priority'] == 2) {
                                    ?>
                                    <option value="1">High</option>
                                    <option value="2" Selected>Medium</option>
                                    <option value="3">Low</option>
                                    <?php
                                } elseif ($_GET['priority'] == 3) {
                                    ?>
                                    <option value="1">High</option>
                                    <option value="2">Medium</option>
                                    <option value="3" Selected>Low</option>
                                    <?php
                                } else {
                                    ?>
                                    <option value="1">High</option>
                                    <option value="2">Medium</option>
                                    <option value="3">Low</option>
                                    <?php
                                }
                            } else {
                                ?>
                                <option value="1">High</option>
                                <option value="2">Medium</option>
                                <option value="3">Low</option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Overview of the Position</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <textarea class="form-control" name="Overview" rows="5" <?php echo $request_reason == 'R' ? 'readonly' : '' ?>><?php echo $overview ?></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Specific Job Duties / Responsibilities</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <textarea class="form-control" name="JobDesc" rows="5" <?php echo $request_reason == 'R' ? 'readonly' : '' ?>><?php echo $jobdesc ?></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Competencies / Qualifications</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <textarea class="form-control" name="Qualification" rows="5" <?php echo $request_reason == 'R' ? 'readonly' : '' ?>><?php echo $qualification ?></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Required Education / Experience *</label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" id="required_experience" name="required_experience" required="true" <?php if (isset($_GET['required_experience'])) { ?>value="<?php echo $_GET['required_experience'] ?>"<?php } ?> />
                </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Minimum Age Required </label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="number" id="age_min" name="age_min" <?php if (isset($_GET['age_min'])) { ?>value="<?php echo $_GET['age_min'] ?>"<?php } else { ?>value="0"<?php } ?> />
                </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Maximum Age Required </label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="number" name="age_max" id="age_max" <?php if (isset($_GET['age_max'])) { ?>value="<?php echo $_GET['age_max'] ?>"<?php } else { ?>value="0"<?php } ?> />
                </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Preferred Gender </label>
                <div class="col-sm-8">
                <div class="form-group">
                    <select class="custom-select" id="prefer_sex" name="prefer_sex">
                        <option value="">Select</option>
                        <?php
                        if (isset ($_GET['prefer_sex'])) {
                            if ($_GET['prefer_sex'] == 'M') {
                                ?>
                                <option value="M" Selected>Male</option>
                                <option value="F">Female</option>
                                <?php
                            } elseif ($_GET['prefer_sex'] == 'F') {
                                ?>
                                <option value="M">Male</option>
                                <option value="F" Selected>Female</option>
                                <?php
                            } else {
                                ?>
                                <option value="M">Male</option>
                                <option value="F">Female</option>
                                <?php
                            }
                        } else {
                            ?>
                            <option value="M">Male</option>
                            <option value="F">Female</option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
                </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="request_reason" value="<?php echo $request_reason ?>">
                <input type="hidden" name="PositionID" value="<?php echo $PositionID ?>">
                <input type="hidden" name="SubmitAddRequisition" value="1">
                <button type="submit" class="btn btn-success">Add Requisition</button>
            </div>

            </div>
        </div>
        </form>
    </div>
    <?php

}

function EditRequisition($RequestID) {

    $sql = "SELECT 
            FROM requisitions r 
                INNER JOIN positions p ON r.PositionID = p.PositionID 
            WHERE RequestID = '$RequestID'";

    if (isset($_GET['PositionID'])) {
        $PositionID = $_GET['PositionID'];
    
        $sql = "SELECT RecruitmentDays, Overview, JobDesc, Qualification 
                FROM positions
                WHERE PositionID = '$PositionID'";
        $jres = query($sql); 
        $jrow = fetch_array($jres); 
        
        // get the date_needed 
        $days_needed = $jrow[0]; 
        $days_add = $jrow[0] + (($jrow[0] / 5) * 2); 
        
        $overview = $jrow[1]; 
        $jobdesc = $jrow[2]; 
        $qualification = $jrow[3]; 
        
        // get the date
        $sql = "SELECT DATE_ADD(CURDATE(), INTERVAL ".$days_add." DAY)";
        $dres = query($sql); $drow = fetch_array($dres); 
        
    } else {
        $overview = ''; 
        $jobdesc = ''; 
        $qualification = ''; 
    }

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
        <div class="card ">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
                <i class="material-icons">person</i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Update Requisition</h3>
            </div>
            <div class="card-body ">

            <div class="row">
                <label class="col-sm-4 col-form-label">Position *</label>
                <div class="col-sm-8">
                <div class="form-group">
                    <select class="custom-select" name="PositionID" id="PositionID" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                        <option value="0">--- Select ---</option>
                        <?php
                        $sql = "SELECT PositionID, PositionName FROM positions ORDER BY PositionName";
                        $pres = query($sql); 
                        while ($prow = fetch_array($pres)) {
                            if (isset ($_GET['PositionID'])) {
                                if ($_GET['PositionID'] == $prow[0]) {
                                    ?><option value="recruitment.php?feature=EditRequisition&PositionID=<?php echo $prow[0] ?>" Selected><?php echo $prow[1] ?></option><?php
                                } else {
                                    ?><option value="recruitment.php?feature=EditRequisition&PositionID=<?php echo $prow[0] ?>"><?php echo $prow[1] ?></option><?php
                                }
                            } else {
                                ?><option value="recruitment.php?feature=EditRequisition&PositionID=<?php echo $prow[0] ?>"><?php echo $prow[1] ?></option><?php
                            }
                        }
                        free_result($pres); 
                        ?>
                    </select>
                </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Date Needed *</label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" name="date_needed" id="date_needed" required="true" readonly value="<?php echo $drow[0] ?>" />
                </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Reason for Requesting *</label>
                <div class="col-sm-8">
                <div class="form-group">
                    <select class="custom-select" id="request_reason" name="request_reason" required="true" onChange="GetReason();">
                        <?php
                        if (isset ($_GET['request_reason'])) {
                            if ($_GET['request_reason'] == 'R') {
                                ?>
                                <option value="R" Selected>Replacement</option>
                                <option value="N">New Position</option>
                                <?php
                            } elseif ($_GET['request_reason'] == 'N') {
                                ?>
                                <option value="R">Replacement</option>
                                <option value="N" Selected>New Position</option>
                                <?php
                            } else {
                                ?>
                                <option value="R">Replacement</option>
                                <option value="N">New Position</option>
                                <?php
                            }
                        } else {
                            ?>
                            <option value="R">Replacement</option>
                            <option value="N">New Position</option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Justification</label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" id="justification" name="justification" disabled="true" <?php if (isset($_GET['justification'])) { ?>value="<?php echo $_GET['justification'] ?>"<?php } ?> />
                </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Required Education / Experience *</label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" id="required_experience" name="required_experience" required="true" <?php if (isset($_GET['required_experience'])) { ?>value="<?php echo $_GET['required_experience'] ?>"<?php } ?> />
                </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Minimum Age Required *</label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="number" id="age_min" name="age_min" required="true" <?php if (isset($_GET['age_min'])) { ?>value="<?php echo $_GET['age_min'] ?>"<?php } ?> />
                </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Maximum Age Required *</label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="number" name="age_max" id="age_max" required="true" <?php if (isset($_GET['age_max'])) { ?>value="<?php echo $_GET['age_max'] ?>"<?php } ?> />
                </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Gender *</label>
                <div class="col-sm-8">
                <div class="form-group">
                    <select class="custom-select" id="request_reason" name="request_reason">
                        <option value="">Select</option>
                        <?php
                        if (isset ($_GET['prefer_sex'])) {
                            if ($_GET['prefer_sex'] == 'M') {
                                ?>
                                <option value="M" Selected>Male</option>
                                <option value="F">Female</option>
                                <?php
                            } elseif ($_GET['prefer_sex'] == 'F') {
                                ?>
                                <option value="M">Male</option>
                                <option value="F" Selected>Female</option>
                                <?php
                            } else {
                                ?>
                                <option value="M">Male</option>
                                <option value="F">Female</option>
                                <?php
                            }
                        } else {
                            ?>
                            <option value="M">Male</option>
                            <option value="F">Female</option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Overview of the Position</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <textarea class="form-control" rows="5" readonly><?php echo $overview ?></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Specific Job Duties / Responsibilities</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <textarea class="form-control" rows="5" readonly><?php echo $jobdesc ?></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Competencies / Qualifications</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <textarea class="form-control" rows="5" readonly><?php echo $qualification ?></textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="PositionID" value="<?php echo $PositionID ?>">
                <input type="hidden" name="SubmitEditRequisition" value="1">
                <button type="submit" class="btn btn-warning">Update Requisition</button>
            </div>

            <script>
                function GetReason() {
                    var request_reason = document.getElementById("request_reason").value;
                    if (request_reason == 'N') {
                        document.getElementById("justification").disabled = false;
                    }
                    if (request_reason == 'R') {
                        document.getElementById("justification").disabled = true;
                        document.getElementById("justification").value = '';
                    }
                }
            </script>

            </div>
        </div>
        </form>
    </div>
    <?php

}

function DeleteRequisition($RequestID) {

    $sql = "SELECT r.rcode, d.DepartmentName, p.PositionName, DATE_FORMAT(r.date_needed, '%m/%d/%Y'), 
                r.request_reason, r.priority, r.required_experience, r.age_min, r.age_max, 
                r.prefer_sex, p.overview, p.jobdesc, p.qualification, DATE_FORMAT(r.fill_date, '%m/%d/%Y %h:%i %p'), 
                CONCAT(e.LastName,', ',e.FirstName), CONCAT(us.LastName,', ',us.FirstName), DATE_FORMAT(r.UserDTime, '%m/%d/%Y %h:%i %p')
            FROM requisitions r 
                LEFT JOIN departments d ON r.DepartmentID = d.DepartmentID
                LEFT JOIN positions p ON r.PositionID = p.PositionID 
                LEFT JOIN users us ON r.UserID = us.UserID 
                LEFT JOIN employees e ON r.EmployeeID = e.EmployeeID
            WHERE r.RequestID = '$RequestID'";
    $res = query($sql); 
    $row = fetch_array($res); 

    if ($row[5] == 1) { $priority = 'High'; 
    } elseif ($row[5] == 2) { $priority = 'Medium'; 
    } elseif ($row[5] == 3) { $priority = 'Low'; 
    } else $priority = ''; 

    free_result($res);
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
                        <i class="material-icons">perm_identity</i>
                    </div>
                    <h4 class="card-title">Delete Requisition</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="40%">Requisition Code</td>
                                    <td width="60%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Department</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Position Title</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Needed</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Reason for Requesting</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Priority</td>
                                    <td><b><?php echo $priority ?></b></td>
                                </tr>
                                <tr>
                                    <td>Required Education / Experience</td>
                                    <td><b><?php echo $row[6] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Age Range</td>
                                    <td><b><?php echo $row[7].' to '.$row[8] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Preferred Gender</td>
                                    <td><b><?php echo $row[9] == 'M' ? 'Male' : 'Female' ?></b></td>
                                </tr>
                                <tr>
                                    <td>Overview of the Position</td>
                                    <td><b><?php echo $row[10] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Specific Job Duties</td>
                                    <td><b><?php echo $row[11] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Competencies / Qualifications</td>
                                    <td><b><?php echo $row[12] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Filled</td>
                                    <td><b><?php echo $row[13] == '00/00/0000' ? '' : $row[13] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Hired Employee</td>
                                    <td><b><?php echo $row[14] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Last Updated By</td>
                                    <td><b><?php echo $row[15] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Last Updated</td>
                                    <td><b><?php echo $row[16] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="RequestID" value="<?php echo $RequestID ?>">
                            <input type="hidden" name="SubmitDeleteRequisition" value="1">
                            <button type="submit" class="btn btn-danger">Delete Requisition</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowsePostings() {

    ?>
    <div class="col-md-12">
        <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
            <i class="material-icons">person</i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Job Postings</h3>
        </div>
        <div class="card-body">
            <div class="material-datatables">
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                <thead>
                    <tr>
                        <th width="07%" class="disabled-sorting text-center"></th>
                        <th width="10%">Posted</th>
                        <th width="12%">PRF Code</th>
                        <th width="18%">Department</th>
                        <th width="23%">Position</th>
                        <th width="10%">Needed On</th>
                        <th width="10%">Age Range</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th class="text-center"></th>
                        <th>Posted</th>
                        <th>PRF Code</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Needed On</th>
                        <th>Age Range</th>
                    </tr>
                </tfoot>
                <tbody>
                    <?php
                    $sql = "SELECT r.RequestID, DATE_FORMAT(r.UserDTime, '%m/%d/%Y'), 
                                r.rcode, d.DepartmentName, p.PositionName, DATE_FORMAT(r.date_needed, '%m/%d/%Y'), 
                                CONCAT(r.age_min,' to ',r.age_max) 
                            FROM requisitions r 
                                LEFT JOIN departments d ON r.DepartmentID = d.DepartmentID
                                LEFT JOIN positions p ON r.PositionID = p.PositionID 
                            WHERE r.EmployeeID = 0
                            ORDER BY r.date_needed DESC";
                    $res = query($sql); 
                    while ($row = fetch_array($res)) {
                            ?>
                            <tr>
                                <td class="td-actions text-center">
                                    <button type="button" rel="tooltip" title="View Job Posting" class="btn btn-info btn-link">
                                        <a class="text-info" href="recruitment.php?feature=ViewPosting&RequestID=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                    </button>
                                </td>
                                <td class="text-center"><?php echo $row[1] ?></td>
                                <td><?php echo $row[2] ?></td>
                                <td><?php echo $row[3] ?></td>
                                <td><?php echo $row[4] ?></td>
                                <td class="text-center"><?php echo $row[5] ?></td>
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

function ViewPosting() {

    $RequestID = $_GET['RequestID']; 

    $sql = "SELECT r.rcode, d.DepartmentName, p.PositionName, DATE_FORMAT(r.date_needed, '%m/%d/%Y'), 
                r.request_reason, r.required_experience, r.age_min, r.age_max, r.prefer_sex, 
                p.overview, p.jobdesc, p.qualification, DATE_FORMAT(r.UserDTime, '%m/%d/%Y'), 
                DATE_FORMAT(r.fill_date, '%m/%d/%Y'), CONCAT(e.LastName,', ',e.FirstName)
            FROM requisitions r 
                LEFT JOIN departments d ON r.DepartmentID = d.DepartmentID
                LEFT JOIN positions p ON r.PositionID = p.PositionID 
                LEFT JOIN employees e ON r.EmployeeID = e.EmployeeID
            WHERE r.RequestID = '$RequestID'";
    $res = query($sql); 
    $row = fetch_array($res); 
    free_result($res);
    ?>
    <div class="col-md-6">
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
                    <div class="card-icon">
                        <i class="material-icons">perm_identity</i>
                    </div>
                    <h4 class="card-title">Posting Details</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="40%">Requisition Code</td>
                                    <td width="60%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Department</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Position Title</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Needed</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Reason for Requesting</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Required Education / Experience</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Age Range</td>
                                    <td><b><?php echo $row[6].' to '.$row[7] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Preferred Gender</td>
                                    <td><b><?php echo $row[8] == 'M' ? 'Male' : 'Female' ?></b></td>
                                </tr>
                                <tr>
                                    <td>Overview of the Position</td>
                                    <td><b><?php echo $row[9] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Specific Job Duties</td>
                                    <td><b><?php echo $row[10] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Competencies / Qualifications</td>
                                    <td><b><?php echo $row[11] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Approved for Posting</td>
                                    <td><b><?php echo $row[12] == '00/00/0000 12:00 AM' ? '' : $row[12] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Filled</td>
                                    <td><b><?php echo $row[13] == '00/00/0000' ? '' : $row[13] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Hired Employee</td>
                                    <td><b><?php echo $row[14] ?></b></td>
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

function BrowseApplications() {

    ?>
    <div class="col-md-12">
        <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
            <i class="material-icons">person</i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Applications</h3>
        </div>
        <div class="card-body">
            <div class="material-datatables">
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                <thead>
                <tr>
                    <th width="10%" class="disabled-sorting text-center"></th>
                    <th width="10%">Job Posting</th>
                    <th width="10%">Department</th>
                    <th width="20%">Position</th>
                    <th width="15%">Applicant</th>
                    <th width="15%">Education</th>
                    <th width="10%">Submitted</th>
                    <th width="10%">Status</th>
                </tr>
                </thead>
                <tfoot>
                <tr>
                    <th class="text-center"></th>
                    <th>Job Posting</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Applicant</th>
                    <th>Education</th>
                    <th>Submitted</th>
                    <th>Status</th>
                </tr>
                </tfoot>
                <tbody>
                    <?php
                    $sql = "SELECT a.aid, r.RequestID, r.rcode, d.DepartmentCode, p.PositionName, 
                                aa.aid, CONCAT(aa.LastName,', ',aa.FirstName), 
                                DATE_FORMAT(a.adtime, '%m/%d/%Y'), a.status, a.interview_pass
                            FROM applications a 
                                INNER JOIN requisitions r ON a.RequestID = r.RequestID
                                INNER JOIN applicants aa ON a.aaid = aa.aid
                                INNER JOIN departments d ON r.DepartmentID = d.DepartmentID
                                INNER JOIN positions p ON r.PositionID = p.PositionID 
                            ORDER BY a.adtime DESC";
                    $res = query($sql); 
                    while ($row = fetch_array($res)) {
                            ?>
                            <tr>
                                <td class="td-actions text-center">
                                    <button type="button" rel="tooltip" title="View Application" class="btn btn-info btn-link">
                                        <a class="text-info" href="recruitment.php?feature=ViewApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                    </button>
                                    <?php
                                    if ($row[9] != 1) {
                                        ?>
                                        <button type="button" rel="tooltip" title="Endorse Application" class="btn btn-success btn-link">
                                            <a class="text-success" href="recruitment.php?feature=UpdateApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                        </button>
                                        <?php
                                    } elseif ($row[9] == 1 && $row[8] == 0) {
                                        ?>
                                        <button type="button" rel="tooltip" title="Update Application Results" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="recruitment.php?feature=ApproveApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <?php
                                    }
                                    ?>
                                </td>
                                <td><a class="text-primary" href="recruitment.php?RequestID=<?php echo $row[1] ?>&feature=ViewRequisition"><?php echo $row[2] ?></a></td>
                                <td><?php echo $row[3] ?></td>
                                <td><?php echo $row[4] ?></td>
                                <td><a class="text-primary" href="recruitment.php?aid=<?php echo $row[5] ?>&feature=ViewApplicant"><?php echo $row[6] ?></a></td>
                                <td><?php
                                    $sql = "SELECT MAX(slevel) FROM applicants_schools WHERE aid = '$row[5]'"; 
                                    $sres = query($sql); $srow = fetch_array($sres); 
                                    if ($srow[0] == 1) { echo 'Elementary'; 
                                    } elseif ($srow[0] == 2) { echo 'High School'; 
                                    } elseif ($srow[0] == 3) { echo 'Vocational'; 
                                    } elseif ($srow[0] == 4) { echo 'College'; 
                                    } elseif ($srow[0] == 5) { echo 'Masters Degree'; 
                                    }
                                    ?></td>
                                <td class="text-center"><?php echo $row[7] == '00/00/0000' ? '' : $row[7] ?></td>
                                <td><?php 
                                    if ($row[8] == 1) { echo 'Accepted'; 
                                    } elseif ($row[8] == -1) { echo 'Rejected'; 
                                    } else { echo 'Pending'; 
                                    }
                                    ?></td>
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

function NewApplications() {
    ?>
    <div class="col-md-12">
        <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
            <i class="material-icons">person</i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">New Applications</h3>
        </div>
        <div class="card-body">
            <div class="material-datatables">
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                <thead>
                <tr>
                    <th width="10%" class="disabled-sorting text-center"></th>
                    <th width="10%">Job Posting</th>
                    <th width="10%">Department</th>
                    <th width="20%">Position</th>
                    <th width="15%">Applicant</th>
                    <th width="15%">Education</th>
                    <th width="10%">Submitted</th>
                    <th width="10%">Status</th>
                </tr>
                </thead>
                <tfoot>
                <tr>
                    <th class="text-center"></th>
                    <th>Job Posting</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Applicant</th>
                    <th>Education</th>
                    <th>Submitted</th>
                    <th>Status</th>
                </tr>
                </tfoot>
                <tbody>
                    <?php
                    $sql = "SELECT a.aid, d.DepartmentCode, p.PositionName, CONCAT(aa.LastName,', ',aa.FirstName), 
                                DATE_FORMAT(a.adtime, '%m/%d/%Y'), DATE_FORMAT(a.received_dtime, '%m/%d/%Y'), 
                                DATE_FORMAT(a.endorsed_dtime, '%m/%d/%Y'), a.status, aa.aid, r.RequestID, r.rcode,
                                a.received_by, a.endorsed_by, a.exam_by, a.interview1_by, a.status
                            FROM applications a 
                                INNER JOIN requisitions r ON a.RequestID = r.RequestID
                                INNER JOIN applicants aa ON a.aaid = aa.aid
                                INNER JOIN departments d ON r.DepartmentID = d.DepartmentID
                                INNER JOIN positions p ON r.PositionID = p.PositionID 
                            WHERE a.received_by = 0 
                            ORDER BY a.adtime DESC";
                    $res = query($sql); 
                    while ($row = fetch_array($res)) {
                            ?>
                            <tr>
                                <td class="td-actions text-center">
                                    <button type="button" rel="tooltip" title="View Application" class="btn btn-info btn-link">
                                        <a class="text-info" href="applications.php?feature=ViewApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                    </button>
                                    <?php
                                        if ($row[11] == 0 && $row[12] == 0 && $row[13] == 0 && $row[14] == 0 && $row[15] == 0) { // not received yet
                                            ?>
                                            <button type="button" rel="tooltip" title="Receive Application" class="btn btn-success btn-link">
                                                <a class="text-success" href="applications.php?feature=ReceiveApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                            </button>
                                            <?php
                                        } elseif ($row[11] != 0 && $row[12] == 0 && $row[13] == 0 && $row[14] == 0 && $row[15] == 0) { // received, not endorsed yet
                                            ?>
                                            <button type="button" rel="tooltip" title="Endorse Application" class="btn btn-success btn-link">
                                                <a class="text-success" href="applications.php?feature=UpdateApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                            </button>
                                            <?php
                                        } elseif ($row[11] != 0 && $row[12] != 0 && $row[13] == 0 && $row[14] == 0 && $row[15] == 0) { // endorsed, not examined yet
                                            ?>
                                            <button type="button" rel="tooltip" title="Examine Application" class="btn btn-success btn-link">
                                                <a class="text-success" href="applications.php?feature=ExamineApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                            </button>
                                            <?php
                                        } elseif ($row[11] != 0 && $row[12] != 0 && $row[13] != 0 && $row[14] == 0 && $row[15] == 0) { // examined, not interviewed yet
                                            ?>
                                            <button type="button" rel="tooltip" title="Initial Interview Application" class="btn btn-success btn-link">
                                                <a class="text-success" href="applications.php?feature=PreInterviewApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                            </button>
                                            <?php
                                        } elseif ($row[11] != 0 && $row[12] != 0 && $row[13] != 0 && $row[14] != 0 && $row[15] == 0) { // interviewed, but not hired nor rejected yet 
                                            ?>
                                            <button type="button" rel="tooltip" title="Accept Application" class="btn btn-success btn-link">
                                                <a class="text-success" href="applications.php?feature=AcceptApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                            </button>
                                            <button type="button" rel="tooltip" title="Reject Application" class="btn btn-warning btn-link">
                                                <a class="text-warning" href="applications.php?feature=RejectApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">cancel</i></a>
                                            </button>
                                            <?php
                                        }												
                                    ?>
                                </td>
                                <td><a class="text-<?php echo $_SESSION['tbl_header'] ?>" href="recruitment.php?feature=ViewRequisition&RequestID=<?php echo $row[9] ?>&feature=ViewRequisition"><?php echo $row[10] ?></a></td>
                                <td><?php echo $row[1] ?></td>
                                <td><?php echo $row[2] ?></td>
                                <td><a class="text-<?php echo $_SESSION['tbl_header'] ?>" href="recruitment.php?aid=<?php echo $row[8] ?>&feature=ViewApplicant"><?php echo $row[3] ?></a></td>
                                <td><?php
                                    $sql = "SELECT MAX(slevel) FROM applicants_schools WHERE aid = '$row[8]'"; 
                                    $sres = query($sql); $srow = fetch_array($sres); 
                                    if ($srow[0] == 1) { echo 'Elementary'; 
                                    } elseif ($srow[0] == 2) { echo 'High School'; 
                                    } elseif ($srow[0] == 3) { echo 'Vocational'; 
                                    } elseif ($srow[0] == 4) { echo 'College'; 
                                    } elseif ($srow[0] == 5) { echo 'Masters Degree'; 
                                    }
                                    ?></td>
                                <td class="text-center"><?php echo $row[4] == '00/00/0000' ? '' : $row[4] ?></td>
                                <td><?php 
                                    if ($row[7] == 1) { echo 'Accepted'; 
                                    } elseif ($row[7] == -1) { echo 'Rejected'; 
                                    } else { echo 'Pending'; 
                                    }
                                    ?></td>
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

function EndorsedApplications() {
    ?>
    <div class="col-md-12">
        <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
            <i class="material-icons">person</i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Endorsed Applications</h3>
        </div>
        <div class="card-body">
            <div class="material-datatables">
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                <thead>
                <tr>
                    <th width="10%" class="disabled-sorting text-center"></th>
                    <th width="10%">Job Posting</th>
                    <th width="10%">Department</th>
                    <th width="20%">Position</th>
                    <th width="15%">Applicant</th>
                    <th width="15%">Education</th>
                    <th width="10%">Submitted</th>
                    <th width="10%">Status</th>
                </tr>
                </thead>
                <tfoot>
                <tr>
                    <th class="text-center"></th>
                    <th>Job Posting</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Applicant</th>
                    <th>Education</th>
                    <th>Submitted</th>
                    <th>Status</th>
                </tr>
                </tfoot>
                <tbody>
                    <?php
                    $sql = "SELECT a.aid, d.DepartmentCode, p.PositionName, CONCAT(aa.LastName,', ',aa.FirstName), 
                                DATE_FORMAT(a.adtime, '%m/%d/%Y'), DATE_FORMAT(a.received_dtime, '%m/%d/%Y'), 
                                DATE_FORMAT(a.endorsed_dtime, '%m/%d/%Y'), a.status, aa.aid, r.RequestID, r.rcode,
                                a.received_by, a.endorsed_by, a.exam_by, a.interview1_by, a.status
                            FROM applications a 
                                INNER JOIN requisitions r ON a.RequestID = r.RequestID
                                INNER JOIN applicants aa ON a.aaid = aa.aid
                                INNER JOIN departments d ON r.DepartmentID = d.DepartmentID
                                INNER JOIN positions p ON r.PositionID = p.PositionID 
                            WHERE a.endorsed_by != 0 AND a.exam_by = 0 
                            ORDER BY a.adtime DESC";
                    $res = query($sql); 
                    while ($row = fetch_array($res)) {
                            ?>
                            <tr>
                                <td class="td-actions text-center">
                                    <button type="button" rel="tooltip" title="View Application" class="btn btn-info btn-link">
                                        <a class="text-info" href="applications.php?feature=ViewApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                    </button>
                                    <?php
                                        if ($row[11] == 0 && $row[12] == 0 && $row[13] == 0 && $row[14] == 0 && $row[15] == 0) { // not received yet
                                            ?>
                                            <button type="button" rel="tooltip" title="Receive Application" class="btn btn-success btn-link">
                                                <a class="text-success" href="applications.php?feature=ReceiveApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                            </button>
                                            <?php
                                        } elseif ($row[11] != 0 && $row[12] == 0 && $row[13] == 0 && $row[14] == 0 && $row[15] == 0) { // received, not endorsed yet
                                            ?>
                                            <button type="button" rel="tooltip" title="Endorse Application" class="btn btn-success btn-link">
                                                <a class="text-success" href="applications.php?feature=UpdateApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                            </button>
                                            <?php
                                        } elseif ($row[11] != 0 && $row[12] != 0 && $row[13] == 0 && $row[14] == 0 && $row[15] == 0) { // endorsed, not examined yet
                                            ?>
                                            <button type="button" rel="tooltip" title="Examine Application" class="btn btn-success btn-link">
                                                <a class="text-success" href="applications.php?feature=ExamineApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                            </button>
                                            <?php
                                        } elseif ($row[11] != 0 && $row[12] != 0 && $row[13] != 0 && $row[14] == 0 && $row[15] == 0) { // examined, not interviewed yet
                                            ?>
                                            <button type="button" rel="tooltip" title="Initial Interview Application" class="btn btn-success btn-link">
                                                <a class="text-success" href="applications.php?feature=PreInterviewApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                            </button>
                                            <?php
                                        } elseif ($row[11] != 0 && $row[12] != 0 && $row[13] != 0 && $row[14] != 0 && $row[15] == 0) { // interviewed, but not hired nor rejected yet 
                                            ?>
                                            <button type="button" rel="tooltip" title="Accept Application" class="btn btn-success btn-link">
                                                <a class="text-success" href="applications.php?feature=AcceptApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">done_outline</i></a>
                                            </button>
                                            <button type="button" rel="tooltip" title="Reject Application" class="btn btn-warning btn-link">
                                                <a class="text-warning" href="applications.php?feature=RejectApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">cancel</i></a>
                                            </button>
                                            <?php
                                        }												
                                    ?>
                                </td>
                                <td><a class="text-<?php echo $_SESSION['tbl_header'] ?>" href="recruitment.php?feature=ViewRequisition&RequestID=<?php echo $row[9] ?>&feature=ViewRequisition"><?php echo $row[10] ?></a></td>
                                <td><?php echo $row[1] ?></td>
                                <td><?php echo $row[2] ?></td>
                                <td><a class="text-<?php echo $_SESSION['tbl_header'] ?>" href="recruitment.php?aid=<?php echo $row[8] ?>&feature=ViewApplicant"><?php echo $row[3] ?></a></td>
                                <td><?php
                                    $sql = "SELECT MAX(slevel) FROM applicants_schools WHERE aid = '$row[8]'"; 
                                    $sres = query($sql); $srow = fetch_array($sres); 
                                    if ($srow[0] == 1) { echo 'Elementary'; 
                                    } elseif ($srow[0] == 2) { echo 'High School'; 
                                    } elseif ($srow[0] == 3) { echo 'Vocational'; 
                                    } elseif ($srow[0] == 4) { echo 'College'; 
                                    } elseif ($srow[0] == 5) { echo 'Masters Degree'; 
                                    }
                                    ?></td>
                                <td class="text-center"><?php echo $row[4] == '00/00/0000' ? '' : $row[4] ?></td>
                                <td><?php 
                                    if ($row[7] == 1) { echo 'Accepted'; 
                                    } elseif ($row[7] == -1) { echo 'Rejected'; 
                                    } else { echo 'Pending'; 
                                    }
                                    ?></td>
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

function ViewApplication($aid) {
    
    $sql = "SELECT aaid, RequestID FROM applications WHERE aid = '$aid'";
    $res = query($sql); $row = fetch_array($res); 
    $appID = $row[0]; $RequestID = $row[1]; 
    ?>
    <div class="row">
        <div class="col-md-12 ml-auto mr-auto">
            <div class="page-categories">
                <ul class="nav nav-pills nav-pills-<?php echo $_SESSION['tbl_header'] ?> nav-pills-icons justify-content-center" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#link1" role="tablist">
                            <i class="material-icons">assignment_turned_in</i> Application
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#link2" role="tablist">
                            <i class="material-icons">person</i> Applicant
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#link3" role="tablist">
                            <i class="material-icons">assignment</i> Requisition
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#link4" role="tablist">
                            <i class="material-icons">attach_file</i> Attachments
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-space tab-subcategories">
                    <div class="tab-pane active" id="link1">

                    <?php
                    show_application($aid);
                    ?>

                    </div>
                    <div class="tab-pane" id="link2">

                    <?php
                    show_applicant($appID);
                    ?>

                    </div>
                    <div class="tab-pane" id="link3">

                    <?php
                    show_PRF($RequestID);
                    ?>

                    </div>
                    <div class="tab-pane" id="link4">

                    <?php
                    show_attachment($appID);
                    ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

function UpdateApplication($aid) {

    $sql = "SELECT d.DepartmentName, p.PositionName, p.PositionLevel, CONCAT(aa.LastName,', ',aa.FirstName), MAX(sch.slevel),
                DATE_FORMAT(a.adtime, '%m/%d/%Y %h:%i %p'), DATE_FORMAT(a.endorsed_dtime, '%Y-%m-%dT%H:%i'), 
                a.endorsed_remarks, DATE_FORMAT(a.exam_sched, '%Y-%m-%dT%H:%i'), DATE_FORMAT(a.exam_dtime, '%Y-%m-%dT%H:%i'), a.exam_pass,
                a.exam_results, DATE_FORMAT(a.interview_sched, '%Y-%m-%dT%H:%i'), DATE_FORMAT(a.interview_dtime, '%Y-%m-%dT%H:%i'), 
                a.interview_pass, a.interview_results, a.status
            FROM applications a 
                INNER JOIN requisitions r ON a.RequestID = r.RequestID
                INNER JOIN departments d ON r.DepartmentID = d.DepartmentID
                INNER JOIN positions p ON r.PositionID = p.PositionID 
                INNER JOIN applicants aa ON a.aaid = aa.aid
                INNER JOIN applicants_schools sch ON aa.aid = sch.aid 
            WHERE a.aid = '$aid'";
    $res = query($sql); 
    $row = fetch_array($res); 
    free_result($res);

    if ($row[4] == 1) { $education = 'Elementary';
    } elseif ($row[4] == 2) { $education = 'High School';
    } elseif ($row[4] == 3) { $education = 'Vocational';
    } elseif ($row[4] == 4) { $education = 'College';
    } elseif ($row[4] == 5) { $education = 'Masters Degree';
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
                <div class="card-header card-header-icon card-header-warning">
                    <div class="card-icon">
                        <i class="material-icons">perm_identity</i>
                    </div>
                    <h4 class="card-title">Update Application</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Department</td>
                                    <td width="65%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Position Title</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Position Level</td>
                                    <td><b><?php 
                                        if ($row[2] == 1) { echo 'Entry Level'; 
                                        } elseif ($row[2] == 2) { echo 'Supervisory'; 
                                        } elseif ($row[2] == 3) { echo 'Managerial'; 
                                        }
                                        ?></b></td>
                                </tr>
                                <tr>
                                    <td>Name of Applicant</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Education</td>
                                    <td><b><?php echo $education ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date/Time Submitted</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date/Time Endorsed</td>
                                    <td><input class="form-control" type="datetime-local" name="endorsed_dtime" id="endorsed_dtime" value="<?php echo $row[6] ?>" /></td>
                                </tr>
                                <tr>
                                    <td>Remarks for Endorsing</td>
                                    <td><input class="form-control" type="text" name="endorsed_remarks" id="endorsed_remarks" value="<?php echo $row[7] ?>" /></td>
                                </tr>
                                <tr>
                                    <td>Date/Time Schedule of Exam</td>
                                    <td><input class="form-control" type="datetime-local" name="exam_sched" id="exam_sched" value="<?php echo $row[8] ?>" /></td>
                                </tr>
                                <tr>
                                    <td>Date/Time of Actual Exam</td>
                                    <td><input class="form-control" type="datetime-local" name="exam_dtime" id="exam_dtime" value="<?php echo $row[9] ?>" /></td>
                                </tr>
                                <tr>
                                    <td>Passed / Failed Exam</td>
                                    <td><select id="exam_pass" name="exam_pass" class="custom-select">
                                            <?php
                                            if ($row[10] == -1) {
                                                ?>
                                                <option value="0">Select</option>
                                                <option value="-1" Selected>Failed</option>
                                                <option value="1">Passed</option>
                                                <?php
                                            } elseif ($row[10] == 1) {
                                                ?>
                                                <option value="0">Select</option>
                                                <option value="-1">Failed</option>
                                                <option value="1" Selected>Passed</option>
                                                <?php
                                            } else {
                                                ?>
                                                <option value="0" Selected>Select</option>
                                                <option value="-1">Failed</option>
                                                <option value="1">Passed</option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Exam Results / Remarks</td>
                                    <td><input class="form-control" type="text" name="exam_results" id="exam_results" value="<?php echo $row[11] ?>" /></td>
                                </tr>
                                <tr>
                                    <td>Date/Time Schedule of Interview</td>
                                    <td><input class="form-control" type="datetime-local" name="interview_sched" id="interview_sched" value="<?php echo $row[12] ?>" /></td>
                                </tr>
                                <tr>
                                    <td>Date/Time of Actual Interview</td>
                                    <td><input class="form-control" type="datetime-local" name="interview_dtime" id="interview_dtime" value="<?php echo $row[13] ?>" /></td>
                                </tr>
                                <tr>
                                    <td>Passed / Failed Interview</td>
                                    <td><select id="interview_pass" name="interview_pass" class="custom-select">
                                            <?php
                                            if ($row[13] == -1) {
                                                ?>
                                                <option value="0">Select</option>
                                                <option value="-1" Selected>Failed</option>
                                                <option value="1">Passed</option>
                                                <?php
                                            } elseif ($row[13] == 1) {
                                                ?>
                                                <option value="0">Select</option>
                                                <option value="-1">Failed</option>
                                                <option value="1" Selected>Passed</option>
                                                <?php
                                            } else {
                                                ?>
                                                <option value="0" Selected>Select</option>
                                                <option value="-1">Failed</option>
                                                <option value="1">Passed</option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Interview Results / Remarks</td>
                                    <td><input class="form-control" type="text" name="interview_results" id="interview_results" value="<?php echo $row[14] ?>" /></td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="aid" value="<?php echo $aid ?>">
                            <input type="hidden" name="SubmitUpdateApplication" value="1">
                            <button type="submit" class="btn btn-warning">Endorse Application</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function ApproveApplication($aid) {

    $sql = "SELECT d.DepartmentName, p.PositionName, p.PositionLevel, 
                CONCAT(aa.LastName,', ',aa.FirstName), MAX(sch.slevel),
                DATE_FORMAT(a.adtime, '%m/%d/%Y %h:%i %p'), 
                DATE_FORMAT(a.endorsed_dtime, '%m/%d/%Y %h:%i %p'), a.endorsed_remarks,
                DATE_FORMAT(a.exam_sched, '%m/%d/%Y %h:%i %p'), 
                DATE_FORMAT(a.exam_dtime, '%m/%d/%Y %h:%i %p'), a.exam_pass, 
                a.exam_results, DATE_FORMAT(a.interview_sched, '%m/%d/%Y %h:%i %p'), 
                DATE_FORMAT(a.interview_dtime, '%m/%d/%Y %h:%i %p'), a.interview_pass, 
                a.interview_results 
            FROM applications a 
                INNER JOIN requisitions r ON a.RequestID = r.RequestID
                INNER JOIN departments d ON r.DepartmentID = d.DepartmentID
                INNER JOIN positions p ON r.PositionID = p.PositionID 
                INNER JOIN applicants aa ON a.aaid = aa.aid
                INNER JOIN applicants_schools sch ON aa.aid = sch.aid 
            WHERE a.aid = '$aid'";
    $res = query($sql); 
    $row = fetch_array($res); 
    free_result($res);

    if ($row[4] == 1) { $education = 'Elementary';
    } elseif ($row[4] == 2) { $education = 'High School';
    } elseif ($row[4] == 3) { $education = 'Vocational';
    } elseif ($row[4] == 4) { $education = 'College';
    } elseif ($row[4] == 5) { $education = 'Masters Degree';
    }
    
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
                        <i class="material-icons">perm_identity</i>
                    </div>
                    <h4 class="card-title">Accept Application</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="40%">Department</td>
                                    <td width="60%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Position Title</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Position Level</td>
                                    <td><b><?php 
                                        if ($row[2] == 1) { echo 'Entry Level'; 
                                        } elseif ($row[2] == 2) { echo 'Supervisory'; 
                                        } elseif ($row[2] == 3) { echo 'Managerial'; 
                                        }
                                        ?></b></td>
                                </tr>
                                <tr>
                                    <td>Name of Applicant</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Education</td>
                                    <td><b><?php echo $education ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date/Time Submitted</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td colspan="2"><h4 class="text-<?php echo $_SESSION['tbl_header'] ?>">Endorsement Details</h4></td>
                                </tr>
                                <tr>
                                    <td>Date/Time Endorsed</td>
                                    <td><b><?php echo $row[6] == '00/00/0000 12:00 AM' ? '' : $row[6] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Endorsement Remarks</td>
                                    <td><b><?php echo $row[7] ?></b></td>
                                </tr>
                                <tr>
                                    <td colspan="2"><h4 class="text-<?php echo $_SESSION['tbl_header'] ?>">Examination Details</h4></td>
                                </tr>
                                <tr>
                                    <td>Schedule of Examination</td>
                                    <td><b><?php echo $row[8] == '00/00/0000 12:00 AM' ? '' : $row[9] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Actual Date/Time of Exam</td>
                                    <td><b><?php echo $row[9] == '00/00/0000 12:00 AM' ? '' : $row[9] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Passed / Failed Examination</td>
                                    <td><b><?php 
                                        if ($row[10] == 1) {
                                            echo 'Passed';
                                        } elseif ($row[10] == -1) {
                                            echo 'Failed'; 
                                        } elseif ($row[10] == 0) {
                                            echo 'Pending'; 
                                        }
                                        ?></b></td>
                                </tr>
                                <tr>
                                    <td>Results / Remarks</td>
                                    <td><b><?php echo $row[11] ?></b></td>
                                </tr>
                                <tr>
                                    <td colspan="2"><h4 class="text-<?php echo $_SESSION['tbl_header'] ?>">Interview Details</h4></td>
                                </tr>
                                <tr>
                                    <td>Schedule of Interview</td>
                                    <td><b><?php echo $row[12] == '00/00/0000 12:00 AM' ? '' : $row[12] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Actual Date/Time of Interview</td>
                                    <td><b><?php echo $row[13] == '00/00/0000 12:00 AM' ? '' : $row[13] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Passed / Failed Examination</td>
                                    <td><b><?php 
                                        if ($row[14] == 1) {
                                            echo 'Passed';
                                        } elseif ($row[14] == -1) {
                                            echo 'Failed'; 
                                        } elseif ($row[14] == 0) {
                                            echo 'Pending'; 
                                        }
                                        ?></b></td>
                                </tr>
                                <tr>
                                    <td>Results / Remarks</td>
                                    <td><b><?php echo $row[15] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Contract No. *</td>
                                    <td><input class="form-control" type="text" name="ContractNum" id="ContractNum" required="true" /></td>
                                </tr>
                                <tr>
                                    <td>Employee No. *</td>
                                    <td><input class="form-control" type="text" name="EmployeeCode" id="EmployeeCode" required="true" /></td>
                                </tr>
                                <tr>
                                    <td>Employment Status *</td>
                                    <td><select class="custom-select" name="EmployeeTypeID" id="EmployeeTypeID">
                                            <option value="0">--- Select ---</option>
                                            <?php
                                            $sql = "SELECT EmployeeTypeID, EmployeeTypeName FROM employees_types ORDER BY EmployeeTypeName";
                                            $etres = query($sql); 
                                            while ($etrow = fetch_array($etres)) {
                                                ?><option value="<?php echo $etrow[0] ?>"><?php echo $etrow[1] ?></option><?php
                                            }
                                            free_result($etres); 
                                            ?>
                                            </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Start Date *</td>
                                    <td><input class="form-control" type="date" name="StartDate" id="StartDate" required="true" /></td>
                                </tr>
                                <tr>
                                    <td>End Date *</td>
                                    <td><input class="form-control" type="date" name="EndDate" id="EndDate" required="true" /></td>
                                </tr>
                                <tr>
                                    <td>Salary *</td>
                                    <td><input class="form-control" type="number" name="salary" id="salary" step="0.01" required="true" /></td>
                                </tr>
                                <tr>
                                    <td>Salary Contract *</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label">
                                                    <input class="form-check-input" type="radio" name="contract" value="1" Checked> Monthly
                                                    <span class="form-check-sign">
                                                    <span class="check"></span>
                                                    </span>
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label">
                                                    <input class="form-check-input" type="radio" name="contract" value="2"> Per Day
                                                    <span class="form-check-sign">
                                                    <span class="check"></span>
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pay Period *</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label">
                                                    <input class="form-check-input" type="radio" name="period" value="1" Checked> Monthly
                                                    <span class="form-check-sign">
                                                    <span class="check"></span>
                                                    </span>
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label">
                                                    <input class="form-check-input" type="radio" name="period" value="2"> Bi-Monthly
                                                    <span class="form-check-sign">
                                                    <span class="check"></span>
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Work Hours *</td>
                                    <td>
                                        <select class="custom-select" name="WorkSchedID" id="WorkSchedID">
                                        <option value="0">--- Select ---</option>
                                        <?php
                                        $sql = "SELECT WorkSchedID, CONCAT(TIME_FORMAT(in1, '%h:%i %p'),' to ',TIME_FORMAT(out2, '%h:%i %p')) 
                                                FROM work_hours";
                                        $wres = query($sql); 
                                        while ($wrow = fetch_array($wres)) {
                                            ?><option value="<?php echo $wrow[0] ?>"><?php echo $wrow[1] ?></option><?php
                                        }
                                        free_result($wres); 
                                        ?>
                                        </select>                                                
                                    </td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="aid" value="<?php echo $aid ?>">
                            <input type="hidden" name="SubmitApproveApplication" value="1">
                            <button type="submit" class="btn btn-success">Approve Application</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function show_PRF($RequestID) {

    $sql = "SELECT r.rcode, d.DepartmentName, p.PositionName, DATE_FORMAT(r.date_needed, '%m/%d/%Y'), 
                r.request_reason, r.priority, r.required_experience, r.age_min, r.age_max, 
                r.prefer_sex, p.overview, p.jobdesc, p.qualification, DATE_FORMAT(r.fill_date, '%m/%d/%Y %h:%i %p'), 
                CONCAT(e.LastName,', ',e.FirstName), CONCAT(us.LastName,', ',us.FirstName), DATE_FORMAT(r.UserDTime, '%m/%d/%Y %h:%i %p')
            FROM requisitions r 
                LEFT JOIN departments d ON r.DepartmentID = d.DepartmentID
                LEFT JOIN positions p ON r.PositionID = p.PositionID 
                LEFT JOIN users us ON r.UserID = us.UserID 
                LEFT JOIN employees e ON r.EmployeeID = e.EmployeeID
            WHERE r.RequestID = '$RequestID'";
    $res = query($sql); 
    $row = fetch_array($res); 

    if ($row[5] == 1) { $priority = 'High'; 
    } elseif ($row[5] == 2) { $priority = 'Medium'; 
    } elseif ($row[5] == 3) { $priority = 'Low'; 
    } else $priority = ''; 

    free_result($res);
    ?>
    <div class="row">
        <?php
        if (validate_feature('EditRequisition') == true) {
            ?>
            &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
            <button class="btn btn-warning btn-round">
                <a class="text-white" href="recruitment.php?feature=EndorseRequisition&RequestID=<?php echo $RequestID ?>"><i class="fa fa-pencil"></i> Edit</a>
            </button>
            <?php
        }

        if (validate_feature('DeleteRequisition') == true) {
            ?>
            &nbsp; &nbsp; &nbsp; 
            <button class="btn btn-danger btn-round">
                <a class="text-white" href="recruitment.php?feature=DeleteRequisition&RequestID=<?php echo $RequestID ?>"><i class="fa fa-trash"></i> Delete
            </button>
            <?php
        }
        ?>
        &nbsp; &nbsp; &nbsp; 
        <button class="btn btn-success btn-round">
            <a class="text-white" target="new" href="assets/tcpdf/examples/pdf_requisition.php?RequestID=<?php echo $RequestID ?>"><i class="fa fa-print" aria-hidden="true"></i> Print
        </button>
    </div>
    <div class="row">
        <div class="col-md-6">
            <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
                <div class="card ">
                    <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
                        <div class="card-icon">
                            <i class="material-icons">perm_identity</i>
                        </div>
                        <h4 class="card-title">Requisition Details</h4>
                    </div>
                    <div class="card-body">
                        <div class="material-datatables">
                            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                <tbody>
                                    <tr>
                                        <td width="40%">Requisition Code</td>
                                        <td width="60%"><b><?php echo $row[0] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Department</td>
                                        <td><b><?php echo $row[1] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Position Title</td>
                                        <td><b><?php echo $row[2] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Date Needed</td>
                                        <td><b><?php echo $row[3] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Reason for Requesting</td>
                                        <td><b><?php echo $row[4] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Priority</td>
                                        <td><b><?php echo $priority ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Required Education / Experience</td>
                                        <td><b><?php echo $row[6] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Age Range</td>
                                        <td><b><?php echo $row[7].' to '.$row[8] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Preferred Gender</td>
                                        <td><b><?php echo $row[9] == 'M' ? 'Male' : 'Female' ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Overview of the Position</td>
                                        <td><b><?php echo $row[10] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Specific Job Duties</td>
                                        <td><b><?php echo $row[11] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Competencies / Qualifications</td>
                                        <td><b><?php echo $row[12] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Date Filled</td>
                                        <td><b><?php echo $row[13] == '00/00/0000' ? '' : $row[13] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Hired Employee</td>
                                        <td><b><?php echo $row[14] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Last Updated By</td>
                                        <td><b><?php echo $row[15] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Date Last Updated</td>
                                        <td><b><?php echo $row[16] ?></b></td>
                                    </tr>
                                <tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </form>
        </div>
        <?php
        // get the number of applicants
        $sql = "SELECT aid FROM applications WHERE RequestID = '$RequestID'";
        $ares = query($sql); $anum = num_rows($ares); 

        if ($anum > 0) {

            ?>
            <div class="col-md-6">
                <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
                    <div class="card ">
                        <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
                            <div class="card-icon">
                                <i class="material-icons">perm_identity</i>
                            </div>
                            <h4 class="card-title">Applications</h4>
                        </div>
                        <div class="card-body">
                            <div class="material-datatables">
                                <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th width="10%" class="disabled-sorting text-center"></th>
                                            <th width="40%">Applicant</th>
                                            <th width="20%">Submitted</th>
                                            <th width="30%">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = "SELECT a.aid, CONCAT(ap.LastName,', ',ap.FirstName), DATE_FORMAT(a.adtime, '%m/%d/%Y'), 
                                                    a.endorsed_dtime, a.exam_sched, a.exam_pass, a.interview_sched, a.interview_pass, a.status
                                                FROM applications a INNER JOIN applicants ap ON a.aaid = ap.aid 
                                                WHERE a.RequestID = '$RequestID'"; 
                                        $res = query($sql); 
                                        while ($row = fetch_array($res)) {
                                            if ($row[3] == NULL && $row[4] == NULL) { $status = 'For Endorsement';
                                            } elseif ($row[3] != NULL && $row[4] == NULL) { $status = 'Endorsed';
                                            } elseif ($row[3] != NULL && $row[4] != NULL && $row[5] == 1) { $status = 'Passed Exam';
                                            } elseif ($row[3] != NULL && $row[4] != NULL && $row[5] == -1) { $status = 'Failed Exam';
                                            } elseif ($row[5] == 1 && $row[6] != NULL) { $status = 'For Interview';
                                            } elseif ($row[6] != NULL && $row[7] == 1) { $status = 'Passed Interview';
                                            } elseif ($row[6] != NULL && $row[7] == -1) { $status = 'Failed Interview';
                                            } elseif ($row[7] == 1 && $row[8] == 1) { $status = 'Accepted'; 
                                            } elseif ($row[7] == 1 && $row[8] == -1) { $status = 'Rejected'; 
                                            }
                                            ?>
                                            <tr>
                                                <td class="td-actions text-center">
                                                    <button type="button" rel="tooltip" title="View Application" class="btn btn-info btn-link">
                                                        <a class="text-info" href="applications.php?feature=ViewApplication&aid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                                    </button>
                                                </td>
                                                <td><?php echo $row[1] ?></td>
                                                <td class="td-actions text-center"><?php echo $row[2] ?></td>
                                                <td><?php echo $status ?></td>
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
                </form>
            </div>
            <?php

        }
        ?>
    </div>
    <?php

}

function show_applicant($appID) {

    $sql = "SELECT p.PositionName, 
                a.desired_salary, a.LastName, a.FirstName, a.MiddleName, a.ExtensionName, 
                a.nick_name, a.picture, a.sex, DATE_FORMAT(a.bdate, '%m/%d/%Y'), a.bplace, 
                a.civil_stat, a.religion, a.height, a.weight, a.blood_type, 
                CONCAT(a.st_addr,', ',a.brgy_addr,', ',a.city_addr), a.perm_addr, a.tel_no, a.cp_no, a.email, 
                a.tin, a.gsis_id, a.sss_id, a.philhealth, a.pagibig, 
                a.prc_num, a.cse_num 
            FROM applicants a INNER JOIN positions p ON a.PositionID = p.PositionID
            WHERE a.aid = '$appID'";
    $res = query($sql); 
    $row = fetch_array($res); 
    free_result($res);
    ?>
    <div class="col-md-6">
        <div class="card ">
            <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
                <div class="card-icon">
                    <i class="material-icons">perm_identity</i>
                </div>
                <h4 class="card-title">Applicant Details</h4>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <tbody>
                            <tr>
                                <td width="35%">Applying For</td>
                                <td width="65%"><b><?php echo $row[0] ?></b></td>
                            </tr>
                            <tr>
                                <td>Desired Salary</td>
                                <td><b><?php echo $row[1] ?></b></td>
                            </tr>
                            <tr>
                                <td>Last Name</td>
                                <td><b><?php echo $row[2] ?></b></td>
                            </tr>
                            <tr>
                                <td>First Name</td>
                                <td><b><?php echo $row[3] ?></b></td>
                            </tr>
                            <tr>
                                <td>Middle Name</td>
                                <td><b><?php echo $row[4] ?></b></td>
                            </tr>
                            <tr>
                                <td>Extension Name</td>
                                <td><b><?php echo $row[5] ?></b></td>
                            </tr>
                            <tr>
                                <td>Nick Name</td>
                                <td><b><?php echo $row[6] ?></b></td>
                            </tr>
                            <tr>
                                <td>Sex</td>
                                <td><b><?php echo $row[8] ?></b></td>
                            </tr>
                            <tr>
                                <td>Birthdate</td>
                                <td><b><?php echo $row[9] == '00/00/0000' ? '' : $row[9] ?></b></td>
                            </tr>
                            <tr>
                                <td>Birth Place</td>
                                <td><b><?php echo $row[10] ?></b></td>
                            </tr>
                            <?php
                            if ($row[11] == 1) { $civil_stat = 'Single'; 
                            } elseif($row[11] == 2) { $civil_stat = 'Married'; 
                            } elseif($row[11] == 3) { $civil_stat = 'Separated'; 
                            } elseif($row[11] == 4) { $civil_stat = 'Widowed'; 
                            } else $civil_stat = 'Single';
                            ?>
                            <tr>
                                <td>Civil Status</td>
                                <td><b><?php echo $civil_stat ?></b></td>
                            </tr>
                            <tr>
                                <td>Religion</td>
                                <td><b><?php echo $row[12] ?></b></td>
                            </tr>
                            <tr>
                                <td>Height</td>
                                <td><b><?php echo $row[13] ?></b></td>
                            </tr>
                            <tr>
                                <td>Weight</td>
                                <td><b><?php echo $row[14] ?></b></td>
                            </tr>
                            <tr>
                                <td>Blood Type</td>
                                <td><b><?php echo $row[15] ?></b></td>
                            </tr>
                            <tr>
                                <td>Residencial Address</td>
                                <td><b><?php echo $row[16] ?></b></td>
                            </tr>
                            <tr>
                                <td>Permanent Address</td>
                                <td><b><?php echo $row[17] ?></b></td>
                            </tr>
                            <tr>
                                <td>Telephone Number</td>
                                <td><b><?php echo $row[18] ?></b></td>
                            </tr>
                            <tr>
                                <td>Cellphone Number</td>
                                <td><b><?php echo $row[19] ?></b></td>
                            </tr>
                            <tr>
                                <td>Email Address</td>
                                <td><b><?php echo $row[20] ?></b></td>
                            </tr>
                            <tr>
                                <td>TIN</td>
                                <td><b><?php echo $row[21] ?></b></td>
                            </tr>
                            <tr>
                                <td>GSIS ID</td>
                                <td><b><?php echo $row[22] ?></b></td>
                            </tr>
                            <tr>
                                <td>SSS ID</td>
                                <td><b><?php echo $row[23] ?></b></td>
                            </tr>
                            <tr>
                                <td>PhilHealth ID</td>
                                <td><b><?php echo $row[24] ?></b></td>
                            </tr>
                            <tr>
                                <td>PagIbig ID</td>
                                <td><b><?php echo $row[25] ?></b></td>
                            </tr>
                            <tr>
                                <td>PRC Number</td>
                                <td><b><?php echo $row[26] ?></b></td>
                            </tr>
                            <tr>
                                <td>CSE Number</td>
                                <td><b><?php echo $row[27] ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php

}

function show_application($aid) {

    $sql = "SELECT d.DepartmentName, p.PositionName, p.PositionLevel, 
                CONCAT(aa.LastName,', ',aa.FirstName), MAX(sch.slevel),
                DATE_FORMAT(a.adtime, '%m/%d/%Y %h:%i %p'), 
                DATE_FORMAT(a.endorsed_dtime, '%m/%d/%Y %h:%i %p'), a.endorsed_remarks,
                DATE_FORMAT(a.exam_sched, '%m/%d/%Y %h:%i %p'), 
                DATE_FORMAT(a.exam_dtime, '%m/%d/%Y %h:%i %p'), a.exam_pass, 
                a.exam_results, DATE_FORMAT(a.interview_sched, '%m/%d/%Y %h:%i %p'), 
                DATE_FORMAT(a.interview_dtime, '%m/%d/%Y %h:%i %p'), a.interview_pass, 
                a.interview_results, a.status, CONCAT(us.LastName,', ',us.FirstName), 
                DATE_FORMAT(a.date_last_updated, '%m/%d/%Y %h:%i %p')
            FROM applications a 
                INNER JOIN requisitions r ON a.RequestID = r.RequestID
                INNER JOIN departments d ON r.DepartmentID = d.DepartmentID
                INNER JOIN positions p ON r.PositionID = p.PositionID 
                INNER JOIN applicants aa ON a.aaid = aa.aid
                INNER JOIN applicants_schools sch ON aa.aid = sch.aid 
                LEFT JOIN users us ON a.last_update_by = us.UserID 
            WHERE a.aid = '$aid'";

    $res = query($sql); 
    $row = fetch_array($res); 
    free_result($res);

    if ($row[4] == 1) { $education = 'Elementary';
    } elseif ($row[4] == 2) { $education = 'High School';
    } elseif ($row[4] == 3) { $education = 'Vocational';
    } elseif ($row[4] == 4) { $education = 'College';
    } elseif ($row[4] == 5) { $education = 'Masters Degree';
    }
    
    if ($row[16] == -1) { $status = 'Rejected'; 
    } elseif ($row[16] == 0) { $status = 'Pending'; 
    } elseif ($row[16] == 1) { $status = 'Accepted'; 
    }

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['UpdateApplication']) && $_GET['UpdateApplication'] == 1) {
            $message = 'Application has been updated.'; 
            success_message($message); 
        }
        if (isset ($_GET['ApproveApplication']) && $_GET['ApproveApplication'] == 1) {
            $message = 'Application has been approved.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="row">
        <?php

        if ($row[14] != 1 && $row[16] == 0) {
            ?>
            &nbsp; &nbsp; &nbsp; &nbsp; 
            <button class="btn btn-warning btn-round">
                <a class="text-white" href="recruitment.php?feature=UpdateApplication&aid=<?php echo $aid ?>"><i class="material-icons">edit</i> Update Application</a>
            </button>
            <?php
        } elseif ($row[14] == 1 && $row[16] == 0) {
            ?>
            &nbsp; &nbsp; &nbsp; &nbsp; 
            <button class="btn btn-success btn-round">
                <a class="text-white" href="recruitment.php?feature=ApproveApplication&aid=<?php echo $aid ?>"><i class="material-icons">done_outline</i> Approve / Disaaprove Application</a>
            </button>
            <?php
        }
        ?>
    </div>
    <div class="row">
        <div class="col-md-6">
            <form class="form-horizontal">
                <div class="card ">
                    <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
                        <div class="card-icon">
                            <i class="material-icons">perm_identity</i>
                        </div>
                        <h4 class="card-title">Application Details</h4>
                    </div>
                    <div class="card-body">
                        <div class="material-datatables">
                            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                <tbody>
                                    <tr>
                                        <td width="40%">Department</td>
                                        <td width="60%"><b><?php echo $row[0] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Position Title</td>
                                        <td><b><?php echo $row[1] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Position Level</td>
                                        <td><b><?php 
                                            if ($row[2] == 1) { echo 'Entry Level'; 
                                            } elseif ($row[2] == 2) { echo 'Supervisory'; 
                                            } elseif ($row[2] == 3) { echo 'Managerial'; 
                                            }
                                            ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Name of Applicant</td>
                                        <td><b><?php echo $row[3] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Education</td>
                                        <td><b><?php echo $education ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Date/Time Submitted</td>
                                        <td><b><?php echo $row[5] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><h4 class="text-<?php echo $_SESSION['tbl_header'] ?>">Endorsement Details</h4></td>
                                    </tr>
                                    <tr>
                                        <td>Date/Time Endorsed</td>
                                        <td><b><?php echo $row[6] == '00/00/0000 12:00 AM' ? '' : $row[6] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Endorsement Remarks</td>
                                        <td><b><?php echo $row[7] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><h4 class="text-<?php echo $_SESSION['tbl_header'] ?>">Examination Details</h4></td>
                                    </tr>
                                    <tr>
                                        <td>Schedule of Examination</td>
                                        <td><b><?php echo $row[8] == '00/00/0000 12:00 AM' ? '' : $row[9] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual Date/Time of Exam</td>
                                        <td><b><?php echo $row[9] == '00/00/0000 12:00 AM' ? '' : $row[9] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Passed / Failed Examination</td>
                                        <td><b><?php 
                                            if ($row[10] == 1) {
                                                echo 'Passed';
                                            } elseif ($row[10] == -1) {
                                                echo 'Failed'; 
                                            } elseif ($row[10] == 0) {
                                                echo 'Pending'; 
                                            }
                                            ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Results / Remarks</td>
                                        <td><b><?php echo $row[11] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><h4 class="text-<?php echo $_SESSION['tbl_header'] ?>">Interview Details</h4></td>
                                    </tr>
                                    <tr>
                                        <td>Schedule of Interview</td>
                                        <td><b><?php echo $row[12] == '00/00/0000 12:00 AM' ? '' : $row[12] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual Date/Time of Interview</td>
                                        <td><b><?php echo $row[13] == '00/00/0000 12:00 AM' ? '' : $row[13] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Passed / Failed Examination</td>
                                        <td><b><?php 
                                            if ($row[14] == 1) {
                                                echo 'Passed';
                                            } elseif ($row[14] == -1) {
                                                echo 'Failed'; 
                                            } elseif ($row[14] == 0) {
                                                echo 'Pending'; 
                                            }
                                            ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Results / Remarks</td>
                                        <td><b><?php echo $row[15] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><h4 class="text-<?php echo $_SESSION['tbl_header'] ?>">Application Status</h4></td>
                                    </tr>
                                    <tr>
                                        <td>Status</td>
                                        <td><b><?php echo $status ?></b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><h4 class="text-<?php echo $_SESSION['tbl_header'] ?>">Last Update Details</h4></td>
                                    </tr>
                                    <tr>
                                        <td>Last Updated By</td>
                                        <td><b><?php echo $row[17] ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Date Last Updated</td>
                                        <td><b><?php echo $row[18] == '00/00/0000 12:00 AM' ? '' : $row[18] ?></b></td>
                                    </tr>
                                <tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php
    
}

function show_attachment($appID) {

    ?>
    <div class="col-md-6">
        <form class="form-horizontal">
            <div class="card ">
                <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
                    <div class="card-icon">
                        <i class="material-icons">perm_identity</i>
                    </div>
                    <h4 class="card-title">Attachments</h4>
                </div>
                <div class="card-body">
                    <?php
                    $sql = "SELECT aid, efile from applicants_attachments WHERE appID = '$appID'";
                    $res = query($sql); 
                    while($row = fetch_array($res)) {
                        ?>
                        <button class="btn btn-danger btn-round">
                            <a class="text-white" href="d_attachment.php?aid=<?php echo $row[0] ?>"><i class="fa fa-trash-o" aria-hidden="true"></i> Delete PDF</a>
                        </button>
                        <object data="../<?php echo $_SESSION['DirectoryName'] ?>/applicants/<?php echo $row[1] ?>" type="application/pdf" width="100%" height="600">
                        <p><b>Example fallback content</b>: This browser does not support PDFs. Please download the PDF to view it: 
                        <a href="<?php echo $row[1] ?>">Download PDF</a>.</p>
                        </object>
                        <br /><br />
                        <?php
                    }
                    free_result($res); 
                    ?>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowseApplicants() {

    if (isset($_GET['tab'])) {
        $tab = $_GET['tab'];
    } else $tab = 1; 

    ?>
    <div class="col-9">
        &nbsp; &nbsp; 
        <select class="selectpicker" data-style="btn btn-info btn-round" title="Select Type" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
        <?php
        if ($tab == 1) {
            ?>
            <option value="recruitment.php?feature=BrowseApplicants&tab=1" Selected>All Applicants</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=2">Endorsed</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=3">Passed Exam</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=4">Passed Interview</option>
            <?php
        } elseif ($tab == 2) {
            ?>
            <option value="recruitment.php?feature=BrowseApplicants&tab=1">All Applicants</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=2" Selected>Endorsed</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=3">Passed Exam</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=4">Passed Interview</option>
            <?php
        } elseif ($tab == 3) {
            ?>
            <option value="recruitment.php?feature=BrowseApplicants&tab=1">All Applicants</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=2">Endorsed</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=3" Selected>Passed Exam</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=4">Passed Interview</option>
            <?php
        } elseif ($tab == 4) {
            ?>
            <option value="recruitment.php?feature=BrowseApplicants&tab=1">All Applicants</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=2">Endorsed</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=3">Passed Exam</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=4" Selected>Passed Interview</option>
            <?php
        } else {
            ?>
            <option value="recruitment.php?feature=BrowseApplicants&tab=1">All Applicants</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=2">Endorsed</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=3">Passed Exam</option>
            <option value="recruitment.php?feature=BrowseApplicants&tab=4">Passed Interview</option>
            <?php
        }
        ?>
        </select>
        &nbsp; &nbsp; 
        <button class="btn btn-success btn-round">
            <a class="text-white" href="excel_applicants.php?tab=<?php echo $tab ?>"><i class="fa fa-file-excel-o" aria-hidden="true"></i>&nbsp; Export To Excel</a>
        </button>
    </div>
    <div class="col-md-12">
        <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
            <i class="material-icons">person</i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Applicants</h3>
        </div>
        <div class="card-body">
            <div class="material-datatables">
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                <thead>
                <tr>
                    <th width="05%"></th>
                    <th width="15%">Applicant</th>
                    <th width="05%">Age</th>
                    <th width="20%">Applying For</th>
                    <th width="25%">Address</th>
                    <th width="15%">Contact Nos</th>
                    <th width="15%">Email</th>
                </tr>
                </thead>
                <tfoot>
                <tr>
                    <th></th>
                    <th>Applicant</th>
                    <th>Age</th>
                    <th>Applying For</th>
                    <th>Address</th>
                    <th>Contact Nos</th>
                    <th>Email</th>
                </tr>
                </tfoot>
                <tbody>
                    <?php
                    if ($tab == 1) { $condition = ''; 
                    } elseif ($tab == 2) { $condition = ' AND aa.endorsed_dtime != NULL'; 
                    } elseif ($tab == 3) { $condition = ' AND aa.exam_pass = 1'; 
                    } elseif ($tab == 4) { $condition = ' AND aa.interview_pass = 1'; 
                    }

                    $sql = "SELECT a.aid, CONCAT(a.LastName,', ',a.Firstname), 
                                TIMESTAMPDIFF(YEAR, a.bdate, NOW()), p.PositionName, 
                                CONCAT(a.brgy_addr,', ',a.city_addr), a.tel_no, a.cp_no, a.email 
                            FROM applicants a 
                                INNER JOIN applications aa ON a.aid = aa.aaid 
                                INNER JOIN requisitions r ON aa.RequestID = r.RequestID 
                                INNER JOIN positions p ON a.PositionID = p.PositionID 
                            WHERE a.EmployeeID = 0 ". $condition ."
                            ORDER BY a.LastName, a.Firstname";
                    $res = query($sql); 
                    while ($row = fetch_array($res)) {
                        ?>
                        <tr>
                            <td class="td-actions text-center">
                                <button type="button" rel="tooltip" title="View Applicant" class="btn btn-info btn-link">
                                    <a class="text-info" href="recruitment.php?feature=ViewApplicant&aid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                </button>
                            </td>
                            <td><?php echo $row[1] ?></td>
                            <td class="text-center"><?php echo $row[2] ?></td>
                            <td><?php echo $row[3] ?></td>
                            <td><?php echo $row[4] ?></td>
                            <td><?php echo $row[5].'<br />'.$row[6] ?></td>
                            <td><?php echo $row[7] ?></td>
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

function ViewApplicant() {

    $aid = $_GET['aid'];

    $sql = "SELECT p.PositionName, 
                a.desired_salary, a.LastName, a.FirstName, a.MiddleName, a.ExtensionName, 
                a.nick_name, a.picture, a.sex, DATE_FORMAT(a.bdate, '%m/%d/%Y'), a.bplace, 
                a.civil_stat, a.religion, a.height, a.weight, a.blood_type, 
                CONCAT(a.st_addr,', ',a.brgy_addr,', ',a.city_addr), a.perm_addr, a.tel_no, a.cp_no, a.email, 
                a.tin, a.gsis_id, a.sss_id, a.philhealth, a.pagibig, 
                a.prc_num, a.cse_num, a.qualification
            FROM applicants a INNER JOIN positions p ON a.PositionID = p.PositionID
            WHERE a.aid = '$aid'";
    $res = query($sql); 
    $row = fetch_array($res); 
    free_result($res);
    ?>
    <div class="row">
    <div class="col-md-6">
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
                    <div class="card-icon">
                        <i class="material-icons">perm_identity</i>
                    </div>
                    <h4 class="card-title">Applicant Details</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="35%">Applying For</td>
                                    <td width="65%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Desired Salary</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Last Name</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>First Name</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Middle Name</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Extension Name</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Nick Name</td>
                                    <td><b><?php echo $row[6] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Sex</td>
                                    <td><b><?php echo $row[8] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Birthdate</td>
                                    <td><b><?php echo $row[9] == '00/00/0000' ? '' : $row[9] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Birth Place</td>
                                    <td><b><?php echo $row[10] ?></b></td>
                                </tr>
                                <?php
                                if ($row[11] == 1) { $civil_stat = 'Single'; 
                                } elseif($row[11] == 2) { $civil_stat = 'Married'; 
                                } elseif($row[11] == 3) { $civil_stat = 'Separated'; 
                                } elseif($row[11] == 4) { $civil_stat = 'Widowed'; 
                                } else $civil_stat = 'Single';
                                ?>
                                <tr>
                                    <td>Civil Status</td>
                                    <td><b><?php echo $civil_stat ?></b></td>
                                </tr>
                                <tr>
                                    <td>Religion</td>
                                    <td><b><?php echo $row[12] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Height</td>
                                    <td><b><?php echo $row[13] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Weight</td>
                                    <td><b><?php echo $row[14] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Blood Type</td>
                                    <td><b><?php echo $row[15] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Residencial Address</td>
                                    <td><b><?php echo $row[16] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Permanent Address</td>
                                    <td><b><?php echo $row[17] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Telephone Number</td>
                                    <td><b><?php echo $row[18] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Cellphone Number</td>
                                    <td><b><?php echo $row[19] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Email Address</td>
                                    <td><b><?php echo $row[20] ?></b></td>
                                </tr>
                                <tr>
                                    <td>TIN</td>
                                    <td><b><?php echo $row[21] ?></b></td>
                                </tr>
                                <tr>
                                    <td>GSIS ID</td>
                                    <td><b><?php echo $row[22] ?></b></td>
                                </tr>
                                <tr>
                                    <td>SSS ID</td>
                                    <td><b><?php echo $row[23] ?></b></td>
                                </tr>
                                <tr>
                                    <td>PhilHealth ID</td>
                                    <td><b><?php echo $row[24] ?></b></td>
                                </tr>
                                <tr>
                                    <td>PagIbig ID</td>
                                    <td><b><?php echo $row[25] ?></b></td>
                                </tr>
                                <tr>
                                    <td>PRC Number</td>
                                    <td><b><?php echo $row[26] ?></b></td>
                                </tr>
                                <tr>
                                    <td>CSE Number</td>
                                    <td><b><?php echo $row[27] ?></b></td>
                                </tr>
                                <?php
                                if ($row[28] == 0) {
                                    $qualification = 'Unqualified';
                                } elseif ($row[28] == 1) {
                                    $qualification = 'Qualified';
                                } elseif ($row[28] == 2) {
                                    $qualification = 'Highly Qualified';
                                }
                                ?>
                                <tr>
                                    <td>Qalification</td>
                                    <td><b><?php echo $qualification ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="col-md-6">
        <form class="form-horizontal" action="modules/forms_insert.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
                    <div class="card-icon">
                        <i class="material-icons">perm_identity</i>
                    </div>
                    <h4 class="card-title">Attachments</h4>
                </div>
                <div class="card-body">
                <?php
                    $sql = "SELECT aid, efile from applicants_attachments WHERE appID = '$aid'";
                    $res = query($sql); 
                    while($row = fetch_array($res)) {
                        ?>
                        <button class="btn btn-danger btn-round">
                            <a class="text-white" href="d_attachment.php?aid=<?php echo $row[0] ?>"><i class="fa fa-trash-o" aria-hidden="true"></i> Delete PDF</a>
                        </button>
                        <object data="../<?php echo $_SESSION['DirectoryName'] ?>/applicants/<?php echo $row[1] ?>" type="application/pdf" width="100%" height="600">
                        <p><b>Example fallback content</b>: This browser does not support PDFs. Please download the PDF to view it: 
                        <a href="<?php echo $row[1] ?>">Download PDF</a>.</p>
                        </object>
                        <br /><br />
                        <?php
                    }
                    free_result($res); 
                    ?>
                </div>
            </div>
        </form>
    </div>
    </div>
    <?php

}

function BrowseHirings() {

    ?>
    <div class="col-md-12">
        <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
            <i class="material-icons">person</i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Hirings</h3>
        </div>
        <div class="card-body">
            <div class="material-datatables">
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                <thead>
                <tr>
                    <th width="20%">Department</th>
                    <th width="10%">Employee ID</th>
                    <th width="15%">Position</th>
                    <th width="15%">Employee</th>
                    <th width="10%">Status</th>
                    <th width="10%">Start</th>
                    <th width="10%">End</th>
                    <th width="10%">Salary</th>
                </tr>
                </thead>
                <tfoot>
                <tr>
                    <th>Department</th>
                    <th>Employee ID</th>
                    <th>Position</th>
                    <th>Employee</th>
                    <th>Status</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Salary</th>
                </tr>
                </tfoot>
                <tbody>
                    <?php
                    $sql = "SELECT h.hid, d.DepartmentName, e.EmployeeCode, p.PositionName, 
                                CONCAT(e.LastName,', ',e.FirstName), et.EmployeeTypeName, 
                                DATE_FORMAT(h.StartDate, '%m/%d/%Y'), DATE_FORMAT(h.EndDate, '%m/%d/%Y'), 
                                h.MonthlyRate, h.DailyRate
                            FROM employees_hirings h 
                                INNER JOIN departments d ON h.DepartmentID = d.DepartmentID
                                INNER JOIN positions p ON h.PositionID = p.PositionID 
                                INNER JOIN employees e ON h.EmployeeID = e.EmployeeID 
                                INNER JOIN employees_types et ON h.EmployeeTypeID = et.EmployeeTypeID
                            ORDER BY e.LastName, e.FirstName";
                    $res = query($sql); 
                    while ($row = fetch_array($res)) {
                        if ($row[8] != 0.00 && $row[9] == 0.00) {
                            $wage = number_format($row[8], 2).'/mo'; 
                        } elseif ($row[8] == 0.00 && $row[9] != 0.00) {
                            $wage = number_format($row[8], 2).'/day'; 
                        }
                        ?>
                        <tr>
                            <td><?php echo $row[1] ?></td>
                            <td><?php echo $row[2] ?></td>
                            <td><?php echo $row[3] ?></td>
                            <td><?php echo $row[4] ?></td>
                            <td><?php echo $row[5] ?></td>
                            <td class="text-center"><?php echo $row[6] ?></td>
                            <td class="text-center"><?php echo $row[7] ?></td>
                            <td class="text-right"><?php echo $wage ?></td>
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