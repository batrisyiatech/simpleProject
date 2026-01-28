<?php

    echo ("2.5.1");
        //date() function
        echo ("example 1");
        // Prints the day
        echo date("l") ."<br>";
        // Prints the day, date, month, year, 
        // time, AM or PM
        echo date("l jS\of F Y h:i:s A");

        // echo ("example 2");
        // $season = array("Durian", "Petai", "Manggis"); 
        // echo “Now is season of" . $season[0] . ", " . $season [1] . " and " . $season [2] . ".";

        // echo ("example 3");
        // $myfile= fopen("note1.txt", "r") or die("Unable to open file!");
        // echo fread($myfile,filesize("note1.txt"));
        // fclose($myfile);

    // echo ("2.5.2");
    // //user-defined function
    //     echo ("example 1");
    //      function example1()
    //     {
    //         echo "Welcome to PMJ";
    //     }
    //     //calling the function
    //     example1();

    //     echo ("example 2");
    //     function example2()
    //     {
    //         echo "DFT50193 <br>";
    //         echo "WEB PROGRAMMING";
    //         echo "@ JTMK PMJ";
    //     }
    //     //calling the function
    //     example2();

    // echo ("2.5.3");
    // //argument function
    //     echo ("example 1");
    //     function familyName($fname) 
    //     {
    //         echo "Siti$fname.<br>";
    //     }
    //     familyName("Sarah");
    //     familyName("Hamidah");
    //     familyName("Nurhaliza");
    //     familyName("Fatimah");
    //     familyName("Kasim");

    //     echo ("example 2");
    //     function mycolor($a,$b)
    //     {
    //         //code of function body
    //         echo $a." ".$b;
    //     }
    //     echo "The two colorsare:-<br>";
    //     mycolor("Blue","Green");

    //     echo ("example 3");
    //     function max1($a,$b,$c)
    //     {
    //         $d = $a + $b + $c;
    //         return($d); 
    //     }
    //     $k = max1(100,200,50);
    //     echo "The sum of three numbers is:".$k;

    // echo ("2.5.4");
    // //global variable function
    //     echo ("example 1");
    //     $x = 10; // global scope
    //     function myVar() {
    //         echo "<p> Variable x INSIDE function is: $x </p>";
    //     }
    //     myVar();
    //     echo "<p> Variable x OUTSIDE function is: $x </p>";

    //     echo ("example 2");
    //     function myVar() {
    //         $x = 20; // local scope
    //         echo "<p> Variable x INSIDE function is: $x </p>";
    //     }
    //     myVar();
    //     echo "<p> Variable x OUTSIDE function is: $x </p>";

    // echo ("2.5.5");
    // //include function
    //  <!DOCTYPE html>
    // <html>
    // <head>
    //     <title>DFT50193 WEB PROGRAMMING</title>
    // </head>
    // <body>
    // <?php include "header.php"; ?>
    // <?php include "menu.php"; ?>
    //     <h2>Welcome to Web Programming Tutorial Website!</h2>
    //     <p>Here you will find lots of useful information.</p>
    //     <p>&nbsp;</p>
    // <?php include "footer.php"; ?>
    // </body>
    // </html>

    // <div style="background-color:#679BB7; padding:10px;">
    // <h2 style="font-size:18px; margin:10px 0;">DFT50193 TUTORIAL</h2>
    // </div>

    // <div style="background-color:#bbd2df; text-align:left; padding:10px;">
    // <a style="color:#3d677e;" href="#">Home</a> | 
    // <a style="color:#3d677e;" href="#">About</a> | 
    // <a style="color:#3d677e;" href="#">Contact</a>
    // </div>

    // <div style="background-color:#679BB7; padding:10px;">
    //     <p style="margin:5px;">Copyright &copy; 2021 PBU WEBSITE</p>
    // </div>

 ?>