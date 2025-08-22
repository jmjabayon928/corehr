<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include("../".$_SESSION['DirectoryName']."/db.php");
include("capstone-db.php");
include("fxns.php");

function BrowseAssets() {

    ?>
    <div class="col-md-12">
        <?php
        if (isset ($_GET['DeleteAsset']) && $_GET['DeleteAsset'] == 1) {
            $message = 'Company asset deleted from the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="col-md-6">
        &nbsp; &nbsp; 
        <button class="btn btn-success btn-round">
            <a class="text-white" href="assets.php?feature=AddAsset"><i class="fa fa-plus"></i> Add Asset</a>
        </button>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
                <div class="card-icon">
                    <i class="material-icons">assignment_turned_in</i>
                </div>
                <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Company Assets</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th width="07%"></th>
                                <th width="10%">Type</th>
                                <th width="25%">Description</th>
                                <th width="12%">Prop #</th>
                                <th width="12%">Brand</th>
                                <th width="12%">Model</th>
                                <th width="10%">Serial#</th>
                                <th width="12%">Value</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th></th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Prop #</th>
                                <th>Brand</th>
                                <th>Model</th>
                                <th>Serial#</th>
                                <th>Value</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            $sql = "SELECT a.aid, c.cname, a.adesc, a.anum,
                                        a.brand_name, a.model_name, a.serial,  a.acquired_value
                                    FROM assets a INNER JOIN categories c ON a.cid = c.cid
                                    ORDER BY c.cname, a.adesc";
                            $res = query($sql); 
                            while ($row = fetch_array($res)) {
                            ?>
                            <tr>
                                <td class="td-actions text-center">
                                    <button type="button" rel="tooltip" title="View Asset" class="btn btn-info btn-link">
                                        <a class="text-info" href="assets.php?feature=ViewAsset&aid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                    </button>
                                    <button type="button" rel="tooltip" title="Delete Asset" class="btn btn-danger btn-link">
                                        <a class="text-danger" href="assets.php?feature=DeleteAsset&aid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                    </button>
                                </td>
                                <td><?php echo $row[1] ?></td>
                                <td><?php echo $row[2] ?></td>
                                <td><?php echo $row[3] ?></td>
                                <td><?php echo $row[4] ?></td>
                                <td><?php echo $row[5] ?></td>
                                <td><?php echo $row[6] ?></td>
                                <td class="text-right"><?php echo number_format($row[7], 2) ?></td>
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

function ViewAsset($aid) {

    $sql = "SELECT d.DepartmentName, c.cname, a.adesc, a.anum, a.brand_name, a.model_name,
                a.serial, DATE_FORMAT(a.acquired_date, '%b %e, %Y'), a.acquired_value, 
                DATE_FORMAT(a.depreciated_date, '%b %e, %Y'), a.depreciated_value, 
                a.current_value, CONCAT(e.LastName,', ',e.FirstName), a.remarks, 
                CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(a.UserDTime, '%b %e, %Y %h:%i %p')
            FROM assets a 
                INNER JOIN departments d ON a.DepartmentID = d.DepartmentID 
                INNER JOIN categories c ON a. cid = c.cid 
                INNER JOIN users u ON a.UserID = u.UserID 
                LEFT JOIN employees e ON a.EmployeeID = e.EmployeeID 
            WHERE a.aid = '$aid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <?php
        if (isset ($_GET['AddAsset']) && $_GET['AddAsset'] == 1) {
            $message = 'Company asset added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditAsset']) && $_GET['EditAsset'] == 1) {
            $message = 'Company asset updated in the system.'; 
            success_message($message); 
        }
        ?>
    </div>
    <div class="row">
        &nbsp; &nbsp; &nbsp; &nbsp; 
        <button class="btn btn-warning btn-round">
            <a class="text-white" href="assets.php?feature=EditAsset&aid=<?php echo $aid ?>"><i class="material-icons">edit</i> Update Asset</a>
        </button>
        &nbsp; &nbsp; &nbsp; &nbsp; 
        <button class="btn btn-danger btn-round">
            <a class="text-white" href="assets.php?feature=DeleteAsset&aid=<?php echo $aid ?>"><i class="material-icons">delete</i> Delete Asset</a>
        </button>
    </div>
    <div class="col-md-6">
        <form class="form-horizontal">
            <div class="card ">
                <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
                    <div class="card-icon">
                        <i class="material-icons">perm_identity</i>
                    </div>
                    <h4 class="card-title">Asset Details</h4>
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
                                    <td>Category</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Description</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Asset Number</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Brand</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Model</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Serial No.</td>
                                    <td><b><?php echo $row[6] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Aquisition Date</td>
                                    <td><b><?php echo $row[7] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Aquisition Value</td>
                                    <td><b><?php echo number_format($row[8], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Depreciated Date</td>
                                    <td><b><?php echo $row[9] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Depreciated Value</td>
                                    <td><b><?php echo number_format($row[10], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Current Value</td>
                                    <td><b><?php echo number_format($row[11], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Assigned Employee</td>
                                    <td><b><?php echo $row[12] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Remarks</td>
                                    <td><b><?php echo $row[13] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Updated By</td>
                                    <td><b><?php echo $row[14] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Updated</td>
                                    <td><b><?php echo $row[15] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

    free_result($res); 

}

function AddAsset() {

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
                        <i class="material-icons">inventory</i>
                    </div>
                    <h3 class="card-title text-success">Add Company Asset</h3>
                </div>
                <div class="card-body ">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Department *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="DepartmentID" required="true" >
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
                                <button class="btn btn-success btn-round btn-sm" onClick="window.open('../<?php echo $_SESSION['DirectoryName'] ?>/quickadd.php?feature=AddDepartment&QuickAdd=1', '', 'width=600, height=350, innerHeight=400, location=no, menubar=no, status=no, titlebar=no, scrollbars=no');">
                                    <i class="material-icons">add</i> New Department
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Asset Type *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="cid" required="true" >
                                    <option value="0">Select</option>
                                    <?php
                                    $sql = "SELECT cid, cname FROM categories ORDER BY cname"; 
                                    $cres = query($sql); 
                                    while ($crow = fetch_array($cres)) {
                                        if (isset ($_GET['cid'])) {
                                            if ($_GET['cid'] == $crow[0]) {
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
                        <label class="col-sm-4 col-form-label">Description *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="adesc" required="true" <?php if (isset($_GET['adesc'])) { ?>value="<?php echo $_GET['adesc'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Asset No. *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="anum" required="true" <?php if (isset($_GET['anum'])) { ?>value="<?php echo $_GET['anum'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Brand Name *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="brand_name" required="true" <?php if (isset($_GET['brand_name'])) { ?>value="<?php echo $_GET['brand_name'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Brand Model *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="model_name" required="true" <?php if (isset($_GET['model_name'])) { ?>value="<?php echo $_GET['model_name'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Serial No. </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="serial" <?php if (isset($_GET['serial'])) { ?>value="<?php echo $_GET['serial'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Aquisition Date *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="acquired_date" required="true" <?php if (isset($_GET['acquired_date'])) { ?>value="<?php echo $_GET['acquired_date'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Aquisition Value *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="acquired_value" min="0.25" max="10000000.00" step="0.25" required="true" <?php if (isset($_GET['acquired_value'])) { ?>value="<?php echo $_GET['acquired_value'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Depreciated Date *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="depreciated_date" required="true" <?php if (isset($_GET['depreciated_date'])) { ?>value="<?php echo $_GET['depreciated_date'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Depreciated Value *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="depreciated_value" min="0.25" max="10000000.00" step="0.25" required="true" <?php if (isset($_GET['depreciated_value'])) { ?>value="<?php echo $_GET['depreciated_value'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Assigned To </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID" >
                                    <option value="0">Select</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10, 11)
                                            ORDER BY LastName, FirstName"; 
                                    $cres = query($sql); 
                                    while ($crow = fetch_array($cres)) {
                                        if (isset ($_GET['EmployeeID'])) {
                                            if ($_GET['EmployeeID'] == $crow[0]) {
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
                        <label class="col-sm-4 col-form-label">Remarks </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <textarea class="form-control" name="remarks" rows="5"><?php if (isset ($_GET['remarks'])) echo $_GET['remarks'] ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddAsset" value="1">
                        <button type="submit" class="btn btn-success">Add Company Asset</button>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function EditAsset($aid) {

    $sql = "SELECT DepartmentID, cid, adesc, anum, brand_name, 
                model_name, serial, acquired_date, acquired_value, 
                depreciated_date, depreciated_value, EmployeeID, remarks
            FROM assets 
            WHERE aid = '$aid'";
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
                        <i class="material-icons">inventory</i>
                    </div>
                    <h3 class="card-title text-warning">Update Company Asset</h3>
                </div>
                <div class="card-body ">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Department *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="DepartmentID" required="true" >
                                    <option value="0">Select</option>
                                    <?php
                                    $sql = "SELECT DepartmentID, DepartmentName FROM departments ORDER BY DepartmentName"; 
                                    $dres = query($sql); 
                                    while ($drow = fetch_array($dres)) {
                                        if ($row[0] == $drow[0]) {
                                            ?><option value="<?php echo $drow[0] ?>" Selected><?php echo $drow[1] ?></option><?php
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
                        <label class="col-sm-4 col-form-label">Asset Type *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="cid" required="true" >
                                    <option value="0">Select</option>
                                    <?php
                                    $sql = "SELECT cid, cname FROM categories ORDER BY cname"; 
                                    $cres = query($sql); 
                                    while ($crow = fetch_array($cres)) {
                                        if ($row[1] == $crow[0]) {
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
                        <label class="col-sm-4 col-form-label">Description *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="adesc" required="true" value="<?php echo $row[2] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Asset No. *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="anum" required="true" value="<?php echo $row[3] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Brand Name *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="brand_name" required="true" value="<?php echo $row[4] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Brand Model *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="model_name" required="true" value="<?php echo $row[5] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Serial No. </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" name="serial" value="<?php echo $row[6] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Aquisition Date *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="acquired_date" required="true" value="<?php echo $row[7] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Aquisition Value *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="acquired_value" min="0.25" max="10000000.00" step="0.25" required="true" value="<?php echo $row[8] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Depreciated Date *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="date" name="depreciated_date" required="true"value="<?php echo $row[9] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Depreciated Value *</label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="number" name="depreciated_value" min="0.25" max="10000000.00" step="0.25" required="true" value="<?php echo $row[10] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Assigned To </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select class="custom-select" name="EmployeeID" >
                                    <option value="0">Select</option>
                                    <?php
                                    $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                            FROM employees 
                                            WHERE EmployeeTypeID NOT IN (5, 7, 10, 11)
                                            ORDER BY LastName, FirstName"; 
                                    $cres = query($sql); 
                                    while ($crow = fetch_array($cres)) {
                                        if ($row[11] == $crow[0]) {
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
                        <label class="col-sm-4 col-form-label">Remarks </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <textarea class="form-control" name="remarks" rows="5"><?php echo $row[12] ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="aid" value="<?php echo $aid ?>">
                        <input type="hidden" name="SubmitEditAsset" value="1">
                        <button type="submit" class="btn btn-warning">Update Company Asset</button>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

function DeleteAsset($aid) {

    $sql = "SELECT d.DepartmentName, c.cname, a.adesc, a.anum, a.brand_name, a.model_name,
                a.serial, DATE_FORMAT(a.acquired_date, '%b %e, %Y'), a.acquired_value, 
                DATE_FORMAT(a.depreciated_date, '%b %e, %Y'), a.depreciated_value, 
                a.current_value, CONCAT(e.LastName,', ',e.FirstName), a.remarks, 
                CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(a.UserDTime, '%b %e, %Y %h:%i %p')
            FROM assets a 
                INNER JOIN departments d ON a.DepartmentID = d.DepartmentID 
                INNER JOIN categories c ON a. cid = c.cid 
                INNER JOIN users u ON a.UserID = u.UserID 
                LEFT JOIN employees e ON a.EmployeeID = e.EmployeeID 
            WHERE a.aid = '$aid'";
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
                    <h4 class="card-title">Delete Company Asset</h4>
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
                                    <td>Category</td>
                                    <td><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Description</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Asset Number</td>
                                    <td><b><?php echo $row[3] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Brand</td>
                                    <td><b><?php echo $row[4] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Model</td>
                                    <td><b><?php echo $row[5] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Serial No.</td>
                                    <td><b><?php echo $row[6] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Aquisition Date</td>
                                    <td><b><?php echo $row[7] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Aquisition Value</td>
                                    <td><b><?php echo number_format($row[8], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Depreciated Date</td>
                                    <td><b><?php echo $row[9] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Depreciated Value</td>
                                    <td><b><?php echo number_format($row[10], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Current Value</td>
                                    <td><b><?php echo number_format($row[11], 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Assigned Employee</td>
                                    <td><b><?php echo $row[12] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Remarks</td>
                                    <td><b><?php echo $row[13] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Updated By</td>
                                    <td><b><?php echo $row[14] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Updated</td>
                                    <td><b><?php echo $row[15] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                        <div class="card-footer ml-auto mr-auto">
                            <input type="hidden" name="aid" value="<?php echo $aid ?>">
                            <input type="hidden" name="SubmitDeleteAsset" value="1">
                            <button type="submit" class="btn btn-danger">Delete Company Asset</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php

}

