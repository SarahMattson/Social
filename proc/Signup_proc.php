<?php 
//first_name, last_name, screen_name, password, address, province, postal_code, 
// contact_number, email, location

//insert the user's data into the users table of the DB
//if everything is successful, redirect them to the login page.
//if there is an error, redirect back to the signup page with a friendly message

require_once __DIR__ . "/db_constants.php";
require_once __DIR__ . "/connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST"){
    redirect("/Signup.php");
}

$first = trim($_POST["firstName"] ?? "");
$last = trim($_POST["lastName"] ?? "");
$screenName = trim($_POST["screenName"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirmPassword"] ?? "";
$address = trim($_POST["address"] ?? "");
$province = trim($_POST["province"] ?? "");
$postalCode = trim($_POST["postalCode"] ?? "");
$contactNumber = trim($_POST["contactNumber"] ?? "");
$email = trim($_POST["email"] ?? "");
$location = trim($_POST["location"] ?? "");

$errors = [];

if ($first === ""){
    $errors[] = "First Name is required."
} elseif (strlen($first) > 50){
    $errors[] = "First name must be 50 characters or fewer.";
}

if ($last === ""){
    $errors[] = "Last Name is required."
} elseif (strlen($last) > 50){
    $errors[] = "Last name must be 50 characters or fewer.";
}

if ($screenName === ""){
    $errors[] = "Screen Name is required.";
} elseif (strlen($screenName) > 50){
    $errors[] = "Username must be 50 characters or fewer.";
}

if (strlen($password) < 8 || strlen($password) > 250){
    $errors[] = "Password must be between 8 & 250 characters."; 
}

if ($password !== $confirmPassword){
    $errors[] = "Passwords do not match."
}

if ($address === ""){
    $errors[] = "Address is required."
} elseif (strlen($address) > 200){
    $errors[] = "Address must be 200 characters or fewer.";
}

if ($province === ""){
    $errors[] = "Province is required."
} elseif (strlen($province) > 50){
    $errors[] = "Province must be 50 characters or fewer.";
}

if ($postalCode === ""){
    $errors[] = "Postal Code is required."
} elseif (strlen($province) > 7){
    $errors[] = "Postal Code must be in the proper format.";
}

if ($contactNumber === ""){
    $errors[] = "Contact Number is required."
} elseif (strlen($contactNumber) > 25){
    $errors[] = "Contact Number must be in the proper format.";
}

if ($email === ""){
    $errors[] = "Email is required."
} elseif (strlen($email) > 100){
    $errors[] = "Email must be in the proper format.";
}

if ($location === ""){
    $errors[] = "Location is required";
} elseif (strlen($location) > 50){
    $errors[] = "Location must not be less than 50 characters."
}

if (!empty($errors)){
    $_SESSION["errors"] = $errors;
    $_SESSION["oldUsername"] = $username;
    redirect("/Signup.php");
}

$cm = new ConnectionManager(
    DatabaseConstants::$MYSQL_CONNECTION_STRING,
    DatabaseConstants::$MYSQL_CONNECTION_USERNAME,
    DatabaseConstants::$MYSQL_PASSWORD
);

try {
    $conn = $cm->getConnection();

    $stmt = $conn->prepare("SELECT userID FROM users WHERE username = :username");
}


?>