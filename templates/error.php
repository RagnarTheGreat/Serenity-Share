<?php
function showError($code, $title = '', $message = '') {
    switch($code) {
        case 403:
            $title = $title ?: 'Access Denied';
            $message = $message ?: 'You do not have permission to access this resource.';
            break;
        case 404:
            $title = $title ?: 'Page Not Found';
            $message = $message ?: 'The requested page could not be found.';
            break;
        default:
            $title = $title ?: 'Error';
            $message = $message ?: 'An unexpected error occurred.';
    }

    http_response_code($code);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($title); ?></title>
        <meta name="robots" content="noindex">
        <link rel="stylesheet" href="/assets/css/theme.css">
        <link rel="stylesheet" href="/assets/css/style.css">
        <style>
            .err-page {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 32px 20px;
            }
            .err-card {
                max-width: 440px;
                width: 100%;
                padding: 40px 36px;
                background: var(--color-surface);
                border: 1px solid var(--color-border);
                border-radius: var(--radius-lg);
                box-shadow: var(--shadow-md);
                text-align: center;
            }
            .err-code {
                font-family: var(--font-display);
                font-size: 3rem;
                font-weight: 700;
                letter-spacing: -0.04em;
                color: var(--color-accent);
                line-height: 1;
                margin-bottom: 12px;
            }
            .err-card h1 {
                font-family: var(--font-display);
                font-size: 1.35rem;
                font-weight: 600;
                margin: 0 0 12px;
                color: var(--color-text);
            }
            .err-card p {
                margin: 0 0 24px;
                color: var(--color-muted);
                font-size: 0.98rem;
                line-height: 1.55;
            }
            .err-meta {
                font-size: 0.8rem;
                color: var(--color-faint);
                font-family: var(--font-mono);
                margin-bottom: 24px;
                word-break: break-all;
            }
            .err-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                justify-content: center;
            }
        </style>
    </head>
    <body>
        <div class="err-page">
            <div class="err-card">
                <div class="err-code"><?php echo (int) $code; ?></div>
                <h1><?php echo htmlspecialchars($title); ?></h1>
                <p><?php echo htmlspecialchars($message); ?></p>
                <?php if ($code === 404): ?>
                <p class="err-meta"><?php echo htmlspecialchars($_SERVER['REQUEST_URI'] ?? ''); ?></p>
                <?php elseif ($code === 403): ?>
                <p class="err-meta"><?php echo htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? ''); ?></p>
                <?php endif; ?>
                <div class="err-actions">
                    <a class="button button-primary" href="/index.php">Home</a>
                    <a class="button" href="javascript:history.back()">Back</a>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

if (basename($_SERVER['SCRIPT_FILENAME']) === basename(__FILE__)) {
    $code = isset($_GET['code']) ? intval($_GET['code']) : (int) ($_SERVER['REDIRECT_STATUS'] ?? 404);
    if (!in_array($code, [403, 404], true)) {
        $code = 404;
    }
    showError($code);
}
