<?php
// 1. Static Base URL (Sabse Reliable Tarika)
// Localhost par kaam karte waqt ise manual rakhna sabse best hai taaki path errors na aayen
define('BASE_URL', 'http://localhost/car-bike-rental/');

// 2. Application Identity
define('APP_NAME', 'ELITE RENTAL');
define('APP_TAGLINE', 'Luxury on Demand');

// 3. Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'car_rental_db');

// 4. Localization & Currency
define('CURRENCY', '₹');
define('TIMEZONE', 'Asia/Kolkata');
date_default_timezone_set(TIMEZONE);

// 5. Contact Information
define('CONTACT_PHONE', '+91 98765 43210');
define('CONTACT_EMAIL', 'support@eliterental.com');
define('CONTACT_ADDR', 'Luxury Drive, BKC, Mumbai, India');

// 6. Security & Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 7. Error Reporting (Testing ke waqt on rakhein)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>