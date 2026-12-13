<?php
/*
    PRACTICE ADDITION   /   Trace a change to the phone number

    The controller checks the session and loads the current user's details.
    This page displays them in a form. Change Phone and press Save changes.
    The browser posts the new value and action=update. The controller validates
    the edits and calls updateUser using the ID from the session.

    The other two forms send action=logout or action=delete. Keeping them
    separate lets you log out without saving any unfinished profile changes.
*/
// __DIR__ is View/Pages. The two .. steps take us back to q2_practice.
// Run the controller first so it can redirect before HTML is printed.
include __DIR__ . "/../../Controller/DashboardController.php";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your profile · Q2 practice</title>
    <link rel="stylesheet" href="../Design/Design.css">
</head>
<body>
<main>
    <small>WEB TECHNOLOGIES &nbsp; / &nbsp; Q2 PRACTICE</small>
    <h1>Your profile</h1>
    <nav><a href="Practice.php">Practice questions</a></nav>

    <?php if ($Message !== ""): ?>
        <p role="status"><?= htmlspecialchars($Message) ?></p>
    <?php endif; ?>

    <section>
        <p>Signed in as <strong><?= htmlspecialchars($_SESSION["username"]) ?></strong></p>
        <!-- If reading the database failed, still allow logout. -->
        <?php if ($User): ?>
        <!-- Each button sends a different value under the same POST key, action.
             The controller takes the account ID from the session, never from a form. -->
        <form method="post">
            <label>Name
                <input type="text" name="Name" value="<?= htmlspecialchars($Name) ?>" required>
            </label>
            <label>Phone
                <input type="tel" name="Phone" value="<?= htmlspecialchars($Phone) ?>" required>
            </label>
            <label>Email
                <input type="email" name="Email" value="<?= htmlspecialchars($Email) ?>" required>
            </label>
            <button type="submit" name="action" value="update">Save changes</button>
        </form>
        <?php endif; ?>

        <!-- Separate forms let us log out without submitting unfinished edits. -->
        <form method="post">
            <p><button type="submit" name="action" value="logout">Log out</button></p>
        </form>
        <?php if ($User): ?>
        <details>
            <summary>Delete this practice account</summary>
            <form method="post">
                <label><input type="checkbox" name="confirm" required> Permanently remove my row</label>
                <button class="danger" type="submit" name="action" value="delete">Delete account</button>
            </form>
        </details>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
