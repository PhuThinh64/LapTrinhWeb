<?php
$url = "http://thethao.vnexpress.net/";
$content = file_get_contents($url); 
if ($content !== false) {

    // THAY THẾ pattern này bằng cấu trúc thẻ bạn tìm thấy trên trang VNExpress hiện tại
    // Đây là ví dụ phổ biến trên các trang tin hiện đại (ví dụ: dùng thẻ H3 thay vì DIV)
    // Mẫu cũ:
    //$pattern = '/<div class="title_news">(.*)<\/div>/imsU'; 

    // Mẫu MỚI (Ví dụ, bạn cần thay thế bằng kết quả kiểm tra của mình):
    $pattern = '/<div[^>]*>.*?<[^>]*class=["\']title_news["\'][^>]*>.*?<\/div>/is';

    // Chạy lại hàm với pattern mới
    preg_match_all($pattern, $content, $arr);

    if (!empty($arr[0])) {
        // Duyệt qua từng phần tử trong mảng kết quả
        foreach ($arr[0] as $divContent) {
            // In ra nội dung của từng thẻ div có ptu con chứa class="title_news"
            echo "Nội dung: <br>" . htmlspecialchars($divContent) . "<br><br>";
        }
    } else { 
        echo "Không tìm thấy các thẻ <div class=\'title_news\'>";
    }
}
else {
    echo "Không thể tải nội dung trang.";
}
?>