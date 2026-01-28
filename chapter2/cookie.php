<?php
    //2.7.2
    //setcookie(name,value,expire); 
?>



<?php
    // setcookie("shortName","Ryu",time()+3600); //global variable

    //COOKIE
    //2.7.3
    // echo"chapter 2.7.3 :" . " ";
    // //name:user, value assign:Dollah, expire after one hour
    // //example 1
    // setcookie("fullName","Fatin",time()+3600);
    // setcookie("age","20",time()+3600);
    // echo "hi " . $_COOKIE["fullName"] . " " . $_COOKIE["age"];

    //example 2
    //name:user, value assign:Dollah, expire after one month
    // $expire = time()+60*60*24*30;
    // setcookie("user","Dollah",$expire);

    //  // //2.7.4
    // echo"chapter 2.7.4";
    // // //store data using variable 
    // // //cookie remove when browser restarted 
    // // //use isset() function : find out if cookie has setcookie
    // $user = "user";
    // $value = "Rosmah";
    // setcookie($user,$value,time()+86400)

    // // //2.7.5
    // echo"chapter 2.7.5: ";
    // // //Retrieve cookie value
    // // //use global variable $_COOKIE 
    // $user = "Rosmah";
    // echo "Selamat Petang " . $_COOKIE["shortName"] . "<br>";
    // echo "Umur: " . $_COOKIE["age"];

     // //value is set
    // $user = "user";
    // $value = "Rosmah";
    // setcookie($user, $value,time()+(86400*30));
    // if(isset($_COOKIE["user"])) {
    //     echo "Hi" . $_COOKIE["user"] . "<br>"
    // } else {
    //     echo "Welcome guest! <br>";
    // }

    // //value not set
    // if(isset($_COOKIE["user"])) {
    //     echo "Hi" . $_COOKIE["user"] . "<br>"
    // } else {
    //     echo "Welcome guest! <br>";
    // }

    //2.7.6
    // echo"chapter 2.7.6";
    //delete cookie
    // setcookie("user","" ,time()-3600)

    //SESSION
    //2.7.8
    //call session_start function, store values in $_SESSION array variable
    // echo"chapter 2.7.8";
    //session_start();

    //2.7.9
    // echo"chapter 2.7.9";
    //session_start();
    //<?php
     $_SESSION["userid"] = "fatin";
     $_SESSION["accesslevel"] = "studentpage";

     $userid = $_SESSION["userid"]; //session sebagai variable
     $accesslevel = $_SESSION["accesslevel"];
     echo "Session variables are set." . "<br>" . "<br>";
     echo "Nama: <STRONG>" . $userid . "<STRONG>" . "<br>" . "<br>";
     echo "Access: <STRONG>" . $accesslevel . "<STRONG>";
    //?

    //2.7.10
    // echo"chapter 2.7.10";
    //echo "example 1";
    //session_destroy() : delete session data
    //mostly at logout.php
    //session_destroy();

    //echo "example 2";
    //unset() : free specified session variable
    //unset($_SESSION['accesslevel']);
?>

