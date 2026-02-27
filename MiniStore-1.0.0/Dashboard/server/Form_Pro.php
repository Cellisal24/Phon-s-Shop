
<?php
session_start();

// MySQLi connection
include 'connection.php';

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM tbl_category";
$result = mysqli_query($conn, $sql);

if ($result === false) {
    $error = "Query failed: " . mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: #f4f7fa;
            overflow-x: hidden;
        }

        .sidebar {
            width: 250px;
            background: black;
            color: white;
            padding: 20px;
            position: fixed;
            height: 100%;
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .sidebar.hidden {
            transform: translateX(-250px);
        }

        .sidebar h2 {
            margin-bottom: 20px;
            font-size: 22px;
            text-align: center;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px;
            margin: 5px 0;
            border-radius: 6px;
            transition: background 0.2s;
        }

        .sidebar a:hover, .sidebar a.active {
           background: white;
            color:black;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
            width: calc(100% - 250px);
            transition: all 0.3s ease;
        }

        .main-content.full {
            margin-left: 0;
            width: 100%;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 26px;
        }

        .toggle-btn {
            background: #1a2533;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 5px;
        }

        .content-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
        }
        a{
            text-decoration: none;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            background: #f8f9fa;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #1a2533;
        }

        .form-group input[type="file"] {
            padding: 8px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            transition: background 0.3s ease;
        }

        .btn-primary {
            background: #1a2533;
            color: white;
        }

        .btn-primary:hover {
            background: #34495e;
        }

        .btn-success {
            background: #2ecc71;
            color: white;
        }

        .btn-success:hover {
            background: #27ae60;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-250px);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .main-content.full {
                margin-left: 0;
            }

            .content-card {
                padding: 15px;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmLogout() {
            Swal.fire({
                title: 'Are you sure?',
                text: 'You will be logged out!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, logout!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "check_logout.php";
                }
            });
        }
    </script>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <h2>Project Dashboard</h2>
        <a href="Dashboard.php">Dashboard</a>
        <a href="User.php">Users</a>
        <a href="Product.php">Products</a>
        <a href="Form_Pro.php" class="active">Add Product</a>
        <a href="#" onclick="confirmLogout()" class="action-btn cancel-btn">Logout</a>
    </div>

    <div class="main-content" id="main-content">
        <div class="header">
            <h1>Add New Product</h1>
            <button class="toggle-btn" onclick="toggleSidebar()">☰ Menu</button>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="content-card">
            <h3>New Product</h3>
            <form action="Insert_Pro.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="pro_name">Product Name</label>
                    <input type="text" id="pro_name" name="pro_name" placeholder="Enter product name" required>
                </div>
                <div class="form-group">
                    <label for="pro_price">Product Price</label>
                    <input type="number" id="pro_price" name="pro_price" placeholder="Enter price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="pro_label">Category</label>
                    <select id="pro_label" name="pro_label" required>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<option value=\"" . htmlspecialchars($row['name']) . "\">" . htmlspecialchars($row['name']) . "</option>";
                            }
                        } else {
                            echo "<option value=\"\">No categories available</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="fileToUpload">Product Picture</label>
                    <input type="file" id="fileToUpload" name="fileToUpload" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-success">Insert Product</button>
                <a href="products.php" class="btn btn-primary">Back to Products</a>
            </form>
        </div>

        <?php
        mysqli_free_result($result);
        mysqli_close($conn);
        ?>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            sidebar.classList.toggle('active');
            sidebar.classList.toggle('hidden');
            mainContent.classList.toggle('full');
        }
    </script>
</body>
</html>
