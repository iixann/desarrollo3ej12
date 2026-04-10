<?php


$array = [];

rand(1, 100);

for($i = 0; $i < 10; $i++){
    $array[]= rand(1,100);
}

foreach( $array as $a){
    echo $a . "<br>";
}

