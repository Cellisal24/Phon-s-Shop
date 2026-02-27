
<?php
session_start();

// PDO connection for user and product stats
$pdo = new PDO("mysql:host=localhost;dbname=phone_db", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Get user stats
$users = [];
try {
    $stmt = $pdo->query("SELECT * FROM tbl_users ORDER BY created DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error = "Error fetching users: " . $e->getMessage();
}

// Get product stats
$products = [];
$product_types = [];
try {
    $stmt = $pdo->query("SELECT * FROM tbl_products WHERE sta = 1 ORDER BY created DESC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt = $pdo->query("SELECT label, COUNT(*) as count FROM tbl_products WHERE sta = 1 GROUP BY label");
    $product_types = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error = $error || "Error fetching products: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        .widgets {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .widget {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .widget h3 {
            margin-bottom: 10px;
            font-size: 18px;
            color: #1a2533;
        }

        .widget p {
            color: #555;
        }

        canvas {
            max-width: 100%;
            margin-top: 10px;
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
        <a href="Dashboard.php" class="active">Dashboard</a>
        <a href="User.php">Users</a>
        <a href="Product.php">Products</a>
        <a href="Form_Pro.php">Add Product</a>        
        <!-- <a href="check_logout.php" onclick="confirmLogout()" class="action-btn cancel-btn">Logout</a> -->
        <a href="#" onclick="confirmLogout()" class="action-btn cancel-btn">Logout</a>
    </div>

    <div class="main-content" id="main-content">
        <div class="header">
            <h1>Welcome to My final  Dashboard</h1>
            <button class="toggle-btn" onclick="toggleSidebar()">☰ Menu</button>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="widgets">
            <div class="widget">
                <h3>Total Users</h3>
                <p><?php echo count($users); ?> users registered</p>
            </div>
            <div class="widget">
                <h3>Active Users</h3>
                <p><?php echo count(array_filter($users, function($u) { return $u['status'] == 1; })); ?> active users</p>
            </div>
            <div class="widget">
                <h3>Total Products</h3>
                <p><?php echo count($products); ?> active products</p>
            </div>
            <div class="widget">
                <h3>Product Types</h3>
                <canvas id="productChart"></canvas>
            </div>
        </div>
    </div>
         
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            sidebar.classList.toggle('active');
            sidebar.classList.toggle('hidden');
            mainContent.classList.toggle('full');
        }

        const ctx = document.getElementById('productChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: [<?php echo implode(',', array_map(function($type) { return "'" . htmlspecialchars($type['label']) . "'"; }, $product_types)); ?>],
                datasets: [{
                    data: [<?php echo implode(',', array_map(function($type) { return $type['count']; }, $product_types)); ?>],
                    backgroundColor: ['#2ecc71', '#e74c3c', '#3498db', '#f1c40f', '#9b59b6'],
                    borderColor: ['#27ae60', '#c0392b', '#2980b9', '#e1b307', '#8e44ad'],
                    borderWidth: 1
                }]
            },
            options: {
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
</body>
</html>
