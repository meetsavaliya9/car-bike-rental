<?php
session_start();
require_once('includes/config.php');
require_once('includes/db.php');
require_once('includes/auth.php'); 

if (function_exists('checkUser')) {
    checkUser();
}

include('includes/header.php');
$display_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Member';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Bebas+Neue&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --glass: rgba(255, 255, 255, 0.05);
        --accent: #00f2fe;
        --accent-2: #4facfe;
    }

    body {
        background: #050505 !important;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #fff;
        overflow-x: hidden;
    }

    /* --- Existing Styles --- */
    .hero-wrapper {
        position: relative;
        min-height: 85vh;
        background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)), 
                    url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 0 0 60px 60px;
        box-shadow: 0 30px 60px rgba(0,0,0,0.5);
        padding: 20px;
    }

    .welcome-card {
        background: var(--glass);
        backdrop-filter: blur(25px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 60px 40px;
        border-radius: 40px;
        max-width: 800px;
        width: 100%;
        text-align: center;
    }

    .display-name {
        font-family: 'Bebas Neue', cursive;
        font-size: clamp(3rem, 8vw, 5.5rem);
        background: linear-gradient(to bottom, #fff 50%, #888 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .btn-explore {
        background: #fff;
        color: #000 !important;
        padding: 18px 45px;
        border-radius: 20px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        text-decoration: none;
    }

    .btn-explore:hover {
        background: var(--accent);
        transform: scale(1.05) translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 242, 254, 0.4);
    }

    /* --- Testimonial Section Styles --- */
    .testimonial-section { padding: 100px 0; background: #050505; }
    
    .testimonial-card { 
        background: var(--glass); 
        border: 1px solid rgba(255, 255, 255, 0.08); 
        border-radius: 35px; 
        padding: 40px; 
        height: 100%;
        backdrop-filter: blur(15px);
        transition: 0.4s;
    }
    .testimonial-card:hover { border-color: var(--accent); }
    
    .quote-icon { color: var(--accent); font-size: 2rem; margin-bottom: 20px; opacity: 0.3; }
    
    .user-img-circle { 
        width: 50px; height: 50px; 
        background: linear-gradient(45deg, var(--accent), var(--accent-2)); 
        border-radius: 50%; 
        display: flex; align-items: center; justify-content: center; 
        color: #000; font-weight: 800; 
    }

    .star-rating { color: #ffc107; font-size: 0.8rem; margin-bottom: 15px; }
    
    .swiper-pagination-bullet { background: var(--accent) !important; }

    .stats-bar {
        margin-top: -60px;
        background: rgba(20, 20, 20, 0.8);
        backdrop-filter: blur(30px);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 30px;
        padding: 35px;
        position: relative;
        z-index: 100;
    }
</style>

<main>
    <div class="hero-wrapper">
        <div class="container d-flex justify-content-center">
            <div class="welcome-card animate__animated animate__zoomIn">
                <span class="status-badge" style="display: inline-block; background: rgba(0, 242, 254, 0.1); color: var(--accent); padding: 8px 25px; border-radius: 50px; font-size: 0.75rem; font-weight: 800; letter-spacing: 3px; border: 1px solid rgba(0, 242, 254, 0.3); margin-bottom: 15px;">Authorized Member</span>
                <h1 class="display-name">WELCOME, <?php echo htmlspecialchars($display_name); ?>!</h1>
                <p class="lead mb-5 text-white-50">Precision engineered for those who demand excellence.</p>
                
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="vehicles.php" class="btn-explore">Browse Fleet</a>
                    <a href="user/profile.php" class="btn btn-outline-light py-3 px-5 rounded-4" style="border-radius: 20px; font-weight: 600; letter-spacing: 1px;">
                        Account Settings
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="stats-bar animate__animated animate__fadeInUp">
            <div class="row text-center">
                <div class="col-md-4 border-end border-white border-opacity-10">
                    <h3 style="color: var(--accent); font-weight: 800;">500+</h3>
                    <p style="font-size: 0.75rem; opacity: 0.6; text-transform: uppercase;">Premium Fleet</p>
                </div>
                <div class="col-md-4 border-end border-white border-opacity-10">
                    <h3 style="color: var(--accent); font-weight: 800;">24/7</h3>
                    <p style="font-size: 0.75rem; opacity: 0.6; text-transform: uppercase;">Concierge Support</p>
                </div>
                <div class="col-md-4">
                    <h3 style="color: var(--accent); font-weight: 800;">100%</h3>
                    <p style="font-size: 0.75rem; opacity: 0.6; text-transform: uppercase;">Secured Journey</p>
                </div>
            </div>
        </div>
    </div>

    <section class="testimonial-section">
        <div class="container">
            <div class="text-center mb-5 animate__animated animate__fadeIn">
                <h2 style="font-family: 'Bebas Neue'; font-size: 4rem; letter-spacing: 2px;">CLIENT <span style="color: var(--accent)">VOICES</span></h2>
                <p class="text-white-50">What our elite members say about their journey.</p>
            </div>

            <div class="swiper mySwiper py-5">
                <div class="swiper-wrapper">
                    <?php 
                    $t_sql = "SELECT t.*, u.name as user_name, v.brand, v.model FROM testimonials t 
                              JOIN users u ON t.user_id = u.id 
                              JOIN vehicles v ON t.vehicle_id = v.id 
                              WHERE t.status = 'approved' ORDER BY t.id DESC";
                    $t_res = mysqli_query($conn, $t_sql);

                    if(mysqli_num_rows($t_res) > 0) {
                        while($row = mysqli_fetch_assoc($t_res)) { ?>
                        <div class="swiper-slide">
                            <div class="testimonial-card">
                                <i class="fas fa-quote-left quote-icon"></i>
                                <div class="star-rating">
                                    <?php for($i=1; $i<=5; $i++) {
                                        echo $i <= $row['rating'] ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                    } ?>
                                </div>
                                <p class="text-white-80 mb-4" style="font-style: italic; line-height: 1.8;">
                                    "<?php echo htmlspecialchars($row['message']); ?>"
                                </p>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="user-img-circle">
                                        <?php echo strtoupper(substr($row['user_name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($row['user_name']); ?></h6>
                                        <small class="text-accent"><?php echo $row['brand']." ".$row['model']; ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } 
                    } else {
                        echo "<p class='text-center opacity-50'>Become the first to share your experience.</p>";
                    } ?>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper(".mySwiper", {
        slidesPerView: 1,
        spaceBetween: 30,
        autoplay: { delay: 4000, disableOnInteraction: false },
        pagination: { el: ".swiper-pagination", clickable: true },
        breakpoints: {
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        },
    });
</script>

<?php include('includes/footer.php'); ?>