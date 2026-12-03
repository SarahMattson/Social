<?php 
//verify the user's login credentials. if they are valid redirect them to index.php/
//if they are invalid send them back to login.php
session_start();

$_SESSION = array();
session_destroy();
$msg = "Successfully logged out.";
header("location: login.php?msg=$msg");
exit;

?>