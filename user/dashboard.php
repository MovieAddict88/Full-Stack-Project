<?php
// Start the session
session_start();

// Include the config file
require_once(dirname(__DIR__) . '/config.php');

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include the header file
require_once ROOT_PATH . '/includes/header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Welcome, <?php echo $_SESSION['user_name']; ?>!</h1>
            <p>This is your dashboard.</p>
            <?php if ($_SESSION['user_role'] === 'admin'): ?>
                <p>You are an administrator. You can access the <a href="../admin/index.php">admin panel</a>.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
// Include the footer file
require_once ROOT_PATH . '/includes/footer.php';
?>