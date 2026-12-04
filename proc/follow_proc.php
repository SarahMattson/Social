<?php

session_start();

require_once __DIR__ . "/../connect.php";
require_once __DIR__ . "/../db_constants.php";
require_once __DIR__ . "/../includes/user.php";

if (!isset($_SESSION["userId"])) {
    header("Location: ../login.php");
    exit;
}

$fromId = (int) $_SESSION["userId"];
echo("Id's are making it: ");
echo("Your Id:" . $fromId . ", ");
$userToFollow = (int) $_GET["user_id"];
echo("Your potential new bestie's Id: " . $userToFollow);

if ($fromId === $userToFollow){
    $_SESSION["errors"] = "You can't follow yourself because you shouldn't be able to see yourself :(";
    header("Location: ../index.php");
    exit;

}