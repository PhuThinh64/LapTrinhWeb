<?php
$url = "http://thethao.vnexpress.net/";
$content = file_get_contents($url); 

if ($content !== false) {

    // Mẫu Regex ban đầu của bạn (dùng để khớp toàn bộ khối HTML)
    $pattern = '/<div[^>]*>.*?<[^>]*class=["\']title_news["\'][^>]*>.*?<\/div>/is';

    preg_match_all($pattern, $content, $arr);

    echo "<h2>📰 Danh Sách Tiêu Đề Tin Tức Thể Thao</h2>";
    echo "<table border='1' cellpadding='10' cellspacing='0' style='width:70%; margin: 20px auto;'>";
    echo "<thead><tr style='background-color:#f2f2f2;'><th>STT</th><th>Tiêu Đề Tin Tức</th></tr></thead>";
    echo "<tbody>";

    if (!empty($arr[0])) {
        $stt = 1;
        
        // Duyệt qua mảng chứa TOÀN BỘ CHUỖI KHỚP ($arr[0])
        foreach ($arr[0] as $divContent) {
            
            // 1. LÀM SẠCH DỮ LIỆU: Loại bỏ tất cả các thẻ HTML
            //    Hàm strip_tags() sẽ loại bỏ tất cả các thẻ HTML/PHP khỏi chuỗi.
            $cleanTitle = trim(strip_tags($divContent));
            
            // 2. Kiểm tra nếu chuỗi không rỗng sau khi làm sạch
            if (!empty($cleanTitle)) {
                echo "<tr>";
                echo "<td>" . $stt++ . "</td>";
                // 3. Hiển thị nội dung đã làm sạch trong cột thứ hai
                echo "<td>" . $cleanTitle . "</td>";
                echo "</tr>";
            }
        }
        
    } else { 
        echo "<tr><td colspan='2' style='color:red; text-align:center;'>Không tìm thấy tiêu đề tin tức nào khớp với mẫu Regex.</td></tr>";
    }
    
    echo "</tbody>";
    echo "</table>";
}
else {
    echo "Không thể tải nội dung trang.";
}
?>