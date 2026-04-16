<?php
// Database setup file - Run this once to create the required tables
include '../config.php';

// Create contacts table
$contactsSQL = "CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message LONGTEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX(created_at),
    INDEX(status)
)";

// Create quote requests table
$quotesSQL = "CREATE TABLE IF NOT EXISTS quote_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    company VARCHAR(255),
    service_type VARCHAR(255) NOT NULL,
    message LONGTEXT NOT NULL,
    status ENUM('pending', 'contacted', 'completed', 'declined') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX(created_at),
    INDEX(status)
)";

// Create customizable content table
$contentSQL = "CREATE TABLE IF NOT EXISTS page_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section_name VARCHAR(100) NOT NULL UNIQUE,
    section_title VARCHAR(255),
    section_description LONGTEXT,
    hero_title VARCHAR(500),
    hero_subtitle VARCHAR(500),
    about_text LONGTEXT,
    custom_data JSON,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX(section_name)
)";

// Create products table
$productsSQL = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(255) NOT NULL,
    product_description LONGTEXT,
    product_image VARCHAR(255),
    product_price DECIMAL(10, 2),
    product_category VARCHAR(100),
    is_active BOOLEAN DEFAULT 1,
    display_order INT DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX(is_active),
    INDEX(display_order)
)";

$aboutSliderSQL = "CREATE TABLE IF NOT EXISTS about_slider_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(255) NOT NULL,
    image_caption VARCHAR(255) NULL,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX(is_active),
    INDEX(display_order)
)";

// Execute SQL statements
if ($conn->query($contactsSQL) === TRUE) {
    echo "Contacts table created successfully or already exists.<br>";
} else {
    echo "Error creating contacts table: " . $conn->error . "<br>";
}

if ($conn->query($quotesSQL) === TRUE) {
    echo "Quote requests table created successfully or already exists.<br>";
} else {
    echo "Error creating quote requests table: " . $conn->error . "<br>";
}

if ($conn->query($contentSQL) === TRUE) {
    echo "Page content table created successfully or already exists.<br>";
} else {
    echo "Error creating page content table: " . $conn->error . "<br>";
}

if ($conn->query($productsSQL) === TRUE) {
    echo "Products table created successfully or already exists.<br>";
} else {
    echo "Error creating products table: " . $conn->error . "<br>";
}

if ($conn->query($aboutSliderSQL) === TRUE) {
    echo "About slider table created successfully or already exists.<br>";
} else {
    echo "Error creating about slider table: " . $conn->error . "<br>";
}

echo "Database setup complete!";
$conn->close();
?>
