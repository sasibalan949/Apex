<?php 
require_once 'includes/init.php';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? '';
    $style_preference = $_POST['style_preference'] ?? '';
    $color_preference = $_POST['color_preference'] ?? '';
    $occasion_focus = $_POST['occasion_focus'] ?? '';
    
    // Update user profile
    $sql = "UPDATE users SET name = ?, age = ?, style_preference = ?, color_preference = ?, occasion_focus = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$name, $age, $style_preference, $color_preference, $occasion_focus, $_SESSION['user_id']]);
    
    $success_message = "Profile updated successfully!";
}

// Get user data
$user = getUserData($conn, $_SESSION['user_id']);

// Get user's analysis history
$sql = "SELECT * FROM face_analyses WHERE user_id = ? ORDER BY analysis_date DESC LIMIT 10";
$stmt = $conn->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$analysis_history = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Style Profile - Technical Textiles Support';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="profile-container">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Style Profile</h1>
                <p class="page-subtitle">Manage your personal style preferences and consultation history</p>
            </div>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <div class="profile-layout">
                <div class="profile-form-section">
                    <h3>Personal Information</h3>
                    <form method="POST" class="profile-form">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label for="age">Age</label>
                            <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($user['age'] ?? ''); ?>" class="form-input" min="16" max="100">
                        </div>

                        <div class="form-group">
                            <label for="style_preference">Style Preference</label>
                            <select id="style_preference" name="style_preference" class="form-select">
                                <option value="">Select Style</option>
                                <option value="minimalist" <?php echo ($user['style_preference'] ?? '') === 'minimalist' ? 'selected' : ''; ?>>Minimalist</option>
                                <option value="bohemian" <?php echo ($user['style_preference'] ?? '') === 'bohemian' ? 'selected' : ''; ?>>Bohemian</option>
                                <option value="classic" <?php echo ($user['style_preference'] ?? '') === 'classic' ? 'selected' : ''; ?>>Classic</option>
                                <option value="modern" <?php echo ($user['style_preference'] ?? '') === 'modern' ? 'selected' : ''; ?>>Modern</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="color_preference">Color Preference</label>
                            <select id="color_preference" name="color_preference" class="form-select">
                                <option value="">Select Color Palette</option>
                                <option value="warm" <?php echo ($user['color_preference'] ?? '') === 'warm' ? 'selected' : ''; ?>>Warm Tones</option>
                                <option value="cool" <?php echo ($user['color_preference'] ?? '') === 'cool' ? 'selected' : ''; ?>>Cool Tones</option>
                                <option value="neutral" <?php echo ($user['color_preference'] ?? '') === 'neutral' ? 'selected' : ''; ?>>Neutral Tones</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="occasion_focus">Primary Occasion Focus</label>
                            <select id="occasion_focus" name="occasion_focus" class="form-select">
                                <option value="">Select Occasion</option>
                                <option value="business" <?php echo ($user['occasion_focus'] ?? '') === 'business' ? 'selected' : ''; ?>>Business & Professional</option>
                                <option value="casual" <?php echo ($user['occasion_focus'] ?? '') === 'casual' ? 'selected' : ''; ?>>Casual & Everyday</option>
                                <option value="formal" <?php echo ($user['occasion_focus'] ?? '') === 'formal' ? 'selected' : ''; ?>>Formal & Events</option>
                                <option value="party" <?php echo ($user['occasion_focus'] ?? '') === 'party' ? 'selected' : ''; ?>>Party & Social</option>
                            </select>
                        </div>

                        <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>

                <div class="profile-history-section">
                    <h3>Analysis History</h3>
                    <?php if (empty($analysis_history)): ?>
                        <div class="no-history">
                            <p>No analysis history yet. <a href="face-analysis.php">Start your first analysis</a></p>
                        </div>
                    <?php else: ?>
                        <div class="history-list">
                            <?php foreach ($analysis_history as $analysis): ?>
                            <div class="history-item">
                                <div class="history-date">
                                    <?php echo date('M j, Y', strtotime($analysis['analysis_date'])); ?>
                                </div>
                                <div class="history-details">
                                    <h4>Face Analysis Result</h4>
                                    <div class="analysis-summary">
                                        <?php if ($analysis['face_shape']): ?>
                                            <span class="analysis-tag">Shape: <?php echo htmlspecialchars($analysis['face_shape']); ?></span>
                                        <?php endif; ?>
                                        <?php if ($analysis['skin_tone']): ?>
                                            <span class="analysis-tag">Tone: <?php echo htmlspecialchars($analysis['skin_tone']); ?></span>
                                        <?php endif; ?>
                                        <?php if ($analysis['confidence_score']): ?>
                                            <span class="analysis-tag">Confidence: <?php echo number_format($analysis['confidence_score'] * 100, 0); ?>%</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="history-actions">
                                    <button class="btn btn-sm btn-outline" onclick="viewAnalysisDetails(<?php echo $analysis['id']; ?>)">View Details</button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="profile-recommendations">
                <h3>Personal Recommendations</h3>
                <div class="recommendations-grid">
                    <div class="recommendation-card">
                        <div class="recommendation-icon">🎨</div>
                        <div class="recommendation-content">
                            <h4>Color Palette</h4>
                            <p>Based on your preferences: <strong><?php echo ucfirst($user['color_preference'] ?? 'Not set'); ?></strong></p>
                            <a href="color-recommendations.php?palette=<?php echo $user['color_preference'] ?? 'warm'; ?>" class="btn btn-sm btn-outline">View Colors</a>
                        </div>
                    </div>
                    <div class="recommendation-card">
                        <div class="recommendation-icon">✨</div>
                        <div class="recommendation-content">
                            <h4>Style Guide</h4>
                            <p>Your style: <strong><?php echo ucfirst($user['style_preference'] ?? 'Not set'); ?></strong></p>
                            <a href="design-suggestions.php?style=<?php echo $user['style_preference'] ?? 'modern'; ?>" class="btn btn-sm btn-outline">Browse Designs</a>
                        </div>
                    </div>
                    <div class="recommendation-card">
                        <div class="recommendation-icon">👔</div>
                        <div class="recommendation-content">
                            <h4>Occasion Wear</h4>
                            <p>Focus area: <strong><?php echo ucfirst($user['occasion_focus'] ?? 'Not set'); ?></strong></p>
                            <a href="design-suggestions.php?occasion=<?php echo $user['occasion_focus'] ?? 'business'; ?>" class="btn btn-sm btn-outline">Get Suggestions</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/profile.js"></script>
</body>
</html>