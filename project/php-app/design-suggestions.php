<?php 
require_once 'includes/init.php';

// Handle filters
$filters = [
    'pattern' => $_GET['pattern'] ?? '',
    'style' => $_GET['style'] ?? '',
    'occasion' => $_GET['occasion'] ?? ''
];

// Get filtered design patterns
$designs = getDesignPatterns($conn, $filters);

$page_title = 'Design Suggestions - Technical Textiles Support';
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
    
    <main class="designs-container">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Design Suggestions</h1>
                <p class="page-subtitle">Curated design recommendations tailored to your style preferences</p>
            </div>

            <div class="design-filters">
                <form method="GET" class="filters-form">
                    <div class="filter-group">
                        <label for="pattern">Pattern Type:</label>
                        <select name="pattern" id="pattern" class="filter-select">
                            <option value="">All Patterns</option>
                            <option value="floral" <?php echo $filters['pattern'] === 'floral' ? 'selected' : ''; ?>>Floral</option>
                            <option value="geometric" <?php echo $filters['pattern'] === 'geometric' ? 'selected' : ''; ?>>Geometric</option>
                            <option value="abstract" <?php echo $filters['pattern'] === 'abstract' ? 'selected' : ''; ?>>Abstract</option>
                            <option value="tribal" <?php echo $filters['pattern'] === 'tribal' ? 'selected' : ''; ?>>Tribal</option>
                            <option value="solid" <?php echo $filters['pattern'] === 'solid' ? 'selected' : ''; ?>>Solid</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="style">Style:</label>
                        <select name="style" id="style" class="filter-select">
                            <option value="">All Styles</option>
                            <option value="minimalist" <?php echo $filters['style'] === 'minimalist' ? 'selected' : ''; ?>>Minimalist</option>
                            <option value="bohemian" <?php echo $filters['style'] === 'bohemian' ? 'selected' : ''; ?>>Bohemian</option>
                            <option value="classic" <?php echo $filters['style'] === 'classic' ? 'selected' : ''; ?>>Classic</option>
                            <option value="modern" <?php echo $filters['style'] === 'modern' ? 'selected' : ''; ?>>Modern</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="occasion">Occasion:</label>
                        <select name="occasion" id="occasion" class="filter-select">
                            <option value="">All Occasions</option>
                            <option value="formal" <?php echo $filters['occasion'] === 'formal' ? 'selected' : ''; ?>>Formal</option>
                            <option value="casual" <?php echo $filters['occasion'] === 'casual' ? 'selected' : ''; ?>>Casual</option>
                            <option value="party" <?php echo $filters['occasion'] === 'party' ? 'selected' : ''; ?>>Party</option>
                            <option value="business" <?php echo $filters['occasion'] === 'business' ? 'selected' : ''; ?>>Business</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                </form>
            </div>

            <div class="design-gallery">
                <?php if (empty($designs)): ?>
                    <div class="no-results">
                        <p>No designs found matching your criteria. Try adjusting your filters.</p>
                    </div>
                <?php else: ?>
                    <div class="design-grid">
                        <?php foreach ($designs as $design): ?>
                        <div class="design-card" data-id="<?php echo $design['id']; ?>">
                            <div class="design-image">
                                <div class="pattern-preview <?php echo $design['pattern_type']; ?>-pattern"></div>
                                <div class="design-overlay">
                                    <button class="btn btn-sm btn-primary" onclick="viewDesign(<?php echo $design['id']; ?>)">View Details</button>
                                </div>
                            </div>
                            <div class="design-info">
                                <h4><?php echo htmlspecialchars($design['name']); ?></h4>
                                <p><?php echo htmlspecialchars($design['description']); ?></p>
                                <div class="design-tags">
                                    <span class="tag pattern-tag"><?php echo ucfirst($design['pattern_type']); ?></span>
                                    <span class="tag style-tag"><?php echo ucfirst($design['style']); ?></span>
                                    <span class="tag occasion-tag"><?php echo ucfirst($design['occasion']); ?></span>
                                </div>
                                <div class="design-actions">
                                    <button class="btn btn-sm btn-outline" onclick="saveToFavorites(<?php echo $design['id']; ?>)">
                                        Save to Favorites
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="design-inspiration">
                <h3>Design Inspiration</h3>
                <div class="inspiration-grid">
                    <div class="inspiration-card">
                        <h4>Seasonal Trends</h4>
                        <p>Stay updated with the latest fashion trends and seasonal color palettes that complement your personal style.</p>
                    </div>
                    <div class="inspiration-card">
                        <h4>Mix & Match</h4>
                        <p>Learn how to combine different patterns and textures to create unique, personalized fashion statements.</p>
                    </div>
                    <div class="inspiration-card">
                        <h4>Cultural Elements</h4>
                        <p>Explore how traditional patterns from different cultures can be incorporated into modern fashion design.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="design-modal" id="design-modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-title">Design Details</h3>
                <button class="modal-close" onclick="closeDesignModal()">&times;</button>
            </div>
            <div class="modal-body" id="modal-body">
                <!-- Design details will be loaded here -->
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/designs.js"></script>
</body>
</html>