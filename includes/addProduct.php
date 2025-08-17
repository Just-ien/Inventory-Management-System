<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

    require_once "dbh.inc.php";

    $data = file_get_contents("php://input");
    $decodedData = json_decode($data, true);


    try{

        $query = "INSERT INTO products(product_name, supplier, price, quantity, date_issued) VALUES(?, ?, ?, ?, ?);";

        $stmt = $pdo->prepare($query);

        $stmt->execute([$decodedData["name"], $decodedData["supplier"], $decodedData["price"], $decodedData["quantity"], $decodedData["dateAdded"]]);
        
        $query = null;
        $stmt = null;
        die();

    }
    catch(PDOException $e){
        echo "Insertion Failed: " . $e->getMessage();
    }

}