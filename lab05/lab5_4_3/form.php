<?php
// Simple register form with client-side validation + server-side checks
// Use POST and multipart for file upload

function h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

// helper to keep posted values
function old($name, $default = '') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (strpos($name, '[]') !== false) {
            $key = rtrim($name, '[]');
            return isset($_POST[$key]) ? $_POST[$key] : [];
        }
        return isset($_POST[$name]) ? $_POST[$name] : $default;
    }
    return $default;
}

$errors = [];
$success = false;
$savedFile = '';

// Allowed image mime types and extensions
$allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/bmp'];
$allowed_ext = ['jpg','jpeg','png','gif','bmp'];
$max_size = 2 * 1024 * 1024; // 2MB per file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tendn = trim($_POST['tendn'] ?? '');
    $matkhau = $_POST['matkhau'] ?? '';
    $nhaplaimatkhau = $_POST['nhaplaimatkhau'] ?? '';
    $gioitinh = $_POST['gioitinh'] ?? '';
    $sothich = $_POST['sothich'] ?? [];
    $tinh = $_POST['tinh'] ?? '';

    // server-side validation
    if ($tendn === '') $errors[] = 'Tên đăng nhập không được để trống.';
    elseif (!preg_match('/^[A-Za-z0-9_\.]{3,20}$/', $tendn)) $errors[] = 'Tên đăng nhập 3-20 ký tự, chỉ gồm chữ/ số / _ / .';

    if ($matkhau === '') $errors[] = 'Mật khẩu không được để trống.';
    elseif (strlen($matkhau) < 6) $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';

    if ($nhaplaimatkhau === '') $errors[] = 'Bạn phải nhập lại mật khẩu.';
    elseif ($matkhau !== $nhaplaimatkhau) $errors[] = 'Mật khẩu và nhập lại phải giống nhau.';

    if ($gioitinh === '') $errors[] = 'Bạn phải chọn giới tính.';
    if ($tinh === '') $errors[] = 'Bạn phải chọn tỉnh/TP.';

    // handle optional single image upload
    if (isset($_FILES['hinhanh']) && $_FILES['hinhanh']['error'] !== UPLOAD_ERR_NO_FILE) {
        $fileErr = $_FILES['hinhanh']['error'];
        if ($fileErr !== UPLOAD_ERR_OK) {
            $errors[] = 'Lỗi upload hình (code ' . (int)$fileErr . ')';
        } else {
            $tmp = $_FILES['hinhanh']['tmp_name'];
            $name = $_FILES['hinhanh']['name'];
            $size = $_FILES['hinhanh']['size'];

            $info = @getimagesize($tmp);
            if (!$info) $errors[] = 'File upload không phải là ảnh hợp lệ.';
            else {
                $mime = $info['mime'];
                if (!in_array($mime, $allowed_mimes)) $errors[] = 'Loại hình không được phép.';
                if ($size > $max_size) $errors[] = 'Ảnh quá lớn (tối đa 2MB).';
            }
        }
    }

    if (empty($errors)) {
        // process file (if provided)
        if (isset($_FILES['hinhanh']) && $_FILES['hinhanh']['error'] === UPLOAD_ERR_OK) {
            $store = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
            if (!is_dir($store)) mkdir($store, 0755, true);

            $orig = basename($_FILES['hinhanh']['name']);
            $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
            $safe = preg_replace('/[^A-Za-z0-9._-]/', '_', $orig);
            // unique
            $targetName = time() . '_' . bin2hex(random_bytes(5)) . '_' . $safe;
            $targetPath = $store . DIRECTORY_SEPARATOR . $targetName;
            if (move_uploaded_file($_FILES['hinhanh']['tmp_name'], $targetPath)) {
                $savedFile = 'uploads/' . $targetName;
            }
        }

        // here you'd save user to database – for this lab we'll just show success
        $success = true;
    }
}
?>

