<?php
session_start();
require_once('includes/config.php');
require_once('includes/db.php');
require_once('includes/auth.php'); 

if (function_exists('checkUser')) { checkUser(); }
include('includes/header.php');

// Filter Logic pakadne ke liye
$filter = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : 'all';

// Query ko filter ke hisaab se adjust karna
$sql = "SELECT * FROM vehicles WHERE status = 'available'";

if ($filter == 'car') {
    $sql .= " AND type = 'car'";
} elseif ($filter == 'bike') {
    $sql .= " AND type = 'bike'";
} elseif ($filter == 'suv') {
    $sql .= " AND type = 'suv'";
}

$result = mysqli_query($conn, $sql);
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --accent: #00f2fe;
        --card-bg: rgba(255, 255, 255, 0.03);
    }

    body {
        background: #050505 !important;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #fff;
    }

    .fleet-header {
        padding: 100px 0 60px;
        text-align: center;
        background: radial-gradient(circle at center, rgba(0, 242, 254, 0.05) 0%, transparent 70%);
    }

    .fleet-header h1 {
        font-weight: 800;
        font-size: 3.5rem;
        letter-spacing: -1px;
        margin-bottom: 15px;
    }

    .vehicle-card {
        background: var(--card-bg);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 30px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        height: 100%;
        backdrop-filter: blur(10px);
    }

    .vehicle-card:hover {
        transform: translateY(-15px);
        border-color: var(--accent);
        background: rgba(255, 255, 255, 0.06);
        box-shadow: 0 20px 40px rgba(0,0,0,0.4);
    }

    .img-container {
        position: relative;
        overflow: hidden;
        height: 220px;
    }

    .img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.6s;
    }

    .vehicle-card:hover .img-container img {
        transform: scale(1.1);
    }

    .price-tag {
        position: absolute;
        top: 20px;
        right: 20px;
        background: var(--accent);
        color: #000;
        padding: 5px 15px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 0.9rem;
        z-index: 2;
    }

    .card-body-custom {
        padding: 30px;
    }

    .vehicle-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: #fff;
    }

    .specs-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 25px;
    }

    .spec-item {
        font-size: 0.8rem;
        color: rgba(255,255,255,0.5);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .spec-item i {
        color: var(--accent);
    }

    .btn-book {
        width: 100%;
        padding: 14px;
        border-radius: 15px;
        border: 1px solid var(--accent);
        background: transparent;
        color: var(--accent);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.3s;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .btn-book:hover {
        background: var(--accent);
        color: #000;
        box-shadow: 0 0 20px rgba(0, 242, 254, 0.3);
    }

    .filter-pills {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 50px;
    }

    .filter-btn {
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        color: #fff;
        padding: 10px 25px;
        border-radius: 50px;
        text-decoration: none;
        transition: 0.3s;
    }

    .filter-btn.active, .filter-btn:hover {
        background: var(--accent);
        color: #000;
        border-color: var(--accent);
    }
</style>

<div class="container fleet-header">
    <h1>Our <span style="color: var(--accent)">Elite</span> Fleet</h1>
    <p class="text-white-50">Select from the finest range of luxury cars and high-performance bikes.</p>
</div>

<div class="container mb-5">
    <div class="filter-pills">
        <a href="vehicles.php?category=all" class="filter-btn <?php echo ($filter == 'all') ? 'active' : ''; ?>">All Rides</a>
        <a href="vehicles.php?category=car" class="filter-btn <?php echo ($filter == 'car') ? 'active' : ''; ?>">Luxury Cars</a>
        <a href="vehicles.php?category=bike" class="filter-btn <?php echo ($filter == 'bike') ? 'active' : ''; ?>">Sports Bikes</a>
        <a href="vehicles.php?category=suv" class="filter-btn <?php echo ($filter == 'suv') ? 'active' : ''; ?>">SUVs</a>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="col-lg-4 col-md-6">
                <div class="vehicle-card">
                    <div class="img-container">
                        <img src="uploads/vehicles/<?php echo $row['image']; ?>" alt="Vehicle">
                        <div class="price-tag">₹<?php echo number_format($row['price_per_day']); ?>/day</div>
                    </div>
                    
                    <div class="card-body-custom">
                        <h3 class="vehicle-title"><?php echo htmlspecialchars($row['brand'] . " " . $row['model']); ?></h3>
                        
                        <div class="specs-grid">
                            <div class="spec-item"><i class="fas fa-gas-pump"></i> <?php echo $row['fuel_type']; ?></div>
                            <div class="spec-item"><i class="fas fa-cog"></i> <?php echo $row['transmission']; ?></div>
                            <div class="spec-item"><i class="fas fa-users"></i> <?php echo $row['seats']; ?> Seats</div>
                            <div class="spec-item"><i class="fas fa-bolt"></i> <?php echo $row['hp']; ?> HP</div>
                        </div>

                        <a href="booking.php?id=<?php echo $row['id']; ?>" class="btn-book">Book Now</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <h3 class="opacity-50">No vehicles found in this category.</h3>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include('includes/footer.php'); ?>