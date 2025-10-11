<?php
include 'includes/header.php';
include 'includes/functions.php';

// Handle document upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['document'])) {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);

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

    // Allow certain file formats
    // In a real app, you'd check the file extension more robustly

    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        if (move_uploaded_file($_FILES["document"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO documents (title, description, file_path, uploaded_by) VALUES (?, ?, ?, 1)"; // Assuming user 1 for now
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $title, $description, $target_file);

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
?>

<div class="container">
    <h2>Documents</h2>

    <!-- Upload Form -->
    <form action="documents.php" method="post" enctype="multipart/form-data">
        <h3>Upload New Document</h3>
        <input type="text" name="title" placeholder="Document Title" required>
        <textarea name="description" placeholder="Description"></textarea>
        <input type="file" name="document" required>
        <button type="submit">Upload</button>
    </form>

    <!-- Document List -->
    <div class="document-list">
        <h3>List of All Documents</h3>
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
                <!-- PHP code to fetch documents will go here -->
                <?php
                $sql = "SELECT id, title, description, created_at FROM documents WHERE status = 'active'";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["title"] . "</td>";
                        echo "<td>" . $row["description"] . "</td>";
                        echo "<td>" . $row["created_at"] . "</td>";
                        echo "<td><a href='archive_handler.php?id=" . $row["id"] . "'>Archive</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No active documents found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>