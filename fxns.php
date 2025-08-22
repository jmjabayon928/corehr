<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function access_denied() {
	?>
    
	<div class="alert alert-danger alert-with-icon" data-notify="container">
		<i class="material-icons" data-notify="icon">notifications</i>
		<button type="button" class="close" data-dismiss="alert" aria-label="Close">
			<i class="material-icons">close</i>
		</button>
		<h2>Access Denied!</h2>
		<span data-notify="message">Please contact your system administrator to access this module.</span>
	</div>

	<?php
}

function log_user($log_type, $table_name, $pkid) {
	//date_default_timezone_set('Asia/Manila');
	$sql = "INSERT INTO logs( LogDtime, LogType, UserID, TableName, PKID ) 
			VALUES( NOW(), '$log_type', '$_SESSION[UserID]', '$table_name', '$pkid' )";
	query($sql); 
}

function query($sql) {
	//date_default_timezone_set('Asia/Manila');
	global $connection;
	
	mysqli_query($connection, "SET SESSION time_zone = '+8:00'");
	
	$result = mysqli_query($connection, $sql) or die(mysqli_error($connection));; 
	
	return $result; 
}

function query2($sql) {
	//date_default_timezone_set('Asia/Manila');
	global $connection2;
	
	mysqli_query($connection2, "SET SESSION time_zone = '+8:00'");
	
	$result = mysqli_query($connection2, $sql) or die(mysqli_error($connection2));; 
	
	return $result; 
}

function num_rows($sql) {
	$num = mysqli_num_rows($sql); 
	
	return $num;
}

function fetch_array($sql) {
	$fetch = mysqli_fetch_array($sql, MYSQLI_NUM); 
	return $fetch; 
}

function free_result($sql) {
	mysqli_free_result($sql);
}

function real_escape_string($string) {
	global $connection;
	
	$escaped_string = mysqli_real_escape_string($connection, $string);
	
	return $escaped_string; 
}

function clean_input($data) {
	$data = trim($data); 
	$data = stripslashes($data); 
	$data = htmlspecialchars($data); 
	$data = real_escape_string($data); 
	return $data; 
}

function clean_input2($data) {
	$data = trim($data); 
	$data = stripslashes($data); 
	$data = htmlspecialchars($data); 
	//$data = real_escape_string($data); 
	return $data; 
}

function validate_feature($feature) {
	// 1 is super user, 2 is admin
	if ( $_SESSION['UserLevel'] == 1 || $_SESSION['UserLevel'] == 2 ) { 
		if (validate_user() == true) return true;
	} else {
		// check if user is allowed in this page
		$sql = "SELECT af.afID
				FROM users_accesses ua 
					INNER JOIN accesses a ON ua.AccessID = a.AccessID
					INNER JOIN accesses_features af ON a.AccessID = af.AccessID
					INNER JOIN features f ON af.FeatureID = F.FeatureID
				WHERE ua.UserID = '$_SESSION[UserID]' AND f.FeatureName = '$feature'";
		$res = query($sql); 
		$num = num_rows($res); 
		
		if ($num > 0) { 
			return true;
		} else { 
			return false; 
		}
		free_result($res); 
	}
}

function validate_user() {
	// inactivity period
	$inactivity = 30;
	
	// cookie values
	$user_id = $_COOKIE['user_id'];
	$cookie_id = $_COOKIE['cookie_id'];
	$cookie_key = $_COOKIE['cookie_key'];
	$cookie_token = $_COOKIE['cookie_token'];
	
	// session-database values
	$sql = "SELECT SessionID, SessionKey, SessionToken, Activity
			FROM sessions
			WHERE UserID = '$_SESSION[UserID]'";
	$res = query($sql); 
	$row = fetch_array($res);
	
	$session_id = $row[0]; 
	$session_key = $row[1]; 
	$session_token = $row[2]; 
	$activity = $row[3]; 
	
	free_result($res); 
	
	// check if session id in database is the same with the server's session and and cookie session id
	if ( ($session_id != session_id()) || ($session_id != $_COOKIE['cookie_id']) ) {
		mismatched_ids();
	} 
	// check if key in database is the same witht the server's session key and cookie key
	elseif ( ($session_key != $_SESSION['SessionKey']) || ($session_key != $_COOKIE['cookie_key']) ) {
		mismatched_keys();
	} 
	// check if token in database is the same witht the server's session token and cookie token
	elseif ( ($session_token != $_SESSION['SessionToken']) || ($session_token != $_COOKIE['cookie_token']) ) {
		mismatched_tokens();
	} 
	// check if session user id is the same with cookie user id
	elseif ( $_SESSION['UserID'] != $_COOKIE['user_id'] ) {
		mismatched_users();
	}
	// verify if the user has been inactive for $inactivity mins
	elseif( time() > ( $activity + ($inactivity * 60) ) ) {
		$inactive = (time() - $activity) / 60; 
		show_session_expired($inactive);
	} else { 
		update_user();
		delete_inactive();
		return true;
	}
}

function delete_inactive() {
	$maxtime = time() - 1800;
	query("DELETE FROM sessions WHERE activity < '$maxtime'");
}

function update_user() {
	/*
	// update the session id
	session_regenerate_id();
	
	// update sessions table
	$sql = "UPDATE sessions 
			SET session_id = '".session_id()."',
				session_token = '".md5("sodium chloride".session_id())."',
				refurl = '$_SERVER[HTTP_REFERER]', 
				activity = '".time()."' 
			WHERE user_id = '$_SESSION[user_id]' LIMIT 1";
	query($sql);
	
	// update the cookies
	setcookie('cookie_id', session_id());
	setcookie('cookie_token', md5("sodium chloride".session_id())); 
	*/
	
	// update sessions table
	$sql = "UPDATE sessions 
			SET ReferenceURL = '$_SERVER[HTTP_REFERER]', 
				Activity = '".time()."' 
			WHERE UserID = '$_SESSION[UserID]' LIMIT 1";
	query($sql);
}

function mismatched_ids() {
	$sql = "DELETE FROM sessions WHERE UserID = '$_SESSION[UserID]' LIMIT 1";
	
	if (@query($sql)) {
		// destroy session
		unset($_SESSION);
		session_destroy(); 
		
		// destroy cookie
		setcookie('user_id', '', time() - 3600);
		setcookie('cookie_id', '', time() - 3600);
		setcookie('cookie_key', '', time() - 3600);
		setcookie('cookie_token', '', time() - 3600);
		
		// redirect the user to login page
		header('location: login.php?mismatched=1');
		exit();
	}
}

function mismatched_keys() {
	$sql = "DELETE FROM sessions WHERE UserID = '$_SESSION[UserID]' LIMIT 1";
	
	if (@query($sql)) {
		// destroy session
		unset($_SESSION);
		session_destroy(); 
		
		// destroy cookie
		setcookie('user_id', '', time() - 3600);
		setcookie('cookie_id', '', time() - 3600);
		setcookie('cookie_key', '', time() - 3600);
		setcookie('cookie_token', '', time() - 3600);
		
		// redirect the user to login page
		header('location: login.php?mismatched=2');
		exit();
	}
}

function mismatched_tokens() {
	$sql = "DELETE FROM sessions WHERE UserID = '$_SESSION[UserID]' LIMIT 1";
	
	if (@query($sql)) {
		// destroy session
		unset($_SESSION);
		session_destroy(); 
		
		// destroy cookie
		setcookie('user_id', '', time() - 3600);
		setcookie('cookie_id', '', time() - 3600);
		setcookie('cookie_key', '', time() - 3600);
		setcookie('cookie_token', '', time() - 3600);
		
		// redirect the user to login page
		header('location: login.php?mismatched=3');
		exit();
	}
}

function mismatched_users() {
	$sql = "DELETE FROM sessions WHERE UserID = '$_SESSION[UserID]' LIMIT 1";
	
	if (@query($sql)) {
		// destroy session
		unset($_SESSION);
		session_destroy(); 
		
		// destroy cookie
		setcookie('user_id', '', time() - 3600);
		setcookie('cookie_id', '', time() - 3600);
		setcookie('cookie_key', '', time() - 3600);
		setcookie('cookie_token', '', time() - 3600);
		
		// redirect the user to login page
		header('location: login.php?mismatched=4');
		exit();
	}
}

function show_session_expired($inactive) {
	$sql = "DELETE FROM sessions WHERE UserID = '$_SESSION[UserID]' LIMIT 1";
	
	if (@query($sql)) {
		// destroy cookie
		setcookie('user_id', '', time() - 3600);
		setcookie('cookie_id', '', time() - 3600);
		setcookie('cookie_key', '', time() - 3600);
		setcookie('cookie_token', '', time() - 3600);
		
		// destroy session
		unset($_SESSION);
		session_destroy(); 
		
		// redirect the user to login page
		header('location: login.php?expire='.$inactive);
		exit();
	}
}


