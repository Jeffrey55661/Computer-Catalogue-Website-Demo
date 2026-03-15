<?php

if (!isset($_SESSION)) 
{
	session_start();
}

session_unset();
session_destroy();
header("Location: ../login.php?Logout=true");
exit;


/*header('Location: ../index.php');

if (!empty ($_SESSION['USERNAME']))
{
    unset($_SESSION['USERNAME']);
    //$_SESSION['USERNAME'] = NULL;
}
if (!empty ($_SESSION['USER_ID'])) 
{
    unset($_SESSION['USER_ID']);
    //$_SESSION['USER_ID'] = NULL;
}
if (!empty ($_SESSION['Role_ID'])) 
{
    unset($_SESSION['Role_ID']);
    //$_SESSION['Role_ID'] = NULL;
}*/

?>