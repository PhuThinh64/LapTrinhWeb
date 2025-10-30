



<form action="#" method="GET">
    <label for="number">Nhap chuoi:</label>
    <input type="text" name="string" id="string">
    <button type="submit" name="submit">Gui</button>
</form>

<?php
    
    function tongChuSoTrongChuoi(){
    if(isset($_GET['string']))
    {
        $string = $_GET['string'];
        $sum =0;
        preg_match_all('/\d+/',$string,$soTrongChuoi);
        
        foreach($soTrongChuoi[0] as $value){
            $sum+= $value;  
        }
      return $sum;
    }
}
echo tongChuSoTrongChuoi();
?>
