<?php


if($_SERVER["REQUEST_METHOD"] == "POST"){

    require_once "dbh.inc.php";

    $data = file_get_contents("php://input");
    $decodedData = json_decode($data, true);


    try{

         //destroy every product related to the user
        $query2 = "DELETE FROM products WHERE supplier = ?;";
        $stmt2 = $pdo->prepare($query2);
        $stmt2->execute([$decodedData[0]]);

        $query = "DELETE FROM users WHERE Username = ? && Email_Address = ? && Account_Type = ?;";

        $stmt = $pdo->prepare($query);
        $stmt->execute([$decodedData[0], $decodedData[1], $decodedData[2]]);

       

        $query = null;
        $query2 = null;
        $stmt = null;
        $stmt2 = null;
        die();

    }
    catch(PDOException $e){
        echo "Deletion failed: " . $e->getMessage();
    }

}