function show_menu($page_grp, $page_num) {
	?>
	<ul class="nav">
		<?php
		?>
		<li class="nav-item <?php echo $page_grp == 1 ? 'active' : '' ?>">
			<a class="nav-link" href="index.php">
				<i class="material-icons">dashboard</i>
				<p> Dashboard </p>
			</a>
		</li>
		<li class="nav-item <?php echo $page_grp == 2 ? 'active' : '' ?>">
			<a class="nav-link" data-toggle="collapse" href="#EmpManagement">
				<i class="material-icons">person</i>
				<p> Employee Management
				<b class="caret"></b>
				</p>
			</a>
			<div class="collapse <?php echo $page_grp == 2 ? 'show' : '' ?>" id="EmpManagement">
				<ul class="nav">
					<li class="nav-item <?php if ($page_grp == 2 && $page_num == 1) echo 'active'; ?>">
						<a class="nav-link" href="hris.php?feature=BrowseEmployees">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> All Employees </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 2 && $page_num == 2) echo 'active'; ?>">
						<a class="nav-link" href="hris.php?feature=BrowsePromotions">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Promotions </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 2 && $page_num == 3) echo 'active'; ?>">
						<a class="nav-link" href="hris.php?feature=BrowseSeparations">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Separations </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 2 && $page_num == 4) echo 'active'; ?>">
						<a class="nav-link" href="hris.php?feature=BrowseActions">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Disciplinary Actions </span>
						</a>
					</li>
					<!--
					<li class="nav-item <?php if ($page_grp == 2 && $page_num == 5) echo 'active'; ?>">
						<a class="nav-link" href="hris.php?feature=BrowseEvaluations">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Performance Evaluation </span>
						</a>
					</li>
					-->
				</ul>
			</div>
		</li>
		<li class="nav-item <?php echo $page_grp == 3 ? 'active' : '' ?>">
			<a class="nav-link" data-toggle="collapse" href="#PayManagement">
				<i class="fa fa-rub"></i>
				<p> Payroll Management
				<b class="caret"></b>
				</p>
			</a>
			<div class="collapse <?php echo $page_grp == 3 ? 'show' : '' ?>" id="PayManagement">
				<ul class="nav">
					<li class="nav-item <?php if ($page_grp == 3 && $page_num == 1) echo 'active'; ?>">
						<a class="nav-link" href="payrolls.php?feature=BrowseAttendance">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Time Keeping </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 3 && $page_num == 2) echo 'active'; ?>">
						<a class="nav-link" href="payrolls.php?feature=BrowseOutputs">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Employees' Output </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 3 && $page_num == 3) echo 'active'; ?>">
						<a class="nav-link" href="payrolls.php?feature=BrowseOvertime">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Overtime </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 3 && $page_num == 4) echo 'active'; ?>">
						<a class="nav-link" href="payrolls.php?feature=BrowseLeaveApplications">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Leave Applications </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 3 && $page_num == 5) echo 'active'; ?>">
						<a class="nav-link" href="payrolls.php?feature=BrowseLeaveCredits">
						<span class="sidebar-mini"> &mdash;</span>
						<span class="sidebar-normal"> Leave Credits </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 3 && $page_num == 6) echo 'active'; ?>">
						<a class="nav-link" href="payrolls.php?feature=BrowseLoans">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Loans </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 3 && $page_num == 7) echo 'active'; ?>">
						<a class="nav-link" href="payrolls.php?feature=BrowseDisbursements">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Disbursements </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 3 && $page_num == 8) echo 'active'; ?>">
						<a class="nav-link" href="payrolls.php?feature=BrowseBenefits">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Benefits </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 3 && $page_num == 9) echo 'active'; ?>">
						<a class="nav-link" href="payrolls.php?feature=BrowseAdjustments">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Adjustments, etc </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 3 && $page_num == 10) echo 'active'; ?>">
						<a class="nav-link" href="payrolls.php?feature=BrowseContributions">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Gov't Contributions, etc </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 3 && $page_num == 11) echo 'active'; ?>">
						<a class="nav-link" href="payrolls.php?feature=BrowsePayrolls">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Payrolls </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 3 && $page_num == 12) echo 'active'; ?>">
						<a class="nav-link" href="payrolls.php?feature=PayrollReports">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Payroll Reports </span>
						</a>
					</li>
				</ul>
			</div>
		</li>
		<li class="nav-item <?php echo $page_grp == 5 ? 'active' : '' ?>">
			<a class="nav-link" href="assets.php">
				<i class="material-icons">inventory</i>
				<p> Asset Management </p>
			</a>
		</li>
		<li class="nav-item <?php echo $page_grp == 6 ? 'active' : '' ?>">
			<a class="nav-link" data-toggle="collapse" href="#Reports">
				<i class="fa fa-line-chart" aria-hidden="true"></i>
				<p> Reports
				<b class="caret"></b>
				</p>
			</a>
			<div class="collapse <?php echo $page_grp == 6 ? 'show' : '' ?>" id="Reports">
				<ul class="nav">
					<li class="nav-item <?php if ($page_grp == 6 && $page_num == 1) echo 'active'; ?>">
						<a class="nav-link" href="reports.php?feature=ReportsHRIS">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Employee Management </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 6 && $page_num == 2) echo 'active'; ?>">
						<a class="nav-link" href="reports.php?feature=ReportsPayroll">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Payroll Management </span>
						</a>
					</li>
					<li class="nav-item <?php if ($page_grp == 6 && $page_num == 4) echo 'active'; ?>">
						<a class="nav-link" href="reports.php?feature=ReportsAsset">
						<span class="sidebar-mini"> &mdash; </span>
						<span class="sidebar-normal"> Asset Management </span>
						</a>
					</li>
				</ul>
			</div>
		</li>
		<!--
		<li class="nav-item <?php echo $page_grp == 7 ? 'active' : '' ?>">
			<a class="nav-link" href="manual.php">
				<i class="material-icons">book</i>
				<p> Capstone HRIS Manual </p>
			</a>
		</li>
		-->
	</ul>
	<?php
}

function quick_links() {
	?>
	<div class="col-12">
		<div class="dropdown">
			<button class="dropdown-toggle btn btn-outline-success btn-round btn-lg" type="button" id="multiDropdownMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				Add New
			</button>
			<div class="dropdown-menu dropdown-menu" aria-labelledby="servicesDropdown">
				<div class="d-md-flex align-items-start justify-content-start">
					<div>   
						<div class="dropdown-header"><h5>Settings</h5></div>
						<a class="dropdown-item" href="settings.php?feature=AddWorkHours">Working Hour</a>
						<a class="dropdown-item" href="settings.php?feature=AddDepartment">Department</a>
						<a class="dropdown-item" href="settings.php?feature=AddPosition">Position</a>
						<a class="dropdown-item" href="settings.php?feature=AddCycle">Payroll Cycle</a>
						<a class="dropdown-item" href="settings.php?feature=AddUser">System User</a>
						<a class="dropdown-item" href="settings.php?feature=AddCategory">Asset Category</a>
					</div>
					<div>   
						<div class="dropdown-header"><h5>Workforce Management</h5></div>
						<a class="dropdown-item" href="hris.php?feature=AddEmployee">Employee</a>
						<a class="dropdown-item" href="hris.php?feature=AddPromotion">Promotion</a>
						<a class="dropdown-item" href="hris.php?feature=AddSeparation">Separation</a>
						<a class="dropdown-item" href="hris.php?feature=AddAction">Disciplinary Action</a>
					</div>
					<div>
						<div class="dropdown-header"><h5>Payroll Management</h5></div>
						<a class="dropdown-item" href="payrolls.php?feature=AddAttendance">Attendance</a>
						<a class="dropdown-item" href="payrolls.php?feature=AddOutput">Employee - Output</a>
						<a class="dropdown-item" href="payrolls.php?feature=AddOvertime">Overtime</a>
						<a class="dropdown-item" href="payrolls.php?feature=AddLeaveApplication">Leave Application</a>
						<a class="dropdown-item" href="payrolls.php?feature=AddLoan">Loan</a>
						<a class="dropdown-item" href="payrolls.php?feature=AddBenefit">Employee - Benefit</a>
						<a class="dropdown-item" href="payrolls.php?feature=AddDisbursement">Disbursement</a>
						<a class="dropdown-item" href="payrolls.php?feature=PreparePayroll">Payroll</a>
					</div>
					<div>
						<div class="dropdown-header"><h5>Asset Management</h5></div>
						<a class="dropdown-item" href="assets.php?feature=AddAsset">Assets</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<br />
	<?php
}

function ShowNotificationSettings() {
	
	$notifications = 0; 

	// notifications - departments, positions, employees, shifts
	$sql = "SELECT DepartmentID FROM departments";
	$dres = query($sql); $dnum = num_rows($dres); 
	if ($dnum < 1) $notifications++; 

	$sql = "SELECT PositionID FROM positions";
	$pres = query($sql); $pnum = num_rows($pres); 
	if ($pnum < 1) $notifications++; 

	$sql = "SELECT WorkSchedID FROM work_hours"; 
	$wres = query($sql); $wnum = num_rows($wres); 
	if ($wnum < 1) $notifications++; 

	$sql = "SELECT CycleID FROM payrolls_cycles"; 
	$cres = query($sql); $cnum = num_rows($cres); 
	if ($cnum < 1) $notifications++; 

	$sql = "SELECT EmployeeID FROM employees";
	$eres = query($sql); $enum = num_rows($eres); 
	if ($enum < 1) $notifications++; 

	if ($notifications > 0) {
	  ?>
	  <li class="nav-item dropdown">
		<a class="nav-link" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
		  <i class="material-icons">notifications</i>
		  <span class="notification"><?php echo $notifications ?></span>
		  <p class="d-lg-none d-md-block">Notifications</p>
		</a>
		<div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
		  <?php
		  if ($dnum < 1) { ?><a class="dropdown-item" href="settings.php?feature=BrowseDepartments">You have <?php echo $dnum ?> department(s)</a><?php }
		  if ($pnum < 1) { ?><a class="dropdown-item" href="settings.php?feature=BrowsePositions">You have <?php echo $pnum ?> position title(s)</a><?php }
		  if ($wnum < 1) { ?><a class="dropdown-item" href="settings.php?feature=BrowseWorkHours">You have <?php echo $pnum ?> work shift(s)</a><?php }
		  if ($cnum < 1) { ?><a class="dropdown-item" href="settings.php?feature=BrowseCycles">You have <?php echo $pnum ?> payroll cycle(s)</a><?php }
		  if ($enum < 1) { ?><a class="dropdown-item" href="hris.php?feature=BrowseEmployees">You have <?php echo $enum ?> employee(s)</a><?php }
		  ?>
		</div>
	  </li>
	  <?php
	  free_result($dres); 
	  free_result($pres); 
	  free_result($eres); 
	}
	if ( $_SESSION['UserLevel'] == 1 || $_SESSION['UserLevel'] == 2 ) {
	  ?>
	  <li class="nav-item dropdown">
		<a class="nav-link" href="javascript:;" id="navbarDropdownProfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
		  <i class="material-icons">settings</i>
		  <p class="d-lg-none d-md-block">
			Settings
		  </p>
		</a>
		<div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownProfile">
		  <!-- <a class="dropdown-item" href="settings.php?feature=ViewAccount">View Account</a> -->
		  <a class="dropdown-item" href="settings.php?feature=BrowseDepartments">Departments</a>
		  <a class="dropdown-item" href="settings.php?feature=BrowsePositions">Positions</a>
		  <a class="dropdown-item" href="settings.php?feature=BrowseWorkHours">Work Hours / Shifts</a>
		  <a class="dropdown-item" href="settings.php?feature=BrowseCycles">Payroll Cycles</a>
		  <a class="dropdown-item" href="settings.php?feature=BrowseUsers">System Users</a>
		  <a class="dropdown-item" href="settings.php?feature=BrowseCategories">Asset Categories</a>
		</div>
	  </li>
	  <?php
	}

}

function success_message($message) {

	?>
	<div class="alert alert-success alert-with-icon" data-notify="container">
		<i class="material-icons" data-notify="icon">check</i>
		<button type="button" class="close" data-dismiss="alert" aria-label="Close">
		<i class="material-icons">close</i>
		</button>
		<span data-notify="icon" class="now-ui-icons ui-1_bell-53"></span>
		<span data-notify="message">
		<h4><?php echo $message ?></h4>
		</span>
	</div>
	<br />
	<?php

}

function form_error($serialized_message) {

	$message = unserialize($serialized_message);
	?>
	<div class="alert alert-danger alert-with-icon" data-notify="container">
	  <i class="material-icons" data-notify="icon">notifications</i>
	  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
		<i class="material-icons">close</i>
	  </button>
	  <span data-notify="icon" class="now-ui-icons ui-1_bell-53"></span>
	  <span data-notify="message">
		<h4>The following problems occurred: </h4>
		  <ol>
			<?php
			foreach ($message as $key => $value) {
			  ?><li><?php echo $value ?></li><?php
			}
			?>
		  </ol>
	  </span>
	</div>
	<br />
	<?php

}

