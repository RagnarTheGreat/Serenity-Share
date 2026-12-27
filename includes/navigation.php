<?php
/**
 * Navigation Component
 * Reusable navigation bar for all admin pages
 */
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    return; // Don't show navigation if not logged in
}

// Get current page to highlight active link
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="main-navigation">
    <div class="nav-container">
        <div class="nav-brand">
            <h1><?php echo t('admin.dashboard.title', 'Admin Dashboard'); ?></h1>
        </div>
        <div class="nav-links">
            <a href="admin.php" class="nav-link <?php echo $current_page === 'admin.php' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> <span><?php echo t('admin.buttons.home', 'Home'); ?></span>
            </a>
            <a href="gallery.php" class="nav-link <?php echo $current_page === 'gallery.php' ? 'active' : ''; ?>">
                <i class="fas fa-images"></i> <span><?php echo t('admin.buttons.view_gallery', 'View Gallery'); ?></span>
            </a>
            <a href="logs.php" class="nav-link <?php echo $current_page === 'logs.php' ? 'active' : ''; ?>">
                <i class="fas fa-list-alt"></i> <span><?php echo t('admin.buttons.view_logs', 'View Logs'); ?></span>
            </a>
            <a href="share.php" class="nav-link <?php echo $current_page === 'share.php' ? 'active' : ''; ?>">
                <i class="fas fa-share-alt"></i> <span><?php echo t('admin.buttons.share_files', 'Share Files'); ?></span>
            </a>
            <a href="shorten.php" class="nav-link <?php echo $current_page === 'shorten.php' ? 'active' : ''; ?>">
                <i class="fas fa-link"></i> <span><?php echo t('admin.buttons.shorten_links', 'Shorten Links'); ?></span>
            </a>
        </div>
        <div class="nav-actions">
            <div class="language-switcher">
                <select id="language-select" onchange="changeLanguage(this.value)">
                    <?php 
                    $current_lang = getCurrentLanguage();
                    $languages = getSupportedLanguages();
                    foreach ($languages as $code => $name): 
                    ?>
                        <option value="<?php echo $code; ?>" <?php echo $current_lang === $code ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <a href="?logout=1" class="nav-link nav-link-danger">
                <i class="fas fa-sign-out-alt"></i> <span><?php echo t('admin.buttons.logout', 'Logout'); ?></span>
            </a>
        </div>
    </div>
</nav>

<script>
function changeLanguage(lang) {
    const currentPage = window.location.pathname.split('/').pop() || 'admin.php';
    window.location.href = 'set_language.php?lang=' + lang + '&redirect=' + encodeURIComponent(currentPage);
}
</script>

