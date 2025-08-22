<?php
include("db.php");
include("fxns.php");
include("html.php");

session_start();

if (isset($_SESSION['UserID'])) {
	// delete from sessions table
	$sql = "DELETE FROM sessions WHERE UserID = '$_SESSION[UserID]' LIMIT 1";
	
	if (@query($sql)) {

		// insert into logs
		$sql = "INSERT INTO logs( LogDtime, LogType, UserID, TableName, PKID ) VALUES( NOW(), '-1', '$_SESSION[UserID]', '', 0 )";
		query($sql); 
		
		// destroy session
		unset($_SESSION);
		session_destroy(); 
		
		// destroy cookie
		setcookie('user_id', '', time() - 3600);
		setcookie('cookie_id', '', time() - 3600);
		setcookie('cookie_token', '', time() - 3600);
		
        // redirect to universal login page
        header("Location: login.php");
        exit();

	}
	
} else { // haven't logged in yet

    // just redirect to universal login page
    header("Location: login.php");
    exit();

}


