<?php 
require_once 'includes/init.php';

// Get color palette preference
$palette_type = $_GET['palette'] ?? 'warm';

// Color palette data
$color_palettes = [
    'warm' => [
        ['name' => 'Sunset Orange', 'hex' => '#F59E0B', 'description' => 'Perfect for autumn and confident statements'],
        ['name' => 'Coral Blush', 'hex' => '#FB7185', 'description' => 'Elegant and feminine, great for evening wear'],
        ['name' => 'Golden Amber', 'hex' => '#F97316', 'description' => 'Rich and luxurious, ideal for formal occasions'],
        ['name' => 'Warm Terracotta', 'hex' => '#EA580C', 'description' => 'Earthy and sophisticated, perfect for business wear']
    ],
    'cool' => [
        ['name' => 'Ocean Blue', 'hex' => '#3B82F6', 'description' => 'Classic and professional, suitable for all occasions'],
        ['name' => 'Lavender Mist', 'hex' => '#8B5CF6', 'description' => 'Soft and romantic, perfect for spring fashion'],
        ['name' => 'Emerald Green', 'hex' => '#10B981', 'description' => 'Bold and refreshing, excellent for statement pieces'],
        ['name' => 'Arctic Teal', 'hex' => '#06B6D4', 'description' => 'Modern and crisp, ideal for contemporary styles']
    ],
    'neutral' => [
        ['name' => 'Charcoal Gray', 'hex' => '#374151', 'description' => 'Timeless and versatile, perfect for any wardrobe'],
        ['name' => 'Warm Beige', 'hex' => '#D6D3D1', 'description' => 'Soft and elegant, great for layering'],
        ['name' => 'Deep Navy', 'hex' => '#1E293B', 'description' => 'Classic alternative to black, always sophisticated'],
        ['name' => 'Mushroom Brown', 'hex' => '#78716C', 'description' => 'Rich and earthy, perfect for autumn fashion']
    ]
];

$current_colors = $color_palettes[$palette_type] ?? $color_palettes['warm'];
$page_title = 'Color Recommendations - Technical Textiles Support';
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
    
    <main class="colors-container">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Color Recommendations</h1>
                <p class="page-subtitle">Personalized color palette based on your skin tone analysis</p>
            </div>

            <div class="palette-selector">
                <div class="palette-tabs">
                    <a href="?palette=warm" class="palette-tab <?php echo $palette_type === 'warm' ? 'active' : ''; ?>">
                        Warm Tones
                    </a>
                    <a href="?palette=cool" class="palette-tab <?php echo $palette_type === 'cool' ? 'active' : ''; ?>">
                        Cool Tones
                    </a>
                    <a href="?palette=neutral" class="palette-tab <?php echo $palette_type === 'neutral' ? 'active' : ''; ?>">
                        Neutral Tones
                    </a>
                </div>
            </div>

            <div class="color-showcase">
                <div class="color-grid">
                    <?php foreach ($current_colors as $index => $color): ?>
                    <div class="color-card" data-color="<?php echo $color['hex']; ?>">
                        <div class="color-preview" style="background-color: <?php echo $color['hex']; ?>"></div>
                        <div class="color-info">
                            <h4 class="color-name"><?php echo $color['name']; ?></h4>
                            <p class="color-code"><?php echo $color['hex']; ?></p>
                            <p class="color-description"><?php echo $color['description']; ?></p>
                            <div class="color-actions">
                                <button class="btn btn-sm btn-outline" onclick="copyColor('<?php echo $color['hex']; ?>')">Copy Code</button>
                                <button class="btn btn-sm btn-primary" onclick="viewOutfits('<?php echo $color['hex']; ?>')">View Outfits</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="outfit-suggestions" id="outfit-suggestions">
                <h3>Outfit Combinations</h3>
                <div class="outfit-grid">
                    <div class="outfit-card">
                        <div class="outfit-colors">
                            <div class="outfit-color" style="background-color: <?php echo $current_colors[0]['hex']; ?>"></div>
                            <div class="outfit-color" style="background-color: <?php echo $current_colors[1]['hex']; ?>"></div>
                            <div class="outfit-color" style="background-color: #FFFFFF"></div>
                        </div>
                        <div class="outfit-details">
                            <h4>Professional Ensemble</h4>
                            <p>Perfect color combination for business meetings and formal occasions</p>
                        </div>
                    </div>
                    <div class="outfit-card">
                        <div class="outfit-colors">
                            <div class="outfit-color" style="background-color: <?php echo $current_colors[2]['hex']; ?>"></div>
                            <div class="outfit-color" style="background-color: <?php echo $current_colors[3]['hex']; ?>"></div>
                            <div class="outfit-color" style="background-color: #F8FAFC"></div>
                        </div>
                        <div class="outfit-details">
                            <h4>Casual Chic</h4>
                            <p>Elegant yet comfortable styling for everyday activities</p>
                        </div>
                    </div>
                    <div class="outfit-card">
                        <div class="outfit-colors">
                            <div class="outfit-color" style="background-color: <?php echo $current_colors[1]['hex']; ?>"></div>
                            <div class="outfit-color" style="background-color: <?php echo $current_colors[2]['hex']; ?>"></div>
                            <div class="outfit-color" style="background-color: #000000"></div>
                        </div>
                        <div class="outfit-details">
                            <h4>Evening Glamour</h4>
                            <p>Sophisticated color pairing for special events and parties</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="color-theory-section">
                <h3>Color Theory for <?php echo ucfirst($palette_type); ?> Tones</h3>
                <div class="theory-content">
                    <?php if ($palette_type === 'warm'): ?>
                        <p>Warm colors contain yellow, orange, or red undertones and create energetic, inviting impressions. They work beautifully with golden and peachy skin undertones.</p>
                    <?php elseif ($palette_type === 'cool'): ?>
                        <p>Cool colors contain blue, green, or purple undertones and create calm, sophisticated impressions. They complement pink and blue skin undertones perfectly.</p>
                    <?php else: ?>
                        <p>Neutral colors provide versatile bases that work with any skin tone. They're perfect for building a timeless wardrobe foundation.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/colors.js"></script>
</body>
</html>