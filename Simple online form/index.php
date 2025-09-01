

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Travel Form</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&family=Sriracha&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sriracha&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    
<?php
    $insert=false;
    if(isset($_POST['name'])){
    $server ="127.0.0.1:3307";
    $username="root";
    $password="";
    $database="trip";

    $con=mysqli_connect($server,$username,$password,$database);

    if(!$con){
        die("connection to this data base failed due to ".
        mysqli_connect_errno());
    }
    // echo "Success connecting to the database";
    
    // $name=$_POST['name'];
    $name   = $_POST["name"]??'';
    $gender=$_POST['gender'] ??'';
    $age=$_POST['age']??'';
    $email=$_POST['email']??'';
    $phone=$_POST['phone']??'';
    $other=$_POST['other']??'';

    $sql="INSERT INTO `trip`
     (`Name`, `Age`, `Gender`, `Email`, `Phone`, `other`, `dt`)
      VALUES ('$name', '$age', '$gender', '$email', '$phone', '$other',
      current_timestamp()
      );";
    // e    cho $sql;

    if($con->query($sql)==true){
        // echo "Successfully inserted.";
        $insert=true;
    }
    else{
        echo "ERROR: $sql <br> $con->error";
    }

    $con->close();
    }
?>

    <img class="bg" src="bg.jpg" alt="car">
    <div class="container">
        <h1>Welcome to GLA University US Trip form.</h1>
        <p>Enter your details and submit this from to confirm 
            participation in the trip.</p>
        <?php
        if($insert==true){
            echo "<p class='submitmsg'>Thanks for submitting this form. We are happy to se you joining forthe US Trip</p>";
        }
        ?>
        <form action="index.php" method="post">
            <input type="text" name="name" id="name" placeholder="Enter your Name">
            <input type="number" name="age" id="age" placeholder="Enter your Age">
            <input type="text" name="gender" id="gender" placeholder="Enter your Gender">
            <input type="email" name="email" id="email" placeholder="Enter your Email">
            <input type="phone" name="phone" id="phone" placeholder="Enter your Phone Number">
            <textarea name="other" id="other" cols="30" rows="10" placeholder="Enter any other Information here."></textarea> 
            <button class="btn">Submit</button>
            <!-- <button class="btn">Reset</button> -->


        </form>
    </div>
    <script src="index.js"></script>
</body>
</html>






<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>PHP first prgm</title>
</head>
<style>
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
.container{
    max-width: 80%;
    background-color: grey;
    margin: auto;
    padding: 23px;
}
</style>
<body >
    <div class="container">
        <h1>Lets learn about PHP</h1>
        <p>your party status is here</p>
        // $age=34;
        // function print5(){
            // echo "5";
        // }
        // print5();
    </div>
</body>
</html> -->

