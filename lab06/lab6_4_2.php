<?php
function postIndex($index, $value="")
{
	if (!isset($_POST[$index]))	return $value;
	return trim($_POST[$index]);
}

function checkUserName($string)
{
	if (preg_match("/^[a-zA-Z0-9._-]*$/",$string)) 
	  return true;
	return false;
}


function checkEmail($string)
{  
    // echo $string;
	if (preg_match("/^[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,5}$/", $string))
	 return true;
	return false;	
	
}
function checkPassword($string)
{
    // Sử dụng Lookahead (?=...) để kiểm tra cùng lúc 3 điều kiện loại ký tự
    $pattern = '/(?=.*[0-9])/';
    $pattern2= '/(?=.*[a-z])/';
    $pattern3= '/(?=.*[A-Z])/';
    $pattern4='/^.{8,}$/';
    if (!preg_match($pattern4, $string)) 
        echo "Mật khẩu phải có 8 ký tự";
    else if(!preg_match($pattern2,$string))
        echo "Mật khẩu phải có ký tự thường";
    else if (!preg_match($pattern3,$string))
        echo "Mật khẩu phải có ký tự Hoa";
    else if (!preg_match($pattern,$string))
        echo "Mật khẩu phải có ký tư số";
    else      
        return true; // Mật khẩu hợp lệ
    return false;
}
function checkPhone($string)
{
    // Chỉ chấp nhận các chữ số từ 0-9. Dấu '+' là tùy chọn cho mã quốc gia, 
    // và bắt buộc phải có ít nhất 1 chữ số.
    $pattern = '/^\+?[0-9]+$/';
    
    // Nếu bạn muốn yêu cầu độ dài cụ thể (ví dụ: 10 chữ số) thì thay [0-9]+ bằng [0-9]{10}

    if (preg_match($pattern, $string)) {
        return true; // Số điện thoại hợp lệ
    }
    return false; // Số điện thoại không hợp lệ
}
function checkDate2($string)
{
    // Kiểm tra cấu trúc ngày tháng: Ngày (01-31) / hoặc - Tháng (01-12) / hoặc - Năm (19xx, 20xx)
    $pattern = '/^(0[1-9]|[12][0-9]|3[01])[\/\-](0[1-9]|1[012])[\/\-](19|20)\d{2}$/';
    
    if (preg_match($pattern, $string)) {
        // Nên dùng hàm checkdate() của PHP để kiểm tra tính hợp lệ logic (ví dụ: ngày 30/02)
        // Tuy nhiên, chỉ cần kiểm tra định dạng theo yêu cầu, nên hàm Regex là đủ.
        return true; // Định dạng ngày hợp lệ
    }
    return false; // Định dạng ngày không hợp lệ
}

$sm = postIndex("submit");
$username = postIndex("username");
$password = postIndex("password"); // Lấy thêm mật khẩu
$email = postIndex("email");
$date = postIndex("date");       // Lấy thêm ngày sinh
$phone = postIndex("phone");     // Lấy thêm điện thoại

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Lab6_3</title>
<style>
fieldset{width:50%; margin:100px auto;}
.info{width:600px; color:#006; background:#6FC; margin:0 auto}
#frm1 input{width:300px}
</style>
</head>

<body>
<fieldset>
<legend style="margin:0 auto">Đăng ký thông tin </legend>
<form action="lab6_4_2.php" method="post" enctype="multipart/form-data" id='frm1'>
<table  align="center">
    <tr>
      <td width="88">UserName</td>
      <td width="317"><input type="text" name="username" value="<?php echo $username;?>"/>*</td></tr>
       <tr>
      <td>Mật khẩu</td>
      <td><input type="text" name="password"  />*</td></tr>
       <tr>
      <td>Email</td>
      <td><input type="text" name="email"  value="<?php echo $email;?>"  />*</td></tr>
       <tr>
      <td>Ngày sinh</td>
      <td><input type="text" name="date"  />*</td></tr>
       <tr>
      <td>Điện thoại</td>
      <td><input type="text" name="phone"  /></td></tr>
      
      <tr><td colspan="2" align="center"><input type="submit" value="submit" name="submit"></td></tr>
</table>
</form>
</fieldset>

<?php

if ($sm !="")
{
	?>
    <div class="info"><br />
    	<?php 
		
           if (checkUserName($username) == false)
            echo "Username: Các ký tự được phép: a-z, A-Z, số 0-9, ký tự ., _ và - <br>";
            elseif  (checkPassword($password) == false) {
            // echo checkPassword($password);
            // $passCheck = checkPassword($password);
            // echo $passCheck;
            } elseif  (checkEmail($email) == false)
            echo "Định dạng email sai!<br>";
            elseif  (checkPhone($phone) == false)
            echo "Số điện thoại chỉ chứa ký tự số!<br>";
            elseif  (checkDate2($date) == false)
            echo "Ngày sinh 'text' phải theo định dạng dd/mm/yyyy hoặc dd-mm-yyyy!<br>";
            else {
            echo "✔️ Đăng kí thành công <br />";
            }
		?>
		
    </div>
    <?php

}
?>
</body>
</html>
