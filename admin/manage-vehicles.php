<?php
session_start();
require_once(__DIR__ . '/../includes/config.php');
require_once(__DIR__ . '/../includes/db.php');

// Security Check
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// --- 1. DELETE LOGIC ---
if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    $res = mysqli_query($conn, "SELECT image FROM vehicles WHERE id='$id'");
    if($row = mysqli_fetch_assoc($res)) {
        $file_path = "../uploads/vehicles/" . $row['image'];
        if(file_exists($file_path)) { unlink($file_path); }
        mysqli_query($conn, "DELETE FROM vehicles WHERE id='$id'");
        $_SESSION['success'] = "Unit decommissioned successfully.";
    }
    header("Location: manage-vehicles.php");
    exit();
}

// --- 2. ADD VEHICLE LOGIC ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_vehicle'])) {
    $brand = mysqli_real_escape_string($conn, $_POST['brand'] ?? '');
    $model = mysqli_real_escape_string($conn, $_POST['model'] ?? '');
    $type  = mysqli_real_escape_string($conn, $_POST['type'] ?? 'car'); 
    $price = mysqli_real_escape_string($conn, $_POST['price'] ?? 0);
    $fuel  = mysqli_real_escape_string($conn, $_POST['fuel'] ?? 'Petrol');
    
    $dir = "../uploads/vehicles/";
    if (!is_dir($dir)) { mkdir($dir, 0777, true); }

    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $_FILES['image']['name']);
        $target = $dir . basename($image_name);

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $sql = "INSERT INTO vehicles (brand, model, type, price_per_day, fuel_type, image) 
                    VALUES ('$brand', '$model', '$type', '$price', '$fuel', '$image_name')";
            
            if(mysqli_query($conn, $sql)) {
                $_SESSION['success'] = "New machine registered: $brand $model";
                header("Location: manage-vehicles.php");
                exit();
            }
        }
    }
}

$vehicles = mysqli_query($conn, "SELECT * FROM vehicles ORDER BY id DESC");
include(__DIR__ . '/layout/sidebar.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fleet Control | Elite Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --accent: #00f2fe; --card-bg: rgba(255, 255, 255, 0.02); }
        body { background: #050505; color: #fff; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        .main-content { margin-left: 280px; padding: 40px; min-height: 100vh; }
        
        /* Dropdown/Select Styling */
        .custom-select {
            background: rgba(255,255,255,0.05) !important;
            color: #fff !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            border-radius: 12px !important;
            padding: 12px !important;
            cursor: pointer;
            appearance: none; /* Default arrow hatao */
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2300f2fe' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
            background-repeat: no-repeat !important;
            background-position: right 1rem center !important;
            background-size: 16px 12px !important;
        }

        .custom-select option {
            background-color: #0f1115 !important; /* Dropdown list ka background */
            color: #fff !important; /* Text color */
            padding: 10px;
        }

        .custom-select:focus {
            border-color: var(--accent) !important;
            box-shadow: 0 0 0 0.25rem rgba(0, 242, 254, 0.1) !important;
            outline: none;
        }

        /* Input Fields */
        .custom-input {
            background: rgba(255,255,255,0.05) !important;
            color: #fff !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            border-radius: 12px !important;
            padding: 12px !important;
        }

        .fleet-card { background: var(--card-bg); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 35px; padding: 35px; }
        .vehicle-img-preview { width: 100px; height: 60px; object-fit: cover; border-radius: 15px; border: 1px solid rgba(255,255,255,0.1); }
        .btn-add { background: var(--accent); color: #000; font-weight: 800; border-radius: 18px; padding: 14px 30px; border: none; transition: 0.3s; }
        .btn-add:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(0, 242, 254, 0.3); }
        .status-badge { background: rgba(0, 242, 254, 0.1); color: var(--accent); padding: 5px 12px; border-radius: 50px; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; }
        .table { color: #fff; vertical-align: middle; }
    </style>
</head>
<body>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-800 mb-0">Fleet <span style="color: var(--accent)">Management</span></h1>
            <p class="text-white-50">Operational dashboard for vehicle inventory.</p>
        </div>
        <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
            <i class="fas fa-plus-circle me-2"></i> Register New Unit
        </button>
    </div>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success bg-dark text-success border-success mb-4 rounded-4">
            <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <div class="fleet-card">
        <div class="table-responsive">
            <table class="table table-dark table-hover">
                <thead>
                    <tr class="text-white-50 small text-uppercase">
                        <th>Preview</th>
                        <th>Identity</th>
                        <th>Type</th>
                        <th>Rate/Day</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($vehicles && mysqli_num_rows($vehicles) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($vehicles)): ?>
                        <tr>
                            <td><img src="../uploads/vehicles/<?php echo $row['image']; ?>" class="vehicle-img-preview" onerror="this.src='https://via.placeholder.com/100x60?text=No+Img'"></td>
                            <td>
                                <div class="fw-bold fs-5"><?php echo htmlspecialchars($row['brand']); ?></div>
                                <div class="small text-white-50"><?php echo htmlspecialchars($row['model']); ?></div>
                            </td>
                            <td>
                                <span class="status-badge">
                                    <?php echo htmlspecialchars($row['type'] ?? 'N/A'); ?>
                                </span>
                            </td>
                            <td class="fw-bold text-info">₹<?php echo number_format($row['price_per_day'] ?? 0); ?></td>
                            <td class="text-end">
                                <a href="edit-vehicle.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-light border-0 me-2"><i class="fas fa-edit"></i></a>
                                <a href="manage-vehicles.php?del=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Erase this unit from database?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-5 opacity-50">No vehicles registered in fleet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addVehicleModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background: #0f1115; border: 1px solid var(--accent); border-radius: 40px; color: #fff;">
            <form action="manage-vehicles.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header border-0 p-4 pb-0">
                    <h3 class="fw-800 mb-0">Initialize <span style="color: var(--accent)">Machine</span></h3>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="small text-white-50 mb-2">Brand</label>
                            <input type="text" name="brand" class="form-control custom-input" placeholder="e.g. Audi" required>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-white-50 mb-2">Model</label>
                            <input type="text" name="model" class="form-control custom-input" placeholder="e.g. R8" required>
                        </div>
                        <div class="col-md-4">
                            <label class="small text-white-50 mb-2">Classification</label>
                            <select name="type" class="form-select custom-select" required>
                                <option value="car">Luxury Car</option>
                                <option value="bike">Superbike</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="small text-white-50 mb-2">Daily Tariff (₹)</label>
                            <input type="number" name="price" class="form-control custom-input" placeholder="20000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="small text-white-50 mb-2">Propulsion</label>
                            <select name="fuel" class="form-select custom-select">
                                <option value="Petrol">Petrol</option>
                                <option value="Diesel">Diesel</option>
                                <option value="EV">Electric</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="small text-white-50 mb-2">Unit Image</label>
                            <input type="file" name="image" class="form-control custom-input" accept="image/*" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" name="add_vehicle" class="btn-add w-100">CONFIRM & REGISTER</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>