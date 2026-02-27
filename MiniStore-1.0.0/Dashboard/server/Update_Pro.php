<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .form-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .action-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .update-btn {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
        }
        .update-btn:hover {
            background: linear-gradient(135deg, #45a049, #3d8b40);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .cancel-btn {
            background: linear-gradient(135deg, #f44336, #d32f2f);
            color: white;
        }
        .cancel-btn:hover {
            background: linear-gradient(135deg, #d32f2f, #b71c1c);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <?php
include 'connection.php';
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo '<div class="alert alert-danger">Invalid product ID.</div>';
    exit;
}

$id = (int)$_GET['id'];

// Fetch product details
$sql = "SELECT id, name, price, label, img, created FROM tbl_products WHERE id = ? AND sta = 1";
$stmt = mysqli_prepare($conn, $sql);
if ($stmt === false) {
    die("Prepare failed: " . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    echo '<div class="alert alert-danger">Product not found.</div>';
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    exit;
}

$product = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $label = trim($_POST['label']);
    $created = trim($_POST['created']);
    $img = $product['img']; // Keep existing image if no new upload

    // Debug output for submitted label
    echo '<div class="alert alert-info">Debug: Submitted Label = ' . htmlspecialchars($label) . ', DB Label = ' . htmlspecialchars($product['label']) . '</div>';

    // Validate inputs
    $errors = [];
    if (empty($name)) {
        $errors[] = "Product name is required.";
    }
    if (!is_numeric($price) || $price < 0) {
        $errors[] = "Price must be a valid number.";
    }
    $allowed_labels = ["phone", "watch"];
    if (empty($label) || !in_array($label, $allowed_labels)) {
        $errors[] = "Label must be either 'phone' or 'watch'.";
    }
    if (empty($created)) {
        $errors[] = "Created date is required.";
    }

    // Handle image upload
    if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../../images/';
        $file_name = basename($_FILES['img']['name']);
        $file_path = $upload_dir . $file_name;

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $file_type = mime_content_type($_FILES['img']['tmp_name']);
        if (!in_array($file_type, $allowed_types)) {
            $errors[] = "Only JPEG, PNG, or GIF files are allowed.";
        } elseif ($_FILES['img']['size'] > 5 * 1024 * 1024) {
            $errors[] = "Image file size must be less than 5MB.";
        } else {
            if (move_uploaded_file($_FILES['img']['tmp_name'], $file_path)) {
                $img = $file_name;
            } else {
                $errors[] = "Failed to upload image.";
            }
        }
    }

    // If no errors, update the product
   if (empty($errors)) {
    $sql = "UPDATE tbl_products SET name = ?, price = ?, label = ?, img = ?, created = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt === false) {
        die("Prepare failed: " . mysqli_error($conn));
    }
    mysqli_stmt_bind_param($stmt, "sdsssi", $name, $price, $label, $img, $created, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo '<div class="alert alert-success">Product updated successfully!</div>';
        header("Location: Product.php");
        exit;
    } else {
        echo '<div class="alert alert-danger">Error updating product: ' . mysqli_error($conn) . '</div>';
    }
    mysqli_stmt_close($stmt);
} else {
    echo '<div class="alert alert-danger">';
    foreach ($errors as $error) {
        echo "<p>$error</p>";
    }
    echo '</div>';
}
}
mysqli_close($conn);
?>
<div class="form-container">
    <h2>Update Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Product Price</label>
            <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="label" class="form-label">Product Label</label>
            <select class="form-control" id="label" name="label" required>
                <option value="phone" <?php echo (isset($product['label']) && $product['label'] === 'phone') ? 'selected' : ''; ?>>Phone</option>
                <option value="watch" <?php echo (isset($product['label']) && $product['label'] === 'watch') ? 'selected' : ''; ?>>Watch</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="created" class="form-label">Created Date</label>
            <input type="date" class="form-control" id="created" name="created" value="<?php echo htmlspecialchars($product['created']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="img" class="form-label">Product Image</label>
            <input type="file" class="form-control" id="img" name="img" accept="image/*">
            <p>Current Image: <img src="../../images/<?php echo htmlspecialchars($product['img']); ?>" alt="Current Image" width="100"></p>
        </div>
        <button type="submit" class="action-btn update-btn">Update Product</button>
        <a href="dashboard.php" class="action-btn cancel-btn">Cancel</a>
    </form>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>