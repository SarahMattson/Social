<?php
session_start();

require_once __DIR__ . "/../connect.php";
require_once __DIR__ . "/../db_constants.php";
require_once __DIR__ . "/../includes/user.php";

$success = "";
$errors = [];
$screenName = "";
$password = "";

if (isset($_SESSION["userId"])){
    header("Location: ../index.php");
    exit;
}

if (isset($_SESSION["success"])){
    $success = $_SESSION["success"];
    unset($_SESSION["success"]);
}

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $screenName = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
}

if ($screenName === "" || $password === ""){
    $errors[] = "Please enter your screen name and password.";
} else {
    $cm = new ConnectionManager(
            DatabaseConstants::$MYSQL_CONNECTION_STRING,
            DatabaseConstants::$MYSQL_USERNAME,
            DatabaseConstants::$MYSQL_PASSWORD
            );

    try {
        $conn = $cm->getConnection();

        $user = new User();
        $loggedIn = $user->Login($conn, $screenName, $password);

            $cm->closeConnection();

        if ($loggedIn) {
            $_SESSION["userId"] = $user->getUserId();
            $_SESSION["screenName"] = $user->getUserName();
            $_SESSION["loggedIn"] = "true";
            $_SESSION["firstName"] = $user->getFirstName();
            $_SESSION["lastName"] = $user->getLastName();
            $_SESSION["profilePic"] = $user->getProfImage();


            header("Location: ../index.php");
            exit;
        }
    

        $errors[] = "Invalid screen name or password.";
        } catch (PDOException $e) {
            error_log("Registration Error: " . $e->getMessage());
            $_SESSION["errors"] = ["Something went wrong while creating your account. Please try again."];
            $_SESSION["oldScreenName"] = $screenName;
            header("Location: /login.php");
            exit;
        }
}
