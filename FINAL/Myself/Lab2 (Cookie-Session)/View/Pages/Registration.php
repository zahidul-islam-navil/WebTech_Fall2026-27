<?php
include "../../Controller/RegistrationController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <title>Registration Page</title>
        <link rel="stylesheet" href="../Design/Design.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <h1>Registration Page</h1>
        <form method="post" action="">
            <div class="PersonalInfo">
                <label for="Name">Name</label>
                <input type="text" id="Name" name="Name" placeholder="e.g. Navil" value="<?php echo htmlspecialchars($Name); ?>">
                <span class="error"><?php echo $NameError; ?></span>

                <label for="Phone">Phone</label>
                <input type="tel" id="Phone" name="Phone" placeholder="e.g. 01234567890 or +8801234567890" value="<?php echo htmlspecialchars($Phone); ?>">
                <span class="error"><?php echo $PhoneError; ?></span>

                <label for="Email">Email</label>
                <input type="email" id="Email" name="Email" placeholder="e.g. larry@ems.com" value="<?php echo htmlspecialchars($Email); ?>">
                <span class="error"><?php echo $EmailError; ?></span>

                <label for="DOB">DoB</label>
                <input type="date" id="DOB" name="DOB" value="<?php echo htmlspecialchars($DOB); ?>">
                <span class="error"><?php echo $DOBError; ?></span>
            </div>

            <div class="LoginInfo">
                <label for="Username">Username</label>
                <input type="text" id="Username" name="Username" placeholder="e.g. Larry123" value="<?php echo htmlspecialchars($UserName); ?>">
                <span class="error"><?php echo $UserNameError; ?></span>

                <label for="Password">Password</label>
                <input type="password" id="Password" name="Password" placeholder="8+ chars: A-Z, a-z, 0-9, symbol. e.g. AgdumBagdum@123">
                <span class="error"><?php echo $PasswordError; ?></span>
            </div>

            <input type="submit" id="submit" value="Register">
        </form>
    </body>
</html>