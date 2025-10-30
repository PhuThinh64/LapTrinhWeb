
<?php

require("function.php");

?>

<form action="#" method="GET">
    <label for="number">Nhap n so nguyen to:</label>
    <input type="number" name="number" id="number">
    <button type="submit" name="submit">Gui</button>
</form>

<?php



if(isset($_GET['number']) && isset($_GET['submit']))
{
    $n = $_GET['number'];
    $count =0;
    for($i = 2; $i <= 1000; $i++){
        if(kiemtranguyento($i))
            {
                echo $i . " ";
                $count++;
                if($count == $n)
                    return;
            }
    }
}

?>