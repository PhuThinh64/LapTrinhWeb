



<form action="#" method="GET">
    <label for="number">Nhap chuoi:</label>
    <input type="text" name="string" id="string">
    <button type="submit" name="submit">Gui</button>
</form>

<?php
    
    function kiemTraDoiXung(){
    if(isset($_GET['string']))
    {
        $string = $_GET['string'];
        
        $reverString = strrev($string);

        return $string === $reverString ? 'Chuoi doi xung' : 'Chuoi khong doi xung';
    }
}
echo kiemTraDoiXung();
?>
