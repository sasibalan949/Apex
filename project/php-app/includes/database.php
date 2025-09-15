<?php
// Database configuration
$db_host = 'localhost';
$db_name = 'technical_textiles';
$db_user = 'your_username';
$db_pass = 'your_password';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Database schema creation (run once)
function createTables($pdo) {
    $sql = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        age INT,
        style_preference VARCHAR(50),
        color_preference VARCHAR(50),
        occasion_focus VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS face_analyses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        face_shape VARCHAR(50),
        skin_tone VARCHAR(50),
        recommended_colors JSON,
        analysis_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    );

    CREATE TABLE IF NOT EXISTS consultations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        consultation_type VARCHAR(50),
        status VARCHAR(50),
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    );

    CREATE TABLE IF NOT EXISTS textiles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        category VARCHAR(50),
        properties JSON,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
    ";
    
    $pdo->exec($sql);
}

// Utility functions
function saveAnalysis($data) {
    global $pdo;
    $sql = "INSERT INTO face_analyses (user_id, face_shape, skin_tone, analysis_date) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$data['user_id'], $data['face_shape'], $data['skin_tone'], $data['analysis_date']]);
}

function getUserProfile($user_id) {
    global $pdo;
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function updateUserProfile($user_id, $data) {
    global $pdo;
    $sql = "UPDATE users SET name = ?, age = ?, style_preference = ?, color_preference = ?, occasion_focus = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$data['name'], $data['age'], $data['style_preference'], $data['color_preference'], $data['occasion_focus'], $user_id]);
}
?>