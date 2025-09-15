<?php
// Initialize application
session_start();
require_once __DIR__ . '/../config/database.php';

// Create database connection
$database = new Database();
$conn = $database->getConnection();

// Set default user session if not exists
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
}

// Utility functions
function getUserData($conn, $user_id) {
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function saveAnalysisResult($conn, $user_id, $face_shape, $skin_tone, $colors) {
    $sql = "INSERT INTO face_analyses (user_id, face_shape, skin_tone, recommended_colors) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$user_id, $face_shape, $skin_tone, json_encode($colors)]);
}

function getTextiles($conn, $category = null) {
    if ($category) {
        $sql = "SELECT * FROM textiles WHERE category = ? ORDER BY name";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$category]);
    } else {
        $sql = "SELECT * FROM textiles ORDER BY category, name";
        $stmt = $conn->query($sql);
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getDesignPatterns($conn, $filters = []) {
    $sql = "SELECT * FROM design_patterns WHERE 1=1";
    $params = [];
    
    if (!empty($filters['pattern'])) {
        $sql .= " AND pattern_type = ?";
        $params[] = $filters['pattern'];
    }
    if (!empty($filters['style'])) {
        $sql .= " AND style = ?";
        $params[] = $filters['style'];
    }
    if (!empty($filters['occasion'])) {
        $sql .= " AND occasion = ?";
        $params[] = $filters['occasion'];
    }
    
    $sql .= " ORDER BY popularity_score DESC, name";
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getConsultations($conn, $limit = 10) {
    $sql = "SELECT * FROM consultations ORDER BY consultation_date DESC, created_at DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getConsultationStats($conn) {
    $stats = [];
    
    // Total consultations
    $sql = "SELECT COUNT(*) as total FROM consultations";
    $stats['total_consultations'] = $conn->query($sql)->fetchColumn();
    
    // Face analyses
    $sql = "SELECT COUNT(*) as count FROM consultations WHERE consultation_type = 'Face Analysis'";
    $stats['face_analyses'] = $conn->query($sql)->fetchColumn();
    
    // Design consultations
    $sql = "SELECT COUNT(*) as count FROM consultations WHERE consultation_type = 'Design Review'";
    $stats['design_consultations'] = $conn->query($sql)->fetchColumn();
    
    // Average satisfaction (simulated)
    $stats['satisfaction_score'] = 4.8;
    
    return $stats;
}
?>