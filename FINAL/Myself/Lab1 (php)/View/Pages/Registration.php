

<!DOCTYPE html>
<html lang = "en-US">
    <head>
        <meta charset="UTF-8">
        <title> Registration Page </title>
        <link rel="stylesheet" href="../Design/Design.css">
         <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <h1> Registration Page </h1>
        <form method ="post" action="" target=""> 
        <div class="PersonalInfo">
            <label for="Name">Name</label>
            <input type="text" id="Name" name="Name">

            <label for="Phone">Phone</label>
            <input type="tel" id="Phone" name="Phone">

            <label for="Email">Email</label>
            <input type="email" id="Email" name="Email">

            <label for="DOB">DoB</label>
            <input type="date" id="DOB" name="DOB">

        </div>

        <div class="LoginInfo">
            <label for="Username">Username</label>
            <input type="text" id="Username" name="Username">

            <label for="Password">Password</label>
            <input type="password" id="Password" name="Password">
        </div>

    <input type="submit" id="submit" value="Register">
        </form>
    </body>
</html>