<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
   function factorielle($i){

    if ( $i<=1){ return 1;}
    return $i*factorielle($i-1);
   }
   echo factorielle(4);
   ?>
</body>
</html>