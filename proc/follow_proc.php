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
echo("Follows are being entered to the database: ");
echo("Your Id:" . $fromId . ", ");
$userToFollow = (int) $_GET["user_id"];
echo("Your potential new bestie's Id: " . $userToFollow);

if ($fromId === $userToFollow){
    $_SESSION["errors"] = "You can't follow yourself because you shouldn't be able to see yourself :(";
    header("Location: ../index.php");
    exit;
}

$cm = new ConnectionManager(
    DatabaseConstants::$MYSQL_CONNECTION_STRING,
    DatabaseConstants::$MYSQL_USERNAME,
    DatabaseConstants::$MYSQL_PASSWORD
);

try {
    $conn = $cm->getConnection();
    $stmt = $conn->prepare("INSERT INTO follows (from_id, to_id) VALUES (:from_id, :to_id)");
    $stmt->execute([":from_id" => $fromId,
    ":to_id" => $userToFollow
    ]);
    $cm->closeConnection();
} catch (PDOException $e){
    $cm->closeConnection();
    $_SESSION["errors"] = ["Follow Error: " . $e->getMessage()];
}