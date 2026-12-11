<?php
$insert = false;
if(isset($_POST['name'])){
    
    $server = "localhost";
    $username = "root";
    $password = "";

    $con = mysqli_connect($server, $username, $password);

    if (!$con) {
        die("connection to this database failed due to" .mysqli_connect_error());

    }
    // echo "success connecting to the db";
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $other = $_POST['other'];

    $sql =" INSERT INTO `south_korea_trip`.`trip` (`Name`, `Age`, `Gender`, `Email`, `Phone no`, `Other`, `DateTime`) VALUES ('$name', '$age', '$gender', '$email', '$phone', '$other', current_timestamp());";
    // echo $sql;

    if($con->query($sql)== true){
        // echo "Successfully inserted";
        $insert = true;
    }
    else{
        echo "ERROR: $sql <br> $con->error";
    }

    $con->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome To Teavel Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <img class="bg" src="bggg.jpg" alt="South Korea">
    <div class="container">
        <h1>Welcome to South Korea Trip form</h1>
        <p>Enter your details and submit this form to confirm your participation in the trip</p>
    <?php
    if($insert == true){
        echo "<p class='submitMsg'>Thanks for submitting your form. We are happy to see you joining us for the South Korea trip.</p>";
    
        }    
    ?>    
        <form action="index.php" method="post">
        <!-- in the post method we can send passwords or anything secure things because it is secure but in get what we write 
        it appears in the url -->
            <input type="text" name="name" id="name" placeholder="Enter your Name">  
            <!-- shortcut - input:text (enter) and also other like this -->
            <input type="text" name="age" id="age" placeholder="Enter your Age">
            <input type="text" name="gender" id="gender" placeholder="Enter your Gender">
            <input type="email" name="email" id="email" placeholder="Enter your Email">
            <input type="phone" name="phone" id="phone" placeholder="Enter your Phone no">
            <textarea name="other" id="other" cols="30" rows="10" placeholder="Enter any other information here"></textarea>
            <button class="btn">Submit</button>
            <!-- shortcut - button.btn for the above line -->
        </form>
    </div>
    <script src="index.js"></script>
</body>
</html>