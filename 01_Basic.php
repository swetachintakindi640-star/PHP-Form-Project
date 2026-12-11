<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Tutorial</title>
</head>
<body>
    <div class="container">
        This is my first php website
        <?php
        define('pi',3.14);
        // tihs is a constant it is known as identifier in PHP.

        echo "<br>";
        echo "hello world and this is printed using php";
        echo "<br>";
        // single line comment
        
        /*
        multi 
        line 
        comment
        */

        // variable creation
        $variable1 = 5;
        $variable2 = 2;
        echo $variable1;
        echo "<br>";
        echo $variable2;
        echo "<br>";
        Echo $variable1 + $variable2;
        echo "<br>";

        // operators in PHP
        // Arithmetic operators
        echo "The value of variable1 + variable2 is ";
        echo $variable1 + $variable2;
        echo "<br>";
        echo "The value of variable1 - variable2 is ";
        echo $variable1 - $variable2;
        echo "<br>";
        echo "The value of variable1 * variable2 is ";
        echo $variable1 * $variable2;
        echo "<br>";
        echo "The value of variable1 / variable2 is ";
        echo $variable1 / $variable2;
        echo "<br>";
        // Assignment operators
        $newVar = $variable1;
        $newVar += 1;
        // $newVar -= 1;
        // $newVar *= 2;
        // $newVar /= 2;
        
        echo "The value of new variable is ";
        echo $newVar;
        echo "<br>";

        // Comparison Operator
        // echo "<h1> Comparison Oeperator</h1>"
        echo "The value of 1==4 is ";
        echo var_dump(1==4);
        echo "<br>";
        echo "The value of 1!=4 is ";
        echo var_dump(1!=4);
        echo "<br>";
        echo "The value of 1>=4 is ";
        echo var_dump(1>=4);
        echo "<br>";
        echo "The value of 1<=4 is ";
        echo var_dump(1<=4);
        echo "<br>";
        // Increment/Decrement operators
        // echo $variable1++;
        // echo $variable1--;
        // echo ++$variable1;
        echo --$variable1;
        echo "<br>";
        echo $variable1;

        // Logical operators
        // and(&&)
        // or(||)
        // xor
        // not(!)
        echo "<br>";
        // $myVar = (true and true);
        // $myVar = (false and true);
        // $myVar = (false and false);
        // $myVar = (true && false);
        // $myVar = (true or false);

        // $myVar = (true xor true);
        // $myVar = (false xor true);
        // $myVar = (false xor false);
        $myVar = (true xor false);

        echo var_dump($myVar);
    
        ?>

        <?php
        echo "<br>";
        // echo "hello world again";
        // DATA TYPES
        // 1. string
        // 2. Integer
        // 3. Float
        // 4. Boolean
        // 5. Array 
        // 6.Object
        echo "DATA TYPES";
        echo "<br>";

        $myVar = "This is a string";
        echo var_dump($myVar);
        echo "<br>";

        $myVar = 67;
        echo var_dump($myVar);
        echo "<br>";

        $myVar = 67.1;
        echo var_dump($myVar);
        echo "<br>";

        $myVar = True;
        echo var_dump($myVar);
        echo "<br>";

        echo pi;
        ?>


    </div>
</body>
</html>
<!-- the process of run this file is 
open xampp from search panel and 
see that the mysqld.exe is running in the background or
not if yes stop the task in task manager and 
than start the apache and my sql in xampp
and than open http://localhost/cwh/ this  -->