<?php

include("db.php");
include("fxns.php");
include("corehr-db.php");


$CycleID = 18;

// get the start and end of this cycle
$sql = "SELECT TO_DAYS(CycleStart), TO_DAYS(CycleEnd), CycleYear FROM payrolls_cycles WHERE CycleID = '$CycleID'";
$cres = query($sql);

while ($crow = fetch_array($cres)) {
	$int_start = $crow[0];
	$int_end = $crow[1];
	$CycleYear = $crow[2];

	// get all employees
	$sql = "SELECT e.EmployeeID, h.NumHrs, e.PayPeriod, e.DailyRate, e.MonthlyRate, e.wdtype, e.EmployeeTypeID
			FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
			WHERE e.EmployeeTypeID NOT IN (5, 7, 10)";
	$eres = query($sql);
	while ($erow = fetch_array($eres)) {
		$EmployeeID = $erow[0];
		$NumHrs = $erow[1];
		$PayPeriod = $erow[2];
		$DailyRate = $erow[3];
		$MonthlyRate = $erow[4];
		$wdtype = $erow[5];
		$EmployeeTypeID = $erow[6];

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

		// ***********************************************************************************
		// summarize attendance
		// ***********************************************************************************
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
		// ***********************************************************************************
		// end of summarize attendance
		// ***********************************************************************************


		// ***********************************************************************************
		// summarize leaves
		// ***********************************************************************************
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
		// ***********************************************************************************
		// end of summarize leaves
		// ***********************************************************************************

		// ***********************************************************************************
		// summarize overtime
		// ***********************************************************************************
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
		// ***********************************************************************************
		// end of summarize overtime
		// ***********************************************************************************

		// ***********************************************************************************
		// summarize adjustments
		// ***********************************************************************************
		// include adjustment, cash bond, mp2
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
	// ***********************************************************************************
	// end of summarize adjustments
	// ***********************************************************************************
	}
	free_result($eres);


}
free_result($cres);























/* $sql = "SELECT EmployeeID FROM employees"; $res = query($sql);  while ($row = fetch_array($res)) {
 //echo $row[0].'<br />';
 $sql = "INSERT INTO attendance(aid, EmployeeID, adate, in1, out1, in2, out2, wdid, status, credit, tardiness, undertime, NightDiff, remarks, UserID, UserDTime)
 VALUES(NULL, '$row[0]', '2021-12-10', '08:00', '12:00', '13:00', '17:00', 1, 1, 1.0, 0, 0, 0.00, '', 1, NOW())";
 if (query($sql)) {
 echo 'Succesfully inserted attendance for employee no. '.$row[0].'<br />';
 } else {
 echo 'FAILED TO INSERT attendance for employee no. '.$row[0].'<br />';
 }
 } free_result($res);  */
// August 26, 27, 31
// September 1, 2, 3, 6, 7, 8, 9, 10, 13, 14, 15, 16, 17, 20, 21, 22, 23, 24, 27, 28, 29, 30
// October 1, 4, 5, 6, 7, 8, 11, 12, 13, 14, 15, 18, 19, 20, 21, 22, 25, 26, 27, 28, 29
// November 2, 3, 4, 5, 8, 9, 10, 11, 12, 15, 16, 17, 18, 19, 22, 23, 24, 25, 26, 29
// December 1, 2, 3, 6, 7, 8 ,9 10 