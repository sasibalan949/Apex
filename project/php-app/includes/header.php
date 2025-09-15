<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<header class="navbar">
    <div class="container">
        <div class="nav-brand">
            <a href="index.php" class="brand-link">
                <span class="brand-icon">🧵</span>
                <span class="brand-text">Technical Textiles</span>
            </a>
        </div>
        <nav class="nav-menu">
            <a href="index.php" class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Home</a>
            <a href="face-analysis.php" class="nav-link <?php echo $current_page == 'face-analysis.php' ? 'active' : ''; ?>">Face Analysis</a>
            <a href="color-recommendations.php" class="nav-link <?php echo $current_page == 'color-recommendations.php' ? 'active' : ''; ?>">Colors</a>
            <a href="design-suggestions.php" class="nav-link <?php echo $current_page == 'design-suggestions.php' ? 'active' : ''; ?>">Designs</a>
            <a href="style-profile.php" class="nav-link <?php echo $current_page == 'style-profile.php' ? 'active' : ''; ?>">Profile</a>
            <a href="textile-library.php" class="nav-link <?php echo $current_page == 'textile-library.php' ? 'active' : ''; ?>">Library</a>
            <a href="consultation-dashboard.php" class="nav-link <?php echo $current_page == 'consultation-dashboard.php' ? 'active' : ''; ?>">Dashboard</a>
            <a href="about.php" class="nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?>">About</a>
        </nav>
        <button class="nav-toggle" onclick="toggleMobileMenu()">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>