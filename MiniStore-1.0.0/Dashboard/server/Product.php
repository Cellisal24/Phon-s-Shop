
<?php
session_start();

// MySQLi connection
include 'connection.php';

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT id, name, price, img, label, created FROM tbl_products WHERE sta = 1 ORDER BY id DESC";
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
    <title>Product Management</title>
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
            margin-bottom: 20px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #e0e0e0;
        }

        table th {
            background: #056aeeff;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
        }

        table tbody tr:hover {
            background: #f8f9fa;
        }

        .action-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s ease;
        }

        .update-btn {
            background: #2ecc71;
            color: white;
        }
        .Add-btn{
            background-color:#635fefff;
            color: white;
        }
        .update-btn:hover {
            background: #27ae60;
        }

        .delete-btn {
            background: #e74c3c;
            color: white;
        }

        .delete-btn:hover {
            background: #c0392b;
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

        img {
            max-width: 100px;
            height: auto;
            border-radius: 5px;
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

            table th, table td {
                padding: 8px;
                font-size: 12px;
            }

            img {
                max-width: 50px;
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
        <a href="Product.php" class="active">Products</a>
        <a href="Form_Pro.php">Add Product</a>
        <a href="#" onclick="confirmLogout()" class="action-btn cancel-btn">Logout</a>
    </div>

    <div class="main-content" id="main-content">
        <div class="header">
            <h1>Product Management</h1>
            <button class="toggle-btn" onclick="toggleSidebar()">☰ Menu</button>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="content-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3>All Products</h3>
                <a href="Form_Pro.php" class="action-btn Add-btn">Add New Product</a>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Created</th>
                            <th>Type</th>
                            <th>Picture</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                                echo "<td>$" . number_format($row["price"], 2) . "</td>";
                                echo "<td>" . date('M d, Y H:i', strtotime($row["created"])) . "</td>";
                                echo "<td>" . htmlspecialchars($row["label"]) . "</td>";
                                echo "<td><img src=\"../../images/" . htmlspecialchars($row["img"]) . "\" alt=\"" . htmlspecialchars($row["name"]) . "\"></td>";
                                echo "<td>";
                                echo "<a href=\"Update_Pro.php?id=" . $row["id"] . "\" class=\"action-btn update-btn\">Update</a> ";
                                echo "<a href=\"Delete_Pro.php?id=" . $row["id"] . "\" class=\"action-btn delete-btn\" onclick=\"return confirm('Are you sure you want to delete " . htmlspecialchars($row["name"]) . "?')\">Delete</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align: center; padding: 20px;'>No products found. <a href='Update_Pro.php' class='action-btn update-btn'>Add First Product</a></td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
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
