<?php
session_start();
require_once(__DIR__ . '/../includes/config.php');
require_once(__DIR__ . '/../includes/db.php');

// Security Check
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// --- DELETE USER LOGIC ---
if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    $del_query = "DELETE FROM users WHERE id = '$id'";
    if (mysqli_query($conn, $del_query)) {
        $_SESSION['success'] = "User account terminated successfully.";
    } else {
        $_SESSION['error'] = "Action failed: " . mysqli_error($conn);
    }
    header("Location: manage-users.php");
    exit();
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
include(__DIR__ . '/layout/sidebar.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Customers | Elite Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --accent: #00f2fe; --card-bg: rgba(255, 255, 255, 0.02); }
        body { background: #050505; color: #fff; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        .main-content { margin-left: 280px; padding: 40px; min-height: 100vh; }
        .user-card { background: var(--card-bg); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 35px; padding: 35px; }
        .user-avatar { width: 45px; height: 45px; background: linear-gradient(45deg, var(--accent), #4facfe); color: #000; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .table { color: #fff; vertical-align: middle; }
        .btn-delete { width: 40px; height: 40px; border-radius: 12px; background: rgba(255, 75, 92, 0.1); color: #ff4b5c; border: 1px solid rgba(255, 75, 92, 0.2); transition: 0.3s; }
        .btn-delete:hover { background: #ff4b5c; color: #fff; transform: scale(1.1); }
    </style>
</head>
<body>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-800 mb-0">Customer <span style="color: var(--accent)">Directory</span></h1>
            <p class="text-white-50">Authorized access to client management systems.</p>
        </div>
    </div>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success bg-dark text-success border-success mb-4 rounded-4 px-3 py-2">
            <i class="fas fa-user-check me-2"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <div class="user-card">
        <div class="table-responsive">
            <table class="table table-dark">
                <thead>
                    <tr>
                        <th class="ps-3">Identity</th>
                        <th>Email Contact</th>
                        <th>Phone</th>
                        <th>Account Created</th>
                        <th class="text-end pe-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($users) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-3">
                                        <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                                    </div>
                                    <span class="fw-bold fs-6"><?php echo htmlspecialchars($row['name']); ?></span>
                                </div>
                            </td>
                            <td class="text-info"><?php echo $row['email']; ?></td>
                            <td><?php echo $row['phone']; ?></td>
                            <td class="small opacity-50">
                                <?php 
                                // FIX: Warning handled by checking if key exists
                                if (isset($row['created_at'])) {
                                    echo date('d M, Y', strtotime($row['created_at'])); 
                                } else {
                                    echo "N/A";
                                }
                                ?>
                            </td>
                            <td class="text-end pe-3">
                                <a href="manage-users.php?del=<?php echo $row['id']; ?>" class="btn-delete d-inline-flex align-items-center justify-content-center" onclick="return confirm('Erase user permanently?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-5 opacity-50">No customers found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>