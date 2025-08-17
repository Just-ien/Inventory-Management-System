<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){
    require_once "dbh.inc.php";
    $data = file_get_contents("php://input");
    $decodedData = json_decode($data, true);

    try{

        $query = "INSERT INTO users(Username, Email_Address, Password, Account_Type) VALUES(?, ?, ?, ?);";

        $stmt = $pdo->prepare($query);

        //encrypt pass first
        $encryptedPassword = password_hash($decodedData["password"], PASSWORD_DEFAULT);

        $stmt->execute([$decodedData["name"], $decodedData["email"], $encryptedPassword, $decodedData["role"]]);

        $query = null;
        $encryptedPassword = null;
        $stmt = null;
        die();
       

    }
    catch(PDOException $e){
        echo "Insert Failed: " . $e->getMessage();
    }
}