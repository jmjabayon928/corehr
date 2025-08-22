<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include("../".$_SESSION['DirectoryName']."/db.php");
include("capstone-db.php");
include("fxns.php");

function ViewAccount() {

    $sql = "SELECT ContactPerson, BusinessName, BusinessNature, BusinessAddress, BusinessEmail, ContactNumbers, FBPage, WebSite, EmployeesNum
            FROM account";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        &nbsp; &nbsp; 
        <button class="btn btn-warning btn-round">
            <a class="text-white" href="settings.php?feature=EditAccount"><i class="fa fa-pencil"></i> Update</a>
        </button>
        <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-icon card-header-success">
                    <div class="card-icon">
                        <i class="material-icons">access_time</i>
                    </div>
                    <h4 class="card-title">Account Details</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="30%">Contact Person</td>
                                    <td width="70%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Business Name</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Business Nature</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Business Address</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Business Email</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Contact Numbers</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Facebook Page</td>
                                    <td><a target="new" href="<?php echo $row[6] ?>"><?php echo $row[6] ?></a></td>
                                </tr>
                                <tr>
                                    <td>Company WebSite</td>
                                    <td><a target="new" href="<?php echo $row[7] ?>"><?php echo $row[7] ?></a></td>
                                </tr>
                                <tr>
                                    <td>Number of Employees</td>
                                    <td><b><?php echo number_format($row[8], 0) ?></b></td>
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

function EditAccount() {

    $sql = "SELECT ContactPerson, BusinessName, BusinessNature, BusinessAddress, BusinessEmail, ContactNumbers, FBPage, WebSite, EmployeesNum
            FROM account";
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
                    <h3 class="card-title text-warning">Update Account</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-3 col-form-label">Contact Person</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ContactPerson" required="true" value="<?php echo $row[0] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Business Name</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="BusinessName" required="true" value="<?php echo $row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">BusinessNature</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="BusinessNature" required="true" value="<?php echo $row[2] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Business Address</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="BusinessAddress" required="true" value="<?php echo $row[3] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Business Email</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="BusinessEmail" required="true" value="<?php echo $row[4] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Contact Numbers</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ContactNumbers" required="true" value="<?php echo $row[5] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Facebook Page</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="FBPage" required="true" value="<?php echo $row[6] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Company Website</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="WebSite" required="true" value="<?php echo $row[7] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Number of Employees</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" step="1" name="EmployeesNum" required="true" value="<?php echo $row[8] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitEditAccount" value="1">
                        <button type="submit" class="btn btn-warning">Update Account</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowseDepartments() {

    ?>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="settings.php?feature=AddDepartment"><i class="fa fa-plus"></i> Add Department</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <?php
        if (isset ($_GET['AddDepartment']) && $_GET['AddDepartment'] == 1) {
            $message = 'Department added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditDepartment']) && $_GET['EditDepartment'] == 1) {
            $message = 'Department updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['DeleteDepartment']) && $_GET['DeleteDepartment'] == 1) {
            $message = 'Department deleted from the system.'; 
            success_message($message); 
        }
        ?>
        <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
            <i class="material-icons">people</i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Departments</h3>
        </div>
        <div class="card-body">
            <div class="material-datatables">
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                <thead>
                    <tr class="headings">
                    <th width="20%"></th>
                    <th width="20%">Department Code</th>
                    <th width="30%">Department Name</th>
                    <th width="30%">Head</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT d.DepartmentID, d.DepartmentCode, d.DepartmentName, CONCAT(e.LastName,', ',e.FirstName)
                            FROM departments d LEFT JOIN employees e ON d.DepartmentHead = e.EmployeeID
                            ORDER BY DepartmentName";
                    $res = query($sql); 
                    while ($row = fetch_array($res)) {
                        ?>
                        <tr>
                            <td class="td-actions text-center">
                                <button type="button" rel="tooltip" title="Update Department" class="btn btn-warning btn-link">
                                    <a class="text-warning" href="settings.php?feature=EditDepartment&DepartmentID=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                </button>
                                <button type="button" rel="tooltip" title="Delete Department" class="btn btn-danger btn-link">
                                    <a class="text-danger" href="settings.php?feature=DeleteDepartment&DepartmentID=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                </button>
                            </td>
                            <td><?php echo $row[1] ?></td>
                            <td><?php echo $row[2] ?></td>
                            <td><?php echo $row[3] ?></td>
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

function AddDepartment() {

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
                    <i class="material-icons">people</i>
                </div>
                <h3 class="card-title text-success">Add Department</h3>
            </div>
            <div class="card-body ">

                <div class="row">
                    <label class="col-sm-4 col-form-label">Department Code * </label>
                    <div class="col-sm-8"><input class="form-control" type="text" name="DepartmentCode" required="true" /></div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Department Name * </label>
                    <div class="col-sm-8"><input class="form-control" type="text" name="DepartmentName" required="true" /></div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Head (optional)</label>
                    <div class="col-sm-8">
                        <select class="custom-select" name="DepartmentHead">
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
                <div class="card-footer ml-auto mr-auto">
                    <?php
                    if (isset ($_GET['QuickAdd'])) { ?><input type="hidden" name="QuickAdd" value="1"><?php }
                    ?>
                    <input type="hidden" name="SubmitAddDepartment" value="1">
                    <button type="submit" class="btn btn-success">Add Department</button>
                </div>

            </div>
        </form>
    </div>
    <?php

}

function EditDepartment($DepartmentID) {

    $sql = "SELECT DepartmentCode, DepartmentName, DepartmentHead 
            FROM departments 
            WHERE DepartmentID = '$DepartmentID'";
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
                    <i class="material-icons">people</i>
                </div>
                <h3 class="card-title text-warning">Update Department</h3>
            </div>
            <div class="card-body ">

                <div class="row">
                    <label class="col-sm-4 col-form-label">Department Code * </label>
                    <div class="col-sm-8">
                        <input class="form-control" type="text" name="DepartmentCode" required="true" value="<?php echo $row[0] ?>" />
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Department Name * </label>
                    <div class="col-sm-8">
                        <input class="form-control" type="text" name="DepartmentName" required="true" value="<?php echo $row[1] ?>" />
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Employee *</label>
                    <div class="col-sm-8">
                        <select class="custom-select" name="DepartmentHead">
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
                    <input type="hidden" name="DepartmentID" value="<?php echo $DepartmentID ?>">
                    <input type="hidden" name="SubmitEditDepartment" value="1">
                    <button type="submit" class="btn btn-warning">Update Department</button>
                </div>

            </div>
        </form>
    </div>
    <?php

}

function DeleteDepartment($DepartmentID) {

    $sql = "SELECT d.DepartmentCode, d.DepartmentName, CONCAT(e.LastName,', ',e.FirstName)
            FROM departments d LEFT JOIN employees e ON d.DepartmentHead = e.EmployeeID 
            WHERE d.DepartmentID = '$DepartmentID'";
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
                        <i class="material-icons">people</i>
                    </div>
                    <h4 class="card-title">Delete Department</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                            <tr>
                                    <td width="40%">Department Code</td>
                                    <td width="60%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Department Name</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Head</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="DepartmentID" value="<?php echo $DepartmentID ?>">
                            <input type="hidden" name="SubmitDeleteDepartment" value="1">
                            <button type="submit" class="btn btn-danger">Delete Department</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowsePositions() {

    ?>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="settings.php?feature=AddPosition"><i class="fa fa-plus"></i> Add Position</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <?php
        if (isset ($_GET['DeletePosition']) && $_GET['DeletePosition'] == 1) {
            $message = 'Position deleted from the system.'; 
            success_message($message); 
        }
        ?>
        <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
            <i class="material-icons">person</i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Positions</h3>
        </div>
        <div class="card-body">
            <div class="material-datatables">
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                <thead>
                    <tr class="headings">
                        <th width="10%"></th>
                        <th width="20%">Position</th>
                        <th width="20%">Overview</th>
                        <th width="20%">Job Description</th>
                        <th width="20%">Competencies</th>
                        <th width="10%">Active</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT PositionID, PositionName, Overview, JobDesc, Qualification, Active
                            FROM positions 
                            ORDER BY Active DESC, PositionName";
                    $res = query($sql); 
                    while ($row = fetch_array($res)) {
                        ?>
                        <tr>
                            <td class="td-actions text-center">
                                <button type="button" rel="tooltip" title="View Position" class="btn btn-info btn-link">
                                    <a class="text-info" href="settings.php?feature=ViewPosition&PositionID=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                </button>
                                <button type="button" rel="tooltip" title="Update Position" class="btn btn-warning btn-link">
                                    <a class="text-warning" href="settings.php?feature=EditPosition&PositionID=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                </button>
                                <button type="button" rel="tooltip" title="Delete Position" class="btn btn-danger btn-link">
                                    <a class="text-danger" href="settings.php?feature=DeletePosition&PositionID=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                </button>
                            </td>
                            <td><?php echo $row[1] ?></td>
                            <td><?php echo $row[2] ?></td>
                            <td><?php echo $row[3] ?></td>
                            <td><?php echo $row[4] ?></td>
                            <td class="text-center"><?php echo $row[5] == 1 ? 'Yes' : 'No' ?></td>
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

function ViewPosition($PositionID) {

    $sql = "SELECT PositionName, PositionLevel, Overview, JobDesc, Qualification, active
            FROM positions 
            WHERE PositionID = '$PositionID'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="row">
        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
        <button class="btn btn-warning btn-round">
            <a class="text-white" href="settings.php?feature=EditPosition&PositionID=<?php echo $PositionID ?>"><i class="fa fa-pencil"></i> Update Position
        </button>
        &nbsp; &nbsp; &nbsp; 
        <button class="btn btn-danger btn-round">
            <a class="text-white" href="settings.php?feature=DeletePosition&PositionID=<?php echo $PositionID ?>"><i class="fa fa-eraser"></i> Delete Position
        </button>
    </div>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['AddPosition']) && $_GET['AddPosition'] == 1) {
            $message = 'Position added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditPosition']) && $_GET['EditPosition'] == 1) {
            $message = 'Position updated in the system.'; 
            success_message($message); 
        }
        ?>
        <div class="card ">
            <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
                <div class="card-icon">
                    <i class="material-icons">perm_identity</i>
                </div>
                <h4 class="card-title">Position Details</h4>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <tbody>
                            <tr>
                                <td width="40%">Position Title</td>
                                <td width="60%"><b><?php echo $row[0] ?></b></td>
                            </tr>
                            <tr>
                                <td>Position Level</td>
                                <td><b><?php 
                                    if ($row[1] == 1) { echo 'Entry Level'; 
                                    } elseif ($row[1] == 2) { echo 'Supervisory'; 
                                    } elseif ($row[1] == 3) { echo 'Managerial'; 
                                    }
                                    ?></b></td>
                            </tr>
                            <tr>
                                <td>Position Overview</td>
                                <td><b><?php echo $row[2] ?></b></td>
                            </tr>
                            <tr>
                                <td>Specific Job Duties / Responsibilities</td>
                                <td><b><?php echo $row[3] ?></b></td>
                            </tr>
                            <tr>
                                <td>Competencies / Qualifications</td>
                                <td><b><?php echo $row[4] ?></b></td>
                            </tr>
                            <tr>
                                <td>Active</td>
                                <td><b><?php echo $row[5] == 1 ? 'Yes' : 'No' ?></b></td>
                            </tr>
                        <tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
    <?php

}

function AddPosition() {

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
            <h3 class="card-title text-success">Add Position</h3>
            </div>
            <div class="card-body ">

            <div class="row">
                <label class="col-sm-4 col-form-label">Position Title *</label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="PositionName" required="true" <?php if (isset($_GET['PositionName'])) { ?>value="<?php echo $_GET['PositionName'] ?>"<?php } ?> />
                </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Position Level *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <select class="custom-select" name="PositionLevel">
                            <option value="1">Entry Level</option>
                            <option value="2">Supervisory</option>
                            <option value="3">Managerial</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Overview of the Position *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <textarea class="form-control" name="Overview" rows="5"></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Specific Job Duties / Responsibilities *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <textarea class="form-control" name="JobDesc" rows="5"></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Competencies / Qualifications *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <textarea class="form-control" name="Qualification" rows="5"></textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <?php
                if (isset ($_GET['QuickAdd'])) { ?><input type="hidden" name="QuickAdd" value="1"><?php }
                ?>
                <input type="hidden" name="SubmitAddPosition" value="1">
                <button type="submit" class="btn btn-success">Add Position</button>
            </div>

        </div>
        </form>
    </div>
    <?php

}

function EditPosition($PositionID) {

    $sql = "SELECT PositionName, PositionLevel, Overview, JobDesc, Qualification, active
            FROM positions 
            WHERE PositionID = '$PositionID'";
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
            <h3 class="card-title text-warning">Update Position</h3>
            </div>
            <div class="card-body ">

            <div class="row">
                <label class="col-sm-4 col-form-label">Position Title *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="text" name="PositionName" required="true" value="<?php echo $row[0] ?>" />
                    </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Position Level *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <select class="custom-select" name="PositionLevel">
                            <?php 
                            if ($row[1] == 1) {
                                ?>
                                <option value="1" Selected>Entry Level</option>
                                <option value="2">Supervisory</option>
                                <option value="3">Managerial</option>
                                <?php
                            } elseif ($row[1] == 2) {
                                ?>
                                <option value="1">Entry Level</option>
                                <option value="2" Selected>Supervisory</option>
                                <option value="3">Managerial</option>
                                <?php
                            } elseif ($row[1] == 3) {
                                ?>
                                <option value="1">Entry Level</option>
                                <option value="2">Supervisory</option>
                                <option value="3" Selected>Managerial</option>
                                <?php
                            } else {
                                ?>
                                <option value="1">Entry Level</option>
                                <option value="2">Supervisory</option>
                                <option value="3">Managerial</option>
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
                        <textarea class="form-control" name="Overview" rows="5"><?php echo $row[2] ?></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Specific Job Duties / Responsibilities</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <textarea class="form-control" name="JobDesc" rows="5"><?php echo $row[3] ?></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Competencies / Qualifications</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <textarea class="form-control" name="Qualification" rows="5"><?php echo $row[4] ?></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-4 col-form-label">Active</label>
                <div class="col-sm-8">
                    <select class="custom-select" name="active">
                        <?php
                        if ($row[5] == 0) {
                            ?>
                            <option value="0" Selected>No</option>
                            <option value="1">Yes</option>
                            <?php
                        } elseif ($row[5] == 1) {
                            ?>
                            <option value="0">No</option>
                            <option value="1" Selected>Yes</option>
                            <?php
                        } else {
                            ?>
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                            <?php
                        }
                        ?>
                    </select>                    
                </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="PositionID" value="<?php echo $PositionID ?>">
                <input type="hidden" name="SubmitEditPosition" value="1">
                <button type="submit" class="btn btn-warning">Update Position</button>
            </div>

        </div>
        </form>
    </div>
    <?php

}

function DeletePosition($PositionID) {

    $sql = "SELECT PositionName, PositionLevel, Overview, JobDesc, Qualification, active
            FROM positions 
            WHERE PositionID = '$PositionID'";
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
                        <i class="material-icons">people</i>
                    </div>
                    <h4 class="card-title">Delete Position</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="40%">Position Title</td>
                                    <td width="60%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Position Level</td>
                                    <td><b><?php 
                                        if ($row[1] == 1) { echo 'Entry Level'; 
                                        } elseif ($row[1] == 2) { echo 'Supervisory'; 
                                        } elseif ($row[1] == 3) { echo 'Managerial'; 
                                        }
                                        ?></b></td>
                                </tr>
                                <tr>
                                    <td>Position Overview</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Specific Job Duties / Responsibilities</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Competencies / Qualifications</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Active</td>
                                    <td><b><?php echo $row[5] == 1 ? 'Yes' : 'No' ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="PositionID" value="<?php echo $PositionID ?>">
                            <input type="hidden" name="SubmitDeletePosition" value="1">
                            <button type="submit" class="btn btn-danger">Delete Position</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowseWorkHours() {

    ?>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="settings.php?feature=AddWorkHours"><i class="fa fa-plus"></i> Add Work Hours</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
    <?php
        if (isset ($_GET['AddWorkHours']) && $_GET['AddWorkHours'] == 1) {
            $message = 'Work hours / shift added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditWorkHours']) && $_GET['EditWorkHours'] == 1) {
            $message = 'Work hours / shift updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['DeleteWorkHours']) && $_GET['DeleteWorkHours'] == 1) {
            $message = 'Work hours / shift deleted from the system.'; 
            success_message($message); 
        }
        ?>
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="material-icons">access_time</i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Working Hours</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th width="10%"></th>
                                <th width="15%">In</th>
                                <th width="15%">Out</th>
                                <th width="15%">In</th>
                                <th width="15%">Out</th>
                                <th width="15%">Hours</th>
                                <th width="15%">Out Next Day</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT WorkSchedID, DATE_FORMAT(in1, '%h:%i %p'), 
                                        DATE_FORMAT(out1, '%h:%i %p'), DATE_FORMAT(in2, '%h:%i %p'), 
                                        DATE_FORMAT(out2, '%h:%i %p'), NumHrs, OutNxtDay
                                    FROM work_hours 
                                    ORDER BY in1";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Update Working Hours" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="settings.php?feature=EditWorkHours&WorkSchedID=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Working Hours" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="settings.php?feature=DeleteWorkHours&WorkSchedID=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td class="text-center"><?PHP echo $row[1] ?></td>
                                    <td class="text-center"><?PHP echo $row[2] ?></td>
                                    <td class="text-center"><?PHP echo $row[3] ?></td>
                                    <td class="text-center"><?PHP echo $row[4] ?></td>
                                    <td class="text-center"><?PHP echo $row[5] ?></td>
                                    <td class="text-center"><?PHP echo $row[6] == 1 ? 'Yes, Next day' : 'No, Same day' ?></td>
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

function AddWorkHours() {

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
                    <h3 class="card-title text-success">Add Working Hours</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">In *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="time" name="in1" required="true" <?php if (isset($_GET['in1'])) { ?>value="<?php echo $_GET['in1'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Out *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="time" name="out1" required="true" <?php if (isset($_GET['out1'])) { ?>value="<?php echo $_GET['out1'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">In *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="time" name="in2" required="true" <?php if (isset($_GET['in2'])) { ?>value="<?php echo $_GET['in2'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Out *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="time" name="out2" required="true" <?php if (isset($_GET['out2'])) { ?>value="<?php echo $_GET['out2'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Number of Hours *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="NumHrs" min="0" max="20" step="0.25" required="true" <?php if (isset($_GET['NumHrs'])) { ?>value="<?php echo $_GET['NumHrs'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Out Next Day?</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="OutNxtDay">
                                    <option value="0">No, Out same day</option>
                                    <option value="1">Yes, Out next day</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <?php
                        if (isset ($_GET['QuickAdd'])) { ?><input type="hidden" name="QuickAdd" value="1"><?php }
                        ?>
                        <input type="hidden" name="SubmitAddWorkHours" value="1">
                        <button type="submit" class="btn btn-success">Submit Work Hours</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditWorkHours($WorkSchedID) {

    $sql = "SELECT in1, out1, in2, out2, NumHrs, OutNxtDay 
            FROM work_hours 
            WHERE WorkSchedID = '$WorkSchedID'";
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
                    <h3 class="card-title text-warning">Update Working Hours</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">In *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="time" name="in1" required="true" value="<?php echo $row[0] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Out *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="time" name="out1" required="true" value="<?php echo $row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">In *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="time" name="in2" required="true" value="<?php echo $row[2] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Out *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="time" name="out2" required="true" value="<?php echo $row[3] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Number of Hours *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="NumHrs" min="0" max="20" step="0.25" required="true" value="<?php echo $row[4] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Out Next Day?</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="OutNxtDay">
                                    <?php
                                    if ($row[5] == 0) {
                                        ?>
                                        <option value="0" Selected>No, Out same day</option>
                                        <option value="1">Yes, Out next day</option>
                                        <?php
                                    } elseif ($row[5] == 1) {
                                        ?>
                                        <option value="0">No, Out same day</option>
                                        <option value="1" Selected>Yes, Out next day</option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="0">No, Out same day</option>
                                        <option value="1">Yes, Out next day</option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="WorkSchedID" value="<?php echo $WorkSchedID ?>">
                        <input type="hidden" name="SubmitEditWorkHours" value="1">
                        <button type="submit" class="btn btn-warning">Update Work Hours</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeleteWorkHours($WorkSchedID) {

    $sql = "SELECT DATE_FORMAT(in1, '%h:%i %p'), DATE_FORMAT(out1, '%h:%i %p'), 
                DATE_FORMAT(in2, '%h:%i %p'), DATE_FORMAT(ou2, '%h:%i %p'), NumHrs, OutNxtDay 
            FROM work_hours 
            WHERE WorkSchedID = '$WorkSchedID'";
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
                    <h4 class="card-title">Delete Work Hours</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                            <tr>
                                    <td width="40%">In</td>
                                    <td width="60%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Out</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>In</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Out</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Number of Hours</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Out Next Day</td>
                                    <td><b><?php echo $row[5] == 1 ? 'Yes, Next day' : 'No, Same day' ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="WorkSchedID" value="<?php echo $WorkSchedID ?>">
                            <input type="hidden" name="SubmitDeleteWorkHours" value="1">
                            <button type="submit" class="btn btn-danger">Delete Work Hours</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowseCycles() {

    if (isset($_GET['PayPeriod'])) {
        $PayPeriod = $_GET['PayPeriod'];
    } else $PayPeriod = 0; 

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
        <div class="col-md-6">
            <select class="selectpicker" data-style="btn btn-info btn-round" title="Year" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                <?php
                for ($i=$cyear; $i>=2019; $i--) {
                    if ($gyear == $i) {
                        ?><option value="settings.php?feature=BrowseCycles&PayPeriod=<?php echo $PayPeriod ?>&gyear=<?php echo $i ?>" Selected><?PHP echo $i ?></option><?PHP
                    } else {
                        ?><option value="settings.php?feature=BrowseCycles&PayPeriod=<?php echo $PayPeriod ?>&gyear=<?php echo $i ?>"><?PHP echo $i ?></option><?PHP
                    }
                }
                ?>
            </select>
            &nbsp; &nbsp; 
            <select class="selectpicker" data-style="btn btn-info btn-round" title="Pay Period" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                <?php
                if ($PayPeriod == 0) {
                    ?>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=0" Selected>All</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=1">Monthly</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=2">Bi-Monthly</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=3">Weekly</option>
                    <?php
                } elseif ($PayPeriod == 1) {
                    ?>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=0">All</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=1" Selected>Monthly</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=2">Bi-Monthly</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=3">Weekly</option>
                    <?php
                } elseif ($PayPeriod == 2) {
                    ?>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=0">All</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=1">Monthly</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=2" Selected>Bi-Monthly</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=3">Weekly</option>
                    <?php
                } elseif ($PayPeriod == 3) {
                    ?>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=0">All</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=1">Monthly</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=2">Bi-Monthly</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=3" Selected>Weekly</option>
                    <?php
                } else {
                    ?>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=0">All</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=1">Monthly</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=2">Bi-Monthly</option>
                    <option value="settings.php?feature=BrowseCycles&gyear=<?php echo $gyear ?>&PayPeriod=3">Weekly</option>
                    <?php
                }
                ?>
            </select>
        </div>
        <div class="col-md-6">
            <button class="btn btn-success btn-round">
                <a class="text-white" href="settings.php?feature=AddCycle"><i class="fa fa-plus"></i> Add Payroll Cycle</a>
            </button>
        </div>
    </div>

    <br />

    <div class="col-md-12">
    <?php
        if (isset ($_GET['AddCycle']) && $_GET['AddCycle'] == 1) {
            $message = 'Payroll cycle added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditCycle']) && $_GET['EditCycle'] == 1) {
            $message = 'Payroll cycle updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['DeleteCycle']) && $_GET['DeleteCycle'] == 1) {
            $message = 'Payroll cycle deleted from the system.'; 
            success_message($message); 
        }
        ?>
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Payroll Cycles</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="10%"></th>
                            <th width="13%">Pay Period</th>
                            <th width="13%">Start</th>
                            <th width="13%">End</th>
                            <th width="13%">No. Days</th>
                            <th width="13%">Cycle Month</th>
                            <th width="13%">Cycle Year</th>
                            <th width="13%">Pay Date</th>
                        </thead>
                        <tbody>
                            <?php
                            if ($PayPeriod == 0) {
                                $sql = "SELECT CycleID, PayPeriod, DATE_FORMAT(CycleStart, '%b %e, %Y'),
                                            DATE_FORMAT(CycleEnd, '%b %e, %Y'), WorkDaysNum, CycleMonth, CycleYear, DATE_FORMAT(PayDate, '%b %e, %Y')
                                        FROM payrolls_cycles 
                                        WHERE CycleYear = '$gyear' 
                                        ORDER BY PayPeriod, CycleStart DESC";
                            } else {
                                $sql = "SELECT CycleID, PayPeriod, DATE_FORMAT(CycleStart, '%b %e, %Y'),
                                            DATE_FORMAT(CycleEnd, '%b %e, %Y'), WorkDaysNum, CycleMonth, CycleYear, DATE_FORMAT(PayDate, '%b %e, %Y')
                                        FROM payrolls_cycles 
                                        WHERE CycleYear = '$gyear' AND PayPeriod = '$PayPeriod'
                                        ORDER BY  PayPeriod,  CycleStart DESC";
                            }

                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                                if ($row[1] == 1) { $period = 'Monthly'; 
                                } elseif ($row[1] == 2) { $period = 'Bi-Monthly'; 
                                } elseif ($row[1] == 3) { $period = 'Weekly'; 
                                } elseif ($row[1] == 4) { $period = 'Daily'; 
                                }

                                if ($row[5] == 1) { $month_name = 'January'; 
                                } elseif ($row[5] == 2) { $month_name = 'February'; 
                                } elseif ($row[5] == 3) { $month_name = 'March'; 
                                } elseif ($row[5] == 4) { $month_name = 'April'; 
                                } elseif ($row[5] == 5) { $month_name = 'May'; 
                                } elseif ($row[5] == 6) { $month_name = 'June'; 
                                } elseif ($row[5] == 7) { $month_name = 'July'; 
                                } elseif ($row[5] == 8) { $month_name = 'August'; 
                                } elseif ($row[5] == 9) { $month_name = 'September'; 
                                } elseif ($row[5] == 10) { $month_name = 'October'; 
                                } elseif ($row[5] == 11) { $month_name = 'November'; 
                                } elseif ($row[5] == 12) { $month_name = 'December'; 
                                }
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Update Cycle" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="settings.php?feature=EditCycle&CycleID=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Cycle" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="settings.php?feature=DeleteCycle&CycleID=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td class="text-center"><?php echo $period ?></td>
                                    <td class="text-center"><?php echo $row[2] ?></td>
                                    <td class="text-center"><?php echo $row[3] ?></td>
                                    <td class="text-center"><?php echo $row[4] ?></td>
                                    <td class="text-center"><?php echo $month_name ?></td>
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

    <?php

}

function AddCycle() {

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
                    <h3 class="card-title text-success">Add Payroll Cycle</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Period *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="PayPeriod" required="true">
                                    <option value="1">Monthly</option>
                                    <option value="2">Bi-Monthly</option>
                                    <option value="3">Weekly</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Cycle Start *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="CycleStart" required="true" <?php if (isset($_GET['CycleStart'])) { ?>value="<?php echo $_GET['CycleStart'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Cycle End *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="CycleEnd" required="true" <?php if (isset($_GET['CycleEnd'])) { ?>value="<?php echo $_GET['CycleEnd'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">No. of Working Days </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="WorkDaysNum" required="true" step="1" min="1" max="31" <?php if (isset($_GET['WorkDaysNum'])) { ?>value="<?php echo $_GET['WorkDaysNum'] ?>"<?php } else { ?>value="1"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Cycle Month *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="CycleMonth" required="true" >
                                    <option value="1">January</option>
                                    <option value="2">February</option>
                                    <option value="3">March</option>
                                    <option value="4">April</option>
                                    <option value="5">May</option>
                                    <option value="6">June</option>
                                    <option value="7">July</option>
                                    <option value="8">August</option>
                                    <option value="9">September</option>
                                    <option value="10">October</option>
                                    <option value="11">November</option>
                                    <option value="12">December</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Cycle Year </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="CycleYear" required="true" step="1" min="2019" max="<?php echo date('Y')+2 ?>" <?php if (isset($_GET['CycleYear'])) { ?>value="<?php echo $_GET['CycleYear'] ?>"<?php } else { ?>value="<?php echo date('Y') ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Pay Date *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="PayDate" required="true" <?php if (isset($_GET['PayDate'])) { ?>value="<?php echo $_GET['PayDate'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <?php
                        if (isset ($_GET['QuickAdd'])) { ?><input type="hidden" name="QuickAdd" value="1"><?php }
                        ?>
                        <input type="hidden" name="SubmitAddCycle" value="1">
                        <button type="submit" class="btn btn-success">Submit Cycle</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditCycle($CycleID) {

    $sql = "SELECT PayPeriod, CycleStart, CycleEnd, WorkDaysNum, CycleMonth, CycleYear, PayDate 
            FROM payrolls_cycles 
            WHERE CycleID = '$CycleID'";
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
                    <h3 class="card-title text-warning">Update Payroll Cycle</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Period *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="PayPeriod" required="true">
                                    <?php
                                    if ($row[0] == 1) {
                                        ?>
                                        <option value="1" Selected>Monthly</option>
                                        <option value="2">Bi-Monthly</option>
                                        <option value="3">Weekly</option>
                                        <?php
                                    } elseif ($row[0] == 2) {
                                        ?>
                                        <option value="1">Monthly</option>
                                        <option value="2" Selected>Bi-Monthly</option>
                                        <option value="3">Weekly</option>
                                        <?php
                                    } elseif ($row[0] == 3) {
                                        ?>
                                        <option value="1">Monthly</option>
                                        <option value="2">Bi-Monthly</option>
                                        <option value="3" Selected>Weekly</option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="1">Monthly</option>
                                        <option value="2">Bi-Monthly</option>
                                        <option value="3">Weekly</option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Cycle Start *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="CycleStart" required="true" value="<?php echo $row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Cycle End *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="CycleEnd" required="true" value="<?php echo $row[2] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">No. of Working Days </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="WorkDaysNum" required="true" step="1" min="1" max="31" value="<?php echo $row[3] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Cycle Month *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="CycleMonth" required="true" >
                                    <?php
                                    if ($row[4] == 1) {
                                        ?>
                                        <option value="1" Selected>January</option>
                                        <option value="2">February</option>
                                        <option value="3">March</option>
                                        <option value="4">April</option>
                                        <option value="5">May</option>
                                        <option value="6">June</option>
                                        <option value="7">July</option>
                                        <option value="8">August</option>
                                        <option value="9">September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                        <?php
                                    } elseif ($row[4] == 2) {
                                        ?>
                                        <option value="1">January</option>
                                        <option value="2" Selected>February</option>
                                        <option value="3">March</option>
                                        <option value="4">April</option>
                                        <option value="5">May</option>
                                        <option value="6">June</option>
                                        <option value="7">July</option>
                                        <option value="8">August</option>
                                        <option value="9">September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                        <?php
                                    } elseif ($row[4] == 3) {
                                        ?>
                                        <option value="1">January</option>
                                        <option value="2">February</option>
                                        <option value="3" Selected>March</option>
                                        <option value="4">April</option>
                                        <option value="5">May</option>
                                        <option value="6">June</option>
                                        <option value="7">July</option>
                                        <option value="8">August</option>
                                        <option value="9">September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                        <?php
                                    } elseif ($row[4] == 4) {
                                        ?>
                                        <option value="1">January</option>
                                        <option value="2">February</option>
                                        <option value="3">March</option>
                                        <option value="4" Selected>April</option>
                                        <option value="5">May</option>
                                        <option value="6">June</option>
                                        <option value="7">July</option>
                                        <option value="8">August</option>
                                        <option value="9">September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                        <?php
                                    } elseif ($row[4] == 5) {
                                        ?>
                                        <option value="1">January</option>
                                        <option value="2">February</option>
                                        <option value="3">March</option>
                                        <option value="4">April</option>
                                        <option value="5" Selected>May</option>
                                        <option value="6">June</option>
                                        <option value="7">July</option>
                                        <option value="8">August</option>
                                        <option value="9">September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                        <?php
                                    } elseif ($row[4] == 6) {
                                        ?>
                                        <option value="1">January</option>
                                        <option value="2">February</option>
                                        <option value="3">March</option>
                                        <option value="4">April</option>
                                        <option value="5">May</option>
                                        <option value="6" Selected>June</option>
                                        <option value="7">July</option>
                                        <option value="8">August</option>
                                        <option value="9">September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                        <?php
                                    } elseif ($row[4] == 7) {
                                        ?>
                                        <option value="1">January</option>
                                        <option value="2">February</option>
                                        <option value="3">March</option>
                                        <option value="4">April</option>
                                        <option value="5">May</option>
                                        <option value="6">June</option>
                                        <option value="7" Selected>July</option>
                                        <option value="8">August</option>
                                        <option value="9">September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                        <?php
                                    } elseif ($row[4] == 8) {
                                        ?>
                                        <option value="1">January</option>
                                        <option value="2">February</option>
                                        <option value="3">March</option>
                                        <option value="4">April</option>
                                        <option value="5">May</option>
                                        <option value="6">June</option>
                                        <option value="7">July</option>
                                        <option value="8" Selected>August</option>
                                        <option value="9">September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                        <?php
                                    } elseif ($row[4] == 9) {
                                        ?>
                                        <option value="1">January</option>
                                        <option value="2">February</option>
                                        <option value="3">March</option>
                                        <option value="4">April</option>
                                        <option value="5">May</option>
                                        <option value="6">June</option>
                                        <option value="7">July</option>
                                        <option value="8">August</option>
                                        <option value="9" Selected>September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                        <?php
                                    } elseif ($row[4] == 10) {
                                        ?>
                                        <option value="1">January</option>
                                        <option value="2">February</option>
                                        <option value="3">March</option>
                                        <option value="4">April</option>
                                        <option value="5">May</option>
                                        <option value="6">June</option>
                                        <option value="7">July</option>
                                        <option value="8">August</option>
                                        <option value="9">September</option>
                                        <option value="10" Selected>October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                        <?php
                                    } elseif ($row[4] == 11) {
                                        ?>
                                        <option value="1">January</option>
                                        <option value="2">February</option>
                                        <option value="3">March</option>
                                        <option value="4">April</option>
                                        <option value="5">May</option>
                                        <option value="6">June</option>
                                        <option value="7">July</option>
                                        <option value="8">August</option>
                                        <option value="9">September</option>
                                        <option value="10">October</option>
                                        <option value="11" Selected>November</option>
                                        <option value="12">December</option>
                                        <?php
                                    } elseif ($row[4] == 12) {
                                        ?>
                                        <option value="1">January</option>
                                        <option value="2">February</option>
                                        <option value="3">March</option>
                                        <option value="4">April</option>
                                        <option value="5">May</option>
                                        <option value="6">June</option>
                                        <option value="7">July</option>
                                        <option value="8">August</option>
                                        <option value="9">September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12" Selected>December</option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="1">January</option>
                                        <option value="2">February</option>
                                        <option value="3">March</option>
                                        <option value="4">April</option>
                                        <option value="5">May</option>
                                        <option value="6">June</option>
                                        <option value="7">July</option>
                                        <option value="8">August</option>
                                        <option value="9">September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                        <?php
                                    }
                                        ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Cycle Year </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="CycleYear" required="true" step="1" min="2019" max="<?php echo date('Y')+2 ?>" value="<?php echo $row[5] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Pay Date *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="PayDate" required="true" value="<?php echo $row[6] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="CycleID" value="<?php echo $CycleID ?>">
                        <input type="hidden" name="SubmitEditCycle" value="1">
                        <button type="submit" class="btn btn-warning">Update Cycle</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeleteCycle($CycleID) {

    $sql = "SELECT PayPeriod, DATE_FORMAT(CycleStart, '%b %e, %Y'), 
                DATE_FORMAT(CycleEnd, '%b %e, %Y'), WorkDaysNum, CycleMonth, CycleYear, DATE_FORMAT(PayDate, '%b %e, %Y')
            FROM payrolls_cycles 
            WHERE CycleID = '$CycleID'";
    $res = query($sql); 
    $row = fetch_array($res); 

    if ($row[0] == 1) { $period = 'Monthly'; 
    } elseif ($row[0] == 2) { $period = 'Bi-Monthly'; 
    } elseif ($row[0] == 3) { $period = 'Weekly'; 
    } elseif ($row[0] == 4) { $period = 'Daily'; 
    }

    if ($row[4] == 1) { $month_name = 'January'; 
    } elseif ($row[4] == 2) { $month_name = 'February'; 
    } elseif ($row[4] == 3) { $month_name = 'March'; 
    } elseif ($row[4] == 4) { $month_name = 'April'; 
    } elseif ($row[4] == 5) { $month_name = 'May'; 
    } elseif ($row[4] == 6) { $month_name = 'June'; 
    } elseif ($row[4] == 7) { $month_name = 'July'; 
    } elseif ($row[4] == 8) { $month_name = 'August'; 
    } elseif ($row[4] == 9) { $month_name = 'September'; 
    } elseif ($row[4] == 10) { $month_name = 'October'; 
    } elseif ($row[4] == 11) { $month_name = 'November'; 
    } elseif ($row[4] == 12) { $month_name = 'December'; 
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
                    <h3 class="card-title text-danger">Delete Payroll Cycle</h3>
                </div>
                <div class="card-body">

                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="30%">PayPeriod</td>
                                    <td width="70%"><b><?php echo $period ?></b></td>
                                </tr>
                                <tr>
                                    <td>Cycle Start</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Cycle End</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>No. of Working Days</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Cycle Month</td>
                                    <td><b><?php echo $month_name ?></b></td>
                                </tr>
                                <tr>
                                    <td>Cycle Year</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Pay Date</td>
                                    <td><b><?php echo $row[6] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="CycleID" value="<?php echo $CycleID ?>">
                            <input type="hidden" name="SubmitDeleteCycle" value="1">
                            <button type="submit" class="btn btn-danger">Delete Cycle</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function BrowseUsers() {

    // get the number of active users
    $sql = "SELECT UserID FROM users WHERE Active = 1 AND UserLevel != 1";
    $ares = query($sql); $anum = num_rows($ares); 

    // get the client id
    $sql = "SELECT ClientID FROM account";
    $cres = query($sql); $crow = fetch_array($cres); 
    $ClientID = $crow[0]; 
    free_result($cres); 

    // get the max number of users allowed
    $sql = "SELECT MaxUsers FROM clients WHERE ClientID = '$ClientID'";
    $res = query2($sql); $row = fetch_array($res); $allowedUsers = $row[0];
    free_result($res); 

    // get the level of user
    $sql = "SELECT UserLevel FROM users WHERE UserID = '$_SESSION[UserID]'";
    $ures = query($sql); $urow = fetch_array($ures); 
    $UserLevel = $urow[0]; 
    free_result($ures); 

    if ( $anum < $allowedUsers && $UserLevel != 3 ) {
        ?>
        <div class="col-md-6">
            <button class="btn btn-success btn-round">
                <a class="text-white" href="settings.php?feature=AddUser"><i class="fa fa-plus"></i> Add System User</a>
            </button>
        </div>
        <br />
        <?php
    }
    ?>
    <div class="col-md-12">
        <?php
        if (isset ($_GET['AddUser']) && $_GET['AddUser'] == 1) {
            $message = 'System user added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditUser']) && $_GET['EditUser'] == 1) {
            $message = 'System user updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['DeleteUser']) && $_GET['DeleteUser'] == 1) {
            $message = 'System user deleted from the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['UpdatePassword']) && $_GET['UpdatePassword'] == 1) {
            $message = 'User password updated in the system.'; 
            success_message($message); 
        }
        ?>
        <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
            <i class="material-icons">person</i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">System Users</h3>
        </div>
        <div class="card-body">
            <div class="material-datatables">
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                <thead>
                    <tr>
                        <th width="12%"></th>
                        <th width="12%"></th>
                        <th width="15%">Name</th>
                        <th width="13%">Level</th>
                        <th width="15%">Last Login</th>
                        <th width="15%">Last IP</th>
                        <th width="15%">Username</th>
                        <th width="05%">Active</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT UserID, UserPicture, CONCAT(LastName,', ',FirstName), UserLevel, 
                                DATE_FORMAT(LastLogin, '%m/%d/%Y %h:%i %p'), LastIP, Username, Active
                            FROM users 
                            WHERE UserLevel != 1 
                            ORDER BY Active DESC, LastName, FirstName";
                    $res = query($sql);

                    while ($row = fetch_array($res)) {
                        ?>
                        <tr>
                            <td class="td-actions text-center">
                                <?php
                                if ( $UserLevel != 3) {
                                    ?>
                                    <button type="button" rel="tooltip" title="Update User" class="btn btn-warning btn-link">
                                        <a class="text-warning" href="settings.php?feature=EditUser&UserID=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                    </button>
                                    <button type="button" rel="tooltip" title="Update Passwrod" class="btn btn-primary btn-link">
                                        <a class="text-primary" href="settings.php?feature=UpdatePassword&UserID=<?php echo $row[0] ?>"><i class="fa fa-key" aria-hidden="true"></i></a>
                                    </button>
                                    <?php
                                }
                                if ($row[1] == NULL) {
                                    ?>
                                    <button type="button" rel="tooltip" title="Add Photo" class="btn btn-success btn-link">
                                        <a class="text-success" href="settings.php?feature=AddUserPicture&UserID=<?php echo $row[0] ?>"><i class="fa fa-user-plus" aria-hidden="true"></i></a>
                                    </button>
                                    <?php
                                } else {
                                    ?>
                                    <button type="button" rel="tooltip" title="Delete Photo" class="btn btn-danger btn-link">
                                        <a class="text-danger" href="settings.php?feature=DeleteUserPicture&UserID=<?php echo $row[0] ?>"><i class="fa fa-user-times" aria-hidden="true"></i></a>
                                    </button>
                                    <?php
                                }
                                ?>
                            </td>
                            <td class="td-actions text-center">
                                <?php
                                if ($row[1] != NULL) {
                                    ?><img src="users/<?php echo $row[1] ?>" class="img-thumbnail"><?php
                                }
                                ?>
                            </td>
                            <td><?php echo $row[2] ?></a></td>
                            <td><?php 
                                if ($row[3] == 1) { echo '<b>Super User</b>';
                                } elseif ($row[3] == 2) { echo '<b>Admin</b>';
                                } elseif ($row[3] == 3) { echo '<b>Non-Admin</b>';
                                }
                                ?></td>
                            <td class="text-center"><?php echo $row[4] == '00/00/0000 12:00 AM' ? '' : $row[4] ?></td>
                            <td><?php echo $row[5] ?></td>
                            <td><?php echo $row[6] ?></td>
                            <td class="text-center"><?php echo $row[7] == 1 ? 'Yes' : 'No' ?></td>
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

function AddUser() {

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

    // get the level of user
    $sql = "SELECT UserLevel FROM users WHERE UserID = '$_SESSION[UserID]'";
    $ures = query($sql); $urow = fetch_array($ures); 
    $UserLevel = $urow[0]; 
    free_result($ures); 

    if ( $UserLevel != 3 ) {

        ?>
        <div class="alert alert-danger alert-with-icon" data-notify="container">
            <i class="material-icons" data-notify="icon">notifications</i>
            <span data-notify="icon" class="now-ui-icons ui-1_bell-53"></span>
            <span data-notify="message">Only admins are allowed to add new system users!</span>
        </div>
        <?php

    } else {

        if ( $anum < $allowedUsers ) {
            ?>
            <div class="col-md-6">
                <?php
                if (isset ($_GET['serialized_message'])) {
                    form_error($_GET['serialized_message']); 
                }
                ?>
                <form class="form-horizontal" action="modules/forms_insert.php" enctype="multipart/form-data" method="POST">
                <div class="card ">
                    <div class="card-header card-header-success card-header-icon">
                        <div class="card-icon">
                            <i class="material-icons">person</i>
                        </div>
                        <h3 class="card-title text-success">Add System-User</h3>
                    </div>
                    <div class="card-body ">

                        <div class="row">
                            <label class="col-sm-4 col-form-label">First Name *</label>
                            <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="FirstName" required="true" />
                            </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Last Name *</label>
                            <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="LastName" required="true" />
                            </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Username *</label>
                            <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="Username" required="true" />
                            </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Password *</label>
                            <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="password" name="Password1" required="true" />
                            </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Confirm Password *</label>
                            <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="password" name="Password2" required="true" />
                            </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Employee </label>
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
                                        ?><option value="<?php echo $erow[0] ?>"><?php echo $erow[1] ?></option><?php
                                    }
                                    free_result($eres); 
                                    ?>
                                </select>                    
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">User Theme </label>
                            <div class="col-sm-8">
                                <select class="custom-select" required="true" name="UserTheme">
                                    <option value="" Selected>Select</option>
                                    <option value="purple">Purple</option>
                                    <option value="azure">Azure</option>
                                </select>                    
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">User Picture<br />(2MB max size)</label>
                            <div class="col-sm-8">
                                <input type="file" name="myfile" enctype="multipart/form-data">
                            </div>
                        </div>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="SubmitAddUser" value="1">
                            <button type="submit" class="btn btn-success">Add System-User</button>
                        </div>

                    </div>
                </form>
            </div>
            <?php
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

}

function EditUser($UserID) {

    // get the level of user
    $sql = "SELECT UserLevel FROM users WHERE UserID = '$_SESSION[UserID]'";
    $ures = query($sql); $urow = fetch_array($ures); 
    $UserLevel = $urow[0]; 
    free_result($ures); 

    if ( $UserLevel != 3 ) {

        ?>
        <div class="alert alert-danger alert-with-icon" data-notify="container">
            <i class="material-icons" data-notify="icon">notifications</i>
            <span data-notify="icon" class="now-ui-icons ui-1_bell-53"></span>
            <span data-notify="message">Only admins are allowed to add new system users!</span>
        </div>
        <?php

    } else {

        $sql = "SELECT FirstName, LastName, UserLevel, EmployeeID, UserTheme, Active 
                FROM users 
                WHERE UserID = '$UserID'";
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
                    <h3 class="card-title text-warning">Update System-User</h3>
                </div>
                <div class="card-body ">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">First Name</label>
                        <div class="col-sm-8">
                        <div class="form-group">
                            <input class="form-control" type="text" name="FirstName" required="true" value="<?php echo $row[0] ?>" />
                        </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Last Name</label>
                        <div class="col-sm-8">
                        <div class="form-group">
                            <input class="form-control" type="text" name="LastName" required="true" value="<?php echo $row[1] ?>" />
                        </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">User Level </label>
                        <div class="col-sm-8">
                            <select class="custom-select" required="true" name="UserLevel">
                            <?php
                            if ($row[2] == 2) {
                                ?><option value="3">Non-Admin</option><option value="2" Selected>Admin</option><?php
                            } elseif ($row[2] == 3) { 
                                ?><option value="3" Selected>Non-Admin</option><option value="2">Admin</option><?php
                            }
                            ?>
                            </select>                    
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Employee </label>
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
                                    if ($row[3] == $erow[0]) {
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
                    <div class="row">
                        <label class="col-sm-4 col-form-label">User Theme </label>
                        <div class="col-sm-8">
                            <select class="custom-select" required="true" name="UserTheme">
                                <?php
                                if ($row[4] == 'purple') {
                                    ?>
                                    <option value="">Select</option>
                                    <option value="purple" Selected>Purple</option>
                                    <option value="azure">Azure</option>
                                    <?php
                                } elseif ($row[4] == 'azure') {
                                    ?>
                                    <option value="">Select</option>
                                    <option value="purple">Purple</option>
                                    <option value="azure" Selected>Azure</option>
                                    <?php
                                } else {
                                    ?>
                                    <option value="" Selected>Select</option>
                                    <option value="purple">Purple</option>
                                    <option value="azure">Azure</option>
                                    <?php
                                }
                                ?>
                            </select>                    
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Active </label>
                        <div class="col-sm-8">
                            <select class="custom-select" required="true" name="Active">
                                <?php
                                if ($row[5] == 1) {
                                    ?><option value="0">Inactive</option><option value="1" Selected>Active</option><?php
                                } elseif ($row[5] == 0) { 
                                    ?><option value="0" Selected>Inactive</option><option value="1">Active</option><?php
                                }
                                ?>
                            </select>                    
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="tmp_UserID" value="<?php echo $UserID ?>">
                        <input type="hidden" name="SubmitEditUser" value="1">
                        <button type="submit" class="btn btn-warning">Update System-User</button>
                    </div>

                </div>
            </form>
        </div>
        <?php

    }

}

function AddUserPicture($UserID) {

    $sql = "SELECT CONCAT(FirstName,' ',LastName) FROM users WHERE UserID = '$UserID'";
    $ures = query($sql); $urow = fetch_array($ures); $system_user = $urow[0]; 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_insert.php" enctype="multipart/form-data" method="POST">
        <div class="card ">
            <div class="card-header card-header-success card-header-icon">
                <div class="card-icon">
                    <i class="material-icons">person</i>
                </div>
                <h3 class="card-title text-success">Add System-User Picture</h3>
            </div>
            <div class="card-body ">

                <div class="row">
                    <label class="col-sm-4 col-form-label">System User </label>
                    <div class="col-sm-8"><?php echo $system_user ?></div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">User Picture<br />(2MB max size)</label>
                    <div class="col-sm-8">
                        <input type="file" name="myfile" enctype="multipart/form-data">
                    </div>
                </div>
                <div class="card-footer ml-auto mr-auto">
                    <input type="hidden" name="SubmitAddUserPicture" value="1">
                    <input type="hidden" name="UserID" value="<?php echo $UserID ?>">
                    <button type="submit" class="btn btn-success">Add System-User Picture</button>
                </div>

            </div>
        </form>
    </div>
    <?php

}

function DeleteUserPicture($UserID) {

    $sql = "SELECT CONCAT(FirstName,' ',LastName), UserPicture FROM users WHERE UserID = '$UserID'";
    $ures = query($sql); $urow = fetch_array($ures); $system_user = $urow[0]; $UserPicture = $urow[1]; 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['serialized_message'])) {
            form_error($_GET['serialized_message']); 
        }
        ?>
        <form class="form-horizontal" action="modules/forms_delete.php" enctype="multipart/form-data" method="POST">
        <div class="card ">
            <div class="card-header card-header-danger card-header-icon">
                <div class="card-icon">
                    <i class="material-icons">person</i>
                </div>
                <h3 class="card-title text-danger">Delete System-User Picture</h3>
            </div>
            <div class="card-body ">

                <div class="row">
                    <label class="col-sm-4 col-form-label">System User </label>
                    <div class="col-sm-8"><?php echo $system_user ?></div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Picture </label>
                    <div class="col-sm-8"><img src="users/<?php echo $UserPicture ?>" class="img-thumbnail"></div>
                </div>
                <div class="card-footer ml-auto mr-auto">
                    <input type="hidden" name="SubmitDeleteUserPicture" value="1">
                    <input type="hidden" name="UserID" value="<?php echo $UserID ?>">
                    <button type="submit" class="btn btn-danger">Add System-User Picture</button>
                </div>

            </div>
        </form>
    </div>
    <?php

}

function UpdatePassword($UserID) {

    // get the level of user
    $sql = "SELECT UserLevel FROM users WHERE UserID = '$_SESSION[UserID]'";
    $ures = query($sql); $urow = fetch_array($ures); 
    $UserLevel = $urow[0]; 
    free_result($ures); 

    if ( $UserLevel != 3 ) {

        ?>
        <div class="alert alert-danger alert-with-icon" data-notify="container">
            <i class="material-icons" data-notify="icon">notifications</i>
            <span data-notify="icon" class="now-ui-icons ui-1_bell-53"></span>
            <span data-notify="message">Only admins are allowed to add new system users!</span>
        </div>
        <?php

    } else {

        $sql = "SELECT Username FROM users WHERE UserID = '$UserID'";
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
                        <i class="fa fa-key" aria-hidden="true"></i>
                    </div>
                    <h3 class="card-title text-warning">Update Username & Password</h3>
                </div>
                <div class="card-body ">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Username</label>
                        <div class="col-sm-8">
                        <div class="form-group">
                            <input class="form-control" type="text" name="Username" required="true" value="<?php echo $row[0] ?>" />
                        </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Password</label>
                        <div class="col-sm-8">
                        <div class="form-group">
                            <input class="form-control" type="password" name="password1" required="true" />
                        </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Confirm Password</label>
                        <div class="col-sm-8">
                        <div class="form-group">
                            <input class="form-control" type="password" name="password2" required="true" />
                        </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="tmp_UserID" value="<?php echo $UserID ?>">
                        <input type="hidden" name="SubmitUpdatePassword" value="1">
                        <button type="submit" class="btn btn-warning">Update Username & Password</button>
                    </div>

                </div>
            </form>
        </div>
        <?php

    }

}

function AddAccessDetails($AccessID) {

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
                <h3 class="card-title text-success">Add System-Function</h3>
            </div>
            <div class="card-body ">
                <div class="row">
                    <label class="col-sm-4 col-form-label">System Access</label>
                    <div class="col-sm-8">
                        <div class="form-group">
                            <select class="custom-select" name="AccessID">
                            <option value="0">Select</option>
                                <?php
                                $sql = "SELECT AccessID, AccessName FROM accesses";
                                $ares = query($sql); 
                                while ($arow = fetch_array($ares)) {
                                    if ($AccessID == $arow[0]) {
                                        ?><option value="<?php echo $arow[0] ?>" Selected><?php echo $arow[1] ?></option><?php
                                    } else {
                                        ?><option value="<?php echo $arow[0] ?>"><?php echo $arow[1] ?></option><?php
                                    }
                                }
                                free_result($ares); 
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">System Function</label>
                    <div class="col-sm-8">
                        <div class="form-group">
                            <select class="custom-select" name="FeatureID">
                            <option value="0">Select</option>
                                <?php
                                $sql = "SELECT FeatureID, FeatureName FROM features ORDER BY FeatureName";
                                $fres = query($sql); 
                                while ($frow = fetch_array($fres)) {
                                    ?><option value="<?php echo $frow[0] ?>"><?php echo $frow[1] ?></option><?php
                                }
                                free_result($fres); 
                                ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card-footer ml-auto mr-auto">
                    <input type="hidden" name="AccessID" value="<?php echo $AccessID ?>">
                    <input type="hidden" name="SubmitAddAccessDetails" value="1">
                    <button type="submit" class="btn btn-success">Add System-Function</button>
                </div>

            </div>
        </div>
        </form>
    </div>
    <?php

}

function DeleteAccessDetails($afID) {

    $sql = "SELECT a.AccessName, f.FeatureName
            FROM accesses_features af 
                INNER JOIN accesses a ON af.AccessID = a.AccessID 
                INNER JOIN features f ON af.FeatureID = f.FeatureID
            WHERE af.afID = '$afID'";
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
            <div class="card-header card-header-danger card-header-icon">
                <div class="card-icon">
                    <i class="material-icons">person</i>
                </div>
                <h3 class="card-title text-danger">Delete System-Function</h3>
            </div>
            <div class="card-body ">
                <div class="material-datatables">
                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <tbody>
                            <tr>
                                <td width="40%">Access Name</td>
                                <td width="60%"><b><?php echo $row[0] ?></b></td>
                            </tr>
                            <tr>
                                <td>Feature Name</td>
                                <td><b><?php echo $row[1] ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="afID" value="<?php echo $afID ?>">
                        <input type="hidden" name="SubmitDeleteAccessDetails" value="1">
                        <button type="submit" class="btn btn-danger">Delete Access-Feature</button>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
    <?php

}

function ChangePassword($UserID) {

    if (isset ($_GET['success'])) {
        $success = $_GET['success'];

        ?>
        <div class="col-md-6">
            <div class="alert alert-success" role="alert">You have successfuly changed your password</div>
        </div>
        <?php

    } else {
        if (isset ($_GET['error_message'])) {
            $error_message = $_GET['error_message']; 

            if ($error_message == 1) {
                $message = 'Incorrect password! Please provide the correct current password.'; 
            } elseif ($error_message == 2) {
                $message = 'Passwords do not match!'; 
            }

            ?>
            <div class="col-md-6">
                <div class="alert alert-danger" role="alert"><?php echo $message ?></div>
            </div>
            <br />
            <div class="col-md-6">
                <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
                <div class="card ">
                    <div class="card-header card-header-warning card-header-icon">
                        <div class="card-icon">
                            <i class="material-icons">lock_outline</i>
                        </div>
                        <h3 class="card-title text-warning">Change Password</h3>
                    </div>
                    <div class="card-body ">

                        <div class="row">
                            <label class="col-sm-4 col-form-label">Current Password</label>
                            <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="password" name="current_pass" required="true" />
                            </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">New Password</label>
                            <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="password" name="password1" required="true" />
                            </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Confirm New Password</label>
                            <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="password" name="password2" required="true" />
                            </div>
                            </div>
                        </div>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="tmp_UserID" value="<?php echo $UserID ?>">
                            <input type="hidden" name="SubmitChangePassword" value="1">
                            <button type="submit" class="btn btn-warning">Change Password</button>
                        </div>

                    </div>
                </div>
                </form>
            </div>
             <?php

        } else {

            // just show the form
            ?>
            <div class="col-md-6">
                <form class="form-horizontal" action="modules/forms_edit.php" method="POST">
                <div class="card ">
                    <div class="card-header card-header-warning card-header-icon">
                        <div class="card-icon">
                            <i class="material-icons">lock_outline</i>
                        </div>
                        <h3 class="card-title text-warning">Change Password</h3>
                    </div>
                    <div class="card-body ">

                        <div class="row">
                            <label class="col-sm-4 col-form-label">Current Password</label>
                            <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="password" name="current_pass" required="true" />
                            </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">New Password</label>
                            <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="password" name="password1" required="true" />
                            </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-4 col-form-label">Confirm New Password</label>
                            <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="password" name="password2" required="true" />
                            </div>
                            </div>
                        </div>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="tmp_UserID" value="<?php echo $UserID ?>">
                            <input type="hidden" name="SubmitChangePassword" value="1">
                            <button type="submit" class="btn btn-warning">Change Password</button>
                        </div>

                    </div>
                </div>
                </form>
            </div>
            <?php

        }
    }

}

function BrowseCategories() {

    ?>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="settings.php?feature=AddCategory"><i class="fa fa-plus"></i> Add Asset Category</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <?php
        if (isset ($_GET['AddCategory']) && $_GET['AddCategory'] == 1) {
            $message = 'Asset category added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditCategory']) && $_GET['EditCategory'] == 1) {
            $message = 'Asset category updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['DeleteCategory']) && $_GET['DeleteCategory'] == 1) {
            $message = 'Asset category deleted from the system.'; 
            success_message($message); 
        }
        ?>
        <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
            <i class="material-icons">people</i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Asset Categories</h3>
        </div>
        <div class="card-body">
            <div class="material-datatables">
            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                <thead>
                    <tr class="headings">
                    <th width="30%"></th>
                    <th width="70%">Category Name</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT cid, cname FROM categories ORDER BY cname";
                    $res = query($sql); 
                    while ($row = fetch_array($res)) {
                        ?>
                        <tr>
                            <td class="td-actions text-center">
                                <button type="button" rel="tooltip" title="Edit Category" class="btn btn-warning btn-link">
                                    <a class="text-warning" href="settings.php?feature=EditCategory&cid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                </button>
                                <button type="button" rel="tooltip" title="Delete Category" class="btn btn-danger btn-link">
                                    <a class="text-danger" href="settings.php?feature=DeleteCategory&cid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                </button>
                            </td>
                            <td><?php echo $row[1] ?></td>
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

function AddCategory() {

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
                    <i class="material-icons">people</i>
                </div>
                <h3 class="card-title text-success">Add Asset Category</h3>
            </div>
            <div class="card-body ">

                <div class="row">
                    <label class="col-sm-4 col-form-label">Category Name * </label>
                    <div class="col-sm-8"><input class="form-control" type="text" name="cname" required="true" /></div>
                </div>
                <div class="card-footer ml-auto mr-auto">
                    <?php
                    if (isset ($_GET['QuickAdd'])) { ?><input type="hidden" name="QuickAdd" value="1"><?php }
                    ?>
                    <input type="hidden" name="SubmitAddCategory" value="1">
                    <button type="submit" class="btn btn-success">Add Category</button>
                </div>

            </div>
        </form>
    </div>
    <?php

}

function EditCategory($cid) {

    $sql = "SELECT cname FROM categories WHERE cid = '$cid'";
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
                    <i class="material-icons">people</i>
                </div>
                <h3 class="card-title text-warning">Update Asset Category</h3>
            </div>
            <div class="card-body ">

                <div class="row">
                    <label class="col-sm-4 col-form-label">Category Name * </label>
                    <div class="col-sm-8"><input class="form-control" type="text" name="cname" required="true" value="<?php echo $row[0] ?>" /></div>
                </div>
                <div class="card-footer ml-auto mr-auto">
                    <input type="hidden" name="SubmitEditCategory" value="1">
                    <input type="hidden" name="cid" value="<?php echo $cid ?>">
                    <button type="submit" class="btn btn-warning">Update Category</button>
                </div>

            </div>
        </form>
    </div>
    <?php

}

function DeleteCategory($cid) {

    $sql = "SELECT cname FROM categories WHERE cid = '$cid'";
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
                        <i class="material-icons">people</i>
                    </div>
                    <h4 class="card-title">Delete Asset Category</h4>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="40%">Category Name</td>
                                    <td width="60%"><b><?php echo $row[0] ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="cid" value="<?php echo $cid ?>">
                            <input type="hidden" name="SubmitDeleteCategory" value="1">
                            <button type="submit" class="btn btn-danger">Delete Category</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

