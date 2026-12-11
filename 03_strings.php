<?php
    $str ="This";
    echo $str;
    $lenn = strlen($str);
    echo "<br>The length of this string is : ". $lenn .". Thank you <br>";  
    // in the above line the .$lenn is same as the below line it is just a concatination
    // echo $lenn;
    echo "The number of words in this string is : ". str_word_count($str). ". Thank you <br>";
    echo "The reverse string is : ". strrev($str). ". Thank you <br>";
    echo "The search for is in this string is ". strpos($str, "is"). ". Thank you <br>";
    echo "The replaced string is ". str_replace("is", "at", $str). ". Thank you <br>";
?>