function AddAttendance2($EmployeeID, $int_date) {

	// check for double entry first
	$sql = "SELECT aid FROM attendance WHERE EmployeeID = '$EmployeeID' AND TO_DAYS(adate) = '$int_date'";
	$res = query($sql); $num = num_rows($res); 
	if ($num > 0) { 
		return false; 
	} else {
		// get day of week
		$sql = "SELECT DAYOFWEEK(FROM_DAYS('$int_date'))";
		$gres = query($sql); $grow = fetch_array($gres); 
		$DayOfWeek = $grow[0]; 

		// check if date is a rest day for that employee 
		$sql = "SELECT rdid FROM employees_restdays 
				WHERE EmployeeID = '$EmployeeID' AND rday = '$DayOfWeek'
					AND YEAR(FROM_DAYS('$int_date')) = ryear 
					AND MONTH(FROM_DAYS('$int_date')) = rmonth";
		$er_res = query($sql); $er_num = num_rows($er_res); 

		// check if date falls on a holiday
		$sql = "SELECT htype FROM holidays WHERE TO_DAYS(FROM_DAYS('$int_date')) = TO_DAYS(hdate)";
		$hol_res = query2($sql); $hol_num = num_rows($hol_res); 
		if ($hol_num > 1) { // double holiday
			if ($er_num > 0) { $wdid = 8; $wdid_field = 'wdid8'; 
			} else { $wdid = 7; $wdid_field = 'wdid7'; 
			}
		} elseif ($hol_num > 0) {
			$hol_row = fetch_array($hol_res); 
			$htype = $hol_row[0]; 
			if ($htype == 1) {
				if ($er_num > 0) { $wdid = 6; $wdid_field = 'wdid6'; 
				} else { $wdid = 5; $wdid_field = 'wdid5'; 
				}
			} elseif ($htype == 2) {
				if ($er_num > 0) { $wdid = 4; $wdid_field = 'wdid4'; 
				} else { $wdid = 3; $wdid_field = 'wdid3'; 
				}
			}
		} else {
			// just a normal working day. 
			if ($er_num > 0) { $wdid = 2; $wdid_field = 'wdid2'; 
			} else { $wdid = 1; $wdid_field = 'wdid1'; 
			}
		}

		// get the rate for this work day
		$sql = "SELECT ".$wdid_field." FROM rates WHERE RName = 'WRate' AND RYear = YEAR(FROM_DAYS('$int_date'))";
		$rres = query2($sql); $rrow = fetch_array($rres); 
		$multiplier = $rrow[0]; 
		free_result($rres); 

		// get the work hours payroll type of employee
		$sql = "SELECT h.in1, h.out1, h.in2, h.out2, h.NumHrs, e.PayPeriod, e.DailyRate, e.MonthlyRate, e.wdtype 
				FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
				WHERE e.EmployeeID = '$EmployeeID'";
		$hres = query($sql); $hrow = fetch_array($hres); 
		
		$intended_in1 = $hrow[0]; 
		$intended_out1 = $hrow[1]; 
		$intended_in2 = $hrow[2]; 
		$intended_out2 = $hrow[3]; 
		$NumHrs = $hrow[4]; 
		$PayPeriod = $hrow[5]; 
		$DailyRate = $hrow[6]; 
		$MonthlyRate = $hrow[7]; 
		$wdtype = $hrow[8]; 
		$credit = 0.00; 
		$tardiness = 0; 
		$undertime = 0; 
		$pay = 0; 
		$deduction = 0; 

		if ($DailyRate > 0.00 && $MonthlyRate == 0.00) {
			$day_rate = $DailyRate; 
			$hr_rate = $DailyRate / $NumHrs; 
			$min_rate = ( $day_rate / $NumHrs ) / 60;
		} elseif ($DailyRate == 0.00 && $MonthlyRate > 0.00) {
			// get the number of work days in a year for this employee
			$sql = "SELECT wdays FROM working_days WHERE wdtype = '$wdtype' AND wdyear = YEAR(FROM_DAYS('$int_date'))";
			$wd_res = query2($sql); $wd_row = fetch_array($wd_res); 
			$wdays = $wd_row[0]; 
			free_result($wd_res); 
			$day_rate = ( $MonthlyRate * 12 ) / $wdays; 
			$hr_rate = $DailyRate / $NumHrs; 
			$min_rate = ($day_rate / $NumHrs ) / 60;
		}

		$status = 1; $credit = 1.0; $NightDiff = '0.00'; $remarks = 'Full Attendance'; $tardiness = 0; $undertime = 0; 
		$pay = $credit * $multiplier * $day_rate; 
		$deductions = 0.00; 
		
		// insert into attendance
		$sql = "INSERT INTO attendance( EmployeeID, adate, in1, out1, in2, out2, wdid, status, credit, multiplier, tardiness, undertime, NightDiff, remarks, pay, deduction, UserID, UserDTime )
				VALUES( '$EmployeeID', FROM_DAYS('$int_date'), '$intended_in1', '$intended_out1', '$intended_in2', '$intended_out2', '$wdid', '$status', '$credit', '$multiplier', '0', '0', '$NightDiff', '$remarks', '$pay', '$deduction', '$_SESSION[UserID]', NOW() )";
		if (query($sql)) {
			return true; 
		} else {
			return false; 
		}

	}

}

function AddEmployeeAttendance($EmployeeID, $adate, $in1, $out1, $in2, $out2, $remarks) {

	// check for double entry first
	$sql = "SELECT aid FROM attendance WHERE EmployeeID = '$EmployeeID' AND TO_DAYS(adate) = TO_DAYS('$adate')";
	$res = query($sql); $num = num_rows($res); 
	if ($num > 0) { 
		return false; 
	} else {
		// get day of week
		$sql = "SELECT DAYOFWEEK('$adate')";
		$gres = query($sql); $grow = fetch_array($gres); 
		$DayOfWeek = $grow[0]; 

		// check if date is a rest day for that employee 
		$sql = "SELECT rdid FROM employees_restdays 
				WHERE EmployeeID = '$EmployeeID' AND YEAR('$adate') = ryear AND MONTH('$adate') = rmonth AND rday = '$DayOfWeek'";
		$er_res = query($sql); $er_num = num_rows($er_res); 

		// check if date falls on a holiday
		$sql = "SELECT htype FROM holidays WHERE TO_DAYS('$adate') = TO_DAYS(hdate)";
		$hol_res = query2($sql); $hol_num = num_rows($hol_res); 
		if ($hol_num > 1) { // double holiday
			if ($er_num > 0) { $wdid = 8; $wdid_field = 'wdid8'; 
			} else { $wdid = 7; $wdid_field = 'wdid7'; 
			}
		} elseif ($hol_num > 0) {
			$hol_row = fetch_array($hol_res); 
			$htype = $hol_row[0]; 
			if ($htype == 1) {
				if ($er_num > 0) { $wdid = 6; $wdid_field = 'wdid6'; 
				} else { $wdid = 5; $wdid_field = 'wdid5'; 
				}
			} elseif ($htype == 2) {
				if ($er_num > 0) { $wdid = 4; $wdid_field = 'wdid4'; 
				} else { $wdid = 3; $wdid_field = 'wdid3'; 
				}
			}
		} else {
			// just a normal working day. 
			if ($er_num > 0) { $wdid = 2; $wdid_field = 'wdid2'; 
			} else { $wdid = 1; $wdid_field = 'wdid1'; 
			}
		}

		// get the rate for this work day
		$sql = "SELECT ".$wdid_field." FROM rates WHERE RName = 'WRate' AND RYear = YEAR('$adate')";
		$rres = query2($sql); $rrow = fetch_array($rres); 
		$multiplier = $rrow[0]; 
		free_result($rres); 

		// get the work hours payroll type of employee
		$sql = "SELECT h.in1, h.out1, h.in2, h.out2, h.NumHrs, e.PayPeriod, e.DailyRate, e.MonthlyRate, e.wdtype, e.EmployeeTypeID
				FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
				WHERE e.EmployeeID = '$EmployeeID'";
		$hres = query($sql); $hrow = fetch_array($hres); 
		
		$intended_in1 = $hrow[0]; 
		$intended_out1 = $hrow[1]; 
		$intended_in2 = $hrow[2]; 
		$intended_out2 = $hrow[3]; 
		$NumHrs = $hrow[4]; 
		$PayPeriod = $hrow[5]; 
		$DailyRate = $hrow[6]; 
		$MonthlyRate = $hrow[7]; 
		$wdtype = $hrow[8]; 
		$EmployeeTypeID = $hrow[9];
		$credit = 0.00; 
		$tardiness = 0; 
		$undertime = 0; 
		$pay = 0; 
		$deduction = 0; 

		if ($DailyRate > 0.00 && $MonthlyRate == 0.00) {
			$day_rate = $DailyRate; 
			$hr_rate = $DailyRate / $NumHrs; 
			$min_rate = ( $day_rate / $NumHrs ) / 60;
		} elseif ($DailyRate == 0.00 && $MonthlyRate > 0.00) {
			// get the number of work days in a year for this employee
			$sql = "SELECT wdays FROM working_days WHERE wdtype = '$wdtype' AND wdyear = YEAR('$adate')";
			$wd_res = query2($sql); $wd_row = fetch_array($wd_res); 
			$wdays = $wd_row[0]; 
			free_result($wd_res); 
			$day_rate = ( $MonthlyRate * 12 ) / $wdays; 
			$hr_rate = $DailyRate / $NumHrs; 
			$min_rate = ($day_rate / $NumHrs ) / 60;
		}


		if ($in1 != '' && $out1 != '' && $in2 == '' && $out2 == '') { // half day morning

			$status = 2; $credit = 0.5; $NightDiff = '0.00'; $remarks = 'Half-day AM'; $tardiness = 0; $undertime = 0; 
			$sql = "SELECT TIMESTAMPDIFF(MINUTE, '".$adate." ".$intended_in1."', '".$adate." ".$in1."'), 
						TIMESTAMPDIFF(MINUTE, '".$adate." ".$out1."', '".$adate." ".$intended_out1."')";
			$td_res = query($sql); $td_row = fetch_array($td_res); 
			
			if ($td_row[0] > 0) $tardiness += $td_row[0]; 
			if ($td_row[1] > 0) $undertime += $td_row[1]; 
			$pay = $credit * $multiplier * $day_rate; 
			$deductions = ($tardiness + $undertime) * $multiplier * $min_rate; 
			
			// insert into attendance
			$sql = "INSERT INTO attendance( EmployeeID, adate, in1, out1, in2, out2, wdid, status, credit, multiplier, tardiness, undertime, NightDiff, remarks, pay, deduction, UserID, UserDTime )
					VALUES( '$EmployeeID', '$adate', '$in1', '$out1', '$in2', '$out2', '$wdid', '$status', '$credit', '$multiplier', '$tardiness', '$undertime', '$NightDiff', '$remarks', '$pay', '$deduction', '$_SESSION[UserID]', NOW() )";
			if (query($sql)) {
				AddEmployeeAttendance2($EmployeeID, $adate, $credit);
				SummarizeAttendance($EmployeeID, $adate);
				return true; 
			} else {
				return false; 
			}
			
		} elseif ($in1 == '' && $out1 == '' && $in2 != '' && $out2 != '') { // half day afternoon

			$status = 2; $credit = 0.5; $NightDiff = '0.00'; $remarks = 'Half-day PM'; $tardiness = 0; $undertime = 0; 
			$sql = "SELECT TIMESTAMPDIFF(MINUTE, '".$adate." ".$intended_in2."', '".$adate." ".$in2."' ),
						TIMESTAMPDIFF(MINUTE, '".$adate." ".$out2."', '".$adate." ".$intended_out2."')";
			$td_res = query($sql); $td_row = fetch_array($td_res); 
			
			if ($td_row[0] > 0) $tardiness += $td_row[0]; 
			if ($td_row[1] > 0) $undertime += $td_row[1]; 
			$pay = $credit * $multiplier * $day_rate; 
			$deductions = ($tardiness + $undertime) * $multiplier * $min_rate; 
			
			// insert into attendance
			$sql = "INSERT INTO attendance( EmployeeID, adate, in1, out1, in2, out2, wdid, status, credit, multiplier, tardiness, undertime, NightDiff, remarks, pay, deduction, UserID, UserDTime )
					VALUES( '$EmployeeID', '$adate', '$in1', '$out1', '$in2', '$out2', '$wdid', '$status', '$credit', '$multiplier', '$tardiness', '$undertime', '$NightDiff', '$remarks', '$pay', '$deduction', '$_SESSION[UserID]', NOW() )";
			if (query($sql)) {
				AddEmployeeAttendance2($EmployeeID, $adate, $credit);
				SummarizeAttendance($EmployeeID, $adate);
				return true; 
			} else {
				return false; 
			}
			
		} elseif ($in1 != '' && $out1 != '' && $in2 != '' && $out2 != '') { // full attendance

			$status = 1; $credit = 1.0; $NightDiff = '0.00'; $remarks = 'Full Attendance'; $tardiness = 0; $undertime = 0; 
			$sql = "SELECT TIMESTAMPDIFF(MINUTE, '".$adate." ".$intended_in1."', '".$adate." ".$in1."'), 
						TIMESTAMPDIFF(MINUTE, '".$adate." ".$out1."', '".$adate." ".$intended_out1."'),
						TIMESTAMPDIFF(MINUTE, '".$adate." ".$intended_in2."', '".$adate." ".$in2."'), 
						TIMESTAMPDIFF(MINUTE, '".$adate." ".$out2."', '".$adate." ".$intended_out2."')";
			$td_res = query($sql); $td_row = fetch_array($td_res); 
			
			if ($td_row[0] > 0) $tardiness += $td_row[0];
			if ($td_row[1] > 0) $undertime += $td_row[1]; 
			if ($td_row[2] > 0) $tardiness += $td_row[2];
			if ($td_row[3] > 0) $undertime += $td_row[3]; 
			$pay = $credit * $multiplier * $day_rate; 
			$deductions = ($tardiness + $undertime) * $multiplier * $min_rate; 
			
			// insert into attendance
			$sql = "INSERT INTO attendance( EmployeeID, adate, in1, out1, in2, out2, wdid, status, credit, multiplier, tardiness, undertime, NightDiff, remarks, pay, deduction, UserID, UserDTime )
					VALUES( '$EmployeeID', '$adate', '$in1', '$out1', '$in2', '$out2', '$wdid', '$status', '$credit', '$multiplier', '$tardiness', '$undertime', '$NightDiff', '$remarks', '$pay', '$deduction', '$_SESSION[UserID]', NOW() )";
			if (query($sql)) {
				AddEmployeeAttendance2($EmployeeID, $adate, $credit);
				SummarizeAttendance($EmployeeID, $adate);
				return true; 
			} else {
				return false; 
			}
			
		} elseif ($in1 != '' && $out1 == '' && $in2 == '' && $out2 != '') { // full attendance without break

			$status = 1; $credit = 1.0; $NightDiff = '0.00'; $remarks = 'Full Attendance w/out break'; $tardiness = 0; $undertime = 0; 
			$sql = "SELECT TIMESTAMPDIFF(MINUTE, '".$adate." ".$intended_in1."', '".$adate." ".$in1."'), 
						TIMESTAMPDIFF(MINUTE, '".$adate." ".$out2."', '".$adate." ".$intended_out2."')";
			$td_res = query($sql); $td_row = fetch_array($td_res); 
			
			if ($td_row[0] > 0) $tardiness += $td_row[0];
			if ($td_row[1] > 0) $undertime += $td_row[1]; 
			$pay = $credit * $multiplier * $day_rate; 
			$deductions = ($tardiness + $undertime) * $multiplier * $min_rate; 
			
			// insert into attendance
			$sql = "INSERT INTO attendance( EmployeeID, adate, in1, out1, in2, out2, wdid, status, credit, multiplier, tardiness, undertime, NightDiff, remarks, pay, deduction, UserID, UserDTime )
					VALUES( '$EmployeeID', '$adate', '$in1', '$intended_out1', '$intended_in2', '$out2', '$wdid', '$status', '$credit', '$multiplier', '$tardiness', '$undertime', '$NightDiff', '$remarks', '$pay', '$deduction', '$_SESSION[UserID]', NOW() )";
			if (query($sql)) {
				AddEmployeeAttendance2($EmployeeID, $adate, $credit);
				SummarizeAttendance($EmployeeID, $adate);
				return true; 
			} else {
				return false; 
			}
			
		}

		//AddEmployeeAttendance2($EmployeeID, $adate, $credit);
		//SummarizeAttendance($EmployeeID, $adate);

	}
}

