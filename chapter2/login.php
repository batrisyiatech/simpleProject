<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <form action="saveLogin.php" method="post">
        Username : <input type="text" name="username" required> <br/> <br/>
        Password : <input type="password" name="password" required> <br/> <br/>
        <input type="submit" value="Login" class="submit-btn">
    </form>
</body>
</html>


