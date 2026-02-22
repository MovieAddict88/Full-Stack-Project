<?php
session_start();

// Check if already installed
if (file_exists('includes/config.php')) {
    require_once 'includes/config.php';
    try {
        if (isset($pdo)) {
            $stmt = $pdo->query("SELECT 1 FROM users LIMIT 1");
            if ($stmt) {
                die("BayanBites is already installed. For security, please delete install.php and database.sql.");
            }
        }
    } catch (Exception $e) {
        // Not fully installed or config is broken, proceed
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['install'])) {
    $host = $_POST['host'];
    $db_user = $_POST['db_user'];
    $db_pass = $_POST['db_pass'];
    $db_name = $_POST['db_name'];

    try {
        // Connect to MySQL
        $pdo = new PDO("mysql:host=$host", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Try to create database (might fail on shared hosting)
        try {
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        } catch (PDOException $e) {
            // Ignore error if database already exists or creation not allowed
        }

        $pdo->exec("USE `$db_name` ");

        // Read and execute SQL file
        $sql = file_get_contents('database.sql');
        $pdo->exec($sql);

        // Write config file
        $config_content = "<?php
define('DB_HOST', '$host');
define('DB_USER', '$db_user');
define('DB_PASS', '$db_pass');
define('DB_NAME', '$db_name');

try {
    \$pdo = new PDO(\"mysql:host=\" . DB_HOST . \";dbname=\" . DB_NAME, DB_USER, DB_PASS);
    \$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException \$e) {
    die(\"Connection failed: \" . \$e->getMessage());
}
";
        file_put_contents('includes/config.php', $config_content);

        $_SESSION['success'] = "Installation successful! Please delete install.php and database.sql for security.";
        header("Location: install.php");
        exit;

    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BayanBites Installation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">BayanBites Installation</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success">
                                <?php
                                echo $_SESSION['success'];
                                unset($_SESSION['success']);
                                ?>
                                <br><a href="index.php" class="btn btn-primary mt-3">Go to Homepage</a>
                            </div>
                        <?php else: ?>
                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Database Host</label>
                                    <input type="text" name="host" class="form-control" value="localhost" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Database Username</label>
                                    <input type="text" name="db_user" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Database Password</label>
                                    <input type="password" name="db_pass" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Database Name</label>
                                    <input type="text" name="db_name" class="form-control" value="bayan_bites" required>
                                </div>
                                <button type="submit" name="install" class="btn btn-primary w-100">Install Now</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