function AddEmployeeAttendance2($EmployeeID, $adate, $credit) {
	//echo 'EmployeeID: '.$EmployeeID.'<br />Date: '.$adate.'<br />Credit: '.$credit.'<br />';

	// get the month and year of $adate 
	$sql = "SELECT DAY('$adate'), MONTH('$adate'), YEAR('$adate')";
	$ares = query($sql); 
	$arow = fetch_array($ares); 

	$aday = $arow[0]; 
	$amonth = $arow[1]; 
	$ayear = $arow[2]; 
	free_result($ares); 

	// look for existing records
	$sql = "SELECT aid FROM attendance2 WHERE EmployeeID = '$EmployeeID' AND amonth = '$amonth' AND ayear = '$ayear'";
	$res = query($sql); 
	$num = num_rows($res); 
	//echo 'Num: '.$num.'<br />';

	if ($num > 0) {
		$row = fetch_array($res);
		$aid = $row[0]; 

		// update the record 
		$sql = "UPDATE attendance2 SET `". $aday ."` = '$credit' WHERE aid = '$aid' LIMIT 1";
		//echo $sql.'<br />';
		query($sql);
	} else {
		// just create new record
		$sql = "INSERT INTO attendance2(EmployeeID, amonth, ayear, `". $aday ."`) VALUES('$EmployeeID', '$amonth', '$ayear', '$credit')";
		//echo $sql.'<br />';
		query($sql); 
	}

	free_result($res); 

}

function SummarizeAttendance($EmployeeID, $adate) {

	// get some details of the employee
	$sql = "SELECT h.NumHrs, e.PayPeriod, e.DailyRate, e.MonthlyRate, e.wdtype, e.EmployeeTypeID
			FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
			WHERE e.EmployeeID = '$EmployeeID'";
	$eres = query($sql); $erow = fetch_array($eres); 
	$NumHrs = $erow[0]; 
	$PayPeriod = $erow[1]; 
	$DailyRate = $erow[2]; 
	$MonthlyRate = $erow[3]; 
	$wdtype = $erow[4]; 
	$EmployeeTypeID = $erow[5]; 
	free_result($eres); 

	// look for cycle that fits for this date and employee 
	$sql = "SELECT CycleID FROM payrolls_cycles 
			WHERE PayPeriod = '$PayPeriod' AND TO_DAYS('$adate') >= TO_DAYS(CycleStart) AND TO_DAYS('$adate') <= TO_DAYS(CycleEnd)";
	$cres = query($sql); $cnum = num_rows($cres); 
	if ($cnum > 0) {
		$crow = fetch_array($cres); 
		$CycleID = $crow[0]; 

		// get the start and end of this cycle
		$sql = "SELECT TO_DAYS(CycleStart), TO_DAYS(CycleEnd) FROM payrolls_cycles WHERE CycleID = '$CycleID'";
		$cres = query($sql); $crow = fetch_array($cres); 
		$int_start = $crow[0]; $int_end = $crow[1]; 

		$NightDiff = 0; 
		// get the day rates for this year
		$sql = "SELECT wdid1, wdid2, wdid3, wdid4, wdid5, wdid6, wdid7, wdid8 
				FROM rates WHERE RYear = YEAR('$adate') AND RName = 'WRate'";
		$rres = query2($sql); $rrow = fetch_array($rres); 
		$wd_mul1 = $rrow[0];
		$wd_mul2 = $rrow[1];
		$wd_mul3 = $rrow[2];
		$wd_mul4 = $rrow[3];
		$wd_mul5 = $rrow[4];
		$wd_mul6 = $rrow[5];
		$wd_mul7 = $rrow[6];
		$wd_mul8 = $rrow[7];
		free_result($rres); 

		// get the attendance on a regular day
		$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
				WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 1 AND status < 3";
		$d1_res = query($sql); $d1_row = fetch_array($d1_res); 
		if ($d1_row[0] == NULL || $d1_row[0] == 0.00) $wd1 = 0.00; else $wd1 = $d1_row[0]; 
		if ($d1_row[1] == NULL || $d1_row[1] == 0.00) $wd_ut1 = 0.00; else $wd_ut1 = $d1_row[1]; 
		free_result($d1_res); 

		// get the attendance on a rest day
		$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
				WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 2 AND status < 3";
		$d2_res = query($sql); $d2_row = fetch_array($d2_res); 
		if ($d2_row[0] == NULL || $d2_row[0] == 0.00) $wd2 = 0.00; else $wd2 = $d2_row[0]; 
		if ($d2_row[1] == NULL || $d2_row[1] == 0.00) $wd_ut2 = 0.00; else $wd_ut2 = $d2_row[1]; 
		free_result($d2_res); 

		// get the attendance on a special non-working holiday
		$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
				WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 3 AND status < 3";
		$d3_res = query($sql); $d3_row = fetch_array($d3_res); 
		if ($d3_row[0] == NULL || $d3_row[0] == 0.00) $wd3 = 0.00; else $wd3 = $d3_row[0]; 
		if ($d3_row[1] == NULL || $d3_row[1] == 0.00) $wd_ut3 = 0.00; else $wd_ut3 = $d3_row[1]; 
		free_result($d3_res); 

		// get the attendance on a special non-working holiday and also a rest day
		$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
				WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 4 AND status < 3";
		$d4_res = query($sql); $d4_row = fetch_array($d4_res); 
		if ($d4_row[0] == NULL || $d4_row[0] == 0.00) $wd4 = 0.00; else $wd4 = $d4_row[0]; 
		if ($d4_row[1] == NULL || $d4_row[1] == 0.00) $wd_ut4 = 0.00; else $wd_ut4 = $d4_row[1]; 
		free_result($d4_res); 
		
		// get the attendance on a regular holiday
		$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
				WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 5 AND status < 3";
		$d5_res = query($sql); $d5_row = fetch_array($d5_res); 
		if ($d5_row[0] == NULL || $d5_row[0] == 0.00) $wd5 = 0.00; else $wd5 = $d5_row[0]; 
		if ($d5_row[1] == NULL || $d5_row[1] == 0.00) $wd_ut5 = 0.00; else $wd_ut5 = $d5_row[1]; 
		free_result($d5_res); 
		
		// get the attendance on a regular holiday and also a rest day
		$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
				WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 6 AND status < 3";
		$d6_res = query($sql); $d6_row = fetch_array($d6_res); 
		if ($d6_row[0] == NULL || $d6_row[0] == 0.00) $wd6 = 0.00; else $wd6 = $d6_row[0]; 
		if ($d6_row[1] == NULL || $d6_row[1] == 0.00) $wd_ut6 = 0.00; else $wd_ut6 = $d6_row[1]; 
		free_result($d6_res); 

		// get the attendance on a double holiday
		$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
				WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 7 AND status < 3";
		$d7_res = query($sql); $d7_row = fetch_array($d7_res); 
		if ($d7_row[0] == NULL || $d7_row[0] == 0.00) $wd7 = 0.00; else $wd7 = $d7_row[0]; 
		if ($d7_row[1] == NULL || $d7_row[1] == 0.00) $wd_ut7 = 0.00; else $wd_ut7 = $d7_row[1]; 
		free_result($d7_res); 
		
		// get the attendance on a double holiday and also a rest day
		$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
				WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 8 AND status < 3";
		$d8_res = query($sql); $d8_row = fetch_array($d8_res); 
		if ($d8_row[0] == NULL || $d8_row[0] == 0.00) $wd8 = 0.00; else $wd8 = $d8_row[0]; 
		if ($d8_row[1] == NULL || $d8_row[1] == 0.00) $wd_ut8 = 0.00; else $wd_ut8 = $d8_row[1]; 
		free_result($d8_res); 

		$paid_nwh = 0; 
		if ($EmployeeTypeID == 1) {
			// get the holidays within this period
			$sql = "SELECT hdate FROM holidays WHERE htype = 1 AND TO_DAYS(hdate) >= '$int_start' AND TO_DAYS(hdate) <= '$int_end'";
			$hol_res = query2($sql); $hol_num = num_rows($hol_res); 
			if ($hol_num > 0) {
				while ($hol_row = fetch_array($hol_res)) {
					// get attendance for this holiday
					$sql = "SELECT aid FROM attendance 
							WHERE TO_DAYS(adate) = TO_DAYS('$hol_row[0]') AND EmployeeID = '$EmployeeID'";
					$wh_res = query($sql); $wh_num = num_rows($wh_res); 
					if ($wh_num == 0) $paid_nwh++; 
					free_result($wh_res); 
				}
				free_result($hol_res); 
			}
		}

		// look for DTR summary for this cycle and employee
		$sql = "SELECT sid FROM payrolls_summary WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeID'";
		$dres = query($sql); $dnum = num_rows($dres); 
		if ($dnum > 0) {
			$drow = fetch_array($dres); 
			// update record 
			$sql = "UPDATE payrolls_summary 
					SET wd1 = '$wd1', 
						wd_ut1 = '$wd_ut1',
						wd_mul1 = '$wd_mul1',
						wd2 = '$wd2',
						wd_ut2 = '$wd_ut2',
						wd_mul2 = '$wd_mul2',
						wd3 = '$wd3',
						wd_ut3 = '$wd_ut3',
						wd_mul3 = '$wd_mul3',
						wd4 = '$wd4',
						wd_ut4 = '$wd_ut4',
						wd_mul4 = '$wd_mul4',
						wd5 = '$wd5',
						wd_ut5 = '$wd_ut5',
						wd_mul5 = '$wd_mul5',
						wd6 = '$wd6',
						wd_ut6 = '$wd_ut6',
						wd_mul6 = '$wd_mul6',
						wd7 = '$wd7',
						wd_ut7 = '$wd_ut7',
						wd_mul7 = '$wd_mul7',
						wd8 = '$wd8',
						wd_ut8 = '$wd_ut8',
						wd_mul8 = '$wd_mul8',
						paid_nwh = '$paid_nwh' 
					WHERE sid = '$drow[0]' LIMIT 1";
			query($sql); 
		} else {
			// create a DTR summary
			if ($DailyRate > 0.00 && $MonthlyRate == 0.00) {
				$day_rate = $DailyRate; 
				$hr_rate = $DailyRate / $NumHrs; 
				$min_rate = ( $day_rate / $NumHrs ) / 60;
			} elseif ($DailyRate == 0.00 && $MonthlyRate > 0.00) {
				// get the number of work days in a year for this employee
				$sql = "SELECT wdays FROM working_days WHERE wdtype = '$wdtype' AND wdyear = YEAR('$adate')";
				$wd_res = query2($sql); $wd_row = fetch_array($wd_res); 
				$wdays = $wd_row[0]; 
				free_result($wd_res); 
				$month_rate = $MonthlyRate; 
				$day_rate = ( $MonthlyRate * 12 ) / $wdays; 
				$hr_rate = $DailyRate / $NumHrs; 
				$min_rate = ($day_rate / $NumHrs ) / 60;
			}
			// insert
			$sql = "INSERT INTO payrolls_summary( CycleID, EmployeeID, month_rate, day_rate, hr_rate, min_rate, wd1, wd_ut1, wd_mul1, wd2, wd_ut2, wd_mul2, wd3, wd_ut3, wd_mul3, wd4, wd_ut4, wd_mul4, wd5, wd_ut5, wd_mul5, wd6, wd_ut6, wd_mul6, wd7, wd_ut7, wd_mul7, wd8, wd_ut8, wd_mul8, paid_nwh )
					VALUES( '$CycleID', '$EmployeeID', '$month_rate', '$day_rate', '$hr_rate', '$min_rate', '$wd1', '$wd_ut1', '$wd_mul1', '$wd2', '$wd_ut2', '$wd_mul2', '$wd3', '$wd_ut3', '$wd_mul3', '$wd4', '$wd_ut4', '$wd_mul4', '$wd5', '$wd_ut5', '$wd_mul5', '$wd6', '$wd_ut6', '$wd_mul6', '$wd7', '$wd_ut7', '$wd_mul7', '$wd8', '$wd_ut8', '$wd_mul8', '$paid_nwh' )";
			query($sql); 
		}
		free_result($dres); 

	}
	free_result($cres); 

}

