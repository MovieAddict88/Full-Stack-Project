<?php
session_start();
include '../includes/db.php';
include '../includes/functions.php';

// Check if the user is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Get total number of users
$total_users_sql = "SELECT COUNT(*) as total_users FROM users";
$total_users_result = $conn->query($total_users_sql);
$total_users = $total_users_result->fetch_assoc()['total_users'];

// Get total number of documents
$total_documents_sql = "SELECT COUNT(*) as total_documents FROM documents";
$total_documents_result = $conn->query($total_documents_sql);
$total_documents = $total_documents_result->fetch_assoc()['total_documents'];

// Get documents per user
$docs_per_user_sql = "SELECT u.username, COUNT(d.id) as doc_count FROM users u LEFT JOIN documents d ON u.id = d.uploaded_by GROUP BY u.id";
$docs_per_user_result = $conn->query($docs_per_user_sql);

include '../includes/header.php';
?>

<div class="container">
    <h2>Admin Dashboard</h2>
    <a href="/admin/users.php">Manage Users</a>
    <div class="dashboard-stats">
        <div class="stat">
            <h3>Total Users</h3>
            <p><?php echo $total_users; ?></p>
        </div>
        <div class="stat">
            <h3>Total Documents</h3>
            <p><?php echo $total_documents; ?></p>
        </div>
    </div>

    <h3>Documents per User</h3>
    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Number of Documents</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $docs_per_user_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['username']; ?></td>
                    <td><?php echo $row['doc_count']; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>