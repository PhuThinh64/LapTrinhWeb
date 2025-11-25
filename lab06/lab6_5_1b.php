<?php
$url = "http://thethao.vnexpress.net/";
$content = file_get_contents($url); 

if ($content !== false) {

    // ==========================================================
    // 1. LỌC ĐỊA CHỈ EMAIL
    // ==========================================================
    
    // Mẫu Regex cho Email: 
    // [a-zA-Z0-9._-]+ @ [a-zA-Z0-9-.]+ \. [a-zA-Z]{2,6} 
    // Đây là mẫu phổ biến, có thể cần điều chỉnh nếu gặp các trường hợp đặc biệt.
    $email_pattern = '/[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,6}/i';
    
    preg_match_all($email_pattern, $content, $email_matches);
    
    echo "<h2>📧 Danh Sách Địa Chỉ Email Được Lọc</h2>";
    echo "<table border='1' cellpadding='10' cellspacing='0' style='width:50%; margin: 20px auto;'>";
    echo "<thead><tr style='background-color:#f2f2f2;'><th>STT</th><th>Địa Chỉ Email</th></tr></thead>";
    echo "<tbody>";

    if (!empty($email_matches[0])) {
        $stt = 1;
        // $email_matches[0] chứa các chuỗi email khớp
        foreach ($email_matches[0] as $email) {
            echo "<tr>";
            echo "<td>" . $stt++ . "</td>";
            echo "<td>" . htmlspecialchars($email) . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='2' style='color:red; text-align:center;'>Không tìm thấy địa chỉ email nào.</td></tr>";
    }
    
    echo "</tbody></table>";

    
    // ==========================================================
    // 2. LỌC SỐ ĐIỆN THOẠI
    // ==========================================================
    
    // Mẫu Regex cho Số Điện Thoại Việt Nam (phổ biến)
    // Tùy thuộc vào định dạng, mẫu này có thể cần điều chỉnh rất nhiều.
    // Mẫu này tìm kiếm: (0|[+][0-9]{2})? [Không bắt buộc: Mã quốc gia (+84)] 
    // [0-9]{8,10} [8 đến 10 chữ số] - chấp nhận các ký tự phân tách như khoảng trắng, dấu chấm, dấu gạch ngang.
    $phone_pattern = '/(\(?(0|\+84)\)?[\s\.\-]?\d{2}[\s\.\-]?\d{3}[\s\.\-]?\d{3,4})/';
    
    preg_match_all($phone_pattern, $content, $phone_matches);
    
    echo "<h2>📱 Danh Sách Số Điện Thoại Được Lọc</h2>";
    echo "<table border='1' cellpadding='10' cellspacing='0' style='width:50%; margin: 20px auto;'>";
    echo "<thead><tr style='background-color:#f2f2f2;'><th>STT</th><th>Số Điện Thoại</th></tr></thead>";
    echo "<tbody>";

    if (!empty($phone_matches[0])) {
        $stt = 1;
        // $phone_matches[0] chứa các chuỗi số điện thoại khớp
        foreach ($phone_matches[0] as $phone) {
            // Lọc các kết quả trùng lặp, vì Regex có thể bắt cả các chuỗi không phải số điện thoại thực
            $cleanPhone = trim($phone);
            if (strlen($cleanPhone) >= 8) {
                echo "<tr>";
                echo "<td>" . $stt++ . "</td>";
                echo "<td>" . htmlspecialchars($cleanPhone) . "</td>";
                echo "</tr>";
            }
        }
    } else {
        echo "<tr><td colspan='2' style='color:red; text-align:center;'>Không tìm thấy số điện thoại nào.</td></tr>";
    }
    
    echo "</tbody></table>";

}
else {
    echo "Không thể tải nội dung trang.";
}
?>