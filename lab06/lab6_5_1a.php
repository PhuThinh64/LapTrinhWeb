<?php
$url = "http://thethao.vnexpress.net/";
$content = file_get_contents($url); 

if ($content !== false) {

    // 1. Xây dựng Pattern Regex để trích xuất thuộc tính HREF
    // Regex này có hai nhóm bắt giữ (Capturing Groups):
    // (.*?) : Nhóm 1 (HREF): Bắt giữ giá trị của thuộc tính href (đường dẫn).
    // (.*?) : Nhóm 2 (TEXT): Bắt giữ nội dung văn bản của link.
    $pattern = '/<a\s[^>]*href=["\'](.*?)["\'][^>]*>(.*?)<\/a>/ims';

    // 2. Sử dụng preg_match_all để tìm kiếm tất cả các link
    // $arr[1] sẽ chứa tất cả các đường dẫn (href)
    // $arr[2] sẽ chứa tất cả nội dung văn bản của link
    preg_match_all($pattern, $content, $arr);

    echo "<h2>🔗 Danh Sách Tất Cả Đường Dẫn (Links)</h2>";
    echo "<table border='1' cellpadding='10' cellspacing='0' style='width:90%; margin: 20px auto;'>";
    echo "<thead><tr style='background-color:#f2f2f2;'><th>STT</th><th>Đường Dẫn (HREF)</th><th>Văn Bản Link</th></tr></thead>";
    echo "<tbody>";

    // 3. Duyệt mảng kết quả ($arr[1] là mảng các HREF)
    if (!empty($arr[1])) {
        $stt = 1;
        
        // Duyệt qua mảng chứa các đường dẫn (href)
        foreach ($arr[1] as $index => $href) {
            
            // Lấy văn bản link tương ứng từ mảng $arr[2]
            $linkText = trim(strip_tags($arr[2][$index])); 
            
            // Kiểm tra và hiển thị
            if (!empty($href)) {
                echo "<tr>";
                echo "<td>" . $stt++ . "</td>";
                echo "<td>" . htmlspecialchars($href) . "</td>"; // Hiển thị đường dẫn
                echo "<td>" . htmlspecialchars($linkText) . "</td>"; // Hiển thị văn bản link
                echo "</tr>";
            }
        }
        
    } else { 
        echo "<tr><td colspan='3' style='color:red; text-align:center;'>Không tìm thấy đường dẫn (links) nào.</td></tr>";
    }
    
    echo "</tbody>";
    echo "</table>";
}
else {
    echo "Không thể tải nội dung trang.";
}
?>