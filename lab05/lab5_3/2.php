<?php
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: 1.php");
    exit();
}


// Thư mục lưu ảnh
$uploadDir = __DIR__ . '/image';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

$allowedTypes = ["image/png","image/jpeg","image/gif","image/bmp"];
$maxSize = 5 * 1024 * 1024; // 5MB

$uploadedFiles = [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['hinh'])) {
    foreach ($_FILES['hinh']['name'] as $key => $name) {
        $tmp  = $_FILES['hinh']['tmp_name'][$key];
        $size = $_FILES['hinh']['size'][$key];
        $err  = $_FILES['hinh']['error'][$key];

        if ($err !== UPLOAD_ERR_OK) {
            $errors[] = "File $name lỗi upload (code $err)";
            continue;
        }

        if ($size > $maxSize) {
            $errors[] = "File $name quá lớn (>5MB)";
            continue;
        }

        $check = @getimagesize($tmp);
        if (!$check || !in_array($check['mime'], $allowedTypes)) {
            $errors[] = "File $name không hợp lệ";
            continue;
        }

        $safeName = preg_replace('/[^A-Za-z0-9._-]/','_',basename($name));
        $uniqName = time().'_'.bin2hex(random_bytes(6)).'_'.$safeName;

        if (move_uploaded_file($tmp, $uploadDir.'/'.$uniqName)) {
            $uploadedFiles[] = $uniqName;
        } else {
            $errors[] = "File $name không lưu được";
        }
    }
}

// Dữ liệu form
$ten = $_POST['ten'] ?? '';
$gt  = $_POST['gt'] ?? '';
$greeting = ($gt === '1') ? 'Anh' : 'Chị';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Kết quả Upload</title>
</head>
<body>
<h3>Chào <?= htmlspecialchars($greeting . ' ' . $ten) ?></h3>

<?php if ($uploadedFiles): ?>
    <h4>Ảnh đã upload:</h4>
    <?php foreach ($uploadedFiles as $f): ?>
        <p><?= htmlspecialchars($f) ?><br>
        <img src="image/<?= urlencode($f) ?>" style="max-width:200px;margin:5px;"></p>
    <?php endforeach; ?>
<?php else: ?>
    <p>Không có file nào được upload.</p>
<?php endif; ?>

<?php if ($errors): ?>
    <hr><strong>Lỗi:</strong><br>
    <?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
<?php endif; ?>

<p><a href="1.php">Chọn thêm ảnh</a></p>
</body>
</html>
