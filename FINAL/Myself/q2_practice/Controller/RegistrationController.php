<?php
/*
    07   LAB 3   /   What happens when I press Register?

    Opening Registration.php runs this controller once to prepare a blank
    form. Pressing Register sends a new POST request to the same page, so
    this controller runs again. Follow that second request below.

    1. Read the five inputs by their HTML names. Validate them before connecting.
       If a field fails, return control to the view so it can print the error.
    2. When all five pass, new Database() opens the connection. Call userExist
       first. If it returns true, stop the registration and display the conflict.
    3. If it returns false, the elseif calls createUser on that same object.
       The model hashes the password and runs the INSERT. This controller only
       needs to know whether the insert worked.
    4. On success, redirect to Login.php and exit. Without a redirect, PHP
       continues in Registration.php and prints the form with the message.

    Try submitting rina1 twice with two different emails. On the second attempt,
    the username alone makes userExist true. PHP skips the entire elseif.

    Practice extras include shared validation and a setup button.
    If asked just for registration, focus on the POST block below the setup code.
*/
// __DIR__ means the folder of THIS file. .. goes up from Controller to q2_practice.
// require_once loads each dependency once and stops if a required file is missing.
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/Validation.php";

// Like Lab 3, registration only creates the account. Login happens on Login.php.
// GET displays a blank form. Initial values prevent undefined variable warnings.
$Name = $Phone = $Email = $UserName = $Message = "";
$NameError = $PhoneError = $EmailError = $UserNameError = $PasswordError = "";

// Optional XAMPP setup button. Skip this block in an exam registration answer.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["setup"])) {
    try {
        setupPracticeDatabase();
        $Message = "Practice table ready. You can register now.";
    } catch (mysqli_sql_exception $e) {
        $Message = databaseMessage($e);
    }
    return; // End this included controller and let Registration.php display the result.
}

// The browser sends the form values to this same page on POST.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Match the HTML name EXACTLY. $_POST["Name"] is different from $_POST["name"].
    // ?? supplies a fallback for a missing field. trim removes surrounding spaces.
    $Name     = trim($_POST["Name"] ?? "");
    $Phone    = trim($_POST["Phone"] ?? "");
    $Email    = trim($_POST["Email"] ?? "");
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";     // Keep password spaces exactly as typed.

    $NameError = validateName($Name);
    $PhoneError = validatePhone($Phone);
    $EmailError = validateEmail($Email);
    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);

    // Every error must be empty. One failed check blocks the database operation.
    if ($NameError === "" && $PhoneError === "" && $EmailError === "" &&
        $UserNameError === "" && $PasswordError === "") {
        try {
            $db = new Database(); // Runs __construct and connects to MySQL.
            if ($db->userExist($UserName, $Email)) {
                $Message = "Username or email already exists.";
            } elseif ($db->createUser($Name, $Phone, $Email, $UserName, $Password)) {
                // The browser requested Registration.php. Login.php is beside it.
                header("Location: Login.php");
                exit; // A header alone does not stop the current PHP script.
            } else {
                $Message = "Registration failed.";
            }
        } catch (mysqli_sql_exception $e) {
            $Message = databaseMessage($e);
        }
    }
}
