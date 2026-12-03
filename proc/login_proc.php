<?php
session_start();

require_once __DIR__ . "/../connect.php";
require_once __DIR__ . "/../db_constants.php";

$success = "";
$errors = [];
$screenName = "";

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

         $stmt = $conn->prepare("SELECT user_id, screen_name, password FROM users
                                    WHERE screen_name = :screen_name");
            $stmt->execute(["screen_name" => $screenName]);
            $user = $stmt->fetch();

            $cm->closeConnection();

        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["userId"] = $user["user_id"];
            $_SESSION["screenName"] = $user["screen_name"];
            $_SESSION["loggedin"] = "true";
            $_SESSION["firstName"] = $user['first_name'];
            $_SESSION["lastName"] = $user['last_name'];
            $_SESSION["profilePic"] = $user['profile_pic'];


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
