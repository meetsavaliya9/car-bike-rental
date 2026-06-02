<?php
session_start();
require_once('includes/config.php');
require_once('includes/db.php');
include('includes/header.php');
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { 
        --accent: #00f2fe; 
        --accent-glow: rgba(0, 242, 254, 0.4);
        --card-bg: rgba(255, 255, 255, 0.03); 
    }

    body { 
        background: #050505 !important; 
        color: #fff; 
        font-family: 'Plus Jakarta Sans', sans-serif; 
    }

    .contact-header { padding: 120px 0 60px; text-align: center; }
    .contact-header h1 { font-weight: 800; font-size: 3.5rem; letter-spacing: -1px; }

    /* Info Cards */
    .info-card {
        background: var(--card-bg);
        border: 1px solid rgba(255,255,255,0.08);
        padding: 40px 30px;
        border-radius: 35px;
        transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 100%;
        backdrop-filter: blur(15px);
    }
    .info-card:hover { border-color: var(--accent); transform: translateY(-10px); background: rgba(255,255,255,0.06); box-shadow: 0 20px 40px rgba(0,0,0,0.5); }
    
    .icon-box {
        width: 65px; height: 65px; background: rgba(0, 242, 254, 0.1);
        border-radius: 20px; display: flex; align-items: center;
        justify-content: center; color: var(--accent); font-size: 1.6rem; margin-bottom: 25px;
    }

    /* Support Feature Boxes (Replacing Map) */
    .support-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
    
    .feature-box {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        padding: 30px;
        border-radius: 30px;
        position: relative;
        transition: 0.3s;
    }
    .feature-box:hover { border-color: var(--accent); background: rgba(255, 255, 255, 0.05); }
    .feature-box i { font-size: 1.8rem; color: var(--accent); margin-bottom: 15px; display: block; }
    .feature-box h5 { font-weight: 700; font-size: 1.1rem; }
    .feature-box p { font-size: 0.85rem; opacity: 0.5; margin: 0; }

    /* Modern Form */
    .contact-form-wrapper {
        background: var(--card-bg);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 45px;
        padding: 50px;
        backdrop-filter: blur(20px);
    }
    .form-control {
        background: rgba(255,255,255,0.03) !important;
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 18px;
        color: #fff !important;
        padding: 18px 25px;
        margin-bottom: 20px;
    }
    .form-control:focus { border-color: var(--accent); box-shadow: 0 0 20px var(--accent-glow); }
    
    .btn-send {
        background: var(--accent); color: #000; border: none;
        padding: 18px; border-radius: 18px; font-weight: 800;
        text-transform: uppercase; width: 100%; transition: 0.4s;
        letter-spacing: 1px;
    }
    .btn-send:hover { transform: scale(1.02); box-shadow: 0 15px 30px var(--accent-glow); }

    /* Live Pulse Indicator */
    .pulse-indicator {
        display: inline-block; width: 10px; height: 10px;
        background: #00ff88; border-radius: 50%; margin-right: 10px;
        box-shadow: 0 0 10px #00ff88; animation: pulse-green 2s infinite;
    }
    @keyframes pulse-green {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.5); opacity: 0.5; }
        100% { transform: scale(1); opacity: 1; }
    }
</style>

<div class="container contact-header animate__animated animate__fadeIn">
    <p class="text-info fw-bold text-uppercase mb-2" style="letter-spacing: 4px; font-size: 0.8rem;">Concierge Support</p>
    <h1>How Can We <span style="color: var(--accent)">Help You?</span></h1>
    <p class="text-white-50 lead mx-auto" style="max-width: 600px;">Our elite support team is online and ready to assist you with your premium rental experience.</p>
</div>

<div class="container pb-5">
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="info-card animate__animated animate__fadeInUp">
                <div class="icon-box"><i class="fas fa-phone-alt"></i></div>
                <h4>Instant Call</h4>
                <p class="text-white-50">Priority booking assistance</p>
                <h5 class="text-info fw-bold">+91 98765 43210</h5>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="icon-box"><i class="fas fa-envelope-open-text"></i></div>
                <h4>Digital Desk</h4>
                <p class="text-white-50">Official queries & feedback</p>
                <h5 class="text-info fw-bold">elite@rentalsys.com</h5>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <div class="icon-box"><i class="fas fa-map-marked-alt"></i></div>
                <h4>Global HQ</h4>
                <p class="text-white-50">Corporate Headquarters</p>
                <h5 class="text-info fw-bold">Luxury Drive, BKC, Mumbai</h5>
            </div>
        </div>
    </div>

    <div class="row g-5 align-items-center">
        <div class="col-lg-6">
            <div class="contact-form-wrapper">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-800 m-0">Send a Message</h3>
                    <div class="small"><span class="pulse-indicator"></span>Live Support</div>
                </div>
                
                <form action="process_contact.php" method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <input type="text" class="form-control" placeholder="Full Name" required>
                        </div>
                        <div class="col-md-6">
                            <input type="email" class="form-control" placeholder="Email Address" required>
                        </div>
                    </div>
                    <input type="text" class="form-control" placeholder="Reason for Inquiry">
                    <textarea class="form-control" rows="5" placeholder="Your message here..." required></textarea>
                    <button type="submit" class="btn-send">Dispatch Message <i class="fas fa-paper-plane ms-2"></i></button>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="support-grid">
                <div class="feature-box">
                    <i class="fas fa-headset"></i>
                    <h5>24/7 Roadside</h5>
                    <p>Fas-track assistance for any on-road emergencies.</p>
                </div>
                <div class="feature-box">
                    <i class="fas fa-shield-alt"></i>
                    <h5>Elite Insurance</h5>
                    <p>Every booking is covered with full premium insurance.</p>
                </div>
                <div class="feature-box">
                    <i class="fas fa-key"></i>
                    <h5>Doorstep Delivery</h5>
                    <p>We bring your dream ride right to your doorstep.</p>
                </div>
                <div class="feature-box">
                    <i class="fas fa-sync-alt"></i>
                    <h5>Instant Refund</h5>
                    <p>No-questions-asked quick refund policy on cancellations.</p>
                </div>
            </div>
            
            <div class="mt-4 p-4 rounded-5 border border-white border-opacity-10" style="background: rgba(255,255,255,0.01);">
                <div class="d-flex align-items-center">
                    <div class="icon-box m-0 me-3" style="width: 50px; height: 50px; font-size: 1.2rem;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold">Response Time</h6>
                        <p class="small text-white-50 m-0">Typically we respond within 15 minutes during working hours.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>