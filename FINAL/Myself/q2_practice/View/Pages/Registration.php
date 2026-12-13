<?php
/*
    LAB 3   /   Follow one field through two requests

    Open the page. PHP runs the controller first, so the form has initial
    values. Type 01712345678 and press Register. The browser sends the input
    named Phone back to Registration.php using POST.

    The controller reads $_POST["Phone"] into $Phone and validates it. If every
    field passes and the username and email are free, $Phone becomes the second
    argument to createUser, then the second ? in the INSERT for users.phone.

    If something fails, the controller gives this view a message to print.
    If the insert succeeds, the redirect takes you to Login.php instead.
*/
// __DIR__ is View/Pages. The two .. steps take us back to q2_practice.
// Run the controller first so it can redirect before HTML is printed.
include __DIR__ . "/../../Controller/RegistrationController.php";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register · Q2 practice</title>
    <link rel="stylesheet" href="../Design/Design.css">
</head>
<body>
<main>
    <small>WEB TECHNOLOGIES &nbsp; / &nbsp; Q2 PRACTICE</small>
    <h1>Register</h1>
    <nav><a href="Login.php">Log in</a> <a href="Practice.php">Practice questions</a></nav>

    <?php if ($Message !== ""): ?>
        <p role="status"><?= htmlspecialchars($Message) ?></p>
    <?php endif; ?>

    <!-- Optional setup sends its own POST with setup=1, separate from registration. -->
    <details>
        <summary>First visit? Prepare the practice database</summary>
        <p>Start MySQL in XAMPP. This creates section_t_practice.users if missing.</p>
        <form method="post">
            <button type="submit" name="setup" value="1">Set up practice table</button>
        </form>
    </details>

    <section>
        <p>Try Rina Akter, 01712345678, rina@example.com, rina1 and Study@123.</p>
        <!-- No action URL means POST to Registration.php. Each name becomes a POST key.
             The controller validates the five submitted fields.
             Short echo tags print values. htmlspecialchars escapes quotes and HTML characters.
             Repopulate the four public fields after an error. Always leave the password blank. -->
        <form method="post">
            <label>Name
                <input type="text" name="Name" value="<?= htmlspecialchars($Name) ?>" required>
            </label>
            <span class="error"><?= htmlspecialchars($NameError) ?></span>
            <label>Phone
                <input type="tel" name="Phone" value="<?= htmlspecialchars($Phone) ?>" required>
            </label>
            <span class="error"><?= htmlspecialchars($PhoneError) ?></span>
            <label>Email
                <input type="email" name="Email" value="<?= htmlspecialchars($Email) ?>" required>
            </label>
            <span class="error"><?= htmlspecialchars($EmailError) ?></span>
            <label>Username
                <input type="text" name="username" value="<?= htmlspecialchars($UserName) ?>" autocomplete="username" required>
            </label>
            <span class="error"><?= htmlspecialchars($UserNameError) ?></span>
            <label>Password
                <input type="password" name="password" autocomplete="new-password" required>
            </label>
            <span class="error"><?= htmlspecialchars($PasswordError) ?></span>
            <button type="submit">Register</button>
        </form>
    </section>
</main>
</body>
</html>
