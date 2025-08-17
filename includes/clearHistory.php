<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $data = file_get_contents("php://input");
    $decodedData = json_decode($data,  true);

    require_once "dbh.inc.php";

    $query = "DELETE FROM notifications WHERE Receiver = ?;";

    $stmt = $pdo->prepare($query);

    $stmt->execute([$decodedData]);
}