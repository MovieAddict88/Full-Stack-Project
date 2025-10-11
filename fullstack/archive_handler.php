<?php
session_start();
include 'includes/functions.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit();
}

if (isset($_GET['id'])) {
    $doc_id = sanitize($_GET['id']);

    $sql = "UPDATE documents SET status = 'archived' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $doc_id);

    if ($stmt->execute()) {
        // Optionally, add a record to the archive table
        $archive_sql = "INSERT INTO archive (document_id, archived_by) VALUES (?, 'manual')";
        $archive_stmt = $conn->prepare($archive_sql);
        $archive_stmt->bind_param("i", $doc_id);
        $archive_stmt->execute();
        $archive_stmt->close();
    }

    $stmt->close();

    header("Location: documents.php");
    exit();
}
?>