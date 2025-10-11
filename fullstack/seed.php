<?php
include 'includes/db.php';

// Create a dummy user if one doesn't exist
$sql = "INSERT IGNORE INTO users (id, username, password, email) VALUES (1, 'testuser', 'password', 'test@example.com')";
$conn->query($sql);

// Insert sample documents
$docs = [
    ['title' => 'First Document', 'description' => 'This is the first test document.', 'file_path' => 'uploads/doc1.txt', 'uploaded_by' => 1],
    ['title' => 'Second Document', 'description' => 'This is the second test document.', 'file_path' => 'uploads/doc2.txt', 'uploaded_by' => 1],
];

$sql = "INSERT INTO documents (title, description, file_path, uploaded_by) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

foreach ($docs as $doc) {
    $stmt->bind_param("sssi", $doc['title'], $doc['description'], $doc['file_path'], $doc['uploaded_by']);
    $stmt->execute();
}

echo "Database seeded successfully.";

$stmt->close();
$conn->close();
?>