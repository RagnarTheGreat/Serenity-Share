<?php require_once('includes/auto_delete_cleanup.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serenity Share - Self-Hosted File and Image Sharing Solution</title>
    <meta name="description" content="Free self-hosted file and image sharing solution with ShareX integration - Easy to deploy on any web host">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="assets/css/theme.css">
    <link rel="stylesheet" href="assets/css/landing.css">
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon/favicon-16x16.png">
    <link rel="manifest" href="assets/images/favicon/site.webmanifest">
</head>
<body class="landing-body">
    <section class="landing-hero">
        <div class="landing-wrap">
            <div class="landing-hero-copy">
                <img src="assets/images/logo.png" alt="Serenity Share" class="landing-logo" width="140" height="auto">
                <h1>Serenity Share — <em>your</em> files, your server</h1>
                <p class="landing-lead">Self-hosted uploads and sharing with ShareX, galleries, expiring links, and optional Discord hooks—without handing your media to a third-party platform.</p>
                <div class="landing-cta-row">
                    <a href="https://github.com/RagnarTheGreat/Serenity-Share" class="landing-btn landing-btn--primary">Get source</a>
                    <a href="https://discord.gg/Jq9qjt87hE" class="landing-btn landing-btn--discord" target="_blank" rel="noopener noreferrer"><i class="fab fa-discord"></i> Discord</a>
                </div>
            </div>
            <div class="landing-hero-panel">
                <div class="landing-mini-grid">
                    <div class="landing-mini-card">
                        <i class="fas fa-cloud-upload-alt" aria-hidden="true"></i>
                        <h3>ShareX</h3>
                        <p>Uploads that fit your capture workflow.</p>
                    </div>
                    <div class="landing-mini-card">
                        <i class="fas fa-lock" aria-hidden="true"></i>
                        <h3>Private by default</h3>
                        <p>Passwords, expiring shares, your rules.</p>
                    </div>
                    <div class="landing-mini-card">
                        <i class="fas fa-images" aria-hidden="true"></i>
                        <h3>Gallery</h3>
                        <p>Browse what you have stored—fast.</p>
                    </div>
                    <div class="landing-mini-card">
                        <i class="fab fa-discord" aria-hidden="true"></i>
                        <h3>Discord</h3>
                        <p>Optional webhooks when something lands.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-section landing-section--tight">
        <div class="landing-wrap">
            <div class="landing-section-title">
                <h2>In the interface</h2>
                <p>Dashboard, sharing, gallery, and notifications—laid out without clutter.</p>
            </div>
            <div class="landing-shot-grid">
                <div class="landing-shot" onclick="openModal('assets/images/dash.png')">
                    <img src="assets/images/dash.png" alt="Dashboard" loading="lazy">
                    <div class="landing-shot-cap">Dashboard</div>
                </div>
                <div class="landing-shot" onclick="openModal('assets/images/share.png')">
                    <img src="assets/images/share.png" alt="Sharing" loading="lazy">
                    <div class="landing-shot-cap">Sharing</div>
                </div>
                <div class="landing-shot" onclick="openModal('assets/images/gallery.png')">
                    <img src="assets/images/gallery.png" alt="Gallery" loading="lazy">
                    <div class="landing-shot-cap">Gallery</div>
                </div>
                <div class="landing-shot" onclick="openModal('assets/images/Discord_JmpQF3inS7.png')">
                    <img src="assets/images/Discord_JmpQF3inS7.png" alt="Discord notification" loading="lazy">
                    <div class="landing-shot-cap">Discord</div>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-section">
        <div class="landing-wrap">
            <div class="landing-section-title">
                <h2>Where it runs</h2>
                <p>Typical PHP hosting stacks—VPS, dedicated, or control panels.</p>
            </div>
            <div class="landing-deploy">
                <div class="landing-deploy-item landing-deploy-item--featured">
                    <i class="fas fa-server" aria-hidden="true"></i>
                    <span>DirectAdmin</span>
                    <span class="landing-badge">Common setup</span>
                </div>
                <div class="landing-deploy-item">
                    <i class="fas fa-cloud" aria-hidden="true"></i>
                    <span>VPS</span>
                </div>
                <div class="landing-deploy-item">
                    <i class="fas fa-network-wired" aria-hidden="true"></i>
                    <span>Dedicated</span>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-section">
        <div class="landing-wrap">
            <div class="landing-section-title">
                <h2>What you get</h2>
                <p>Everything you need for a small-to-medium personal or team uploader.</p>
            </div>
            <div class="landing-features">
                <div class="landing-feature">
                    <i class="fas fa-rocket" aria-hidden="true"></i>
                    <h3>Deployment</h3>
                    <p>Drop-in on PHP hosts with curl and zip.</p>
                </div>
                <div class="landing-feature">
                    <i class="fas fa-code" aria-hidden="true"></i>
                    <h3>Open source</h3>
                    <p>No license fee—fork and adapt.</p>
                </div>
                <div class="landing-feature">
                    <i class="fas fa-image" aria-hidden="true"></i>
                    <h3>Gallery</h3>
                    <p>Thumbnails and media-friendly layout.</p>
                </div>
                <div class="landing-feature">
                    <i class="fas fa-clock" aria-hidden="true"></i>
                    <h3>Expiring links</h3>
                    <p>Shares that don’t live forever by accident.</p>
                </div>
                <div class="landing-feature">
                    <i class="fas fa-user-shield" aria-hidden="true"></i>
                    <h3>Passwords</h3>
                    <p>Optional protection on bundles.</p>
                </div>
                <div class="landing-feature">
                    <i class="fas fa-file-archive" aria-hidden="true"></i>
                    <h3>ZIP</h3>
                    <p>Download selections as one archive.</p>
                </div>
                <div class="landing-feature">
                    <i class="fab fa-discord" aria-hidden="true"></i>
                    <h3>Discord</h3>
                    <p>Embeds when new files arrive.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-section">
        <div class="landing-wrap">
            <div class="landing-section-title">
                <h2>Server checklist</h2>
                <p>Baseline for a smooth install (example: DirectAdmin-style stack).</p>
            </div>
            <div class="landing-req">
                <ul>
                    <li>DirectAdmin 1.60+ (or equivalent PHP hosting)</li>
                    <li>PHP 7.4+ with curl and zip</li>
                    <li>MySQL 5.7+ or MariaDB 10.3+</li>
                    <li>1GB RAM minimum (2GB recommended)</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="landing-section">
        <div class="landing-wrap">
            <div class="landing-section-title">
                <h2>Pricing</h2>
                <p>No tiers—this project is free software.</p>
            </div>
            <div class="landing-price-box">
                <h3>Included</h3>
                <ul>
                    <li>Full source</li>
                    <li>ShareX-friendly endpoints</li>
                    <li>Gallery, logs, sharing tools</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="landing-host">
        <div class="landing-wrap">
            <div class="landing-section-title" style="text-align: center; margin: 0 auto 8px;">
                <h2>Hosting</h2>
                <p>A suggested provider and community support.</p>
            </div>
            <p>Community members often use <a href="https://breezehost.io/" target="_blank" rel="noopener noreferrer" style="color: var(--color-teal);">BreezeHost</a> for compatible hosting; Discord is the place for setup questions.</p>
            <div class="landing-host-links">
                <a href="https://breezehost.io/" class="landing-btn landing-btn--primary" target="_blank" rel="noopener noreferrer"><i class="fas fa-server"></i> BreezeHost</a>
                <a href="https://discord.gg/Jq9qjt87hE" class="landing-btn landing-btn--discord" target="_blank" rel="noopener noreferrer"><i class="fab fa-discord"></i> Support</a>
            </div>
        </div>
    </section>

    <div id="imageModal" class="landing-modal" onclick="closeModal()" role="dialog" aria-label="Screenshot">
        <img id="modalImage" src="" alt="">
    </div>

    <section class="landing-cta-banner">
        <div class="landing-wrap">
            <div class="landing-cta-inner">
                <h2>Run your own uploader</h2>
                <p>Clone the repo, configure <code style="font-size: 0.9em;">config.php</code>, and point ShareX.</p>
                <a href="https://github.com/RagnarTheGreat/Serenity-Share" class="landing-btn landing-btn--primary"><i class="fab fa-github"></i> GitHub</a>
            </div>
        </div>
    </section>

    <footer class="landing-footer">
        <div class="landing-wrap">
            <p>© <?php echo date('Y'); ?> Serenity Share</p>
            <div class="landing-social">
                <a href="https://discord.gg/Jq9qjt87hE" title="Discord" aria-label="Discord"><i class="fa-brands fa-discord"></i></a>
            </div>
        </div>
    </footer>

    <script>
        function openModal(imageSrc) {
            document.getElementById('imageModal').style.display = 'block';
            document.getElementById('modalImage').src = imageSrc;
        }
        function closeModal() {
            document.getElementById('imageModal').style.display = 'none';
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeModal();
        });
    </script>
</body>
</html>
