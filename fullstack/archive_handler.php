<?php
include 'includes/functions.php';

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