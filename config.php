<?php
// Database Configuration - InfinityFree
define('DB_HOST', 'sql306.infinityfree.com');
define('DB_USER', 'if0_40960873');
define('DB_PASS', 'jRQxMmzZZQf');
define('DB_NAME', 'if0_40960873_carsdekho');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
$conn->select_db(DB_NAME);

// Check if setup is needed
$setupDone = $conn->query("SHOW TABLES LIKE 'admins'")->num_rows > 0;

if (!$setupDone) {
    // Create all tables
    $conn->query("CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $conn->query("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) NOT NULL UNIQUE,
        setting_value TEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    $conn->query("CREATE TABLE IF NOT EXISTS banners (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255),
        subtitle VARCHAR(255),
        image VARCHAR(255) NOT NULL,
        link VARCHAR(255),
        is_active TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $conn->query("CREATE TABLE IF NOT EXISTS cars (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        price VARCHAR(100),
        image VARCHAR(255),
        category ENUM('most_searched', 'latest') NOT NULL,
        is_active TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // NEW: Brands table
    $conn->query("CREATE TABLE IF NOT EXISTS brands (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        logo VARCHAR(255),
        link VARCHAR(255),
        is_active TINYINT(1) DEFAULT 1,
        sort_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // NEW: Navigation links table
    $conn->query("CREATE TABLE IF NOT EXISTS nav_links (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(100) NOT NULL,
        url VARCHAR(255) NOT NULL,
        location ENUM('header', 'footer') DEFAULT 'header',
        is_active TINYINT(1) DEFAULT 1,
        sort_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // NEW: Social links table
    $conn->query("CREATE TABLE IF NOT EXISTS social_links (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL,
        url VARCHAR(255) NOT NULL,
        icon VARCHAR(50),
        is_active TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Insert default admin
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO admins (username, password) VALUES ('admin', '$hashedPassword')");

    // Insert default settings
    $conn->query("INSERT INTO settings (setting_key, setting_value) VALUES 
        ('site_name', 'CarsDekho'),
        ('logo', ''),
        ('phone', '+91 9876543210'),
        ('email', 'info@carsdekho.com'),
        ('footer_text', '© 2026 CarsDekho. All rights reserved.'),
        ('footer_about', 'Your trusted destination for finding the perfect car. We offer the latest information on new cars, used cars, and expert reviews.'),
        ('address', 'New Delhi, India')
    ");
    
    // Insert default nav links
    $conn->query("INSERT INTO nav_links (title, url, location, sort_order) VALUES 
        ('New Cars', '#', 'header', 1),
        ('Used Cars', '#', 'header', 2),
        ('Sell Car', '#', 'header', 3),
        ('Compare', '#', 'header', 4),
        ('Electric', '#', 'header', 5),
        ('News', '#', 'header', 6)
    ");
    
    // Insert default brands
    $conn->query("INSERT INTO brands (name, logo, link, sort_order) VALUES 
        ('Maruti Suzuki', '', '#', 1),
        ('Hyundai', '', '#', 2),
        ('Tata', '', '#', 3),
        ('Mahindra', '', '#', 4),
        ('Kia', '', '#', 5),
        ('Toyota', '', '#', 6)
    ");
    
    // Insert default social links
    $conn->query("INSERT INTO social_links (name, url, icon) VALUES 
        ('Facebook', 'https://facebook.com', 'facebook'),
        ('Twitter', 'https://twitter.com', 'twitter'),
        ('Instagram', 'https://instagram.com', 'instagram'),
        ('YouTube', 'https://youtube.com', 'youtube')
    ");
}

// Check for new tables (for existing installations)
$brandsExists = $conn->query("SHOW TABLES LIKE 'brands'")->num_rows > 0;
if (!$brandsExists) {
    $conn->query("CREATE TABLE IF NOT EXISTS brands (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        logo VARCHAR(255),
        link VARCHAR(255),
        is_active TINYINT(1) DEFAULT 1,
        sort_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $conn->query("INSERT INTO brands (name, logo, link, sort_order) VALUES 
        ('Maruti Suzuki', '', '#', 1),
        ('Hyundai', '', '#', 2),
        ('Tata', '', '#', 3),
        ('Mahindra', '', '#', 4),
        ('Kia', '', '#', 5),
        ('Toyota', '', '#', 6)
    ");
}

$navExists = $conn->query("SHOW TABLES LIKE 'nav_links'")->num_rows > 0;
if (!$navExists) {
    $conn->query("CREATE TABLE IF NOT EXISTS nav_links (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(100) NOT NULL,
        url VARCHAR(255) NOT NULL,
        location ENUM('header', 'footer') DEFAULT 'header',
        is_active TINYINT(1) DEFAULT 1,
        sort_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $conn->query("INSERT INTO nav_links (title, url, location, sort_order) VALUES 
        ('New Cars', '#', 'header', 1),
        ('Used Cars', '#', 'header', 2),
        ('Sell Car', '#', 'header', 3),
        ('Compare', '#', 'header', 4),
        ('Electric', '#', 'header', 5),
        ('News', '#', 'header', 6)
    ");
}

$socialExists = $conn->query("SHOW TABLES LIKE 'social_links'")->num_rows > 0;
if (!$socialExists) {
    $conn->query("CREATE TABLE IF NOT EXISTS social_links (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL,
        url VARCHAR(255) NOT NULL,
        icon VARCHAR(50),
        is_active TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $conn->query("INSERT INTO social_links (name, url, icon) VALUES 
        ('Facebook', 'https://facebook.com', 'facebook'),
        ('Twitter', 'https://twitter.com', 'twitter'),
        ('Instagram', 'https://instagram.com', 'instagram'),
        ('YouTube', 'https://youtube.com', 'youtube')
    ");
}

// Check if cars table is empty - add dummy data
$carCheck = $conn->query("SELECT COUNT(*) as c FROM cars");
if ($carCheck && $carCheck->fetch_assoc()['c'] == 0) {
    $conn->query("INSERT INTO cars (name, price, category, image) VALUES 
        ('Maruti Suzuki Swift', '₹6.49 - 9.64 Lakh', 'most_searched', ''),
        ('Hyundai Creta', '₹11.00 - 20.15 Lakh', 'most_searched', ''),
        ('Tata Nexon', '₹8.10 - 15.50 Lakh', 'most_searched', ''),
        ('Mahindra Thar', '₹11.35 - 16.55 Lakh', 'most_searched', ''),
        ('Kia Seltos', '₹10.90 - 20.35 Lakh', 'most_searched', ''),
        ('Maruti Suzuki Baleno', '₹6.61 - 9.88 Lakh', 'most_searched', ''),
        ('Hyundai Venue', '₹7.94 - 13.48 Lakh', 'most_searched', ''),
        ('Tata Punch', '₹6.13 - 10.20 Lakh', 'most_searched', ''),
        ('Mahindra XUV700', '₹14.00 - 26.99 Lakh', 'latest', ''),
        ('Tata Curvv', '₹10.00 - 19.00 Lakh', 'latest', ''),
        ('Hyundai Alcazar', '₹16.77 - 21.28 Lakh', 'latest', ''),
        ('Kia Sonet', '₹7.99 - 15.69 Lakh', 'latest', ''),
        ('Maruti Suzuki Fronx', '₹7.51 - 13.04 Lakh', 'latest', ''),
        ('Toyota Fortuner', '₹33.43 - 51.44 Lakh', 'latest', ''),
        ('MG Hector', '₹14.00 - 22.00 Lakh', 'latest', ''),
        ('Skoda Kushaq', '₹11.00 - 19.49 Lakh', 'latest', '')
    ");
}

// Helper functions
function getSetting($key) {
    global $conn;
    $stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['setting_value'];
    }
    return '';
}

function updateSetting($key, $value) {
    global $conn;
    // Check if exists
    $check = $conn->query("SELECT id FROM settings WHERE setting_key = '$key'");
    if ($check->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)");
        $stmt->bind_param("ss", $key, $value);
    } else {
        $stmt = $conn->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
        $stmt->bind_param("ss", $value, $key);
    }
    return $stmt->execute();
}

// Base URL
define('BASE_URL', '/');
define('UPLOAD_PATH', __DIR__ . '/uploads/');
?>
