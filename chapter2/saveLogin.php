<?php
    session_start();

    $validUsername = "fatin";
    $validPassword = "123456";

    $username = $_SESSION["username"] = $_POST["username"];
    $password = $_SESSION["password"] = $_POST["password"];

    if($username === $validUsername  && $password === $validPassword){
        echo "Hi! " . "<br>" . "Nice to meet you". "<br>";
        echo "Your username: " . $username . "<br> <br>"; 
        echo "Your password: " . $password . "<br> <br>";
    }else {
        echo "<p style='color:red; text-align:center;'>Invalid username or password!</p>";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="logout.php">
        <button class="logout-btn">Logout</button>
    </a>
</body>
</html>