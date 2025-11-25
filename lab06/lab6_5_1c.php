<?php

/**
 * Kiểm tra tên file hình ảnh có đúng qui định: 
 * - Chỉ chứa chữ cái thường (a-z), số (0-9), gạch nối (-), gạch dưới (_).
 * - Phải có một trong các đuôi file: .jpg, .jpeg, .png, .gif.
 * * @param string $fileName Tên file hình ảnh đầy đủ (ví dụ: "anh-san-pham-01.jpg")
 * @return bool True nếu hợp lệ, False nếu không.
 */
function checkImageFileName($fileName)
{
    // Mẫu Regex để kiểm tra toàn bộ tên file
    // ^: Bắt đầu chuỗi
    // [a-z0-9_-]+: Tên file phải chứa ít nhất một ký tự hợp lệ (a-z, 0-9, _, -).
    // \.: Khớp với dấu chấm phân tách đuôi file.
    // (jpg|jpeg|png|gif): Khớp với một trong các đuôi file hợp lệ.
    // $: Kết thúc chuỗi.
    // i: Case-insensitive (để chấp nhận đuôi file HOA như .JPG)
    $pattern = '/^[a-z0-9_-]+\.(jpg|jpeg|png|gif)$/i';
    
    // Nếu bạn muốn cho phép cả chữ cái HOA trong tên file (ngoại trừ đuôi file):
    // $pattern = '/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|gif)$/'; 

    if (preg_match($pattern, $fileName)) {
        return true;
    }
    return false;
}

// --- VÍ DỤ SỬ DỤNG ---

echo "<h2>🖼️ Kiểm Tra Tên Tập Tin Hình Ảnh</h2>";
$co=0;
$tests = [
    "anh-san-pham-01.jpg" => "Hợp lệ",
    "avatar_user_123.png" => "Hợp lệ",
    "Hinh_Anh_Sai_Quy_Dinh.jpeg" => "Sai (Có chữ HOA không cần thiết)",
    "file$co^ky^tu.png" => "Sai (Có ký tự đặc biệt $ và ^)",
    "anh-khong-co-duoi" => "Sai (Thiếu đuôi file)",
    "data/image.gif" => "Sai (Có dấu gạch chéo '/')"
];

echo "<table border='1' cellpadding='10' cellspacing='0' style='width:60%; margin: 20px auto;'>";
echo "<thead><tr style='background-color:#f2f2f2;'><th>Tên File</th><th>Kết Quả Hàm</th><th>Trạng Thái Mong Muốn</th></tr></thead>";
echo "<tbody>";

foreach ($tests as $file => $expected) {
    $result = checkImageFileName($file);
    $status = $result ? "✅ Hợp Lệ" : "❌ Không Hợp Lệ";
    
    echo "<tr>";
    echo "<td>" . htmlspecialchars($file) . "</td>";
    echo "<td>" . $status . "</td>";
    echo "<td>" . $expected . "</td>";
    echo "</tr>";
}

echo "</tbody></table>";

?>