function SummarizeLeaves($EmployeeID, $ldate) {

	// get the work hours payroll type of employee
	$sql = "SELECT h.NumHrs, e.PayPeriod, e.DailyRate, e.MonthlyRate, e.wdtype 
			FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
			WHERE e.EmployeeID = '$EmployeeID'";
	$hres = query($sql); $hrow = fetch_array($hres); 
	$NumHrs = $hrow[0];
	$PayPeriod = $hrow[1];
	$DailyRate = $hrow[2];
	$MonthlyRate = $hrow[3];
	$wdtype = $hrow[4];
	free_result($hres); 

	// look for cycle that fits for this date and employee 
	$sql = "SELECT CycleID FROM payrolls_cycles 
			WHERE PayPeriod = '$PayPeriod' AND TO_DAYS('$ldate') >= TO_DAYS(CycleStart) AND TO_DAYS('$ldate') <= TO_DAYS(CycleEnd)";
	$cres = query($sql); $cnum = num_rows($cres); 
	if ($cnum > 0) {
		$crow = fetch_array($cres); 
		$CycleID = $crow[0]; 
		
		// get the start and end of this cycle
		$sql = "SELECT TO_DAYS(CycleStart), TO_DAYS(CycleEnd) FROM payrolls_cycles WHERE CycleID = '$CycleID'";
		$cres = query($sql); $cnum = num_rows($cres); 
		$int_start = $crow[0]; $int_end = $crow[1]; 

		// get the paid leaves
		$sql = "SELECT SUM(credit) FROM employees_leaves 
				WHERE lid < 7 AND stats = 1 AND EmployeeID = '$EmployeeID' 
					AND TO_DAYS(ldate) >= '$int_start' AND TO_DAYS(ldate) <= '$int_end'";
		$pl_res = query($sql); $pl_num = num_rows($pl_res); 
		if ($pl_num > 0) {
			$pl_row = fetch_array($pl_res); 
			$paid_leave = $pl_row[0]; 
		} else {
			$paid_leave = 0.00; 
		}
		free_result($pl_res); 

		// get the unpaid leaves
		$sql = "SELECT SUM(credit) FROM employees_leaves 
				WHERE lid = 7 AND stats = 1 AND EmployeeID = '$EmployeeID' 
					AND TO_DAYS(ldate) >= '$int_start' AND TO_DAYS(ldate) <= '$int_end'";
		$upl_res = query($sql); $upl_num = num_rows($upl_res); 
		if ($upl_num > 0) {
			$upl_row = fetch_array($upl_res); 
			$unpaid_leave = $upl_row[0]; 
		} else {
			$unpaid_leave = 0.00; 
		}
		free_result($upl_res); 

		// look for DTR summary for this cycle and employee
		$sql = "SELECT sid FROM payrolls_summary WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeID'";
		$dres = query($sql); $dnum = num_rows($dres); 
		if ($dnum > 0) {
			$drow = fetch_array($dres); 
			// update record 
			$sql = "UPDATE payrolls_summary 
					SET paid_leave = '$paid_leave', unpaid_leave = '$unpaid_leave' 
					WHERE sid = '$drow[0]' LIMIT 1";
			query($sql); 
		} else {
			// create a DTR summary
			if ($DailyRate > 0.00 && $MonthlyRate == 0.00) {
				$day_rate = $DailyRate; 
				$hr_rate = $DailyRate / $NumHrs; 
				$min_rate = ( $day_rate / $NumHrs ) / 60;
			} elseif ($DailyRate == 0.00 && $MonthlyRate > 0.00) {
				// get the number of work days in a year for this employee
				$sql = "SELECT wdays FROM working_days WHERE wdtype = '$wdtype' AND wdyear = YEAR('$odate')";
				$wd_res = query2($sql); $wd_row = fetch_array($wd_res); 
				$wdays = $wd_row[0]; 
				free_result($wd_res); 
				$month_rate = $MonthlyRate; 
				$day_rate = ( $MonthlyRate * 12 ) / $wdays; 
				$hr_rate = $DailyRate / $NumHrs; 
				$min_rate = ($day_rate / $NumHrs ) / 60;
			}
			// insert
			$sql = "INSERT INTO payrolls_summary( CycleID, EmployeeID, month_rate, day_rate, hr_rate, min_rate, paid_leave, unpaid_leave )
					VALUES( '$CycleID', '$EmployeeID', '$month_rate', '$day_rate', '$hr_rate', '$min_rate', '$paid_leave', '$unpaid_leave' )";
			query($sql); 
		}
		free_result($dres); 

	}
	free_result($cres); 
}

