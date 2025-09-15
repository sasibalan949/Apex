<?php
// Database Configuration and Setup
class Database {
    private $host = 'localhost';
    private $db_name = 'technical_textiles_db';
    private $username = 'root';  // Change as needed
    private $password = '';      // Change as needed
    private $conn = null;
    
    public function getConnection() {
        try {
            // First connect to MySQL server without specifying database
            $this->conn = new PDO("mysql:host=" . $this->host, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Create database if it doesn't exist
            $this->createDatabaseIfNotExists();
            
            // Now connect to the specific database
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Create tables if they don't exist
            $this->createTablesIfNotExist();
            
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
    
    private function createDatabaseIfNotExists() {
        $sql = "CREATE DATABASE IF NOT EXISTS " . $this->db_name . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
        $this->conn->exec($sql);
    }
    
    private function createTablesIfNotExist() {
        // Users table
        $sql_users = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255),
            age INT,
            style_preference VARCHAR(50),
            color_preference VARCHAR(50),
            occasion_focus VARCHAR(50),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";
        
        // Face analyses table
        $sql_analyses = "CREATE TABLE IF NOT EXISTS face_analyses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT DEFAULT 1,
            face_shape VARCHAR(50),
            skin_tone VARCHAR(50),
            recommended_colors JSON,
            confidence_score DECIMAL(3,2) DEFAULT 0.85,
            analysis_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )";
        
        // Consultations table
        $sql_consultations = "CREATE TABLE IF NOT EXISTS consultations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT DEFAULT 1,
            client_name VARCHAR(100),
            consultation_type ENUM('Face Analysis', 'Color Consultation', 'Design Review') NOT NULL,
            status ENUM('Completed', 'In Progress', 'Pending', 'Cancelled') DEFAULT 'Pending',
            notes TEXT,
            consultation_date DATE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )";
        
        // Textiles table
        $sql_textiles = "CREATE TABLE IF NOT EXISTS textiles (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            category ENUM('Cotton', 'Silk', 'Wool', 'Synthetic', 'Blends') NOT NULL,
            subcategory VARCHAR(50),
            properties JSON,
            description TEXT,
            care_instructions TEXT,
            price_range VARCHAR(50),
            availability ENUM('Available', 'Limited', 'Out of Stock') DEFAULT 'Available',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        // Design patterns table
        $sql_patterns = "CREATE TABLE IF NOT EXISTS design_patterns (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            pattern_type ENUM('floral', 'geometric', 'abstract', 'tribal', 'solid') NOT NULL,
            style ENUM('minimalist', 'bohemian', 'classic', 'modern') NOT NULL,
            occasion ENUM('formal', 'casual', 'party', 'business') NOT NULL,
            color_palette JSON,
            description TEXT,
            popularity_score INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        // Color recommendations table
        $sql_colors = "CREATE TABLE IF NOT EXISTS color_recommendations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT DEFAULT 1,
            color_hex VARCHAR(7) NOT NULL,
            color_name VARCHAR(50),
            color_category ENUM('warm', 'cool', 'neutral') NOT NULL,
            recommendation_strength ENUM('high', 'medium', 'low') DEFAULT 'medium',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )";
        
