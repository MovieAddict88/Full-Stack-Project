<?php
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

require_once '../includes/db_config.php';

$car_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($car_id === 0) {
    header("location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $model = trim($_POST['model']);
    $year = trim($_POST['year']);
    $price_per_day = trim($_POST['price_per_day']);
    $available = isset($_POST['available']) ? 1 : 0;

    $image = $_POST['current_image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = basename($_FILES['image']['name']);
        $target_dir = "../images/";
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $image_name;
        }
    }

    try {
        $sql = "UPDATE cars SET name = ?, model = ?, year = ?, price_per_day = ?, available = ?, image = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $model, $year, $price_per_day, $available, $image, $car_id]);
        header("location: dashboard.php");
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    $stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
    $stmt->execute([$car_id]);
    $car = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$car) {
        header("location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Car</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container">
        <h1>Edit Car</h1>
        <div class="booking-form-container">
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>?id=<?php echo $car_id; ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($car['image']); ?>">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($car['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Model</label>
                    <input type="text" name="model" value="<?php echo htmlspecialchars($car['model']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Year</label>
                    <input type="number" name="year" value="<?php echo htmlspecialchars($car['year']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Price Per Day (₱)</label>
                    <input type="text" name="price_per_day" value="<?php echo htmlspecialchars($car['price_per_day']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Image</label>
                    <input type="file" name="image">
                    <?php if ($car['image']): ?>
                        <p>Current image: <?php echo htmlspecialchars($car['image']); ?></p>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="available" <?php echo $car['available'] ? 'checked' : ''; ?>>
                        Available
                    </label>
                </div>
                <button type="submit" class="btn">Update Car</button>
            </form>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>