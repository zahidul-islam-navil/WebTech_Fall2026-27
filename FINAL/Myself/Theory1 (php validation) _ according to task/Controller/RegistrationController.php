<?php
$Name = $Password = $UserName = $Phone = $Email = $DOB = "";
$NameError = $PasswordError = $UserNameError = $PhoneError = $EmailError = $DOBError = "";

function validateName($Name) {
    $pattern = "/^[a-zA-Z][a-zA-Z .]{2,49}$/";
    if ($Name == "") {
        return "Enter your name";
    }
    if (!preg_match($pattern, $Name)) {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
    }
    return "";
}

function validatePhone($Phone) {
    $pattern = "/^(?:\+88|88)?01[3-9]\d{8}$/";
    if ($Phone == "") {
        return "Enter your phone number";
    }
    if (!preg_match($pattern, $Phone)) {
        return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    }
    return "";
}

function validateEmail($Email) {
    $pattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
    if ($Email == "") {
        return "Enter your Email";
    }
    if (!preg_match($pattern, $Email)) {
        return "Enter a valid email address (e.g. name@example.com)";
    }
    return "";
}

// function validateEmail($Email) {
//     if ($Email == "") {
//         return "Enter your Email";
//     }
//     if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
//         return "Enter a valid email address (e.g. name@example.com)";
//     }
//     return "";
// }

function validateDOB($DOB) {
    $pattern = "/^\d{4}-\d{2}-\d{2}$/";
    if ($DOB == "") {
        return "Enter your date of birth";
    }
    return "";
}

function validateUserName($UserName) {
    $pattern = "/^[a-zA-Z][a-zA-Z0-9_]{3,19}$/";
    if ($UserName == "") {
        return "Enter your username";
    }
    if (!preg_match($pattern, $UserName)) {
        return "Username must be 4-20 characters, start with a letter, and use only letters, numbers, or underscores";
    }
    return "";
}

function validatePassword($Password) {
    $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_])\S{8,}$/";
    if ($Password == "") {
        return "Enter your password";
    }
    if (!preg_match($pattern, $Password)) {
        return "Password must be at least 8 characters with uppercase, lowercase, a number, and a special character (no spaces)";
    }
    return "";
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Name = trim($_POST["Name"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $DOB = $_POST["DOB"] ?? "";
    $Email = trim($_POST["Email"] ?? "");
    $UserName = trim($_POST["Username"] ?? "");
    $Password = $_POST["Password"] ?? "";

    $NameError = validateName($Name);
    $PhoneError = validatePhone($Phone);
    $DOBError = validateDOB($DOB);
    $EmailError = validateEmail($Email);
    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);

    if (
        $NameError == "" &&
        $PhoneError == "" &&
        $DOBError == "" &&
        $EmailError == "" &&
        $UserNameError == "" &&
        $PasswordError == ""
    ) {
        header("Location: Login.php");
        exit();
    }
}
?>