function SummarizeOvertime($EmployeeID, $odate) {

	// get the work hours payroll type of employee
	$sql = "SELECT h.NumHrs, e.PayPeriod, e.DailyRate, e.MonthlyRate, e.wdtype 
			FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
			WHERE e.EmployeeID = '$EmployeeID'";
	$hres = query($sql); $hrow = fetch_array($hres); 
	$NumHrs = $hrow[0];
	$PayPeriod = $hrow[1];
	$DailyRate = $hrow[2];
	$MonthlyRate = $hrow[3];
	$wdtype = $hrow[4];
	free_result($hres); 

	// look for cycle that fits for this date and employee 
	$sql = "SELECT CycleID FROM payrolls_cycles 
			WHERE PayPeriod = '$PayPeriod' AND TO_DAYS('$odate') >= TO_DAYS(CycleStart) AND TO_DAYS('$odate') <= TO_DAYS(CycleEnd)";
	$cres = query($sql); $cnum = num_rows($cres); 
	if ($cnum > 0) {
		$crow = fetch_array($cres); 
		$CycleID = $crow[0]; 

		// get the start and end of this cycle
		$sql = "SELECT TO_DAYS(CycleStart), TO_DAYS(CycleEnd) FROM payrolls_cycles WHERE CycleID = '$CycleID'";
		$cres = query($sql); $cnum = num_rows($cres); 
		$int_start = $crow[0]; $int_end = $crow[1]; 

		// get the overtime in regular days
		$sql = "SELECT SUM(hours), AVG(multiplier) FROM employees_overtime 
				WHERE EmployeeID = '$EmployeeID' AND wdid = 1 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
		$ot1_res = query($sql); $ot1_row = fetch_array($ot1_res); 
		if ($ot1_row[0] == NULL || $ot1_row[0] == 0.00) $ot1 = 0.00; else $ot1 = $ot1_row[0]; 
		if ($ot1_row[1] == NULL || $ot1_row[1] == 0.00) $ot_mul1 = 0.00; else $ot_mul1 = $ot1_row[1]; 
		free_result($ot1_res); 

		// get the overtime in rest days days
		$sql = "SELECT SUM(hours), AVG(multiplier) FROM employees_overtime 
				WHERE EmployeeID = '$EmployeeID' AND wdid = 2 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
		$ot2_res = query($sql); $ot2_row = fetch_array($ot2_res); 
		if ($ot2_row[0] == NULL || $ot2_row[0] == 0.00) $ot2 = 0.00; else $ot2 = $ot2_row[0]; 
		if ($ot2_row[1] == NULL || $ot2_row[1] == 0.00) $ot_mul2 = 0.00; else $ot_mul2 = $ot2_row[1]; 
		free_result($ot2_res); 

		// get the overtime on a special non-working holiday
		$sql = "SELECT SUM(hours), AVG(multiplier) FROM employees_overtime 
				WHERE EmployeeID = '$EmployeeID' AND wdid = 3 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
		$ot3_res = query($sql); $ot3_row = fetch_array($ot3_res); 
		if ($ot3_row[0] == NULL || $ot3_row[0] == 0.00) $ot3= 0.00; else $ot3 = $ot3_row[0]; 
		if ($ot3_row[1] == NULL || $ot3_row[1] == 0.00) $ot_mul3 = 0.00; else $ot_mul3 = $ot3_row[1]; 
		free_result($ot3_res); 

		// get the overtime on a special non-working holiday and rest day
		$sql = "SELECT SUM(hours), AVG(multiplier) FROM employees_overtime 
				WHERE EmployeeID = '$EmployeeID' AND wdid = 4 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
		$ot4_res = query($sql); $ot4_row = fetch_array($ot4_res); 
		if ($ot4_row[0] == NULL || $ot4_row[0] == 0.00) $ot4 = 0.00; else $ot4 = $ot4_row[0]; 
		if ($ot4_row[1] == NULL || $ot4_row[1] == 0.00) $ot_mul4 = 0.00; else $ot_mul4 = $ot4_row[1]; 
		free_result($ot4_res); 

		// get the overtime on a regular holiday
		$sql = "SELECT SUM(hours), AVG(multiplier) FROM employees_overtime 
				WHERE EmployeeID = '$EmployeeID' AND wdid = 5 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
		$ot5_res = query($sql); $ot5_row = fetch_array($ot5_res); 
		if ($ot5_row[0] == NULL || $ot5_row[0] == 0.00) $ot5 = 0.00; else $ot5 = $ot5_row[0]; 
		if ($ot5_row[1] == NULL || $ot5_row[1] == 0.00) $ot_mul5 = 0.00; else $ot_mul5 = $ot5_row[1]; 
		free_result($ot5_res); 

		// get the overtime on a regular holiday and rest day
		$sql = "SELECT SUM(hours), AVG(multiplier) FROM employees_overtime 
				WHERE EmployeeID = '$EmployeeID' AND wdid = 6 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
		$ot6_res = query($sql); $ot6_row = fetch_array($ot6_res); 
		if ($ot6_row[0] == NULL || $ot6_row[0] == 0.00) $ot6 = 0.00; else $ot6 = $ot6_row[0]; 
		if ($ot6_row[1] == NULL || $ot6_row[1] == 0.00) $ot_mul6 = 0.00; else $ot_mul6 = $ot6_row[1]; 
		free_result($ot6_res); 

		// get the overtime on a double holiday
		$sql = "SELECT SUM(hours), AVG(multiplier) FROM employees_overtime 
				WHERE EmployeeID = '$EmployeeID' AND wdid = 7 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
		$ot7_res = query($sql); $ot7_row = fetch_array($ot7_res); 
		if ($ot7_row[0] == NULL || $ot7_row[0] == 0.00) $ot7 = 0.00; else $ot7 = $ot7_row[0]; 
		if ($ot7_row[1] == NULL || $ot7_row[1] == 0.00) $ot_mul7 = 0.00; else $ot_mul7 = $ot7_row[1]; 
		free_result($ot7_res); 

		// get the overtime on a double holiday and rest day
		$sql = "SELECT SUM(hours), AVG(multiplier) FROM employees_overtime 
				WHERE EmployeeID = '$EmployeeID' AND wdid = 8 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
		$ot8_res = query($sql); $ot8_row = fetch_array($ot8_res); 
		if ($ot8_row[0] == NULL || $ot8_row[0] == 0.00) $ot8 = 0.00; else $ot8 = $ot8_row[0]; 
		if ($ot8_row[1] == NULL || $ot8_row[1] == 0.00) $ot_mul8 = 0.00; else $ot_mul8 = $ot8_row[1]; 
		free_result($ot8_res); 

		// look for DTR summary for this cycle and employee
		$sql = "SELECT sid FROM payrolls_summary WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeID'";
		$dres = query($sql); $dnum = num_rows($dres); 
		if ($dnum > 0) {
			$drow = fetch_array($dres); 
			// update record 
			$sql = "UPDATE payrolls_summary 
					SET ot1 = '$ot1', 
						ot_mul1 = '$ot_mul1', 
						ot2 = '$ot2',
						ot_mul2 = '$ot_mul2', 
						ot3 = '$ot3',
						ot_mul3 = '$ot_mul3', 
						ot4 = '$ot4',
						ot_mul4 = '$ot_mul4', 
						ot5 = '$ot5',
						ot_mul5 = '$ot_mul5', 
						ot6 = '$ot6',
						ot_mul6 = '$ot_mul6', 
						ot7 = '$ot7',
						ot_mul7 = '$ot_mul7', 
						ot8 = '$ot8', 
						ot_mul8 = '$ot_mul8' 
					WHERE sid = '$drow[0]' LIMIT 1";
			query($sql); 
		} else {
			// create a DTR summary
			if ($DailyRate > 0.00 && $MonthlyRate == 0.00) {
				$day_rate = $DailyRate; 
				$hr_rate = $DailyRate / $NumHrs; 
				$min_rate = ( $day_rate / $NumHrs ) / 60;
			} elseif ($DailyRate == 0.00 && $MonthlyRate > 0.00) {
				// get the number of work days in a year for this employee
				$sql = "SELECT wdays FROM working_days WHERE wdtype = '$wdtype' AND wdyear = YEAR('$odate')";
				$wd_res = query2($sql); $wd_row = fetch_array($wd_res); 
				$wdays = $wd_row[0]; 
				free_result($wd_res); 
				$month_rate = $MonthlyRate; 
				$day_rate = ( $MonthlyRate * 12 ) / $wdays; 
				$hr_rate = $DailyRate / $NumHrs; 
				$min_rate = ($day_rate / $NumHrs ) / 60;
			}
			// insert
			$sql = "INSERT INTO payrolls_summary( CycleID, EmployeeID, month_rate, day_rate, hr_rate, min_rate, ot1, ot_mul1, ot2, ot_mul2, ot3, ot_mul3, ot4, ot_mul4, ot5, ot_mul5, ot6, ot_mul6, ot7, ot_mul7, ot8, ot_mul8 )
					VALUES( '$CycleID', '$EmployeeID', '$month_rate', '$day_rate', '$hr_rate', '$min_rate', '$ot1', '$ot_mul1', '$ot2', '$ot_mul2', '$ot3', '$ot_mul3', '$ot4', '$ot_mul4', '$ot5', '$ot_mul5', '$ot6', '$ot_mul6', '$ot7', '$ot_mul7', '$ot8', '$ot_mul8' )";
			query($sql); 

		}
		free_result($dres); 

	}
	free_result($cres); 
}

function SummarizeAdjustments($EmployeeID, $CycleID) {
	// get the year of the cycle
	$sql = "SELECT CycleYear FROM payrolls_cycles WHERE CycleID = '$CycleID'";
	$cres = query($sql); $crow = fetch_array($cres); 
	$CycleYear = $crow[0];
	free_result($cres); 

	// include adjustment, cash bond, mp2
	$sql = "SELECT adjustment, cash_bond, mp2
			FROM payrolls_adjustments 
			WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeID'";
	$res = query($sql); $num = num_rows($res); 

	if ($num > 0) {
		$row = fetch_array($res); 
		$adjustments = $row[0]; $cash_bond = $row[1]; $mp2 = $row[2]; 

		// get the work hours payroll type of employee
		$sql = "SELECT h.NumHrs, e.PayPeriod, e.DailyRate, e.MonthlyRate, e.wdtype 
				FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
				WHERE e.EmployeeID = '$EmployeeID'";
		$hres = query($sql); $hrow = fetch_array($hres); 
		$NumHrs = $hrow[0];
		$PayPeriod = $hrow[1];
		$DailyRate = $hrow[2];
		$MonthlyRate = $hrow[3];
		$wdtype = $hrow[4];
		free_result($hres); 
		
		// look for DTR summary for this cycle and employee
		$sql = "SELECT sid FROM payrolls_summary WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeID'";
		$dres = query($sql); $dnum = num_rows($dres); 
		if ($dnum > 0) {
			$drow = fetch_array($dres); 
			// update record 
			$sql = "UPDATE payrolls_summary 
					SET adjustments = '$adjustments', 
						cash_bond = '$cash_bond',
						mp2 = '$mp2' 
					WHERE sid = '$drow[0]' LIMIT 1";
			query($sql); 
		} else {
			// create a DTR summary
			if ($DailyRate > 0.00 && $MonthlyRate == 0.00) {
				$day_rate = $DailyRate; 
				$hr_rate = $DailyRate / $NumHrs; 
				$min_rate = ( $day_rate / $NumHrs ) / 60;
			} elseif ($DailyRate == 0.00 && $MonthlyRate > 0.00) {
				// get the number of work days in a year for this employee
				$sql = "SELECT wdays FROM working_days WHERE wdtype = '$wdtype' AND wdyear = '$CycleYear'";
				$wd_res = query2($sql); $wd_row = fetch_array($wd_res); 
				$wdays = $wd_row[0]; 
				free_result($wd_res); 
				$month_rate = $MonthlyRate; 
				$day_rate = ( $MonthlyRate * 12 ) / $wdays; 
				$hr_rate = $DailyRate / $NumHrs; 
				$min_rate = ($day_rate / $NumHrs ) / 60;
			}
			// insert
			$sql = "INSERT INTO payrolls_summary( CycleID, EmployeeID, month_rate, day_rate, hr_rate, min_rate, adjustments, cash_bond, mp2 )
					VALUES( '$CycleID', '$EmployeeID', '$month_rate', '$day_rate', '$hr_rate', '$min_rate', '$adjustments', '$cash_bond', '$mp2' )";
			query($sql); 
		}
		free_result($dres); 

	}
}

function SummarizeBenefits($EmployeeID, $CycleID) {
	// include deminimis and allowances
}

function SummarizeLoans($EmployeeID, $CycleID) {
	// include sss, hdmf, company and cash bond loans
}

