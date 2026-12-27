<?php
require_once('config.php');
require_once('includes/utilities.php');
require_once('includes/session.php');

initSecureSession();

try {
    if (!isset($_GET['id']) || !preg_match('/^[a-f0-9]{32}$/', (string) $_GET['id'])) {
        throw new Exception('No share ID provided');
    }

    $shareId = $_GET['id'];
    $sharePath = $config['share_dir'] . $shareId;
    $metadataPath = $sharePath . '/metadata.json';

    if (!file_exists($metadataPath)) {
        throw new Exception('Share not found');
    }

    $metadata = json_decode(file_get_contents($metadataPath), true);
    if (!$metadata || $metadata['expires'] < time()) {
        throw new Exception('Share has expired');
    }

    if (isset($metadata['password'])
        && empty($_SESSION['unlocked_shares'][$shareId])
        && !validateSession()) {
        http_response_code(403);
        throw new Exception('This share is password protected');
    }

    $shareRoot = realpath($sharePath);
    $resolveSharedFile = function ($relativePath) use ($sharePath, $shareRoot) {
        $resolved = realpath($sharePath . DIRECTORY_SEPARATOR . $relativePath);
        if ($resolved === false || $shareRoot === false || !is_file($resolved)
            || strpos($resolved, $shareRoot . DIRECTORY_SEPARATOR) !== 0) {
            return false;
        }
        return $resolved;
    };

    // Check if we're downloading a single file
    if (isset($_GET['file'])) {
        // Find the file in metadata
        $fileToDownload = null;
        foreach ($metadata['files'] as $file) {
            if ($file['name'] === $_GET['file']) {
                $fileToDownload = $file;
                break;
            }
        }
        
        if (!$fileToDownload) {
            throw new Exception('File not found in share');
        }
        
        // Get the file path
        $filePath = $resolveSharedFile($fileToDownload['path']);
        if ($filePath === false) {
            throw new Exception('File not found on server');
        }
        
        // Get file mime type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $filePath);
        finfo_close($finfo);
        
        // Set headers
        header('Content-Type: ' . $mime_type);
        header('Content-Disposition: attachment; filename="' . basename($fileToDownload['name']) . '"');
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: no-cache, must-revalidate');
        header('Pragma: no-cache');
        
        // Clear output buffer
        if (ob_get_level()) {
            ob_clean();
        }
        flush();
        
        // Send file
        readfile($filePath);
        exit;
    }

    // If we get here, we're downloading all files as a ZIP
    $zipName = 'share_' . $shareId . '.zip';
    $zipPath = tempnam(sys_get_temp_dir(), 'share_');
    $zip = new ZipArchive();
    if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
        throw new Exception('Cannot create zip file');
    }

    // Add files
    foreach ($metadata['files'] as $file) {
        $filePath = $resolveSharedFile($file['path']);
        if ($filePath !== false) {
            $zip->addFile($filePath, $file['path']);
        }
    }

    // Close ZIP
    $zip->close();

    // Send headers
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . $zipName . '"');
    header('Content-Length: ' . filesize($zipPath));
    
    // Clear output buffer
    if (ob_get_level()) {
        ob_clean();
    }
    flush();
    
    // Send file
    readfile($zipPath);
    
    // Delete ZIP file
    unlink($zipPath);
    exit;

} catch (Exception $e) {
    if (isset($zipPath) && is_file($zipPath)) {
        @unlink($zipPath);
    }
    error_log('Download error: ' . $e->getMessage());
    echo 'Error: ' . $e->getMessage();
}
