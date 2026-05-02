<?php

    //Connect database

    $dsn = 'mysql:host=localhost;dbname=shop';
    $username = 'root';
    $password = '';

    try {
        $conn = new PDO($dsn, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);
        // echo 'You Are Connected Welcome To Database';
    }
    catch(PDOException $e){
        echo 'Failed To Connect' . $e->getMessage();
    }

?>