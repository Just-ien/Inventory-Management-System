<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

    require_once "dbh.inc.php";

    $data = file_get_contents("php://input");
    $decodedData = json_decode($data, true);

    try{

        $query = "UPDATE users SET Username = ?, Email_Address = ?, Account_Type = ? WHERE Username = ? && Email_Address = ? && Account_Type = ?;";

        $stmt = $pdo->prepare($query);

        $stmt->execute([$decodedData[3], $decodedData[4], $decodedData[5], $decodedData[0], $decodedData[1], $decodedData[2]]);

        $query = null;
        $stmt = null;
        die();

    }
    catch(PDOException $e){
        echo "Update failed: " . $e->getMessage();
    }

}