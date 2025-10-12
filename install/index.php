<?php
// If the installation is already complete, redirect to the home page
if (file_exists('install.lock')) {
    header('Location: ../');
    exit;
}

// If the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $db_host = $_POST['db_host'];
    $db_name = $_POST['db_name'];
    $db_user = $_POST['db_user'];
    $db_pass = $_POST['db_pass'];

    // Create the database connection file
    $db_connect_file = fopen('../includes/db_connect.php', 'w');
    $db_connect_content = "<?php\n";
    $db_connect_content .= "\$servername = \"$db_host\";\n";
    $db_connect_content .= "\$username = \"$db_user\";\n";
    $db_connect_content .= "\$password = \"$db_pass\";\n";
    $db_connect_content .= "\$dbname = \"$db_name\";\n";
    $db_connect_content .= "\n";
    $db_connect_content .= "// Create connection\n";
    $db_connect_content .= "\$conn = new mysqli(\$servername, \$username, \$password, \$dbname);\n";
    $db_connect_content .= "\n";
    $db_connect_content .= "// Check connection\n";
    $db_connect_content .= "if (\$conn->connect_error) {\n";
    $db_connect_content .= "  die(\"Connection failed: \" . \$conn->connect_error);\n";
    $db_connect_content .= "}\n";
    $db_connect_content .= "?>";
    fwrite($db_connect_file, $db_connect_content);
    fclose($db_connect_file);

    // Create a new database connection
    $conn = new mysqli($db_host, $db_user, $db_pass);

    // Create the database
    $sql = "CREATE DATABASE IF NOT EXISTS $db_name";
    $conn->query($sql);

    // Select the database
    $conn->select_db($db_name);

    // Import the database schema
    $sql = file_get_contents('database.sql');
    $conn->multi_query($sql);

    // Create the installation lock file
    $install_lock_file = fopen('install.lock', 'w');
    fwrite($install_lock_file, 'Installation complete');
    fclose($install_lock_file);

    // Redirect to the home page
    header('Location: ../');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental System - Installation</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <h1>Car Rental System - Installation</h1>
            <form action="index.php" method="post">
                <div class="form-group">
                    <label for="db_host">Database Host</label>
                    <input type="text" name="db_host" id="db_host" class="form-control" value="localhost" required>
                </div>
                <div class="form-group">
                    <label for="db_name">Database Name</label>
                    <input type="text" name="db_name" id="db_name" class="form-control" value="car_rental" required>
                </div>
                <div class="form-group">
                    <label for="db_user">Database User</label>
                    <input type="text" name="db_user" id="db_user" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="db_pass">Database Password</label>
                    <input type="password" name="db_pass" id="db_pass" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Install</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>