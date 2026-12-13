<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Practice questions · Q2 practice</title>
    <link rel="stylesheet" href="../Design/Design.css">
</head>
<body>
<main>
    <small>WEB TECHNOLOGIES &nbsp; / &nbsp; Q2 PRACTICE</small>
    <h1>Practice questions</h1>
    <nav><a href="Registration.php">Register</a> <a href="Login.php">Log in</a> <a href="Dashboard.php">Dashboard</a></nav>

<!-- The examples below are plain text for study. PHP runs the actual methods in Model/db.php. -->
<section id="practice">
<h2>Write it from memory</h2>
<p>Cover the answer, write the function on paper, then open the question to check.</p>
<details>
    <summary>1. Check username, email or phone. What changes in the method and the call?</summary>
    <pre>public function userExist($username, $email, $phone)
{
    $sql = "SELECT id FROM users WHERE username = ? OR email = ? OR phone = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $phone);
    $stmt->execute();
    $stmt->store_result();
    $exists = $stmt->num_rows > 0;
    $stmt->close();
    return $exists;
}

$taken = $db->userExist($UserName, $Email, $Phone);</pre>
    <p>Only email? Remove the other two parameters, conditions and arguments.
    Use one <code>s</code>. Section 02 in Model/db.php also shows how to exclude your own ID.</p>
</details>
<details>
    <summary>2. Allow a username or an email in the same login box.</summary>
    <pre>$sql = "SELECT id, name, username, password FROM users
        WHERE username = ? OR email = ?";
$stmt = $this->conn->prepare($sql);
$stmt->bind_param("ss", $UserName, $UserName);</pre>
    <p>The same typed value fills both positions. Keep the fetch and password_verify
    steps. The controller must accept an email too. Replace its username-only
    validation with the following before checking the password.</p>
    <pre>$validLogin = validateUserName($UserName) === "" || validateEmail($UserName) === "";</pre>
    <p>Replace the username error assignment in LoginController.php. Keep its password check.</p>
    <pre>$UserNameError = $validLogin ? "" : "Enter a username or email.";</pre>
    <p>Proceed only if $validLogin is true and the password passes validation.
    Store the returned username in the session, even when the input was an email.</p>
</details>
<details>
    <summary>3. Write updateUser to change only the phone by id. What does zero mean?</summary>
    <pre>public function updateUser($id, $phone)
{
    $sql = "UPDATE users SET phone = ? WHERE id = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("si", $phone, $id);
    $stmt->execute();
    $changed = $stmt->affected_rows;
    $stmt->close();
    return $changed;
}

$changed = $db->updateUser($_SESSION["id"], $Phone);</pre>
    <p>Zero can mean that the phone was already the same or no ID matched.
    To change a password, use the following lines in that pattern and bind the hash.</p>
    <pre>$hash = password_hash($newPassword, PASSWORD_DEFAULT);
$sql = "UPDATE users SET password = ? WHERE id = ?";
$stmt = $this->conn->prepare($sql);
$stmt->bind_param("si", $hash, $id);</pre>
</details>
<details>
    <summary>4. Which result do I use after execute()?</summary>
    <p><strong>Any match?</strong> Use store_result() and num_rows &gt; 0.</p>
    <p><strong>Need column values?</strong> Use get_result() and fetch_assoc().
    These are alternative ways to process a SELECT. Choose one.</p>
    <p><strong>Did the statement run?</strong> Check execute() with error handling.
    <strong>Did it change a row?</strong> Check affected_rows before close().</p>
</details>
<details>
    <summary>5. Count visits, reset just the counter, then explain full logout.</summary>
    <pre>session_start();  // Once at the start of the page
$_SESSION["visits"] = ($_SESSION["visits"] ?? 0) + 1;
echo $_SESSION["visits"];  // 1 on first request, 2 on second</pre>
    <p>For a reset action, run <code>unset($_SESSION["visits"]);</code> instead
    of incrementing. The user stays logged in. <code>session_unset()</code> clears
    every session variable. <code>session_destroy()</code> removes the stored session
    data. See logoutUser in Controller/DashboardController.php for deleting the session ID cookie too.</p>
</details>
<details>
    <summary>6. Remember the username for seven days across pages. How do I remove it?</summary>
    <pre>// Set on successful login, before output
setcookie("remember_user", $UserName, time() + 7 * 86400, "/");

// Read on a later request
$UserName = $_COOKIE["remember_user"] ?? "";

// Delete when the user asks to forget it
setcookie("remember_user", "", time() - 3600, "/");</pre>
    <p>These are three separate moments. The faculty used "/" across pages.
    Use the same name, path and domain when removing it. A session ID identifies
    the session. A remembered username only saves typing.</p>
</details>
<details>
    <summary>7. Predict the result of a failed login and an ordinary logout.</summary>
    <p>Register, then enter Wrong@123. It passes the format rule but fails
    password verification. You stay on login. Try the correct password with
    Remember checked. Log out, then try to open <a href="Dashboard.php">the dashboard</a>.
    The login form may show your username. Access still requires a valid session.</p>
</details>
</section>
</main>
</body>
</html>