function SummarizeEmployeeAttendanceByCycle($EmployeeID, $CycleID, $CycleYear, $int_start, $int_end) {

	// get the details of the employee
	$sql = "SELECT h.NumHrs, e.PayPeriod, e.DailyRate, e.MonthlyRate, e.wdtype 
			FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
			WHERE e.EmployeeID = '$EmployeeID'";
	$eres = query($sql); 
	$erow = fetch_array($eres); 

	$NumHrs = $erow[0];
	$PayPeriod = $erow[1];
	$DailyRate = $erow[2];
	$MonthlyRate = $erow[3];
	$wdtype = $erow[4];

	if ($DailyRate > 0.00 && $MonthlyRate == 0.00) {
		$day_rate = $DailyRate;
		$hr_rate = $DailyRate / $NumHrs;
		$min_rate = ($day_rate / $NumHrs) / 60;
	}
	elseif ($DailyRate == 0.00 && $MonthlyRate > 0.00) {
		// get the number of work days in a year for this employee
		$sql = "SELECT wdays FROM working_days WHERE wdtype = '$wdtype' AND wdyear = '$CycleYear'";
		$wd_res = query2($sql);
		$wd_row = fetch_array($wd_res);
		$wdays = $wd_row[0];
		free_result($wd_res);
		$month_rate = $MonthlyRate;
		$day_rate = ($MonthlyRate * 12) / $wdays;
		$hr_rate = $day_rate / $NumHrs;
		$min_rate = ($day_rate / $NumHrs) / 60;
	}
	else {
		$month_rate = 0.00;
		$day_rate = 0.00;
		$hr_rate = 0.00;
		$min_rate = 0.00;
	}

	$NightDiff = 0;
	// get the day rates for this year
	$sql = "SELECT wdid1, wdid2, wdid3, wdid4, wdid5, wdid6, wdid7, wdid8 
			FROM rates WHERE RYear = '$CycleYear' AND RName = 'WRate'";
	$rres = query2($sql);
	$rrow = fetch_array($rres);
	$wd_mul1 = $rrow[0];
	$wd_mul2 = $rrow[1];
	$wd_mul3 = $rrow[2];
	$wd_mul4 = $rrow[3];
	$wd_mul5 = $rrow[4];
	$wd_mul6 = $rrow[5];
	$wd_mul7 = $rrow[6];
	$wd_mul8 = $rrow[7];
	free_result($rres);

	// get the attendance on a regular day
	$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
			WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 1 AND status < 3";
	$d1_res = query($sql);
	$d1_row = fetch_array($d1_res);
	if ($d1_row[0] == NULL || $d1_row[0] == 0.00)
		$wd1 = 0.00;
	else
		$wd1 = $d1_row[0];
	if ($d1_row[1] == NULL || $d1_row[1] == 0.00)
		$wd_ut1 = 0.00;
	else
		$wd_ut1 = $d1_row[1];
	free_result($d1_res);

	// get the attendance on a rest day
	$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
			WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 2 AND status < 3";
	$d2_res = query($sql);
	$d2_row = fetch_array($d2_res);
	if ($d2_row[0] == NULL || $d2_row[0] == 0.00)
		$wd2 = 0.00;
	else
		$wd2 = $d2_row[0];
	if ($d2_row[1] == NULL || $d2_row[1] == 0.00)
		$wd_ut2 = 0.00;
	else
		$wd_ut2 = $d2_row[1];
	free_result($d2_res);

	// get the attendance on a special non-working holiday
	$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
			WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 3 AND status < 3";
	$d3_res = query($sql);
	$d3_row = fetch_array($d3_res);
	if ($d3_row[0] == NULL || $d3_row[0] == 0.00)
		$wd3 = 0.00;
	else
		$wd3 = $d3_row[0];
	if ($d3_row[1] == NULL || $d3_row[1] == 0.00)
		$wd_ut3 = 0.00;
	else
		$wd_ut3 = $d3_row[1];
	free_result($d3_res);

	// get the attendance on a special non-working holiday and also a rest day
	$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
			WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 4 AND status < 3";
	$d4_res = query($sql);
	$d4_row = fetch_array($d4_res);
	if ($d4_row[0] == NULL || $d4_row[0] == 0.00)
		$wd4 = 0.00;
	else
		$wd4 = $d4_row[0];
	if ($d4_row[1] == NULL || $d4_row[1] == 0.00)
		$wd_ut4 = 0.00;
	else
		$wd_ut4 = $d4_row[1];
	free_result($d4_res);

	// get the attendance on a regular holiday
	$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
			WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 5 AND status < 3";
	$d5_res = query($sql);
	$d5_row = fetch_array($d5_res);
	if ($d5_row[0] == NULL || $d5_row[0] == 0.00)
		$wd5 = 0.00;
	else
		$wd5 = $d5_row[0];
	if ($d5_row[1] == NULL || $d5_row[1] == 0.00)
		$wd_ut5 = 0.00;
	else
		$wd_ut5 = $d5_row[1];
	free_result($d5_res);

	// get the attendance on a regular holiday and also a rest day
	$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
			WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 6 AND status < 3";
	$d6_res = query($sql);
	$d6_row = fetch_array($d6_res);
	if ($d6_row[0] == NULL || $d6_row[0] == 0.00)
		$wd6 = 0.00;
	else
		$wd6 = $d6_row[0];
	if ($d6_row[1] == NULL || $d6_row[1] == 0.00)
		$wd_ut6 = 0.00;
	else
		$wd_ut6 = $d6_row[1];
	free_result($d6_res);

	// get the attendance on a double holiday
	$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
			WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 7 AND status < 3";
	$d7_res = query($sql);
	$d7_row = fetch_array($d7_res);
	if ($d7_row[0] == NULL || $d7_row[0] == 0.00)
		$wd7 = 0.00;
	else
		$wd7 = $d7_row[0];
	if ($d7_row[1] == NULL || $d7_row[1] == 0.00)
		$wd_ut7 = 0.00;
	else
		$wd_ut7 = $d7_row[1];
	free_result($d7_res);

	// get the attendance on a double holiday and also a rest day
	$sql = "SELECT SUM(credit), SUM(tardiness + undertime) FROM attendance 
			WHERE TO_DAYS(adate) >= '$int_start' AND TO_DAYS(adate) <= '$int_end' AND EmployeeID = '$EmployeeID' AND wdid = 8 AND status < 3";
	$d8_res = query($sql);
	$d8_row = fetch_array($d8_res);
	if ($d8_row[0] == NULL || $d8_row[0] == 0.00)
		$wd8 = 0.00;
	else
		$wd8 = $d8_row[0];
	if ($d8_row[1] == NULL || $d8_row[1] == 0.00)
		$wd_ut8 = 0.00;
	else
		$wd_ut8 = $d8_row[1];
	free_result($d8_res);

	$paid_nwh = 0;
	if ($EmployeeTypeID == 1) {
		// get the holidays within this period
		$sql = "SELECT hdate FROM holidays WHERE htype = 1 AND TO_DAYS(hdate) >= '$int_start' AND TO_DAYS(hdate) <= '$int_end'";
		$hol_res = query2($sql);
		$hol_num = num_rows($hol_res);
		if ($hol_num > 0) {
			while ($hol_row = fetch_array($hol_res)) {
				// get attendance for this holiday
				$sql = "SELECT aid FROM attendance 
						WHERE TO_DAYS(adate) = TO_DAYS('$hol_row[0]') AND EmployeeID = '$EmployeeID'";
				$wh_res = query($sql);
				$wh_num = num_rows($wh_res);
				if ($wh_num == 0)
					$paid_nwh++;
				free_result($wh_res);
			}
			free_result($hol_res);
		}
	}

	// look for DTR summary for this cycle and employee
	$sql = "SELECT sid FROM payrolls_summary WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeID'";
	$dres = query($sql);
	$dnum = num_rows($dres);
	if ($dnum > 0) {
		$drow = fetch_array($dres);
		// update record 
		$sql = "UPDATE payrolls_summary 
				SET wd1 = '$wd1', 
					wd_ut1 = '$wd_ut1',
					wd_mul1 = '$wd_mul1',
					wd2 = '$wd2',
					wd_ut2 = '$wd_ut2',
					wd_mul2 = '$wd_mul2',
					wd3 = '$wd3',
					wd_ut3 = '$wd_ut3',
					wd_mul3 = '$wd_mul3',
					wd4 = '$wd4',
					wd_ut4 = '$wd_ut4',
					wd_mul4 = '$wd_mul4',
					wd5 = '$wd5',
					wd_ut5 = '$wd_ut5',
					wd_mul5 = '$wd_mul5',
					wd6 = '$wd6',
					wd_ut6 = '$wd_ut6',
					wd_mul6 = '$wd_mul6',
					wd7 = '$wd7',
					wd_ut7 = '$wd_ut7',
					wd_mul7 = '$wd_mul7',
					wd8 = '$wd8',
					wd_ut8 = '$wd_ut8',
					wd_mul8 = '$wd_mul8',
					paid_nwh = '$paid_nwh' 
				WHERE sid = '$drow[0]' LIMIT 1";
		query($sql);
	}
	else {
		// create a DTR summary
		$sql = "INSERT INTO payrolls_summary( CycleID, EmployeeID, month_rate, day_rate, hr_rate, min_rate, wd1, wd_ut1, wd_mul1, wd2, wd_ut2, wd_mul2, wd3, wd_ut3, wd_mul3, wd4, wd_ut4, wd_mul4, wd5, wd_ut5, wd_mul5, wd6, wd_ut6, wd_mul6, wd7, wd_ut7, wd_mul7, wd8, wd_ut8, wd_mul8, paid_nwh )
				VALUES( '$CycleID', '$EmployeeID', '$month_rate', '$day_rate', '$hr_rate', '$min_rate', '$wd1', '$wd_ut1', '$wd_mul1', '$wd2', '$wd_ut2', '$wd_mul2', '$wd3', '$wd_ut3', '$wd_mul3', '$wd4', '$wd_ut4', '$wd_mul4', '$wd5', '$wd_ut5', '$wd_mul5', '$wd6', '$wd_ut6', '$wd_mul6', '$wd7', '$wd_ut7', '$wd_mul7', '$wd8', '$wd_ut8', '$wd_mul8', '$paid_nwh' )";
		query($sql);
	}
	free_result($dres);

}

function SummarizeEmployeeLeavesByCycle($EmployeeID, $CycleID, $CycleYear, $int_start, $int_end) {

	// get the details of the employee
	$sql = "SELECT h.NumHrs, e.PayPeriod, e.DailyRate, e.MonthlyRate, e.wdtype 
			FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
			WHERE e.EmployeeID = '$EmployeeID'";
	$eres = query($sql); 
	$erow = fetch_array($eres); 

	$NumHrs = $erow[0];
	$PayPeriod = $erow[1];
	$DailyRate = $erow[2];
	$MonthlyRate = $erow[3];
	$wdtype = $erow[4];

	if ($DailyRate > 0.00 && $MonthlyRate == 0.00) {
		$day_rate = $DailyRate;
		$hr_rate = $DailyRate / $NumHrs;
		$min_rate = ($day_rate / $NumHrs) / 60;
	}
	elseif ($DailyRate == 0.00 && $MonthlyRate > 0.00) {
		// get the number of work days in a year for this employee
		$sql = "SELECT wdays FROM working_days WHERE wdtype = '$wdtype' AND wdyear = '$CycleYear'";
		$wd_res = query2($sql);
		$wd_row = fetch_array($wd_res);
		$wdays = $wd_row[0];
		free_result($wd_res);
		$month_rate = $MonthlyRate;
		$day_rate = ($MonthlyRate * 12) / $wdays;
		$hr_rate = $day_rate / $NumHrs;
		$min_rate = ($day_rate / $NumHrs) / 60;
	}
	else {
		$month_rate = 0.00;
		$day_rate = 0.00;
		$hr_rate = 0.00;
		$min_rate = 0.00;
	}

	// get the paid leaves
	$sql = "SELECT SUM(credit) FROM employees_leaves 
			WHERE lid < 7 AND stats = 1 AND EmployeeID = '$EmployeeID' 
				AND TO_DAYS(ldate) >= '$int_start' AND TO_DAYS(ldate) <= '$int_end'";
	$pl_res = query($sql);
	$pl_num = num_rows($pl_res);
	if ($pl_num > 0) {
		$pl_row = fetch_array($pl_res);
		$paid_leave = number_format($pl_row[0], 2);
	}
	else {
		$paid_leave = 0.00;
	}
	free_result($pl_res);

	// get the unpaid leaves
	$sql = "SELECT SUM(credit) FROM employees_leaves 
			WHERE lid = 7 AND stats = 1 AND EmployeeID = '$EmployeeID' 
				AND TO_DAYS(ldate) >= '$int_start' AND TO_DAYS(ldate) <= '$int_end'";
	$upl_res = query($sql);
	$upl_num = num_rows($upl_res);
	if ($upl_num > 0) {
		$upl_row = fetch_array($upl_res);
		$unpaid_leave = number_format($upl_row[0], 2);
	}
	else {
		$unpaid_leave = 0.00;
	}
	free_result($upl_res);

	// look for DTR summary for this cycle and employee
	$sql = "SELECT sid FROM payrolls_summary WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeID'";
	$dres = query($sql);
	$dnum = num_rows($dres);
	if ($dnum > 0) {
		$drow = fetch_array($dres);
		// update record 
		$sql = "UPDATE payrolls_summary 
				SET paid_leave = '$paid_leave', unpaid_leave = '$unpaid_leave' 
				WHERE sid = '$drow[0]' LIMIT 1";
		query($sql);
	}
	else {
		// create a DTR summary
		$sql = "INSERT INTO payrolls_summary( CycleID, EmployeeID, month_rate, day_rate, hr_rate, min_rate, paid_leave, unpaid_leave )
				VALUES( '$CycleID', '$EmployeeID', '$month_rate', '$day_rate', '$hr_rate', '$min_rate', '$paid_leave', '$unpaid_leave' )";
		query($sql);
	}
	free_result($dres);

}

