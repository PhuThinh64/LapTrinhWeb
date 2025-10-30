<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="#" method="Post">
        <label for="a">Biến a</label>
        <input type="text" name ="a" id = "a"> <br>
        
        <label for="b">Biến b</label>
        <input type="text" name ="b" id = "b"> <br>
        
        <label for="c">Biến c</label>
        <input type="text" name ="c" id = "c"> <br>
 
        <button type="submit" name= "submit">Gửi</button> <br>
    </form>

    <?php

    //if (isset($_POST['a'], $_POST['b'], $_POST['c']))
    if(isset($_POST['submit']))
    {
        $a= $_POST['a'];
        $b = $_POST['b'];
        $c = $_POST['c'];
        $delta= $b * $b - (4*$a*$c);

        if($delta>0 )
            echo "Phương trình có 2 nghiệm phân biệt <br> x1 = " . (-$b + sqrt($delta))/ (2*$a) . " <br> x2 = ".(-$b - sqrt($delta))/ (2*$a);
        else if($delta == 0)
            echo "Phương trình có nghiệm kép x1 = x2 =  ". -$b / (2*$a);
        else
            echo "Phương trình vô nghiệm ";
    }
    ?>
</body>
</html>