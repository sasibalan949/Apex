<?php 
require_once 'includes/init.php';

// Handle search and category filter
$search_term = $_GET['search'] ?? '';
$category_filter = $_GET['category'] ?? '';

// Get textiles with filters
$textiles = getTextiles($conn, $category_filter);

// Filter by search term if provided
if ($search_term) {
    $textiles = array_filter($textiles, function($textile) use ($search_term) {
        return stripos($textile['name'], $search_term) !== false || 
               stripos($textile['description'], $search_term) !== false;
    });
}

$categories = ['Cotton', 'Silk', 'Wool', 'Synthetic', 'Blends'];
$page_title = 'Textile Library - Technical Textiles Support';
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
    
    <main class="library-container">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Textile Library</h1>
                <p class="page-subtitle">Comprehensive database of fabrics, materials, and their properties</p>
            </div>

            <div class="library-search">
                <form method="GET" class="search-form">
                    <div class="search-group">
                        <input type="text" name="search" placeholder="Search textiles..." 
                               value="<?php echo htmlspecialchars($search_term); ?>" class="search-input">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </div>
                </form>
                
                <div class="category-filters">
                    <a href="?<?php echo $search_term ? 'search=' . urlencode($search_term) : ''; ?>" 
                       class="category-btn <?php echo empty($category_filter) ? 'active' : ''; ?>">All Categories</a>
                    <?php foreach ($categories as $category): ?>
                        <a href="?category=<?php echo urlencode($category); ?><?php echo $search_term ? '&search=' . urlencode($search_term) : ''; ?>" 
                           class="category-btn <?php echo $category_filter === $category ? 'active' : ''; ?>">
                            <?php echo $category; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="textile-grid">
                <?php if (empty($textiles)): ?>
                    <div class="no-results">
                        <p>No textiles found matching your criteria. Try adjusting your search or filters.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($textiles as $textile): ?>
                    <div class="textile-card" data-category="<?php echo strtolower($textile['category']); ?>">
                        <div class="textile-image">
                            <div class="fabric-sample <?php echo strtolower(str_replace(' ', '-', $textile['name'])); ?>"></div>
                            <div class="textile-overlay">
                                <button class="btn btn-sm btn-primary" onclick="viewTextileDetails(<?php echo $textile['id']; ?>)">
                                    View Details
                                </button>
                            </div>
                        </div>
                        <div class="textile-info">
                            <h4><?php echo htmlspecialchars($textile['name']); ?></h4>
                            <p class="textile-category"><?php echo htmlspecialchars($textile['category']); ?>
                                <?php if ($textile['subcategory']): ?>
                                    - <?php echo htmlspecialchars($textile['subcategory']); ?>
                                <?php endif; ?>
                            </p>
                            <p class="textile-description"><?php echo htmlspecialchars(substr($textile['description'], 0, 100) . '...'); ?></p>
                            
                            <?php if ($textile['properties']): ?>
                                <div class="textile-properties">
                                    <?php 
                                    $properties = json_decode($textile['properties'], true);
                                    if ($properties):
                                        foreach (array_slice($properties, 0, 3) as $key => $value):
                                    ?>
                                        <span class="property"><?php echo ucfirst(str_replace('_', ' ', $key)); ?>: <?php echo $value; ?></span>
                                    <?php endforeach; endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="textile-footer">
                                <div class="price-range"><?php echo htmlspecialchars($textile['price_range'] ?? 'Price on request'); ?></div>
                                <div class="availability status-<?php echo strtolower(str_replace(' ', '-', $textile['availability'])); ?>">
                                    <?php echo htmlspecialchars($textile['availability']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="textile-guide">
                <h3>Textile Selection Guide</h3>
                <div class="guide-grid">
                    <div class="guide-card">
                        <h4>For Beginners</h4>
                        <ul>
                            <li>Cotton: Easy care, breathable, versatile</li>
                            <li>Polyester: Durable, wrinkle-resistant, affordable</li>
                            <li>Cotton blends: Best of both worlds</li>
                        </ul>
                    </div>
                    <div class="guide-card">
                        <h4>For Luxury</h4>
                        <ul>
                            <li>Silk: Elegant drape, natural sheen</li>
                            <li>Cashmere: Ultimate softness and warmth</li>
                            <li>Linen: Sophisticated, natural texture</li>
                        </ul>
                    </div>
                    <div class="guide-card">
                        <h4>For Performance</h4>
                        <ul>
                            <li>Merino wool: Temperature regulation</li>
                            <li>Technical synthetics: Moisture-wicking</li>
                            <li>Bamboo: Antibacterial, eco-friendly</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Textile Details Modal -->
    <div class="textile-modal" id="textile-modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-title">Textile Details</h3>
                <button class="modal-close" onclick="closeTextileModal()">&times;</button>
            </div>
            <div class="modal-body" id="modal-body">
                <!-- Details will be loaded here -->
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/library.js"></script>
</body>
</html>