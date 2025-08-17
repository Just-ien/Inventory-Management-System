<?php

$dsn = "mysql:host=localhost;dbname=productims;";

$dbUser = "root";

$dbPass = "";

try{

    $pdo = new PDO($dsn, $dbUser, $dbPass);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


}
catch(PDOException $e){
    echo "Connection Failed: " . $e->getMessage();
}