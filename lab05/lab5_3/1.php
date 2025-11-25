<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Upload nhiều file</title>
<style>
fieldset{width:50%; margin:50px auto;}
</style>
</head>
<body>
<fieldset>
<legend>Nhập thông tin</legend>
<form action="2.php" method="post" enctype="multipart/form-data">
    <table align="center">
        <tr>
            <td>Nhập tên:</td>
            <td><input type="text" name="ten" required></td>
        </tr>
        <tr>
            <td>Giới tính:</td>
            <td>
                <input type="radio" name="gt" value="1" checked>Nam
                <input type="radio" name="gt" value="0">Nữ
            </td>
        </tr>
        <tr>
            <td>Chọn ảnh:</td>
            <td><input type="file" name="hinh[]" multiple accept="image/*" required></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="Upload">
            </td>
        </tr>
    </table>
</form>
</fieldset>
</body>
</html>
