<?php 
require_once 'includes/init.php';

// Handle analysis submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_analysis'])) {
    $face_shape = $_POST['face_shape'] ?? '';
    $skin_tone = $_POST['skin_tone'] ?? '';
    $colors = $_POST['recommended_colors'] ?? '[]';
    
    if ($face_shape && $skin_tone) {
        saveAnalysisResult($conn, $_SESSION['user_id'], $face_shape, $skin_tone, $colors);
        $success_message = "Analysis results saved successfully!";
    }
}

$page_title = 'Face Analysis - Technical Textiles Support';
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
    
    <main class="analysis-container">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Face Analysis</h1>
                <p class="page-subtitle">Advanced AI-powered facial analysis for personalized fashion recommendations</p>
            </div>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <div class="analysis-interface">
                <div class="camera-section">
                    <div class="camera-container">
                        <video id="camera-feed" class="camera-video" autoplay muted playsinline></video>
                        <canvas id="analysis-overlay" class="analysis-canvas"></canvas>
                        <div class="camera-controls">
                            <button id="start-camera" class="btn btn-primary">Start Camera</button>
                            <button id="capture-photo" class="btn btn-secondary" disabled>Capture & Analyze</button>
                            <button id="stop-camera" class="btn btn-outline" disabled>Stop Camera</button>
                        </div>
                        <div class="camera-status" id="camera-status">Ready to start analysis</div>
                    </div>
                </div>

                <div class="analysis-results">
                    <div class="results-header">
                        <h3>Analysis Results</h3>
                        <div class="analysis-status" id="analysis-status">Waiting for analysis...</div>
                    </div>
                    
                    <div class="analysis-data" id="analysis-data">
                        <div class="result-card">
                            <h4>Face Shape Detection</h4>
                            <div class="result-content" id="face-shape-result">
                                <p>Click "Capture & Analyze" to begin face shape detection</p>
                            </div>
                        </div>
                        
                        <div class="result-card">
                            <h4>Skin Tone Analysis</h4>
                            <div class="result-content" id="skin-tone-result">
                                <p>Skin tone analysis will appear here after capture</p>
                            </div>
                        </div>
                        
                        <div class="result-card">
                            <h4>Recommended Colors</h4>
                            <div class="color-palette" id="recommended-colors">
                                <div class="color-preview-grid"></div>
                            </div>
                        </div>

                        <div class="result-card">
                            <h4>Style Suggestions</h4>
                            <div class="style-suggestions" id="style-suggestions">
                                <p>Personalized style recommendations will be generated based on your analysis</p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" class="save-analysis-form" style="display: none;" id="save-form">
                        <input type="hidden" name="face_shape" id="face-shape-input">
                        <input type="hidden" name="skin_tone" id="skin-tone-input">
                        <input type="hidden" name="recommended_colors" id="recommended-colors-input">
                        <button type="submit" name="save_analysis" class="btn btn-success">Save Analysis Results</button>
                    </form>
                </div>
            </div>

            <div class="tips-section">
                <h3>Analysis Tips</h3>
                <div class="tips-grid">
                    <div class="tip-item">
                        <div class="tip-icon">💡</div>
                        <div class="tip-content">
                            <h4>Good Lighting</h4>
                            <p>Ensure you're in well-lit area with natural light for best results</p>
                        </div>
                    </div>
                    <div class="tip-item">
                        <div class="tip-icon">📱</div>
                        <div class="tip-content">
                            <h4>Face Position</h4>
                            <p>Keep your face centered and look directly at the camera</p>
                        </div>
                    </div>
                    <div class="tip-item">
                        <div class="tip-icon">✨</div>
                        <div class="tip-content">
                            <h4>No Makeup</h4>
                            <p>For accurate skin tone analysis, minimal makeup works best</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/camera.js"></script>
</body>
</html>