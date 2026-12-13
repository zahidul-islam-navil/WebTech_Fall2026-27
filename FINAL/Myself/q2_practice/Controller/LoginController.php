<?php
/*
    08   LAB 3   /   How does a correct password lead to the dashboard?

    1. Login.php loads this controller. Start or resume the session
       before any HTML. On the first visit, a remember_user cookie can fill the box.
    2. When the user submits, read the new input and the checkbox. Validate
       both fields. A password can pass the format rules and still be wrong.
    3. Call loginUser. The model finds the account and verifies the password.
       If it returns null, stay on Login.php and show the error.
    4. A verified row lets us renew the session ID and store the login flag,
       username and, for the practice dashboard, the user's database ID.
    5. If Remember is checked, save the username for one day. Otherwise expire
       the previous cookie. Now redirect and exit. Dashboard.php will resume
       the session on a new request.

    Lab 3 placed the redirect after both outcomes. I moved it inside the
    successful branch so an incorrect password leaves the error visible.
*/
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/Validation.php";

// Start or resume a session before HTML. This alone does not sign anyone in.
session_start();

$UserName = $Message = $UserNameError = $PasswordError = "";
$Remember = false;

// On GET, show the last remembered name. This cookie is never proof of login.
if (isset($_COOKIE["remember_user"]) && is_string($_COOKIE["remember_user"])) {
    $UserName = $_COOKIE["remember_user"];
    $Remember = true; // Login.php renders the checkbox as checked.
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // POST overrides the old cookie. Leave the typed password exactly as submitted.
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]); // Unchecked boxes are normally absent.

    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);

    if ($UserNameError === "" && $PasswordError === "") {
        try {
            $db = new Database();
            $User = $db->loginUser($UserName, $Password); // Verified row or null.

            if ($User) {
                /*
                    Only now do we know who the user is. Renew the session ID,
                    then save the verified identity on the server. Dashboard.php
                    receives a new request. Its controller calls session_start()
                    to recover these values using the browser's session ID.

                    The session ID identifies this session. $_SESSION["id"]
                    identifies the row in users. The optional remember_user
                    cookie only fills the login form.
                */
                if (!session_regenerate_id(true)) {
                    exit("Could not renew the session.");
                }
                $_SESSION["loged_in"] = true;            // Same spelling as the lab.
                $_SESSION["id"] = (int) $User["id"];     // Verified ID for update and delete.
                $_SESSION["username"] = $User["username"];

                /*
                    The browser already sent this request's cookies. setcookie()
                    sends instructions back to the browser, so the new value appears
                    in $_COOKIE on a later request. Use the same path for deletion.
                    The lab uses "/" so the cookie is available across pages.
                */
                // Name, value, expiry and path. 86400 seconds equals one day.
                if ($Remember) {
                    setcookie("remember_user", $UserName, time() + 86400, "/");
                } else {
                    setcookie("remember_user", "", time() - 86400, "/");
                }

                // Keep the redirect inside the success branch. Otherwise a wrong
                // password would send the browser to Dashboard.php as well.
                header("Location: Dashboard.php");
                exit;
            } else {
                $Message = "Invalid username or password.";
            }
        } catch (mysqli_sql_exception $e) {
            $Message = databaseMessage($e);
        }
    }
}
