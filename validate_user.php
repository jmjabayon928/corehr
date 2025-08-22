<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("db.php");
include("corehr-db.php");
include("fxns.php");
include("html.php");

session_start();

// get the client id from table 'account'
$sql = "SELECT ClientID FROM account";
$res = query($sql); $row = fetch_array($res); 
$ClientID = $row[0]; 
free_result($res); 

// check if subscription is not expired
$sql = "SELECT TO_DAYS(ValidUntil) FROM clients WHERE ClientID = '$ClientID'";
$res = query2($sql); $row = fetch_array($res); $int_validty = $row[0];
free_result($res); 

			  // get to_days of curdate()
$sql = "SELECT TO_DAYS(CURDATE())";
$res = query($sql); $row = fetch_array($res); $int_sysdate = $row[0]; 
free_result($res); 

if ($int_validty >= $int_sysdate) {

	$username = htmlentities(trim(mysqli_real_escape_string($connection, $_POST['user_email'])), ENT_NOQUOTES);
	$password = htmlentities(trim(mysqli_real_escape_string($connection, $_POST['password'])), ENT_NOQUOTES);


	// handle the form
	if( (!empty($username)) && (!empty($password)) ) {
		// 1. check if username exists -- username exists and is active 
		// 2. check if password is correct
		// 3. if password is correct -- log the user in 
		// 4. if password is incorrect -- +1 to the number of incorrect logins 
		// 5. if incorrect logins >= 3, lock the account. offer to reset password, send email 
		
		$sql = "SELECT UserID, CONCAT(FirstName,' ',LastName), UserLevel, UserPicture, Password, md5('$password'), LoginErrors, UserTheme
				FROM users 
				WHERE UserName = '$username' AND Active = 1";
		$res = query($sql);
		$num = num_rows($res); 

		if ($num > 0) {
			$row = fetch_array($res); 
			
			$UserPicture = $row[3];
			$db_pass = $row[4]; 
			$input_pass = $row[5]; 
			$errors = $row[6]; 

			if ($row[7] == 'purple') { $_SESSION['tbl_header'] = 'primary'; 
			} elseif ($row[7] == 'azure') { $_SESSION['tbl_header'] = 'info'; 
			}

			// if account is locked 
			if ($errors >= 3) {
				// redirect back to login page showing "Account is locked!"
				header("Location: login.php?error=3");
				exit();
			} else {
				if ($db_pass == $input_pass) {// log the user in
					
					if ($UserPicture == '' || $UserPicture == NULL) {
						$_SESSION['UserPicture'] = 'users/male.jpg';
					} else {
						$_SESSION['UserPicture'] = 'users/'.$UserPicture; 
					}

					// register into sessions
					$_SESSION['UserID'] = $row[0];
					$_SESSION['UserName'] = $row[1];
					$_SESSION['UserLevel'] = $row[2];
					$_SESSION['UserTheme'] = $row[7];
					$_SESSION['ClientID'] = $ClientID;
					$_SESSION['DirectoryName'] = basename(__DIR__); 
					$_SESSION['SessionKey'] = md5("VI S3cret K3y".session_id());
					$_SESSION['SessionToken'] = md5("sodium chloride".session_id());
					
					// create cookies
					setcookie('user_id', $row[0]);
					setcookie('cookie_id', session_id());
					setcookie('cookie_key', md5("VI S3cret K3y".session_id())); 
					setcookie('cookie_token', md5("sodium chloride".session_id())); 
					
					// if user_id is in sessions table already, update session. insert user_id in sessions otherwise
					
					$sql = "SELECT UserID FROM sessions WHERE UserID = '$row[0]'";
					$sres = query($sql); 
					$snum = num_rows($sres); 

					if ($snum > 0) {
						$query1 = "UPDATE sessions 
								SET SessionID = '".session_id()."', 
									SessionKey = '$_SESSION[SessionKey]',
									SessionToken = '$_SESSION[SessionToken]',
									Activity = '".time()."',
									SessionIP = '$_SERVER[REMOTE_ADDR]'
								WHERE UserID = '$row[0]'";
					} else {
						// insert into users sessions
						$query1 = "INSERT INTO sessions( UserID, SessionID, SessionKey, SessionToken, Activity, SessionIP ) 
								VALUES( '$row[0]', '".session_id()."', '$_SESSION[SessionKey]', '$_SESSION[SessionToken]', ".time().", '$_SERVER[REMOTE_ADDR]' )";
					}

					// update employee's last logged in date and time
					$query2 = "UPDATE users SET LastLogin = NOW(), LastIP = '$_SERVER[REMOTE_ADDR]', LoginErrors = 0 
							WHERE UserID = '$_SESSION[UserID]' LIMIT 1";
					
					// insert into logs
					$query3 = "INSERT INTO logs( LogDtime, LogType, UserID, TableName, PKID ) VALUES( NOW(), 0, '$_SESSION[UserID]', '', 0 )";
					if( @query($query1) && @query($query2) && @query($query3) ) {
						// update table 'clients' in server db
						$sql = "UPDATE clients SET LastLogin = NOW() WHERE ClientID = '$ClientID' LIMIT 1";
						query2($sql); 
						// redirect the user to index page
						header("Location: index.php");
						exit();
					} else {

						// redirect back to login page
						header("Location: login.php?error=5");
						exit();
					}
				} else {

					// incorrect message and +1 the login_errors
					$new_login_error = $errors + 1; 
					$sql = "UPDATE users SET LoginErrors = '$new_login_error' WHERE UserID  = '$row[0]' LIMIT 1";
					query($sql); 

					// redirect back to login page showing "Incorrect password! Nth failed attempt."
					header("Location: login.php?error=4");
					exit();
				}
			}
			
		} else {
			// redirect back to login page showing "Username and password do not match!"
			header("Location: login.php?error=2");
			exit();
		}
		free_result($res); 
	} else {
		// redirect back to login page showing "Please fill up username and password"
		header("Location: login.php?error=1");
		exit();
	}

} else {
	// redirect to login.php
	header('Location: login.php');	
}
