<?php
include 'includes/db.php';

// Add an admin user
$username = 'admin';
$password = password_hash('password', PASSWORD_DEFAULT);
$email = 'admin@example.com';
$role = 'admin';

$sql = "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $username, $password, $email, $role);

if ($stmt->execute()) {
    echo "Admin user created successfully.";
} else {
    echo "Error creating admin user: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>