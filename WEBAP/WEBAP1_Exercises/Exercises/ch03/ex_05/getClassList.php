<?php
$classes = array("4TPIF", "3TPIF", "2TPIF", "1TPIF", "4GIG", "3GIG", "2GIG", "1GIG");

// TODO: output one <li> element per class
$input = trim($_GET["input"]);
foreach($classes as $class){
    if(str_contains($class, $input)){
        echo "<li>".$class."</li>";
    }
    else if ($input===""){
        echo "<li>".$class."</li>";
    };
}
?>
