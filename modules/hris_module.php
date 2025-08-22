<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include("../".$_SESSION['DirectoryName']."/db.php");
include("capstone-db.php");
include("fxns.php");

function BrowseEmployees() {

    if (isset($_GET['tab'])) {
      $tab = $_GET['tab'];
    } else {
      $tab = 1; 
    }

    if (isset($_GET['active'])) {
      $active = $_GET['active'];
    } else {
      $active = 1; 
    }

    ?>
    <div class="col-12">
      <select class="selectpicker" data-style="btn btn-info btn-round" title="Select Type" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
        <?php
        if ($tab == 1) {
          ?>
          <option value="hris.php?feature=BrowseEmployees&tab=1&active=<?php echo $active ?>" Selected>By Department & Position</option>
          <option value="hris.php?feature=BrowseEmployees&tab=2&active=<?php echo $active ?>">By Contract & Pay Period</option>
          <option value="hris.php?feature=BrowseEmployees&tab=3&active=<?php echo $active ?>">By Hired Date & Tenure</option>
          <?php
        } elseif ($tab == 2) {
          ?>
          <option value="hris.php?feature=BrowseEmployees&tab=1&active=<?php echo $active ?>">By Department & Position</option>
          <option value="hris.php?feature=BrowseEmployees&tab=2&active=<?php echo $active ?>" Selected>By Contract & Pay Period</option>
          <option value="hris.php?feature=BrowseEmployees&tab=3&active=<?php echo $active ?>">By Hired Date & Tenure</option>
          <?php
        } elseif ($tab == 3) {
          ?>
          <option value="hris.php?feature=BrowseEmployees&tab=1&active=<?php echo $active ?>">By Department & Position</option>
          <option value="hris.php?feature=BrowseEmployees&tab=2&active=<?php echo $active ?>">By Contract & Pay Period</option>
          <option value="hris.php?feature=BrowseEmployees&tab=3&active=<?php echo $active ?>" Selected>By Hired Date & Tenure</option>
          <?php
        }
        ?>
      </select>
      &nbsp; &nbsp; 
      <select class="selectpicker" data-style="btn btn-info btn-round" title="Select Type" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
        <?php
        if ($active == 1) {
          ?>
          <option value="hris.php?feature=BrowseEmployees&tab=<?php echo $tab ?>&active=1" Selected>Active</option>
          <option value="hris.php?feature=BrowseEmployees&tab=<?php echo $tab ?>&active=-1">Inactive</option>
          <option value="hris.php?feature=BrowseEmployees&tab=<?php echo $tab ?>&active=0">Both Active & Inactive</option>
          <?php
        } elseif ($active == -1) {
          ?>
          <option value="hris.php?feature=BrowseEmployees&tab=<?php echo $tab ?>&active=1">Active</option>
          <option value="hris.php?feature=BrowseEmployees&tab=<?php echo $tab ?>&active=-1" Selected>Inactive</option>
          <option value="hris.php?feature=BrowseEmployees&tab=<?php echo $tab ?>&active=0">Both Active & Inactive</option>
          <?php
        } elseif ($active == 0) {
          ?>
          <option value="hris.php?feature=BrowseEmployees&tab=<?php echo $tab ?>&active=1">Active</option>
          <option value="hris.php?feature=BrowseEmployees&tab=<?php echo $tab ?>&active=-1">Inactive</option>
          <option value="hris.php?feature=BrowseEmployees&tab=<?php echo $tab ?>&active=0" Selected>Both Active & Inactive</option>
          <?php
        }
        ?>
      </select>
      &nbsp; &nbsp; 
      <?php
      // get the total number of employees
      $sql = "SELECT EmployeeID FROM employees";
      $eres = query($sql); $enum = num_rows($eres); 
      free_result($eres); 
      
      // get the client id
      $sql = "SELECT ClientID FROM account";
      $cres = query($sql); $crow = fetch_array($cres); 
      $ClientID = $crow[0]; 
      free_result($cres); 

      // get the max number of employees allowed
      $sql = "SELECT MaxEmployees FROM clients WHERE ClientID = '$ClientID'";
      $ares = query2($sql); $arow = fetch_array($ares); $allowedEmployees = $arow[0];
      free_result($ares); 

      if ( $enum < $allowedEmployees ) {
        ?>
        <button class="btn btn-success btn-round">
            <a class="text-white" href="hris.php?feature=AddEmployee"><i class="fa fa-plus"></i> Add Employee</a>
        </button>
        <?php
      }
      ?>
    </div>
    <div class="col-md-12">
      <?php
      if (isset ($_GET['DeleteEmployee']) && $_GET['DeleteEmployee'] == 1) {
          $message = 'Employee deleted from the system.'; 
          success_message($message); 
      }
      ?>
      <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
        <div class="card-icon">
            <i class="material-icons">person</i>
        </div>
        <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Employees</h3>
        </div>
        <div class="card-body">
        <div class="material-datatables">
          <?php
          if ($tab == 1) {
            ?>
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
              <thead>
                <tr>
                  <th width="10%" class="disabled-sorting text-center">Action</th>
                  <th width="10%">Number</th>
                  <th width="20%">Name</th>
                  <th width="10%">Status</th>
                  <th width="32%">Department</th>
                  <th width="18%">Position</th>
                </tr>
              </thead>
              <tfoot>
                <tr>
                  <th class="text-center">Action</th>
                  <th>Number</th>
                  <th>Name</th>
                  <th>Status</th>
                  <th>Department</th>
                  <th>Position</th>
                </tr>
              </tfoot>
              <tbody>
                <?php
                if ( $_SESSION['UserLevel'] == 1 || $_SESSION['UserLevel'] == 2 ) { // 1 is super user / owner, 2 is admin
                  if ($active == 1) { $condition = 'WHERE e.EmployeeTypeID NOT IN (5, 7, 10) '; 
                  } elseif ($active == -1) { $condition = 'WHERE e.EmployeeTypeID IN (5, 7, 10) '; 
                  } elseif ($active == 0) { $condition = ' '; 
                  }
                  $sql = "SELECT e.EmployeeID, e.EmployeeCode, CONCAT(e.LastName,', ',e.FirstName,', ',e.MiddleName),
                            et.EmployeeTypeName, d.DepartmentName, p.PositionName 
                          FROM employees e 
                            LEFT JOIN departments d ON e.DepartmentID = d.DepartmentID
                            LEFT JOIN positions p ON e.PositionID = p.PositionID
                            LEFT JOIN employees_types et ON e.EmployeeTypeID = et.EmployeeTypeID ".$condition.
                          "ORDER BY e.LastName, e.FirstName";
                } else {
                  if ($active == 1) { $condition = 'WHERE e.EmployeeTypeID NOT IN (5, 7, 10) AND '; 
                  } elseif ($active == -1) { $condition = 'WHERE e.EmployeeTypeID IN (5, 7, 10) AND '; 
                  } elseif ($active == 0) { $condition = ' '; 
                  }
                  $sql = "SELECT e.EmployeeID, e.EmployeeCode, CONCAT(e.LastName,', ',e.FirstName,', ',e.MiddleName),
                            et.EmployeeTypeName, d.DepartmentName, p.PositionName 
                          FROM employees e 
                            LEFT JOIN departments d ON e.DepartmentID = d.DepartmentID
                            LEFT JOIN positions p ON e.PositionID = p.PositionID
                            LEFT JOIN employees_types et ON e.EmployeeTypeID = et.EmployeeTypeID ".$condition.
                          "ORDER BY e.LastName, e.FirstName";
                }
                $res = query($sql); 
                while ($row = fetch_array($res)) {
                  ?>
                  <tr>
                    <td class="td-actions text-center">
                      <button type="button" rel="tooltip" title="View Employee" class="btn btn-info btn-link">
                          <a class="text-info" href="hris.php?feature=ViewEmployee&EmployeeID=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                      </button>
                      <button type="button" rel="tooltip" title="Update Employee" class="btn btn-warning btn-link">
                          <a class="text-warning" href="hris.php?feature=EditEmployee&EmployeeID=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                      </button>
                      <?php
                      if ( $_SESSION['UserLevel'] == 1 || $_SESSION['UserLevel'] == 2 ) { // 1 is super user / owner, 2 is admin
                        ?>
                        <button type="button" rel="tooltip" title="Delete Employee" class="btn btn-danger btn-link">
                            <a class="text-danger" href="hris.php?feature=DeleteEmployee&EmployeeID=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                        </button>
                        <?php
                      }
                      ?>
                    </td>
                    <td><?php echo $row[1] ?></td>
                    <td><?php echo $row[2] ?></td>
                    <td><?php echo $row[3] ?></td>
                    <td><?php echo $row[4] ?></td>
                    <td><?php echo $row[5] ?></td>
                  </tr>
                  <?php
                }
                free_result($res); 
                ?>
              </tbody>
            </table>
            <?php
          } elseif ($tab == 2) {
            ?>
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
              <thead>
                <tr>
                  <th width="12%" class="disabled-sorting text-center">Action</th>
                  <th width="10%">Number</th>
                  <th width="20%">Name</th>
                  <th width="10%">Status</th>
                  <th width="12%">Pay Period</th>
                  <th width="18%">Time & Attendance</th>
                  <th width="18%">Salary Contract</th>
                </tr>
              </thead>
              <tfoot>
                <tr>
                  <th class="text-center">Action</th>
                  <th>Number</th>
                  <th>Name</th>
                  <th>Status</th>
                  <th>Pay Period</th>
                  <th>Time & Attendance</th>
                  <th>Salary Contract</th>
                </tr>
              </tfoot>
              <tbody>
                <?php
                if ( $_SESSION['UserLevel'] == 1 || $_SESSION['UserLevel'] == 2 ) { // 1 is super user / owner, 2 is admin
                  if ($active == 1) { $condition = 'WHERE e.EmployeeTypeID NOT IN (5, 7, 10) '; 
                  } elseif ($active == -1) { $condition = 'WHERE e.EmployeeTypeID IN (5, 7, 10) '; 
                  } elseif ($active == 0) { $condition = ' '; 
                  }
                  $sql = "SELECT e.EmployeeID, e.EmployeeCode, CONCAT(e.LastName,', ',e.FirstName,', ',e.MiddleName),
                            et.EmployeeTypeName, e.DailyRate, e.MonthlyRate, e.PayPeriod, e.TimeBased
                          FROM employees e LEFT JOIN employees_types et ON e.EmployeeTypeID = et.EmployeeTypeID ".$condition.
                          "ORDER BY e.LastName, e.FirstName";
                } else {
                  if ($active == 1) { $condition = 'WHERE e.EmployeeTypeID NOT IN (5, 7, 10) AND '; 
                  } elseif ($active == -1) { $condition = 'WHERE e.EmployeeTypeID IN (5, 7, 10) AND '; 
                  } elseif ($active == 0) { $condition = ' '; 
                  }
                  $sql = "SELECT e.EmployeeID, e.EmployeeCode, CONCAT(e.LastName,', ',e.FirstName,', ',e.MiddleName),
                            et.EmployeeTypeName, e.DailyRate, e.MonthlyRate, e.PayPeriod, e.TimeBased
                          FROM employees e LEFT JOIN employees_types et ON e.EmployeeTypeID = et.EmployeeTypeID ".$condition.
                          "ORDER BY e.LastName, e.FirstName";
                }
                $res = query($sql); 
                while ($row = fetch_array($res)) {
                  if ($row[4] != 0.00 && $row[5] == 0.00) {
                    $salary = number_format($row[4], 2).' / day';
                  } elseif ($row[4] == 0.00 && $row[5] != 0.00) {
                    $salary = number_format($row[5], 2).' / mo';
                  }
                  if ($row[6] == 1) { $payperiod = 'Monthly'; 
                  } elseif ($row[6] == 2) { $payperiod = 'Bi-Monthly'; 
                  } elseif ($row[6] == 3) { $payperiod = 'Weekly'; 
                  } elseif ($row[6] == 4) { $payperiod = 'Daily'; 
                  }
                  if ($row[7] == 1) $attendance = 'Time-based'; else $attendance = 'Output-based';
                  ?>
                  <tr>
                    <td class="td-actions text-center">
                      <button type="button" rel="tooltip" title="View Employee" class="btn btn-info btn-link">
                          <a class="text-info" href="hris.php?feature=ViewEmployee&EmployeeID=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                      </button>
                      <button type="button" rel="tooltip" title="Update Employee" class="btn btn-warning btn-link">
                          <a class="text-warning" href="hris.php?feature=EditEmployee&EmployeeID=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                      </button>
                      <?php
                      if ( $_SESSION['UserLevel'] == 1 || $_SESSION['UserLevel'] == 2 ) { // 1 is super user / owner, 2 is admin
                        ?>
                        <button type="button" rel="tooltip" title="Delete Employee" class="btn btn-danger btn-link">
                            <a class="text-danger" href="hris.php?feature=DeleteEmployee&EmployeeID=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                        </button>
                        <?php
                      }
                      ?>
                    </td>
                    <td><?php echo $row[1] ?></td>
                    <td><?php echo $row[2] ?></td>
                    <td><?php echo $row[3] ?></td>
                    <td class="text-center"><?php echo $payperiod ?></td>
                    <td class="text-center"><?php echo $attendance ?></td>
                    <td class="text-center"><?php echo $salary ?></td>
                  </tr>
                  <?php
                }
                free_result($res); 
                ?>
              </tbody>
            </table>
            <?php
          } elseif ($tab == 3) {
            ?>
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
              <thead>
                <tr>
                  <th width="12%" class="disabled-sorting text-center">Action</th>
                  <th width="10%">Number</th>
                  <th width="20%">Name</th>
                  <th width="10%">Status</th>
                  <th width="24%">Position</th>
                  <th width="12%">Hire Date</th>
                  <th width="12%">Tenure</th>
                </tr>
              </thead>
              <tfoot>
                <tr>
                  <th class="text-center">Action</th>
                  <th>Number</th>
                  <th>Name</th>
                  <th>Status</th>
                  <th>Position</th>
                  <th>Hire Date</th>
                  <th>Tenure</th>
                </tr>
              </tfoot>
              <tbody>
                <?php
                if ( $_SESSION['UserLevel'] == 1 || $_SESSION['UserLevel'] == 2 ) { // 1 is super user / owner, 2 is admin
                  if ($active == 1) { $condition = 'WHERE e.EmployeeTypeID NOT IN (5, 7, 10) '; 
                  } elseif ($active == -1) { $condition = 'WHERE e.EmployeeTypeID IN (5, 7, 10) '; 
                  } elseif ($active == 0) { $condition = ' '; 
                  }
                  $sql = "SELECT e.EmployeeID, e.EmployeeCode, CONCAT(e.LastName,', ',e.FirstName,', ',e.MiddleName),
                            et.EmployeeTypeName, p.PositionName, DATE_FORMAT(e.HireDate, '%b %e, %Y'), 
                            CONCAT(TIMESTAMPDIFF( YEAR, e.HireDate, NOW() ),' Yrs, ', 
                                TIMESTAMPDIFF( MONTH, e.HireDate, NOW() ) % 12,' Mos')
                          FROM employees e 
                            LEFT JOIN positions p ON e.PositionID = p.PositionID
                            LEFT JOIN employees_types et ON e.EmployeeTypeID = et.EmployeeTypeID ".$condition.
                          "ORDER BY e.LastName, e.FirstName";
                } else {
                  if ($active == 1) { $condition = 'WHERE e.EmployeeTypeID NOT IN (5, 7, 10) AND '; 
                  } elseif ($active == -1) { $condition = 'WHERE e.EmployeeTypeID IN (5, 7, 10) AND '; 
                  } elseif ($active == 0) { $condition = ' '; 
                  }
                  $sql = "SELECT e.EmployeeID, e.EmployeeCode, CONCAT(e.LastName,', ',e.FirstName,', ',e.MiddleName),
                            et.EmployeeTypeName, p.PositionName, DATE_FORMAT(e.HireDate, '%b %e, %Y'), 
                            CONCAT(TIMESTAMPDIFF( YEAR, e.HireDate, NOW() ),' Yrs, ', 
                                TIMESTAMPDIFF( MONTH, e.HireDate, NOW() ) % 12,' Mos')
                          FROM employees e 
                            LEFT JOIN positions p ON e.PositionID = p.PositionID
                            LEFT JOIN employees_types et ON e.EmployeeTypeID = et.EmployeeTypeID ".$condition.
                          "ORDER BY e.LastName, e.FirstName";
                }
                $res = query($sql); 
                while ($row = fetch_array($res)) {
                ?>
                <tr>
                  <td class="td-actions text-center">
                    <button type="button" rel="tooltip" title="View Employee" class="btn btn-info btn-link">
                        <a class="text-info" href="hris.php?feature=ViewEmployee&EmployeeID=<?php echo $row[0] ?>"><i class="material-icons">visibility</i></a>
                    </button>
                    <button type="button" rel="tooltip" title="Update Employee" class="btn btn-warning btn-link">
                        <a class="text-warning" href="hris.php?feature=EditEmployee&EmployeeID=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                    </button>
                    <?php
                      if ( $_SESSION['UserLevel'] == 1 || $_SESSION['UserLevel'] == 2 ) { // 1 is super user / owner, 2 is admin
                        ?>
                        <button type="button" rel="tooltip" title="Delete Employee" class="btn btn-danger btn-link">
                            <a class="text-danger" href="hris.php?feature=DeleteEmployee&EmployeeID=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                        </button>
                        <?php
                      }
                      ?>
                  </td>
                  <td><?php echo $row[1] ?></td>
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
            <?php
          }
          ?>
        </div>
      </div>
    </div>
    </div>
    <?php

}

function AddEmployee() {

  // get the total number of employees
  $sql = "SELECT EmployeeID FROM employees";
  $eres = query($sql); $enum = num_rows($eres); 
  free_result($eres); 
  
  // get the client id
  $sql = "SELECT ClientID FROM account";
  $cres = query($sql); $crow = fetch_array($cres); 
  $ClientID = $crow[0]; 
  free_result($cres); 

  // get the max number of employees allowed
  $sql = "SELECT MaxEmployees FROM clients WHERE ClientID = '$ClientID'";
  $ares = query2($sql); $arow = fetch_array($ares); $allowedEmployees = $arow[0];
  free_result($ares); 

  if ( $enum < $allowedEmployees ) {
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
            <h3 class="card-title text-success">Add New Employee</h3>
        </div>
        <div class="card-body ">

          <div class="row">
            <label class="col-sm-3 col-form-label">Department *</label>
            <div class="col-sm-9">
              <div class="form-group">
                <select class="custom-select" name="DepartmentID">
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
          </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Position *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <select class="custom-select" name="PositionID">
                    <option value="0">--- Select ---</option>
                    <?php
                    $sql = "SELECT PositionID, PositionName FROM positions ORDER BY PositionName";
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
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Employment Type *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <select class="custom-select" name="EmployeeTypeID" id="EmployeeTypeID">
                    <option value="0">--- Select ---</option>
                    <?php
                    $sql = "SELECT EmployeeTypeID, EmployeeTypeName FROM employees_types ORDER BY EmployeeTypeName";
                    $etres = query($sql); 
                    while ($etrow = fetch_array($etres)) {
                    if (isset ($_GET['EmployeeTypeID'])) {
                        if ($_GET['EmployeeTypeID'] == $etrow[0]) {
                        ?><option value="<?php echo $etrow[0] ?>" Selected><?php echo $etrow[1] ?></option><?php
                        } else {
                        ?><option value="<?php echo $etrow[0] ?>"><?php echo $etrow[1] ?></option><?php
                        }
                    } else {
                        ?><option value="<?php echo $etrow[0] ?>"><?php echo $etrow[1] ?></option><?php
                    }
                    }
                    free_result($etres); 
                    ?>
                </select>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Employee Number *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="text" name="EmployeeCode" id="EmployeeCode" required="true" <?php if (isset($_GET['EmployeeCode'])) { ?>value="<?php echo $_GET['EmployeeCode'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Hire Date *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="date" name="HireDate" id="HireDate" required="true" <?php if (isset($_GET['HireDate'])) { ?>value="<?php echo $_GET['HireDate'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Last Name *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="text" name="LastName" id="LastName" required="true" <?php if (isset($_GET['LastName'])) { ?>value="<?php echo $_GET['LastName'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">First Name *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="text" name="FirstName" id="FirstName" required="true" <?php if (isset($_GET['FirstName'])) { ?>value="<?php echo $_GET['FirstName'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Middle Name *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="text" name="MiddleName" id="MiddleName" required="true" <?php if (isset($_GET['MiddleName'])) { ?>value="<?php echo $_GET['MiddleName'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Extension Name</label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="text" name="ExtensionName" id="ExtensionName" <?php if (isset($_GET['ExtensionName'])) { ?>value="<?php echo $_GET['ExtensionName'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Work Hours *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <select class="custom-select" name="WorkSchedID" id="WorkSchedID">
                    <option value="0">--- Select ---</option>
                    <?php
                    $sql = "SELECT WorkSchedID, CONCAT(TIME_FORMAT(in1, '%h:%i %p'),' to ',TIME_FORMAT(out2, '%h:%i %p')) 
                            FROM work_hours";
                    $wres = query($sql); 
                    while ($wrow = fetch_array($wres)) {
                    if (isset ($_GET['WorkSchedID'])) {
                        if ($_GET['WorkSchedID'] == $wrow[0]) {
                        ?><option value="<?php echo $wrow[0] ?>" Selected><?php echo $wrow[1] ?></option><?php
                        } else {
                        ?><option value="<?php echo $wrow[0] ?>"><?php echo $wrow[1] ?></option><?php
                        }
                    } else {
                        ?><option value="<?php echo $wrow[0] ?>"><?php echo $wrow[1] ?></option><?php
                    }
                    }
                    free_result($wres); 
                    ?>
                </select>                    
                <button class="btn btn-success btn-round btn-sm" onClick="window.open('../<?php echo $_SESSION['DirectoryName'] ?>/quickadd.php?feature=AddWorkHours&QuickAdd=1', '', 'width=600, height=400, innerHeight=450, location=no, menubar=no, status=no, titlebar=no, scrollbars=no');">
                  <i class="material-icons">add</i> New Work Hours
                </button>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Salary *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="number" step="0.01" name="salary" id="salary" required="true" <?php if (isset($_GET['salary'])) { ?>value="<?php echo $_GET['salary'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Salary Contract *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php
                if (isset($_GET['contract'])) {
                    if ($_GET['contract'] == 1) {
                      ?>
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
                      <?php
                    } elseif ($_GET['contract'] == 2) {
                      ?>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="contract" value="1"> Monthly
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                          </label>
                      </div>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="contract" value="2" Checked> Per Day
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                          </label>
                      </div>
                      <?php
                    } else {
                      ?>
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
                      <?php
                    }
                } else {
                    ?>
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
                    <?php
                }
                ?>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Pay Period *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php
                if (isset($_GET['period'])) {
                    if($_GET['period'] == 1) {
                      ?>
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
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="period" value="3"> Weekly
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="period" value="4"> Daily
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <?php
                    } elseif ($_GET['period'] == 2) {
                      ?>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="1"> Monthly
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                          </label>
                      </div>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="2" Checked> Bi-Monthly
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                          </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="period" value="3"> Weekly
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="period" value="4"> Daily
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <?php
                    } elseif ($_GET['period'] == 3) {
                      ?>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="1"> Monthly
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
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="period" value="3" Checked> Weekly
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="period" value="4"> Daily
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <?php
                    } elseif ($_GET['period'] == 4) {
                      ?>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="1"> Monthly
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
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="period" value="3"> Weekly
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="period" value="4" Checked> Daily
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <?php
                    } else {
                      ?>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="1"> Monthly
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                          </label>
                      </div>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="2" Checked> Bi-Monthly
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                          </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="period" value="3"> Weekly
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="period" value="4"> Daily
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <?php
                    }

                } else {
                    ?>
                    <div class="form-check form-check-inline">
                      <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="1"> Monthly
                          <span class="form-check-sign">
                          <span class="check"></span>
                          </span>
                      </label>
                    </div>
                    <div class="form-check form-check-inline">
                      <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="2" Checked> Bi-Monthly
                          <span class="form-check-sign">
                          <span class="check"></span>
                          </span>
                      </label>
                    </div>
                    <div class="form-check form-check-inline">
                      <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="3"> Weekly
                          <span class="form-check-sign">
                          <span class="check"></span>
                          </span>
                      </label>
                    </div>
                    <div class="form-check form-check-inline">
                      <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="4"> Daily
                          <span class="form-check-sign">
                          <span class="check"></span>
                          </span>
                      </label>
                    </div>
                    <?php
                }
                ?>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Time & Attendance</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php 
                  if (isset($_GET['TimeBased'])) {
                    if ($_GET['TimeBased'] == 0) {
                      ?>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="TimeBased" value="1"> Time-Based
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                          </label>
                      </div>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="TimeBased" value="0" Checked> Output-Based
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                          </label>
                      </div>
                      <?php
                    } elseif ($_GET['TimeBased'] == 1) {
                      ?>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="TimeBased" value="1" Checked> Time-Based
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                          </label>
                      </div>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="TimeBased" value="0"> Output-Based
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                          </label>
                      </div>
                      <?php
                    } else {
                      ?>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="TimeBased" value="1" Checked> Time-Based
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                          </label>
                      </div>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="TimeBased" value="0"> Output-Based
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                          </label>
                      </div>
                      <?php
                    }
                } else {
                  ?>
                  <div class="form-check form-check-inline">
                    <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="TimeBased" value="1" Checked> Time-Based
                        <span class="form-check-sign">
                        <span class="check"></span>
                        </span>
                    </label>
                  </div>
                  <div class="form-check form-check-inline">
                    <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="TimeBased" value="0"> Output-Based
                        <span class="form-check-sign">
                        <span class="check"></span>
                        </span>
                    </label>
                  </div>
                  <?php
                }
                ?>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Pay Period *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php
                if (isset($_GET['wdtype'])) {
                    if($_GET['wdtype'] == 1) {
                      ?>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="1" Checked> [ 261 ] <i>No work, no pay on weekends and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="2"> [ 313 ] <i>No work, no pay on Sundays and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="3"> [ 365 ] <i>No work but paid on rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="4"> [ 392.5 ] <i>Work everyday including Sundays, rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <?php
                    } elseif ($_GET['wdtype'] == 2) {
                      ?>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="1"> [ 261 ] <i>No work, no pay on weekends and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="2" Checked> [ 313 ] <i>No work, no pay on Sundays and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="3"> [ 365 ] <i>No work but paid on rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="4"> [ 392.5 ] <i>Work everyday including Sundays, rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <?php
                    } elseif ($_GET['wdtype'] == 3) {
                      ?>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="1"> [ 261 ] <i>No work, no pay on weekends and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="2"> [ 313 ] <i>No work, no pay on Sundays and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="3" Checked> [ 365 ] <i>No work but paid on rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="4"> [ 392.5 ] <i>Work everyday including Sundays, rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <?php
                    } elseif ($_GET['wdtype'] == 4) {
                      ?>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="1"> [ 261 ] <i>No work, no pay on weekends and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="2"> [ 313 ] <i>No work, no pay on Sundays and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="3"> [ 365 ] <i>No work but paid on rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="4" Checked> [ 392.5 ] <i>Work everyday including Sundays, rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <?php
                    } else {
                      ?>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="1"> [ 261 ] <i>No work, no pay on weekends and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="2"> [ 313 ] <i>No work, no pay on Sundays and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="3"> [ 365 ] <i>No work but paid on rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="4"> [ 392.5 ] <i>Work everyday including Sundays, rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <?php
                    }

                } else {
                    ?>
                    <div class="form-check form-check-inline">
                      <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="wdtype" value="1"> [ 261 ] <i>No work, no pay on weekends and rest days</i>
                          <span class="form-check-sign">
                          <span class="check"></span>
                          </span>
                      </label>
                    </div>
                    <div class="form-check form-check-inline">
                      <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="wdtype" value="2"> [ 313 ] <i>No work, no pay on Sundays and rest days</i>
                          <span class="form-check-sign">
                          <span class="check"></span>
                          </span>
                      </label>
                    </div>
                    <div class="form-check form-check-inline">
                      <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="wdtype" value="3"> [ 365 ] <i>No work but paid on rest days and holidays</i>
                          <span class="form-check-sign">
                          <span class="check"></span>
                          </span>
                      </label>
                    </div>
                    <div class="form-check form-check-inline">
                      <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="wdtype" value="4"> [ 392.5 ] <i>Work everyday including Sundays, rest days and holidays</i>
                          <span class="form-check-sign">
                          <span class="check"></span>
                          </span>
                      </label>
                    </div>
                    <?php
                }
                ?>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Withhold SSS?</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php 
                if (isset($_GET['sss_prem'])) {
                    if ($_GET['sss_prem'] == 0) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="sss_prem" value="0" Checked> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="sss_prem" value="1"> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } elseif ($_GET['sss_prem'] == 1) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="sss_prem" value="0"> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="sss_prem" value="1" Checked> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } else {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="sss_prem" value="0" Checked> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="sss_prem" value="1"> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    }
                } else {
                    ?>
                    <div class="form-check form-check-inline">
                    <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="sss_prem" value="0" Checked> No
                        <span class="form-check-sign">
                        <span class="check"></span>
                        </span>
                    </label>
                    </div>
                    <div class="form-check form-check-inline">
                    <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="sss_prem" value="1"> Yes
                        <span class="form-check-sign">
                        <span class="check"></span>
                        </span>
                    </label>
                    </div>
                    <?php
                }
                ?>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Withhold PagIbig?</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php
                if (isset($_GET['hdmf_prem'])) {
                    if ($_GET['hdmf_prem'] == 0) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="hdmf_prem" value="0" Checked> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="hdmf_prem" value="1"> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } elseif ($_GET['hdmf_prem'] == 1) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="hdmf_prem" value="0"> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="hdmf_prem" value="1" Checked> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } else {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="hdmf_prem" value="0" Checked> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="hdmf_prem" value="1"> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    }
                } else {
                    ?>
                    <div class="form-check form-check-inline">
                    <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="hdmf_prem" value="0" Checked> No
                        <span class="form-check-sign">
                        <span class="check"></span>
                        </span>
                    </label>
                    </div>
                    <div class="form-check form-check-inline">
                    <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="hdmf_prem" value="1"> Yes
                        <span class="form-check-sign">
                        <span class="check"></span>
                        </span>
                    </label>
                    </div>
                    <?php
                }
                ?>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Withhold PhilHealth?</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php
                if (isset($_GET['phic_prem'])) {
                    if ($_GET['phic_prem'] == 0) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="phic_prem" value="0" Checked> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="phic_prem" value="1"> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } elseif ($_GET['phic_prem'] == 1) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="phic_prem" value="0"> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="phic_prem" value="1" Checked> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } else {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="phic_prem" value="0" Checked> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="phic_prem" value="1"> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    }
                } else {
                    ?>
                    <div class="form-check form-check-inline">
                    <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="phic_prem" value="0" Checked> No
                        <span class="form-check-sign">
                        <span class="check"></span>
                        </span>
                    </label>
                    </div>
                    <div class="form-check form-check-inline">
                    <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="phic_prem" value="1"> Yes
                        <span class="form-check-sign">
                        <span class="check"></span>
                        </span>
                    </label>
                    </div>
                    <?php
                }
                ?>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Withhold BIR Tax?</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php
                if (isset($_GET['BIRTax'])) {
                    if ($_GET['BIRTax'] == 0) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="BIRTax" value="0" Checked> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="BIRTax" value="1"> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } elseif ($_GET['BIRTax'] == 1) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="BIRTax" value="0"> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="BIRTax" value="1" Checked> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } else {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="BIRTax" value="0" Checked> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="BIRTax" value="1"> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    }
                } else {
                    ?>
                    <div class="form-check form-check-inline">
                    <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="BIRTax" value="0" Checked> No
                        <span class="form-check-sign">
                        <span class="check"></span>
                        </span>
                    </label>
                    </div>
                    <div class="form-check form-check-inline">
                    <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="BIRTax" value="1"> Yes
                        <span class="form-check-sign">
                        <span class="check"></span>
                        </span>
                    </label>
                    </div>
                    <?php
                }
                ?>
                </div>
              </div>
            </div>
            <div class="row">
                <label class="col-sm-3 col-form-label">Employee Picture<br />(2MB max size)</label>
                <div class="col-sm-9">
                  <input type="file" name="myfile" enctype="multipart/form-data">
                </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
              <input type="hidden" name="SubmitAddEmployee" value="1">
              <button type="submit" class="btn btn-success">Add Employee</button>
            </div>
          </div>
        </div>
      </form>
    </div>
    <?php
  }
    
}

