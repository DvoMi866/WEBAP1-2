<?php
// TODO: output the numbers from 1 to 25
$num=0;
$till = $_GET["till"] === "" ? 25 : (int) $_GET["till"];
for ($i=0; $i<$till;$i++){
    $num++;
    echo "<li>".$num."</li>";
}
?>
