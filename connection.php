<?php
    $host = "localhost";
    $root = "root";
    $password = "";
    $database = "people";

    $connection = mysqli_connect($host, $root, $password, $database);

    if(!$connection){
        die("FAILED CONNECTION");
    }
?>