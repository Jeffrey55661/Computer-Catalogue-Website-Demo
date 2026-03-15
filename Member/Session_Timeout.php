<?php

if(!isset($_SESSION)) 
{
	session_start();
}

//Set timeout duration
$timeout_duration = 60*15; //(15 minutes)
//$timeout_duration = 30; //(30 seconds)(for testing)

if(isset($_SESSION['Last_Activity_Member']))
{
    $inactivity_duration = time() - $_SESSION['Last_Activity_Member'];

    if($inactivity_duration > $timeout_duration)
    {
        //Destroy the session
        session_unset();
        session_destroy();

        //Redirect to the Login Page
        header("Location: ../Login.php?Timeout=true");
        exit;
    }
}

//update Last Activity Time
$_SESSION['Last_Activity_Member'] = time();

?>