function SummarizeEmployeeOvertimeByCycle($EmployeeID, $CycleID, $CycleYear, $int_start, $int_end) {

	// get the details of the employee
	$sql = "SELECT h.NumHrs, e.PayPeriod, e.DailyRate, e.MonthlyRate, e.wdtype 
			FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
			WHERE e.EmployeeID = '$EmployeeID'";
	$eres = query($sql); 
	$erow = fetch_array($eres); 

	$NumHrs = $erow[0];
	$PayPeriod = $erow[1];
	$DailyRate = $erow[2];
	$MonthlyRate = $erow[3];
	$wdtype = $erow[4];

	if ($DailyRate > 0.00 && $MonthlyRate == 0.00) {
		$day_rate = $DailyRate;
		$hr_rate = $DailyRate / $NumHrs;
		$min_rate = ($day_rate / $NumHrs) / 60;
	}
	elseif ($DailyRate == 0.00 && $MonthlyRate > 0.00) {
		// get the number of work days in a year for this employee
		$sql = "SELECT wdays FROM working_days WHERE wdtype = '$wdtype' AND wdyear = '$CycleYear'";
		$wd_res = query2($sql);
		$wd_row = fetch_array($wd_res);
		$wdays = $wd_row[0];
		free_result($wd_res);
		$month_rate = $MonthlyRate;
		$day_rate = ($MonthlyRate * 12) / $wdays;
		$hr_rate = $day_rate / $NumHrs;
		$min_rate = ($day_rate / $NumHrs) / 60;
	}
	else {
		$month_rate = 0.00;
		$day_rate = 0.00;
		$hr_rate = 0.00;
		$min_rate = 0.00;
	}

	// get the day rates for this year
	$sql = "SELECT wdid1, wdid2, wdid3, wdid4, wdid5, wdid6, wdid7, wdid8 
			FROM rates WHERE RYear = '$CycleYear' AND RName = 'OT'";
	$rres = query2($sql);
	$rrow = fetch_array($rres);
	$ot_mul1 = $rrow[0];
	$ot_mul2 = $rrow[1];
	$ot_mul3 = $rrow[2];
	$ot_mul4 = $rrow[3];
	$ot_mul5 = $rrow[4];
	$ot_mul6 = $rrow[5];
	$ot_mul7 = $rrow[6];
	$ot_mul8 = $rrow[7];
	free_result($rres);

	// get the overtime in regular days
	$sql = "SELECT SUM(hours) FROM employees_overtime 
			WHERE EmployeeID = '$EmployeeID' AND wdid = 1 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
	$ot1_res = query($sql);
	$ot1_row = fetch_array($ot1_res);
	if ($ot1_row[0] == NULL || $ot1_row[0] == 0.00)
		$ot1 = 0.00;
	else
		$ot1 = $ot1_row[0];
	free_result($ot1_res);

	// get the overtime in rest days days
	$sql = "SELECT SUM(hours) FROM employees_overtime 
			WHERE EmployeeID = '$EmployeeID' AND wdid = 2 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
	$ot2_res = query($sql);
	$ot2_row = fetch_array($ot2_res);
	if ($ot2_row[0] == NULL || $ot2_row[0] == 0.00)
		$ot2 = 0.00;
	else
		$ot2 = $ot2_row[0];
	free_result($ot2_res);

	// get the overtime on a special non-working holiday
	$sql = "SELECT SUM(hours) FROM employees_overtime 
			WHERE EmployeeID = '$EmployeeID' AND wdid = 3 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
	$ot3_res = query($sql);
	$ot3_row = fetch_array($ot3_res);
	if ($ot3_row[0] == NULL || $ot3_row[0] == 0.00)
		$ot3 = 0.00;
	else
		$ot3 = $ot3_row[0];
	free_result($ot3_res);

	// get the overtime on a special non-working holiday and rest day
	$sql = "SELECT SUM(hours) FROM employees_overtime 
			WHERE EmployeeID = '$EmployeeID' AND wdid = 4 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
	$ot4_res = query($sql);
	$ot4_row = fetch_array($ot4_res);
	if ($ot4_row[0] == NULL || $ot4_row[0] == 0.00)
		$ot4 = 0.00;
	else
		$ot4 = $ot4_row[0];
	free_result($ot4_res);

	// get the overtime on a regular holiday
	$sql = "SELECT SUM(hours) FROM employees_overtime 
			WHERE EmployeeID = '$EmployeeID' AND wdid = 5 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
	$ot5_res = query($sql);
	$ot5_row = fetch_array($ot5_res);
	if ($ot5_row[0] == NULL || $ot5_row[0] == 0.00)
		$ot5 = 0.00;
	else
		$ot5 = $ot5_row[0];
	free_result($ot5_res);

	// get the overtime on a regular holiday and rest day
	$sql = "SELECT SUM(hours) FROM employees_overtime 
			WHERE EmployeeID = '$EmployeeID' AND wdid = 6 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
	$ot6_res = query($sql);
	$ot6_row = fetch_array($ot6_res);
	if ($ot6_row[0] == NULL || $ot6_row[0] == 0.00)
		$ot6 = 0.00;
	else
		$ot6 = $ot6_row[0];
	free_result($ot6_res);

	// get the overtime on a double holiday
	$sql = "SELECT SUM(hours) FROM employees_overtime 
			WHERE EmployeeID = '$EmployeeID' AND wdid = 7 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
	$ot7_res = query($sql);
	$ot7_row = fetch_array($ot7_res);
	if ($ot7_row[0] == NULL || $ot7_row[0] == 0.00)
		$ot7 = 0.00;
	else
		$ot7 = $ot7_row[0];
	free_result($ot7_res);

	// get the overtime on a double holiday and rest day
	$sql = "SELECT SUM(hours) FROM employees_overtime 
			WHERE EmployeeID = '$EmployeeID' AND wdid = 8 AND TO_DAYS(odate) >= '$int_start' AND TO_DAYS(odate) <= '$int_end'";
	$ot8_res = query($sql);
	$ot8_row = fetch_array($ot8_res);
	if ($ot8_row[0] == NULL || $ot8_row[0] == 0.00)
		$ot8 = 0.00;
	else
		$ot8 = $ot8_row[0];
	free_result($ot8_res);

	// look for DTR summary for this cycle and employee
	$sql = "SELECT sid FROM payrolls_summary WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeID'";
	$dres = query($sql);
	$dnum = num_rows($dres);
	if ($dnum > 0) {
		$drow = fetch_array($dres);
		// update record 
		$sql = "UPDATE payrolls_summary 
				SET ot1 = '$ot1', 
					ot_mul1 = '$ot_mul1', 
					ot2 = '$ot2',
					ot_mul2 = '$ot_mul2', 
					ot3 = '$ot3',
					ot_mul3 = '$ot_mul3', 
					ot4 = '$ot4',
					ot_mul4 = '$ot_mul4', 
					ot5 = '$ot5',
					ot_mul5 = '$ot_mul5', 
					ot6 = '$ot6',
					ot_mul6 = '$ot_mul6', 
					ot7 = '$ot7',
					ot_mul7 = '$ot_mul7', 
					ot8 = '$ot8', 
					ot_mul8 = '$ot_mul8' 
				WHERE sid = '$drow[0]' LIMIT 1";
		query($sql);
	}
	else {
		// create a DTR summary
		$sql = "INSERT INTO payrolls_summary( CycleID, EmployeeID, month_rate, day_rate, hr_rate, min_rate, ot1, ot_mul1, ot2, ot_mul2, ot3, ot_mul3, ot4, ot_mul4, ot5, ot_mul5, ot6, ot_mul6, ot7, ot_mul7, ot8, ot_mul8 )
				VALUES( '$CycleID', '$EmployeeID', '$month_rate', '$day_rate', '$hr_rate', '$min_rate', '$ot1', '$ot_mul1', '$ot2', '$ot_mul2', '$ot3', '$ot_mul3', '$ot4', '$ot_mul4', '$ot5', '$ot_mul5', '$ot6', '$ot_mul6', '$ot7', '$ot_mul7', '$ot8', '$ot_mul8' )";
		query($sql);

	}
	free_result($dres);

}

function SummarizeEmployeeAdjustmentsByCycle($EmployeeID, $CycleID, $CycleYear) {

	// get the details of the employee
	$sql = "SELECT h.NumHrs, e.PayPeriod, e.DailyRate, e.MonthlyRate, e.wdtype 
			FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
			WHERE e.EmployeeID = '$EmployeeID'";
	$eres = query($sql); 
	$erow = fetch_array($eres); 

	$NumHrs = $erow[0];
	$PayPeriod = $erow[1];
	$DailyRate = $erow[2];
	$MonthlyRate = $erow[3];
	$wdtype = $erow[4];

	if ($DailyRate > 0.00 && $MonthlyRate == 0.00) {
		$day_rate = $DailyRate;
		$hr_rate = $DailyRate / $NumHrs;
		$min_rate = ($day_rate / $NumHrs) / 60;
	}
	elseif ($DailyRate == 0.00 && $MonthlyRate > 0.00) {
		// get the number of work days in a year for this employee
		$sql = "SELECT wdays FROM working_days WHERE wdtype = '$wdtype' AND wdyear = '$CycleYear'";
		$wd_res = query2($sql);
		$wd_row = fetch_array($wd_res);
		$wdays = $wd_row[0];
		free_result($wd_res);
		$month_rate = $MonthlyRate;
		$day_rate = ($MonthlyRate * 12) / $wdays;
		$hr_rate = $day_rate / $NumHrs;
		$min_rate = ($day_rate / $NumHrs) / 60;
	}
	else {
		$month_rate = 0.00;
		$day_rate = 0.00;
		$hr_rate = 0.00;
		$min_rate = 0.00;
	}

	// get the adjustments, cash bond and mp2
	$sql = "SELECT adjustment, cash_bond, mp2
			FROM payrolls_adjustments 
			WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeID'";
	$res = query($sql);
	$num = num_rows($res);

	if ($num > 0) {
		$row = fetch_array($res);
		$adjustments = $row[0];
		$cash_bond = $row[1];
		$mp2 = $row[2];

		// look for DTR summary for this cycle and employee
		$sql = "SELECT sid FROM payrolls_summary WHERE CycleID = '$CycleID' AND EmployeeID = '$EmployeeID'";
		$dres = query($sql);
		$dnum = num_rows($dres);
		if ($dnum > 0) {
			$drow = fetch_array($dres);
			// update record 
			$sql = "UPDATE payrolls_summary 
					SET adjustments = '$adjustments', 
						cash_bond = '$cash_bond',
						mp2 = '$mp2' 
					WHERE sid = '$drow[0]' LIMIT 1";
			query($sql);
		}
		else {
			// create a DTR summary
			$sql = "INSERT INTO payrolls_summary( CycleID, EmployeeID, month_rate, day_rate, hr_rate, min_rate, adjustments, cash_bond, mp2 )
					VALUES( '$CycleID', '$EmployeeID', '$month_rate', '$day_rate', '$hr_rate', '$min_rate', '$adjustments', '$cash_bond', '$mp2' )";
			query($sql);
		}
		free_result($dres);
	}
	
}

