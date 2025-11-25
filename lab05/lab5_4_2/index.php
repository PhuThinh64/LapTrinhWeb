<form action="" method="get">
    Tên sản phẩm: <input type="text" name="product_name" /> <br>
    Cách tìm: <input type="radio" name="search_type" value ="Gần đúng" >Gần dúng
    <input type="radio" name="search_type" value ="Chính xác" >Chính xác  <br>
    <select name="category" id="">
        <option value="tatca">Tất cả</option>
        <option value="1">Loại 1</option>
        <option value="2">Loại 2</option>
        <option value="3">Loại 3</option>
    </select>
    <button type="submit" name="submit">Gửi</button>
</form>

<?php
    if(isset($_GET['submit'])){
        $tensp = $_GET['product_name'];
        $cachtim = $_GET['search_type'];
        $loai = $_GET['category'];
        if($tensp == ""){
            $tensp = "Không có";
        }else if(!isset($cachtim)){
            $cachtim = "Không có";
        }else if($loai == ""){
            $loai = "Không có";
        }
        echo "Tên sản phẩm: ".$tensp."<br>";
        echo "Cách tìm: ".$cachtim."<br>";
        echo "Loại: ".$loai."<br>";
    }
?>