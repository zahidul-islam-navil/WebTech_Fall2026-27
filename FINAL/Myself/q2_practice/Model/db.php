<?php
/*
    Q2 PRACTICE   /   Model/db.php

    The database model owns the queries. Controllers pass it values and use
    its return values to decide what to show. The model never redirects.
    If asked for just one method, write it inside class Database.

    TWO-MINUTE REVIEW  /  Write the query, then read its ? marks left to right.
    For createUser, hash the password before binding. Writing SQL only creates
    a string. prepare builds the statement, bind_param connects variables to
    the ? positions and execute runs the query.

    Method         SQL       Types    What comes back to the controller?
    userExist      SELECT    ss       true if either value is taken
    createUser     INSERT    sssss    true if the insert succeeds
    loginUser      SELECT    s        a user array on success, null on failure
    getUserById    SELECT    i        a profile array or null
    updateUser     UPDATE    sssi     number of rows changed
    deleteUser     DELETE    i        true if exactly one row was removed

    Each query follows    SQL -> prepare -> bind_param -> execute -> result -> close -> return.
    Choose the result     Count matches, fetch a row, or check the number of changes.
    Registration          Validate -> check duplicates -> hash and insert -> login page.
    Login                 Validate -> find row -> verify -> set session and cookie -> dashboard.
    Logout                Clear the session. Keep the account. Delete the row only on request.

    When a condition changes, check the caller, function parameters, SQL, bind types
    and bound values. A 2-argument method can still need only 1 placeholder. See loginUser.

    Follow one value through the program
    <input name="Phone"> -> $_POST["Phone"] -> $Phone -> createUser(..., $Phone, ...)
    -> $phone inside the method -> the SECOND ? -> users.phone

    Lab 3 supplied the connection, userExist, createuser, loginUser, controllers
    and two forms. The profile, edit, delete, logout and exercises are additions.
    The original database is section_t. This PHP 8 demo uses section_t_practice.
*/

// Strict MySQLi mode throws an exception on failure. Each controller catches it.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// 01  MODEL  /  db.php  ----------------------------------------------------
// A class describes an object. new Database() creates one and runs __construct.
// The four settings belong to MySQL. They are separate from a student's login.
// private keeps data inside the class. public lets the controller call a method.
class Database
{
    private $host   = "localhost";          // Where the MySQL server runs.
    private $user   = "root";               // MySQL account in the XAMPP lab.
    private $pass   = "";                   // Its local password. Empty in class.
    private $dbname = "section_t_practice"; // In the exam use "section_t" if given.
    private $conn;                          // One connection reused by our methods.

    /*
        LAB 3   /   How does a controller get a working connection?

        When RegistrationController writes $db = new Database(), PHP calls this
        constructor automatically. Give mysqli the host, MySQL account, password
        and database name, in that order. Save the open connection in $this->conn
        so userExist and createUser can use it in the same request. Set the character
        encoding before sending data. If connecting fails, the controller catches
        the error and skips the queries.
    */
    public function __construct()
    {
        // $this means this Database object. -> accesses its property or method.
        // Write $this->host, not $this->$host. The argument ORDER matters.
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);