<style>
.form-row{margin:8px 0}
.error{color:#900}
.field-error{border-color:#d00}
.preview{max-width:150px;border:1px solid #ddd;padding:4px;margin-top:6px}
</style>

<h2>Đăng ký thành viên (lab5_4_3)</h2>
<?php if ($success): ?>
    <div style="border:1px solid #3a3;padding:10px;background:#f0fff0;margin:12px 0;">
        <strong>✅ Đăng ký thành công!</strong>
        <p>Tên đăng nhập: <?php echo h($tendn) ?></p>
        <p>Giới tính: <?php echo h($gioitinh) ?></p>
        <p>Sở thích: <?php echo empty($sothich) ? 'Không có' : h(implode(', ', $sothich)) ?></p>
        <p>Tỉnh/TP: <?php echo h($tinh) ?></p>
        <?php if ($savedFile): ?><p>Hình: <br><img src="<?php echo h($savedFile) ?>" class="preview"></p><?php endif; ?>
    </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="error">
        <strong>Có một số lỗi:</strong>
        <ul>
        <?php foreach($errors as $e){ echo '<li>' . h($e) . '</li>'; } ?>
        </ul>
    </div>
<?php endif; ?>

<form id="regForm" action="" method="post" enctype="multipart/form-data" novalidate>
    <div class="form-row">
        <label>Tên đăng nhập: <input type="text" name="tendn" id="tendn" required pattern="[A-Za-z0-9_.]{3,20}" value="<?php echo h(old('tendn')) ?>"></label>
        <div class="hint">(3-20 ký tự: chữ/số/ _ / .)</div>
    </div>
    <div class="form-row">
        <label>Mật khẩu: <input type="password" name="matkhau" id="matkhau" required minlength="6"></label>
    </div>
    <div class="form-row">
        <label>Nhập lại mật khẩu: <input type="password" name="nhaplaimatkhau" id="nhaplaimatkhau" required></label>
        <div id="pwdError" class="error" style="display:none">Mật khẩu không khớp</div>
    </div>
    <div class="form-row">
        Giới tính:
        <label><input type="radio" name="gioitinh" value="Nam" <?php echo old('gioitinh')==='Nam' ? 'checked' : '' ?> required> Nam</label>
        <label><input type="radio" name="gioitinh" value="Nữ" <?php echo old('gioitinh')==='Nữ' ? 'checked' : '' ?>> Nữ</label>
    </div>
    <div class="form-row">
        Sở thích:
        <label><input type="checkbox" name="sothich[]" value="Xemphim" <?php echo in_array('Xemphim', old('sothich', [])) ? 'checked' : '' ?>> Xem phim</label>
        <label><input type="checkbox" name="sothich[]" value="Nghenhac" <?php echo in_array('Nghenhac', old('sothich', [])) ? 'checked' : '' ?>> Nghe nhạc</label>
        <label><input type="checkbox" name="sothich[]" value="Thethao" <?php echo in_array('Thethao', old('sothich', [])) ? 'checked' : '' ?>> Thể thao</label>
    </div>
    <div class="form-row">
        Hình ảnh (tùy chọn): <input type="file" name="hinhanh" id="hinhanh" accept="image/*">
    </div>
    <div class="form-row">
        Tỉnh:
        <select name="tinh" id="tinh" required>
            <option value="">-- Chọn --</option>
            <option value="AnGiang" <?php echo old('tinh')==='AnGiang' ? 'selected' : '' ?>>An Giang</option>
            <option value="TPHCM" <?php echo old('tinh')==='TPHCM' ? 'selected' : '' ?>>TP HCM</option>
            <option value="BinhThuan" <?php echo old('tinh')==='BinhThuan' ? 'selected' : '' ?>>Bình Thuận</option>
        </select>
    </div>

    <div style="margin-top:12px">
        <button type="submit" name="submit">Gửi</button>
        <button type="reset">Làm lại</button>
    </div>
</form>

<script>
    // Client-side validation
    (function(){
        const form = document.getElementById('regForm');
        const pwd = document.getElementById('matkhau');
        const pwd2 = document.getElementById('nhaplaimatkhau');
        const pwdError = document.getElementById('pwdError');

        function clearFieldErrors(){
            document.querySelectorAll('.field-error').forEach(e=>e.classList.remove('field-error'));
            pwdError.style.display = 'none';
        }

        form.addEventListener('submit', function(e){
            clearFieldErrors();
            let clientErrors = [];

            // Check HTML5 validity (required, pattern, minlength)
            if (!form.checkValidity()) {
                // find invalid controls
                const invalids = form.querySelectorAll(':invalid');
                invalids.forEach(el => el.classList.add('field-error'));
                clientErrors.push('Vui lòng điền các trường bắt buộc với giá trị hợp lệ.');
            }

            // password match
            if (pwd && pwd2 && pwd.value !== pwd2.value) {
                clientErrors.push('Mật khẩu và nhập lại mật khẩu không khớp.');
                pwd2.classList.add('field-error');
                pwdError.style.display = 'block';
            }

            // optional image checks
            const fileInput = document.getElementById('hinhanh');
            if (fileInput && fileInput.files && fileInput.files.length) {
                const f = fileInput.files[0];
                const maxBytes = <?php echo $max_size; ?>;
                if (f.size > maxBytes) {
                    clientErrors.push('Ảnh quá lớn (tối đa 2MB).');
                    fileInput.classList.add('field-error');
                }
                // simple extension check
                const name = f.name.toLowerCase();
                if (!(/\.(jpg|jpeg|png|gif|bmp)$/i).test(name)) {
                    clientErrors.push('Định dạng hình không hợp lệ (jpg, png, gif, bmp).');
                    fileInput.classList.add('field-error');
                }
            }

            if (clientErrors.length) {
                e.preventDefault();
                alert(clientErrors.join('\n'));
            }
        });

    })();
</script>

<!-- legacy GET handler removed - server-side POST validation is used above -->