function EditEmployee($EmployeeID) {

  $sql = "SELECT PositionID, EmployeeTypeID, EmployeeCode, LastName, FirstName, 
              MiddleName, ExtensionName, DailyRate, MonthlyRate, PayPeriod, SSSPremium, HDMFPremium, 
              PHICPremium, WorkSchedID, DepartmentID, OJTDate, HireDate, TimeBased, BIRTax, wdtype
          FROM employees 
          WHERE EmployeeID = '$EmployeeID'";
  $res = query($sql); 
  $row = fetch_array($res); 
  
  $PositionID = $row[0]; $EmployeeTypeID = $row[1]; $EmployeeCode = $row[2]; $LastName = $row[3]; 
  $FirstName = $row[4]; $MiddleName = $row[5]; $ExtensionName = $row[6]; $DailyRate = $row[7]; $MonthlyRate = $row[8]; 
  $PayPeriod = $row[9]; $SSSPremium = $row[10]; $HDMFPremium = $row[11]; $PHICPremium = $row[12]; $WorkSchedID = $row[13]; 
  $DepartmentID = $row[14]; $OJTDate = $row[15]; $HireDate = $row[16]; $TimeBased = $row[17]; $BIRTax = $row[18]; $wdtype = $row[19]; 
  
  if ($DailyRate > 0.00 && $MonthlyRate == 0.00) { 
    $contract = 2; 
    $salary = $DailyRate; 
  } elseif ($DailyRate == 0.00 && $MonthlyRate > 0.00) { 
    $contract = 1; 
    $salary = $MonthlyRate; 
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
        <div class="card-header card-header-warning card-header-icon">
          <div class="card-icon">
            <i class="material-icons">person</i>
          </div>
          <h3 class="card-title text-warning">Update Employee</h3>
        </div>
        <div class="card-body ">
          <div class="row">
            <label class="col-sm-3 col-form-label">Department *</label>
            <div class="col-sm-9">
              <div class="form-group">
                <select class="custom-select" name="DepartmentID" id="DepartmentID">
                  <option value="0">--- Select ---</option>
                  <?php
                  $sql = "SELECT DepartmentID, DepartmentName FROM departments ORDER BY DepartmentName";
                  $dres = query($sql); 
                  while ($drow = fetch_array($dres)) {
                  if ($DepartmentID == $drow[0]) {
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
            <label class="col-sm-3 col-form-label">Position *</label>
            <div class="col-sm-9">
              <div class="form-group">
                <select class="custom-select" name="PositionID">
                  <option value="0">--- Select ---</option>
                  <?php
                  $sql = "SELECT PositionID, PositionName FROM positions ORDER BY PositionName";
                  $pres = query($sql); 
                  while ($prow = fetch_array($pres)) {
                  if ($PositionID == $prow[0]) {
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
          </div>
          <div class="row">
            <label class="col-sm-3 col-form-label">Employment Type *</label>
              <div class="col-sm-9">
                <div class="form-group">
                  <select class="custom-select" name="EmployeeTypeID" id="EmployeeTypeID">
                    <option value="0">--- Select ---</option>
                    <?php
                    $sql = "SELECT EmployeeTypeID, EmployeeTypeName FROM employees_types ORDER BY EmployeeTypeName";
                    $etres = query($sql); 
                    while ($etrow = fetch_array($etres)) {
                    if ($EmployeeTypeID == $etrow[0]) {
                        ?><option value="<?php echo $etrow[0] ?>" Selected><?php echo $etrow[1] ?></option><?php
                    } else {
                        ?><option value="<?php echo $etrow[0] ?>"><?php echo $etrow[1] ?></option><?php
                    }
                    }
                    free_result($etres); 
                    ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Employee Number *</label>
              <div class="col-sm-9">
                <div class="form-group">
                  <input class="form-control" type="text" name="EmployeeCode" id="EmployeeCode" required="true" value="<?php echo $EmployeeCode ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">OJT Date</label>
                <div class="col-sm-9">
                  <div class="form-group">
                    <input class="form-control" type="date" name="OJTDate" id="OJTDate" value="<?php echo $OJTDate ?>" />
                  </div>
                </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Hire Date *</label>
              <div class="col-sm-9">
                <div class="form-group">
                  <input class="form-control" type="date" name="HireDate" id="HireDate" required="true" value="<?php echo $HireDate ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Last Name *</label>
              <div class="col-sm-9">
                <div class="form-group">
                  <input class="form-control" type="text" name="LastName" id="LastName" required="true" value="<?php echo $LastName ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">First Name *</label>
              <div class="col-sm-9">
                <div class="form-group">
                  <input class="form-control" type="text" name="FirstName" id="FirstName" required="true" value="<?php echo $FirstName ?>" />
                </div>
              </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Middle Name *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="text" name="MiddleName" id="MiddleName" required="true" value="<?php echo $MiddleName ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Extension Name</label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="text" name="ExtensionName" id="ExtensionName" value="<?php echo $ExtensionName ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Work Hours *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <select class="custom-select" name="WorkSchedID" id="WorkSchedID">
                    <option value="0">--- Select ---</option>
                    <?php
                    $sql = "SELECT WorkSchedID, CONCAT(TIME_FORMAT(in1, '%h:%i %p'),' to ',TIME_FORMAT(out2, '%h:%i %p')) 
                            FROM work_hours";
                    $wres = query($sql); 
                    while ($wrow = fetch_array($wres)) {
                        if ($WorkSchedID == $wrow[0]) {
                        ?><option value="<?php echo $wrow[0] ?>" Selected><?php echo $wrow[1] ?></option><?php
                        } else {
                        ?><option value="<?php echo $wrow[0] ?>"><?php echo $wrow[1] ?></option><?php
                        }
                    }
                    free_result($wres); 
                    ?>
                </select>                    
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Salary *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="number" step="0.01" name="salary" id="salary" required="true" value="<?php echo $salary ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Salary Contract *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php
                    if ($contract == 1) {
                    ?>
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
                    <?php
                    } elseif ($contract == 2) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="contract" value="1"> Monthly
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="contract" value="2" Checked> Per Day
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } else {
                    ?>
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
                    <?php
                    }
                ?>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Pay Period *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php
                    if($PayPeriod == 1) {
                      ?>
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
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="3"> Weekly
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="4"> Daily
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                        </label>
                      </div>
                      <?php
                      } elseif ($PayPeriod == 2) {
                        ?>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="1"> Monthly
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                          </label>
                      </div>
                      <div class="form-check form-check-inline">
                          <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="2" Checked> Bi-Monthly
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                          </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="3"> Weekly
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="4"> Daily
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                        </label>
                      </div>
                    <?php
                    } elseif ($PayPeriod == 3) {
                      ?>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="1"> Monthly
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
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="3" Checked> Weekly
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="4"> Daily
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                        </label>
                      </div>
                      <?php
                    } elseif ($PayPeriod == 4) {
                      ?>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="1"> Monthly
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
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="3"> Weekly
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="4" Checked> Daily
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                        </label>
                      </div>
                      <?php
                    } else {
                      ?>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="1"> Monthly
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
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="3"> Weekly
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                          <input class="form-check-input" type="radio" name="period" value="4"> Daily
                          <span class="form-check-sign">
                              <span class="check"></span>
                          </span>
                        </label>
                      </div>
                      <?php
                    }
                ?>
                </div>
            </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Time & Attendance</label>
              <div class="col-sm-9">
                <div class="form-group">
                <?php 
                if ($TimeBased == 0) {
                  ?>
                  <div class="form-check form-check-inline">
                      <label class="form-check-label">
                      <input class="form-check-input" type="radio" name="TimeBased" value="1"> Time-Based
                      <span class="form-check-sign">
                          <span class="check"></span>
                      </span>
                      </label>
                  </div>
                  <div class="form-check form-check-inline">
                      <label class="form-check-label">
                      <input class="form-check-input" type="radio" name="TimeBased" value="0" Checked> Output-Based
                      <span class="form-check-sign">
                          <span class="check"></span>
                      </span>
                      </label>
                  </div>
                  <?php
                } elseif ($TimeBased == 1) {
                  ?>
                  <div class="form-check form-check-inline">
                      <label class="form-check-label">
                      <input class="form-check-input" type="radio" name="TimeBased" value="1" Checked> Time-Based
                      <span class="form-check-sign">
                          <span class="check"></span>
                      </span>
                      </label>
                  </div>
                  <div class="form-check form-check-inline">
                      <label class="form-check-label">
                      <input class="form-check-input" type="radio" name="TimeBased" value="0"> Output-Based
                      <span class="form-check-sign">
                          <span class="check"></span>
                      </span>
                      </label>
                  </div>
                  <?php
                } else {
                  ?>
                  <div class="form-check form-check-inline">
                      <label class="form-check-label">
                      <input class="form-check-input" type="radio" name="TimeBased" value="1" Checked> Time-Based
                      <span class="form-check-sign">
                          <span class="check"></span>
                      </span>
                      </label>
                  </div>
                  <div class="form-check form-check-inline">
                      <label class="form-check-label">
                      <input class="form-check-input" type="radio" name="TimeBased" value="0"> Output-Based
                      <span class="form-check-sign">
                          <span class="check"></span>
                      </span>
                      </label>
                  </div>
                  <?php
                }
                ?>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Working Days in a Year *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php
                    if($wdtype == 1) {
                      ?>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="1" Checked> [ 261 ] <i>No work, no pay on weekends and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="2"> [ 313 ] <i>No work, no pay on Sundays and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="3"> [ 365 ] <i>No work but paid on rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="4"> [ 392.5 ] <i>Work everyday including Sundays, rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <?php
                      } elseif ($wdtype == 2) {
                        ?>
                        <div class="form-check form-check-inline">
                          <label class="form-check-label">
                              <input class="form-check-input" type="radio" name="wdtype" value="1"> [ 261 ] <i>No work, no pay on weekends and rest days</i>
                              <span class="form-check-sign">
                              <span class="check"></span>
                              </span>
                          </label>
                        </div>
                        <div class="form-check form-check-inline">
                          <label class="form-check-label">
                              <input class="form-check-input" type="radio" name="wdtype" value="2" Checked> [ 313 ] <i>No work, no pay on Sundays and rest days</i>
                              <span class="form-check-sign">
                              <span class="check"></span>
                              </span>
                          </label>
                        </div>
                        <div class="form-check form-check-inline">
                          <label class="form-check-label">
                              <input class="form-check-input" type="radio" name="wdtype" value="3"> [ 365 ] <i>No work but paid on rest days and holidays</i>
                              <span class="form-check-sign">
                              <span class="check"></span>
                              </span>
                          </label>
                        </div>
                        <div class="form-check form-check-inline">
                          <label class="form-check-label">
                              <input class="form-check-input" type="radio" name="wdtype" value="4"> [ 392.5 ] <i>Work everyday including Sundays, rest days and holidays</i>
                              <span class="form-check-sign">
                              <span class="check"></span>
                              </span>
                          </label>
                        </div>
                      <?php
                    } elseif ($wdtype == 3) {
                      ?>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="1"> [ 261 ] <i>No work, no pay on weekends and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="2"> [ 313 ] <i>No work, no pay on Sundays and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="3" Checked> [ 365 ] <i>No work but paid on rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="4"> [ 392.5 ] <i>Work everyday including Sundays, rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <?php
                    } elseif ($wdtype == 4) {
                      ?>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="1"> [ 261 ] <i>No work, no pay on weekends and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="2"> [ 313 ] <i>No work, no pay on Sundays and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="3"> [ 365 ] <i>No work but paid on rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="4" Checked> [ 392.5 ] <i>Work everyday including Sundays, rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <?php
                    } else {
                      ?>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="1"> [ 261 ] <i>No work, no pay on weekends and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="2"> [ 313 ] <i>No work, no pay on Sundays and rest days</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="3"> [ 365 ] <i>No work but paid on rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="wdtype" value="4"> [ 392.5 ] <i>Work everyday including Sundays, rest days and holidays</i>
                            <span class="form-check-sign">
                            <span class="check"></span>
                            </span>
                        </label>
                      </div>
                      <?php
                    }
                ?>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Withhold SSS?</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php 
                    if ($SSSPremium == 0) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="sss_prem" value="0" Checked> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="sss_prem" value="1"> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } elseif ($SSSPremium == 1) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="sss_prem" value="0"> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="sss_prem" value="1" Checked> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } else {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="sss_prem" value="0" Checked> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="sss_prem" value="1"> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    }
                ?>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Withhold PagIbig?</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php
                    if ($HDMFPremium == 0) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="hdmf_prem" value="0" Checked> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="hdmf_prem" value="1"> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } elseif ($HDMFPremium == 1) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="hdmf_prem" value="0"> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="hdmf_prem" value="1" Checked> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } else {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="hdmf_prem" value="0" Checked> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="hdmf_prem" value="1"> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    }
                ?>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Withhold PhilHealth?</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php
                    if ($PHICPremium == 0) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="phic_prem" value="0" Checked> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="phic_prem" value="1"> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } elseif ($PHICPremium == 1) {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="phic_prem" value="0"> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="phic_prem" value="1" Checked> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    } else {
                    ?>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="phic_prem" value="0" Checked> No
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="phic_prem" value="1"> Yes
                        <span class="form-check-sign">
                            <span class="check"></span>
                        </span>
                        </label>
                    </div>
                    <?php
                    }
                ?>
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Withhold BIR Tax?</label>
            <div class="col-sm-9">
                <div class="form-group">
                <?php
                if ($BIRTax == 0) {
                  ?>
                  <div class="form-check form-check-inline">
                      <label class="form-check-label">
                      <input class="form-check-input" type="radio" name="BIRTax" value="0" Checked> No
                      <span class="form-check-sign">
                          <span class="check"></span>
                      </span>
                      </label>
                  </div>
                  <div class="form-check form-check-inline">
                      <label class="form-check-label">
                      <input class="form-check-input" type="radio" name="BIRTax" value="1"> Yes
                      <span class="form-check-sign">
                          <span class="check"></span>
                      </span>
                      </label>
                  </div>
                  <?php
                } elseif ($BIRTax == 1) {
                  ?>
                  <div class="form-check form-check-inline">
                      <label class="form-check-label">
                      <input class="form-check-input" type="radio" name="BIRTax" value="0"> No
                      <span class="form-check-sign">
                          <span class="check"></span>
                      </span>
                      </label>
                  </div>
                  <div class="form-check form-check-inline">
                      <label class="form-check-label">
                      <input class="form-check-input" type="radio" name="BIRTax" value="1" Checked> Yes
                      <span class="form-check-sign">
                          <span class="check"></span>
                      </span>
                      </label>
                  </div>
                  <?php
                } else {
                  ?>
                  <div class="form-check form-check-inline">
                      <label class="form-check-label">
                      <input class="form-check-input" type="radio" name="BIRTax" value="0" Checked> No
                      <span class="form-check-sign">
                          <span class="check"></span>
                      </span>
                      </label>
                  </div>
                  <div class="form-check form-check-inline">
                      <label class="form-check-label">
                      <input class="form-check-input" type="radio" name="BIRTax" value="1"> Yes
                      <span class="form-check-sign">
                          <span class="check"></span>
                      </span>
                      </label>
                  </div>
                  <?php
                }
                ?>
                </div>
            </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
            <input type="hidden" name="SubmitEditEmployee" value="1">
            <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
            <button type="submit" class="btn btn-warning">Update Employee</button>
            </div>


        </div>
        </div>
    </form>
    </div>
    <?php
      
}

