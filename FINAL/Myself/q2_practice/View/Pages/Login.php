<?php
/*
    LAB 3   /   Follow the Remember checkbox

    On a visit after logout, the controller may read a remembered name and set
    $Remember to true. The view fills the username box and ticks the checkbox.
    The password box stays blank. The user must still enter a password.

    When the form is submitted, an unchecked box sends no remember key. The
    controller uses isset to detect that. After a successful login it sets or
    expires the cookie and redirects. A failed login leaves this form visible.
*/
// __DIR__ is View/Pages. The two .. steps take us back to q2_practice.
// Run the controller first so it can redirect before HTML is printed.
include __DIR__ . "/../../Controller/LoginController.php";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in · Q2 practice</title>
    <link rel="stylesheet" href="../Design/Design.css">
</head>
<body>
<main>
    <small>WEB TECHNOLOGIES &nbsp; / &nbsp; Q2 PRACTICE</small>
    <h1>Log in</h1>
    <nav><a href="Registration.php">Register</a> <a href="Practice.php">Practice questions</a></nav>

    <?php if ($Message !== ""): ?>
        <p role="status"><?= htmlspecialchars($Message) ?></p>
    <?php endif; ?>

    <section>
        <!-- On GET the username may come from the cookie. On POST it comes from the form.
             Escape it before putting it into HTML. Never echo a password back to the page. -->
        <form method="post">
            <label>Username
                <input type="text" name="username" value="<?= htmlspecialchars($UserName) ?>" autocomplete="username" required>
            </label>
            <span class="error"><?= htmlspecialchars($UserNameError) ?></span>
            <label>Password
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
            <span class="error"><?= htmlspecialchars($PasswordError) ?></span>
            <!-- A ternary chooses "checked" if $Remember is true and "" otherwise. -->
            <label>
                <input type="checkbox" name="remember" <?= $Remember ? "checked" : "" ?>>
                Remember my username for one day
            </label>
            <button type="submit">Log in</button>
        </form>
    </section>
</main>
</body>
</html>
