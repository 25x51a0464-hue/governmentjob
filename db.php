<?php
// db.php - Database configuration and connection handler
// For Electronic Water Recycling System

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Change for production
define('DB_PASS', '');            // Add your MySQL password
define('DB_NAME', 'water_recycling_db');

// Enable error reporting for development (disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Create connection function
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to UTF-8
    $conn->set_charset("utf8mb4");
    
    return $conn;
}

// Initialize database tables (run once during setup)
function initDatabase() {
    $conn = getConnection();
    
    // SQL for users table
    $sql_users = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        full_name VARCHAR(100),
        country VARCHAR(100),
        user_type ENUM('advocate', 'researcher', 'policy_maker', 'general') DEFAULT 'general',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_login TIMESTAMP NULL,
        is_active BOOLEAN DEFAULT TRUE,
        INDEX idx_email (email),
        INDEX idx_username (username)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // SQL for contact_messages table
    $sql_messages = "
    CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        subject VARCHAR(200),
        message TEXT NOT NULL,
        status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
        ip_address VARCHAR(45),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_email (email),
        INDEX idx_status (status),
        INDEX idx_created (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // SQL for water_recycling_projects table
    $sql_projects = "
    CREATE TABLE IF NOT EXISTS water_recycling_projects (
        id INT AUTO_INCREMENT PRIMARY KEY,
        project_name VARCHAR(200) NOT NULL,
        country VARCHAR(100) NOT NULL,
        city VARCHAR(100),
        technology_type VARCHAR(100),
        capacity_liters_per_day INT,
        is_electronic BOOLEAN DEFAULT FALSE,
        status ENUM('planning', 'construction', 'operational', 'underdeveloped') DEFAULT 'underdeveloped',
        installed_date DATE,
        last_maintenance DATE,
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_country (country),
        INDEX idx_status (status),
        INDEX idx_technology (technology_type)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // SQL for user_activities table (analytics)
    $sql_activities = "
    CREATE TABLE IF NOT EXISTS user_activities (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        activity_type VARCHAR(50),
        page_visited VARCHAR(255),
        ip_address VARCHAR(45),
        user_agent TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
        INDEX idx_user (user_id),
        INDEX idx_activity (activity_type),
        INDEX idx_created (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // SQL for newsletter_subscribers
    $sql_newsletter = "
    CREATE TABLE IF NOT EXISTS newsletter_subscribers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(100) UNIQUE NOT NULL,
        subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        is_active BOOLEAN DEFAULT TRUE,
        UNIQUE KEY unique_email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    // Execute all table creations
    $tables = [$sql_users, $sql_messages, $sql_projects, $sql_activities, $sql_newsletter];
    $success = true;
    
    foreach ($tables as $sql) {
        if (!$conn->query($sql)) {
            echo "Error creating table: " . $conn->error . "<br>";
            $success = false;
        }
    }
    
    // Insert sample data only if tables are empty
    $check = $conn->query("SELECT COUNT(*) as count FROM users");
    if ($check && $check->fetch_assoc()['count'] == 0) {
        // Insert default admin user (password: admin123)
        $admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
        $conn->query("INSERT INTO users (username, email, password_hash, full_name, user_type) VALUES 
            ('admin', 'admin@aquarecycle.org', '$admin_pass', 'System Administrator', 'policy_maker')");
        
        // Insert sample project data showing underdeveloped status
        $conn->query("INSERT INTO water_recycling_projects (project_name, country, technology_type, capacity_liters_per_day, is_electronic, status) VALUES 
            ('Metro Water Recovery', 'India', 'Membrane Filtration', 500000, 0, 'underdeveloped'),
            ('Lagos Smart Recycling', 'Nigeria', 'IoT Sensors', 250000, 0, 'planning'),
            ('Cairo Electronic Plant', 'Egypt', 'Automated Control', 1000000, 0, 'underdeveloped'),
            ('Jakarta Water Hub', 'Indonesia', 'Basic Filtration', 300000, 0, 'operational'),
            ('Singapore NEWater', 'Singapore', 'Advanced Electronic', 2000000, 1, 'operational')");
        
        // Insert sample contact message
        $conn->query("INSERT INTO contact_messages (name, email, subject, message, status) VALUES 
            ('Test User', 'test@example.com', 'Underdeveloped Systems', 'Why are electronic recycling systems not widely adopted?', 'unread')");
    }
    
    $conn->close();
    return $success;
}

// Function to check if database exists, if not create it
function ensureDatabase() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Create database if not exists
    $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
    if (!$conn->query($sql)) {
        die("Error creating database: " . $conn->error);
    }
    
    $conn->select_db(DB_NAME);
    $conn->close();
    
    // Initialize tables
    initDatabase();
}

// Call this once during setup
// ensureDatabase();  // Uncomment for first-time setup

// Simple user functions
function registerUser($username, $email, $password, $full_name = '', $country = '') {
    $conn = getConnection();
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash, full_name, country) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $email, $hashed_password, $full_name, $country);
    
    $result = $stmt->execute();
    $conn->close();
    
    return $result;
}

function loginUser($username, $password) {
    $conn = getConnection();
    
    $stmt = $conn->prepare("SELECT id, username, email, password_hash, user_type FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password_hash'])) {
            // Update last login time
            $update = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $update->bind_param("i", $user['id']);
            $update->execute();
            
            $conn->close();
            return $user;
        }
    }
    
    $conn->close();
    return false;
}

function saveContactMessage($name, $email, $subject, $message, $ip = '') {
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message, ip_address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $subject, $message, $ip);
    $result = $stmt->execute();
    $conn->close();
    return $result;
}

function logActivity($user_id, $activity_type, $page_visited) {
    $conn = getConnection();
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    $stmt = $conn->prepare("INSERT INTO user_activities (user_id, activity_type, page_visited, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $user_id, $activity_type, $page_visited, $ip, $user_agent);
    $stmt->execute();
    $conn->close();
}

function getProjectStats() {
    $conn = getConnection();
    
    $stats = [];
    
    // Total projects by status
    $result = $conn->query("SELECT status, COUNT(*) as count FROM water_recycling_projects GROUP BY status");
    while($row = $result->fetch_assoc()) {
        $stats['status'][$row['status']] = $row['count'];
    }
    
    // Electronic vs Non-electronic
    $result = $conn->query("SELECT is_electronic, COUNT(*) as count FROM water_recycling_projects GROUP BY is_electronic");
    while($row = $result->fetch_assoc()) {
        $stats['electronic'][$row['is_electronic'] ? 'electronic' : 'non_electronic'] = $row['count'];
    }
    
    $conn->close();
    return $stats;
}

// Run database setup (uncomment for first-time installation)
// ensureDatabase();
?>