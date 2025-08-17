<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $data = file_get_contents("php://input");
    $decodedData = json_Decode($data, true);

    require_once "dbh.inc.php";

    try{

        $query = "DELETE FROM products WHERE product_name = ? && supplier = ? && price = ? && quantity = ? && date_issued = ?;";

        $stmt = $pdo->prepare($query);

        $stmt->execute([$decodedData[0], $decodedData[1], $decodedData[2], $decodedData[3], $decodedData[4]]);

        $query = null;
        $stmt = null;
        die();

    }
    catch(PDOException $e){
        echo "Deletion failed: " . $e->getMessage();
    }
}