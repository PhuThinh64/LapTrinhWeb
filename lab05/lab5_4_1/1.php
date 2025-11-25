<?php

    $arr = array();
    $r = array("id"=>1, "name"=>"Product1");
    $arr[] = $r;
    $r = array("id"=>2, "name"=>"Product2");
    $arr[] = $r;
    $r = array("id"=>3, "name"=>"Product3");
    $arr[] = $r;
    $r = array("id"=>4, "name"=>"Product4");
    $arr[] = $r;


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="2.php?id=<?php echo $arr[0]['id']?>"><?php echo $arr[0]['name']?></a><br>    
    <a href="2.php?id=<?php echo $arr[1]['id']?>"><?php echo $arr[1]['name']?></a><br>    
    <a href="2.php?id=<?php echo $arr[2]['id']?>"><?php echo $arr[2]['name']?></a><br>
    <a href="2.php?id=<?php echo $arr[3]['id']?>"><?php echo $arr[3]['name']?></a> 
</body>
</html>