<?php
/*
    Q2 PRACTICE   /   START HERE

    For revision, open Model/db.php first. The comments before each method
    explain what the caller needs, which steps to write and what comes back.

    FIRST PASS   /   Follow one registration
    1. Model/db.php    Read the four settings, __construct and __destruct.
       Then read userExist and createUser. Skip the variations on this pass.
    2. View/Pages/Registration.php    Find the five input names. Pressing
       Register sends their values back to this same page.
    3. Controller/RegistrationController.php    Follow the POST block after
       setup. Open Controller/Validation.php for the field checks. If all
       pass, the controller checks for duplicates, inserts and redirects.

    Test yourself. What happens if only the email is taken? userExist returns
    true, so the controller skips createUser and shows the conflict.

    SECOND PASS   /   Follow one login
    4. View/Pages/Login.php and Controller/LoginController.php    Find the
       loginUser call. Jump to Model/db.php to see how it returns a row or null.
    5. In LoginController.php, follow session_start(), the successful login
       branch and setcookie(). Then open DashboardController.php to see
       the session check at the top and logoutUser at the bottom.

    THIRD PASS   /   Apply the same pattern to a changed question
    6. Read View/Pages/Dashboard.php and Controller/DashboardController.php
       alongside getUserById, updateUser and deleteUser in Model/db.php.
    7. Try View/Pages/Practice.php. Write each answer before revealing it.

    WHAT CAME FROM LAB 3?
    The faculty's files cover the connection, duplicate check, registration,
    login, session flag and remember_user cookie. The two forms load controllers
    before HTML. Each controller loads the database class and calls its methods.

    Like Lab 3, registration saves the row and redirects to Login.php.
    LoginController.php starts the session and, after successful verification,
    sets the session values and handles the remember_user cookie. The practice
    dashboard resumes that session to read the user ID and support logout.

    Practice shares validators, uses strict MySQLi error handling, removes
    the hash from the returned row and redirects only after a successful login.
    The dashboard, profile changes, logout, setup and exercises are additions.

    To run it locally, start Apache and MySQL in XAMPP, then open
    http://localhost/WebTech_Fall2026-27/FINAL/Myself/q2_practice/
    Expand First visit on Registration.php and click Set up practice table.
    The demo uses section_t_practice. The faculty used section_t.
*/
// This shortcut lets you open the folder itself. Each page also works directly.
header("Location: View/Pages/Registration.php");
exit;
