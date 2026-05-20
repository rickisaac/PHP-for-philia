<?php
// basic upload function
function handleUpload($fileArray, $targetDir, $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'], $maxSize = 5242880) { // 5MB limit
    if ($fileArray['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload error: ' . $fileArray['error']];
    }

    if (!in_array($fileArray['type'], $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type.'];
    }

    if ($fileArray['size'] > $maxSize) {
        return ['success' => false, 'error' => 'File too large.'];
    }

    $ext = pathinfo($fileArray['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_', true) . '.' . $ext;
    $targetFilePath = rtrim($targetDir, '/') . '/' . $filename;

    if (move_uploaded_file($fileArray['tmp_name'], $targetFilePath)) {
        return ['success' => true, 'filename' => $filename, 'path' => $targetFilePath];
    }

    return ['success' => false, 'error' => 'Failed to move uploaded file.'];
}
