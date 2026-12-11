<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Php Tutorial</title>
</head>
<style>
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
.container{
    max-width: 80%;
    background-color: rgb(166, 149, 251);
    margin: auto;
}
</style>
<body>
    <div class ="container">
    <h1>Let's Learn About PHP</h1>
    Your party status is here :

    <?php
    echo "<br>";
    $age = 7;
    if($age>18){
        echo "You can go to the party";
    }
    else if($age==7){
        echo "You are 7 years old";
    }
    else{
        echo "you can not go to the party";
    }
    // Arrays in php
    echo "<br>";
    $languages = array("python","C++","php","NodeJs");
    echo count($languages);
    echo "<br>";
    echo $languages[2];
    // Loops in php
    $a =0;
    while ($a <= 10) {
        echo "<br>The value of a is : ";
        echo $a;
        $a++;
    }
    echo "<br>";
    // Iterating arrays in php using while loop
    $a =0;
    while ($a < count($languages)) {
        echo "<br>The value of language is : ";
        echo $languages[$a];
        $a++;
    }
    echo "<br>";
    //Do-while loop
    $a =10;
    do {
        echo "<br> The value of a is : ";
        echo $a;
        $a++;
    }while ($a < 10);

    // For loop
    echo "<br>";
    for ($a=0; $a < 10; $a++) { 
        echo "<br> The value of a from the for loop is : ";
        echo $a;
        
    }
    // foreach loop
    echo "<br>";
    foreach ($languages as $value) {
        echo "<br>The Value from foreaech loop is :";
        echo $value;
    }

    // function in php
    function print5(){
        echo "<br>FIVE";
    }
    print5();
    
    function print_number($number){
        echo "<br> Your number is ";
        echo $number;
    }
    print_number(45);
    ?>
</body>
</html>
<!-- the process of run this file is 
open xampp from search panel and 
see that the mysqld.exe is running in the background or
not if yes stop the task in task manager and 
than start the apache and my sql in xampp
and than open http://localhost/cwh/ this  -->