function DeleteEmployee($EmployeeID) {

  // get information of employee
  $sql = "SELECT e.EmployeeCode, CONCAT(e.LastName,', ',e.FirstName),
            et.EmployeeTypeName, d.DepartmentName, p.PositionName, 
            e.PayPeriod, e.DailyRate, e.MonthlyRate, e.TimeBased, wh.NumHrs, e.wdtype 
          FROM employees e 
            LEFT JOIN departments d ON e.DepartmentID = d.DepartmentID 
            LEFT JOIN positions p ON e.PositionID = p.PositionID
            LEFT JOIN employees_types et ON e.EmployeeTypeID = et.EmployeeTypeID
            LEFT JOIN work_hours wh ON e.WorkSchedID = wh.WorkSchedID 
          WHERE e.EmployeeID = '$EmployeeID'";
  $res = query($sql); 
  $row = fetch_array($res); 
  free_result($res); 

  $daily_rate = $row[6]; 
  $monthly_rate = $row[7]; 
  $TimeBased = $row[8]; 
  $NumHrs = $row[9]; 
  $wdtype = $row[10]; 

  // get the number of working days for this employee
  $sql = "SELECT wdays FROM working_days WHERE wdtype = '$wdtype' AND wdyear = YEAR(CURDATE())";
  $wd_res = query2($sql); $wd_row =fetch_array($wd_res); 
  $wdays = $wd_row[0]; 
  free_result($wd_res); 

  if ($TimeBased == 1) { // time-based

    if ($daily_rate == 0.00 && $monthly_rate > 0.00) { 

      $salary = 'P'.number_format($monthly_rate, 2).' / month<br />P'.number_format((($monthly_rate * 12) / $wdays), 2).' / day<br />P'.number_format(((($monthly_rate * 12) / $wdays) / $NumHrs), 3).' / hour'; 

    } elseif ($daily_rate > 0.00 && $monthly_rate == 0.00) {

      $salary = 'P'.number_format($daily_rate, 2).' / day<br />P'.number_format(($daily_rate / $NumHrs), 3).' / hour'; 

    } elseif ($daily_rate == 0.00 && $monthly_rate == 0.00) {

      $salary = 0.00.' / month';

    }

  } else { // output-based 

    if ($daily_rate == 0.00 && $monthly_rate > 0.00) { 
      $salary = 'P'.number_format($monthly_rate, 2).' / month'; 
    } elseif ($daily_rate > 0.00 && $monthly_rate == 0.00) {
      $salary = 'P'.number_format($daily_rate, 2).' / day'; 
    } elseif ($daily_rate == 0.00 && $monthly_rate == 0.00) {
      $salary = 0.00.' / month';
    }

  }

  if ($row[5] == 1) { $pay_period = 'Monthly';
  } elseif ($row[5] == 2) { $pay_period = 'Bi-Monthly';
  } elseif ($row[5] == 3) { $pay_period = 'Weekly';
  } elseif ($row[5] == 4) { $pay_period = 'Daily';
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
        <div class="card-header card-header-danger card-header-icon">
          <div class="card-icon">
            <i class="material-icons">info</i>
          </div>
          <h3 class="card-title text-danger">Delete Employee</h3>
        </div>
        <div class="card-body ">

          <div class="material-datatables">
            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
              <tbody>
                <tr>
                  <td width="30%">Employee #</td>
                  <td width="70%"><b><?php echo $row[0] ?></b></td>
                </tr>
                <tr>
                  <td>Employee Name</td>
                  <td><b><?php echo $row[1] ?></b></td>
                </tr>
                <tr>
                  <td>Status</td>
                  <td><b><?php echo $row[2] ?></b></td>
                </tr>
                <tr>
                  <td>Department</td>
                  <td><b><?php echo $row[3] ?></b></td>
                </tr>
                <tr>
                  <td>Position</td>
                  <td><b><?php echo $row[4] ?></b></td>
                </tr>
                <tr>
                  <td>Pay Period</td>
                  <td><b><?php echo $pay_period ?></b></td>
                </tr>
                <tr>
                  <td>Salary</td>
                  <td><b><?php echo $salary ?></b></td>
                </tr>
                <tr>
                  <td>Time & Attendance</td>
                  <td><b><?php echo $TimeBased == 1 ? 'Time-based' : 'Output-based' ?></b></td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="card-footer ml-auto mr-auto">
              <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
              <input type="hidden" name="SubmitDeleteEmployee" value="1">
              <button type="submit" class="btn btn-danger">Delete Employee</button>
          </div>

        </div>
      </div>
    </form>
  </div>
  <?php
  
}

function ViewEmployee($EmployeeID) {

  if (isset($_GET['tab'])) {
      $tab = $_GET['tab']; 
  } else $tab = 1; 

  ?>
  <div class="row">
    <div class="col-12">
      <?php
      if (isset ($_GET['AddEmployee']) && $_GET['AddEmployee'] == 1) {
        $message = 'Employee added into the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['EditEmployee']) && $_GET['EditEmployee'] == 1) {
        $message = 'Employee updated in the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['AddEmployeePhoto']) && $_GET['AddEmployeePhoto'] == 1) {
        $message = 'Employee-photo added into the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['DeleteEmployeePhoto']) && $_GET['DeleteEmployeePhoto'] == 1) {
        $message = 'Employee-photo deleted from the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['AddEmployeePDS']) && $_GET['AddEmployeePDS'] == 1) {
        $message = 'Employee-information added into the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['EditEmployeePDS']) && $_GET['EditEmployeePDS'] == 1) {
        $message = 'Employee-information updated in the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['AddFamilyBackground']) && $_GET['AddFamilyBackground'] == 1) {
        $message = 'Employee-Family background added into the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['EditFamilyBackground']) && $_GET['EditFamilyBackground'] == 1) {
        $message = 'Employee-Family background updated in the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['AddEducation']) && $_GET['AddEducation'] == 1) {
        $message = 'Employee-education added into the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['EditEducation']) && $_GET['EditEducation'] == 1) {
        $message = 'Employee-education updated in the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['DeleteEducation']) && $_GET['DeleteEducation'] == 1) {
        $message = 'Employee-education deleted from the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['AddDependent']) && $_GET['AddDependent'] == 1) {
        $message = 'Employee-dependent added into the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['EditDependent']) && $_GET['EditDependent'] == 1) {
        $message = 'Employee-dependent updated in the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['DeleteDependent']) && $_GET['DeleteDependent'] == 1) {
        $message = 'Employee-dependent deleted from the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['AddEmergencyContact']) && $_GET['AddEmergencyContact'] == 1) {
        $message = 'Employee-emergency contact person added into the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['EditEmergencyContact']) && $_GET['EditEmergencyContact'] == 1) {
        $message = 'Employee-emergency contact person updated in the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['AddWorkExperience']) && $_GET['AddWorkExperience'] == 1) {
        $message = 'Employee-work experience added into the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['EditWorkExperience']) && $_GET['EditWorkExperience'] == 1) {
        $message = 'Employee-work experience updated in the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['DeleteWorkExperience']) && $_GET['DeleteWorkExperience'] == 1) {
        $message = 'Employee-work experience deleted from the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['AddTraining']) && $_GET['AddTraining'] == 1) {
        $message = 'Employee-training added into the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['EditTraining']) && $_GET['EditTraining'] == 1) {
        $message = 'Employee-training updated in the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['DeleteTraining']) && $_GET['DeleteTraining'] == 1) {
        $message = 'Employee-training deleted from the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['AddBank']) && $_GET['AddBank'] == 1) {
        $message = 'Employee-bank details added into the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['EditBank']) && $_GET['EditBank'] == 1) {
        $message = 'Employee-bank details updated in the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['AddRestDay']) && $_GET['AddRestDay'] == 1) {
        $message = 'Employee-rest days added into the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['DeleteRestDay']) && $_GET['DeleteRestDay'] == 1) {
        $message = 'Employee-rest days deleted from the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['Delete201Attachment']) && $_GET['Delete201Attachment'] == 1) {
        $message = '201 Attachment deleted from the system.'; 
        success_message($message); 
      }
      ?>
    </div>
    <div class="col-md-12 ml-auto mr-auto">
      <div class="page-categories">
        <ul class="nav nav-pills nav-pills-<?php echo $_SESSION['tbl_header'] ?> nav-pills-icons justify-content-center" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#link1" role="tablist">
                <i class="material-icons">person</i> Employment
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link2" role="tablist">
                <i class="material-icons">info</i> Basic Info
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link3" role="tablist">
            <i class="material-icons">work</i> Experience
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link4" role="tablist">
                <i class="material-icons">attach_money</i> Payroll
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link5" role="tablist">
                <i class="material-icons">calendar_today</i> Time Keeping
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link6" role="tablist">
                <i class="material-icons">desktop_mac</i> Issued Assets
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link7" role="tablist">
                <i class="material-icons">attach_file</i> Attachments
            </a>
          </li>
        </ul>
        <div class="tab-content tab-space tab-subcategories">
          <div class="tab-pane active" id="link1">
            <?php
            show_employment($EmployeeID);
            ?>
          </div>
          <div class="tab-pane" id="link2">
            <?php
            show_info($EmployeeID);
            ?>
          </div>
          <div class="tab-pane" id="link3">
            <?php
            show_experience($EmployeeID);
            ?>
          </div>
          <div class="tab-pane" id="link4">
            <?php
            show_payroll($EmployeeID);
            ?>
          </div>
          <div class="tab-pane" id="link5">
            <?php
            show_timekeeping($EmployeeID);
            ?>
          </div>
          <div class="tab-pane" id="link6">
            <?php
            show_assets($EmployeeID);
            ?>
          </div>
          <div class="tab-pane" id="link7">
            <?php
            show_attachments($EmployeeID);
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php

}

function AddEmployeePhoto($EmployeeID) {

  $sql = "SELECT e.EmployeeCode, CONCAT(e.LastName,', ',e.FirstName), 
            d.DepartmentName, p.PositionName
          FROM employees e 
            INNER JOIN departments d ON e.DepartmentID = d.DepartmentID
            INNER JOIN positions p ON e.PositionID = p.PositionID 
          WHERE e.EmployeeID = '$EmployeeID'";
  $res = query($sql); 
  $row = fetch_array($res); 

  ?>
  <div class="col-md-6">
    <?php
    if (isset ($_GET['serialized_message'])) {
        form_error($_GET['serialized_message']); 
    }
    ?>
      <form class="form-horizontal" action="modules/forms_insert.php" method="POST" enctype="multipart/form-data">
          <div class="card ">
              <div class="card-header card-header-success card-header-icon">
                  <div class="card-icon">
                      <i class="fa fa-university" aria-hidden="true"></i>
                  </div>
                  <h3 class="card-title text-success">Add Employee Photo</h3>
                  </div>
              <div class="card-body ">

                  <div class="material-datatables">
                      <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                          <tbody>
                              <tr>
                                  <td width="30%">Employee Number</td>
                                  <td width="70%"><b><?php echo $row[0] ?></b></td>
                              </tr>
                              <tr>
                                  <td>Employee Name</td>
                                  <td><b><?php echo $row[1] ?></b></td>
                              </tr>
                              <tr>
                                  <td>Department Name</td>
                                  <td><b><?php echo $row[2] ?></b></td>
                              </tr>
                              <tr>
                                  <td>Position Title</td>
                                  <td><b><?php echo $row[3] ?></b></td>
                              </tr>
                              <tr>
                                  <td>Photo</td>
                                  <td><input class="form-control" type="file" name="file" accept="image/*" /></td>
                              </tr>
                          <tbody>
                      </table>
                      <div class="card-footer ml-auto mr-auto">
                          <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                          <input type="hidden" name="SubmitAddEmployeePhoto" value="1">
                          <button type="submit" class="btn btn-success">Add Photo</button>
                      </div>
                  </div>

              </div>
          </div>
      </form>
  </div>
  <?php

}

function DeleteEmployeePhoto($EmployeeID) {

  $sql = "SELECT e.EmployeeCode, CONCAT(e.LastName,', ',e.FirstName), 
            d.DepartmentName, p.PositionName, e.Picture
          FROM employees e 
            INNER JOIN departments d ON e.DepartmentID = d.DepartmentID
            INNER JOIN positions p ON e.PositionID = p.PositionID 
          WHERE e.EmployeeID = '$EmployeeID'";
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
                      <i class="fa fa-university" aria-hidden="true"></i>
                  </div>
                  <h3 class="card-title text-danger">Delete Employee Photo</h3>
                  </div>
              <div class="card-body ">

                  <div class="material-datatables">
                      <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                          <tbody>
                              <tr>
                                  <td width="30%">Employee Number</td>
                                  <td width="70%"><b><?php echo $row[0] ?></b></td>
                              </tr>
                              <tr>
                                  <td>Employee Name</td>
                                  <td><b><?php echo $row[1] ?></b></td>
                              </tr>
                              <tr>
                                  <td>Department Name</td>
                                  <td><b><?php echo $row[2] ?></b></td>
                              </tr>
                              <tr>
                                  <td>Position Title</td>
                                  <td><b><?php echo $row[3] ?></b></td>
                              </tr>
                              <tr>
                                  <td>Photo</td>
                                  <td><img class="img-thumbnail img-fluid" src="../<?php echo $_SESSION['DirectoryName'] ?>/employees/<?php echo $row[4] ?>"></td>
                              </tr>
                          <tbody>
                      </table>
                      <div class="card-footer ml-auto mr-auto">
                          <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                          <input type="hidden" name="SubmitDeleteEmployeePhoto" value="1">
                          <button type="submit" class="btn btn-danger">Delete Photo</button>
                      </div>
                  </div>

              </div>
          </div>
      </form>
  </div>
  <?php

}

function AddBank($EmployeeID) {

    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 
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
            <i class="fa fa-university" aria-hidden="true"></i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Add Bank</h3>
            </div>
            <div class="card-body ">

            <div class="row">
            <label class="col-sm-3 col-form-label">Employee </label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="<?php echo $erow[0] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Bank Name *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="text" name="BankName" required="true" <?php if (isset($_GET['BankName'])) { ?>value="<?php echo $_GET['BankName'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Branch *</label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="text" name="Branch" required="true" <?php if (isset($_GET['Branch'])) { ?>value="<?php echo $_GET['Branch'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Account No. *</label>
            <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="AccountNo" required="true" <?php if (isset($_GET['AccountNo'])) { ?>value="<?php echo $_GET['AccountNo'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Account Name *</label>
              <div class="col-sm-9">
                  <div class="form-group">
                      <input class="form-control" type="text" name="AccountName" required="true" <?php if (isset($_GET['AccountName'])) { ?>value="<?php echo $_GET['AccountName'] ?>"<?php } ?> />
                  </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Swift Code </label>
              <div class="col-sm-9">
                  <div class="form-group">
                      <input class="form-control" type="text" name="SwiftCode" <?php if (isset($_GET['SwiftCode'])) { ?>value="<?php echo $_GET['SwiftCode'] ?>"<?php } ?> />
                  </div>
              </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="SubmitAddBank" value="1">
                <button type="submit" class="btn btn-success">Add Bank</button>
            </div>

        </div>
        </div>
        </form>
    </div>
    <?php
    
}

function EditBank($EmployeeID) {
										
    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

    $sql = "SELECT BankName, Branch, AccountNo, AccountName, SwiftCode
            FROM employees_banks 
            WHERE EmployeeID = '$EmployeeID'";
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
              <i class="fa fa-university" aria-hidden="true"></i>
            </div>
            <h3 class="card-title text-warning">Update Bank</h3>
            </div>
            <div class="card-body ">

            <div class="row">
              <label class="col-sm-3 col-form-label">Employee </label>
              <div class="col-sm-9">
                <div class="form-group">
                  <input class="form-control" type="text" readonly="true" value="<?php echo $erow[0] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Bank Name *</label>
              <div class="col-sm-9">
                <div class="form-group">
                  <input class="form-control" type="text" name="BankName" required="true" value="<?php echo $row[0] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Branch *</label>
              <div class="col-sm-9">
                <div class="form-group">
                  <input class="form-control" type="text" name="Branch" required="true" value="<?php echo $row[1] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Account No. *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="AccountNo" required="true" value="<?php echo $row[2] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Account Name *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="AccountName" required="true" value="<?php echo $row[3] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Swift Code</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="SwiftCode" value="<?php echo $row[4] ?>" />
                </div>
              </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="SubmitEditBank" value="1">
                <button type="submit" class="btn btn-warning">Update Bank</button>
            </div>

          </div>
        </div>
        </form>
    </div>
    <?php
  
}

function AddEmployeePDS($EmployeeID) {
										
    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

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
              <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-success">Add Information</h3>
            </div>
            <div class="card-body ">

            <div class="row">
              <label class="col-sm-3 col-form-label">Employee </label>
              <div class="col-sm-9">
                <div class="form-group">
                  <input class="form-control" type="text" readonly="true" value="<?php echo $erow[0] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Sex *</label>
              <div class="col-sm-9">
                <div class="form-group">
                  <select class="custom-select" name="sex">
                    <?php
                    if (isset ($_GET['sex'])) {
                        if ($_GET['sex'] == 'M') {
                            ?>
                            <option value="M" Selected>Male</option>
                            <option value="F">Female</option>
                            <?php
                        } elseif ($_GET['sex'] == 'F') {
                            ?>
                            <option value="M">Male</option>
                            <option value="F" Selected>Female</option>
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
              <label class="col-sm-3 col-form-label">Birth Date *</label>
              <div class="col-sm-9">
                <div class="form-group">
                  <input class="form-control" type="date" name="bdate" required="true" <?php if (isset($_GET['bdate'])) { ?>value="<?php echo $_GET['bdate'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Birth Place *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="bplace" required="true" <?php if (isset($_GET['bplace'])) { ?>value="<?php echo $_GET['bplace'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Civil Status *</label>
              <div class="col-sm-9">
                <div class="form-group">
                  <select class="custom-select" name="civil_stat">
                    <?php
                    if (isset ($_GET['civil_stat'])) {
                        if ($_GET['civil_stat'] == 1) {
                            ?>
                            <option value="1" Selected>Single</option>
                            <option value="2">Married</option>
                            <option value="3">Separated</option>
                            <option value="4">Widowed</option>
                            <?php
                        } elseif ($_GET['civil_stat'] == 2) {
                            ?>
                            <option value="1">Single</option>
                            <option value="2" Selected>Married</option>
                            <option value="3">Separated</option>
                            <option value="4">Widowed</option>
                            <?php
                        } elseif ($_GET['civil_stat'] == 3) {
                            ?>
                            <option value="1">Single</option>
                            <option value="2">Married</option>
                            <option value="3" Selected>Separated</option>
                            <option value="4">Widowed</option>
                            <?php
                        } elseif ($_GET['civil_stat'] == 4) {
                            ?>
                            <option value="1">Single</option>
                            <option value="2">Married</option>
                            <option value="3">Separated</option>
                            <option value="4" Selected>Widowed</option>
                            <?php
                        }
                    } else {
                        ?>
                        <option value="1">Single</option>
                        <option value="2">Married</option>
                        <option value="3">Separated</option>
                        <option value="4">Widowed</option>
                        <?php
                    }
                    ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Citizenship *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="citizenship" required="true" <?php if (isset($_GET['citizenship'])) { ?>value="<?php echo $_GET['citizenship'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Height </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="height" <?php if (isset($_GET['height'])) { ?>value="<?php echo $_GET['height'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Weight </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="weight" <?php if (isset($_GET['weight'])) { ?>value="<?php echo $_GET['weight'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Blood Type </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="blood_type" <?php if (isset($_GET['blood_type'])) { ?>value="<?php echo $_GET['blood_type'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Street Address *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="st_addr" required="true" <?php if (isset($_GET['st_addr'])) { ?>value="<?php echo $_GET['st_addr'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Barangay Address *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="brgy_addr" required="true" <?php if (isset($_GET['brgy_addr'])) { ?>value="<?php echo $_GET['brgy_addr'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">City Address *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="city_addr" required="true" <?php if (isset($_GET['city_addr'])) { ?>value="<?php echo $_GET['city_addr'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Permanent Address *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="perm_addr" required="true" <?php if (isset($_GET['perm_addr'])) { ?>value="<?php echo $_GET['perm_addr'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Telephone No. </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="tel_no" <?php if (isset($_GET['tel_no'])) { ?>value="<?php echo $_GET['tel_no'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Cellphone No. </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="cp_no" <?php if (isset($_GET['cp_no'])) { ?>value="<?php echo $_GET['cp_no'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Email </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="email" <?php if (isset($_GET['email'])) { ?>value="<?php echo $_GET['email'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">TIN </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="tin" <?php if (isset($_GET['tin'])) { ?>value="<?php echo $_GET['tin'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">SSS ID </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="sss_id" <?php if (isset($_GET['sss_id'])) { ?>value="<?php echo $_GET['sss_id'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">PhilHealth ID </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="philhealth" <?php if (isset($_GET['philhealth'])) { ?>value="<?php echo $_GET['philhealth'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">PagIbig ID </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="pagibig" <?php if (isset($_GET['pagibig'])) { ?>value="<?php echo $_GET['pagibig'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">PRC No. </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="prc_num" <?php if (isset($_GET['prc_num'])) { ?>value="<?php echo $_GET['prc_num'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Civil Service ID </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="cse_num" <?php if (isset($_GET['cse_num'])) { ?>value="<?php echo $_GET['cse_num'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">GSIS ID </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="gsis_id" <?php if (isset($_GET['gsis_id'])) { ?>value="<?php echo $_GET['gsis_id'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Facebook Link </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="facebook" <?php if (isset($_GET['facebook'])) { ?>value="<?php echo $_GET['facebook'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">LinkedIn Link </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="linkedin" <?php if (isset($_GET['linkedin'])) { ?>value="<?php echo $_GET['linkedin'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="SubmitAddEmployeePDS" value="1">
                <button type="submit" class="btn btn-success">Add Information</button>
            </div>

          </div>
        </div>
        </form>
    </div>
    <?php
  
}

function EditEmployeePDS($EmployeeID) {
										
    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

    $sql = "SELECT * FROM employees_pds WHERE EmployeeID = '$EmployeeID'";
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
              <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-warning">Update Information</h3>
            </div>
            <div class="card-body ">

            <div class="row">
              <label class="col-sm-3 col-form-label">Employee </label>
              <div class="col-sm-9">
                <div class="form-group">
                  <input class="form-control" type="text" readonly="true" value="<?php echo $erow[0] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Sex *</label>
              <div class="col-sm-9">
                <div class="form-group">
                  <select class="custom-select" name="sex">
                    <?php
                    if ($row[2] == 'M') {
                      ?>
                      <option value="M" Selected>Male</option>
                      <option value="F">Female</option>
                      <?php
                    } elseif ($row[2] == 'F') {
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
                    ?>
                  </select>                    
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Birth Date *</label>
              <div class="col-sm-9">
                <div class="form-group">
                  <input class="form-control" type="date" name="bdate" required="true" value="<?php echo $row[3] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Birth Place *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="bplace" required="true" value="<?php echo $row[4] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Civil Status *</label>
              <div class="col-sm-9">
                <div class="form-group">
                  <select class="custom-select" name="civil_stat">
                    <?php
                    if ($row[5] == 1) {
                      ?>
                      <option value="1" Selected>Single</option>
                      <option value="2">Married</option>
                      <option value="3">Separated</option>
                      <option value="4">Widowed</option>
                      <?php
                    } elseif ($row[5] == 2) {
                      ?>
                      <option value="1">Single</option>
                      <option value="2" Selected>Married</option>
                      <option value="3">Separated</option>
                      <option value="4">Widowed</option>
                      <?php
                    } elseif ($row[5] == 3) {
                      ?>
                      <option value="1">Single</option>
                      <option value="2">Married</option>
                      <option value="3" Selected>Separated</option>
                      <option value="4">Widowed</option>
                      <?php
                    } elseif ($row[5] == 4) {
                      ?>
                      <option value="1">Single</option>
                      <option value="2">Married</option>
                      <option value="3">Separated</option>
                      <option value="4" Selected>Widowed</option>
                      <?php
                    } else {
                        ?>
                        <option value="1">Single</option>
                        <option value="2">Married</option>
                        <option value="3">Separated</option>
                        <option value="4">Widowed</option>
                        <?php
                    }
                    ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Citizenship *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="citizenship" required="true" value="<?php echo $row[6] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Height </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="height" value="<?php echo $row[7] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Weight </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="weight" value="<?php echo $row[8] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Blood Type </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="blood_type" value="<?php echo $row[9] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Street Address *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="st_addr" required="true" value="<?php echo $row[10] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Barangay Address *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="brgy_addr" required="true" value="<?php echo $row[11] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">City Address *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="city_addr" required="true" value="<?php echo $row[12] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Permanent Address *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="perm_addr" required="true" value="<?php echo $row[13] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Telephone No. </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="tel_no" value="<?php echo $row[14] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Cellphone No. </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="cp_no" value="<?php echo $row[15] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Email </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="email" value="<?php echo $row[16] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">TIN </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="tin" value="<?php echo $row[17] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">SSS ID </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="sss_id" value="<?php echo $row[19] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">PhilHealth ID </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="philhealth" value="<?php echo $row[20] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">PagIbig ID </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="pagibig" value="<?php echo $row[21] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">PRC No. </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="prc_num" value="<?php echo $row[22] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Civil Service ID </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="cse_num" value="<?php echo $row[23] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">GSIS ID </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="gsis_id" value="<?php echo $row[18] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Facebook Link </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="facebook" value="<?php echo $row[25] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">LinkedIn Link </label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="linkedin" value="<?php echo $row[26] ?>" />
                </div>
              </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="SubmitEditEmployeePDS" value="1">
                <button type="submit" class="btn btn-warning">Update Information</button>
            </div>

          </div>
        </div>
        </form>
    </div>
    <?php

}

function AddEmergencyContact($EmployeeID) {
										
    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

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
              <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-success">Contact Person In Emergency</h3>
            </div>
            <div class="card-body ">

            <div class="row">
              <label class="col-sm-3 col-form-label">Employee </label>
              <div class="col-sm-9">
                <div class="form-group">
                  <input class="form-control" type="text" readonly="true" value="<?php echo $erow[0] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Name *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="cname" required="true" <?php if (isset($_GET['cname'])) { ?>value="<?php echo $_GET['cname'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Relationship *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="relationship" required="true" <?php if (isset($_GET['relationship'])) { ?>value="<?php echo $_GET['relationship'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Address *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="address" required="true" <?php if (isset($_GET['address'])) { ?>value="<?php echo $_GET['address'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Telephone No. *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="tel_no" required="true" <?php if (isset($_GET['tel_no'])) { ?>value="<?php echo $_GET['tel_no'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="SubmitAddEmergencyContact" value="1">
                <button type="submit" class="btn btn-success">Add Contact Person</button>
            </div>

          </div>
        </div>
        </form>
    </div>
    <?php

}

function EditEmergencyContact($EmployeeID) {
										
    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

    $sql = "SELECT * FROM employees_emergency WHERE EmployeeID = '$EmployeeID'";
    $cres = query($sql); 
    $crow = fetch_array($cres); 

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
              <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-warning">Update Contact Person In Emergency</h3>
            </div>
            <div class="card-body ">

            <div class="row">
              <label class="col-sm-3 col-form-label">Employee </label>
              <div class="col-sm-9">
                <div class="form-group">
                  <input class="form-control" type="text" readonly="true" value="<?php echo $erow[0] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Name *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="cname" required="true" value="<?php echo $crow[2] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Relationship *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="relationship" required="true" value="<?php echo $crow[3] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Address *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="address" required="true" value="<?php echo $crow[4] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Telephone No. *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="tel_no" required="true" value="<?php echo $crow[5] ?>" />
                </div>
              </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="SubmitEditEmergencyContact" value="1">
                <button type="submit" class="btn btn-warning">Update Contact Person</button>
            </div>

          </div>
        </div>
        </form>
    </div>
    <?php

}

function AddFamilyBackground($EmployeeID) {
										
    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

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
              <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-success">Add Family Background</h3>
            </div>
            <div class="card-body ">

            <div class="row">
              <label class="col-sm-4 col-form-label">Employee </label>
              <div class="col-sm-8">
                <div class="form-group">
                  <input class="form-control" type="text" readonly="true" value="<?php echo $erow[0] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's Surname</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_lname" <?php if (isset($_GET['s_lname'])) { ?>value="<?php echo $_GET['s_lname'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's First Name</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_fname" <?php if (isset($_GET['s_fname'])) { ?>value="<?php echo $_GET['s_fname'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's Middle Name</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_mname" <?php if (isset($_GET['s_mname'])) { ?>value="<?php echo $_GET['s_mname'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's Extension Name</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_ename" <?php if (isset($_GET['s_ename'])) { ?>value="<?php echo $_GET['s_ename'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's Birthdate</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" name="s_bdate" <?php if (isset($_GET['s_bdate'])) { ?>value="<?php echo $_GET['s_bdate'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's Birth Place</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_bplace" <?php if (isset($_GET['s_bplace'])) { ?>value="<?php echo $_GET['s_bplace'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's Occupation</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_occupation" <?php if (isset($_GET['s_occupation'])) { ?>value="<?php echo $_GET['s_occupation'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's Employer</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_employer" <?php if (isset($_GET['s_employer'])) { ?>value="<?php echo $_GET['s_employer'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Employer's Address</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_employer_addr" <?php if (isset($_GET['s_employer_addr'])) { ?>value="<?php echo $_GET['s_employer_addr'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Employer's Contact No.</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_employer_num" <?php if (isset($_GET['s_employer_num'])) { ?>value="<?php echo $_GET['s_employer_num'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">&nbsp;</label>
              <div class="col-sm-8">
                <div class="form-group">&nbsp;</div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Father's Surname *</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="f_lname" required="true" <?php if (isset($_GET['f_lname'])) { ?>value="<?php echo $_GET['f_lname'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Father's First Name *</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="f_fname" required="true" <?php if (isset($_GET['f_fname'])) { ?>value="<?php echo $_GET['f_fname'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Father's Middle Name *</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="f_mname" required="true" <?php if (isset($_GET['f_mname'])) { ?>value="<?php echo $_GET['f_mname'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Father's Extension Name</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="f_ename" <?php if (isset($_GET['f_ename'])) { ?>value="<?php echo $_GET['f_ename'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">&nbsp;</label>
              <div class="col-sm-8">
                <div class="form-group">&nbsp;</div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Mother's Surname *</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="m_lname" required="true" <?php if (isset($_GET['m_lname'])) { ?>value="<?php echo $_GET['m_lname'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Mother's First Name *</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="m_fname" required="true" <?php if (isset($_GET['m_fname'])) { ?>value="<?php echo $_GET['m_fname'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Mother's Middle Name *</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="m_mname" required="true" <?php if (isset($_GET['m_mname'])) { ?>value="<?php echo $_GET['m_mname'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Mother's Extension Name</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="m_ename" <?php if (isset($_GET['m_ename'])) { ?>value="<?php echo $_GET['m_ename'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="SubmitAddFamilyBackground" value="1">
                <button type="submit" class="btn btn-success">Add Family Background</button>
            </div>

          </div>
        </div>
        </form>
    </div>
    <?php

}

function EditFamilyBackground($EmployeeID) {
										
    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

    $sql = "SELECT * FROM employees_families WHERE EmployeeID = '$EmployeeID'";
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
              <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-warning">Update Family Background</h3>
            </div>
            <div class="card-body ">

            <div class="row">
              <label class="col-sm-4 col-form-label">Employee </label>
              <div class="col-sm-8">
                <div class="form-group">
                  <input class="form-control" type="text" readonly="true" value="<?php echo $erow[0] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's Surname</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_lname" value="<?php echo $row[2] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's First Name</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_fname" value="<?php echo $row[3] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's Middle Name</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_mname" value="<?php echo $row[4] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's Extension Name</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_ename" value="<?php echo $row[5] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's Birthdate</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" name="s_bdate" value="<?php echo $row[6] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's Birth Place</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_bplace" value="<?php echo $row[7] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's Occupation</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_occupation" value="<?php echo $row[8] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Spouse's Employer</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_employer" value="<?php echo $row[9] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Employer's Address</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_employer_addr" value="<?php echo $row[10] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Employer's Contact No.</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="s_employer_num" value="<?php echo $row[11] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">&nbsp;</label>
              <div class="col-sm-8">
                <div class="form-group">&nbsp;</div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Father's Surname *</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="f_lname" required="true" value="<?php echo $row[12] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Father's First Name *</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="f_fname" required="true" value="<?php echo $row[13] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Father's Middle Name *</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="f_mname" required="true" value="<?php echo $row[14] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Father's Extension Name</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="f_ename" value="<?php echo $row[15] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">&nbsp;</label>
              <div class="col-sm-8">
                <div class="form-group">&nbsp;</div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Mother's Surname *</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="m_lname" required="true" value="<?php echo $row[16] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Mother's First Name *</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="m_fname" required="true" value="<?php echo $row[17] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Mother's Middle Name *</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="m_mname" required="true" value="<?php echo $row[18] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Mother's Extension Name</label>
              <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="m_ename" value="<?php echo $row[19] ?>" />
                </div>
              </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="SubmitEditFamilyBackground" value="1">
                <button type="submit" class="btn btn-warning">Update Family Background</button>
            </div>

          </div>
        </div>
        </form>
    </div>
    <?php

}

function AddDependent($EmployeeID) {
										
    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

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
              <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-success">Add Dependent</h3>
            </div>
            <div class="card-body ">

            <div class="row">
              <label class="col-sm-3 col-form-label">Employee </label>
              <div class="col-sm-9">
                <div class="form-group">
                  <input class="form-control" type="text" readonly="true" value="<?php echo $erow[0] ?>" />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Name *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="dname" required="true" <?php if (isset($_GET['dname'])) { ?>value="<?php echo $_GET['dname'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Relationship *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="relationship" required="true" <?php if (isset($_GET['relationship'])) { ?>value="<?php echo $_GET['relationship'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Birthdate *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="date" name="bdate" required="true" <?php if (isset($_GET['bdate'])) { ?>value="<?php echo $_GET['bdate'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-3 col-form-label">Birth Place *</label>
              <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="bplace" required="true" <?php if (isset($_GET['bplace'])) { ?>value="<?php echo $_GET['bplace'] ?>"<?php } ?> />
                </div>
              </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="SubmitAddDependent" value="1">
                <button type="submit" class="btn btn-success">Add Dependent</button>
            </div>

          </div>
        </div>
        </form>
    </div>
    <?php

}

function EditDependent($did) {
										
    $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), d.dname, d.relationship, d.bdate, d.bplace 
            FROM employees_dependents d INNER JOIN employees e ON d.EmployeeID = e.EmployeeID 
            WHERE d.did = '$did'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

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
            <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-warning">Update Dependent</h3>
            </div>
            <div class="card-body ">

            <div class="row">
            <label class="col-sm-3 col-form-label">Employee </label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="<?php echo $erow[0] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Name *</label>
            <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="dname" required="true" value="<?php echo $erow[1] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Relationship *</label>
            <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="relationship" required="true" value="<?php echo $erow[2] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Birthdate *</label>
            <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="date" name="bdate" required="true" value="<?php echo $erow[3] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Birth Place *</label>
            <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="bplace" required="true" value="<?php echo $erow[4] ?>" />
                </div>
            </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="did" value="<?php echo $did ?>">
                <input type="hidden" name="SubmitEditDependent" value="1">
                <button type="submit" class="btn btn-warning">Update Dependent</button>
            </div>

        </div>
        </div>
        </form>
    </div>
    <?php

}

function DeleteDependent($did) {
										
    $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), d.dname, d.relationship, DATE_FORMAT(d.bdate, '%b %e, %Y'), d.bplace 
            FROM employees_dependents d INNER JOIN employees e ON d.EmployeeID = e.EmployeeID 
            WHERE d.did = '$did'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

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
            <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-danger">Delete Dependent</h3>
            </div>
            <div class="card-body ">

            <div class="row">
            <label class="col-sm-3 col-form-label">Employee </label>
            <div class="col-sm-9">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="<?php echo $erow[0] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Name</label>
            <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="cname" readonly="true" value="<?php echo $erow[1] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Relationship</label>
            <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="cname" readonly="true" value="<?php echo $erow[2] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Birthdate</label>
            <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="bdate" readonly="true" value="<?php echo $erow[3] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-3 col-form-label">Birth Place</label>
            <div class="col-sm-9">
                <div class="form-group">
                    <input class="form-control" type="text" name="bplace" readonly="true" value="<?php echo $erow[4] ?>" />
                </div>
            </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="did" value="<?php echo $did ?>">
                <input type="hidden" name="SubmitDeleteDependent" value="1">
                <button type="submit" class="btn btn-danger">Delete Dependent</button>
            </div>

        </div>
        </div>
        </form>
    </div>
    <?php

}

function AddEducation($EmployeeID) {
										
    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

    $slevel = $_GET['slevel'];

    if ($slevel == 1) { $educ_level = 'Elementary'; 
    } elseif ($slevel == 2) { $educ_level = 'High School'; 
    } elseif ($slevel == 3) { $educ_level = 'Vocational'; 
    } elseif ($slevel == 4) { $educ_level = 'College'; 
    } elseif ($slevel == 5) { $educ_level = 'Master \'s Degree'; 
    } elseif ($slevel == 6) { $educ_level = 'Doctor of Philosphy'; 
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
            <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-success">Add Education</h3>
            </div>
            <div class="card-body ">

            <div class="row">
            <label class="col-sm-4 col-form-label">Employee </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="<?php echo $erow[0] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Level </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="<?php echo $educ_level ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Name of School *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="school" required="true" <?php if (isset($_GET['school'])) { ?>value="<?php echo $_GET['school'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <?php
            if ($slevel > 3) {
            ?>
            <div class="row">
                <label class="col-sm-4 col-form-label">Degree </label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="degree" required="true" <?php if (isset($_GET['degree'])) { ?>value="<?php echo $_GET['degree'] ?>"<?php } ?> />
                </div>
                </div>
            </div>
            <?php
            }
            ?>
            <div class="row">
            <label class="col-sm-4 col-form-label">From (YYYY) *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="sstart" required="true" <?php if (isset($_GET['sstart'])) { ?>value="<?php echo $_GET['sstart'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">To (YYYY) *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="send" required="true" <?php if (isset($_GET['send'])) { ?>value="<?php echo $_GET['send'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <?php
            if ($slevel > 3) {
            ?>
            <div class="row">
                <label class="col-sm-4 col-form-label">Level / Units Earned </label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="level_earned" <?php if (isset($_GET['level_earned'])) { ?>value="<?php echo $_GET['level_earned'] ?>"<?php } ?> />
                </div>
                </div>
            </div>
            <?php
            }
            ?>
            <div class="row">
            <label class="col-sm-4 col-form-label">Year Graduated (YYYY) </label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="grad_yr" <?php if (isset($_GET['grad_yr'])) { ?>value="<?php echo $_GET['grad_yr'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Honors Received </label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="honors" <?php if (isset($_GET['honors'])) { ?>value="<?php echo $_GET['honors'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="slevel" value="<?php echo $slevel ?>">
                <input type="hidden" name="SubmitAddEducation" value="1">
                <button type="submit" class="btn btn-success">Add Education</button>
            </div>

        </div>
        </div>
        </form>
    </div>
    <?php
    
}

function EditEducation($sid) {
										
    $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), es.slevel, es.school, es.degree,
            es.sstart, es.send, es.level_earned, es.grad_yr, es.honors
            FROM employees_schools es INNER JOIN employees e ON es.EmployeeID = e.EmployeeID
            WHERE es.sid = '$sid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    $slevel = $row[1];

    if ($slevel == 1) { $educ_level = 'Elementary'; 
    } elseif ($slevel == 2) { $educ_level = 'High School'; 
    } elseif ($slevel == 3) { $educ_level = 'Vocational'; 
    } elseif ($slevel == 4) { $educ_level = 'College'; 
    } elseif ($slevel == 5) { $educ_level = 'Master \'s Degree'; 
    } elseif ($slevel == 6) { $educ_level = 'Doctor of Philosphy'; 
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
        <div class="card-header card-header-warning card-header-icon">
            <div class="card-icon">
            <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-warning">Update Education</h3>
            </div>
            <div class="card-body ">

            <div class="row">
            <label class="col-sm-4 col-form-label">Employee </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $row[0] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Level </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $educ_level ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Name of School *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="school" required="true" value="<?php echo $row[2] ?>" />
                </div>
            </div>
            </div>
            <?php
            if ($slevel > 3) {
            ?>
            <div class="row">
                <label class="col-sm-4 col-form-label">Degree </label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="degree" required="true" value="<?php echo $row[3] ?>" />
                </div>
                </div>
            </div>
            <?php
            }
            ?>
            <div class="row">
            <label class="col-sm-4 col-form-label">From (YYYY) *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="sstart" required="true" value="<?php echo $row[4] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">To (YYYY) *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="send" required="true" value="<?php echo $row[5] ?>" />
                </div>
            </div>
            </div>
            <?php
            if ($slevel > 3) {
            ?>
            <div class="row">
                <label class="col-sm-4 col-form-label">Level / Units Earned </label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="level_earned" value="<?php echo $row[6] ?>" />
                </div>
                </div>
            </div>
            <?php
            }
            ?>
            <div class="row">
            <label class="col-sm-4 col-form-label">Year Graduated (YYYY) </label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="grad_yr" value="<?php echo $row[7] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Honors Received </label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="honors" value="<?php echo $row[8] ?>" />
                </div>
            </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="sid" value="<?php echo $sid ?>">
                <input type="hidden" name="slevel" value="<?php echo $slevel ?>">
                <input type="hidden" name="SubmitEditEducation" value="1">
                <button type="submit" class="btn btn-warning">Update Education</button>
            </div>

        </div>
        </div>
        </form>
    </div>
    <?php

}

function DeleteEducation($sid) {
										
    $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), es.slevel, es.school, es.degree,
            es.sstart, es.send, es.level_earned, es.grad_yr, es.honors
            FROM employees_schools es INNER JOIN employees e ON es.EmployeeID = e.EmployeeID
            WHERE es.sid = '$sid'";
    $res = query($sql); 
    $row = fetch_array($res); 

    $slevel = $row[1];

    if ($slevel == 1) { $educ_level = 'Elementary'; 
    } elseif ($slevel == 2) { $educ_level = 'High School'; 
    } elseif ($slevel == 3) { $educ_level = 'Vocational'; 
    } elseif ($slevel == 4) { $educ_level = 'College'; 
    } elseif ($slevel == 5) { $educ_level = 'Master \'s Degree'; 
    } elseif ($slevel == 6) { $educ_level = 'Doctor of Philosphy'; 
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
        <div class="card-header card-header-danger card-header-icon">
            <div class="card-icon">
            <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-danger">Delete Education</h3>
            </div>
            <div class="card-body ">

            <div class="row">
            <label class="col-sm-4 col-form-label">Employee </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $row[0] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Level </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $educ_level ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Name of School *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[2] ?>" />
                </div>
            </div>
            </div>
            <?php
            if ($slevel > 3) {
            ?>
            <div class="row">
                <label class="col-sm-4 col-form-label">Degree </label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[3] ?>" />
                </div>
                </div>
            </div>
            <?php
            }
            ?>
            <div class="row">
            <label class="col-sm-4 col-form-label">From (YYYY) *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[4] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">To (YYYY) *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[5] ?>" />
                </div>
            </div>
            </div>
            <?php
            if ($slevel > 3) {
            ?>
            <div class="row">
                <label class="col-sm-4 col-form-label">Level / Units Earned </label>
                <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[6] ?>" />
                </div>
                </div>
            </div>
            <?php
            }
            ?>
            <div class="row">
            <label class="col-sm-4 col-form-label">Year Graduated (YYYY) </label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[7] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Honors Received </label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[8] ?>" />
                </div>
            </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="sid" value="<?php echo $sid ?>">
                <input type="hidden" name="SubmitDeleteEducation" value="1">
                <button type="submit" class="btn btn-danger">Delete Education</button>
            </div>

        </div>
        </div>
        </form>
    </div>
    <?php

}

function AddWorkExperience($EmployeeID) {
										
    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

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
            <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-success">Add Work Experience</h3>
            </div>
            <div class="card-body ">

            <div class="row">
            <label class="col-sm-4 col-form-label">Employee </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="<?php echo $erow[0] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">From *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" name="estart" required="true" <?php if (isset($_GET['estart'])) { ?>value="<?php echo $_GET['estart'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">To *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" name="eend" required="true" <?php if (isset($_GET['eend'])) { ?>value="<?php echo $_GET['eend'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Position Title *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="position" required="true" <?php if (isset($_GET['position'])) { ?>value="<?php echo $_GET['position'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Agency / Company *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="company" required="true" <?php if (isset($_GET['company'])) { ?>value="<?php echo $_GET['company'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Salary *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="number" name="salary" required="true" <?php if (isset($_GET['salary'])) { ?>value="<?php echo $_GET['salary'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Status *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="status" required="true" <?php if (isset($_GET['status'])) { ?>value="<?php echo $_GET['status'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="SubmitAddWorkExperience" value="1">
                <button type="submit" class="btn btn-success">Add Experience</button>
            </div>

        </div>
        </div>
        </form>
    </div>
    <?php

}

function EditWorkExperience($eeid) {
										
    $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), ee.estart, ee.eend, ee.position, ee.company, ee.salary, ee.status
            FROM employees_experiences ee INNER JOIN employees e ON ee.EmployeeID = e.EmployeeID  
            WHERE ee.eeid = '$eeid'";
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
            <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-warning">Update Work Experience</h3>
            </div>
            <div class="card-body ">

            <div class="row">
            <label class="col-sm-4 col-form-label">Employee </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="<?php echo $row[0] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">From *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" name="estart" required="true" value="<?php echo $row[1] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">To *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" name="eend" required="true" value="<?php echo $row[2] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Position Title *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="position" required="true" value="<?php echo $row[3] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Agency / Company *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="company" required="true" value="<?php echo $row[4] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Salary *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="salary" required="true" value="<?php echo $row[5] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Status *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="status" required="true" value="<?php echo $row[6] ?>" />
                </div>
            </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="eeid" value="<?php echo $eeid ?>">
                <input type="hidden" name="SubmitEditWorkExperience" value="1">
                <button type="submit" class="btn btn-warning">Update Experience</button>
            </div>

        </div>
        </div>
        </form>
    </div>
    <?php

}

function DeleteWorkExperience($eeid) {
										
    $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), ee.estart, ee.eend, ee.position, ee.company, ee.salary, ee.status
            FROM employees_experiences ee INNER JOIN employees e ON ee.EmployeeID = e.EmployeeID  
            WHERE ee.eeid = '$eeid'";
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
            <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-danger">Delete Work Experience</h3>
            </div>
            <div class="card-body ">

            <div class="row">
            <label class="col-sm-4 col-form-label">Employee </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $row[0] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">From *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" readonly value="&nbsp;<?php echo $row[1] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">To *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" readonly value="&nbsp;<?php echo $row[2] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Position Title *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[3] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Agency / Company *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[4] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Salary *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[5] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Status *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[6] ?>" />
                </div>
            </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="eeid" value="<?php echo $eeid ?>">
                <input type="hidden" name="SubmitDeleteWorkExperience" value="1">
                <button type="submit" class="btn btn-danger">Delete Experience</button>
            </div>

        </div>
        </div>
        </form>
    </div>
    <?php

}

function AddTraining($EmployeeID) {
										
    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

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
            <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-success">Add Training</h3>
            </div>
            <div class="card-body ">

            <div class="row">
            <label class="col-sm-4 col-form-label">Employee </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="<?php echo $erow[0] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Training Title *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="tname" required="true" <?php if (isset($_GET['tname'])) { ?>value="<?php echo $_GET['tname'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">From *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" name="tstart" required="true" <?php if (isset($_GET['tstart'])) { ?>value="<?php echo $_GET['tstart'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">To *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" name="tend" required="true" <?php if (isset($_GET['tend'])) { ?>value="<?php echo $_GET['tend'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Number of Hours *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="nhours" required="true" <?php if (isset($_GET['nhours'])) { ?>value="<?php echo $_GET['nhours'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Type of Training *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="ttype" required="true" <?php if (isset($_GET['ttype'])) { ?>value="<?php echo $_GET['ttype'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Conducted / Sponsored By *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="sponsor" required="true" <?php if (isset($_GET['sponsor'])) { ?>value="<?php echo $_GET['sponsor'] ?>"<?php } ?> />
                </div>
            </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="SubmitAddTraining" value="1">
                <button type="submit" class="btn btn-success">Add Training</button>
            </div>

        </div>
        </div>
        </form>
    </div>
    <?php

}

function EditTraining($tid) {
										
    $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), t.tname, t.tstart, t.tend, t.nhours, t.ttype, t.sponsor
            FROM employees_trainings t INNER JOIN employees e ON t.EmployeeID = e.EmployeeID  
            WHERE t.tid = '$tid'";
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
            <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-warning">Update Training</h3>
            </div>
            <div class="card-body ">

            <div class="row">
            <label class="col-sm-4 col-form-label">Employee </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $row[0] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Training Title *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="tname" required="true" value="<?php echo $row[1] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">From *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" name="tstart" required="true" value="<?php echo $row[2] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">To *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" name="tend" required="true" value="<?php echo $row[3] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Number of Hours *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="nhours" required="true" value="<?php echo $row[4] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Type of Training *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="ttype" required="true" value="<?php echo $row[5] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Conducted / Sponsored By *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" name="sponsor" required="true" value="<?php echo $row[6] ?>" />
                </div>
            </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="tid" value="<?php echo $tid ?>">
                <input type="hidden" name="SubmitEditTraining" value="1">
                <button type="submit" class="btn btn-warning">Update Training</button>
            </div>

        </div>
        </div>
        </form>
    </div>
    <?php

}

function DeleteTraining($tid) {
										
    $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), t.tname, t.tstart, t.tend, t.nhours, t.ttype, t.sponsor
            FROM employees_trainings t INNER JOIN employees e ON t.EmployeeID = e.EmployeeID  
            WHERE t.tid = '$tid'";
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
            <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-danger">Delete Training</h3>
            </div>
            <div class="card-body ">

            <div class="row">
            <label class="col-sm-4 col-form-label">Employee </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $row[0] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Training Title *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[1] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">From *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" readonly value="&nbsp;<?php echo $row[2] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">To *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="date" readonly value="<?php echo $row[3] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Number of Hours *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[4] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Type of Training *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[5] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Conducted / Sponsored By *</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[6] ?>" />
                </div>
            </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="tid" value="<?php echo $tid ?>">
                <input type="hidden" name="SubmitDeleteTraining" value="1">
                <button type="submit" class="btn btn-danger">Delete Training</button>
            </div>

        </div>
        </div>
        </form>
    </div>
    <?php

}

function AddRestDay($EmployeeID, $ryear, $rmonth) {
										
    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

    if ($rmonth == 1) { $month_name = 'January';
    } elseif ($rmonth == 2) { $month_name = 'February';
    } elseif ($rmonth == 3) { $month_name = 'March';
    } elseif ($rmonth == 4) { $month_name = 'April';
    } elseif ($rmonth == 5) { $month_name = 'May';
    } elseif ($rmonth == 6) { $month_name = 'June';
    } elseif ($rmonth == 7) { $month_name = 'July';
    } elseif ($rmonth == 8) { $month_name = 'August';
    } elseif ($rmonth == 9) { $month_name = 'September';
    } elseif ($rmonth == 10) { $month_name = 'October';
    } elseif ($rmonth == 11) { $month_name = 'November';
    } elseif ($rmonth == 12) { $month_name = 'December';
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
            <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-success">Add Rest Day</h3>
            </div>
            <div class="card-body ">

            <div class="row">
              <label class="col-sm-4 col-form-label">Employee </label>
              <div class="col-sm-8">
                  <div class="form-group">
                    <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $erow[0] ?>" />
                  </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Year </label>
              <div class="col-sm-8">
                  <div class="form-group">
                    <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $ryear ?>" />
                  </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Month </label>
              <div class="col-sm-8">
                  <div class="form-group">
                    <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $month_name ?>" />
                  </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Days</label>
              <div class="col-sm-8">
                <div class="form-group">
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="form-check-input" type="checkbox" name="wday[]" value="1"> Sunday
                      <span class="form-check-sign">
                        <span class="check"></span>
                      </span>
                    </label>
                  </div>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="form-check-input" type="checkbox" name="wday[]" value="2"> Monday
                      <span class="form-check-sign">
                        <span class="check"></span>
                      </span>
                    </label>
                  </div>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="form-check-input" type="checkbox" name="wday[]" value="3"> Tuesday
                      <span class="form-check-sign">
                        <span class="check"></span>
                      </span>
                    </label>
                  </div>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="form-check-input" type="checkbox" name="wday[]" value="4"> Wednesday
                      <span class="form-check-sign">
                        <span class="check"></span>
                      </span>
                    </label>
                  </div>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="form-check-input" type="checkbox" name="wday[]" value="5"> Thursday
                      <span class="form-check-sign">
                        <span class="check"></span>
                      </span>
                    </label>
                  </div>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="form-check-input" type="checkbox" name="wday[]" value="6"> Friday
                      <span class="form-check-sign">
                        <span class="check"></span>
                      </span>
                    </label>
                  </div>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="form-check-input" type="checkbox" name="wday[]" value="7"> Saturday
                      <span class="form-check-sign">
                        <span class="check"></span>
                      </span>
                    </label>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Remarks</label>
              <div class="col-sm-8">
                  <div class="form-group">
                      <input class="form-control" type="text" name="remarks" />
                  </div>
              </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="ryear" value="<?php echo $ryear ?>">
                <input type="hidden" name="rmonth" value="<?php echo $rmonth ?>">
                <input type="hidden" name="SubmitAddRestDay" value="1">
                <button type="submit" class="btn btn-success">Add Rest Days</button>
            </div>

        </div>
        </div>
        </form>
    </div>
    <?php

}

function DeleteRestDay($EmployeeID, $ryear, $rmonth) {
										
    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

    if ($rmonth == 1) { $month_name = 'January';
    } elseif ($rmonth == 2) { $month_name = 'February';
    } elseif ($rmonth == 3) { $month_name = 'March';
    } elseif ($rmonth == 4) { $month_name = 'April';
    } elseif ($rmonth == 5) { $month_name = 'May';
    } elseif ($rmonth == 6) { $month_name = 'June';
    } elseif ($rmonth == 7) { $month_name = 'July';
    } elseif ($rmonth == 8) { $month_name = 'August';
    } elseif ($rmonth == 9) { $month_name = 'September';
    } elseif ($rmonth == 10) { $month_name = 'October';
    } elseif ($rmonth == 11) { $month_name = 'November';
    } elseif ($rmonth == 12) { $month_name = 'December';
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
        <div class="card-header card-header-danger card-header-icon">
            <div class="card-icon">
            <i class="material-icons">info</i>
            </div>
            <h3 class="card-title text-danger">Delete Rest Day</h3>
            </div>
            <div class="card-body ">

            <div class="row">
              <label class="col-sm-4 col-form-label">Employee </label>
              <div class="col-sm-8">
                  <div class="form-group">
                    <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $erow[0] ?>" />
                  </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Year </label>
              <div class="col-sm-8">
                  <div class="form-group">
                    <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $ryear ?>" />
                  </div>
              </div>
            </div>
            <div class="row">
              <label class="col-sm-4 col-form-label">Month </label>
              <div class="col-sm-8">
                  <div class="form-group">
                    <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $month_name ?>" />
                  </div>
              </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Days</label>
            <div class="col-sm-8">
                <div class="form-group">
                  <?php
                  $sql = "SELECT rday FROM employees_restdays WHERE EmployeeID = '$EmployeeID' AND ryear = '$ryear' AND rmonth = '$rmonth'";
                  $rdres = query($sql); 
                  while ($rdrow = fetch_array($rdres)) {
                    if ($rdrow[0] == 1) { $dname = 'Sunday'; 
                    } elseif ($rdrow[0] == 2) { $dname = 'Monday'; 
                    } elseif ($rdrow[0] == 3) { $dname = 'Tuesday'; 
                    } elseif ($rdrow[0] == 4) { $dname = 'Wednesday'; 
                    } elseif ($rdrow[0] == 5) { $dname = 'Thursday'; 
                    } elseif ($rdrow[0] == 6) { $dname = 'Friday'; 
                    } elseif ($rdrow[0] == 7) { $dname = 'Saturday'; 
                    }
                    echo $dname.'<br />';
                  }
                  free_result($rdres); 
                  ?>
                </div>
            </div>
            </div>
            <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="ryear" value="<?php echo $ryear ?>">
                <input type="hidden" name="rmonth" value="<?php echo $rmonth ?>">
                <input type="hidden" name="SubmitDeleteRestDay" value="1">
                <button type="submit" class="btn btn-danger">Delete Rest Day</button>
            </div>

        </div>
        </div>
        </form>
    </div>
    <?php

}

function Add201Attachment($EmployeeID) {
										
    $sql = "SELECT CONCAT(LastName,', ',FirstName) FROM employees WHERE EmployeeID = '$EmployeeID'";
    $eres = query($sql); 
    $erow = fetch_array($eres); 

    ?>
    <div class="col-md-6">
      <?php
      if (isset ($_GET['serialized_message'])) {
          form_error($_GET['serialized_message']); 
      }
      ?>
      <form class="form-horizontal" action="modules/forms_insert.php" enctype="multipart/form-data" method="POST">
        <div class="card ">
            <div class="card-header card-header-icon card-header-success">
                <div class="card-icon">
                    <i class="material-icons">info</i>
                </div>
                <h4 class="card-title">Add Attachment</h4>
            </div>
            <div class="card-body">

                <div class="row">
                <label class="col-sm-4 col-form-label">Employee </label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $erow[0] ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Document Date *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="date" name="ddate" required="true" <?php if (isset($_GET['ddate'])) { ?>value="<?php echo $_GET['ddate'] ?>"<?php } ?> />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Document Type *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <select class="custom-select" name="tid">
                            <option value="0">--- Select ---</option>
                            <?php
                            $sql = "SELECT tid, tname FROM attachment_types ORDER BY tname";
                            $tres = query($sql); 
                            while ($trow = fetch_array($tres)) {
                                if (isset ($_GET['tid'])) {
                                    if ($_GET['tid'] == $trow[0]) {
                                        ?><option value="<?php echo $trow[0] ?>" Selected><?php echo $trow[1] ?></option><?php
                                    } else {
                                        ?><option value="<?php echo $trow[0] ?>"><?php echo $trow[1] ?></option><?php
                                    }
                                } else {
                                    ?><option value="<?php echo $trow[0] ?>"><?php echo $trow[1] ?></option><?php
                                }
                            }
                            free_result($tres); 
                            ?>
                        </select>
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Document Title *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="text" name="atitle" required="true" <?php if (isset($_GET['atitle'])) { ?>value="<?php echo $_GET['atitle'] ?>"<?php } ?> />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Document Description *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <input class="form-control" type="text" name="adesc" required="true" <?php if (isset($_GET['adesc'])) { ?>value="<?php echo $_GET['adesc'] ?>"<?php } ?> />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Attachment</label>
                <div class="col-sm-8"><input type="file" name="myfile" enctype="multipart/form-data"></div>
                </div>
                <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="EmployeeID" value="<?php echo $EmployeeID ?>">
                <input type="hidden" name="SubmitAdd201Attachment" value="1">
                <button type="submit" class="btn btn-success">Submit Attachment</button>
                </div>
            </div>
        </div>
    </form>
    </div>
    <?php

}

function View201Attachment($aid) {

    $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), DATE_FORMAT(ea.ddate, '%b %e, %Y'), at.tname, ea.atitle, ea.adesc
            FROM employees_attachments ea 
            INNER JOIN attachment_types at ON ea.tid = at.tid 
            INNER JOIN employees e ON ea.EmployeeID = e.EmployeeID 
            WHERE ea.aid = '$aid'";
    $res = query($sql); 
    $row = fetch_array($res); 
    free_result($res);

    ?>
    <div class="row">
    <div class="col-md-6">
      <?php
      if (isset ($_GET['Add201Attachment']) && $_GET['Add201Attachment'] == 1) {
        $message = '201 Attachment added into the system.'; 
        success_message($message); 
      }
      if (isset ($_GET['Edit201Attachment']) && $_GET['Edit201Attachment'] == 1) {
        $message = '201 Attachment updated in the system.'; 
        success_message($message); 
      }
      ?>
      <div class="card ">
        <div class="card-header card-header-icon card-header-success">
        <div class="card-icon">
            <i class="material-icons">info</i>
        </div>
        <h4 class="card-title">Attachment</h4>
        </div>
        <div class="card-body">

            <div class="row">
            <label class="col-sm-4 col-form-label">Employee </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $row[0] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Document Date</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[1] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Document Type </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[2] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Document Title</label>
            <div class="col-sm-8">
                <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[3] ?>" />
                </div>
            </div>
            </div>
            <div class="row">
            <label class="col-sm-4 col-form-label">Document Description </label>
            <div class="col-sm-8">
                <div class="form-group">
                <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[4] ?>" />
                </div>
            </div>
            </div>

        </div>
    </div>
    </div>
    <div class="col-md-6">
    <div class="card ">
        <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
            <div class="card-icon">
                <i class="material-icons">perm_identity</i>
            </div>
            <h4 class="card-title">Attachments</h4>
        </div>
        <div class="card-body">
        <?php
        $sql = "SELECT efile from attachments_files WHERE aid = '$aid'";
        $res = query($sql); 
        while($row = fetch_array($res)) {
            ?>
            <object data="../<?php echo $_SESSION['DirectoryName'] ?>/attachments/<?php echo $row[0] ?>" type="application/pdf" width="100%" height="600">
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
    </div>
    </div>
    <?php

}

function Edit201Attachment($aid) {

    $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), ea.ddate, ea.tid, ea.atitle, ea.adesc
            FROM employees_attachments ea INNER JOIN employees e ON ea.EmployeeID = e.EmployeeID 
            WHERE ea.aid = '$aid'";
    $res = query($sql); 
    $row = fetch_array($res); 
    free_result($res);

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
                    <i class="material-icons">info</i>
                </div>
                <h4 class="card-title">Update 201 Attachment</h4>
            </div>
            <div class="card-body">

                <div class="row">
                <label class="col-sm-4 col-form-label">Employee </label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $row[0] ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Document Date *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="date" name="ddate" required="true" value="<?php echo $row[1] ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Document Type *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <select class="custom-select" name="tid">
                            <option value="0">--- Select ---</option>
                            <?php
                            $sql = "SELECT tid, tname FROM attachment_types ORDER BY tname";
                            $tres = query($sql); 
                            while ($trow = fetch_array($tres)) {
                            if ($row[2] == $trow[0]) {
                                ?><option value="<?php echo $trow[0] ?>" Selected><?php echo $trow[1] ?></option><?php
                            } else {
                                ?><option value="<?php echo $trow[0] ?>"><?php echo $trow[1] ?></option><?php
                            }
                            }
                            free_result($tres); 
                            ?>
                        </select>
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Document Title *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="text" name="atitle" required="true" value="<?php echo $row[3] ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Document Description *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <input class="form-control" type="text" name="adesc" required="true" value="<?php echo $row[4] ?>" />
                    </div>
                </div>
                </div>
                <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="aid" value="<?php echo $aid ?>">
                <input type="hidden" name="SubmitEdit201Attachment" value="1">
                <button type="submit" class="btn btn-warning">Update Attachment</button>
                </div>
            </div>
        </div>
    </form>
    </div>
    <?php

}

function Delete201Attachment($aid) {

    $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), DATE_FORMAT(ea.ddate, '%b %e, %Y'), at.tname, ea.atitle, ea.adesc, af.efile
            FROM employees_attachments ea 
              INNER JOIN attachment_types at ON ea.tid = at.tid 
              INNER JOIN employees e ON ea.EmployeeID = e.EmployeeID 
              INNER JOIN attachments_files af ON ea.aid = af.aid
            WHERE ea.aid = '$aid'";
    $res = query($sql); 
    $row = fetch_array($res); 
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
                    <i class="material-icons">info</i>
                </div>
                <h4 class="card-title">Delete Attachment</h4>
            </div>
            <div class="card-body">

                <div class="row">
                <label class="col-sm-4 col-form-label">Employee </label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $row[0] ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Document Date</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[1] ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Document Type </label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[2] ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Document Title</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[3] ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Document Description </label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <input class="form-control" type="text" readonly value="&nbsp;<?php echo $row[4] ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Attachment </label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <object data="../<?php echo $_SESSION['DirectoryName'] ?>/attachments/<?php echo $row[5] ?>" type="application/pdf" width="100%" height="600">
                    <p><b>Example fallback content</b>: This browser does not support PDFs. Please download the PDF to view it: 
                    <a href="<?php echo $row[1] ?>">Download PDF</a>.</p>
                    </object>
                    </div>
                </div>
                </div>
                <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="aid" value="<?php echo $aid ?>">
                <input type="hidden" name="SubmitDelete201Attachment" value="1">
                <button type="submit" class="btn btn-danger">Delete Attachment</button>
                </div>
            </div>
        </div>
    </form>
    </div>
    <?php

}

function show_employment($EmployeeID) {
  // get information of employee
  $sql = "SELECT e.picture, e.EmployeeCode, CONCAT(e.LastName,', ',e.FirstName),
            d.DepartmentName, et.EmployeeTypeName, p.PositionName, TIME_FORMAT(wh.in1, '%h:%i %p'), 
            TIME_FORMAT(wh.out2, '%h:%i %p'), e.DailyRate, e.MonthlyRate, e.PayPeriod, 
            e.SSSPremium, e.HDMFPremium, e.PHICPremium, e.BIRTax, p.Overview, pds.sex, 
            e.TimeBased, wh.NumHrs, e.wdtype 
          FROM employees e 
            LEFT JOIN departments d ON e.DepartmentID = d.DepartmentID
            LEFT JOIN positions p ON e.PositionID = p.PositionID
            LEFT JOIN employees_types et ON e.EmployeeTypeID = et.EmployeeTypeID
            LEFT JOIN work_hours wh ON e.WorkSchedID = wh.WorkSchedID 
            LEFT JOIN employees_pds pds ON e.EmployeeID = pds.EmployeeID 
          WHERE e.EmployeeID = '$EmployeeID'";
  $res = query($sql); 
  $row = fetch_array($res); 
  free_result($res); 

  $sex = $row[16]; 

  if ($row[0] == NULL) {
    if ($sex == 'M') $epicture = 'male.jpg'; else $epicture = 'female.jpg';
  } else {
    $epicture = $row[0]; 
  }

  $daily_rate = $row[8]; 
  $monthly_rate = $row[9]; 
  $NumHrs = $row[18]; 
  // get the number of working days and description from server db
  $sql = "SELECT wddesc, wdays FROM working_days WHERE wdtype = '$row[19]' AND wdyear = YEAR(CURDATE())";
  $wd_res = query2($sql); $wd_row = fetch_array($wd_res); 
  $wddesc = $wd_row[0]; 
  $wdays = $wd_row[1]; 
  free_result($wd_res); 

  if ($row[17] == 1) { // time-based

    if ($daily_rate == 0.00 && $monthly_rate > 0.00) { 

      $salary = 'P'.number_format($monthly_rate, 2).' / month<br />P'.number_format((($monthly_rate * 12) / $wdays), 2).' / day<br />P'.number_format(((($monthly_rate * 12) / $wdays) / $NumHrs), 3).' / hour'; 

    } elseif ($daily_rate > 0.00 && $monthly_rate == 0.00) {

      $salary = 'P'.number_format($daily_rate, 2).' / day<br />P'.number_format(($daily_rate / $NumHrs), 3).' / hour'; 

    } elseif ($daily_rate == 0.00 && $monthly_rate == 0.00) {

      $salary = 0.00.' / month';

    }

  } else { // output-based 

    if ($daily_rate == 0.00 && $monthly_rate > 0.00) { 
      $salary = 'P'.number_format($monthly_rate, 2).' / month'; 
    } elseif ($daily_rate > 0.00 && $monthly_rate == 0.00) {
      $salary = 'P'.number_format($daily_rate, 2).' / day'; 
    } elseif ($daily_rate == 0.00 && $monthly_rate == 0.00) {
      $salary = 0.00.' / month';
    }

  }


  if ($row[10] == 1) { $pay_period = 'Monthly';
  } elseif ($row[10] == 2) { $pay_period = 'Bi-Monthly';
  } elseif ($row[10] == 3) { $pay_period = 'Weekly';
  } elseif ($row[10] == 4) { $pay_period = 'Daily';
  }

  ?>
  <br /><br />
  <div class="row">
    <div class="col-md-3">
      <div class="card card-profile">
        <div class="card-avatar">
          <a href="#pablo">
            <img class="img" src="../<?php echo $_SESSION['DirectoryName'] ?>/employees/<?php echo $epicture ?>" />
          </a>
        </div>
        <div class="card-body">
          <h6 class="card-category text-gray"><?php echo $row[5] ?></h6>
          <h4 class="card-title"><?php echo $row[2] ?></h4>
          <p class="card-description"><?php echo $row[15] ?></p>
          <div class="text-center">
            <?php
            if ($row[0] == '') {
              ?>
              <button class="btn btn-success btn-round btn-fab" rel="tooltip" data-placement="bottom" title="Add Picture">
                  <a class="text-white" href="hris.php?feature=AddEmployeePhoto&EmployeeID=<?php echo $EmployeeID ?>"><i class="material-icons">add_a_photo</i></a>
              </button>
              <?php
            } else {
              ?>
              <button class="btn btn-danger btn-round btn-fab" rel="tooltip" data-placement="bottom" title="Delete Picture">
                  <a class="text-white" href="hris.php?feature=DeleteEmployeePhoto&EmployeeID=<?php echo $EmployeeID ?>"><i class="material-icons">no_photography</i></a>
              </button>
              <?php
            }
            ?>
            &nbsp; &nbsp;
            <button class="btn btn-warning btn-round btn-fab" rel="tooltip" data-placement="bottom" title="Edit Employee">
                <a class="text-white" href="hris.php?feature=EditEmployee&EmployeeID=<?php echo $EmployeeID ?>"><i class="material-icons">edit</i></a>
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-9">
      <div class="card">
        <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
          <div class="card-icon">
            <i class="material-icons">perm_identity</i>
          </div>
          <h4 class="card-title">Employment Details</h4>
        </div>
        <div class="card-body">

          <div class="material-datatables">
            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
              <tbody>
                <tr>
                  <td width="20%">Employee #</td>
                  <td width="30%"><b><?php echo $row[1] ?></b></td>
                  <td width="20%">Department</td>
                  <td width="30%"><b><?php echo $row[3] ?></b></td>
                </tr>
                <tr>
                  <td>Name</td>
                  <td><b><?php echo $row[2] ?></b></td>
                  <td>Position</td>
                  <td><b><?php echo $row[5] ?></b></td>
                </tr>
                <tr>
                  <td>Employment Status</td>
                  <td><b><?php echo $row[4] ?></b></td>
                  <td>Work Hours</td>
                  <td><b><?php echo $row[6].'</b> to <b>'.$row[7] ?></b></td>
                </tr>
                <tr>
                  <td>Salary</td>
                  <td><b><?php echo $salary ?></b></td>
                  <td>Withhold BIR Tax</td>
                  <td><b><?php echo $row[14] == 1 ? 'Yes' : 'No' ?></b></td>
                </tr>
                <tr>
                  <td>Time & Attendance</td>
                  <td><b><?php echo $row[17] == 1 ? 'Yes' : 'Output-based' ?></b></td>
                  <td>Withhold SSS Premium</td>
                  <td><b><?php echo $row[11] == 1 ? 'Yes' : 'No' ?></b></td>
                </tr>
                <tr>
                  <td>Pay Period</td>
                  <td><b><?php echo $pay_period ?></b></td>
                  <td>Withhold PagIbig Premium</td>
                  <td><b><?php echo $row[12] == 1 ? 'Yes' : 'No' ?></b></td>
                </tr>
                <tr>
                  <td>Working Days in a Year</td>
                  <td><b><?php echo $wd_row[1].' days<br /><i>'.$wd_row[0].'</i>' ?></b></td>
                  <td>Withhold PhilHealth Premium</td>
                  <td><b><?php echo $row[13] == 1 ? 'Yes' : 'No' ?></b></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-3">
    </div>
    <div class="col-md-9">
      <div class="card">
        <div class="card-header card-header-icon card-header-<?php echo $_SESSION['tbl_header'] ?>">
          <div class="card-icon">
            <i class="material-icons">history</i>
          </div>
          <h4 class="card-title">Employment History</h4>
        </div>
        <div class="card-body">
          <div class="material-datatables">
            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
              <thead>
                <tr>
                  <th width="20%">Type</th>
                  <th width="20%">From</th>
                  <th width="20%">To</th>
                  <th width="20%">Updated By</th>
                  <th width="20%">Date Updated</th>
                </tr>
              </thead>
              <tfoot>
                <tr>
                  <th>Type</th>
                  <th>From</th>
                  <th>To</th>
                  <th>Updated By</th>
                  <th>Date Updated</th>
                </tr>
              </tfoot>
              <tbody>
                <?php
                $sql = "SELECT h.htype, h.details1, h.details2, 
                          CONCAT(u.LastName,', ',u.FirstName), DATE_FORMAT(h.UserDTime, '%b %e, %Y %h:%i %p')
                        FROM employees_histories h INNER JOIN users u ON h.UserID = u.UserID
                        WHERE h.EmployeeID = '$EmployeeID'
                        ORDER BY h.UserDTime DESC";
                $res = query($sql); 
                while ($row = fetch_array($res)) {
                  if ($row[0] == 1) { $type = 'Join Date'; 
                  } elseif ($row[0] == 2) { $type = 'Employment Status'; 
                  } elseif ($row[0] == 3) { $type = 'Position'; 
                  } elseif ($row[0] == 4) { $type = 'Department'; 
                  } elseif ($row[0] == 5) { $type = 'Salary'; 
                  } elseif ($row[0] == 6) { $type = 'Disciplinary'; 
                  }
                  ?>
                  <tr>
                    <td><?php echo $type ?></td>
                    <td><?php echo $row[1] ?></td>
                    <td><?php echo $row[2] ?></td>
                    <td><?php echo $row[3] ?></td>
                    <td><?php echo $row[4] ?></td>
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

function show_info($EmployeeID) {
  $sql = "SELECT e.LastName, CONCAT(p.st_addr,', ',p.brgy_addr,', ',p.city_addr), 
            e.FirstName, e.MiddleName, p.perm_addr, e.ExtensionName, p.sex, 
            p.tel_no, DATE_FORMAT(p.bdate, '%m/%d/%Y'), p.cp_no, p.bplace, p.tin, 
            p.civil_stat, p.gsis_id, p.citizenship, p.sss_id, p.height, p.philhealth, 
            p.weight, p.pagibig, p.blood_type, p.prc_num, p.email, p.cse_num, p.facebook, p.linkedin
          FROM employees_pds p 
            INNER JOIN employees e ON p.EmployeeID = e.EmployeeID
          WHERE e.EmployeeID = '$EmployeeID'";
  $pds_res = query($sql); 
  $pds_num = num_rows($pds_res); 

  if ($pds_num > 0) {
    $pds_row = fetch_array($pds_res); 
    $LastName = $pds_row[0]; 
    $res_addr = $pds_row[1]; 
    $FirstName = $pds_row[2]; 
    $MiddleName = $pds_row[3]; 
    $perm_addr = $pds_row[4]; 
    $ExtensionName = $pds_row[5]; 
    $sex = $pds_row[6]; 
    $tel_no = $pds_row[7]; 
    $bdate = $pds_row[8]; 
    $cp_no = $pds_row[9]; 
    $bplace = $pds_row[10]; 
    $tin = $pds_row[11]; 
    $civil_stat = $pds_row[12]; 
    $gsis_id = $pds_row[13]; 
    $citizenship = $pds_row[14]; 
    $sss_id = $pds_row[15]; 
    $height = $pds_row[16]; 
    $philhealth = $pds_row[17]; 
    $weight = $pds_row[18]; 
    $pagibig = $pds_row[19]; 
    $blood_type = $pds_row[20]; 
    $prc_num = $pds_row[21]; 
    $email = $pds_row[22]; 
    $cse_num = $pds_row[23]; 
    $facebook = $pds_row[24]; 
    $linkedin = $pds_row[25]; 
    
    ?>
    <div class="row">
      &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
      <button class="btn btn-warning btn-round">
        <a class="text-white" href="hris.php?feature=EditEmployeePDS&EmployeeID=<?php echo $EmployeeID ?>"><i class="material-icons">edit</i> Update Information</a>
      </button>
    </div>
    <?php    
  } else {
    $LastName = '';
    $res_addr = ''; 
    $FirstName = ''; 
    $MiddleName = ''; 
    $perm_addr = ''; 
    $ExtensionName = ''; 
    $sex = ''; 
    $tel_no = ''; 
    $bdate = ''; 
    $cp_no = ''; 
    $bplace = ''; 
    $tin = ''; 
    $civil_stat = ''; 
    $gsis_id = ''; 
    $citizenship = ''; 
    $sss_id = ''; 
    $height = ''; 
    $philhealth = ''; 
    $weight = ''; 
    $pagibig = ''; 
    $blood_type = ''; 
    $prc_num = ''; 
    $email = ''; 
    $cse_num = ''; 
    $facebook = ''; 
    $linkedin = ''; 

    ?>
    <div class="row">
      &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
      <button class="btn btn-success btn-round">
      <a class="text-white" href="hris.php?feature=AddEmployeePDS&EmployeeID=<?php echo $EmployeeID ?>"><i class="fa fa-plus"></i> Add Information</a>
      </button>
    </div>
    <?php    
  }
  ?>
  <div class="col-md-12">
    <div class="card">
      <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
        <div class="card-icon">
          <i class="material-icons">info</i>
        </div>
        <h4 class="card-title">Personal Information</h4>
      </div>
      <div class="card-body">
        <div class="material-datatables">
          <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
            <tbody>
              <tr>
                <td width="15%">Last Name</td>
                <td width="30%"><b><?php echo $LastName ?></b></td>
                <td width="15%">Residencial Address</td>
                <td width="40%" rowspan="2"><b><?php echo $res_addr ?></b></td>
              </tr>
              <tr>
                <td>First Name</td>
                <td><b><?php echo $FirstName ?></b></td>
                <td></td>
              </tr>
              <tr>
                <td>Middle Name</td>
                <td><b><?php echo $MiddleName ?></b></td>
                <td>Permanent Address</td>
                <td rowspan="2"><b><?php echo $perm_addr ?></b></td>
              </tr>
              <tr>
                <td>Extension Name</td>
                <td><b><?php echo $ExtensionName ?></b></td>
                <td></td>
              </tr>
              <tr>
                <td>Sex</td>
                <td><b><?php 
                  if ($sex == 'M') { echo 'Male';
                  } elseif ($sex == 'F') { echo 'Female';
                  }
                  ?></b></td>
                <td>Telephone Number</td>
                <td><b><?php echo $tel_no ?></b></td>
              </tr>
              <tr>
                <td>Birthdate</td>
                <td><b><?php echo $bdate ?></b></td>
                <td>Mobile Number</td>
                <td><b><?php echo $cp_no ?></b></td>
              </tr>
              <tr>
                <td>Birth Place</td>
                <td><b><?php echo $bplace ?></b></td>
                <td>T.I.N.</td>
                <td><b><?php echo $tin ?></b></td>
              </tr>
              <tr>
                <td>Civil Status</td>
                <td><b><?php 
                  if ($civil_stat == 1) { echo 'Single';
                  } elseif ($civil_stat == 2) { echo 'Married';
                  } elseif ($civil_stat == 3) { echo 'Separated';
                  } elseif ($civil_stat == 4) { echo 'Widowed';
                  } ?></b></td>
                <td>SSS ID No.</td>
                <td><b><?php echo $sss_id ?></b></td>
              </tr>
              <tr>
                <td>Citizenship</td>
                <td><b><?php echo $citizenship ?></b></td>
                <td>PhilHealth ID No.</td>
                <td><b><?php echo $philhealth ?></b></td>
              </tr>
              <tr>
                <td>Height</td>
                <td><b><?php echo $height ?></b></td>
                <td>PagIbig ID No.</td>
                <td><b><?php echo $pagibig ?></b></td>
              </tr>
              <tr>
                <td>Weight</td>
                <td><b><?php echo $weight ?></b></td>
                <td>PRC ID No.</td>
                <td><b><?php echo $prc_num ?></b></td>
              </tr>
              <tr>
                <td>Blood Type</td>
                <td><b><?php echo $blood_type ?></b></td>
                <td>Civil Service ID No.</td>
                <td><b><?php echo $cse_num ?></b></td>
              </tr>
              <tr>
                <td>Email</td>
                <td><b><?php echo $email ?></b></td>
                <td>GSIS ID No. (<i>if any</i>)</td>
                <td><b><?php echo $gsis_id ?></b></td>
              </tr>
              <tr>
                <td>Facebook Link</td>
                <td><a href="<?php echo $facebook ?>"><?php echo $facebook ?></a></td>
                <td>LinkedIn Link</td>
                <td><a href="<?php echo $linkedin ?>"><?php echo $linkedin ?></a></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>


  <br />
  <?php
  $sql = "SELECT * FROM employees_families WHERE EmployeeID = '$EmployeeID'";
  $fres = query($sql); 
  $fnum = num_rows($fres); 

  if ($fnum > 0) {
    $frow = fetch_array($fres); 
    $s_lname = $frow[2]; 
    $s_mname = $frow[3]; 
    $s_fname = $frow[4]; 
    $s_ename = $frow[5]; 
    $s_bdate = $frow[6]; 
    $s_bplace = $frow[7]; 
    $s_occupation = $frow[8]; 
    $s_employer = $frow[9]; 
    $s_employer_addr = $frow[10]; 
    $s_employer_num = $frow[11]; 
    $f_lname = $frow[12]; 
    $f_fname = $frow[13]; 
    $f_mname = $frow[14]; 
    $f_ename = $frow[15]; 
    $m_lname = $frow[16]; 
    $m_fname = $frow[17]; 
    $m_mname = $frow[18]; 
    $m_ename = $frow[19]; 
    ?>
    <div class="row">
      &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
      <button class="btn btn-warning btn-round">
      <a class="text-white" href="hris.php?feature=EditFamilyBackground&EmployeeID=<?php echo $EmployeeID ?>"><i class="fa fa-pencil"></i> Update Family Background</a>
      </button>
    </div>
    <?php
  } else {
    $s_lname = ''; 
    $s_mname = ''; 
    $s_fname = ''; 
    $s_ename = ''; 
    $s_bdate = ''; 
    $s_bplace = ''; 
    $s_occupation = ''; 
    $s_employer = ''; 
    $s_employer_addr = ''; 
    $s_employer_num = ''; 
    $f_lname = ''; 
    $f_fname = ''; 
    $f_mname = ''; 
    $f_ename = ''; 
    $m_lname = ''; 
    $m_fname = ''; 
    $m_mname = ''; 
    $m_ename = ''; 
    ?>
    <div class="row">
      &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
      <button class="btn btn-success btn-round">
      <a class="text-white" href="hris.php?feature=AddFamilyBackground&EmployeeID=<?php echo $EmployeeID ?>"><i class="fa fa-plus"></i> Add Family Background</a>
      </button>
    </div>
    <?php
  }
  free_result($fres); 
  ?>
  <div class="col-md-12">
    <div class="card">
      <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
        <div class="card-icon">
          <i class="material-icons">family_restroom</i>
        </div>
        <h4 class="card-title">Family Background</h4>
      </div>
      <div class="card-body">
        <div class="material-datatables">
          <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
            <tbody>
              <tr>
                <td width="20%">Spouse's Surname</td>
                <td width="30%"><b><?php echo $s_lname ?></b></td>
                <td width="20%">Spouse's First Name</td>
                <td width="30%"><b><?php echo $s_fname ?></b></td>
              </tr>
              <tr>
                <td>Spouse's Middle Name</td>
                <td><b><?php echo $s_mname ?></b></td>
                <td>Spouse's Name Extension</td>
                <td><b><?php echo $s_ename ?></b></td>
              </tr>
              <tr>
                <td>Spouse's Birthdate</td>
                <td><b><?php echo $s_bdate ?></b></td>
                <td>Spouse's Birth Place</td>
                <td><b><?php echo $s_bplace ?></b></td>
              </tr>
              <tr>
                <td>Spouse's Employer</td>
                <td><b><?php echo $s_employer ?></b></td>
                <td>Spouse's Occupation</td>
                <td><b><?php echo $s_occupation ?></b></td>
              </tr>
              <tr>
                <td>Employer's Address</td>
                <td><b><?php echo $s_employer_addr ?></b></td>
                <td>Telephone No.</td>
                <td><b><?php echo $s_employer_num ?></b></td>
              </tr>
              
              <tr>
                <td>Father's Surname</td>
                <td><b><?php echo $f_lname ?></b></td>
                <td>Father's First Name</td>
                <td><b><?php echo $f_fname ?></b></td>
              </tr>
              <tr>
                <td>Father's Middle Name</td>
                <td><b><?php echo $f_mname ?></b></td>
                <td>Father's Name Extension</td>
                <td><b><?php echo $f_ename ?></b></td>
              </tr>
              
              <tr>
                <td>Mother's Surname</td>
                <td><b><?php echo $m_lname ?></b></td>
                <td>Mother's First Name</td>
                <td><b><?php echo $m_fname ?></b></td>
              </tr>
              <tr>
                <td>Mother's Middle Name</td>
                <td><b><?php echo $m_mname ?></b></td>
                <td>Mother's Extension Name</td>
                <td><b><?php echo $m_ename ?></b></td>
              </tr>
              </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>


  <br />
  <div class="col-md-12">
    <div class="card">
      <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
        <div class="card-icon">
          <i class="material-icons">school</i>
        </div>
        <h4 class="card-title">Educational Background</h4>
      </div>
      <div class="card-body">
        <div class="material-datatables">
          <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
            <thead>
              <tr>
                <th rowspan="2" width="07%"></th>
                <th rowspan="2" width="12%">Level</th>
                <th rowspan="2" width="25%">Name of School</th>
                <th rowspan="2" width="16%">Degree/Course</th>
                <th colspan="2">Period</th>
                <th rowspan="2" width="10%">Highest Level /<br />Units Earned</th>
                <th rowspan="2" width="06%">Year Graduated</th>
                <th rowspan="2" width="12%">Scholarship /<br />Honors Received</th>
              </tr>
              <tr>
                <th width="06%">From</th>
                <th width="06%">To</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT *
                      FROM employees_schools
                      WHERE EmployeeID = '$EmployeeID' AND slevel = 1";
              $s1_res = query($sql); 
              $s1_num = num_rows($s1_res);
              $s1_row = fetch_array($s1_res); 
              ?>
              <tr>
                <td class="td-actions text-center">
                  <?php
                    if ($s1_num > 0) {
                      ?>
                      <button type="button" rel="tooltip" title="Update Employee" class="btn btn-warning btn-link">
                        <a class="text-warning" href="hris.php?feature=EditEducation&sid=<?php echo $s1_row[0] ?>"><i class="material-icons">edit</i></a>
                      </button>
                      <button type="button" rel="tooltip" title="Delete Employee" class="btn btn-danger btn-link">
                        <a class="text-danger" href="hris.php?feature=DeleteEducation&sid=<?php echo $s1_row[0] ?>"><i class="material-icons">delete</i></a>
                      </button>
                      <?php
                    } else {
                      ?>
                      <button type="button" rel="tooltip" title="Update Employee" class="btn btn-success btn-link">
                        <a class="text-success" href="hris.php?feature=AddEducation&EmployeeID=<?php echo $EmployeeID ?>&slevel=1"><i class="material-icons">add</i></a>
                      </button>
                      <?php
                    }
                  ?>
                </td>
                <td>Elementary</td>
                  <?php
                  if ($s1_num > 0) {
                    ?>
                    <td><?php echo $s1_row[3] ?></td>
                    <td><?php echo $s1_row[4] ?></td>
                    <td><?php echo $s1_row[5] ?></td>
                    <td><?php echo $s1_row[6] ?></td>
                    <td><?php echo $s1_row[7] ?></td>
                    <td><?php echo $s1_row[8] ?></td>
                    <td><?php echo $s1_row[9] ?></td>
                    <?php
                  } else {
                    ?>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <?php
                  }
                  ?>
              </tr>
              <?php
              $sql = "SELECT *
                      FROM employees_schools
                      WHERE EmployeeID = '$EmployeeID' AND slevel = 2";
              $s2_res = query($sql); 
              $s2_num = num_rows($s2_res);
              $s2_row = fetch_array($s2_res); 
              ?>
              <tr>
                <td class="td-actions text-center">
                  <?php
                    if ($s2_num > 0) {
                      ?>
                      <button type="button" rel="tooltip" title="Update Employee" class="btn btn-warning btn-link">
                        <a class="text-warning" href="hris.php?feature=EditEducation&sid=<?php echo $s1_row[0] ?>"><i class="material-icons">edit</i></a>
                      </button>
                      <button type="button" rel="tooltip" title="Delete Employee" class="btn btn-danger btn-link">
                        <a class="text-danger" href="hris.php?feature=DeleteEducation&sid=<?php echo $s1_row[0] ?>"><i class="material-icons">delete</i></a>
                      </button>
                      <?php
                    } else {
                      ?>
                      <button type="button" rel="tooltip" title="Update Employee" class="btn btn-success btn-link">
                        <a class="text-success" href="hris.php?feature=AddEducation&EmployeeID=<?php echo $EmployeeID ?>&slevel=2"><i class="material-icons">add</i></a>
                      </button>
                      <?php
                    }
                  ?>
                </td>
                <td>Secondary</td>
                  <?php
                  if ($s2_num > 0) {
                    ?>
                    <td><?php echo $s2_row[3] ?></td>
                    <td><?php echo $s2_row[4] ?></td>
                    <td><?php echo $s2_row[5] ?></td>
                    <td><?php echo $s2_row[6] ?></td>
                    <td><?php echo $s2_row[7] ?></td>
                    <td><?php echo $s2_row[8] ?></td>
                    <td><?php echo $s2_row[9] ?></td>
                    <?php
                  } else {
                    ?>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <?php
                  }
                  ?>
              </tr>
              <?php
              $sql = "SELECT *
                      FROM employees_schools
                      WHERE EmployeeID = '$EmployeeID' AND slevel = 3";
              $s3_res = query($sql); 
              $s3_num = num_rows($s3_res);
              $s3_row = fetch_array($s3_res); 
              ?>
              <tr>
                <td class="td-actions text-center">
                  <?php
                    if ($s3_num > 0) {
                      ?>
                      <button type="button" rel="tooltip" title="Update Employee" class="btn btn-warning btn-link">
                        <a class="text-warning" href="hris.php?feature=EditEducation&sid=<?php echo $s3_row[0] ?>"><i class="material-icons">edit</i></a>
                      </button>
                      <button type="button" rel="tooltip" title="Delete Employee" class="btn btn-danger btn-link">
                        <a class="text-danger" href="hris.php?feature=DeleteEducation&sid=<?php echo $s3_row[0] ?>"><i class="material-icons">delete</i></a>
                      </button>
                      <?php
                    } else {
                      ?>
                      <button type="button" rel="tooltip" title="Update Employee" class="btn btn-success btn-link">
                        <a class="text-success" href="hris.php?feature=AddEducation&EmployeeID=<?php echo $EmployeeID ?>&slevel=3"><i class="material-icons">add</i></a>
                      </button>
                      <?php
                    }
                  ?>
                </td>
                <td>Vocational / Trade</td>
                  <?php
                  if ($s3_num > 0) {
                    ?>
                    <td><?php echo $s3_row[3] ?></td>
                    <td><?php echo $s3_row[4] ?></td>
                    <td><?php echo $s3_row[5] ?></td>
                    <td><?php echo $s3_row[6] ?></td>
                    <td><?php echo $s3_row[7] ?></td>
                    <td><?php echo $s3_row[8] ?></td>
                    <td><?php echo $s3_row[9] ?></td>
                    <?php
                  } else {
                    ?>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <?php
                  }
                  ?>
              </tr>
              <?php
              $sql = "SELECT *
                      FROM employees_schools
                      WHERE EmployeeID = '$EmployeeID' AND slevel = 4";
              $s4_res = query($sql); 
              $s4_num = num_rows($s4_res);
              $s4_row = fetch_array($s4_res); 
              ?>
              <tr>
                <td class="td-actions text-center">
                  <?php
                    if ($s4_num > 0) {
                      ?>
                      <button type="button" rel="tooltip" title="Update Employee" class="btn btn-warning btn-link">
                        <a class="text-warning" href="hris.php?feature=EditEducation&sid=<?php echo $s4_row[0] ?>"><i class="material-icons">edit</i></a>
                      </button>
                      <button type="button" rel="tooltip" title="Delete Employee" class="btn btn-danger btn-link">
                        <a class="text-danger" href="hris.php?feature=DeleteEducation&sid=<?php echo $s4_row[0] ?>"><i class="material-icons">delete</i></a>
                      </button>
                      <?php
                    } else {
                      ?>
                      <button type="button" rel="tooltip" title="Update Employee" class="btn btn-success btn-link">
                        <a class="text-success" href="hris.php?feature=AddEducation&EmployeeID=<?php echo $EmployeeID ?>&slevel=4"><i class="material-icons">add</i></a>
                      </button>
                      <?php
                    }
                  ?>
                </td>
                <td>College</td>
                  <?php
                  if ($s4_num > 0) {
                    ?>
                    <td><?php echo $s4_row[3] ?></td>
                    <td><?php echo $s4_row[4] ?></td>
                    <td><?php echo $s4_row[5] ?></td>
                    <td><?php echo $s4_row[6] ?></td>
                    <td><?php echo $s4_row[7] ?></td>
                    <td><?php echo $s4_row[8] ?></td>
                    <td><?php echo $s4_row[9] ?></td>
                    <?php
                  } else {
                    ?>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <?php
                  }
                  ?>
              </tr>
              <?php
              $sql = "SELECT *
                      FROM employees_schools
                      WHERE EmployeeID = '$EmployeeID' AND slevel = 5";
              $s5_res = query($sql); 
              $s5_num = num_rows($s5_res);
              $s5_row = fetch_array($s5_res); 
              ?>
              <tr>
                <td class="td-actions text-center">
                  <?php
                    if ($s5_num > 0) {
                      ?>
                      <button type="button" rel="tooltip" title="Update Employee" class="btn btn-warning btn-link">
                        <a class="text-warning" href="hris.php?feature=EditEducation&sid=<?php echo $s5_row[0] ?>"><i class="material-icons">edit</i></a>
                      </button>
                      <button type="button" rel="tooltip" title="Delete Employee" class="btn btn-danger btn-link">
                        <a class="text-danger" href="hris.php?feature=DeleteEducation&sid=<?php echo $s5_row[0] ?>"><i class="material-icons">delete</i></a>
                      </button>
                      <?php
                    } else {
                      ?>
                      <button type="button" rel="tooltip" title="Update Employee" class="btn btn-success btn-link">
                        <a class="text-success" href="hris.php?feature=AddEducation&EmployeeID=<?php echo $EmployeeID ?>&slevel=5"><i class="material-icons">add</i></a>
                      </button>
                      <?php
                    }
                  ?>
                </td>
                <td>Master's Degree</td>
                  <?php
                  if ($s5_num > 0) {
                    ?>
                    <td><?php echo $s5_row[3] ?></td>
                    <td><?php echo $s5_row[4] ?></td>
                    <td><?php echo $s5_row[5] ?></td>
                    <td><?php echo $s5_row[6] ?></td>
                    <td><?php echo $s5_row[7] ?></td>
                    <td><?php echo $s5_row[8] ?></td>
                    <td><?php echo $s5_row[9] ?></td>
                    <?php
                  } else {
                    ?>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <?php
                  }
                  ?>
              </tr>
              <?php
              $sql = "SELECT *
                      FROM employees_schools
                      WHERE EmployeeID = '$EmployeeID' AND slevel = 6";
              $s6_res = query($sql); 
              $s6_num = num_rows($s6_res);
              $s6_row = fetch_array($s6_res); 
              ?>
              <tr>
                <td class="td-actions text-center">
                  <?php
                    if ($s6_num > 0) {
                      ?>
                      <button type="button" rel="tooltip" title="Update Employee" class="btn btn-warning btn-link">
                        <a class="text-warning" href="hris.php?feature=EditEducation&sid=<?php echo $s6_row[0] ?>"><i class="material-icons">edit</i></a>
                      </button>
                      <button type="button" rel="tooltip" title="Delete Employee" class="btn btn-danger btn-link">
                        <a class="text-danger" href="hris.php?feature=DeleteEducation&sid=<?php echo $s6_row[0] ?>"><i class="material-icons">delete</i></a>
                      </button>
                      <?php
                    } else {
                      ?>
                      <button type="button" rel="tooltip" title="Update Employee" class="btn btn-success btn-link">
                        <a class="text-success" href="hris.php?feature=AddEducation&EmployeeID=<?php echo $EmployeeID ?>&slevel=6"><i class="material-icons">add</i></a>
                      </button>
                      <?php
                    }
                  ?>
                </td>
                <td>Master's Degree</td>
                  <?php
                  if ($s6_num > 0) {
                    ?>
                    <td><?php echo $s6_row[3] ?></td>
                    <td><?php echo $s6_row[4] ?></td>
                    <td><?php echo $s6_row[5] ?></td>
                    <td><?php echo $s6_row[6] ?></td>
                    <td><?php echo $s6_row[7] ?></td>
                    <td><?php echo $s6_row[8] ?></td>
                    <td><?php echo $s6_row[9] ?></td>
                    <?php
                  } else {
                    ?>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <?php
                  }
                  ?>
              </tr>

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>


  <br />
  <div class="row">
    <div class="col-md-6">
      <div class="row">
        &nbsp; &nbsp; &nbsp; &nbsp; 
        <button class="btn btn-success btn-round">
          <a class="text-white" href="hris.php?feature=AddDependent&EmployeeID=<?php echo $EmployeeID ?>"><i class="material-icons">add</i> Add Dependent</a>
        </button>
      </div>
      <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
          <div class="card-icon">
            <i class="material-icons">escalator_warning</i>
          </div>
          <h4 class="card-title">Dependents</h4>
        </div>
        <div class="card-body">
          <div class="material-datatables">
            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">

              <thead>
                <tr>
                  <th width="15%"></th>
                  <th width="22%">Name</th>
                  <th width="20%">Relationship</th>
                  <th width="20%">Birth Date</th>
                  <th width="20%">Birth Place</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT did, dname, relationship, DATE_FORMAT(bdate, '%m/%d/%Y'), bplace
                        FROM employees_dependents 
                        WHERE EmployeeID = '$EmployeeID'";
                $depend_res = query($sql); 
                while ($depend_row = fetch_array($depend_res)) {
                  ?>
                  <tr>
                    <td class="td-actions text-center">

                      <button type="button" rel="tooltip" title="Edit Dependent" class="btn btn-warning btn-link">
                        <a class="text-warning" href="hris.php?feature=EditDependent&did=<?php echo $depend_row[0] ?>"><i class="material-icons">edit</i></a>
                      </button>
                      <button type="button" rel="tooltip" title="Delete Dependent" class="btn btn-danger btn-link">
                        <a class="text-danger" href="hris.php?feature=DeleteDependent&did=<?php echo $depend_row[0] ?>"><i class="material-icons">delete</i></a>
                      </button>

                    </td>
                    <td><?php echo $depend_row[1] ?></td>
                    <td><?php echo $depend_row[2] ?></td>
                    <td class="text-center"><?php echo $depend_row[3] ?></td>
                    <td><?php echo $depend_row[4] ?></td>
                  </tr>
                  <?php
                }
                free_result($depend_res); 
                ?>
               </tbody>

            
            </table>
          </div>
        </div>
      </div>
    </div>
    <?php
    $sql = "SELECT * FROM employees_emergency WHERE EmployeeID = '$EmployeeID'";
    $ee_res = query($sql); 
    $ee_num = num_rows($ee_res); 

    if ($ee_num > 0) {
      $ee_row = fetch_array($ee_res); 
      $cname = $ee_row[2];
      $relationship = $ee_row[3];
      $address = $ee_row[4];
      $tel_no = $ee_row[5];
    } else {
      $cname = '';
      $relationship = '';
      $address = '';
      $tel_no = '';
    }
    free_result($ee_res); 
    ?>
    <div class="col-md-6">
      <?php
      $sql = "SELECT * FROM employees_emergency WHERE EmployeeID = '$EmployeeID'";
      $ee_res = query($sql); 
      $ee_num = num_rows($ee_res); 
      $ee_row = fetch_array($ee_res); 
      free_result($ee_res); 

      if ($ee_num > 0) {
        ?>
        <div class="row">
          &nbsp; &nbsp; &nbsp; &nbsp; 
          <button class="btn btn-warning btn-round">
            <a class="text-white" href="hris.php?feature=EditEmergencyContact&EmployeeID=<?php echo $EmployeeID ?>"><i class="material-icons">edit</i> Update Contact Person</a>
          </button>
        </div>
        <?php        
      } else {
        ?>
        <div class="row">
          &nbsp; &nbsp; &nbsp; &nbsp; 
          <button class="btn btn-success btn-round">
            <a class="text-white" href="hris.php?feature=AddEmergencyContact&EmployeeID=<?php echo $EmployeeID ?>"><i class="material-icons">add</i> Add Contact Person</a>
          </button>
        </div>
        <?php        
      }
      ?>
      <div class="card">
        <div class="card-header card-header-danger card-header-icon">
          <div class="card-icon">
            <i class="material-icons">notifications_active</i>
          </div>
          <h4 class="card-title">In Case of Emergency</h4>
        </div>
        <div class="card-body">
          <div class="material-datatables">
            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
              <tbody>
                <tr>
                  <td width="25%">Name</td>
                  <td width="75%"><?php echo $cname ?></td>
                </tr>
                <tr>
                  <td>Contact #</td>
                  <td><?php echo $tel_no ?></td>
                </tr>
                <tr>
                  <td>Relationship</td>
                  <td><?php echo $relationship ?></td>
                 </tr>
                <tr>
                  <td>Address</td>
                  <td><?php echo $address ?></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php
}

function show_experience($EmployeeID) {
  ?>
  <div class="col-md-12">
    <div class="row">
      &nbsp; &nbsp; &nbsp; &nbsp; 
      <button class="btn btn-success btn-round">
      <a class="text-white" href="hris.php?feature=AddWorkExperience&EmployeeID=<?php echo $EmployeeID ?>"><i class="fa fa-plus"></i> Add Experience</a>
      </button>
    </div>
    <div class="card">
      <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
        <div class="card-icon">
          <i class="material-icons">work</i>
        </div>
        <h4 class="card-title">Work Experience</h4>
      </div>
      <div class="card-body">
        <div class="material-datatables">
          <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">

            <thead>
              <tr>
                <th rowspan="2" width="09%"></th>
                <th colspan="2">Inclusive Dates</th>
                <th rowspan="2" width="27%">Position / Title</th>
                <th rowspan="2" width="28%">Agency / Company</th>
                <th rowspan="2" width="08%">Salary</th>
                <th rowspan="2" width="12%">Status</th>
              </tr>
              <tr>
                <th width="08%">From</th>
                <th width="08%">To</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 1; 
              $sql = "SELECT eeid, DATE_FORMAT(estart, '%m/%d/%Y'), DATE_FORMAT(eend, '%m/%d/%Y'), 
                        position, company, salary, CONCAT(sgrade,'-',sstep), status
                      FROM employees_experiences
                      WHERE EmployeeID = '$EmployeeID'";
              $res = query($sql); 
              while ($row = fetch_array($res)) {
                ?>
                <tr>
                  <td class="td-actions text-center">

                      <button type="button" rel="tooltip" title="Update Experience" class="btn btn-warning btn-link">
                          <a class="text-warning" href="hris.php?feature=EditWorkExperience&eeid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                      </button>
                      <button type="button" rel="tooltip" title="Delete Experience" class="btn btn-danger btn-link">
                        <a class="text-danger" href="hris.php?feature=DeleteWorkExperience&eeid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                      </button>

                  </td>
                  <td class="text-center"><?php echo $row[1] ?></td>
                  <td class="text-center"><?php echo $row[2] ?></td>
                  <td><?php echo $row[3] ?></td>
                  <td><?php echo $row[4] ?></td>
                  <td class="text-right"><?php echo number_format($row[5], 2) ?></td>
                  <td class="text-center"><?php echo $row[7] ?></td>
                </tr>
                <?php
                $i++; 
              }
              free_result($res); 
              if ($i<11) {
                for ($j=$i; $j<11; $j++) {
                  ?>
                  <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                  </tr>
                  <?php
                }
              }
              ?>
            </tbody>


          </table>
        </div>
      </div>
    </div>
  </div>

  <br />
  <div class="col-md-12">
    <div class="row">
      &nbsp; &nbsp; &nbsp; &nbsp; 
      <button class="btn btn-success btn-round">
      <a class="text-white" href="hris.php?feature=AddTraining&EmployeeID=<?php echo $EmployeeID ?>"><i class="fa fa-plus"></i> Add Training</a>
      </button>
    </div>
    <div class="card">
      <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
        <div class="card-icon">
          <i class="material-icons">book</i>
        </div>
        <h4 class="card-title">Learning & Development / Trainings</h4>
      </div>
      <div class="card-body">
        <div class="material-datatables">
          <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">

            <thead>
              <tr>
                <th rowspan="2" width="07%"></th>
                <th rowspan="2" width="37%">Title of Learning & Development / Training</th>
                <th colspan="2">Inclusive Dates</th>
                <th rowspan="2" width="08%">Hours</th>
                <th rowspan="2" width="12%">Type of L&D</th>
                <th rowspan="2" width="20%">Sponsored By</th>
              </tr>
              <tr>
                <th rowspan="2" width="08%">From</th>
                <th rowspan="2" width="08%">To</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 1; 
              $sql = "SELECT tid, tname, DATE_FORMAT(tstart, '%m/%d/%Y'), 
                        DATE_FORMAT(tend, '%m/%d/%Y'), nhours, ttype, sponsor
                      FROM employees_trainings 
                      WHERE EmployeeID = '$EmployeeID'";
              $res = query($sql); 
              while ($row = fetch_array($res)) {
                ?>
                <tr>
                  <td class="td-actions text-center">
                      <button type="button" rel="tooltip" title="Update Training" class="btn btn-warning btn-link">
                          <a class="text-warning" href="hris.php?feature=EditTraining&tid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                      </button>
                      <button type="button" rel="tooltip" title="Delete Training" class="btn btn-danger btn-link">
                        <a class="text-danger" href="hris.php?feature=DeleteTraining&tid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                      </button>
                  </td>
                  <td><?php echo $row[1] ?></td>
                  <td class="text-center"><?php echo $row[2] ?></td>
                  <td class="text-center"><?php echo $row[3] ?></td>
                  <td class="text-center"><?php echo $row[4] ?></td>
                  <td class="text-center"><?php echo $row[5] ?></td>
                  <td><?php echo $row[6] ?></td>
                </tr>
                <?php
                $i++; 
              }
              free_result($res); 
              if ($i<11) {
                for ($j=$i; $j<11; $j++) {
                  ?>
                  <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                  </tr>
                  <?php
                }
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

function show_payroll($EmployeeID) {
  ?>
  <div class="row">
    <div class="col-md-6">

      <?php 
      $sql = "SELECT BankID, BankName, Branch, AccountNo, AccountName, SwiftCode
              FROM employees_banks 
              WHERE EmployeeID = '$EmployeeID'";
      $bres = query($sql); 
      $bnum = num_rows($bres); 

      if ($bnum > 0) {
        $brow = fetch_array($bres); 
        ?>
        <div class="row">
          &nbsp; &nbsp; &nbsp; &nbsp; 
          <button class="btn btn-warning btn-round">
            <a class="text-white" href="hris.php?feature=EditBank&EmployeeID=<?php echo $EmployeeID ?>"><i class="material-icons">edit</i>Update Bank Details</a>
          </button>
        </div>
        <?php
      } else {
        ?>
        <div class="row">
          &nbsp; &nbsp; &nbsp; &nbsp; 
          <button class="btn btn-success btn-round">
            <a class="text-white" href="hris.php?feature=AddBank&EmployeeID=<?php echo $EmployeeID ?>"><i class="material-icons">add</i>Add Bank Details</a>
          </button>
        </div>
        <?php
      }
      ?>

      <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
          <div class="card-icon">
              <i class="fa fa-calendar" aria-hidden="true"></i>
          </div>
          <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Bank Details</h3>
        </div>
        <div class="card-body">
          <div class="material-datatables">
            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
              <thead>
                <tr>
                  <th width="25%">Bank Name</th>
                  <th width="30%">Branch Name</th>
                  <th width="15%">Account No.</th>
                  <th width="18%">Account Name</th>
                  <th width="12%">Swift Code</th>
                </tr>
              </thead>
              <tbody>
              <?php
                if ($bnum > 0) {
                  ?>
                  <tr>
                    <td><?php echo $brow[1] ?></td>
                    <td><?php echo $brow[2] ?></td>
                    <td><?php echo $brow[3] ?></td>
                    <td><?php echo $brow[4] ?></td>
                    <td><?php echo $brow[5] ?></td>
                  </tr>
                  <?php
                } else {
                  ?>
                  <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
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
    <div class="col-md-6">
      <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
          <div class="card-icon">
              <i class="fa fa-calendar" aria-hidden="true"></i>
          </div>
          <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Benefits</h3>
        </div>
        <div class="card-body">
          <div class="material-datatables">
            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
              <thead>
                <tr>
                  <th width="10%"></th>
                  <th width="30%">Benefit</th>
                  <th width="15%">Amount</th>
                  <th width="15%">In Full</th>
                  <th width="15%">Start</th>
                  <th width="15%">End</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql = "SELECT eb.eaid, b.benefit, eb.ebenefit, eb.given_full, 
                          DATE_FORMAT(eb.bstart, '%m/%d/%y'), DATE_FORMAT(eb.bstart, '%m/%d/%y')
                        FROM employees_benefits eb INNER JOIN benefits b ON eb.bid = b.bid 
                        WHERE eb.EmployeeID = '$EmployeeID' 
                          AND TO_DAYS(bstart) <= TO_DAYS(CURDATE())
                          AND TO_DAYS(bend) >= TO_DAYS(CURDATE())
                        ORDER BY b.btype, b.benefit";
                $res = query($sql); 
                while ($row = fetch_array($res)) {
                  ?>
                  <tr>
                    <td class="td-actions text-center">
                      <button type="button" rel="tooltip" title="Edit Benefit" class="btn btn-warning btn-link">
                          <a class="text-warning" href="hris.php?feature=EditEmployeeBenefit&eaid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                      </button>
                      <button type="button" rel="tooltip" title="Delete Benefit" class="btn btn-danger btn-link">
                          <a class="text-danger" href="hris.php?feature=DeleteEmployeeBenefit&eaid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                      </button>
                    </td>
                    <td><?php echo $row[1] ?></td>
                    <td class="text-right"><?php echo number_format($row[2], 0) ?></td>
                    <td class="text-center"><?php echo $row[3] == 1 ? 'Yes' : 'Time-based' ?></td>
                    <td class="text-center"><?php echo $row[4] ?></td>
                    <td class="text-center"><?php echo $row[5] ?></td>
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

  <div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
        <div class="card-icon">
          <i class="material-icons">attach_money</i>
        </div>
        <h4 class="card-title">Wages and Premiums</h4>
      </div>
      <div class="card-body">
        <div class="material-datatables">
          <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
            <thead>
              <tr>
                <th width="12%" rowspan="2">Cycle</th>
                <th width="08%" rowspan="2">Salary</th>
                <th width="08%" rowspan="2">Benefits</th>
                <th width="08%" rowspan="2">Claims</th>
                <th width="16%" colspan="2">SSS</th>
                <th width="16%" colspan="2">HDMF</th>
                <th width="08%" rowspan="2">PHIC</th>
                <th width="08%" rowspan="2">Tax</th>
                <th width="08%" rowspan="2">Loans</th>
                <th width="08%" rowspan="2">Payable</th>
              </tr>
              <tr>
                <th width="08%">EE</th>
                <th width="08%">Loan</th>
                <th width="08%">EE</th>
                <th width="08%">Loan</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT c.CycleID, DATE_FORMAT(c.CycleStart, '%m/%d'), DATE_FORMAT(c.CycleEnd, '%m/%d'), 
                        pd.gross, pd.benefits, pd.claims, pd.sss_ee, pd.sss_loans, pd.hdmf_ee, 
                        pd.hdmf_loans, pd.phic_ee, pd.wtax, pd.loans, pd.payable
                      FROM payrolls_cycles c 
                        INNER JOIN payrolls p ON c.CycleID = p.CycleID 
                        INNER JOIN payrolls_details pd ON p.pid = pd.pid 
                        INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID
                      WHERE pd.EmployeeID = '$EmployeeID'
                      ORDER BY c.PayDate DESC";
              $res = query($sql); 
              while ($row = fetch_array($res)) {
                ?>
                <tr>
                  <td><?php echo $row[1].' - '.$row[2] ?></td>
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

function show_timekeeping($EmployeeID) {
  // determine if employee is attendance-based or output-based
  $sql = "SELECT TimeBased FROM employees WHERE EmployeeID = '$EmployeeID'";
  $tres = query($sql); $trow = fetch_array($tres); $TimeBased = $trow[0]; 

  if ($TimeBased == 1) {

    // get the first and last day of the month in integer
    $sql = "SELECT TO_DAYS(DATE_ADD(DATE_ADD(LAST_DAY(CURDATE()), INTERVAL 1 DAY), INTERVAL - 1 MONTH)), TO_DAYS(LAST_DAY(CURDATE()))";
    $ires = query($sql); $irow = fetch_array($ires); 
    $int_start = $irow[0];
    $int_end = $irow[1];

    // get the current quarter
    $sql = "SELECT QUARTER(CURDATE())";
    $qres = query($sql); $qrow = fetch_array($qres); 
    $quarter = $qrow[0]; 

    if ($quarter == 1) { $quarter_start = 1; 
    } elseif ($quarter == 2) { $quarter_start = 4; 
    } elseif ($quarter == 3) { $quarter_start = 7; 
    } elseif ($quarter == 4) { $quarter_start = 10; 
    }

    // get the leaves matrix for this year
    $sql = "SELECT vacation, sick, incentive, maternity, paternity, parental
            FROM leave_credits 
            WHERE lcyear = YEAR(CURDATE())";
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

    // get the number of VL
    $sql = "SELECT COUNT(elid)
            FROM employees_leaves
            WHERE EmployeeID = '$EmployeeID' AND lid = 1 AND stats = 1 AND YEAR(ldate) = YEAR(CURDATE())";
    $vl_res = query($sql); $vl_row = fetch_array($vl_res); 
    // get the number of SL
    $sql = "SELECT COUNT(elid)
            FROM employees_leaves
            WHERE EmployeeID = '$EmployeeID' AND lid = 2 AND stats = 1 AND YEAR(ldate) = YEAR(CURDATE())";
    $sl_res = query($sql); $sl_row = fetch_array($sl_res); 
    // get the number of SIL
    $sql = "SELECT COUNT(elid)
            FROM employees_leaves
            WHERE EmployeeID = '$EmployeeID' AND lid = 3 AND stats = 1 AND YEAR(ldate) = YEAR(CURDATE())";
    $sil_res = query($sql); $sil_row = fetch_array($sil_res); 
    // get the number of Maternity Leave
    $sql = "SELECT COUNT(elid)
            FROM employees_leaves
            WHERE EmployeeID = '$EmployeeID' AND lid = 4 AND stats = 1 AND YEAR(ldate) = YEAR(CURDATE())";
    $mal_res = query($sql); $mal_row = fetch_array($mal_res); 
    // get the number of Paternity Leave
    $sql = "SELECT COUNT(elid)
            FROM employees_leaves
            WHERE EmployeeID = '$EmployeeID' AND lid = 5 AND stats = 1 AND YEAR(ldate) = YEAR(CURDATE())";
    $pal_res = query($sql); $pal_row = fetch_array($pal_res); 
    // get the number of Parental Leave
    $sql = "SELECT COUNT(elid)
            FROM employees_leaves
            WHERE EmployeeID = '$EmployeeID' AND lid = 6 AND stats = 1 AND YEAR(ldate) = YEAR(CURDATE())";
    $par_res = query($sql); $par_row = fetch_array($par_res); 

    // get the attendance for this month
    $sql = "SELECT SUM(credit)
            FROM attendance 
            WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end'
                AND EmployeeID = '$EmployeeID' AND status IN (1, 2, 3)";
    $ares = query($sql); $arow = fetch_array($ares); 
    // get the absences for this month
    $sql = "SELECT COUNT(aid)
            FROM attendance 
            WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end'
                AND EmployeeID = '$EmployeeID' AND status = -1";
    $abs_res = query($sql); $abs_row = fetch_array($abs_res); 
    // get the unpaid leaves for this month
    $sql = "SELECT COUNT(elid)
            FROM employees_leaves
            WHERE TO_DAYS(ldate) >= '$int_start' AND TO_DAYS(ldate) <= '$int_end'
                AND EmployeeID = '$EmployeeID' AND lid = 7";
    $upl_res = query($sql); $upl_row = fetch_array($upl_res); 

    ?>
    <div class="row">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
                <i class="fa fa-calendar" aria-hidden="true"></i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Summary of Attendance</h3>
          </div>
          <div class="card-body">
            <div class="material-datatables">
              <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                <tbody>
                  <tr>
                      <td width="50%">Total Present</td>
                      <td width="50%"><b><?php echo number_format($arow[0], 0) ?></b></td>
                  </tr>
                  <tr>
                      <td>Total Unallowed Absences</td>
                      <td><b><?php echo number_format($abs_row[0], 0) ?></b></td>
                  </tr>
                  <tr>
                      <td>Total Unpaid Leaves</td>
                      <td><b><?php echo number_format($upl_row[0], 0) ?></b></td>
                  </tr>
                  <?php
                  for ($i=$quarter_start; $i<$quarter_start+3; $i++) {
                    if ($i == 1) { $month_name = 'January';
                    } elseif ($i == 2) { $month_name = 'February';
                    } elseif ($i == 3) { $month_name = 'March';
                    } elseif ($i == 4) { $month_name = 'April';
                    } elseif ($i == 5) { $month_name = 'May';
                    } elseif ($i == 6) { $month_name = 'June';
                    } elseif ($i == 7) { $month_name = 'July';
                    } elseif ($i == 8) { $month_name = 'August';
                    } elseif ($i == 9) { $month_name = 'September';
                    } elseif ($i == 10) { $month_name = 'October';
                    } elseif ($i == 11) { $month_name = 'November';
                    } elseif ($i == 12) { $month_name = 'December';
                    }
                    ?>
                    <tr>
                        <td><?php echo $month_name ?> Rest Days</td>
                        <td class="td-actions">
                          <?php 
                          $sql = "SELECT rday
                                  FROM employees_restdays
                                  WHERE ryear = YEAR(CURDATE()) AND rmonth = '$i' AND EmployeeID = '$EmployeeID'";
                          $rres = query($sql); $rnum = num_rows($rres); 

                          if ($rnum > 0) { // show delete restday 
                            ?>
                            <button type="button" rel="tooltip" title="Delete Rest Days" class="btn btn-danger btn-link">
                                <a class="text-danger" href="hris.php?feature=DeleteRestDay&EmployeeID=<?php echo $EmployeeID ?>&ryear=<?php echo date('Y') ?>&rmonth=<?php echo $i ?>"><i class="material-icons">delete</i></a>
                            </button>
                            &nbsp; &nbsp; 
                            <?php
                            while ($rrow = fetch_array($rres)) {
                              if ($rrow[0] == 1) { $day_name = 'Sunday';
                              } elseif ($rrow[0] == 2) { $day_name = 'Monday';
                              } elseif ($rrow[0] == 3) { $day_name = 'Tuesday';
                              } elseif ($rrow[0] == 4) { $day_name = 'Wednesday';
                              } elseif ($rrow[0] == 5) { $day_name = 'Thursday';
                              } elseif ($rrow[0] == 6) { $day_name = 'Friday';
                              } elseif ($rrow[0] == 7) { $day_name = 'Saturday';
                              }
                              echo $day_name.',&nbsp; &nbsp;';
                            }
                          } else { // show add restday
                            ?>
                            <button type="button" rel="tooltip" title="Add Rest Days" class="btn btn-success btn-link">
                                <a class="text-success" href="hris.php?feature=AddRestDay&EmployeeID=<?php echo $EmployeeID ?>&ryear=<?php echo date('Y') ?>&rmonth=<?php echo $i ?>"><i class="fa fa-plus"></i></a>
                            </button>
                            <?php
                          }
                          ?>
                        </td>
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
      <div class="col-md-6">
        <div class="card">
          <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
            <div class="card-icon">
                <i class="fa fa-calendar" aria-hidden="true"></i>
            </div>
            <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Summary of Leave Credits</h3>
          </div>
          <div class="card-body">
            <div class="material-datatables">
              <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                <tbody>
                  <tr>
                      <td width="40%">Vacation Leave</td>
                      <td width="30%">Used: <b><?php echo number_format($vl_row[0], 0) ?></b></td>
                      <td width="30%">Available: <b><?php echo number_format(($allowed_vl - $vl_row[0]), 0) ?></b></td>
                  </tr>
                  <tr>
                      <td>Sick Leave</td>
                      <td>Used: <b><?php echo number_format($sl_row[0], 0) ?></b></td>
                      <td>Available: <b><?php echo number_format(($allowed_sl - $sl_row[0]), 0) ?></b></td>
                  </tr>
                  <tr>
                      <td>Service Incentive Leave</td>
                      <td>Used: <b><?php echo number_format($sil_row[0], 0) ?></b></td>
                      <td>Available: <b><?php echo number_format(($allowed_sil - $sil_row[0]), 0) ?></b></td>
                  </tr>
                  <tr>
                      <td>Maternity Leave</td>
                      <td>Used: <b><?php echo number_format($mal_row[0], 0) ?></b></td>
                      <td>Available: <b><?php echo number_format(($allowed_ml - $mal_row[0]), 0) ?></b></td>
                  </tr>
                  <tr>
                      <td>Paternity Leave</td>
                      <td>Used: <b><?php echo number_format($pal_row[0], 0) ?></b></td>
                      <td>Available: <b><?php echo number_format(($allowed_pl - $pal_row[0]), 0) ?></b></td>
                  </tr>
                  <tr>
                      <td>Paternal Leave</td>
                      <td>Used: <b><?php echo number_format($par_row[0], 0) ?></b></td>
                      <td>Available: <b><?php echo number_format(($allowed_ppl - $par_row[0]), 0) ?></b></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php
    free_result($vl_res); 
    free_result($sl_res); 
    free_result($sil_res); 
    free_result($mal_res); 
    free_result($pal_res); 
    free_result($par_res); 
    free_result($ares); 
    free_result($abs_res); 
    free_result($upl_res); 
    ?>
    <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
          <div class="card-icon">
              <i class="fa fa-calendar" aria-hidden="true"></i>
          </div>
          <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Attendance</h3>
        </div>
        <div class="card-body">
          <div class="material-datatables">
            <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
              <thead>
                <tr>
                  <th rowspan="2" width="10%"></th>
                  <th rowspan="2" width="08%"></th>
                  <th colspan="2">Start</th>
                  <th colspan="2">End</th>
                  <th rowspan="2" width="09%">Tardiness/<br />Undertime</th>
                  <th rowspan="2" width="09%">Night Diff.</th>
                  <th rowspan="2" width="10%">Status</th>
                  <th rowspan="2" width="18%">Remarks</th>
                </tr>
                <tr>
                  <th width="09%">Date</th>
                  <th width="09%">Time</th>
                  <th width="09%">Date</th>
                  <th width="09%">Time</th>
                </tr>
              </thead>
              <tbody>

                <?php
                for ($x=$int_start; $x<=$int_end; $x++) {
                  $sql = "SELECT DATE_FORMAT(FROM_DAYS('$x'), '%m/%d/%Y')"; 
                  $fres = query($sql); $frow = fetch_array($fres); 

                  $sql = "SELECT aid, DATE_FORMAT(adate, '%m/%d/%y'), 
                            DATE_FORMAT(in1, '%h:%i %p'), DATE_FORMAT(adate, '%m/%d/%y'), 
                            DATE_FORMAT(out2, '%h:%i %p'), tardiness + undertime, NightDiff, status, remarks
                          FROM attendance 
                          WHERE TO_DAYS(adate) = '$x' AND EmployeeID = '$EmployeeID'";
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
                      <td><?php echo $frow[0] ?></td>
                      <td class="text-center"><?PHP echo $arow[1] ?></td>
                      <td class="text-center"><?PHP echo $arow[2] == '12:00 AM' ? '' : $arow[2] ?></td>
                      <td class="text-center"><?PHP echo $arow[3] ?></td>
                      <td class="text-center"><?PHP echo $arow[4] == '12:00 AM' ? '' : $arow[4] ?></td>
                      <td class="text-center"><?PHP echo $arow[5] ?></td>
                      <td class="text-center"><?PHP echo $arow[6] ?></td>
                      <td class="text-center"><?PHP 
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
                    ?>
                    <tr>
                      <td></td>
                      <td><?php echo $frow[0] ?></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                    </tr>
                    <?php
                  }
                }
                ?>

              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    </div>
    <?php
  } else {
    ?>
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
          <div class="card-icon">
              <i class="fa fa-calendar" aria-hidden="true"></i>
          </div>
          <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Employee's Output</h3>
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
                        WHERE e.EmployeeID = '$EmployeeID' 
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
}

function show_assets($EmployeeID) {
  ?>
  <div class="col-md-12">
    <div class="card">
      <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
        <div class="card-icon">
          <i class="material-icons">desktop_mac</i>
        </div>
        <h4 class="card-title">Issued Company Assets</h4>
      </div>
      <div class="card-body">
        <div class="material-datatables">
          <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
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
            <tbody>
                <?php
                $sql = "SELECT a.aid, c.cname, a.adesc, a.anum,
                            a.brand_name, a.model_name, a.serial,  a.acquired_value
                        FROM assets a INNER JOIN categories c ON a.cid = c.cid
                        WHERE a.EmployeeID = '$EmployeeID' 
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

function show_attachments($EmployeeID) {
  ?>
  <div class="col-md-12">
    <div class="row">
      &nbsp; &nbsp; &nbsp; &nbsp; 
      <button class="btn btn-success btn-round">
      <a class="text-white" href="hris.php?feature=Add201Attachment&EmployeeID=<?php echo $EmployeeID ?>"><i class="fa fa-plus"></i> Add Attachment</a>
      </button>
    </div>
    <div class="card">
      <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
        <div class="card-icon">
          <i class="material-icons">attach_file</i>
        </div>
        <h4 class="card-title">Attachments</h4>
      </div>
      <div class="card-body">
        <div class="material-datatables">
          <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
            <thead>
              <tr>
              <th width="12%"></th>
              <th width="10%">Date</th>
              <th width="16%">Type</th>
              <th width="25%">Title</th>
              <th width="25%">Description</th>
              <th width="12%">Attachments</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT a.aid, DATE_FORMAT(a.ddate, '%d/%m/%y'), t.tname, a.atitle, a.adesc
                      FROM employees_attachments a INNER JOIN attachment_types t ON a.tid = t.tid
                      WHERE a.EmployeeID = '$EmployeeID' 
                      ORDER BY a.ddate DESC";
              $res = query($sql);

              while ($row = fetch_array($res)) {
                ?>
                <tr>
                  <td class="td-actions text-center">
                    <button type="button" rel="tooltip" title="Update Attachment" class="btn btn-info btn-link">
                        <a class="text-info" href="hris.php?feature=View201Attachment&aid=<?php echo $row[0] ?>"><i class="material-icons">search</i></a>
                    </button>
                    <button type="button" rel="tooltip" title="Update Attachment" class="btn btn-warning btn-link">
                        <a class="text-warning" href="hris.php?feature=Edit201Attachment&aid=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                    </button>
                    <button type="button" rel="tooltip" title="Delete Attachment" class="btn btn-danger btn-link">
                      <a class="text-danger" href="hris.php?feature=Delete201Attachment&aid=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
                    </button>
                  </td>
                  <td class="text-center"><?php echo $row[1] ?></td>
                  <td><?php echo $row[2] ?></td>
                  <td><?php echo $row[3] ?></td>
                  <td><?php echo $row[4] ?></td>
                  <td class="text-center">
                    <?php
                    $sql = "SELECT eaid FROM attachments_files WHERE aid = '$row[0]'";
                    $eres = query($sql); 
                    $enum = num_rows($eres); echo number_format($enum, 0); 
                    echo $enum > 1 ? ' Files' : ' File';
                    ?>
                  </td>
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

function show_notification($msg1, $msg2) {
  ?>
  <div class="row">
    <div class="col-md-3"></div>
    <div class="col-md-6">
      <div class="alert alert-success">
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <i class="material-icons">close</i>
          </button>
          <span>
          <b> <?php echo $msg1 ?> - </b> <?php echo $msg2 ?>.</span>
      </div>
    </div>
    <div class="col-md-3"></div>
  </div>
  <?php
}

function BrowsePromotions() {

  ?>
  <div class="col-6">
    &nbsp; &nbsp; 
    <button class="btn btn-success btn-round">
      <a class="text-white" href="hris.php?feature=AddPromotion"><i class="fa fa-plus"></i> Add New</a>
    </button>
  </div>
  <div class="col-md-12">
    <?php
    if (isset ($_GET['AddPromotion']) && $_GET['AddPromotion'] == 1) {
        $message = 'Employee-promotion added into the system.'; 
        success_message($message); 
    }
    if (isset ($_GET['EditPromotion']) && $_GET['EditPromotion'] == 1) {
        $message = 'Employee-promotion updated in the system.'; 
        success_message($message); 
    }
    if (isset ($_GET['DeletePromotion']) && $_GET['DeletePromotion'] == 1) {
        $message = 'Employee-promotion deleted from the system.'; 
        success_message($message); 
    }
    ?>
    <div class="card">
      <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
        <div class="card-icon">
            <i class="material-icons">grade</i>
        </div>
        <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Promotions</h3>
      </div>
      <div class="card-body">
        <div class="material-datatables">
          <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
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
            <tfoot>
              <tr>
                <th class="text-center"></th>
                <th>Date</th>
                <th>Employee</th>
                <th>Position</th>
                <th>Status</th>
                <th>Salary</th>
                <th>Benefits</th>
                <th>Encoder</th>
                <th>Date Updated</th>
              </tr>
            </tfoot>
            <tbody>
                <?php
                $sql = "SELECT pr.epid, DATE_FORMAT(pr.adate, '%m/%d/%Y'), 
                          CONCAT(e.LastName,', ',e.FirstName), p.PositionName, 
                          et.EmployeeTypeName, pr.salary, pr.benefits, 
                          u.LastName, DATE_FORMAT(pr.UserDTime, '%m/%d/%Y'), pr.EmployeeID
                        FROM employees_promotions pr
                          INNER JOIN employees e ON pr.EmployeeID = e.EmployeeID
                          INNER JOIN positions p ON pr.PositionID = p.PositionID
                          INNER JOIN employees_types et ON pr.EmployeeTypeID = et.EmployeeTypeID
                          INNER JOIN users u ON pr.UserID = u.UserID
                        ORDER BY pr.adate DESC";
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
    <?php

}

function AddPromotion() {

    ?>
    <div class="col-md-6">
      <?php
      if (isset ($_GET['serialized_message'])) {
          form_error($_GET['serialized_message']); 
      }
      ?>
      <form class="form-horizontal" action="modules/forms_insert.php" enctype="multipart/form-data" method="POST">
        <div class="card ">
            <div class="card-header card-header-icon card-header-success">
                <div class="card-icon">
                    <i class="material-icons">grade</i>
                </div>
                <h3 class="card-title text-success">Add Promotion</h3>
            </div>
            <div class="card-body">

                <div class="row">
                <label class="col-sm-4 col-form-label">Position *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <select class="custom-select" name="PositionID">
                        <option value="0">--- Select ---</option>
                        <?php
                        $sql = "SELECT PositionID, PositionName FROM positions ORDER BY PositionName";
                        $pres = query($sql); 
                        while ($prow = fetch_array($pres)) {
                        if (isset ($_GET['PositionID'])) {
                            if ($_GET['PositionID']) {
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
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Employee *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <select class="custom-select" name="EmployeeID">
                        <option value="0">--- Select ---</option>
                        <?php
                        $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) FROM employees ORDER BY LastName, FirstName";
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
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Promotion Status *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <select class="custom-select" name="EmployeeTypeID">
                        <option value="0">--- Select ---</option>
                        <?php
                        $sql = "SELECT EmployeeTypeID, EmployeeTypeName FROM employees_types ORDER BY EmployeeTypeName";
                        $etres = query($sql); 
                        while ($etrow = fetch_array($etres)) {
                        if (isset ($_GET['EmployeeTypeID'])) {
                            if ($_GET['EmployeeTypeID']) {
                            ?><option value="<?php echo $etrow[0] ?>" Selected><?php echo $etrow[1] ?></option><?php
                            } else {
                            ?><option value="<?php echo $etrow[0] ?>"><?php echo $etrow[1] ?></option><?php
                            }
                        } else {
                            ?><option value="<?php echo $etrow[0] ?>"><?php echo $etrow[1] ?></option><?php
                        }
                        }
                        free_result($etres); 
                        ?>
                    </select>
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Salary *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="number" name="salary" required="true" <?php if (isset($_GET['salary'])) { ?>value="<?php echo $_GET['salary'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Benefits </label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="number" name="benefits" <?php if (isset($_GET['benefits'])) { ?>value="<?php echo $_GET['benefits'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Promotion Date *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="date" name="adate" required="true" <?php if (isset($_GET['adate'])) { ?>value="<?php echo $_GET['adate'] ?>"<?php } ?> />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Attachment</label>
                <div class="col-sm-8"><input type="file" name="myfile" enctype="multipart/form-data"></div>
                </div>
                <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="SubmitAddPromotion" value="1">
                <button type="submit" class="btn btn-success">Submit Promotion</button>
                </div>
            </div>
        </div>
    </form>
    </div>
    <?php

}

function EditPromotion($epid) {

  $sql = "SELECT ep.PositionID, ep.EmployeeID, ep.EmployeeTypeID, ep.salary, ep.benefits, ep.adate 
          FROM employees_promotions ep INNER JOIN positions p ON ep.PositionID = p.PositionID 
          WHERE ep.epid = '$epid'"; 
  $res = query($sql); 
  $row = fetch_array($res); 

  $PositionID = $row[0]; 
  $EmployeeID = $row[1]; 
  $EmployeeTypeID = $row[2]; 
  $salary = $row[3]; 
  $benefits = $row[4]; 
  $adate = $row[5]; 

    ?>
    <div class="col-md-6">
      <?php
      if (isset ($_GET['serialized_message'])) {
          form_error($_GET['serialized_message']); 
      }
      ?>
      <form class="form-horizontal" action="modules/forms_edit.php" enctype="multipart/form-data" method="POST">
        <div class="card ">
            <div class="card-header card-header-icon card-header-warning">
                <div class="card-icon">
                    <i class="material-icons">grade</i>
                </div>
                <h3 class="card-title text-warning">Update Promotion</h3>
            </div>
            <div class="card-body">

                <div class="row">
                <label class="col-sm-4 col-form-label">Position *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <select class="custom-select" name="PositionID">
                        <option value="0">--- Select ---</option>
                        <?php
                        $sql = "SELECT PositionID, PositionName FROM positions ORDER BY PositionName";
                        $pres = query($sql); 
                        while ($prow = fetch_array($pres)) {
                        if ($PositionID == $prow[0]) {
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
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Employee *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <select class="custom-select" name="EmployeeID">
                        <option value="0">--- Select ---</option>
                        <?php
                        $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) FROM employees ORDER BY LastName, FirstName";
                        $eres = query($sql); 
                        while ($erow = fetch_array($eres)) {
                        if ($EmployeeID == $erow[0]) {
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
                <label class="col-sm-4 col-form-label">Promotion Status *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <select class="custom-select" name="EmployeeTypeID">
                        <option value="0">--- Select ---</option>
                        <?php
                        $sql = "SELECT EmployeeTypeID, EmployeeTypeName FROM employees_types ORDER BY EmployeeTypeName";
                        $etres = query($sql); 
                        while ($etrow = fetch_array($etres)) {
                        if ($EmployeeTypeID == $etrow[0]) {
                            ?><option value="<?php echo $etrow[0] ?>" Selected><?php echo $etrow[1] ?></option><?php
                        } else {
                            ?><option value="<?php echo $etrow[0] ?>"><?php echo $etrow[1] ?></option><?php
                        }
                        }
                        free_result($etres); 
                        ?>
                    </select>
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Salary *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="number" name="salary" required="true" value="<?php echo $salary ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Benefits </label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="number" name="benefits" value="<?php echo $benefits ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Promotion Date *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="date" name="adate" required="true" value="<?php echo $adate ?>" />
                    </div>
                </div>
                </div>
                <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="epid" value="<?php echo $epid ?>">
                <input type="hidden" name="SubmitEditPromotion" value="1">
                <button type="submit" class="btn btn-warning">Update Promotion</button>
                </div>
            </div>
        </div>
    </form>
    </div>
    <?php

}

function DeletePromotion($epid) {

    $sql = "SELECT p.PositionName, CONCAT(e.LastName,', ',e.FirstName), 
                et.EmployeeTypeName, ep.salary, ep.benefits, DATE_FORMAT(ep.adate, '%b %e, %Y')
            FROM employees_promotions ep 
                INNER JOIN employees e ON ep.EmployeeID = e.EmployeeID
                INNER JOIN positions p ON ep.PositionID = p.PositionID 
                INNER JOIN employees_types et ON ep.EmployeeTypeID = et.EmployeeTypeID
            WHERE ep.epid = '$epid'"; 
    $res = query($sql); 
    $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
      <?php
      if (isset ($_GET['serialized_message'])) {
          form_error($_GET['serialized_message']); 
      }
      ?>
      <form class="form-horizontal" action="modules/forms_delete.php" enctype="multipart/form-data" method="POST">
        <div class="card ">
            <div class="card-header card-header-icon card-header-danger">
                <div class="card-icon">
                    <i class="material-icons">grade</i>
                </div>
                <h3 class="card-title text-danger">Delete Promotion</h3>
            </div>
            <div class="card-body">

                <div class="row">
                <label class="col-sm-4 col-form-label">Position </label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="text" readonly value="<?php echo $row[0] ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Employee </label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="text" readonly value="<?php echo $row[1] ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Promotion Status </label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="text" readonly value="<?php echo $row[2] ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Salary </label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="number" readonly value="<?php echo $row[3] ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Benefits </label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="number" readonly value="<?php echo $row[4] ?>" />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Promotion Date </label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="text" readonly value="<?php echo $row[5] ?>" />
                    </div>
                </div>
                </div>
                <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="epid" value="<?php echo $epid ?>">
                <input type="hidden" name="SubmitDeletePromotion" value="1">
                <button type="submit" class="btn btn-danger">Delete Promotion</button>
                </div>
            </div>
        </div>
    </form>
    </div>
    <?php

}

function BrowseSeparations() {

    ?>
    <div class="col-6">
      &nbsp; &nbsp; 
      <button class="btn btn-success btn-round">
          <a class="text-white" href="hris.php?feature=AddSeparation"><i class="fa fa-plus"></i> Add New</a>
      </button>
    </div>
    <div class="col-md-12">
      <?php
      if (isset ($_GET['AddSeparation']) && $_GET['AddSeparation'] == 1) {
          $message = 'Employee-separation added into the system.'; 
          success_message($message); 
      }
      if (isset ($_GET['EditSeparation']) && $_GET['EditSeparation'] == 1) {
          $message = 'Employee-separation updated in the system.'; 
          success_message($message); 
      }
      if (isset ($_GET['DeleteSeparation']) && $_GET['DeleteSeparation'] == 1) {
          $message = 'Employee-separation deleted from the system.'; 
          success_message($message); 
      }
      ?>
      <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
        <div class="card-icon">
            <i class="material-icons">person_remove</i>
        </div>
        <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Separations</h3>
        </div>
        <div class="card-body">
        <div class="material-datatables">
            <table id="datatables" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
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
            <tfoot>
                <tr>
                <th class="text-center"></th>
                <th>Employee</th>
                <th>Position</th>
                <th>Salary</th>
                <th>Benefits</th>
                <th>Date</th>
                <th>Mode</th>
                <th>Encoder</th>
                <th>Updated</th>
                </tr>
            </tfoot>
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
    <?php

}

function AddSeparation() {

    ?>
    <div class="col-md-6">
      <?php
      if (isset ($_GET['serialized_message'])) {
          form_error($_GET['serialized_message']); 
      }
      ?>
      <form class="form-horizontal" action="modules/forms_insert.php" enctype="multipart/form-data" method="POST">
        <div class="card ">
            <div class="card-header card-header-icon card-header-success">
                <div class="card-icon">
                    <i class="material-icons">person_remove</i>
                </div>
                <h3 class="card-title text-success">Add Separation</h3>
            </div>
            <div class="card-body">

                <div class="row">
                <label class="col-sm-4 col-form-label">Employee *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <select class="custom-select" name="EmployeeID" required="true">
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
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Separation Mode *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <select class="custom-select" name="mode" required="true">
                        <option value="0">--- Select ---</option>
                        <?php
                        if (isset ($_GET['mode'])) {
                          if ($_GET['mode'] == 1) {
                              ?>
                              <option value="1" Selected>Transfer</option>
                              <option value="2">Retirement</option>
                              <option value="3">Resignation</option>
                              <option value="4">Termination</option>
                              <option value="5">Dismissal</option>
                              <option value="6">Dropped</option>
                              <?php
                          } elseif ($_GET['mode'] == 2) {
                              ?>
                              <option value="1">Transfer</option>
                              <option value="2" Selected>Retirement</option>
                              <option value="3">Resignation</option>
                              <option value="4">Termination</option>
                              <option value="5">Dismissal</option>
                              <option value="6">Dropped</option>
                              <?php
                          } elseif ($_GET['mode'] == 3) {
                              ?>
                              <option value="1">Transfer</option>
                              <option value="2">Retirement</option>
                              <option value="3" Selected>Resignation</option>
                              <option value="4">Termination</option>
                              <option value="5">Dismissal</option>
                              <option value="6">Dropped</option>
                              <?php
                          } elseif ($_GET['mode'] == 4) {
                              ?>
                              <option value="1">Transfer</option>
                              <option value="2">Retirement</option>
                              <option value="3">Resignation</option>
                              <option value="4" Selected>Termination</option>
                              <option value="5">Dismissal</option>
                              <option value="6">Dropped</option>
                              <?php
                          } elseif ($_GET['mode'] == 5) {
                              ?>
                              <option value="1">Transfer</option>
                              <option value="2">Retirement</option>
                              <option value="3">Resignation</option>
                              <option value="4">Termination</option>
                              <option value="5" Selected>Dismissal</option>
                              <option value="6">Dropped</option>
                              <?php
                          } elseif ($_GET['mode'] == 6) {
                              ?>
                              <option value="1">Transfer</option>
                              <option value="2">Retirement</option>
                              <option value="3">Resignation</option>
                              <option value="4">Termination</option>
                              <option value="5">Dismissal</option>
                              <option value="6" Selected>Dropped</option>
                              <?php
                          } else {
                            ?>
                            <option value="1">Transfer</option>
                            <option value="2">Retirement</option>
                            <option value="3">Resignation</option>
                            <option value="4">Termination</option>
                            <option value="5">Dismissal</option>
                            <option value="6">Dropped</option>
                            <?php
                          }
                        } else {
                          ?>
                          <option value="1">Transfer</option>
                          <option value="2">Retirement</option>
                          <option value="3">Resignation</option>
                          <option value="4">Termination</option>
                          <option value="5">Dismissal</option>
                          <option value="6">Dropped</option>
                          <?php
                        }
                        ?>
                    </select>
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Separation Date *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="date" name="sdate" required="true" <?php if (isset($_GET['sdate'])) { ?>value="<?php echo $_GET['sdate'] ?>"<?php } ?> />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Attachment</label>
                <div class="col-sm-8"><input type="file" name="myfile" enctype="multipart/form-data"></div>
                </div>
                <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="SubmitAddSeparation" value="1">
                <button type="submit" class="btn btn-success">Submit Separation</button>
                </div>
            </div>
        </div>
    </form>
    </div>
    <?php

}

function EditSeparation($sid) {

  $sql = "SELECT EmployeeID, mode, sdate 
          FROM employees_separations 
          WHERE SID = '$sid'";
  $res = query($sql); 
  $row = fetch_array($res); 

    ?>
    <div class="col-md-6">
      <?php
      if (isset ($_GET['serialized_message'])) {
          form_error($_GET['serialized_message']); 
      }
      ?>
      <form class="form-horizontal" action="modules/forms_edit.php" enctype="multipart/form-data" method="POST">
        <div class="card ">
            <div class="card-header card-header-icon card-header-warning">
                <div class="card-icon">
                    <i class="material-icons">person_remove</i>
                </div>
                <h3 class="card-title text-warning">Update Separation</h3>
            </div>
            <div class="card-body">

                <div class="row">
                <label class="col-sm-4 col-form-label">Employee *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <select class="custom-select" name="EmployeeID">
                        <option value="0">--- Select ---</option>
                        <?php
                        $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                FROM employees 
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
                <label class="col-sm-4 col-form-label">Separation Mode *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <select class="custom-select" name="mode">
                        <option value="0">--- Select ---</option>
                        <?php
                        if ($row[1] == 1) {
                            ?>
                            <option value="1" Selected>Transfer</option>
                            <option value="2">Retirement</option>
                            <option value="3">Resignation</option>
                            <option value="4">Termination</option>
                            <option value="5">Dismissal</option>
                            <option value="6">Dropped</option>
                            <?php
                        } elseif ($row[1] == 2) {
                            ?>
                            <option value="1">Transfer</option>
                            <option value="2" Selected>Retirement</option>
                            <option value="3">Resignation</option>
                            <option value="4">Termination</option>
                            <option value="5">Dismissal</option>
                            <option value="6">Dropped</option>
                            <?php
                        } elseif ($row[1] == 3) {
                            ?>
                            <option value="1">Transfer</option>
                            <option value="2">Retirement</option>
                            <option value="3" Selected>Resignation</option>
                            <option value="4">Termination</option>
                            <option value="5">Dismissal</option>
                            <option value="6">Dropped</option>
                            <?php
                        } elseif ($row[1] == 4) {
                            ?>
                            <option value="1">Transfer</option>
                            <option value="2">Retirement</option>
                            <option value="3">Resignation</option>
                            <option value="4" Selected>Termination</option>
                            <option value="5">Dismissal</option>
                            <option value="6">Dropped</option>
                            <?php
                        } elseif ($row[1] == 5) {
                            ?>
                            <option value="1">Transfer</option>
                            <option value="2">Retirement</option>
                            <option value="3">Resignation</option>
                            <option value="4">Termination</option>
                            <option value="5" Selected>Dismissal</option>
                            <option value="6">Dropped</option>
                            <?php
                        } elseif ($row[1] == 6) {
                            ?>
                            <option value="1">Transfer</option>
                            <option value="2">Retirement</option>
                            <option value="3">Resignation</option>
                            <option value="4">Termination</option>
                            <option value="5">Dismissal</option>
                            <option value="6" Selected>Dropped</option>
                            <?php
                        }
                        ?>
                    </select>
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Separation Date *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="date" name="sdate" required="true" value="<?php echo $row[2] ?>" />
                    </div>
                </div>
                </div>
                <div class="card-footer ml-auto mr-auto">
                  <input type="hidden" name="sid" value="<?php echo $sid ?>">
                  <input type="hidden" name="SubmitEditSeparation" value="1">
                  <button type="submit" class="btn btn-warning">Update Separation</button>
                </div>
            </div>
        </div>
    </form>
    </div>
    <?php

}

function DeleteSeparation($sid) {

  $sql = "SELECT DATE_FORMAT(s.sdate, '%b %e, %Y'), s.mode, CONCAT(e.LastName,', ',e.FirstName), 
            p.PositionName, s.salary, s.benefits, CONCAT(u.LastName,', ',u.FirstName), 
            DATE_FORMAT(s.UserDTime, '%b %e, %Y %h:%i %p')
          FROM employees_separations s 
            INNER JOIN employees e ON s.EmployeeID = e.EmployeeID
            LEFT JOIN positions p ON s.PositionID = p.PositionID 
            INNER JOIN users u ON s.UserID = u.UserID
          WHERE s.sid = '$sid'";
  $res = query($sql); 
  $row = fetch_array($res); 

  if ($row[1] == 1) { $mode = 'Transfer'; 
  } elseif ($row[1] == 2) { $mode = 'Retirement'; 
  } elseif ($row[1] == 3) { $mode = 'Resignation'; 
  } elseif ($row[1] == 4) { $mode = 'Termination'; 
  } elseif ($row[1] == 5) { $mode = 'Dismissal'; 
  } elseif ($row[1] == 6) { $mode = 'Dropped'; 
  }

  ?>
  <div class="col-md-6">
    <?php
    if (isset ($_GET['serialized_message'])) {
        form_error($_GET['serialized_message']); 
    }
    ?>
    <form class="form-horizontal" action="modules/forms_delete.php" enctype="multipart/form-data" method="POST">
      <div class="card ">
          <div class="card-header card-header-icon card-header-danger">
              <div class="card-icon">
                  <i class="material-icons">person_remove</i>
              </div>
              <h3 class="card-title text-danger">Delete Separation</h3>
          </div>
          <div class="card-body">

              <div class="row">
              <label class="col-sm-4 col-form-label">Date of Separation </label>
              <div class="col-sm-8">
                  <div class="form-group">
                      <input class="form-control" type="text" readonly value="<?php echo $row[0] ?>" />
                  </div>
              </div>
              </div>
              <div class="row">
              <label class="col-sm-4 col-form-label">Mode of Separation </label>
              <div class="col-sm-8">
                  <div class="form-group">
                      <input class="form-control" type="text" readonly value="<?php echo $mode ?>" />
                  </div>
              </div>
              </div>
              <div class="row">
              <label class="col-sm-4 col-form-label">Empployee </label>
              <div class="col-sm-8">
                  <div class="form-group">
                      <input class="form-control" type="text" readonly value="<?php echo $row[2] ?>" />
                  </div>
              </div>
              </div>
              <div class="row">
              <label class="col-sm-4 col-form-label">Position </label>
              <div class="col-sm-8">
                  <div class="form-group">
                      <input class="form-control" type="number" readonly value="<?php echo $row[3] ?>" />
                  </div>
              </div>
              </div>
              <div class="row">
              <label class="col-sm-4 col-form-label">Salary </label>
              <div class="col-sm-8">
                  <div class="form-group">
                      <input class="form-control" type="number" readonly value="<?php echo number_format($row[4], 2) ?>" />
                  </div>
              </div>
              </div>
              <div class="row">
              <label class="col-sm-4 col-form-label">Benefits </label>
              <div class="col-sm-8">
                  <div class="form-group">
                  <input class="form-control" type="number" readonly value="<?php echo number_format($row[5], 2) ?>" />
                  </div>
              </div>
              </div>
              <div class="row">
              <label class="col-sm-4 col-form-label">Updated By </label>
              <div class="col-sm-8">
                  <div class="form-group">
                      <input class="form-control" type="text" readonly value="<?php echo $row[6] ?>" />
                  </div>
              </div>
              </div>
              <div class="row">
              <label class="col-sm-4 col-form-label">Date Updated </label>
              <div class="col-sm-8">
                  <div class="form-group">
                      <input class="form-control" type="text" readonly value="<?php echo $row[7] ?>" />
                  </div>
              </div>
              </div>
              <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="sid" value="<?php echo $sid ?>">
                <input type="hidden" name="SubmitDeleteSeparation" value="1">
                <button type="submit" class="btn btn-danger">Delete Separation</button>
              </div>
          </div>
      </div>
  </form>
  </div>
  <?php

}

function BrowseActions() {

    ?>
    <div class="col-6">
    &nbsp; &nbsp; 
    <button class="btn btn-success btn-round">
        <a class="text-white" href="hris.php?feature=AddAction"><i class="fa fa-plus"></i> Add New</a>
    </button>
    </div>
    <div class="col-md-12">
      <?php
      if (isset ($_GET['AddAction']) && $_GET['AddAction'] == 1) {
          $message = 'Employee-disciplinary action added into the system.'; 
          success_message($message); 
      }
      if (isset ($_GET['EditAction']) && $_GET['EditAction'] == 1) {
          $message = 'Employee-disciplinary action updated in the system.'; 
          success_message($message); 
      }
      if (isset ($_GET['DeleteAction']) && $_GET['DeleteAction'] == 1) {
          $message = 'Employee-disciplinary action deleted from the system.'; 
          success_message($message); 
      }
      ?>
      <div class="card">
        <div class="card-header card-header-<?php echo $_SESSION['tbl_header'] ?> card-header-icon">
        <div class="card-icon">
            <i class="material-icons">warning</i>
        </div>
        <h3 class="card-title text-<?php echo $_SESSION['tbl_header'] ?>">Disciplinary Actions</h3>
        </div>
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
            <tfoot>
                <tr>
                  <th class="text-center"></th>
                  <th>Issued On</th>
                  <th>Employee</th>
                  <th>Violation</th>
                  <th>Date</th>
                  <th>Place</th>
                  <th>Decision</th>
                </tr>
            </tfoot>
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
                          <a class="text-warning" href="hris.php?feature=EditAction&did=<?php echo $row[0] ?>"><i class="material-icons">edit</i></a>
                      </button>
                      <button type="button" rel="tooltip" title="Delete Disciplinary Action" class="btn btn-danger btn-link">
                          <a class="text-danger" href="hris.php?feature=DeleteAction&did=<?php echo $row[0] ?>"><i class="material-icons">delete</i></a>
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
    <?php

}

function AddAction() {

    ?>
    <div class="col-md-6">
      <?php
      if (isset ($_GET['serialized_message'])) {
          form_error($_GET['serialized_message']); 
      }
      ?>
      <form class="form-horizontal" action="modules/forms_insert.php" enctype="multipart/form-data" method="POST">
        <div class="card ">
            <div class="card-header card-header-icon card-header-success">
                <div class="card-icon">
                    <i class="material-icons">warning</i>
                </div>
                <h3 class="card-title text-success">Add Disciplinary Action</h3>
            </div>
            <div class="card-body">

                <div class="row">
                <label class="col-sm-4 col-form-label">Warning Date *</label>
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
                    <select class="custom-select" name="EmployeeID">
                        <option value="0">--- Select ---</option>
                        <?php
                        $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                                FROM employees 
                                WHERE EmployeeTypeID NOT IN (5, 7, 10) ORDER BY LastName, FirstName";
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
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Violation *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <select class="custom-select" name="vid">
                        <option value="0">Select</option>
                        <?php
                        $sql = "SELECT vid, vname FROM violation_types ORDER BY vid";
                        $vres = query($sql); 
                        while ($vrow = fetch_array($vres)) {
                        if (isset ($_GET['vid'])) {
                            if ($_GET['vid'] == $vrow[0]) {
                            ?><option value="<?php echo $vrow[0] ?>" Selected><?php echo $vrow[1] ?></option><?php
                            } else {
                            ?><option value="<?php echo $vrow[0] ?>"><?php echo $vrow[1] ?></option><?php
                            }
                        } else {
                            ?><option value="<?php echo $vrow[0] ?>"><?php echo $vrow[1] ?></option><?php
                        }
                        }
                        free_result($vres); 
                        ?>
                    </select>
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Other Violation</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="text" name="v_others" <?php if (isset($_GET['v_others'])) { ?>value="<?php echo $_GET['v_others'] ?>"<?php } ?> />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Date/Time of Violation *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="datetime-local" name="vdtime" required="true" <?php if (isset($_GET['vdtime'])) { ?>value="<?php echo $_GET['vdtime'] ?>"<?php } ?> />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Place of Violation *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="text" name="vplace" required="true" <?php if (isset($_GET['vplace'])) { ?>value="<?php echo $_GET['vplace'] ?>"<?php } ?> />
                    </div>
                </div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Employer Statement *</label>
                    <div class="col-sm-8">
                        <div class="form-group">
                            <textarea class="form-control" name="stmt_er" rows="5"></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-4 col-form-label">Employee Statement *</label>
                    <div class="col-sm-8">
                        <div class="form-group">
                            <textarea class="form-control" name="stmt_ee" rows="5"></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Warning Decision *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                    <select class="custom-select" name="decision">
                        <option value="0">Select</option>
                        <?php 
                        if (isset ($_GET['decision'])) {
                        if ($_GET['decision'] == 1) {
                            ?>
                            <option value="1" Selected>Justified</option>
                            <option value="2">Reprimanded</option>
                            <option value="3">1st Warning</option>
                            <option value="4">2nd Warning</option>
                            <option value="5">Suspension</option>
                            <option value="6">Dismissal</option>
                            <?php
                        } elseif ($_GET['decision'] == 2) {
                            ?>
                            <option value="1">Justified</option>
                            <option value="2" Selected>Reprimanded</option>
                            <option value="3">1st Warning</option>
                            <option value="4">2nd Warning</option>
                            <option value="5">Suspension</option>
                            <option value="6">Dismissal</option>
                            <?php
                        } elseif ($_GET['decision'] == 3) {
                            ?>
                            <option value="1">Justified</option>
                            <option value="2">Reprimanded</option>
                            <option value="3" Selected>1st Warning</option>
                            <option value="4">2nd Warning</option>
                            <option value="5">Suspension</option>
                            <option value="6">Dismissal</option>
                            <?php
                        } elseif ($_GET['decision'] == 4) {
                            ?>
                            <option value="1">Justified</option>
                            <option value="2">Reprimanded</option>
                            <option value="3">1st Warning</option>
                            <option value="4" Selected>2nd Warning</option>
                            <option value="5">Suspension</option>
                            <option value="6">Dismissal</option>
                            <?php
                        } elseif ($_GET['decision'] == 5) {
                            ?>
                            <option value="1">Justified</option>
                            <option value="2">Reprimanded</option>
                            <option value="3">1st Warning</option>
                            <option value="4">2nd Warning</option>
                            <option value="5" Selected>Suspension</option>
                            <option value="6">Dismissal</option>
                            <?php
                        } elseif ($_GET['decision'] == 6) {
                            ?>
                            <option value="1">Justified</option>
                            <option value="2">Reprimanded</option>
                            <option value="3">1st Warning</option>
                            <option value="4">2nd Warning</option>
                            <option value="5">Suspension</option>
                            <option value="6" Selected>Dismissal</option>
                            <?php
                        }
                        } else {
                        ?>
                        <option value="1">Justified</option>
                        <option value="2">Reprimanded</option>
                        <option value="3">1st Warning</option>
                        <option value="4">2nd Warning</option>
                        <option value="5">Suspension</option>
                        <option value="6">Dismissal</option>
                        <?php
                        }
                        ?>
                    </select>
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Date Employee Signed *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="date" name="ee_signed" required="true" <?php if (isset($_GET['ee_signed'])) { ?>value="<?php echo $_GET['ee_signed'] ?>"<?php } ?> />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Date Supervisor Signed *</label>
                <div class="col-sm-8">
                    <div class="form-group">
                        <input class="form-control" type="date" name="sup_signed" required="true" <?php if (isset($_GET['sup_signed'])) { ?>value="<?php echo $_GET['sup_signed'] ?>"<?php } ?> />
                    </div>
                </div>
                </div>
                <div class="row">
                <label class="col-sm-4 col-form-label">Attachment</label>
                <div class="col-sm-8"><input type="file" name="myfile" enctype="multipart/form-data"></div>
                </div>
                <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="SubmitAddAction" value="1">
                <button type="submit" class="btn btn-success">Submit Disciplinary Action</button>
                </div>
            </div>
        </div>
    </form>
    </div>
    <?php

}

function EditAction($did) {

  $sql = "SELECT ddate, EmployeeID, vid, v_others, DATE_FORMAT(vdtime, '%Y-%m-%dT%H:%i'), vplace, stmt_er, stmt_ee, decision, ee_signed, sup_signed
          FROM employees_disciplinaries 
          WHERE did = '$did'";
  $res = query($sql); 
  $row = fetch_array($res); 

  ?>
  <div class="col-md-6">
    <?php
    if (isset ($_GET['serialized_message'])) {
        form_error($_GET['serialized_message']); 
    }
    ?>
    <form class="form-horizontal" action="modules/forms_edit.php" enctype="multipart/form-data" method="POST">
      <div class="card ">
          <div class="card-header card-header-icon card-header-warning">
              <div class="card-icon">
                  <i class="material-icons">warning</i>
              </div>
              <h3 class="card-title text-warning">Update Disciplinary Action</h3>
          </div>
          <div class="card-body">

              <div class="row">
              <label class="col-sm-4 col-form-label">Warning Date *</label>
              <div class="col-sm-8">
                  <div class="form-group">
                      <input class="form-control" type="date" name="ddate" required="true" value="<?php echo $row[0] ?>" />
                  </div>
              </div>
              </div>
              <div class="row">
              <label class="col-sm-4 col-form-label">Employee *</label>
              <div class="col-sm-8">
                  <div class="form-group">
                  <select class="custom-select" name="EmployeeID">
                      <option value="0">--- Select ---</option>
                      <?php
                      $sql = "SELECT EmployeeID, CONCAT(LastName,', ',FirstName) 
                              FROM employees 
                              WHERE EmployeeTypeID NOT IN (5, 7, 10) ORDER BY LastName, FirstName";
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
              <label class="col-sm-4 col-form-label">Violation *</label>
              <div class="col-sm-8">
                  <div class="form-group">
                  <select class="custom-select" name="vid">
                      <option value="0">Select</option>
                      <?php
                      $sql = "SELECT vid, vname FROM violation_types ORDER BY vid";
                      $vres = query($sql); 
                      while ($vrow = fetch_array($vres)) {
                        if ($row[2] == $vrow[0]) {
                        ?><option value="<?php echo $vrow[0] ?>" Selected><?php echo $vrow[1] ?></option><?php
                        } else {
                        ?><option value="<?php echo $vrow[0] ?>"><?php echo $vrow[1] ?></option><?php
                        }
                      }
                      free_result($vres); 
                      ?>
                  </select>
                  </div>
              </div>
              </div>
              <div class="row">
              <label class="col-sm-4 col-form-label">Other Violation</label>
              <div class="col-sm-8">
                  <div class="form-group">
                      <input class="form-control" type="text" name="v_others" value="<?php echo $row[3] ?>" />
                  </div>
              </div>
              </div>
              <div class="row">
              <label class="col-sm-4 col-form-label">Date/Time of Violation *</label>
              <div class="col-sm-8">
                  <div class="form-group">
                      <input class="form-control" type="datetime-local" name="vdtime" required="true" value="<?php echo $row[4] ?>" />
                  </div>
              </div>
              </div>
              <div class="row">
              <label class="col-sm-4 col-form-label">Place of Violation *</label>
              <div class="col-sm-8">
                  <div class="form-group">
                      <input class="form-control" type="text" name="vplace" required="true" value="<?php echo $row[5] ?>" />
                  </div>
              </div>
              </div>
              <div class="row">
                  <label class="col-sm-4 col-form-label">Employer Statement *</label>
                  <div class="col-sm-8">
                      <div class="form-group">
                          <textarea class="form-control" name="stmt_er" rows="5"><?php echo $row[6] ?></textarea>
                      </div>
                  </div>
              </div>
              <div class="row">
                  <label class="col-sm-4 col-form-label">Employee Statement *</label>
                  <div class="col-sm-8">
                      <div class="form-group">
                          <textarea class="form-control" name="stmt_ee" rows="5"><?php echo $row[7] ?></textarea>
                      </div>
                  </div>
              </div>
              <div class="row">
              <label class="col-sm-4 col-form-label">Warning Decision *</label>
              <div class="col-sm-8">
                  <div class="form-group">
                  <select class="custom-select" name="decision">
                      <option value="0">Select</option>
                      <?php 
                      if ($row[8] == 1) {
                          ?>
                          <option value="1" Selected>Justified</option>
                          <option value="2">Reprimanded</option>
                          <option value="3">1st Warning</option>
                          <option value="4">2nd Warning</option>
                          <option value="5">Suspension</option>
                          <option value="6">Dismissal</option>
                          <?php
                      } elseif ($row[8] == 2) {
                          ?>
                          <option value="1">Justified</option>
                          <option value="2" Selected>Reprimanded</option>
                          <option value="3">1st Warning</option>
                          <option value="4">2nd Warning</option>
                          <option value="5">Suspension</option>
                          <option value="6">Dismissal</option>
                          <?php
                      } elseif ($row[8] == 3) {
                          ?>
                          <option value="1">Justified</option>
                          <option value="2">Reprimanded</option>
                          <option value="3" Selected>1st Warning</option>
                          <option value="4">2nd Warning</option>
                          <option value="5">Suspension</option>
                          <option value="6">Dismissal</option>
                          <?php
                      } elseif ($row[8] == 4) {
                          ?>
                          <option value="1">Justified</option>
                          <option value="2">Reprimanded</option>
                          <option value="3">1st Warning</option>
                          <option value="4" Selected>2nd Warning</option>
                          <option value="5">Suspension</option>
                          <option value="6">Dismissal</option>
                          <?php
                      } elseif ($row[8] == 5) {
                          ?>
                          <option value="1">Justified</option>
                          <option value="2">Reprimanded</option>
                          <option value="3">1st Warning</option>
                          <option value="4">2nd Warning</option>
                          <option value="5" Selected>Suspension</option>
                          <option value="6">Dismissal</option>
                          <?php
                      } elseif ($row[8] == 6) {
                          ?>
                          <option value="1">Justified</option>
                          <option value="2">Reprimanded</option>
                          <option value="3">1st Warning</option>
                          <option value="4">2nd Warning</option>
                          <option value="5">Suspension</option>
                          <option value="6" Selected>Dismissal</option>
                          <?php
                      }
                      ?>
                  </select>
                  </div>
              </div>
              </div>
              <div class="row">
              <label class="col-sm-4 col-form-label">Date Employee Signed *</label>
              <div class="col-sm-8">
                  <div class="form-group">
                      <input class="form-control" type="date" name="ee_signed" required="true" value="<?php echo $row[9] ?>" />
                  </div>
              </div>
              </div>
              <div class="row">
              <label class="col-sm-4 col-form-label">Date Supervisor Signed *</label>
              <div class="col-sm-8">
                  <div class="form-group">
                      <input class="form-control" type="date" name="sup_signed" required="true" value="<?php echo $row[10] ?>" />
                  </div>
              </div>
              </div>
              <div class="card-footer ml-auto mr-auto">
                <input type="hidden" name="did" value="<?php echo $did ?>">
                <input type="hidden" name="SubmitEditAction" value="1">
                <button type="submit" class="btn btn-warning">Update Disciplinary Action</button>
              </div>
          </div>
      </div>
  </form>
  </div>
  <?php

}

function DeleteAction($did) {

  $sql = "SELECT DATE_FORMAT(d.ddate, '%b %e, %Y'), CONCAT(e.LastName,', ',e.FirstName), 
            vt.vname, d.v_others, DATE_FORMAT(d.vdtime, '%b %e, %Y %h:%i %p'), 
            d.vplace, d.stmt_er, d.stmt_ee, d.decision, DATE_FORMAT(d.ee_signed, '%b %e, %Y'),
            DATE_FORMAT(d.sup_signed, '%b %e, %Y'), CONCAT(u.LastName,', ',u.FirstName), 
            DATE_FORMAT(d.UserDTime, '%b %e, %Y %h:%i %p')
          FROM employees_disciplinaries d 
            INNER JOIN employees e ON d.EmployeeID = e.EmployeeID 
            INNER JOIN violation_types vt ON d.vid = vt.vid 
            INNER JOIN users u ON d.UserID = u.UserID 
          WHERE d.did = '$did'";
  $res = query($sql); 
  $row = fetch_array($res); 

  if ($row[8] == 1) { $decision = 'Justified'; 
  } elseif ($row[8] == 2) { $decision = 'Reprimanded'; 
  } elseif ($row[8] == 3) { $decision = '1st Warning'; 
  } elseif ($row[8] == 4) { $decision = '2nd Warning'; 
  } elseif ($row[8] == 5) { $decision = 'Suspension'; 
  } elseif ($row[8] == 6) { $decision = 'Dismissal'; 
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
      <div class="card-header card-header-danger card-header-icon">
          <div class="card-icon">
          <i class="material-icons">warning</i>
          </div>
          <h3 class="card-title text-danger">Delete Disciplinary Action</h3>
          </div>
          <div class="card-body ">

          <div class="row">
          <label class="col-sm-4 col-form-label">Date </label>
          <div class="col-sm-8">
              <div class="form-group">
              <input class="form-control" type="text" readonly="true" value="&nbsp;<?php echo $row[0] ?>" />
              </div>
          </div>
          </div>
          <div class="row">
          <label class="col-sm-4 col-form-label">Employee</label>
          <div class="col-sm-8">
              <div class="form-group">
                  <input class="form-control" type="text" name="cname" readonly="true" value="&nbsp;<?php echo $row[1] ?>" />
              </div>
          </div>
          </div>
          <div class="row">
          <label class="col-sm-4 col-form-label">Violation</label>
          <div class="col-sm-8">
              <div class="form-group">
                  <input class="form-control" type="text" name="cname" readonly="true" value="&nbsp;<?php echo $row[2] ?>" />
              </div>
          </div>
          </div>
          <div class="row">
          <label class="col-sm-4 col-form-label">Other Violations (if any)</label>
          <div class="col-sm-8">
              <div class="form-group">
                  <input class="form-control" type="text" name="bdate" readonly="true" value="&nbsp;<?php echo $row[3] ?>" />
              </div>
          </div>
          </div>
          <div class="row">
          <label class="col-sm-4 col-form-label">Date/Time of Violation</label>
          <div class="col-sm-8">
              <div class="form-group">
                  <input class="form-control" type="text" name="bplace" readonly="true" value="&nbsp;<?php echo $row[4] ?>" />
              </div>
          </div>
          </div>
          <div class="row">
          <label class="col-sm-4 col-form-label">Place of Violation</label>
          <div class="col-sm-8">
              <div class="form-group">
                  <input class="form-control" type="text" name="bplace" readonly="true" value="&nbsp;<?php echo $row[5] ?>" />
              </div>
          </div>
          </div>
          <div class="row">
          <label class="col-sm-4 col-form-label">Employer's Statement</label>
          <div class="col-sm-8">
              <div class="form-group">
                  <input class="form-control" type="text" name="bplace" readonly="true" value="&nbsp;<?php echo $row[6] ?>" />
              </div>
          </div>
          </div>
          <div class="row">
          <label class="col-sm-4 col-form-label">Employee's Statement</label>
          <div class="col-sm-8">
              <div class="form-group">
                  <input class="form-control" type="text" name="bplace" readonly="true" value="&nbsp;<?php echo $row[7] ?>" />
              </div>
          </div>
          </div>
          <div class="row">
          <label class="col-sm-4 col-form-label">Decision</label>
          <div class="col-sm-8">
              <div class="form-group">
                  <input class="form-control" type="text" name="bplace" readonly="true" value="&nbsp;<?php echo $decision ?>" />
              </div>
          </div>
          </div>
          <div class="row">
          <label class="col-sm-4 col-form-label">Date Employee Signed</label>
          <div class="col-sm-8">
              <div class="form-group">
                  <input class="form-control" type="text" name="bplace" readonly="true" value="&nbsp;<?php echo $row[9] ?>" />
              </div>
          </div>
          </div>
          <div class="row">
          <label class="col-sm-4 col-form-label">Date Employer Signed</label>
          <div class="col-sm-8">
              <div class="form-group">
                  <input class="form-control" type="text" name="bplace" readonly="true" value="&nbsp;<?php echo $row[10] ?>" />
              </div>
          </div>
          </div>
          <div class="row">
          <label class="col-sm-4 col-form-label">Updated By</label>
          <div class="col-sm-8">
              <div class="form-group">
                  <input class="form-control" type="text" name="bplace" readonly="true" value="&nbsp;<?php echo $row[11] ?>" />
              </div>
          </div>
          </div>
          <div class="row">
          <label class="col-sm-4 col-form-label">Date Updated</label>
          <div class="col-sm-8">
              <div class="form-group">
                  <input class="form-control" type="text" name="bplace" readonly="true" value="&nbsp;<?php echo $row[12] ?>" />
              </div>
          </div>
          </div>
          <div class="card-footer ml-auto mr-auto">
              <input type="hidden" name="did" value="<?php echo $did ?>">
              <input type="hidden" name="SubmitDeleteAction" value="1">
              <button type="submit" class="btn btn-danger">Delete Disciplinary Action</button>
          </div>

      </div>
      </div>
      </form>
  </div>
  <?php

}