        // Faculty's connection check for non-throwing MySQLi mode was
        // if ($this->conn->connect_error) { die("Database connection failed"); }
        // Here strict mode throws on failure. The controller catches it.
        $this->conn->set_charset("utf8mb4");  // Use Unicode for data in both directions.
    }

    /*
        LAB 3   /   Why are there two kinds of close()?

        After checking for a duplicate, close that statement. Keep the connection
        open because createUser might need it next. When PHP releases $db, the
        destructor closes that shared connection. You never call it after login
        to log someone out. The session has a separate lifetime.
    */
    public function __destruct()
    {
        // PHP calls this when the object is released, usually at request end.
        if ($this->conn) {
            $this->conn->close();             // Close the whole connection once.
        }
    }

    /*
       If asked to PASS the four values, replace the constructor above with
       this one. Keep $conn. The four settings can then be local parameters.

       public function __construct($host, $user, $pass, $dbname)
       {
           $this->conn = new mysqli($host, $user, $pass, $dbname);
           $this->conn->set_charset("utf8mb4");
       }

       Call it with $db = new Database("localhost", "root", "", "section_t");
       The destructor still takes no arguments. Use one constructor per class.
    */

    /*
        02   LAB 3   /   Can this person register?

        1. We need a yes or no. Write a SELECT for just the id. Use OR because
           either a taken username or a taken email must stop registration.
        2. Prepare it and bind the two strings in the order of the question marks.
           Only execute() runs the query with those values.
        3. Buffer the matches with store_result() so num_rows can count them.
           Even one match means the details are taken.
        4. Save that Boolean, close the statement and return it to the controller.
           true shows an error. false lets the controller call createUser().
    */
    public function userExist($username, $email)
    {
        // SELECT id is enough. We only care whether a row exists.
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);          // Send the SQL structure.
        $stmt->bind_param("ss", $username, $email);  // First ? gets username, second gets email.
        $stmt->execute();                            // Run with the bound values.
        $stmt->store_result();                       // Buffer the SELECT rows for counting.
        // Lab 3 wrote num_rows(). The property form below gives the same count.
        $exist = $stmt->num_rows > 0;                // 0 -> false. Any positive count -> true.
        $stmt->close();                              // Release just this statement.
        return $exist;                               // Give a Boolean back to the controller.
    }

    /*
       HOW TO CHANGE THE QUESTION  /  Keep the rest of userExist the same.
       Count SQL placeholders = type letters = bound variables, in SQL order.
       See https://www.php.net/manual/en/mysqli-stmt.bind-param.php
       s = string, i = integer, d = double, b = blob. A phone is a string
       because 017... starts with zero and +880... can begin with a plus.
       Bind variables, not quoted '?' text. SQL values stay separate from SQL code.

       A. Only the email matters. Change the call to $db->userExist($Email).
          public function userExist($email)
          $sql = "SELECT id FROM users WHERE email = ?";
          $stmt = $this->conn->prepare($sql);
          $stmt->bind_param("s", $email);
          This changes the check only. The demo table still requires unique
          usernames. If the task permits repeated usernames, log in by email.

       B. Any of three must be unique. Call $db->userExist($UserName, $Email, $Phone).
          public function userExist($username, $email, $phone)
          $sql = "SELECT id FROM users WHERE username = ? OR email = ? OR phone = ?";
          $stmt = $this->conn->prepare($sql);
          $stmt->bind_param("sss", $username, $email, $phone);
          Also make phone UNIQUE in that version of the table. Normalize formats
          first if 017... and +88017... must count as the same number.

       C. Both values must match ONE record. Keep "ss" and replace OR with AND.
          Existing row (rina1, rina@example.com), submitted (rina1, new@example.com)
          OR gives true. AND gives false. Use OR if either duplicate must block.
          If only the pair must be unique, use a composite UNIQUE(username, email)
          in that exercise instead of two independent UNIQUE constraints.

       D. Editing your own details? Exclude your id before reporting a conflict.
          public function userExist($username, $email, $id)
          $sql = "SELECT id FROM users WHERE (username = ? OR email = ?) AND id <> ?";
          $stmt = $this->conn->prepare($sql);
          $stmt->bind_param("ssi", $username, $email, $id);
          Call $db->userExist($UserName, $Email, $id). Parentheses apply the
          exclusion to BOTH alternatives. <> means "different from".
    */

    /*
        03   LAB 3   /   How do I create a user?

        RegistrationController has checked the five inputs and userExist returned
        false. My job now is to save exactly one new row.

        1. Hash the password first, just as your faculty did. The hash is the
           value that belongs in the fifth column.
        2. Write the INSERT. List name, phone, email, username and password.
           Give each column one ? and leave out id because MySQL generates it.
           At this point $sql is only a string. No row has been saved.
        3. Call prepare($sql) on the connection to make a statement. This lets
           MySQL process the SQL structure separately from the submitted values.
        4. Use bind_param("sssss", ...) to link five string variables to the five
           positions in order. Phone is a string so 01712345678 keeps its zero.
        5. Call execute() to insert the row. Save the success flag, close the
           statement and return the flag. There are no SELECT rows to fetch.
        6. Back in RegistrationController, success sends the browser to Login.php.
           If MySQL throws an error, the controller catches it instead.

        The faculty spelled this createuser. PHP method names ignore case.
    */
    public function createUser($name, $phone, $email, $username, $password)
    {
        // Store the hash. The raw password must never go into the row or cookie.
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        // MySQL generates id. The five columns and five values line up left to right.
        $sql = "INSERT INTO users (name, phone, email, username, password)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $phone, $email, $username, $hashpassword);
        $success = $stmt->execute();  // true on success. A strict SQL error throws.
        $stmt->close();
        return $success;              // The controller can now redirect to login.
    }

    /*
        LAB 3   /   Why does loginUser take two values but bind only one?

        1. The username tells us which row to look up. Write a SELECT that
           includes the saved password hash because PHP will need it shortly.
        2. Prepare the SELECT, bind one string for username and execute it.
        3. Here we need the contents of the row. Use get_result() and fetch_assoc()
           so we can read fields such as $user["password"]. Then close the statement.
        4. If the row exists, use password_verify with the typed password and the
           saved hash. A missing row or a wrong password gives the caller null.
        5. On success LoginController needs the verified identity. This practice
           version removes the hash before returning the row. The controller can
           now create the login session.
    */
    public function loginUser($UserName, $Password)
    {
        // Fetch by unique username. Only ONE ? even though the method has two inputs.
        $sql = "SELECT id, name, username, password FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();
        $result = $stmt->get_result();  // For reading columns. XAMPP includes mysqlnd.
        $user = $result->fetch_assoc(); // One row keyed by column name, or null if absent.
        $stmt->close();

        // && stops if there is no row. Compare typed password with the stored hash.
        // A new password_hash() uses a fresh salt, so comparing two hashes is wrong.
        if ($user && password_verify($Password, $user["password"])) {
            unset($user["password"]);   // Remove the hash from the array being returned.
            return $user;               // id, name, username
        }
        return null;                    // Unknown user OR wrong password.
    }

    /*
        04   PRACTICE ADDITION   /   Where do the edit boxes get their values?

        DashboardController passes the ID from the session. Select the public
        profile fields for that ID, prepare the statement, bind one integer and
        execute. Fetch one row and close the statement. Return the row to fill the
        form, or null if that account has disappeared.
    */
    public function getUserById($id)
    {
        $sql = "SELECT id, name, phone, email, username FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);     // Primary key is an integer.
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $user;                    // The edit form needs the current values.
    }

    /*
        PRACTICE ADDITION   /   How do I change only my profile?

        1. Start with the fields the user may edit. Put those in SET. Use the
           signed-in user's ID in WHERE to restrict the change to that account.
        2. Prepare the SQL. Read the ? positions from left to right. Three text
           fields followed by one integer give "sssi", even though $id is the
           first argument of this method.
        3. Execute and save affected_rows before closing. Return that count so
           the controller can distinguish a change from a query that changed nothing.

        If the question asks for phone only, use SET phone = ? WHERE id = ?
        and bind "si" with $phone, $id.
    */
    public function updateUser($id, $name, $phone, $email)
    {
        // SET says what changes. WHERE says whose row. Omitting WHERE targets all rows.
        $sql = "UPDATE users SET name = ?, phone = ?, email = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        // $id is FIRST in the function call but LAST in the SQL, hence "sssi".
        $stmt->bind_param("sssi", $name, $phone, $email, $id);
        $stmt->execute();
        $changed = $stmt->affected_rows; // Read this before closing the statement.
        $stmt->close();
        return $changed;                 // 1 changed. 0 means unchanged or no match.
    }

    /*
        PRACTICE ADDITION   /   How do I remove a single account?

        After the user confirms, the controller passes the user ID stored in
        $_SESSION["id"]. Write DELETE with WHERE id = ?, prepare it, bind
        that one integer and execute. Check affected_rows before closing. Return
        true only if one row disappeared. The controller then clears the session
        and the remembered name. Ordinary logout skips this method entirely.
    */
    public function deleteUser($id)
    {
        $sql = "DELETE FROM users WHERE id = ?";  // No * after DELETE.
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $deleted = $stmt->affected_rows === 1;    // Did a row actually disappear?
        $stmt->close();
        return $deleted;
    }
} // End of Database. Controller code goes OUTSIDE the class.

/*
    PRACTICE SETUP   /   Skip this when asked for the Lab 3 methods.

    The normal constructor needs a database that already exists. For the first
    run, connect to the server with just three settings, create the practice
    database if needed, select it, then create users. The UNIQUE rules protect
    both username and email. The password column has room for a hash.
    The setup statements are fixed SQL with no form values to bind.
*/
function setupPracticeDatabase()
{
    $server = new mysqli("localhost", "root", ""); // No fourth value until the DB exists.
    $server->query("CREATE DATABASE IF NOT EXISTS section_t_practice CHARACTER SET utf8mb4");
    $server->select_db("section_t_practice");
    $server->query("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        email VARCHAR(254) NOT NULL UNIQUE,
        username VARCHAR(20) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $server->close();
}
