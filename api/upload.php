<?php
/** Image Upload API */
require_once __DIR__ . '/../includes/functions.php';

admin_require();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

if (empty($_FILES['image'])) {
    json_response(['ok' => false, 'error' => 'No file uploaded'], 400);
}

$file = $_FILES['image'];
$max_size = 5 * 1024 * 1024; // 5MB

if ($file['size'] > $max_size) {
    json_response(['ok' => false, 'error' => 'File too large (max 5MB)'], 400);
}

// Validate MIME type
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);
$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];

if (!isset($allowed[$mime])) {
    json_response(['ok' => false, 'error' => 'Invalid file type. Allowed: JPEG, PNG, WebP, GIF'], 400);
}

$ext = $allowed[$mime];
$filename = bin2hex(random_bytes(12)) . '.' . $ext;
$dest_dir = __DIR__ . '/../images/products/';
$dest = $dest_dir . $filename;

if (!is_dir($dest_dir)) {
    mkdir($dest_dir, 0755, true);
}

if (!move_uploaded_file($file['tmp_name'], $dest)) {
    json_response(['ok' => false, 'error' => 'Upload failed'], 500);
}

// Convert to WebP if GD available and not already WebP
if ($ext !== 'webp' && function_exists('imagewebp')) {
    $webp_file = bin2hex(random_bytes(12)) . '.webp';
    $webp_path = $dest_dir . $webp_file;

    $img = match($ext) {
        'jpg' => imagecreatefromjpeg($dest),
        'png' => imagecreatefrompng($dest),
        'gif' => imagecreatefromgif($dest),
        default => null,
    };

    if ($img && imagewebp($img, $webp_path, 82)) {
        imagedestroy($img);
        unlink($dest);
        $filename = $webp_file;
    } elseif ($img) {
        imagedestroy($img);
    }
}

$url = '/images/products/' . $filename;
json_response(['ok' => true, 'url' => $url, 'filename' => $filename]);
