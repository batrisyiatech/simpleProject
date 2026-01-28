<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!--example 1-->
    <!-- <form method="get">
        Email: <input type="text" name="email">
        <input type="submit" value="Check Email">
    </form> -->

<!--example 2-->
    <!-- <form method="get">
        Search : <input type="text" name="search">
        <input type="submit" value="Search">
    </form> -->

    <form method='post' action="secure.php">
        Question: <input type='text' name='question'/>
        <br />
        <input type='submit' />
    </form> 
</body>
</html>

<?php

    // echo("2.8.1");
    // //filter_input() :  validate variables from insecure sources
    // //prevent some potential security threat like SQL Injection
    // // a) apply filtering input
    // //  syntax : filter_input( $type, $variable_name, $filter, $options)

    // echo("example 1");
    //
    // if(isset($_GET["email"])) {
    //     if(!filter_input(INPUT_GET, "email", FILTER_VALIDATE_EMAIL) === false)
    //         {
    //             echo("Valid email");
    //         } else {
    //             echo ("Invalid email");
    //         }
    // }

    // echo("example 2" . "<br>");
    
    // Input type:INPUT_GET input name:search
    // filter name:FILTER_SANITIZE_SPECIAL_CHARS (escapes special characters)
    // $search_variable_data = filter_input(INPUT_GET,
    //     'search', FILTER_SANITIZE_SPECIAL_CHARS);

    // // Input type:INPUT_GET input name:search
    // // filter name:FILTER_SANITIZE_ENCODED
    // $search_url_data = filter_input(INPUT_GET,
    //     'search', FILTER_SANITIZE_ENCODED);

    // echo "Search for $search_variable_data.\n";

    // echo "<a href='?search=$search_url_data'>Search again.</a>";

    // echo("2.8.2");
    echo "Altered Text: " . $_POST['question'];
?>