        // User preferences table
        $sql_preferences = "CREATE TABLE IF NOT EXISTS user_preferences (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT DEFAULT 1,
            preference_type ENUM('style', 'color', 'pattern', 'occasion') NOT NULL,
            preference_value VARCHAR(100) NOT NULL,
            priority INT DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )";
        
        // Execute all table creation queries
        $this->conn->exec($sql_users);
        $this->conn->exec($sql_analyses);
        $this->conn->exec($sql_consultations);
        $this->conn->exec($sql_textiles);
        $this->conn->exec($sql_patterns);
        $this->conn->exec($sql_colors);
        $this->conn->exec($sql_preferences);
        
        // Insert default data if tables are empty
        $this->insertDefaultData();
    }
    
    private function insertDefaultData() {
        // Check if default user exists
        $check_user = $this->conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
        if ($check_user == 0) {
            $sql = "INSERT INTO users (name, email, age, style_preference, color_preference, occasion_focus) VALUES
                    ('Default User', 'user@example.com', 25, 'modern', 'warm', 'business')";
            $this->conn->exec($sql);
        }
        
        // Insert sample textiles
        $check_textiles = $this->conn->query("SELECT COUNT(*) FROM textiles")->fetchColumn();
        if ($check_textiles == 0) {
            $sql = "INSERT INTO textiles (name, category, subcategory, properties, description, care_instructions, price_range) VALUES
                    ('Organic Cotton', 'Cotton', 'Organic', '{\"breathability\": \"high\", \"durability\": \"high\", \"softness\": \"high\"}', 'Premium organic cotton fabric perfect for everyday wear', 'Machine wash cold, tumble dry low', '$15-25/yard'),
                    ('Mulberry Silk', 'Silk', 'Mulberry', '{\"luxury\": \"high\", \"drape\": \"excellent\", \"sheen\": \"high\"}', 'High-quality silk with natural sheen and elegant drape', 'Dry clean only or hand wash cold', '$45-80/yard'),
                    ('Merino Wool', 'Wool', 'Merino', '{\"warmth\": \"high\", \"softness\": \"high\", \"moisture_wicking\": \"excellent\"}', 'Fine wool perfect for both casual and formal wear', 'Hand wash or dry clean', '$35-60/yard'),
                    ('Premium Polyester', 'Synthetic', 'Polyester', '{\"wrinkle_resistance\": \"high\", \"durability\": \"excellent\", \"easy_care\": \"high\"}', 'Modern synthetic fabric with excellent performance properties', 'Machine wash warm, tumble dry medium', '$8-15/yard')";
            $this->conn->exec($sql);
        }
        
        // Insert sample design patterns
        $check_patterns = $this->conn->query("SELECT COUNT(*) FROM design_patterns")->fetchColumn();
        if ($check_patterns == 0) {
            $sql = "INSERT INTO design_patterns (name, pattern_type, style, occasion, color_palette, description) VALUES
                    ('Spring Florals', 'floral', 'bohemian', 'casual', '[\"#FFB6C1\", \"#98FB98\", \"#F0E68C\", \"#DDA0DD\"]', 'Delicate spring flowers in soft pastel colors'),
                    ('Corporate Stripes', 'geometric', 'modern', 'business', '[\"#1E293B\", \"#64748B\", \"#E2E8F0\", \"#FFFFFF\"]', 'Clean geometric lines perfect for professional settings'),
                    ('Evening Elegance', 'abstract', 'minimalist', 'formal', '[\"#2D3748\", \"#4A5568\", \"#718096\", \"#A0AEC0\"]', 'Sophisticated abstract patterns for formal occasions'),
                    ('Festival Vibes', 'tribal', 'bohemian', 'party', '[\"#F56500\", \"#FF6B6B\", \"#4ECDC4\", \"#45B7D1\"]', 'Bold tribal patterns with vibrant colors')";
            $this->conn->exec($sql);
        }
        
        // Insert sample consultations
        $check_consultations = $this->conn->query("SELECT COUNT(*) FROM consultations")->fetchColumn();
        if ($check_consultations == 0) {
            $sql = "INSERT INTO consultations (client_name, consultation_type, status, consultation_date, notes) VALUES
                    ('Sarah Johnson', 'Face Analysis', 'Completed', '2025-01-15', 'Excellent session with great color recommendations'),
                    ('Michael Chen', 'Color Consultation', 'In Progress', '2025-01-14', 'Working on warm tone palette selection'),
                    ('Emma Williams', 'Design Review', 'Completed', '2025-01-13', 'Modern geometric patterns selected successfully')";
            $this->conn->exec($sql);
        }
    }
}
?>