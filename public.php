<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['feature'])) {
    $feature = $_GET['feature']; 
} else {
    $feature = 'BrowseJobPostings';
}

if ($feature == 'BrowseJobPostings') { $title = 'Browse Job Postings'; $page_num = 1; 
} elseif ($feature == 'ApplyForJob') { $title = 'Apply to Job Posting'; $page_num = 1; 
} elseif ($feature == 'ViewApplicant') { $title = 'View Applicant'; $page_num = 1; 
}

include("db.php");
include("fxns.php");
include("html.php");
define('PAGE', 'jobs.php'); 

$sql = "SELECT config_value FROM config WHERE config_name = 'company name'";
$company_res = query($sql); 
$company_row = fetch_array($company_res); 
$company_name = $company_row[0]; 

$DirectoryName = basename(__DIR__); 

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <link rel="icon" type="image/png" href="assets/img/icon.png"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title><?php echo $title ?></title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css">
    <!-- CSS Files -->
    <link href="assets/css/material-dashboard.css?v=2.1.2" rel="stylesheet" />
</head>

<body class="">
  <?php
  $sql = "SELECT BusinessName FROM account";
  $bres = query($sql); 
  $brow = fetch_array($bres); 
  $BusinessName = $brow[0]; 
  ?>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-transparent navbar-absolute fixed-top">
    <div class="container">
      <div class="navbar-wrapper">
        <a class="navbar-brand" href="javascript:;"><?php echo $BusinessName ?> Job Postings</a>
      </div>
      <button class="navbar-toggler" type="button" data-toggle="collapse" aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
        <span class="sr-only">Toggle navigation</span>
        <span class="navbar-toggler-icon icon-bar"></span>
        <span class="navbar-toggler-icon icon-bar"></span>
        <span class="navbar-toggler-icon icon-bar"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end">
        <ul class="navbar-nav">
          <li class="nav-item ">
            <a href="login.php" class="nav-link">
              <i class="material-icons">fingerprint</i>
              Login
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- End Navbar -->
  <div class="wrapper wrapper-full-page">
    <div class="main-panel">
        <div class="content">
            <div class="content">
                <div class="container-fluid">

                    <?php

                    if ($feature == 'BrowseJobPostings') {
                        ?>

                        <div class="col-md-12">
                            <div class="card">
                            <div class="card-header card-header-success card-header-icon">
                                <div class="card-icon">
                                <i class="material-icons">person</i>
                                </div>
                                <h3 class="card-title text-success">Job Postings</h3>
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
                                                    <button type="button" rel="tooltip" title="Apply Job Posting" class="btn btn-success btn-link">
                                                        <a class="text-success" href="public.php?feature=ApplyForJob&RequestID=<?php echo $row[0] ?>">Apply</a>
                                                    </button>
                                                </td>
                                                <td class="td-actions text-center"><?php echo $row[1] ?></td>
                                                <td><?php echo $row[2] ?></td>
                                                <td><?php echo $row[3] ?></td>
                                                <td><?php echo $row[4] ?></td>
                                                <td class="td-actions text-center"><?php echo $row[5] ?></td>
                                                <td class="td-actions text-center"><?php echo $row[6] ?></td>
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

                    } elseif ($feature == 'ApplyForJob') {

                        $RequestID = $_GET['RequestID']; 

                        $sql = "SELECT r.rcode, d.DepartmentName, p.PositionName, DATE_FORMAT(r.date_needed, '%m/%d/%Y'), 
                                    r.request_reason, r.required_experience, r.age_min, r.age_max, 
                                    r.prefer_sex, p.overview, p.jobdesc, p.qualification
                                FROM requisitions r 
                                    INNER JOIN departments d ON r.DepartmentID = d.DepartmentID
                                    INNER JOIN positions p ON r.PositionID = p.PositionID 
                                WHERE r.RequestID = '$RequestID'";
                        $res = query($sql); 
                        $row = fetch_array($res); 
                        free_result($res);
                        ?>
                        <div class="row">

                        <div class="col-md-6">
                            <div class="card ">
                                <div class="card-header card-header-icon card-header-success">
                                    <div class="card-icon">
                                        <i class="material-icons">perm_identity</i>
                                    </div>
                                    <h4 class="card-title">Job Posting Details</h4>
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
                                                    <td>Business Unit</td>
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
                                            <tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <form class="form-horizontal" action="modules/public_forms.php" enctype="multipart/form-data" method="POST">
                                <div class="card ">
                                    <div class="card-header card-header-icon card-header-success">
                                        <div class="card-icon">
                                            <i class="material-icons">perm_identity</i>
                                        </div>
                                        <h4 class="card-title">Applicant's Information</h4>
                                    </div>
                                    <div class="card-body">

                                        <div class="row">
                                            <label class="col-sm-4 col-form-label">Desired Salary *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="number" name="desired_salary" step="0.25" required="true" <?php if (isset($_GET['desired_salary'])) { ?>value="<?php echo $_GET['desired_salary'] ?>"<?php } else { ?>value="0.00"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">First Name *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="fname" required="true" <?php if (isset($_GET['fname'])) { ?>value="<?php echo $_GET['fname'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Middle Name *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="mname" required="true" <?php if (isset($_GET['mname'])) { ?>value="<?php echo $_GET['mname'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Last Name *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="lname" required="true" <?php if (isset($_GET['lname'])) { ?>value="<?php echo $_GET['lname'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Extension Name </label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="ename" <?php if (isset($_GET['ename'])) { ?>value="<?php echo $_GET['ename'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Sex</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <select id="sex" name="sex" required="required" class="custom-select">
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
                                            <label class="col-sm-4 col-form-label">Street Address *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="st_addr" required="true" <?php if (isset($_GET['st_addr'])) { ?>value="<?php echo $_GET['st_addr'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Barangay Address *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="brgy_addr" required="true" <?php if (isset($_GET['brgy_addr'])) { ?>value="<?php echo $_GET['brgy_addr'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">City Address *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="city_addr" required="true" <?php if (isset($_GET['city_addr'])) { ?>value="<?php echo $_GET['city_addr'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Permanent Address *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="perm_addr" required="true" <?php if (isset($_GET['perm_addr'])) { ?>value="<?php echo $_GET['perm_addr'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Telephone No</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="pds_tel_no" <?php if (isset($_GET['pds_tel_no'])) { ?>value="<?php echo $_GET['pds_tel_no'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Cellphone No. *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="pds_cp_no" required="true" <?php if (isset($_GET['pds_cp_no'])) { ?>value="<?php echo $_GET['pds_cp_no'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Email Address *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="email" required="true" <?php if (isset($_GET['email'])) { ?>value="<?php echo $_GET['email'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Birth Date *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="date" name="bdate" required="true" <?php if (isset($_GET['bdate'])) { ?>value="<?php echo $_GET['bdate'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Birth Place *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="bplace" required="true" <?php if (isset($_GET['bplace'])) { ?>value="<?php echo $_GET['bplace'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Civil Status *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <select id="sex" name="civil_stat" required="required" class="custom-select">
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
                                            <label class="col-sm-4 col-form-label">Spouse's Surname</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="s_lname" <?php if (isset($_GET['s_lname'])) { ?>value="<?php echo $_GET['s_lname'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Spouse's First Name</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="s_fname" <?php if (isset($_GET['s_fname'])) { ?>value="<?php echo $_GET['s_fname'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Spouse's Middle Name</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="s_mname" <?php if (isset($_GET['s_mname'])) { ?>value="<?php echo $_GET['s_mname'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Spouse's Extension Name</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="s_ename" <?php if (isset($_GET['s_ename'])) { ?>value="<?php echo $_GET['s_ename'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Spouse's Birth Date</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="date" name="s_bdate" <?php if (isset($_GET['s_bdate'])) { ?>value="<?php echo $_GET['s_bdate'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Spouse's Birth Place</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="s_bplace" <?php if (isset($_GET['s_bplace'])) { ?>value="<?php echo $_GET['s_bplace'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Spouse's Occupation</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="s_occupation" <?php if (isset($_GET['s_occupation'])) { ?>value="<?php echo $_GET['s_occupation'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Spouse's Employer</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="s_employer" <?php if (isset($_GET['s_employer'])) { ?>value="<?php echo $_GET['s_employer'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Employer's Address</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="s_employer_addr" <?php if (isset($_GET['s_employer_addr'])) { ?>value="<?php echo $_GET['s_employer_addr'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Employer's Telephone No.</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="s_employer_num" <?php if (isset($_GET['s_employer_num'])) { ?>value="<?php echo $_GET['s_employer_num'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">T.I.N. </label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="tin" <?php if (isset($_GET['tin'])) { ?>value="<?php echo $_GET['tin'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">SSS No.</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="sss_id" <?php if (isset($_GET['sss_id'])) { ?>value="<?php echo $_GET['sss_id'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">PhilHealth No.</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="philhealth" <?php if (isset($_GET['philhealth'])) { ?>value="<?php echo $_GET['philhealth'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Pag-Ibig No.</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="pagibig" <?php if (isset($_GET['pagibig'])) { ?>value="<?php echo $_GET['pagibig'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">PRC No.</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="prc_num" <?php if (isset($_GET['prc_num'])) { ?>value="<?php echo $_GET['prc_num'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Civil Service No.</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="cse_num" <?php if (isset($_GET['cse_num'])) { ?>value="<?php echo $_GET['cse_num'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Elementary School *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="elem_school" required="true" <?php if (isset($_GET['elem_school'])) { ?>value="<?php echo $_GET['elem_school'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Year Graduated *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="number" min="1970" max="2020" name="elem_grad" required="true" <?php if (isset($_GET['elem_grad'])) { ?>value="<?php echo $_GET['elem_grad'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">High School *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="hs_school" required="true" <?php if (isset($_GET['hs_school'])) { ?>value="<?php echo $_GET['hs_school'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Year Graduated *</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="number" min="1970" max="2020" name="hs_grad" required="true" <?php if (isset($_GET['hs_grad'])) { ?>value="<?php echo $_GET['hs_grad'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Vocational School</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="voc_school" <?php if (isset($_GET['voc_school'])) { ?>value="<?php echo $_GET['voc_school'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Year Graduated</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="number" min="1970" max="2020" name="voc_grad" <?php if (isset($_GET['voc_grad'])) { ?>value="<?php echo $_GET['voc_grad'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">College / University</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="coll_school" <?php if (isset($_GET['coll_school'])) { ?>value="<?php echo $_GET['coll_school'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Year Graduated</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="number" min="1970" max="2020" name="coll_grad" <?php if (isset($_GET['coll_grad'])) { ?>value="<?php echo $_GET['coll_grad'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">College Degree</label>
                                            <div class="col-sm-8">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="coll_degree" <?php if (isset($_GET['coll_degree'])) { ?>value="<?php echo $_GET['coll_degree'] ?>"<?php } ?> />
                                                </div>
                                            </div>
                                            <label class="col-sm-4 col-form-label">Attach Resume (PDF)</label>
                                            <div class="col-sm-8"><input type="file" name="myfile" enctype="multipart/form-data"></div>
                                            <label class="col-sm-4 col-form-label"></label>
                                            <label class="col-sm-8"><br /><input type="checkbox" name="consent" value="1" required />&nbsp; &nbsp; I give consent to <?php echo $BusinessName ?> to use my personal information for recruitment and job application processes</label>
                                        </div>
                                        <div class="card-footer ml-auto mr-auto">
                                            <input type="hidden" name="DirectoryName" value="<?php echo $DirectoryName ?>">
                                            <input type="hidden" name="RequestID" value="<?php echo $RequestID ?>">
                                            <input type="hidden" name="SubmitApplication" value="1">
                                            <button type="submit" class="btn btn-success">Submit Application</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        </div>
                        <?php

                    } elseif ($feature == 'ViewApplicant') {

                        if (isset ($_GET['aid'])) {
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
                            <div class="col-md-6">
                                <?php
                                if (isset ($_GET['SubmitApplication']) && $_GET['SubmitApplication'] == 1) {
                                    $message = 'Application submitted into the system.'; 
                                    success_message($message); 
                                }
                                ?>
                                <form class="form-horizontal" method="POST">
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
                                </form>
                            </div>
                            <?php
                        }
    
                    }
                    ?>

                </div>
            </div>
        </div>
    </div>
  </div>
</body>
</html>
<?php

