<?php
/*
    09   PRACTICE ADDITION   /   One page, three different buttons

    Start by checking the session. If the visitor is signed out, send them
    to Login.php before reading or changing any account. Otherwise read the
    button's action and use the user ID from the session.

    Open the page    Load the row with getUserById and prefill the edit form.
    Save changes     Validate the edits, call updateUser and check its row count.
    Log out          Call logoutUser immediately. The database row stays intact.
    Delete account   Check confirmation, call deleteUser, then clear the session
                     and remembered name only after a successful deletion.

    Try saving the form twice without changing it the second time. A successful
    UPDATE can return zero changes. Here the controller reports that separately.
*/
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/Validation.php";

// This is a new request. Resume the login session before reading its values.
session_start();
$loggedIn = ($_SESSION["loged_in"] ?? false) === true && isset($_SESSION["id"]);

// Guard the whole page, including its POST actions, before querying any user.
if (!$loggedIn) {
    header("Location: Login.php");
    exit;
}

// Read which submit button was pressed. GET has no action and just loads the row.
$action = $_SERVER["REQUEST_METHOD"] === "POST" ? ($_POST["action"] ?? "") : "";
if ($action === "logout") {
    logoutUser(); // Defined below. Logout works even if MySQL is offline.
}

$id = $_SESSION["id"]; // Only the authenticated user's row. No ID from the form.
$Message = "";
$User = null;
try {
    $db = new Database();
    $User = $db->getUserById($id);  // READ returns the fields needed by the view.
    if (!$User) {
        logoutUser(true);          // This account has already been removed.
    }

    // Prefill the form from the database. Overwrite values on POST to preserve edits.
    $Name = $User["name"];
    $Phone = $User["phone"];
    $Email = $User["email"];

    if ($action === "update") {
        $Name = trim($_POST["Name"] ?? "");
        $Phone = trim($_POST["Phone"] ?? "");
        $Email = trim($_POST["Email"] ?? "");

        // ?: picks the first nonempty error. If all are empty we can save.
        $Message = validateName($Name) ?: validatePhone($Phone) ?: validateEmail($Email);
        if ($Message === "") {
            $changed = $db->updateUser($id, $Name, $Phone, $Email);
            $Message = $changed === 1 ? "Profile updated." : "No row changed.";
        }
    }

    if ($action === "delete") {
        if (!isset($_POST["confirm"])) {
            $Message = "Confirm deletion first.";
        } elseif ($db->deleteUser($id)) {
            logoutUser(true); // End the session and expire the remembered username.
        } else {
            $Message = "No account was deleted.";
        }
    }
} catch (mysqli_sql_exception $e) {
    $Message = databaseMessage($e); // Includes duplicate email when editing.
}

/*
    PRACTICE ADDITION   /   How do I end a session?

    The session is already open. First keep its cookie path, then clear the
    session variables. Expire the session ID cookie in the browser and destroy
    the saved session data on the server. These steps do different jobs.

    logoutUser() leaves the remembered username available for the next login.
    logoutUser(true) also removes that second cookie after account deletion.
    Both redirect to Login.php and stop. Neither issues a DELETE query.
*/
// See https://www.php.net/manual/en/function.session-destroy.php
function logoutUser($forgetName = false)
{
    $path = session_get_cookie_params()["path"];       // Same path used at creation.
    session_unset();                                  // Clear ALL session variables now.
    setcookie(session_name(), "", time() - 3600, $path); // Expire the browser's session ID.
    session_destroy();                                // Remove this session's stored data.
    if ($forgetName) {
        setcookie("remember_user", "", time() - 86400, "/");
    }
    header("Location: Login.php");
    exit;
}
