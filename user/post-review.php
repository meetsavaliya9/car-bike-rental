<?php
session_start();

// Paths ko absolute banane ke liye __DIR__ ka use
require_once(__DIR__ . '/../includes/config.php');
require_once(__DIR__ . '/../includes/db.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "login.php"); 
    exit();
}

// URL se aane wali vehicle ID pakadna
$pre_selected_id = isset($_GET['v_id']) ? intval($_GET['v_id']) : 0;

if (isset($_POST['submit_review'])) {
    $user_id = $_SESSION['user_id'];
    $vehicle_id = intval($_POST['vehicle_id']);
    $rating = intval($_POST['rating']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO testimonials (user_id, vehicle_id, rating, message, status) 
            VALUES ('$user_id', '$vehicle_id', '$rating', '$message', 'pending')";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['msg'] = "Review submitted! It will be visible after admin approval.";
        // Success ke baad wapas redirect kar sakte hain ya message dikha sakte hain
    } else {
        $_SESSION['error'] = "Something went wrong: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rate Your Ride | Elite Rentals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --accent: #00f2fe; --glass: rgba(255, 255, 255, 0.03); }
        body { background: #050505; color: #fff; font-family: 'Plus Jakarta Sans', sans-serif; }
        .review-wrapper { min-height: 100vh; display: flex; align-items: center; padding: 40px 0; }
        .review-card { 
            background: var(--glass); 
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1); 
            border-radius: 35px; padding: 40px; 
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }
        .form-control, .form-select { 
            background: rgba(255,255,255,0.05) !important; 
            border: 1px solid rgba(255,255,255,0.1) !important; 
            color: #fff !important; border-radius: 15px; padding: 12px 20px;
        }
        .form-select option { background: #111; color: #fff; }
        .btn-submit { 
            background: var(--accent); color: #000; font-weight: 800; 
            border-radius: 15px; padding: 15px; border: none;
            transition: 0.3s; text-transform: uppercase; letter-spacing: 1px;
        }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0, 242, 254, 0.3); }
        .back-link { color: rgba(255,255,255,0.5); text-decoration: none; transition: 0.3s; }
        .back-link:hover { color: var(--accent); }
    </style>
</head>
<body>

<div class="review-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="review-card">
                    <div class="text-center mb-4">
                        <h2 class="fw-800">Rate Your <span style="color: var(--accent);">Ride</span></h2>
                        <p class="text-white-50">Your feedback helps us maintain elite standards.</p>
                    </div>
                    
                    <?php if(isset($_SESSION['msg'])): ?>
                        <div class="alert alert-success bg-dark text-success border-success rounded-4 mb-4">
                            <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="mb-2 small text-white-50 uppercase fw-bold">Select Vehicle</label>
                            <select name="vehicle_id" class="form-select" required>
                                <option value="" disabled>Choose the vehicle you rented</option>
                                <?php 
                                $v_res = mysqli_query($conn, "SELECT id, brand, model FROM vehicles");
                                while($v = mysqli_fetch_assoc($v_res)) {
                                    $selected = ($v['id'] == $pre_selected_id) ? "selected" : "";
                                    echo "<option value='{$v['id']}' $selected>{$v['brand']} {$v['model']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="mb-2 small text-white-50 uppercase fw-bold">Star Rating</label>
                            <select name="rating" class="form-select" required>
                                <option value="5">⭐⭐⭐⭐⭐ (Elite Experience)</option>
                                <option value="4">⭐⭐⭐⭐ (Great Ride)</option>
                                <option value="3">⭐⭐⭐ (Satisfactory)</option>
                                <option value="2">⭐⭐ (Needs Improvement)</option>
                                <option value="1">⭐ (Unsatisfactory)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="mb-2 small text-white-50 uppercase fw-bold">Your Review</label>
                            <textarea name="message" class="form-control" rows="4" placeholder="How was the performance and comfort?" required></textarea>
                        </div>

                        <button type="submit" name="submit_review" class="btn-submit w-100 mb-3">Post Testimonial</button>
                        
                        <div class="text-center">
                            <a href="my-bookings.php" class="back-link small">
                                <i class="fas fa-arrow-left me-1"></i> Back to My Garage
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>