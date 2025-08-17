<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

    require_once "dbh.inc.php";

    $data = file_get_contents("php://input");
    $decodedData = json_decode($data, true);

    try{

        $query = "INSERT INTO notifications(Receiver, Message, Sender) VALUES(?, ?, ?);";

        $stmt = $pdo->prepare($query);
        $stmt->execute([$decodedData[0], $decodedData[1], $decodedData[2]]);

        echo json_encode(["receiver" => $decodedData[0], "content" => $decodedData[1], "sender" => $decodedData[2]]);

        $query = null;
        $stmt = null;
        die();

    }
    catch(PDOException $e){
        echo "Delivery Failed: " . $e->getMessage();
    }


}