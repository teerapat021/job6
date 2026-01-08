<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "cns68";

    $connect = mysqli_connect(hostname: $host,username: $user,password: $pass,database: $db);

    if(mysqli_connect_errno()){
        echo "Failed to connect to MySQL:" . mysqli_connect_error();
    exit();
    }
?>