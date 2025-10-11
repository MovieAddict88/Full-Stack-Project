<?php
session_start();
include 'includes/db.php';
include 'includes/functions.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit();
}

// Get all active documents
$sql = "SELECT d.id, d.title, d.description, d.created_at, u.username FROM documents d JOIN users u ON d.uploaded_by = u.id WHERE d.status = 'active'";
$result = $conn->query($sql);

include 'includes/header.php';
?>

<div class="container">
    <h2>All Documents</h2>

    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Uploaded By</th>
                <th>Uploaded On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row["title"]; ?></td>
                        <td><?php echo $row["description"]; ?></td>
                        <td><?php echo $row["username"]; ?></td>
                        <td><?php echo $row["created_at"]; ?></td>
                        <td><a href='archive_handler.php?id=<?php echo $row["id"]; ?>'>Archive</a></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan='5'>No active documents found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>