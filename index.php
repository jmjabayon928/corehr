<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("db.php");
include("fxns.php");
include("html.php");
define('PAGE', 'index.php'); 

session_start();

if (isset($_SESSION['UserID'])) {
	index_header('Dashboard');
	html_sidebar('1', '1');
	html_navbar('Dashboard');


	//show_notifications(); 
	//ShowDashboard(); 


	$sql = "SELECT pds.sex, COUNT(pds.EmployeeID)
			FROM employees_pds pds INNER JOIN employees e ON pds.EmployeeID = e.EmployeeID 
			WHERE e.EmployeeTypeID NOT IN (5, 7, 10)
			GROUP BY pds.sex";
	$res = query($sql); 
	$num = num_rows($res); 

	?>
	<script type="text/javascript">  
		google.charts.load('current', {'packages':['corechart']});  
		google.charts.setOnLoadCallback(drawChart);  
		function drawChart()  
		{  
				var data = google.visualization.arrayToDataTable([  
						['Gender', 'Number'],  
						<?php  
						$i = 1; 
						while($row = fetch_array($res))  
						{  
							if ($row[0] == 'M') {
								$sex = 'Male';
							} else {
								$sex = 'Female';
							}
							echo "['".$sex."', ".$row[1]."]";
							if ($i < $num) echo ", "; 
							$i++; 
						}  
						?>  
					]);  

				var options = {  
					title: 'Percentage of Male and Female Employee',  
					is3D: true                     };  
				var chart = new google.visualization.PieChart(document.getElementById('piechart'));  
				chart.draw(data, options);  
		}  
	</script>
	<div class="row">
		<div class="col-md-6">
			<div class="card">
				<div class="card-header card-header-icon card-header-info">
					<div class="card-icon">
						<i class="material-icons">pie_chart</i>
					</div>
					<h4 class="card-title">Gender Distribution</h4>
				</div>
				<div class="card-body">
					<div id="piechart" style="width: 100%; height: 250px;"></div>
				</div>
			</div>
		</div>
		<?php
		$sql = "SELECT d.DepartmentName, AVG(e.completion)
				FROM departments d INNER JOIN employees e ON d.DepartmentID = e.DepartmentID 
				WHERE e.EmployeeTypeID NOT IN (5, 7, 10)
				GROUP BY d.DepartmentName"; 
		$bar_res = query($sql); 
		$bar_num = num_rows($bar_res); 
		?>
		<script type="text/javascript">  
			google.charts.load('current', {'packages':['corechart', 'bar']});  
			google.charts.setOnLoadCallback(drawBarColors);  
			function drawBarColors()  
			{  
					var data = google.visualization.arrayToDataTable([  
							['Department', 'Completion'],  
							<?php  
							$i = 1; 
							while($bar_row = fetch_array($bar_res))  
							{  
								echo "['".$bar_row[0]."', ".$bar_row[1]."]";
								if ($i < $bar_num) echo ", "; 
								$i++; 
							}  
							?>  
						]);  

						var options = {
							title: 'Employee-Data Completion',
							chartArea: {width: '50%'},
							hAxis: {
								title: 'Data Completion',
								minValue: 0,
								maxValue: 100
							},
							vAxis: {
								title: 'Departments'
							}
						};

						function getRandomColor() {
							var letters = '0123456789ABCDEF'.split('');
							var color = '#';
							for (var i = 0; i < 6; i++ ) {
								color += letters[Math.floor(Math.random() * 16)];
							}
							return color;
						}    
						
						options.series={};
						for(var i = 0;i < data.getNumberOfRows();i++){
							options.series[i]={color:getRandomColor()}
						}

						var chart = new google.visualization.BarChart(document.getElementById('barchart'));
						chart.draw(data, options);
			}  
		</script>  
		<div class="col-md-6">
			<div class="card">
				<div class="card-header card-header-icon card-header-warning">
					<div class="card-icon">
						<i class="material-icons">insert_chart</i>
					</div>
					<h4 class="card-title">Employees' Data Completion</h4>
				</div>
				<div class="card-body">
					<div id="barchart" style="width: 100%; height: 250px;"></div>
				</div>
			</div>
		</div>
	</div>

	<div class="row">
		<?php
		$sql = "SELECT DepartmentID, DepartmentName 
				FROM departments 
				ORDER BY DepartmentName"; 
		$ares = query($sql); 
		$anum = num_rows($ares); 
		?>
		<script type="text/javascript">  
			google.charts.load('current', {'packages':['corechart', 'bar']});  
			google.charts.setOnLoadCallback(drawAttendance);  
			function drawAttendance()  
			{  
				var data = google.visualization.arrayToDataTable([  
					['Department', 'Present', 'Absent'],  
					<?php  
					$i = 1; 
					while($arow = fetch_array($ares))  
					{  
						// GET PRESENT
						$sql = "SELECT a.aid 
								FROM attendance a INNER JOIN employees e ON a.EmployeeID = e.EmployeeID 
								WHERE TO_DAYS(a.adate) = TO_DAYS(CURDATE()) 
									AND e.DepartmentID = '$arow[0]'
									AND e.EmployeeTypeID NOT IN (5, 7, 10)";
						$pres_res = query($sql); $pres_num = num_rows($pres_res); 
						// GET ABSENT 
						$sql = "SELECT EmployeeID 
								FROM employees 
								WHERE DepartmentID = '$arow[0]'
									AND EmployeeTypeID NOT IN (5, 7, 10)
									AND EmployeeID NOT IN (SELECT EmployeeID FROM attendance WHERE TO_DAYS(CURDATE()) = TO_DAYS(adate))";
						$abs_res = query($sql); $abs_num = num_rows($abs_res); 

						echo "['".$arow[1]."', ".$pres_num.", ".$abs_num."]";
						if ($i < $anum) echo ", "; 
						$i++; 
					}  
					?>  
				]);  

				var materialOptions = {
					chart: {
					title: 'Employee-Attendance By Department'
					},
					hAxis: {
						title: 'Present / Absent',
						minValue: 0,
					},
					vAxis: {
						title: 'Department'
					},
					bars: 'vertical'
				};

				var materialChart = new google.charts.Bar(document.getElementById('AttendanceDIV'));
				materialChart.draw(data, materialOptions);
			}  
		</script>  
		<div class="col-md-6">
			<?php
			$sql = "SELECT DepartmentID, DepartmentName 
					FROM departments 
					ORDER BY DepartmentName"; 
			$pres = query($sql); 
			$pnum = num_rows($pres)
			?>
			<div class="card">
				<div class="card-header card-header-icon card-header-primary">
					<div class="card-icon">
						<i class="material-icons">pie_chart</i>
					</div>
					<h4 class="card-title">Employees' Attendance</h4>
				</div>
				<div class="card-body">
					<div id="AttendanceDIV" style="width: 100%; height: 250px;"></div>
				</div>
			</div>
		</div>
		<script type="text/javascript">  
			google.charts.load('current', {'packages':['corechart', 'bar']});  
			google.charts.setOnLoadCallback(drawBarColors);  
			function drawBarColors()  
			{  
				var data = google.visualization.arrayToDataTable([  
					['Department', 'Payroll'],  
					<?php  
					$i = 1; 
					while($prow = fetch_array($pres))  
					{  
						$sql = "SELECT SUM(pd.payable) 
								FROM payrolls_details pd 
									INNER JOIN payrolls p ON pd.pid = p.pid 
									INNER JOIN employees e ON pd.EmployeeID = e.EmployeeID 
								WHERE YEAR(CURDATE()) = p.PYear AND e.DepartmentID = '$prow[0]'";
						$pay_res = query($sql); $pay_row = fetch_array($pay_res); 
						if ($pay_row[0] == '' || $pay_row[0] == NULL) {
							$payroll = '0.00'; 
						} else {
							$payroll = $pay_row[0]; 
						}
						

						echo "['".$prow[1]."', ".$payroll."]";
						if ($i < $pnum) echo ", "; 
						$i++; 
					}  
					?>  
				]);  

				var options = {
					title: 'Payroll By Department',
					chartArea: {width: '50%'},
					hAxis: {
						title: 'Payroll Amount',
						minValue: 0
					},
					vAxis: {
						title: 'Departments'
					}
				};

				function getRandomColor() {
					var letters = '0123456789ABCDEF'.split('');
					var color = '#';
					for (var i = 0; i < 6; i++ ) {
						color += letters[Math.floor(Math.random() * 16)];
					}
					return color;
				}    
				
				options.series={};
				for(var i = 0;i < data.getNumberOfRows();i++){
					options.series[i]={color:getRandomColor()}
				}

				var chart = new google.visualization.BarChart(document.getElementById('PayrollDIV'));
				chart.draw(data, options);
			}  
		</script>  
		<div class="col-md-6">
			<div class="card">
				<div class="card-header card-header-icon card-header-info">
					<div class="card-icon">
						<i class="material-icons">insert_chart</i>
					</div>
					<h4 class="card-title">Employees' Wages</h4>
				</div>
				<div class="card-body">
					<div id="PayrollDIV" style="width: 100%; height: 250px;"></div>
				</div>
			</div>
		</div>
	</div>

	<?php
	// upcoming holidays
	$sql = "SELECT hid, hdate, hname FROM holidays 
			WHERE TO_DAYS(hdate) - TO_DAYS(CURDATE()) <= 15 
				AND TO_DAYS(CURDATE()) <= TO_DAYS(hdate)";
	$hres = query2($sql); $hnum = num_rows($hres); 
	// pending leave applications
	$sql = "SELECT elid FROM employees_leaves WHERE stats = 0 AND TO_DAYS(ldate) >= TO_DAYS(CURDATE())";
	$lres = query($sql); $lnum = num_rows($lres); 
	// overtimes upcoming
	$sql = "SELECT eoid FROM employees_overtime 
			WHERE TO_DAYS(odate) - TO_DAYS(CURDATE()) <= 7 
				AND TO_DAYS(CURDATE()) <= TO_DAYS(odate)";
	$ores = query($sql); $onum = num_rows($ores); 
	// expiring contracts 
	$sql = "SELECT EmployeeID FROM employees WHERE TO_DAYS(ExpireDate) - TO_DAYS(CURDATE()) <= 60";
	$eres = query($sql); $enum = num_rows($eres); 
	?>
	<div class="row">
		<div class="col-md-6">
			<div class="card">
				<div class="card-header card-header-danger card-header-icon">
					<div class="card-icon">
						<i class="fa fa-calendar" aria-hidden="true"></i>
					</div>
					<h4 class="card-title">Reminders</h4>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-shopping">
							<thead>
								<tr>
									<th>Type of Reminder</th>
									<th>Number</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>Holidays</td>
									<td><?php echo number_format($hnum, 0) ?></td>
								</tr>
								<tr>
									<td>Pending Leave Applications</td>
									<td><?php echo number_format($lnum, 0) ?></td>
								</tr>
								<tr>
									<td>Upcoming Overtime</td>
									<td><?php echo number_format($onum, 0) ?></td>
								</tr>
								<tr>
									<td>Expiring Contracts</td>
									<td><?php echo number_format($enum, 0) ?></td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-6">
			<div class="card">
				<div class="card-header card-header-success card-header-icon">
					<div class="card-icon">
						<i class="material-icons">person</i>
					</div>
					<h4 class="card-title">Upcoming Birthdays</h4>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-shopping">
							<thead>
								<tr>
									<th class="text-center"></th>
									<th>Name</th>
									<th>Birthdate</th>
									<th>Department</th>
								</tr>
							</thead>
							<tbody>
							<?php
								$sql = "SELECT e.EmployeeID, e.Picture, CONCAT(e.LastName,', ',e.FirstName), 
											DATE_FORMAT(pds.bdate, '%b %e, %Y'), d.DepartmentName 
										FROM employees e 
											INNER JOIN departments d ON e.DepartmentID = d.DepartmentID 
											INNER JOIN employees_pds pds ON e.EmployeeID = pds.EmployeeID 
										WHERE e.EmployeeTypeID NOT IN (5, 7, 10) 
											AND 1 = (FLOOR(DATEDIFF(DATE_ADD(DATE(NOW()),INTERVAL 30 DAY), pds.bdate) / 365.25)) - (FLOOR(DATEDIFF(DATE(NOW()), pds.bdate) / 365.25)) 
										ORDER BY MONTH(pds.bdate), DAY(pds.bdate)";
								$res = query($sql); 
								while ($row = fetch_array($res)) {
									if ($row[1] == NULL) {
										$epicture = 'user.png';
									} else {
										$epicture = $row[1]; 
									}
									?>
									<tr>
										<td class="td-actions">
											<img class="img-thumbnail" src="../<?php echo $_SESSION['DirectoryName'] ?>/employees/<?php echo $epicture ?>" width="75" height="75">
										</td>
										<td><a class="text-primary" href="hris.php?feature=ViewEmployee&EmployeeID=<?php echo $row[0] ?>"><?php echo $row[2] ?></a></td>
										<td class="text-center"><?php echo $row[3] ?></td>
										<td><?php echo $row[4] ?></td>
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
	html_footer();
	
} else {
	header('Location: login.php');	
}


