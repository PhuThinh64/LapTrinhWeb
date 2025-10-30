



<form action="#" method="GET">
    <label for="number">Nhap chuoi:</label>
    <input type="text" name="string" id="string">
    <button type="submit" name="submit">Gui</button>
</form>

<?php
    
    if(isset($_GET['string']))
    {
       $string = $_GET['string'];
    //    $newString = trim($string);
    //    echo $newString;
        echo trim($string);
    }

?>
