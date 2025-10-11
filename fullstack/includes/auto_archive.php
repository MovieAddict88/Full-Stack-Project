<?php
include 'functions.php';

// Function to auto-archive documents older than 30 days
function autoArchiveDocuments() {
    global $conn;
    $sql = "SELECT id FROM documents WHERE created_at < NOW() - INTERVAL 30 DAY AND status = 'active'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $doc_id = $row['id'];
            $update_sql = "UPDATE documents SET status = 'archived' WHERE id = ?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("i", $doc_id);
            if ($stmt->execute()) {
                $archive_sql = "INSERT INTO archive (document_id, archived_by) VALUES (?, 'auto')";
                $archive_stmt = $conn->prepare($archive_sql);
                $archive_stmt->bind_param("i", $doc_id);
                $archive_stmt->execute();
                $archive_stmt->close();
            }
            $stmt->close();
        }
        echo "Successfully auto-archived " . $result->num_rows . " documents.";
    } else {
        echo "No documents to auto-archive.";
    }
}

// This function can be called by a cron job or a scheduled task
// autoArchiveDocuments();
?>