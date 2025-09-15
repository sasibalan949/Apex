<?php 
require_once 'includes/init.php';
$page_title = 'Technical Textiles Support - Home';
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
    
    <main class="home-container">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="hero-content">
                    <h1 class="hero-title">Technical Textiles Support</h1>
                    <p class="hero-subtitle">AI-Powered Fashion Consultation with Advanced Face Analysis</p>
                    <div class="hero-actions">
                        <a href="face-analysis.php" class="btn btn-primary">Start Face Analysis</a>
                        <a href="color-recommendations.php" class="btn btn-secondary">View Color Palette</a>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="feature-preview">
                        <div class="camera-preview"></div>
                        <div class="analysis-overlay"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section">
            <div class="container">
                <h2 class="section-title">Professional Features</h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">📷</div>
                        <h3>Face Analysis</h3>
                        <p>Advanced camera-based facial analysis for personalized fashion recommendations</p>
                        <a href="face-analysis.php" class="btn btn-outline">Try Analysis</a>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🎨</div>
                        <h3>Color Matching</h3>
                        <p>Intelligent color palette recommendations based on skin tone analysis</p>
                        <a href="color-recommendations.php" class="btn btn-outline">View Colors</a>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">👗</div>
                        <h3>Design Library</h3>
                        <p>Comprehensive textile and design pattern database for professionals</p>
                        <a href="design-suggestions.php" class="btn btn-outline">Browse Designs</a>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📊</div>
                        <h3>Professional Dashboard</h3>
                        <p>Complete consultation management and client analytics system</p>
                        <a href="consultation-dashboard.php" class="btn btn-outline">View Dashboard</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="stats-section">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Satisfied Clients</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">1000+</div>
                        <div class="stat-label">Color Analyses</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">200+</div>
                        <div class="stat-label">Design Patterns</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">4.9★</div>
                        <div class="stat-label">Client Rating</div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>