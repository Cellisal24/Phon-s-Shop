
<?php
session_start();

// Database connection
$pdo = new PDO("mysql:host=localhost;dbname=phone_db", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle form submissions
$message = '';
$error = '';

if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'insert_user':
                try {
                    $hashedPassword = password_hash($_POST['pwd'], PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO tbl_users (user, pwd, status, created) VALUES (?, ?, ?, NOW())");
                    $stmt->execute([
                        $_POST['user'],
                        $hashedPassword,
                        $_POST['status']
                    ]);
                    $message = "User added successfully!";
                } catch(PDOException $e) {
                    $error = "Error adding user: " . $e->getMessage();
                }
                break;
                
            case 'update_user':
                try {
                    if (!empty($_POST['pwd'])) {
                        $hashedPassword = password_hash($_POST['pwd'], PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("UPDATE tbl_users SET user = ?, pwd = ?, status = ? WHERE id = ?");
                        $stmt->execute([
                            $_POST['user'],
                            $hashedPassword,
                            $_POST['status'],
                            $_POST['user_id']
                        ]);
                    } else {
                        $stmt = $pdo->prepare("UPDATE tbl_users SET user = ?, status = ? WHERE id = ?");
                        $stmt->execute([
                            $_POST['user'],
                            $_POST['status'],
                            $_POST['user_id']
                        ]);
                    }
                    $message = "User updated successfully!";
                } catch(PDOException $e) {
                    $error = "Error updating user: " . $e->getMessage();
                }
                break;
                
            case 'delete_user':
                try {
                    $stmt = $pdo->prepare("DELETE FROM tbl_users WHERE id = ?");
                    $stmt->execute([$_POST['user_id']]);
                    $message = "User deleted successfully!";
                } catch(PDOException $e) {
                    $error = "Error deleting user: " . $e->getMessage();
                }
                break;
        }
    }
}

// Get all users
$users = [];
try {
    $stmt = $pdo->query("SELECT * FROM tbl_users ORDER BY created DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error = "Error fetching users: " . $e->getMessage();
}

// Get single user for editing
$editUser = null;
if (isset($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM tbl_users WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        $error = "Error fetching user for edit: " . $e->getMessage();
    }
}

$current_page = isset($_GET['page']) ? $_GET['page'] : 'list';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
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
        a{
            text-decoration: none;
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

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            background: #f8f9fa;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #1a2533;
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
            background: #bb4ef6ff;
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

        .btn-warning {
            background: #f1c40f;
            color: white;
        }

        .btn-warning:hover {
            background: #e1b307;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 12px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        table th,
        table td {
            padding: 12px;
            text-align: left;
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

        .status-badge {
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .password-hint {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            table th,
            table td {
                padding: 8px;
                font-size: 12px;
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
        <a href="User.php" class="active">Users</a>
        <a href="Product.php">Products</a>
        <a href="Form_Pro.php">Add Product</a>
         <a href="#" onclick="confirmLogout()" class="action-btn cancel-btn">Logout</a>
    </div>

    <div class="main-content" id="main-content">
        <div class="header">
            <h1>User Management</h1>
            <button class="toggle-btn" onclick="toggleSidebar()">☰ Menu</button>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($current_page == 'list' && !$editUser): ?>
            <div class="content-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3>All Users</h3>
                    <a href="?page=add" class="btn btn-primary">Add New User</a>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Password Hash</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['user']); ?></td>
                                <td><code style="font-size: 11px;"><?php echo substr($user['pwd'], 0, 20) . '...'; ?></code></td>
                                <td>
                                    <span class="status-badge <?php echo $user['status'] ? 'status-active' : 'status-inactive'; ?>">
                                        <?php echo $user['status'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y H:i', strtotime($user['created'])); ?></td>
                                <td>
                                    <a href="?edit=<?php echo $user['id']; ?>" class="btn btn-warning btn-sm text-decoration-none">Edit</a>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="delete_user">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                onclick="return confirm('Are you sure you want to delete user: <?php echo htmlspecialchars($user['user']); ?>?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 20px;">
                                    No users found. <a href="?page=add" class="btn btn-primary">Add First User</a>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php elseif ($current_page == 'add' || $editUser): ?>
            <div class="content-card">
                <h3><?php echo $editUser ? 'Edit User: ' . htmlspecialchars($editUser['user']) : 'Add New User'; ?></h3>
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $editUser ? 'update_user' : 'insert_user'; ?>">
                    <?php if ($editUser): ?>
                        <input type="hidden" name="user_id" value="<?php echo $editUser['id']; ?>">
                    <?php endif; ?>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="user">Username</label>
                            <input type="text" id="user" name="user" required 
                                   value="<?php echo $editUser ? htmlspecialchars($editUser['user']) : ''; ?>"
                                   placeholder="Enter username">
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status" required>
                                <option value="1" <?php echo ($editUser && $editUser['status'] == 1) ? 'selected' : ''; ?>>Active</option>
                                <option value="0" <?php echo ($editUser && $editUser['status'] == 0) ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="pwd">Password</label>
                        <input type="password" id="pwd" name="pwd" 
                               <?php echo $editUser ? '' : 'required'; ?>
                               placeholder="<?php echo $editUser ? 'Leave blank to keep current password' : 'Enter password'; ?>">
                        <?php if ($editUser): ?>
                            <div class="password-hint">Leave empty to keep current password</div>
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn <?php echo $editUser ? 'btn-warning' : 'btn-success'; ?>">
                        <?php echo $editUser ? 'Update User' : 'Add User'; ?>
                    </button>
                    <a href="?page=list" class="btn btn-primary">Back to List</a>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            sidebar.classList.toggle('active');
            sidebar.classList.toggle('hidden');
            mainContent.classList.toggle('full');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 300);
                }, 5000);
            });

            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const username = form.querySelector('input[name="user"]');
                    const password = form.querySelector('input[name="pwd"]');
                    
                    if (username && username.value.length < 3) {
                        e.preventDefault();
                        alert('Username must be at least 3 characters long');
                        username.focus();
                        return;
                    }
                    
                    if (password && password.required && password.value.length < 6) {
                        e.preventDefault();
                        alert('Password must be at least 6 characters long');
                        password.focus();
                        return;
                    }

                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = 'Processing...';
                    }
                });
            });
        });
    </script>
</body>
</html>
