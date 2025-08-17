<?php
 
 if($_SERVER["REQUEST_METHOD"] == "POST"){

    require_once "dbh.inc.php";

    $data = file_Get_contents("php://input");
    $decodedData = json_decode($data, true);

    try{

        $query = "UPDATE products SET quantity = ? WHERE product_name = ? && price = ? && supplier = ? && quantity = ? && date_issued = ?;";

        $stmt = $pdo->prepare($query);
        $stmt->execute([$decodedData[3], $decodedData[0], $decodedData[2], $decodedData[1], $decodedData[5], $decodedData[4]]);

        $query = null;
        $stmt = null;
        die();

    }
    catch(PDOException $e){
        "Purchase Failed: " . $e->getMessage();
    }


 }