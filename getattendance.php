<?php

include("db.php");
include("capstone-db.php");
include("fxns.php");

$EmployeeCode = clean_input($_POST['EmployeeCode']);

// look for employee with this employee code
$sql = "SELECT TIME_TO_SEC(h.in1), TIME_TO_SEC(h.out1), TIME_TO_SEC(h.in2), TIME_TO_SEC(h.out2), h.NumHrs, 
            e.PayPeriod, e.DailyRate, e.MonthlyRate, e.wdtype, e.EmployeeTypeID, e.EmployeeID 
        FROM work_hours h INNER JOIN employees e ON h.WorkSchedID = e.WorkSchedID 
        WHERE e.EmployeeCode = '$EmployeeCode'";
$hres = query($sql); $hnum = num_rows($hres); 

if ($hnum > 0) {
    $hrow = fetch_array($hres); 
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
    $EmployeeID = $hrow[10];

    if ($DailyRate > 0.00 && $MonthlyRate == 0.00) {
        $day_rate = $DailyRate; 
        $hr_rate = $DailyRate / $NumHrs; 
        $min_rate = ( $day_rate / $NumHrs ) / 60;
    } elseif ($DailyRate == 0.00 && $MonthlyRate > 0.00) {
        // get the number of work days in a year for this employee
        $sql = "SELECT wdays FROM working_days WHERE wdtype = '$wdtype' AND wdyear = YEAR(CURDATE())";
        $wd_res = query2($sql); $wd_row = fetch_array($wd_res); 
        $wdays = $wd_row[0]; 
        free_result($wd_res); 
        $day_rate = ( $MonthlyRate * 12 ) / $wdays; 
        $hr_rate = $DailyRate / $NumHrs; 
        $min_rate = ($day_rate / $NumHrs ) / 60;
    }

    // get day of week
    $sql = "SELECT DAYOFWEEK(CURDATE())";
    $gres = query($sql); $grow = fetch_array($gres); 
    $DayOfWeek = $grow[0]; 

    // check if date is a rest day for that employee 
    $sql = "SELECT rdid FROM employees_restdays 
            WHERE EmployeeID = '$EmployeeID' AND YEAR(CURDATE()) = ryear AND MONTH(CURDATE()) = rmonth AND rday = '$DayOfWeek'";
    $er_res = query($sql); $er_num = num_rows($er_res); 

    // check if date falls on a holiday
    $sql = "SELECT htype FROM holidays WHERE TO_DAYS(CURDATE()) = TO_DAYS(hdate)";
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
    $sql = "SELECT ".$wdid_field." FROM rates WHERE RName = 'WRate' AND RYear = YEAR(CURDATE())";
    $rres = query2($sql); $rrow = fetch_array($rres); 
    $multiplier = $rrow[0]; 
    free_result($rres); 

	// now, look for existing attendance
	$sql = "SELECT aid, TIME_TO_SEC(in1), TIME_TO_SEC(out1), TIME_TO_SEC(in2), TIME_TO_SEC(out2), tardiness, undertime
            FROM attendance 
            WHERE EmployeeID = '$EmployeeID' AND TO_DAYS(adate) = TO_DAYS(CURDATE())";
	$ares = query($sql); $anum = num_rows($ares); 
	if ($anum > 0) { 
		// there exists an attendance
        $arow = fetch_array($ares); 
        $aid = $arow[0]; 
        $actual_in1 = $arow[1]; 
        $actual_out1 = $arow[2]; 
        $actual_in2 = $arow[3]; 
        $actual_out2 = $arow[4]; 
        $tardiness = $arow[5]; 
        $undertime = $arow[6]; 

        // get the server time in seconds 
        $sql = "SELECT TIME_TO_SEC(NOW())";
        $sres = query($sql); 
        $srow = fetch_array($sres); 
        $sec_now = $srow[0]; 
        free_result($sres); 

        if ( $actual_in1 == 0 && $actual_out1 == 0 && $actual_in2 != 0 && $actual_out2 == 0 ) { // PM in only, expecting PM out
            // posible TIME IN/OUT outcomes, undertime or until/beyond intended pm out
            $status = 2; $credit = 0.5; $remarks = 'Half-day PM'; 
            if ( $sec_now < $intended_out2 ) {
                // there is undertime
                $undertime = $intended_out2 - $sec_now; 
                $pay = $credit * $multiplier * $day_rate; 
			    $deductions = round(((($tardiness + $undertime) / 2) * $multiplier * $min_rate), 2, PHP_ROUND_HALF_EVEN);
                // update attendance
                $sql = "UPDATE attendance 
                        SET out2 = NOW(), 
                            status = '$status', 
                            credit = '$credit', 
                            multiplier = '$multiplier', 
                            undertime = '$undertime',
                            remarks = '$remarks', 
                            pay = '$pay', 
                            deduction = '$deductions',
                            UserID = '0', 
                            UserDTime = NOW() 
                        WHERE aid = '$aid' 
                        LIMIT 1";
                if (query($sql)) {
                    // redirect to time_in.php
                    header('location: timein.php?EmployeeID='.$EmployeeID.'&success=1'); 
                    exit(); 
                } else {
                    // failed to insert! redirect to timein.php
                    header('location: timein.php?failed=1'); 
                    exit(); 
                }
            } else {
                // no undertime 
                $undertime = 0; 
                $pay = $credit * $multiplier * $day_rate; 
			    $deductions = round(((($tardiness + $undertime) / 60) * $multiplier * $min_rate), 2, PHP_ROUND_HALF_EVEN);
                // update attendance
                $sql = "UPDATE attendance 
                        SET out2 = NOW(), 
                            status = '$status', 
                            credit = '$credit', 
                            multiplier = '$multiplier', 
                            undertime = '$undertime',
                            remarks = '$remarks', 
                            pay = '$pay', 
                            deduction = '$deductions',
                            UserID = '0', 
                            UserDTime = NOW() 
                        WHERE aid = '$aid' 
                        LIMIT 1";
                if (query($sql)) {
                    // redirect to time_in.php
                    header('location: timein.php?EmployeeID='.$EmployeeID.'&success=1'); 
                    exit(); 
                } else {
                    // failed to insert! redirect to timein.php
                    header('location: timein.php?failed=1'); 
                    exit(); 
                }
            }

        } elseif ( $actual_in1 != 0 && $actual_out1 == 0 && $actual_in2 == 0 && $actual_out2 == 0 ) { // AM in only, expecting AM out
            // posible TIME IN/OUT outcomes: 1. on or before am out; 2. between am out and pm in; 3. between pm in and pm out; 4. beyond pm out
            $status = 2; $credit = 0.5; $remarks = 'Half-day AM';

            if ( $sec_now < $intended_out1 ) { // before am out -> there is undertime
                $undertime = $intended_out1 - $sec_now; 
                $pay = $credit * $multiplier * $day_rate; 
			    $deductions = round(((($tardiness + $undertime) / 60) * $multiplier * $min_rate), 2, PHP_ROUND_HALF_EVEN);
                // update attendance
                $sql = "UPDATE attendance 
                        SET out1 = NOW(), 
                            status = '$status', 
                            credit = '$credit', 
                            multiplier = '$multiplier', 
                            tardiness = '$tardiness',
                            undertime = '$undertime',
                            remarks = '$remarks', 
                            pay = '$pay', 
                            deduction = '$deductions',
                            UserID = '0', 
                            UserDTime = NOW() 
                        WHERE aid = '$aid' 
                        LIMIT 1";
                if (query($sql)) {
                    // redirect to time_in.php
                    header('location: timein.php?EmployeeID='.$EmployeeID.'&success=1'); 
                    exit(); 
                } else {
                    // failed to insert! redirect to timein.php
                    header('location: timein.php?failed=1'); 
                    exit(); 
                }

            } elseif ( $sec_now >= $intended_out1 && $sec_now < $intended_in2 ) { // between am out and pm in -> no undertime
                $undertime = 0; 
                $pay = $credit * $multiplier * $day_rate; 
			    $deductions = round(((($tardiness + $undertime) / 60) * $multiplier * $min_rate), 2, PHP_ROUND_HALF_EVEN);
                // update attendance
                $sql = "UPDATE attendance 
                        SET out1 = NOW(), 
                            status = '$status', 
                            credit = '$credit', 
                            multiplier = '$multiplier', 
                            tardiness = '$tardiness',
                            undertime = '$undertime',
                            remarks = '$remarks', 
                            pay = '$pay', 
                            deduction = '$deductions',
                            UserID = '0', 
                            UserDTime = NOW() 
                        WHERE aid = '$aid' 
                        LIMIT 1";
                if (query($sql)) {
                    // redirect to time_in.php
                    header('location: timein.php?EmployeeID='.$EmployeeID.'&success=1'); 
                    exit(); 
                } else {
                    // failed to insert! redirect to timein.php
                    header('location: timein.php?failed=1'); 
                    exit(); 
                }

            } elseif ( $sec_now >= $intended_in2 && $sec_now < $intended_out2 ) { // between pm in and pm out. status is pending, assume it is PM in, there is tardiness
                $status = 0; $remarks = 'Missing AM Out'; 
                $undertime = 0; 
                $tardiness += $sec_now - $intended_in2; 
                $pay = $credit * $multiplier * $day_rate; 
			    $deductions = round(((($tardiness + $undertime) / 60) * $multiplier * $min_rate), 2, PHP_ROUND_HALF_EVEN);
                // update attendance
                $sql = "UPDATE attendance 
                        SET in2 = NOW(), 
                            status = '$status', 
                            credit = '$credit', 
                            multiplier = '$multiplier', 
                            tardiness = '$tardiness',
                            undertime = '$undertime',
                            remarks = '$remarks', 
                            pay = '$pay', 
                            deduction = '$deductions',
                            UserID = '0', 
                            UserDTime = NOW() 
                        WHERE aid = '$aid' 
                        LIMIT 1";
                if (query($sql)) {
                    // redirect to time_in.php
                    header('location: timein.php?EmployeeID='.$EmployeeID.'&success=1'); 
                    exit(); 
                } else {
                    // failed to insert! redirect to timein.php
                    header('location: timein.php?failed=1'); 
                    exit(); 
                }

            } elseif ( $sec_now >= $intended_out2 ) { // full time no breaks
                $status = 1; $credit = 1.0; $remarks = 'Full Attendance w/out break'; 
                $undertime = 0; 
                $pay = $credit * $multiplier * $day_rate; 
			    $deductions = round(((($tardiness + $undertime) / 60) * $multiplier * $min_rate), 2, PHP_ROUND_HALF_EVEN);
                // update attendance
                $sql = "UPDATE attendance 
                        SET out2 = NOW(), 
                            status = '$status', 
                            credit = '$credit', 
                            multiplier = '$multiplier', 
                            tardiness = '$tardiness',
                            undertime = '$undertime',
                            remarks = '$remarks', 
                            pay = '$pay', 
                            deduction = '$deductions',
                            UserID = '0', 
                            UserDTime = NOW() 
                        WHERE aid = '$aid' 
                        LIMIT 1";
                if (query($sql)) {
                    // redirect to time_in.php
                    header('location: timein.php?EmployeeID='.$EmployeeID.'&success=1'); 
                    exit(); 
                } else {
                    // failed to insert! redirect to timein.php
                    header('location: timein.php?failed=1'); 
                    exit(); 
                }

            }

        } elseif ( $actual_in1 != 0 && $actual_out1 != 0 && $actual_in2 == 0 && $actual_out2 == 0 ) { // AM in and out. expecting PM in
            // posible TIME IN/OUT outcomes: 1. before pm in; 2. between pm in and pm out; 3. beyond pm out
            $status = 0; $credit = 0.5; $remarks = 'Half-day AM';

            if ( $sec_now <= $intended_in2 ) { // on or before pm in
                // no tardiness for pm
                $pay = $credit * $multiplier * $day_rate; 
			    $deductions = round(((($tardiness + $undertime) / 60) * $multiplier * $min_rate), 2, PHP_ROUND_HALF_EVEN);
                // update attendance
                $sql = "UPDATE attendance 
                        SET in2 = NOW(), 
                            status = '$status', 
                            credit = '$credit', 
                            multiplier = '$multiplier', 
                            tardiness = '$tardiness',
                            undertime = '$undertime',
                            remarks = '$remarks', 
                            pay = '$pay', 
                            deduction = '$deductions',
                            UserID = '0', 
                            UserDTime = NOW() 
                        WHERE aid = '$aid' 
                        LIMIT 1";
                if (query($sql)) {
                    // redirect to time_in.php
                    header('location: timein.php?EmployeeID='.$EmployeeID.'&success=1'); 
                    exit(); 
                } else {
                    // failed to insert! redirect to timein.php
                    header('location: timein.php?failed=1'); 
                    exit(); 
                }

            } elseif ( $sec_now > $intended_in2 && $sec_now < $intended_out2 ) { // between pm in and pm out
                // have tardiness for pm
                $tardiness += $sec_now - $intended_in2;
                $pay = $credit * $multiplier * $day_rate; 
			    $deductions = round(((($tardiness + $undertime) / 60) * $multiplier * $min_rate), 2, PHP_ROUND_HALF_EVEN);
                // update attendance
                $sql = "UPDATE attendance 
                        SET in2 = NOW(), 
                            status = '$status', 
                            credit = '$credit', 
                            multiplier = '$multiplier', 
                            tardiness = '$tardiness',
                            undertime = '$undertime',
                            remarks = '$remarks', 
                            pay = '$pay', 
                            deduction = '$deductions',
                            UserID = '0', 
                            UserDTime = NOW() 
                        WHERE aid = '$aid' 
                        LIMIT 1";
                if (query($sql)) {
                    // redirect to time_in.php
                    header('location: timein.php?EmployeeID='.$EmployeeID.'&success=1'); 
                    exit(); 
                } else {
                    // failed to insert! redirect to timein.php
                    header('location: timein.php?failed=1'); 
                    exit(); 
                }

            } else { // do not consider time in since it is beyond work hours
                // invalid PM time in. beyond work hours! redirect to timein.php
                header('location: timein.php?invalid=2'); 
                exit(); 

            }

        } elseif ( $actual_in1 != 0 && $actual_out1 != 0 && $actual_in2 != 0 && $actual_out2 == 0 ) { // AM in and out, PM in. expecting PM out
            // posible TIME IN/OUT outcomes, undertime or until/beyond intended pm out
            $status = 1; $credit = 1.0; $remarks = 'Full Attendance'; 

            if ( $sec_now < $intended_out2 ) {
                // there is undertime
                $undertime += $intended_out2 - $sec_now; 
                $pay = $credit * $multiplier * $day_rate; 
			    $deductions = round(((($tardiness + $undertime) / 60) * $multiplier * $min_rate), 2, PHP_ROUND_HALF_EVEN);
                // update attendance
                $sql = "UPDATE attendance 
                        SET out2 = NOW(), 
                            status = '$status', 
                            credit = '$credit', 
                            multiplier = '$multiplier', 
                            tardiness = '$tardiness',
                            undertime = '$undertime',
                            remarks = '$remarks', 
                            pay = '$pay', 
                            deduction = '$deductions',
                            UserID = '0', 
                            UserDTime = NOW() 
                        WHERE aid = '$aid' 
                        LIMIT 1";
                if (query($sql)) {
                    // redirect to time_in.php
                    header('location: timein.php?EmployeeID='.$EmployeeID.'&success=1'); 
                    exit(); 
                } else {
                    // failed to insert! redirect to timein.php
                    header('location: timein.php?failed=1'); 
                    exit(); 
                }
            } else {
                $pay = $credit * $multiplier * $day_rate; 
			    $deductions = round(((($tardiness + $undertime) / 60) * $multiplier * $min_rate), 2, PHP_ROUND_HALF_EVEN);
                // update attendance
                $sql = "UPDATE attendance 
                        SET out2 = NOW(), 
                            status = '$status', 
                            credit = '$credit', 
                            multiplier = '$multiplier', 
                            tardiness = '$tardiness',
                            undertime = '$undertime',
                            remarks = '$remarks', 
                            pay = '$pay', 
                            deduction = '$deductions',
                            UserID = '0', 
                            UserDTime = NOW() 
                        WHERE aid = '$aid' 
                        LIMIT 1";
                if (query($sql)) {
                    // redirect to time_in.php
                    header('location: timein.php?EmployeeID='.$EmployeeID.'&success=1'); 
                    exit(); 
                } else {
                    // failed to insert! redirect to timein.php
                    header('location: timein.php?failed=1'); 
                    exit(); 
                }
            }

        }

	} else {
        // get the server time in seconds 
        $sql = "SELECT TIME_TO_SEC(NOW())";
        $sres = query($sql); 
        $srow = fetch_array($sres); 
        $sec_now = $srow[0]; 
        free_result($sres); 

        if ( $sec_now < $intended_out1 ) {
            // AM time in 
            if ( $sec_now > $intended_in1 ) {
                // late
                $tardiness = $sec_now - $intended_in1; 
                $deductions = round((($tardiness / 60) * $multiplier * $min_rate), 2, PHP_ROUND_HALF_EVEN);
                //echo $tardiness .'<br />'. $multiplier .'<br />'. $min_rate .'<br />'. $deductions; 
                // insert into attendance
                $sql = "INSERT INTO attendance( EmployeeID, adate, in1, out1, in2, out2, wdid, status, credit, multiplier, tardiness, undertime, NightDiff, remarks, pay, deduction, UserID, UserDTime )
                        VALUES( '$EmployeeID', CURDATE(), NOW(), NULL, NULL, NULL, '$wdid', '0', '0.00', '0.00', '$tardiness', '0', '0.00', '', '0.00', '$deductions', '0', NOW() )";
                if (query($sql)) {
                    // redirect to time_in.php
                    header('location: timein.php?EmployeeID='.$EmployeeID.'&success=1'); 
                    exit(); 
                } else {
                    // failed to insert! redirect to timein.php
                    header('location: timein.php?failed=1'); 
                    exit(); 
                }
            } else {
                // on time 
                // insert into attendance
                $sql = "INSERT INTO attendance( EmployeeID, adate, in1, out1, in2, out2, wdid, status, credit, multiplier, tardiness, undertime, NightDiff, remarks, pay, deduction, UserID, UserDTime )
                        VALUES( '$EmployeeID', CURDATE(), NOW(), NULL, NULL, NULL, '$wdid', '0', '0.00', '0.00', '0', '0', '0.00', '', '0.00', '0.00', '0', NOW() )";
                if (query($sql)) {
                    // redirect to time_in.php
                    header('location: timein.php?EmployeeID='.$EmployeeID.'&success=1'); 
                    exit(); 
                } else {
                    // failed to insert! redirect to timein.php
                    header('location: timein.php?failed=1'); 
                    exit(); 
                }
            }
        } elseif ( $sec_now < $intended_out2 ) {
            // PM time in
            if ( $sec_now > $intended_in2 ) {
                // late
                $tardiness = $sec_now - $intended_in2; 
                $deductions = round((($tardiness / 60) * $multiplier * $min_rate), 2, PHP_ROUND_HALF_EVEN);
                // insert into attendance
                $sql = "INSERT INTO attendance( EmployeeID, adate, in1, out1, in2, out2, wdid, status, credit, multiplier, tardiness, undertime, NightDiff, remarks, pay, deduction, UserID, UserDTime )
                        VALUES( '$EmployeeID', CURDATE(), NULL, NULL, NOW(), NULL, '$wdid', '0', '0.00', '0.00', '$tardiness', '0', '0.00', '', '0.00', '$deductions', '0', NOW() )";
                if (query($sql)) {
                    // redirect to time_in.php
                    header('location: timein.php?EmployeeID='.$EmployeeID.'&success=1'); 
                    exit(); 
                } else {
                    // failed to insert! redirect to timein.php
                    header('location: timein.php?failed=1'); 
                    exit(); 
                }
            } else {
                // on time 
                // insert into attendance
                $sql = "INSERT INTO attendance( EmployeeID, adate, in1, out1, in2, out2, wdid, status, credit, multiplier, tardiness, undertime, NightDiff, remarks, pay, deduction, UserID, UserDTime )
                        VALUES( '$EmployeeID', CURDATE(), NULL, NULL, NOW(), NULL, '$wdid', '0', '0.00', '0.00', '0', '0', '0.00', '', '0.00', '0.00', '0', NOW() )";
                if (query($sql)) {
                    // redirect to time_in.php
                    header('location: timein.php?EmployeeID='.$EmployeeID.'&success=1'); 
                    exit(); 
                } else {
                    // failed to insert! redirect to timein.php
                    header('location: timein.php?failed=1'); 
                    exit(); 
                }
            }
        } else {
            // invalid time in. beyond work hours! redirect to timein.php
            header('location: timein.php?invalid=1'); 
            exit(); 
        }

    }
    free_result($ares); 


} else {
    // redirect to time_in.php
    header('location: timein.php?mismatched=1'); 
    exit(); 
}

free_result($hres); 
