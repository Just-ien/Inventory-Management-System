<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){
    require_once "./dbh.inc.php";
    $data = file_get_contents("php://input");
    $decodedData = json_decode($data, true);

    try{    

        $query2 = "SET SQL_SAFE_UPDATES = 0;";
        $stmt2 = $pdo->prepare($query2);
        $stmt2->execute();

        if(sizeOf($decodedData) > 6){
            $query = "UPDATE products SET product_name = ?, supplier = ?, price = ?, quantity = ?, date_issued = ? WHERE product_name = ? && supplier = ? && price = ? && quantity = ? && date_issued = ?;";

            $stmt = $pdo->prepare($query);
    
            $stmt->execute([$decodedData[5], $decodedData[6], $decodedData[7], $decodedData[8], $decodedData[9], $decodedData[0], $decodedData[1], $decodedData[2], $decodedData[3], $decodedData[4]]);
    
            $query = null;
            $stmt = null;
            $query2 = null;
            $stmt2 = null;
            die();
        }
        else{
            $query = "UPDATE products SET quantity = ? WHERE product_name = ? && supplier = ? && price = ? && quantity = ? && date_issued = ?;";

            $stmt = $pdo->prepare($query);
            $stmt->execute([$decodedData[5], $decodedData[0], $decodedData[1], $decodedData[2], $decodedData[3], $decodedData[4]]);

            $query = null;
            $stmt = null;
            die();
        }
      

    }
    catch(PDOException $e){
        echo "Update failed." . $e->getMessage();
    }
}