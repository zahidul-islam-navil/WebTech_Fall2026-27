<?php
/*
    06   LAB 3 RULES   /   How does a field stop the form from being saved?

    RegistrationController passes each field to its validator. The validator
    returns an error message for bad input and "" for good input. The controller
    stores the result in the corresponding error variable. It only reaches
    new Database() when every error is empty.

    For example, "01" fails the phone pattern. $PhoneError gets a message,
    Registration.php prints it by the phone box and no INSERT runs. After a
    valid resubmission, the duplicate check can run.

    The faculty defined validators in the controllers. This shared file keeps
    the same main format rules and combines some empty and invalid messages.
    The email length check and extra bcrypt limits are practice safeguards.
*/

// This practice copy runs only on the local XAMPP computer.
if (!in_array($_SERVER["REMOTE_ADDR"] ?? "", ["127.0.0.1", "::1", "::ffff:127.0.0.1"], true)) {
    exit("Local XAMPP practice only.");
}

// The lab forms submit text fields. Reject unexpected arrays before calling trim().
foreach ($_POST as $value) {
    if (!is_string($value)) { exit("Expected text fields."); }
}

/*
    Check the first letter separately. With 2 to 49 more characters,
    the total length is 3 to 50. Allow letters, spaces and dots.
    An empty value also fails this pattern.
*/
function validateName($Name)
{
    if (!preg_match('/^[a-zA-Z][a-zA-Z .]{2,49}$/D', $Name)) {
        return "Name must start with a letter and use 3–50 letters, spaces or dots.";
    }
    return "";
}

/*
    Treat the phone as text. Match an optional country prefix and a complete
    local mobile number. The controller uses the original text for saving.
*/
function validatePhone($Phone)
{
    // Optional +88 or 88, then 01, one digit from 3 to 9, then eight digits.
    if (!preg_match('/^(?:\+88|88)?01[3-9]\d{8}$/D', $Phone)) {
        return "Enter a Bangladeshi phone number such as 01712345678.";
    }
    return "";
}

/*
    Check the column length and the email format. A valid address might still
    belong to someone else, so userExist checks the database later.
*/
function validateEmail($Email)
{
    if (strlen($Email) > 254 || !filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a valid email address.";
    }
    return "";
}

/*
    Use the same 4 to 20 character rule at registration and login. If the
    question allows an email for login too, see question 2 in Practice.php.
*/
function validateUserName($UserName)
{
    if (!preg_match('/^[a-zA-Z0-9_]{4,20}$/D', $UserName)) {
        return "Username needs 4–20 letters, digits or underscores.";
    }
    return "";
}

/*
    Check the length and required character groups here. Passing these tests
    only tells us the format is acceptable. createUser hashes a new password,
    while loginUser checks a typed password against the stored hash.
*/
function validatePassword($Password)
{
    // Each (?=...) checks one condition without consuming a character.
    // The upper limit and NUL check are extra safeguards for bcrypt on this XAMPP.
    if (strlen($Password) > 72 || str_contains($Password, "\0")) {
        return "Use up to 72 bytes with no NUL character.";
    }
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/D', $Password)) {
        return "Use 8+ characters with uppercase, lowercase, a number and a special character.";
    }
    return "";
}

// Translate common SQL failures into messages without printing database credentials.
// UNIQUE keys still stop duplicates if two users submit at the same time.
function databaseMessage(mysqli_sql_exception $e)
{
    return match ($e->getCode()) {
        1062 => "Username or email already exists.",
        1049, 1146 => "Open Registration and click Set up practice table first.",
        1045 => "Check the local MySQL username and password.",
        default => "Database request failed. Check XAMPP MySQL and the practice table."
    };
}
