<?php
session_start();
include 'includes/db.php';
include 'includes/functions.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit();
}

// Handle document upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['document'])) {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $user_id = $_SESSION['user_id'];

    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["document"]["name"]);
    $uploadOk = 1;

    // Check if file already exists
    if (file_exists($target_file)) {
        echo "Sorry, file already exists.";
        $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["document"]["size"] > 500000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        if (move_uploaded_file($_FILES["document"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO documents (title, description, file_path, uploaded_by) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $title, $description, $target_file, $user_id);

            if ($stmt->execute()) {
                echo "<div class='container'><p>The file ". htmlspecialchars( basename( $_FILES["document"]["name"])). " has been uploaded.</p></div>";
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
            $stmt->close();
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}

// Get user's documents
$user_id = $_SESSION['user_id'];
$sql = "SELECT id, title, description, created_at FROM documents WHERE uploaded_by = ? AND status = 'active'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

include 'includes/header.php';
?>

<div class="container">
    <h2>User Dashboard</h2>

    <h3>Upload New Document</h3>
    <form action="dashboard.php" method="post" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Document Title" required>
        <textarea name="description" placeholder="Description"></textarea>
        <input type="file" name="document" required>
        <button type="submit">Upload</button>
    </form>

    <h3>Your Documents</h3>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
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
                        <td><?php echo $row["created_at"]; ?></td>
                        <td><a href='archive_handler.php?id=<?php echo $row["id"]; ?>'>Archive</a></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan='4'>No active documents found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>