<?php
session_start();
include 'includes/db.php';
include 'includes/functions.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit();
}
include 'includes/header.php';
?>

<div class="container">
    <h2>Archived Documents</h2>

    <!-- Archived Document List -->
    <div class="document-list">
        <h3>Archived Documents</h3>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Archived On</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT d.title, d.description, a.archived_date FROM documents d JOIN archive a ON d.id = a.document_id WHERE d.status = 'archived'";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["title"] . "</td>";
                        echo "<td>" . $row["description"] . "</td>";
                        echo "<td>" . $row["archived_date"] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No archived documents found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>