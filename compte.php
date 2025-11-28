<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
function compter($debut,$fin,$b){
    echo "<h1> Compter ".$debut." a ".$fin." pour ".$b."</h1>";
    for ($i=$debut; $i<=$fin; $i=$i+$b){
        echo "<h4>$i</h4>";
    }for($i=$debut; $i>=$fin; $i=$i-$b){
        echo "<h4>$i</h4>";
    };
};
compter(100,40,4);
compter(7,27,3);

?>
</body>
</html>

