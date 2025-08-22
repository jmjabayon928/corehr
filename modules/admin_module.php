<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

//include("../" . $_SESSION['DirectoryName'] . "/db.php");
include("capstone-db.php");
include("fxns.php");

function AdminBrowseClients()
{

    ?>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="admin.php?feature=AdminAddClient"><i class="fa fa-plus"></i> Add Client</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <?php
        if (isset ($_GET['AddClient']) && $_GET['AddClient'] == 1) {
            $message = 'Client added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditClient']) && $_GET['EditClient'] == 1) {
            $message = 'Client updated in the system.'; 
            success_message($message); 
        }
        ?>
        <div class="card">
            <div class="card-header card-header-info card-header-icon">
                <div class="card-icon">
                <i class="material-icons">groups</i>
                </div>
                <h3 class="card-title text-info">Clients</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr class="headings">
                                <th width="05%"></th>
                                <th width="20%">Client</th>
                                <th width="20%">Business Nature</th>
                                <th width="10%">Contact Nos</th>
                                <th width="15%">Email</th>
                                <th width="10%">Last Login</th>
                                <th width="10%">Max Employees</th>
                                <th width="10%">Valid Until</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT ClientID, BusinessName, BusinessNature, ContactNumbers, BusinessEmail, DATE_FORMAT(LastLogin, '%b %e, %Y'), MaxEmployees, DATE_FORMAT(ValidUntil, '%b %e, %Y')
                                    FROM clients 
                                    ORDER BY BusinessName";
                            $res = query2($sql); 
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="View Client" class="btn btn-info btn-link">
                                            <a class="text-info" href="admin.php?feature=AdminClient&ClientID=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Update Client" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="admin.php?feature=AdminEditClient&ClientID=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                    </td>
                                    <td><?php echo $row[1] ?></td>
                                    <td><?php echo $row[2] ?></td>
                                    <td><?php echo $row[3] ?></td>
                                    <td class="td-actions text-center"><?php echo $row[4] ?></td>
                                    <td class="td-actions text-center"><?php echo $row[5] ?></td>
                                    <td class="td-actions text-center"><?php echo $row[6] ?></td>
                                    <td class="td-actions text-center"><?php echo $row[7] ?></td>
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

