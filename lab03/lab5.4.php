<form action="#" method="GET">
    <label for="number">Nhap chieu dai:</label>
    <input type="text" name="d" id="d"> 
    <br>
    <label for="number">Nhap chieu rong:</label>
    <input type="text" name="r" id="r">
    <button type="submit" name="submit">Gui</button>
</form>

<?php
    
    if(isset($_GET['d']) && isset($_GET['r'])){
        $d = $_GET['d'];
        $r = $_GET['r'];
        echo "<pre>";
       for($i=0;$i<$r;$i++){
        for($j=0;$j<$d;$j++){
            if($i==0 || $j==0 || $i==$r-1 || $j==$d-1){
                echo "*";
            } else {
                echo " "; 
            }
       }
       echo "\n";
    }
    echo "</pre>";
}
?>