<?php
header('Content-Type: application/json; charset=utf-8');

function res($ok, $msg, $data = []) {
    echo json_encode(['ok' => (bool)$ok, 'msg' => $msg, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    res(false, 'Method not allowed');
}

if (!isset($_FILES['hinh'])) res(false, 'No file uploaded');

$file = $_FILES['hinh'];
if ($file['error'] !== UPLOAD_ERR_OK) res(false, 'Upload error code ' . (int)$file['error']);

$info = @getimagesize($file['tmp_name']);
if (!$info) res(false, 'Not an image');

$mime = $info['mime'];
$allowed = ['image/jpeg','image/png','image/gif','image/bmp'];
if (!in_array($mime, $allowed)) res(false, 'Mime not allowed: ' . $mime);

$max = 5 * 1024 * 1024; // 5MB
if ($file['size'] > $max) res(false, 'File too large');

$store = __DIR__ . DIRECTORY_SEPARATOR . 'image';
if (!is_dir($store) && !mkdir($store, 0755, true)) res(false, 'Cannot create directory');

$name = basename($file['name']);
$name = preg_replace('/[^A-Za-z0-9._-]/', '_', $name);
$uniq = time() . '_' . bin2hex(random_bytes(6)) . '_' . $name;
$target = $store . DIRECTORY_SEPARATOR . $uniq;
if (!move_uploaded_file($file['tmp_name'], $target)) res(false, 'Failed to move file');

$resName = basename($target);
res(true, 'Saved', ['filename' => $resName, 'url' => 'image/' . $resName]);