function AdminClient()
{
    $ClientID = $_GET['ClientID'];

    $sql = "SELECT ContactPerson, BusinessName, BusinessNature, 
                BusinessAddress, BusinessEmail, ContactNumbers, FBPage, WebSite, EmployeesNum,
                DATE_FORMAT(DateApproved, '%b %e, %Y'), DATE_FORMAT(LastLogin, '%b %e, %Y'), 
                MaxUsers, MaxEmployees, PaymentDetails, DATE_FORMAT(ValidUntil, '%b %e, %Y')
            FROM clients 
            WHERE ClientID = '$ClientID'";
    $res = query2($sql); 
    $row = fetch_array($res); 
    ?>
	<div class="row">
        <div class="col-md-6">
            <div class="card ">
                <div class="card-header card-header-info card-header-icon">
                    <div class="card-icon">
                        <i class="material-icons">account_circle</i>
                    </div>
                    <h3 class="card-title text-info">Client Information</h3>
                </div>
                <div class="card-body ">
                    <div class="material-datatables">
                        <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <tbody>
                                <tr>
                                    <td width="30%">Business Name</td>
                                    <td width="70%"><b><?php echo $row[1] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Business Nature</td>
                                    <td><b><?php echo $row[2] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Contact Person</td>
                                    <td><b><?php echo $row[0] ?></b></td>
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
                                    <td>FB Page</td>
                                    <td><b><?php echo $row[6] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Website</td>
                                    <td><b><?php echo $row[7] ?></b></td>
                                </tr>
                                <tr>
                                    <td>No. of Employees</td>
                                    <td><b><?php echo $row[8] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Date Approved</td>
                                    <td><b><?php echo $row[9] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Last Login</td>
                                    <td><b><?php echo $row[10] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Allowed No. of Users</td>
                                    <td><b><?php echo $row[11] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Allowed No. of Employees</td>
                                    <td><b><?php echo $row[12] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Payment Details</td>
                                    <td><b><?php echo $row[13] ?></b></td>
                                </tr>
                                <tr>
                                    <td>Valid Until</td>
                                    <td><b><?php echo $row[14] ?></b></td>
                                </tr>
                            <tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <button class="btn btn-success btn-round">
                <a class="text-white" href="admin.php?feature=AdminAddPayment"><i class="fa fa-plus"></i> Add Payment</a>
            </button>
            <div class="card">
                <div class="card-header card-header-info card-header-icon">
                    <div class="card-icon">
                        <i class="material-icons">paid</i>
                    </div>
                    <h3 class="card-title text-info">Payments</h3>
                </div>
                <div class="card-body">
                    <div class="material-datatables">
                        <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                            <thead>
                                <tr class="headings">
                                    <th width="20%"></th>
                                    <th width="20%">Date</th>
                                    <th width="40%">Reference No</th>
                                    <th width="20%">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT pid, DATE_FORMAT(pdate, '%b %e, %Y'), ref_num, amount
                                        FROM payments 
                                        WHERE ClientID = '$ClientID' 
                                        ORDER BY pdate DESC";
                                $res = query2($sql); 
                                while ($row = fetch_array($res)) {
                                    ?>
                                    <tr>
                                        <td class="td-actions text-center">
                                            <button type="button" rel="tooltip" title="View Payment" class="btn btn-info btn-link">
                                                <a class="text-info" href="admin.php?feature=AdminPayment&pid=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                                            </button>
                                            <button type="button" rel="tooltip" title="Delete Payment" class="btn btn-danger btn-link">
                                                <a class="text-danger" href="admin.php?feature=AdminDeletePayment&pid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                            </button>
                                        </td>
                                        <td class="text-center"><?php echo $row[1] ?></td>
                                        <td><?php echo $row[2] ?></td>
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
    </div>
    <?php

}

function AdminAddClient()
{

    ?>
    <div class="col-md-6">
    <form class="form-horizontal" action="modules/forms_insert2.php" enctype="multipart/form-data" method="POST">
            <div class="card ">
                <div class="card-header card-header-success card-header-icon">
                    <div class="card-icon">
                        <i class="material-icons">account_circle</i>
                    </div>
                    <h3 class="card-title text-success">Add New Client</h3>
                </div>
                <div class="card-body ">
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Business Name *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="BusinessName" id="BusinessName" required="true" <?php if (isset($_GET['BusinessName'])) { ?>value="<?php echo $_GET['BusinessName'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Business Nature *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="BusinessNature" id="BusinessNature" required="true" <?php if (isset($_GET['BusinessNature'])) { ?>value="<?php echo $_GET['BusinessNature'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Contact Person *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ContactPerson" id="ContactPerson" required="true" <?php if (isset($_GET['ContactPerson'])) { ?>value="<?php echo $_GET['ContactPerson'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Business Address *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" id="BusinessAddress" name="BusinessAddress" rows="5" required="true"><?php if (isset($_GET['BusinessAddress'])) { echo $_GET['BusinessAddress']; } ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Contact Numbers *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ContactNumbers" id="ContactNumbers" required="true" <?php if (isset($_GET['ContactNumbers'])) { ?>value="<?php echo $_GET['ContactNumbers'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Business Email *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="BusinessEmail" id="BusinessEmail" required="true" <?php if (isset($_GET['BusinessEmail'])) { ?>value="<?php echo $_GET['BusinessEmail'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Facbook Page</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="FBPage" id="FBPage" <?php if (isset($_GET['FBPage'])) { ?>value="<?php echo $_GET['FBPage'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Website</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="WebSite" id="WebSite" <?php if (isset($_GET['WebSite'])) { ?>value="<?php echo $_GET['WebSite'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Date Approved *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="DateApproved" id="DateApproved" required="true" <?php if (isset($_GET['DateApproved'])) { ?>value="<?php echo $_GET['DateApproved'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Max Users *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="MaxUsers" id="MaxUsers" required="true" <?php if (isset($_GET['MaxUsers'])) { ?>value="<?php echo $_GET['MaxUsers'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Max Employees *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="MaxEmployees" id="MaxEmployees" required="true" <?php if (isset($_GET['MaxEmployees'])) { ?>value="<?php echo $_GET['MaxEmployees'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Payment Details *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="PaymentDetails" id="PaymentDetails" required="true" <?php if (isset($_GET['PaymentDetails'])) { ?>value="<?php echo $_GET['PaymentDetails'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Valid Until *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="ValidUntil" id="ValidUntil" required="true" <?php if (isset($_GET['ValidUntil'])) { ?>value="<?php echo $_GET['ValidUntil'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddClient" value="1">
                        <button type="submit" class="btn btn-success">Add Client</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php
    
}

function AdminEditClient()
{

    $ClientID = $_GET['ClientID'];

    $sql = "SELECT * FROM clients WHERE ClientID = '$ClientID'";
    $res = query2($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
        <form class="form-horizontal" action="modules/forms_edit2.php" enctype="multipart/form-data" method="POST">
            <div class="card ">
                <div class="card-header card-header-warning card-header-icon">
                    <div class="card-icon">
                        <i class="material-icons">account_circle</i>
                    </div>
                    <h3 class="card-title text-warning">Update Client</h3>
                </div>
                <div class="card-body ">
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Business Name *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="BusinessName" id="BusinessName" required="true" value="<?php echo $row[2] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Business Nature *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="BusinessNature" id="BusinessNature" required="true" value="<?php echo $row[3] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Contact Person *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ContactPerson" id="ContactPerson" required="true" value="<?php echo $row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Business Address *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <textarea class="form-control" id="BusinessAddress" name="BusinessAddress" rows="5" required="true"><?php echo $row[4] ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Contact Numbers *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ContactNumbers" id="ContactNumbers" required="true" value="<?php echo $row[6] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Business Email *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="BusinessEmail" id="BusinessEmail" required="true" value="<?php echo $row[5] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Facbook Page</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="FBPage" id="FBPage" value="<?php echo $row[7] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Website</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="WebSite" id="WebSite" value="<?php echo $row[8] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Date Approved *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="DateApproved" id="DateApproved" required="true" value="<?php echo $row[10] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Max Users *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="MaxUsers" id="MaxUsers" required="true" value="<?php echo $row[12] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Max Employees *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="MaxEmployees" id="MaxEmployees" required="true" value="<?php echo $row[13] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Payment Details *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="text" name="PaymentDetails" id="PaymentDetails" required="true" value="<?php echo $row[14] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Valid Until *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="date" name="ValidUntil" id="ValidUntil" required="true" value="<?php echo $row[15] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="ClientID" value="<?php echo $ClientID ?>">
                        <input type="hidden" name="SubmitEditClient" value="1">
                        <button type="submit" class="btn btn-warning">Update Client</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php
    
}

function AdminBIR()
{

    ?>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="admin.php?feature=AdminAddBIR"><i class="fa fa-plus"></i> Add BIR Tax</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <?php
        if (isset ($_GET['AddBIR']) && $_GET['AddBIR'] == 1) {
            $message = 'BIR bracket added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditBIR']) && $_GET['EditBIR'] == 1) {
            $message = 'BIR bracket updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['DeleteBIR']) && $_GET['DeleteBIR'] == 1) {
            $message = 'BIR bracket deleted from the system.'; 
            success_message($message); 
        }
        ?>
        <div class="card">
            <div class="card-header card-header-info card-header-icon">
                <div class="card-icon">
                    <i class="material-icons">account_balance</i>
                </div>
                <h3 class="card-title text-info">BIR Withholding Tax Table</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="10%"></th>
                            <th width="10%">Year</th>
                            <th width="15%">Mode</th>
                            <th width="15%">From</th>
                            <th width="15%">To</th>
                            <th width="15%">Base Tax</th>
                            <th width="20%">Rate</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT bid, byear, mid, min, max, tax, excess_mul
                                    FROM bir  
                                    ORDER BY byear DESC, mid, min";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                if ($row[2] == 1) { $mode = 'Daily'; 
                                } elseif ($row[2] == 2) { $mode = 'Weekly'; 
                                } elseif ($row[2] == 3) { $mode = 'Bi-Monthly'; 
                                } elseif ($row[2] == 4) { $mode = 'Monthly'; 
                                }
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Update Tax" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="admin.php?feature=AdminEditBIR&bid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Tax" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="admin.php?feature=AdminDeleteBIR&bid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td class="text-center"><?php echo $row[1] ?></td>
                                    <td class="text-center"><?php echo $mode ?></td>
                                    <td class="text-right"><?php echo number_format($row[3], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[4], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[5], 2) ?></td>
                                    <td class="text-right"><?php echo number_format($row[6], 2).' over '.number_format($row[3], 2) ?></td>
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

function AdminAddBIR()
{

    ?>
    <div class="col-md-6">
        <form class="form-horizontal" action="modules/forms_insert2.php" enctype="multipart/form-data" method="POST">
            <div class="card ">
                <div class="card-header card-header-success card-header-icon">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-success">Add New BIR Bracket</h3>
                </div>
                <div class="card-body ">
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Year *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="byear" id="byear" required="true" <?php if (isset($_GET['byear'])) { ?>value="<?php echo $_GET['byear'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Mode *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="mid">
                                    <option value="1">Daily</option>
                                    <option value="2">Weekly</option>
                                    <option value="3">Bi-Monthly</option>
                                    <option value="4">Monthly</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">From *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="min" id="min" required="true" <?php if (isset($_GET['min'])) { ?>value="<?php echo $_GET['min'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">To *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="max" id="max" required="true" <?php if (isset($_GET['max'])) { ?>value="<?php echo $_GET['max'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Base Tax *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" step="0.01" name="tax" id="tax" required="true" <?php if (isset($_GET['tax'])) { ?>value="<?php echo $_GET['tax'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Rate *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" step="0.01" name="excess_mul" id="excess_mul" required="true" <?php if (isset($_GET['excess_mul'])) { ?>value="<?php echo $_GET['excess_mul'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddBIR" value="1">
                        <button type="submit" class="btn btn-success">Add BIR Bracket</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php
    
}

function AdminEditBIR()
{

    $bid = $_GET['bid'];

    $sql = "SELECT * FROM bir WHERE bid = '$bid'";
    $res = query2($sql); 
    $row = fetch_array($res); 
    ?>
    <div class="col-md-6">
        <form class="form-horizontal" action="modules/forms_edit2.php" enctype="multipart/form-data" method="POST">
            <div class="card ">
                <div class="card-header card-header-warning card-header-icon">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-warning">Update BIR Bracket</h3>
                </div>
                <div class="card-body ">
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Year *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="byear" id="byear" required="true" value="<?php echo $row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Mode *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <select class="custom-select" name="mid">
                                    <?php 
                                    if ($row[2] == 1) {
                                        ?>
                                        <option value="1" Selected>Daily</option>
                                        <option value="2">Weekly</option>
                                        <option value="3">Bi-Monthly</option>
                                        <option value="4">Monthly</option>
                                        <?php
                                    } elseif ($row[2] == 2) {
                                        ?>
                                        <option value="1">Daily</option>
                                        <option value="2" Selected>Weekly</option>
                                        <option value="3">Bi-Monthly</option>
                                        <option value="4">Monthly</option>
                                        <?php
                                    } elseif ($row[2] == 3) {
                                        ?>
                                        <option value="1">Daily</option>
                                        <option value="2">Weekly</option>
                                        <option value="3" Selected>Bi-Monthly</option>
                                        <option value="4">Monthly</option>
                                        <?php
                                    } elseif ($row[2] == 4) {
                                        ?>
                                        <option value="1">Daily</option>
                                        <option value="2">Weekly</option>
                                        <option value="3">Bi-Monthly</option>
                                        <option value="4" Selected>Monthly</option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="1">Daily</option>
                                        <option value="2">Weekly</option>
                                        <option value="3">Bi-Monthly</option>
                                        <option value="4">Monthly</option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">From *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="min" id="min" required="true" value="<?php echo $row[3] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">To *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="max" id="max" required="true" value="<?php echo $row[4] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Base Tax *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" step="0.01" name="tax" id="tax" required="true" value="<?php echo $row[5] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Rate *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" step="0.01" name="excess_mul" id="excess_mul" required="true" value="<?php echo $row[6] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="bid" value="<?php echo $bid ?>">
                        <input type="hidden" name="SubmitEditBIR" value="1">
                        <button type="submit" class="btn btn-warning">Update BIR Bracket</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php
    free_result($res); 
    
}

function AdminDeleteBIR()
{

    $bid = $_GET['bid'];

    $sql = "SELECT * FROM bir WHERE bid = '$bid'";
    $res = query2($sql); 
    $row = fetch_array($res); 

    if ($row[2] == 1) { $mode = 'Daily';
    } elseif ($row[2] == 2) { $mode = 'Weekly';
    } elseif ($row[2] == 3) { $mode = 'Bi-Monthly';
    } elseif ($row[2] == 4) { $mode = 'Monthly';
    }
    ?>
    <div class="col-md-6">
    <form class="form-horizontal" action="modules/forms_delete2.php" method="POST">
            <div class="card ">
                <div class="card-header card-header-danger card-header-icon">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-danger">Delete BIR Bracket</h3>
                </div>
                <div class="card-body ">

                    <div class="row">
                        <label class="col-sm-4 col-form-label">Year </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $row[1] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Mode </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $mode ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Lower Limit </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo number_format($row[3], 2) ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Upper Limit </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo number_format($row[4], 2) ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Base Tax </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $row[5] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label">Tax Multiplier </label>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $row[6] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="bid" value="<?php echo $bid ?>">
                        <input type="hidden" name="SubmitDeleteBIR" value="1">
                        <button type="submit" class="btn btn-danger">Delete BIR bracket</button>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <?php
}

function AdminSSS()
{

    ?>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="admin.php?feature=AdminAddSSS"><i class="fa fa-plus"></i> Add SSS Contribution</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <?php
        if (isset ($_GET['AddSSS']) && $_GET['AddSSS'] == 1) {
            $message = 'SSS bracket added into the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['EditSSS']) && $_GET['EditSSS'] == 1) {
            $message = 'SSS bracket updated in the system.'; 
            success_message($message); 
        }
        if (isset ($_GET['DeleteSSS']) && $_GET['DeleteSSS'] == 1) {
            $message = 'SSS bracket deleted from the system.'; 
            success_message($message); 
        }
        ?>
        <div class="card">
            <div class="card-header card-header-info card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-info">SSS Contributions</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <tr>
                                <th rowspan="2" width="10%"></th>
                                <th rowspan="2" width="15%">Range</th>
                                <th colspan="3">Salary Credit</th>
                                <th colspan="3">Regular Social Security</th>
                                <th colspan="3">EE Compensation</th>
                                <th colspan="3">Provident Fund</th>
                                <th colspan="3">Total</th>
                            </tr>
                            <tr>
                                <th width="05%">EE</th>
                                <th width="05%">MPF</th>
                                <th width="05%">Total</th>
                                <th width="05%">ER</th>
                                <th width="05%">EE</th>
                                <th width="05%">Total</th>
                                <th width="05%">ER</th>
                                <th width="05%">EE</th>
                                <th width="05%">Total</th>
                                <th width="05%">ER</th>
                                <th width="05%">EE</th>
                                <th width="05%">Total</th>
                                <th width="05%">ER</th>
                                <th width="05%">EE</th>
                                <th width="05%">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT min, max, credit, credit_mpf, credit + credit_mpf, 
                                        er, ee, er + ee, ecer, ecee, ecer + ecee, mpf_er, mpf_ee, mpf_er + mpf_ee,
                                        er + ecer + mpf_er, ee + ecee + mpf_ee, er + ee + ecer + ecee + mpf_er + mpf_ee, sid 
                                    FROM sss 
                                    WHERE syear = YEAR(CURDATE())
                                    ORDER BY sid";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Update SSS" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="admin.php?feature=AdminEditSSS&sid=<?php echo $row[17] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete SSS" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="admin.php?feature=AdminDeleteSSS&sid=<?php echo $row[17] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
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

function AdminAddSSS()
{

    ?>
    <div class="col-md-6">
        <form class="form-horizontal" action="modules/forms_insert2.php" enctype="multipart/form-data" method="POST">
            <div class="card ">
                <div class="card-header card-header-success card-header-icon">
                    <div class="card-icon">
                        <i class="material-icons">account_balance</i>
                    </div>
                    <h3 class="card-title text-success">Add New SSS Bracket</h3>
                </div>
                <div class="card-body ">
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Year *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="syear" id="syear" required="true" <?php if (isset($_GET['syear'])) { ?>value="<?php echo $_GET['syear'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">From *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="min" id="min" step="0.01" required="true" <?php if (isset($_GET['min'])) { ?>value="<?php echo $_GET['min'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">To *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="max" id="max" step="0.01" required="true" <?php if (isset($_GET['max'])) { ?>value="<?php echo $_GET['max'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Credit - Employees' Compensation *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="credit" id="credit" required="true" <?php if (isset($_GET['credit'])) { ?>value="<?php echo $_GET['credit'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">Credit - Provident Fund *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="credit_mpf" id="credit_mpf" required="true" <?php if (isset($_GET['credit_mpf'])) { ?>value="<?php echo $_GET['credit_mpf'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">ER Contribution *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="er" id="er" step="0.01" required="true" <?php if (isset($_GET['er'])) { ?>value="<?php echo $_GET['er'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">EE Contribution *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="ee" id="ee" step="0.01" required="true" <?php if (isset($_GET['ee'])) { ?>value="<?php echo $_GET['ee'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">ER Compensation *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="ecer" id="ecer" required="true" <?php if (isset($_GET['ecer'])) { ?>value="<?php echo $_GET['ecer'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">EE Compensation *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="ecee" id="ecee" required="true" <?php if (isset($_GET['ecee'])) { ?>value="<?php echo $_GET['ecee'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">ER MPF *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="mpf_er" id="mpf_er" step="0.01" required="true" <?php if (isset($_GET['mpf_er'])) { ?>value="<?php echo $_GET['mpf_er'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label">EE MPF *</label>
                        <div class="col-sm-9">
                            <div class="form-group">
                                <input class="form-control" type="number" name="mpf_ee" id="mpf_ee" step="0.01" required="true" <?php if (isset($_GET['mpf_ee'])) { ?>value="<?php echo $_GET['mpf_ee'] ?>"<?php } ?> />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ml-auto mr-auto">
                        <input type="hidden" name="SubmitAddSSS" value="1">
                        <button type="submit" class="btn btn-success">Add SSS Bracket</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php
    
}

function AdminEditSSS()
{

}

function AdminDeleteSSS()
{

}

function AdminPHIC()
{

    ?>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="admin.php?feature=AdminAddPHIC"><i class="fa fa-plus"></i> Add PHIC Bracket</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-info card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-info">PhilHealth Contributions</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="20%"></th>
                            <th width="20%">Year</th>
                            <th width="20%">From</th>
                            <th width="20%">To</th>
                            <th width="20%">Rate</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT pyear, phic_lower, phic_upper, prate, pid 
                                    FROM phic  
                                    ORDER BY pid";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Update PHIC" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="admin.php?feature=AdminEditPHIC&pid=<?php echo $row[4] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete PHIC" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="admin.php?feature=AdminDeletePHIC&pid=<?php echo $row[4] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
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

function AdminAddPHIC()
{

}

function AdminEditPHIC()
{

}

function AdminDeletePHIC()
{

}

function AdminHDMF()
{

    ?>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="admin.php?feature=AdminAddHDMF"><i class="fa fa-plus"></i> Add HDMF Bracket</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-info card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-info">Pag-IBIG Contributions</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="20%"></th>
                            <th width="20%">Year</th>
                            <th width="20%">ER</th>
                            <th width="20%">EE</th>
                            <th width="20%">Total</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT hyear, hdmf_er, hdmf_ee, hdmf_er + hdmf_ee, hid
                                    FROM hdmf 
                                    ORDER BY hid";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Update HDMF" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="admin.php?feature=AdminEditHDMF&hid=<?php echo $row[4] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete HDMF" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="admin.php?feature=AdminDeleteHDMF&hid=<?php echo $row[4] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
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

function AdminAddHDMF()
{

}

function AdminEditHDMF()
{

}

function AdminDeleteHDMF()
{

}

function AdminRates()
{

    ?>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="admin.php?feature=AdminAddRates"><i class="fa fa-plus"></i> Add Work Rates</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-info card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-info">Work Rates</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="08%"></th>
                            <th width="08%">Year</th>
                            <th width="10%">Type</th>
                            <th width="09%">Regular</th>
                            <th width="09%">RD</th>
                            <th width="09%">SNW</th>
                            <th width="09%">SNW RD</th>
                            <th width="09%">RH</th>
                            <th width="09%">RH RD</th>
                            <th width="09%">DH</th>
                            <th width="09%">DH RD</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM rates ORDER BY RYear DESC, RateID";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                if ($row[2] == 'WRate') { $rtype = 'Work Rate'; 
                                } elseif ($row[2] == 'OT') { $rtype = 'OT Rate'; 
                                } elseif ($row[2] == 'ND') { $rtype = 'Night Differential'; 
                                } elseif ($row[2] == 'NDOT') { $rtype = 'Night Differential OT'; 
                                }
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Update Rates" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="admin.php?feature=AdminEditRates&RateID=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Rates" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="admin.php?feature=AdminDeleteRates&RateID=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td class="text-center"><?php echo $row[1] ?></td>
                                    <td><?php echo $rtype ?></td>
                                    <td class="text-right"><?php echo number_format($row[3], 2) ?></td>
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

function AdminAddRates()
{

}

function AdminEditRates()
{

}

function AdminDeleteRates()
{

}

function AdminHolidays()
{

    ?>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="admin.php?feature=AdminAddHoliday"><i class="fa fa-plus"></i> Add Holidays</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-info card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-info">Philippine Holidays</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="10%"></th>
                            <th width="20%">Type</th>
                            <th width="20%">Date</th>
                            <th width="50%">Holiday Name</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT hid, DATE_FORMAT(hdate, '%b %e, %Y'), htype, hname
                                    FROM holidays   
                                    WHERE YEAR(hdate) = YEAR(CURDATE())
                                    ORDER BY hdate";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                if ($row[2] == 1) { $type = 'Regular'; 
                                } elseif ($row[2] == 2) { $type = 'Special'; 
                                }
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Update Holiday" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="admin.php?feature=AdminEditHoliday&hid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Holiday" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="admin.php?feature=AdminDeleteHoliday&hid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td class="text-center"><?php echo $type ?></td>
                                    <td class="text-center"><?php echo $row[1] ?></td>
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

function AdminAddHoliday()
{

}

function AdminEditHoliday()
{

}

function AdminDeleteHoliday()
{

}

function AdminBenefits()
{

    ?>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="admin.php?feature=AdminAddBenefit"><i class="fa fa-plus"></i> Add Type of Benefit</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-info card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-info">Types of Benefits</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="10%"></th>
                            <th width="20%">Type</th>
                            <th width="70%">Name of Benefit</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT bid, btype, benefit FROM benefits ORDER BY btype";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                if ($row[1] == 1) { $type = 'Regular'; 
                                } elseif ($row[1] == 2) { $type = 'Deminimis'; 
                                }
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Update Benefit" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="admin.php?feature=AdminEditBenefit&bid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Benefit" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="admin.php?feature=AdminDeleteBenefit&bid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td><?php echo $type ?></td>
                                    <td><?php echo $row[2] ?></td>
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

function AdminAddBenefit()
{

}

function AdminEditBenefit()
{

}

function AdminDeleteBenefit()
{

}

function AdminLeaves()
{

    ?>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="admin.php?feature=AdminAddLeave"><i class="fa fa-plus"></i> Add Type of Leave</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-info card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-info">Types of Leaves</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="10%"></th>
                            <th width="90%">Type of Leave</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT lid, lname FROM leave_types";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Update Leave" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="admin.php?feature=AdminEditLeave&lid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Leave" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="admin.php?feature=AdminDeleteLeave&lid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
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

function AdminAddLeave()
{

}

function AdminEditLeave()
{

}

function AdminDeleteLeave()
{

}

function AdminWorkingDays()
{

    ?>
    <div class="col-md-6">
        <button class="btn btn-success btn-round">
            <a class="text-white" href="admin.php?feature=AdminAddWorkingDay"><i class="fa fa-plus"></i> Add Working Day</a>
        </button>
    </div>
    <br />
    <div class="col-md-12">
        <div class="card">
            <div class="card-header card-header-info card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                </div>
                <h3 class="card-title text-info">Number of Working Days</h3>
            </div>
            <div class="card-body">
                <div class="material-datatables">
                    <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                        <thead>
                            <th width="10%"></th>
                            <th width="10%">Year</th>
                            <th width="70%">Description</th>
                            <th width="10%">No of Days</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT wdid, wdyear, wddesc, wdays FROM working_days";
                            $res = query2($sql);
                            while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                    <td class="td-actions text-center">
                                        <button type="button" rel="tooltip" title="Update Leave" class="btn btn-warning btn-link">
                                            <a class="text-warning" href="admin.php?feature=AdminEditLeave&lid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                                        </button>
                                        <button type="button" rel="tooltip" title="Delete Leave" class="btn btn-danger btn-link">
                                            <a class="text-danger" href="admin.php?feature=AdminDeleteLeave&lid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                                        </button>
                                    </td>
                                    <td class="text-center"><?php echo $row[1] ?></td>
                                    <td><?php echo $row[2] ?></td>
                                    <td class="text-right"><?php echo number_format($row[3], 0) ?></td>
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

function AdminAddWorkingDay()
{

}

function AdminEditWorkingDay()
{

}

function AdminDeleteWorkingDay()
{

}

function AdminUsers()
{
    ?>
    <div class="col-md-12">
        <div class="card">
        <div class="card-header card-header-info card-header-icon">
            <div class="card-icon">
            <i class="material-icons">person</i>
            </div>
            <h3 class="card-title text-info">System Users</h3>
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
                            ORDER BY Active DESC, LastName, FirstName";
                    $res = query2($sql);

                    while ($row = fetch_array($res)) {
                        ?>
                        <tr>
                            <td class="td-actions text-center">
                                <?php
                                if ( $row[3] != 3) {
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

