<?php
// Định nghĩa các hàm
function functionA() {
return "Đây là hàm A.";
}
function functionB() {
return "Đây là hàm B.";
}
function functionC() {
return "Đây là hàm C.";
}
// Hàm tổng hợp
function aggregateFunctions() {
// Tạo chuỗi chứa tên các hàm
$functions = [
'functionA',
'functionB',
'functionC'
];
// Khởi tạo chuỗi kết quả
$result = "";
// Lặp qua các hàm và gọi chúng
foreach ($functions as $function) {
if (function_exists($function)) {
$result .= $function() . " "; // Gọi hàm và thêm vào chuỗi
}
}

// Trả về chuỗi đã tổng hợp
return trim($result); // Loại bỏ khoảng trắng thừa
}
// Gọi hàm tổng hợp và in kết quả
echo aggregateFunctions();
?>