<?php
/**
 * TopCorner Cuts - Configuration File
 * Site-wide settings and constants
 */

// Prevent direct access
if (!defined('SITE_ROOT')) {
    define('SITE_ROOT', dirname(__DIR__));
}

// Site Information
define('SITE_NAME', 'TopCorner Cuts');
define('SITE_TAGLINE', 'Professional Football Highlight Videos');
define('SITE_URL', 'https://topcornercuts.com');
define('SITE_EMAIL', 'hello@topcornercuts.com');
define('SITE_PHONE', '+91 98765 43210');
define('SITE_WHATSAPP', '919876543210');

// Social Media Links
define('SOCIAL_INSTAGRAM', 'https://instagram.com/topcornercuts');
define('SOCIAL_YOUTUBE', 'https://youtube.com/@topcornercuts');
define('SOCIAL_TWITTER', 'https://twitter.com/topcornercuts');
define('SOCIAL_FACEBOOK', 'https://facebook.com/topcornercuts');

// Business Address
define('BUSINESS_ADDRESS', 'Mumbai, Maharashtra, India');
define('BUSINESS_CITY', 'Mumbai');
define('BUSINESS_STATE', 'Maharashtra');
define('BUSINESS_COUNTRY', 'India');
define('BUSINESS_PINCODE', '400001');

// Pricing (in INR)
define('PRICE_STARTER', 2999);
define('PRICE_PRO', 5999);
define('PRICE_ELITE', 9999);

// Helper function to get asset URL
function asset_url($path) {
    return '/assets/' . ltrim($path, '/');
}

// Helper function to get page URL
function page_url($page) {
    return '/' . ltrim($page, '/');
}

// Helper function to format price
function format_price($amount) {
    return '₹' . number_format($amount);
}

// Helper function for active nav class
function is_active($page) {
    $current = basename($_SERVER['PHP_SELF'], '.php');
    return ($current === $page) ? 'active' : '';
}

// Set default timezone
date_default_timezone_set('Asia/Kolkata');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
