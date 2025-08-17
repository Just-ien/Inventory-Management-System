<?php

    class Product{

        public $name;
        public $supplier;
        public $price;
        public $quantity;
        public $dateAdded;

        public function __construct($name, $supplier, $price, $quantity, $dateAdded){
            $this->name = $name;
            $this->supplier = $supplier;
            $this->price = $price;
            $this->quantity = $quantity;
            $this->dateAdded = $dateAdded;
        }



    }

    class User{

        public $name;
        public $email;
        public $password;
        public $role;
 
        public function __construct($name, $email, $password, $role){
         $this->name = $name;
         $this->email = $email;
         $this->password = $password;
         $this->role = $role;
        }
     }

     class Message{
        public $receiver;
        public $content;
        public $sender;

        public function __construct($receiver, $content, $sender){
            $this->receiver = $receiver;
            $this->content = $content;
            $this->sender = $sender;
        }
     }

?>


<?php
    $authentication = "NO";
    $name = "";
    $email = "";
    $password = "";
    $role = "";
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        require_once "./includes/dbh.inc.php";
        $data = file_get_contents("php://input");
        $decodedData = json_decode($data, true);

        try{          

            $query = "SELECT * FROM users WHERE Username = ?;";

            $stmt = $pdo->prepare($query);

            $stmt->execute([$decodedData[0]]);

            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if($row){
                if(password_verify($decodedData[1], $row["Password"])){
                    $authentication = "YES";
                    $name = $row["Username"];
                    $email = $row["Email_Address"];
                    $password = $row["Password"];
                    $role = $row["Account_Type"];
                }
            }
            
            
            echo json_encode(["auth" => $authentication, "name" => $name, "email" => $email, "password" => $password, "role" => $role]);

            $query = null;
            $stmt = null;
            die();

        }
        catch(PDOException $e){
            echo "Logged in failed: " . $e->getMessage();
        }
    }
    

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inventory Management System</title>

    <style>

        *{
            box-sizing: border-box;
        }

        @font-face{
            font-family: "Determination";
            src: url("./designs/pixel_operator/PixelOperator-Bold.ttf") format("truetype");
        }

        body{
            color: white;
            font-family: "Determination";
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-image: url("./designs/loginbackground.png");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            background-color: black;
        }

        #loginForm{
            display: flex;
            margin-top: 10%;
            height: 350px;
            width: 500px;
            background-color: black;
            border: 3px inset white;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            font-family: "Determination";
            letter-spacing: 3px;
            color: white;
        }

        #logins{
            margin-right: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        #btnLogin{
            width: 120px;
            height: 50px;
            font-family: "Determination";
            cursor: pointer;
            font-size: 2em;
            border-radius: 5%;
            border: 5px solid#FF7F27;
            color: #FF7F27;
            background-color: unset;
        }

        #btnLogin:hover{
            border: 5px solid #FFFF00;
            color: #FFFF00;
        }

        #btnGoRegister{
            bottom: 10%;
            width: 120px;
            height: 50px;
            font-family: "Determination";
            cursor: pointer;
            font-size: 1.5em;
            border-radius: 5%;
            border: 5px solid#FF7F27;
            color: #FF7F27;
            background-color: unset;
        }
        #btnGoRegister:hover{
            border: 5px solid #FFFF00;
            color: #FFFF00;
        }

        #logInBg{
            background-image: url("./designs/logInBg.png");
            height: 340px;
            width: 232px;
            background-repeat: no-repeat;
            image-rendering: pixelated;
        }

        #btnContainer{
            display: flex;
            flex-direction: column;
            row-gap: 7px;
        }

        #registerForm{
            margin-top: 2%;
            height: 500px;
            width: 400px;
            background-color: black;
            border: 3px inset white;
            display: none;
            flex-direction: column;
            justify-content: space-evenly;
            align-items: center;
            font-family: "Determination";
            color: white;
        }

        #btnRegister{
            width: 120px;
            height: 50px;
            font-family: "Determination";
            cursor: pointer;
            font-size: 1.5em;
            border-radius: 5%;
            border: 5px solid#FF7F27;
            color: #FF7F27;
            background-color: unset;
        }

        #btnRegister:hover{
            border: 5px solid #FFFF00;;
            color: #FFFF00;
        }

        #btnGoLogin{
            width: 120px;
            height: 50px;
            font-family: "Determination";
            cursor: pointer;
            font-size: 1.5em;
            border-radius: 5%;
            border: 5px solid#FF7F27;
            color: #FF7F27;
            background-color: unset;
        }

        #btnGoLogin:hover{
            border: 5px solid #FFFF00;
            color: #FFFF00;
        }

        #selectRole{
            width: 120px;
            height: 30px;
            font-family: "Determination";
            color:#FF7F27;
            background-color: unset;
            border: 3px solid #FF7F27;
        }
        
        #selectRole:hover{
            border: 3px solid #FFFF00;
            color: #FFFF00;
        }

        #selectRole option{
            background-color: black;
        }

        #btnContainer2{
            display: flex;
            flex-direction: row;
            gap: 5%;
            margin-bottom: 3%;
        }
      
        #container{
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .td-class{
            border-right: 3px inset white;
        }

        #popup{
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 300px;
            width: 300px;
            background-color: white;
            position: absolute;
            top: 50;
            right: 50;
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-shadow: 0px 0px 5px black;
            color: white;
            flex-wrap: wrap;
            text-align: center;
            border: 1px solid black;
            box-shadow: 0px 2px 10px black;
        }

        #button-close{
            cursor: pointer;
            width: 160px;
            height: 40px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            border-radius: 5%;
            background-color: red;
            color: white;
            transition: background-color, 0.5s, transform, 1s;
        }
        #button-close:hover{
            background-color: rgb(0, 128, 255);
            transform: scale(1.1);
        }

        .blur{
            pointer-events: none;
            filter: blur(5px);
        }

        #loading-window{
            font-family: "Determination";
            height: 300px;
            width: 300px;
            background-color: black;
            position: absolute;
            top: 50;
            right: 50;
            display: none;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            color: white;
            flex-wrap: wrap;
            text-align: center;
            border: 5px solid white;
        }

        #loading-bar{
            height: 60px;
            width:100%;
            border: 3px solid black;
            display: flex;
            flex-direction: row;
        }

        #bar{
            background-color: white;
            height: 55px;
            width: 0;
        }

        #message-log{
            height: auto;
            width: 500px;
            background-color: black;
            display: none;
            flex-direction: column;
            text-align: center;
            justify-content: center;
            align-items: center;
            font-family: "Determination";
            position: absolute;
            top: 50;
            right: 50;
            flex-wrap: wrap;
            border: 5px solid white;
            color: white;
            
            /* will have 4 contents. Welcome message, container, exit and clear button */
        }

        #message-log-container{
            margin-bottom: 20%;
            align-self: center;
        }

        #cont{
            overflow-y: auto;
        }

        #btn-container{
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            gap: 20%;
        }

        #button-close2{
            font-family: "Determination";
            height: 50px;
            width: 100px;
            background-color: unset;
            border: 5px solid #FF7F27;
            text-align: center;
            font-size: 2em;
            color: #FF7F27;
            cursor: pointer;
        }
        #button-close2:hover{
            border: 5px solid #FFFF00;
            color: #FFFF00;
        }


        #button-clear{
            font-family: "Determination";
            height: 50px;
            width: 100px;
            background-color: unset;
            border: 5px solid #FF7F27;
            text-align: center;
            font-size: 2em;
            color: #FF7F27;
            cursor: pointer;
        }
        #button-clear:hover{
            border: 5px solid #FFFF00;
            color: #FFFF00;
        }

        #btns-container{
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1%;
        }

        #adminSearch{
            margin-top: 2%;
            display: none;
        }


        #profile-page{
            display: absolute;
            top: 50;
            left: 50;
            margin-top: 10%;
            height: 300px;
            width: 380px;
            background-color: black;
            display: none;
            flex-direction: column;
            border: 10px outset white;
            justify-content: center;
            align-items: center;
            color: white;
            text-shadow: 0px 0px 3px black;
            text-align: center;
            letter-spacing: 3px;
            font-family: "Determination";
            flex-wrap: wrap;
        }

        #profile-close-button{
            height: 30px;
            width: 30px;
            background-color: red;
            border: 3px solid black;
            position: inherit;
            margin-top: -65px;
            margin-left: -330px;
            text-align: center;
            font-size: 20px;
            color: white;
            cursor: pointer;
            font-family: "Determination";
        }
        #profile-close-button:active{
            background-color: brown;
            font-size: 25px;
        }

        #profile-picture{
            height: 100px;
            width: 100px;
            background-color: plum;
            border: 6px inset plum;
        }
        
        #btnDeleteAccount{
            width: 110px;
            border: 5px solid #FF7F27;
            color: #FF7F27;
            background-color: unset;
            cursor: pointer;
            font-family: "Determination";
            font-size: 1.5em;
        }
        #btnDeleteAccount:hover{
           border: 5px solid #FFFF00;
           color: #FFFF00;
        }

        td{
            border-right: 3px inset white;
            text-align: center;
            background-color: black;
            height: 60px;
        }

        #credentials{
            margin-top: 10%;
            height: 300px;
            width: 500px;
            background-color: black;
            border: 5px inset white;
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-family: "Determination";
            text-align: center;
        }
        #credentials2{
            margin-top: 10%;
            height: 300px;
            width: 500px;
            background-color: black;
            border: 5px inset white;
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-family: "Determination";
            text-align: center;
        }

        #closeButton1{
            font-family: "Determination";
            height: 30px;
            width: 30px;
            background-color: red;
            border: 3px solid black;
            position: absolute;
            margin-top: -270px;
            margin-left: -470px;
            text-align: center;
            font-size: 20px;
            color: white;
            cursor: pointer;
        }
        #closeButton2{
            font-family: "Determination";
            height: 30px;
            width: 30px;
            background-color: red;
            border: 3px solid black;
            position: absolute;
            margin-top: -270px;
            margin-left: -470px;
            text-align: center;
            font-size: 20px;
            color: white;
            cursor: pointer;
        }

        .btns{
            height: 30px;
            width: 60px;
            font-family: "Determination";
            background-color: unset;
            color: #FF7F27;
            border: 3px solid #FF7F27;
            border-radius: 5%;
            cursor: pointer;
        }
        .btns:hover{
            border: 3px solid #FFFF00;
            color: #FFFF00;
        }

        select{
            font-family: "Determination";
            color: #FF7F27;
            background-color: unset;
            border: 3px solid #FF7F27;
            cursor: pointer;
        }
        select:hover{
            border: 3px solid #FFFF00;
            color: #FFFF00;
        }
        select option{
            background-color: black;
            cursor: pointer;
        }

        #btnAddProduct{
            width: 120px;
            height: 50px;
            font-family: "Determination";
            cursor: pointer;
            font-size: 2em;
            border-radius: 5%;
            border: 5px solid#FF7F27;
            color: #FF7F27;
            background-color: unset;
        }
        #btnAddProduct:hover{
            border: 5px solid #FFFF00;
            color: #FFFF00;
        }

        .options{
            display: flex;
            flex-direction: row;
            gap: 5%;
            justify-content: center;
            align-items: center;
        }

        #credentials3{
            margin-top: 10%;
            height: 350px;
            width: 500px;
            background-color: black;
            border: 5px solid white;
            display: none;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            font-family: "Determination";
            text-align: center;
        }

        #requirements{
            margin-bottom: 18%;
            display: flex;
            flex-direction: column;
            font-family: "Determination";
            color: white;
            text-align: start;
        }

        #dialogue{
            display: flex;
            flex-direction: column;
            position: absolute;
            top: 410px;
            left: 607px;
            width: 493px;
            height: 110px;
            background-color: unset;
            border: 3px solid white;
            font-family: "Determination";
        }

        #response-container{
            display: flex;
            flex-direction: row;
            justify-content: space-evenly;
            align-items: center;
        }

        #response1{
            display: flex;
            flex-direction: row;
            gap: 3%;
        }

        #btnThanks{
            background-color: unset;
            height: 50px;
            width: 120px;
            font-family: "Determination";
            color: white;
            border: none;
            font-size: 1.5em;
            cursor: pointer;
        }

        #response2{
            display: flex;
            flex-direction: row;
            gap: 3%;
        }

        #btnCocky{
            background-color: unset;
            height: 50px;
            width: 120px;
            font-family: "Determination";
            color: white;
            border: none;
            font-size: 1.5em;
            cursor: pointer;
        }
        
        #choice1{
            display: none;
        }

        #choice2{
            display: none;
        }

        #response1:hover #choice1{
            display: block;
        }
        #response2:hover #choice2{
            display: block;
        }

        #menu{
            position: absolute;
            left: 5%;
            top: 10%;
            height: 300px;
            width: 200px;
            background-color: black;
            border: 5px solid white;
            display: none;
            flex-direction: column;
            justify-content: space-evenly;
            align-items: center;
        }

        #item1{
            display: flex;
            flex-direction: row;
            justify-content: space-evenly;
            align-items: center;
        }
        #item1:hover #pointer1{
            display: block;
        }

        #notifications{
            text-align: center;
            align-items: center;
            height: 50px;
            width: 60px;
            cursor: pointer;
            background-color: unset;
            box-shadow: 0px 3px 5px black;
            color: white;
            font-family: "Determination";
            font-size: 2em;
        }

        #item2{
            display: flex;
            flex-direction: row;
            justify-content: space-evenly;
            align-items: center;
        }
        #item2:hover #pointer2{
            display: block;
        }

        #profile{
            text-align: center;
            align-items: center;
            height: 50px;
            width: 60px;
            cursor: pointer;
            background-color: unset;
            box-shadow: 0px 3px 5px black;
            color: white;
            font-family: "Determination";
            font-size: 2em;
        }

        #item3{
            display: flex;
            flex-direction: row;
            justify-content: space-evenly;
            align-items: center;
        }
        #item3:hover #pointer3{
            display: block;
        }

        #btn-logout{
            text-align: center;
            align-items: center;
            height: 50px;
            width: 60px;
            cursor: pointer;
            background-color: unset;
            box-shadow: 0px 3px 5px black;
            color: white;
            font-family: "Determination";
            font-size: 2em;
        }

        #pointer1{
            display: none;
        }
        #pointer2{
            display: none;
        }
        #pointer3{
            display: none;
        }

        #farewell{
            height: 300px;
            width: 500px;
            background-color: black;
            border: 5px solid white;
            display: none;
            flex-direction: column;
            justify-content: space-evenly;
            align-items: center;
            font-family: "Determination";
            color: white;
        }

        #farewellOptions{
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            gap: 20%;
        }

        #btnDelete{
            width: 120px;
            height: 50px;
            font-family: "Determination";
            cursor: pointer;
            font-size: 2em;
            border-radius: 5%;
            border: 5px solid#FF7F27;
            color: #FF7F27;
            background-color: unset;
        }
        #btnDelete:hover{
            border: 5px solid #FFFF00;
            color: #FFFF00;
        }
        #btnCancel{
            width: 120px;
            height: 50px;
            font-family: "Determination";
            cursor: pointer;
            font-size: 2em;
            border-radius: 5%;
            border: 5px solid#FF7F27;
            color: #FF7F27;
            background-color: unset;
        }
        #btnCancel:hover{
            border: 5px solid #FFFF00;
            color: #FFFF00;
        }

        #deleteMsg{
            margin-top: 5%;
            height: 300px;
            width: 500px;
            background-color: black;
            border: 5px solid white;
            display: none;
            flex-direction: column;
            justify-content: space-evenly;
            align-items: center;
            font-family: "Determination";
            color: white;
        }
        #frame{
            margin-top: 5%;
            height: 200px;
            width: 215px;
            background-image: url("./designs/goodbye.gif");
        }
        #btnBye{
            width: 120px;
            height: 60px;
            font-family: "Determination";
            color:#FF7F27;
            background-color: unset;
            border: 5px solid #FF7F27;
            cursor: pointer;
            font-size: 3em;
        }
        #btnBye:hover{
            border: 5px solid #FFFF00;
            color: #FFFF00;
        }

    </style>

  
</head>
<body>
    <!-- warning1 -->
    <div id = "credentials">
        <button id = "closeButton1">X</button>
        <img src = "./designs/guide.png" style = "height: 200px; width: 200px">
        <h2 style = "color: white;">*Make sure to enter your <span style = "color: yellow;">Username</span> and <span style = "color: yellow;">Password</span>.</h2>
     </div>

    <!-- warning2-->
     <div id = "credentials2">
        <button id = "closeButton2">X</button>
        <img src = "./designs/guide2.png" style = "height: 200px; width: 200px; margin-right: 2%;">
        <h2 style = "color: white;">*Oh no! Account not found. Please check your credentials!</h2>
     </div>

     <!-- warning3 -->
     <div id = "credentials3">
        <img src = "./designs/guide3.png" style = "margin-bottom: 6%; margin-right: 5%;">
        <div id = "requirements">
            <h3>*Unique Username</h3>
            <h3>*Valid Email Address</h3>
            <h3>*Password length is greater than or equal to 8</h3>
            <h3>*All Fields are not empty</h3>
            <div id = "dialogue">
                <p style = "margin-left: 1%;">*Heya, I-I just wanted to let ya know about the <span style = "color: yellow;">requirements!</span></p>
                <div id = "response-container">
                    <div id = "response1">
                        <img src = "./designs/pointer.png"  id = "choice1" style = "height: 20px; width: 30px; margin-top: 10%;">
                        <button id = "btnThanks">Thanks!</button>
                    </div>
                    <div id = "response2">
                        <img src = "./designs/pointer.png"  id = "choice2" style = "height: 20px; width: 30px; margin-top: 10%;">
                        <button id = "btnCocky">I know that!</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

   
    <div id = "message-log">
        <h1>Sales & Transactions Log</h1>
        <div id = "cont">
            <table id = "message-log-container" style = "table-layout: fixed; width: 100%; border: 3px inset white">
                <tr>
                    <th>Message</th>
                    <th>Date</th>
                </tr>
                <tbody id = "table2">
                    <!--content heer.-->
                </tbody>
            </table>
       </div>
       <div id = "btn-container">
            <button id = "button-close2">Close</button>
            <button id = "button-clear">Clear</button>
        </div>
    </div>

    <div id = "profile-page">
        <div id = "profile-close-button">X</div>
        <div id = "profile-picture">
            <img src = "./designs/profile-picture.jpg" style = "height: 100px; width: 100px;">
        </div>
        <h2 id = "username"></h2>
        <button id = "btnDeleteAccount">DELETE</button>
        <span style = "position: absolute; top: 430px;">*Despite everything, it's still you.</span>
    </div>
   
    <div id = "deleteMsg">
        <div id = "frame"></div>
        <p id = "finalMessage"></p>
        <button id = "btnBye">FLEE</button>
    </div>

    <div id = "container">
    <!--main page-->
        <div id = "farewell">
            <p>*Are you sure you want to <span style = "color: red;">DELETE</span> your account?</p>
            <div id = "farewellOptions">
                <button id = "btnDelete">DELETE</button>
                <button id = "btnCancel">CANCEL</button>
            </div>
        </div>

        <div id = "menu">
            <div id = "item1">
                <img src = "./designs/pointer.png" id = "pointer1" style = "height: 20px; width: 30px; margin-right: 10%; margin-bottom: 0%;">
                <div id = "notifications" style = "margin-right: 5%;">NOTIFS</div>
            </div>
            <div id = "item2">
                <img src = "./designs/pointer.png" id = "pointer2" style = "height: 20px; width: 30px; margin-right: 10%; margin-bottom: 0%;">
                <div id = "profile" style = "margin-right: 5%;">PROFILE</div>
            </div>
            <div id = "item3">
                <img src = "./designs/pointer.png" id = "pointer3" style = "height: 20px; width: 30px; margin-right: 10%; margin-bottom: 13%;">
                <div id = "btn-logout" style = "margin-right: 5%;">LOGOUT</div>
            </div>
        </div>
        <h1 id = "hGreetings"></h1>
        <br>
        <br>
        <label>Add a product</label>
        <br>
        <label for = "txtProductName">Product Name: </label>
        <input type = "text" id = "txtProductName" placeholder = "Kangkong Chips">
        <br>
        <br>
        <label for = "txtProductPrice">Price: </label>
        <input type = "number" id = "txtProductPrice" placeholder = "149.00">
        <br>
        <br>
        <label for = "txtProductQuantity">Quantity: </label>
        <input type = "number" id = "txtProductQuantity" placeholder = "1">
        <br>
        <br>
        <button id = "btnAddProduct">ADD</button>
        <br>
        <br>
        <label for = "txtSearch">Looking for something?</label>
        <br>
        <input type = "text" id = "txtSearch" placeholder = "Yotsuba">

        <table style = "table-layout: fixed; width: 100%; border: 3px outset white; margin-top: 1%;">

            <tr>
                <th style = "border: 1px inset white">ID</th>
                <th style = "border: 1px inset white">Supplier Name</th>
                <th style = "border: 1px inset white">Price</th>
                <th style = "border: 1px inset white; background-color: black;">Item Name</th>
                <th style = "border: 1px inset white">Quantity</th>
                <th style = "border: 1px inset white">Date Issued</th>
                <th style = "border: 1px inset white">Options</th>
            </tr>

            <!--new table children will be added here.-->
            <tbody id = "table">
                
            </tbody>
        </table>
        <div id = "adminSearch">
            <label for = "txtSearchUser">Looking for someone?</label>
            <br>
            <input type = "text" id = "txtSearchUser" placeholder = "Calpy">
        </div>
        <table id = "table3" style = "table-layout: fixed; width: 100%; border: 3px outset white; margin-top: 1%; display: none">
            <tr>
                <th style = "border: 1px inset white; background-color: black;">User UID</th>
                <th style = "border: 1px inset white; background-color: black;">USERNAME</th>
                <th style = "border: 1px inset white; background-color: black;">EMAIL ADDRESS</th>
                <th style = "border: 1px inset white; background-color: black;">ACCOUNT TYPE</th>
                <th style = "border: 1px inset white; background-color: black;">CONTROLS</th>
            </tr>

            <tbody id = "adminTable">

            </tbody>
        </table>
        
    </div>

    <!-- pop up message -->
    <div id = "popup">
        <h1>OOPS!</h1>
        <p>Looks like this item is out of stock.</p>
        <p>Please check again later for further restocks!</p>
        <button id = "button-close">I understand!</button>
    </div>


    <!--register form-->
      <form id = "registerForm">
        <label for="txtUser">Username: </label>
        <br>
        <input type = "text" id = "txtUser" placeholder="Carlo">
        <br>
        <br>
        <label for="txtEmail">Email Address: </label>
        <br>
        <input type = "email" id = "txtEmail" placeholder = "j@gmail.com">
        <br>
        <br>
        <label for="txtPass">Password: </label>
        <br>
        <input type = "password" id = "txtPass">
        <br>
        <br>
        <label for="selectRole">Account Type: </label>
        <br>
        <select id = "selectRole">
            <option value = "ADMIN">Admin</option>
            <option value = "STAFF">Staff</option>
            <option value = "SUPPLIER">Supplier</option>
        </select>
        <br>
        <br>
        <div id = "btnContainer2">
            <button id = "btnRegister">Register</button>
            <button id = "btnGoLogin">Go Log in</button>
        </div>
     </form>


    
    <!-- login form -->
    <div id = "loading-window">

        <h1 id = "signIn">Signing in...</h1>
        <img src = "./designs/loading.gif" style = "height: 100px; width: 100px;">
        <div id = "loading-bar">
            <div id = "bar"></div>
        </div>
        
    </div>

    <form id = "loginForm">
        <div id = "logInBg">

        </div>
        <div id = "logins">
            <label for = "txtName">Username: </label>
            <br>
            <input type = "text" id = "txtName" placeholder = "Justine">
            <br>
            <br>
            <label for = "txtPassword">Password: </label>
            <br>
            <input type = "password" id = "txtPassword">
            <br>
            <br>
            <div id = "btnContainer">
                <button id = "btnLogin">LOG IN</button>
                <button id = "btnGoRegister">REGISTER</button>
            </div>
        </div>
        </form>


    <script src="http://code.jquery.com/jquery-1.9.0rc1.js"></script>
    <script src="http://code.jquery.com/jquery-migrate-1.0.0rc1.js"></script>
    <script src = "Product.js"></script>
    <script src = "supplier.js"></script>
    <script src = "staff.js"></script>
    <script src = "admin.js"></script>
    <script src = "Message.js"></script>
    <script>



        //jquery admin search bar
        $(document).ready(function(){
            $("#txtSearchUser").on("keyup", function(){
                let input = $(this).val().toLowerCase();
                $("#adminTable tr").filter(function(){
                    $(this).toggle($(this).text().toLowerCase().indexOf(input) > -1);
                });
            });
        });





        let user_Name = "";
        let userEmail = "";
        let userPassword = "";
        let userRole = "";

        let isLoggedIn = false;
        let accountName = "";
        let accountType = "";
        let isEditing = false;
        let hGreetings = document.getElementById("hGreetings");
        let txtProductName = document.getElementById("txtProductName");
        let txtProductPrice = document.getElementById("txtProductPrice");
        let txtProductQuantity = document.getElementById("txtProductQuantity");
        let container = document.getElementById("container");
        let btnAddProduct = document.getElementById("btnAddProduct");
        let table = document.getElementById("table");
        let popup = document.getElementById("popup");
        let notifs = document.getElementById("notifications");
        let messages = document.getElementById("message-log");
        let btnClose = document.getElementById("button-close");
        let btnClose2 = document.getElementById("button-close2");
        let btnClear = document.getElementById("button-clear");
        let table2 = document.getElementById("table2");
        let btnLogout = document.getElementById("btn-logout");
        btnClose.addEventListener("click", closeMessage);
        btnClose2.addEventListener("click", closeMessages);
        notifs.addEventListener("click", showMessageLog);
        btnClear.addEventListener("click", clearHistory);
        btnLogout.addEventListener("click", logout);
        let closeButton1 = document.getElementById("closeButton1");
        let closeButton2 = document.getElementById("closeButton2");
        let btnThanks = document.getElementById("btnThanks");
        let btnCocky = document.getElementById("btnCocky");
        let btnDelete = document.getElementById("btnDelete");
        let btnCancel = document.getElementById("btnCancel");

        btnThanks.addEventListener("click", closeMsg3);
        btnCocky.addEventListener("click", closeMsg3);

        closeButton1.addEventListener("click", closeMsg1);
        closeButton2.addEventListener("click", closeMsg2);


        function closeMsg1(){
            if(document.getElementById("credentials").style.display != "none"){
                loginForm.style.display = "flex";
                document.getElementById("credentials").style.display = "none";
            }
        }
        function closeMsg2(){
            if(document.getElementById("credentials2").style.display != "none"){
                loginForm.style.display = "flex";
                document.getElementById("credentials2").style.display = "none";
            }
        }
        function closeMsg3(){
            if(document.getElementById("credentials3").style.display != "none"){
                registerForm.style.display = "flex";
                document.getElementById("credentials3").style.display = "none"
            }
        }
        
        let profileButton = document.getElementById("profile");
        let profile = document.getElementById("profile-page");
        let profileCloseButton = document.getElementById("profile-close-button");
        let btnDeleteAccount = document.getElementById("btnDeleteAccount");
        let menu = document.getElementById("menu");

        btnDeleteAccount.addEventListener("click", deleteAccount);

        profileCloseButton.addEventListener("click", hideProfile);

        profileButton.addEventListener("click", showProfile);

        function showProfile(){
            menu.style.display = "none";
            container.classList.add("blur");
            profile.style.display = "flex";
            profile.style.zIndex = 1001;
        }

        function hideProfile(){
            menu.style.display = "flex";
            profile.style.display = "";
            container.removeAttribute("class", "blur");
            document.getElementById("deleteMsg").style.display = "none";
        }

        function deleteAccount(){
            let farewellMsg = document.getElementById("farewell");
            farewellMsg.style.display = "flex";
            let confirmation = confirm("Confirm Account Deletion?");
            if(confirmation == 1){
                let input = prompt("Enter your password to proceed.", "We will miss your presence.");
                if(String(input) == userPassword){
                    confirmDelete();
                }
                else{
                    farewellMsg.style.display = "none";
                    alert("Wrong Password.");
                }
            
            }
            else{
                farewellMsg.style.display = "none";
            }
                   
        }

        let adminTable = document.getElementById("adminTable");


        function logout(){
            let decision = confirm("Are you sure to log out?");
            if(decision == 1){
                unloadPage();
            }
        }

        function clearHistory(){
            table2.replaceChildren();
            fetch("./includes/clearHistory.php", {
                "method": "POST",
                "headers": {
                    "Content-Type": "application/json"
                },
                "body": JSON.stringify(user_Name)
            })
        }

        function closeMessage(){
            popup.style.display = "none";
            container.removeAttribute("class", "blur");
        }

        //for search bar
        let rows = table.children;
        let searchBar = document.getElementById("txtSearch");
        searchBar.addEventListener("keyup", search);

        function search(){
            let input = searchBar.value.toLowerCase();
            for(let index = 0; index < rows.length; index++){
                if(rows[index].textContent.toLowerCase().indexOf(input) > -1 && rows[index].style.color !== "blue"){
                    rows[index].style.display = "";
                }
                else{
                    rows[index].style.display = "none";
                }
            }
        }

        let loginForm = document.getElementById("loginForm");
        let registerForm = document.getElementById("registerForm");


        //for navigating log in and register forms
        let btnGoLogin = document.getElementById("btnGoLogin");
        let btnGoRegister = document.getElementById("btnGoRegister");

        btnGoLogin.addEventListener("click", function(event){
            event.preventDefault();
            loginForm.style.display = "flex";
            registerForm.style.display = "none";
            location.reload();
        });

        
        btnGoRegister.addEventListener("click", function(event){
            event.preventDefault();
            loginForm.style.display = "none";
            registerForm.style.display = "flex";
        });


        //for log in purposes
        let name = document.getElementById("txtName");
        let password = document.getElementById("txtPassword");
        let btnLogin = document.getElementById("btnLogin");
        
        btnLogin.addEventListener("click", testLogin);

        name.addEventListener("focus", function(){
            this.style.border = "";
        });

        function testLogin(event){
            let warningMsg = document.getElementById("credentials");

            event.preventDefault();

            if(name.value === ""){
            //    alert("Please enter your name.");
               loginForm.style.display = "none";
               name.style.border = "1px solid red";
               warningMsg.style.display = "flex";
            }
            else if(password.value === ""){
                // alert("Please enter your password.");
                loginForm.style.display = "none";
                password.style.border = "1px solid red";
                warningMsg.style.display = "flex";
            }
            else if(name.value !== "" && password.value !== ""){
                contains(name.value, password.value);
            }
        }

        function contains(nameVal, passwordVal){
            //CHECK IF ACCOUNT EXISTS
            let userName = nameVal;
            let password = passwordVal;
            let nameAndPass = [userName, password];
            console.log(nameAndPass);
            fetch("index.php", {
                "method": "POST",
                "headers": {
                    "Content-Type": "application/json"
                },
                "body": JSON.stringify(nameAndPass)
            })
            .then(function(respo){
                return respo.json();
            })
            .then(function(data){
                //show the main page
                
                let auth = data.auth;
                if(data.auth === "YES"){
                    user_Name = data.name;
                    userEmail = data.email;
                    userPassword = password;
                    userRole = data.role;
                    isLoggedIn = true;
                    loadPage();
                    showPage(user_Name);
                    name.value = "";
                    password.value = "";
                }
                else{
                   document.getElementById("credentials2").style.display = "flex";
                   loginForm.style.display = "none";
                }
            })
            

        }

        let bar = document.getElementById("bar");
        let length = 0;
        let index;
        let txtSignIn = document.getElementById("signIn");
        function loadPage(){
            //old param: personObj
            txtSignIn.textContent = "Signing in";
            document.getElementById("loading-window").style.display = "flex";
            index = setInterval(start,1000);
            container.setAttribute("class", "blur");
            showMessageTable();
        }

        function showMessageLog(){
            profileButton.style.display = "none";
            container.setAttribute("class", "blur");
            messages.style.display = "flex";
            //to make the message log the topmost element.
            messages.style.zIndex = 100;
        }

        function closeMessages(){
            profileButton.style.display = "flex";
            container.removeAttribute("class", 'blur"');
            messages.style.display = ""; 
        }

        let count = 1;
        function start(){
            
            if(count == 1){
                txtSignIn.innerText = "Signing in.";
            }
            else if(count == 2){
                txtSignIn.innerText = "Signing in..";
            }
            else if(count == 3){
                txtSignIn.innerText = "Signing in...";
                count = 0;
            }
            length = length + 50;
            bar.style.width = `${length}px`;
            console.log(length);
            if(length >= 300){
                stop()
                document.getElementById("loading-window").style.display = "";
                container.removeAttribute("class", "blur");
                notifs.style.display = "flex";
                document.getElementById("profile").style.display = "flex";
            }
            count++;
        }

        function stop(){
            clearInterval(index);
            count = 1;
            length = 0;
        }

        let length2 = 0;
        let index2;
        function unloadPage(personObj){
            document.getElementById("adminSearch").style.display = "none";
            document.getElementById("table3").style.display = "none";
            txtSignIn.textContent = "Signing out";
            document.getElementById("loading-window").style.display = "flex";
            index2 = setInterval(startLogout,1000);
            container.setAttribute("class", "blur");
            bar.style.width = 0;
        }
        let count2 = 1;
        function startLogout(){
            
            if(count2 == 1){
                txtSignIn.innerText = "Signing out.";
            }
            else if(count2 == 2){
                txtSignIn.innerText = "Signing out..";
            }
            else if(count2 == 3){
                txtSignIn.innerText = "Signing out...";
                count2 = 0;
            }
            length2 = length2 + 50;
            bar.style.width = `${length2}px`;
            console.log(length2);
            if(length2 >= 300){
                stopLogout()
                document.getElementById("loading-window").style.display = "";
                container.removeAttribute("class", "blur");
                container.style.display = "";
                notifs.style.display = "";
                document.getElementById("profile").style.display = "";
                loginForm.style.display = "";
                location.reload();
                menu.style.display = "none";
            }
            count2++;
        }

        function stopLogout(){
            clearInterval(index2);
            count2 = 1;
            length2 = 0;
        }



        btnAddProduct.addEventListener("click", addProduct);
        // ID Name Supplier Price Quantity  DateIssued  Options
        
        //for sohwing the main page.
        //pass in the user account to determine it's name, role, etc.
        function showPage(username){
            //check first if the user is really logged in.
            if(isLoggedIn){
                loginForm.style.display = "none";
                container.style.display = "flex";
                menu.style.display = "flex";
                let greetings = ["Welcome Back, ", "We meet again, ", "Glad to see you here, ", "Looks like you're back for more, ", "Look who's back. The Famous ", `Stay <span style = "color: yellow;">DETERMINED</span>, `, `You are filled with <span style = "color: yellow;">DETERMINATION</span>, `];
                let randomNum = Math.floor(Math.random() * 7); 
                hGreetings.innerHTML = `${greetings[randomNum]}${user_Name}`;
                document.getElementById("username").textContent = user_Name;
                accountName = user_Name;
                showTable();
                showMessageTable();
            }
        }

        function addProduct(){

            if(isNaN(txtProductPrice.value)){
                alert("Product Price must ONLY contain DIGITS.");
            }
            else if(isNaN(txtProductQuantity.value)){
                alert("Product Quantity must ONLY contain DIGITS.");
            }
            else if(txtProductName.value === "" ){
                alert("Please enter the product's name.");
            }
            else if(txtProductPrice.value === ""){
                alert("Please enter the product's price.");
            }
            else if(txtProductQuantity.value === ""){
                alert("Please enter product quantity.");
            }//finally enlist the product in the table.
            else{
                //PHP create products here
                let date = String(new Date().toDateString());

                let product = new Product(String(txtProductName.value), String(accountName), Number(txtProductPrice.value), Number(txtProductQuantity.value), date);
                fetch("./includes/addProduct.php", {
                    "method": "POST",
                    "headers": {
                        "Content-Type": "application/json"
                    },
                    "body": JSON.stringify(product)
                })
                .then(function(){
                let length = (table.children.length + 1);
                //create a new row along with it's data
                let row = document.createElement("tr");

                // ID Name Supplier Price Quantity  DateIssued  Options

                let productNumber = document.createElement("td");
                productNumber.setAttribute("class", "td-class");
                productNumber.innerText = (length);

                let nameData = document.createElement("td");
                nameData.setAttribute("class", "td-class");
                let nameSpan = document.createElement("span");
                nameSpan.innerText = txtProductName.value;
                nameSpan.setAttribute("id", `nameSpan${length}`);
                let inputName = document.createElement("input");
                inputName.type = "text";
                inputName.style.display = "none";
                inputName.setAttribute("id", `inputName${length}`);
                nameData.appendChild(nameSpan);
                nameData.appendChild(inputName);

                let supplierData = document.createElement("td");
                supplierData.setAttribute("class", "td-class");
                let supplierSpan = document.createElement("span");
                supplierSpan.innerText = accountName;
                supplierSpan.setAttribute("id", `supplierSpan${length}`);
                let inputSupplier = document.createElement("input");
                inputSupplier.type = "text";
                inputSupplier.style.display = "none";
                inputSupplier.setAttribute("id", `inputSupplier${length}`);
                supplierData.appendChild(supplierSpan);
                supplierData.appendChild(inputSupplier);

                let priceData = document.createElement("td");
                priceData.setAttribute("class", "td-class");
                let priceSpan = document.createElement("span");
                priceSpan.innerText = txtProductPrice.value;
                priceSpan.setAttribute("id", `priceSpan${length}`);
                let inputPrice = document.createElement("input");
                inputPrice.type = "number";
                inputPrice.style.display = "none";
                inputPrice.setAttribute("id", `inputPrice${length}`);
                priceData.appendChild(priceSpan);
                priceData.appendChild(inputPrice);

                let quantityData = document.createElement("td");
                quantityData.setAttribute("class", "td-class");
                let quantitySpan = document.createElement("span");
                quantitySpan.innerText = txtProductQuantity.value;
                if(txtProductQuantity.value <= 1){
                    quantitySpan.style.color = "red";
                }
                else{
                    quantitySpan.style.color = "white";
                }
                quantitySpan.setAttribute("id", `quantitySpan${length}`);
                let inputQuantity = document.createElement("input");
                inputQuantity.type = "number";
                inputQuantity.style.display = "none";
                inputQuantity.setAttribute("id", `inputQuantity${length}`);
                quantityData.appendChild(quantitySpan);
                quantityData.appendChild(inputQuantity);

                let dateData = document.createElement("td");
                dateData.setAttribute("class", "td-class");
                let dateSpan = document.createElement("span");
                dateSpan.innerText = String(date);
                dateSpan.setAttribute("id", `dateSpan${length}`);
                let inputDate = document.createElement("input");
                inputDate.type = "text";
                inputDate.style.display = "none";
                inputDate.setAttribute("id", `inputDate${length}`);
                dateData.appendChild(dateSpan);
                dateData.appendChild(inputDate);

                let options = document.createElement("td");
                options.setAttribute("class", "options");
                let btnSetQuantity;
                let btnSetDelete;

                let btnBuy;

                if(userRole === "SUPPLIER"){
                    if(product.supplier === accountName){
                        btnSetQuantity = document.createElement("button");
                        btnSetQuantity.innerText = "SET";
                        btnSetQuantity.setAttribute("class", "btns");

                        btnDelete = document.createElement("button");
                        btnDelete.innerText = "DELETE";
                        btnDelete.setAttribute("class", "btns");

                        options.appendChild(btnSetQuantity);
                        options.appendChild(btnDelete);
                        btnSetQuantity.addEventListener("click", function(){

                            if(inputQuantity.style.display == "none"){
                                inputQuantity.style.display = "inline";
                                inputQuantity.value = quantitySpan.innerText;

                                quantitySpan.style.display = "none";
                            }
                            else{
                                let decision = confirm("Save changes?");

                                if(decision){
                                    
                                    //also update the quantity of the product in the databse.
                                    let prod = [nameSpan.textContent, supplierSpan.textContent, priceSpan.textContent, quantitySpan.textContent, dateSpan.textContent, inputQuantity.value];
                                    fetch("./includes/editProduct.php", {
                                        "method": "POST",
                                        "headers": {
                                            "Content-Type": "application/json"
                                        },
                                        "body": JSON.stringify(prod)
                                    })
                                    .then(function(){
                                        quantitySpan.innerText = inputQuantity.value;
                                        quantitySpan.style.display = "inline";

                                        inputQuantity.style.display = "none";
                                    })

                                    console.log(prod);
                                    
                                    
                                }
                                else{
                                    quantitySpan.style.display = "inline";
                                    inputQuantity.style.display = "none";
                                }
                            }

                        });
                        btnDelete.addEventListener("click", function(){
                            deleteProduct(length, row);
                        });
                    }
                    else{
                        btnBuy = document.createElement("button");
                        btnBuy.innerText = "BUY";
                        btnBuy.addEventListener("click", function(){
                            buyItem(length);
                        });
                        options.appendChild(btnBuy);
                    }
                }
                if(userRole === "STAFF" || userRole === "ADMIN"){
                    btnEdit = document.createElement("button");
                    btnEdit.innerText = "EDIT";

                    btnDelete = document.createElement("button");
                    btnDelete.innerText = "DELETE";

                    options.appendChild(btnEdit);
                    options.appendChild(btnDelete);
                    btnEdit.addEventListener("click", function(){
                        editRecord(length);
                    });
                    btnDelete.addEventListener("click", function(){
                        deleteProduct(length, row);
                    });
                }
                if(userRole === "ADMIN"){
                   
                    document.getElementById("table3").style.display = "";
                    showAdminTable();
                     
                }
                row.appendChild(productNumber);
                row.appendChild(nameData);
                row.appendChild(supplierData);
                row.appendChild(priceData);
                row.appendChild(nameData);
                row.appendChild(quantityData);
                row.appendChild(dateData);
                row.appendChild(options);
                table.appendChild(row);

                txtProductName.value = "";
                txtProductPrice.value = "";
                txtProductQuantity.value = "";
                txtProductName.focus();
                })
                
            }

        }

        function showTable(){

            //first select all products from the products table in the database
            <?php

                require_once "./includes/dbh.inc.php";

                $query = "SELECT * FROM products;";

                $stmt = $pdo->prepare($query);

                $stmt->execute();

                $datas = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $products = [];

                foreach($datas as $data){
                    $product = new Product($data["product_name"], $data["supplier"], $data["price"], $data["quantity"], $data["date_issued"]);
                    array_push($products, $product);
                }

            ?>

            let products = [];
            products = <?php echo json_encode($products); ?>;
            table.replaceChildren();
            let counter = 0;
            let id = 0;
            let admin = true;
            // let length 
            for(let index = 0; index < products.length; index++){

                //create a new row along with it's data
                let row = document.createElement("tr");
                row.setAttribute("id", `tableRow${index}`);

                // ID Name Supplier Price Quantity  DateIssued  Options

                let productNumber = document.createElement("td");
                productNumber.setAttribute("class", "td-class");
                productNumber.innerText = ((index + 1));

                let nameData = document.createElement("td");
                nameData.setAttribute("class", "td-class");
                let nameSpan = document.createElement("span");
                nameSpan.innerText = products[index].name;
                nameSpan.setAttribute("id", `nameSpan${index}`);
                let inputName = document.createElement("input");
                inputName.type = "text";
                inputName.style.display = "none";
                inputName.setAttribute("id", `inputName${index}`);
                nameData.appendChild(nameSpan);
                nameData.appendChild(inputName);

                let supplierData = document.createElement("td");
                supplierData.setAttribute("class", "td-class");
                let supplierSpan = document.createElement("span");
                supplierSpan.innerText = products[index].supplier;
                supplierSpan.setAttribute("id", `supplierSpan${index}`);
                let inputSupplier = document.createElement("input");
                inputSupplier.type = "text";
                inputSupplier.style.display = "none";
                inputSupplier.setAttribute("id", `inputSupplier${index}`);
                supplierData.appendChild(supplierSpan);
                supplierData.appendChild(inputSupplier);

                let priceData = document.createElement("td");
                priceData.setAttribute("class", "td-class");
                let priceSpan = document.createElement("span");
                priceSpan.innerText = products[index].price;
                priceSpan.setAttribute("id", `priceSpan${index}`);
                let inputPrice = document.createElement("input");
                inputPrice.type = "number";
                inputPrice.style.display = "none";
                inputPrice.setAttribute("id", `inputPrice${index}`);
                priceData.appendChild(priceSpan);
                priceData.appendChild(inputPrice);

                let quantityData = document.createElement("td");
                quantityData.setAttribute("class", "td-class");
                let quantitySpan = document.createElement("span");
                quantitySpan.innerText = products[index].quantity;
                if(products[index].quantity <= 1){
                    quantitySpan.style.color = "red";
                }
                else{
                    quantitySpan.style.color = "white";
                }
                quantitySpan.setAttribute("id", `quantitySpan${index}`);
                let inputQuantity = document.createElement("input");
                inputQuantity.type = "number";
                inputQuantity.style.display = "none";
                inputQuantity.setAttribute("id", `inputQuantity${index}`);
                quantityData.appendChild(quantitySpan);
                quantityData.appendChild(inputQuantity);

                let dateData = document.createElement("td");
                dateData.setAttribute("class", "td-class");
                let dateSpan = document.createElement("span");
                dateSpan.innerText = products[index].dateAdded;
                dateSpan.setAttribute("id", `dateSpan${index}`);
                let inputDate = document.createElement("input");
                inputDate.type = "text";
                inputDate.style.display = "none";
                inputDate.setAttribute("id", `inputDate${index}`);
                dateData.appendChild(dateSpan);
                dateData.appendChild(inputDate);

                let options = document.createElement("td");
                options.setAttribute("class", "options");
                let btnSetQuantity;
                let btnSetDelete;

                let btnBuy;

                if(userRole === "SUPPLIER"){
                    if(products[index].supplier === accountName){
                        btnSetQuantity = document.createElement("button");
                        btnSetQuantity.innerText = "SET";
                        btnSetQuantity.setAttribute("class", "btns");

                        btnDelete = document.createElement("button");
                        btnDelete.innerText = "DELETE";
                        btnDelete.setAttribute("class", "btns");

                        options.appendChild(btnSetQuantity);
                        options.appendChild(btnDelete);
                        btnSetQuantity.addEventListener("click", function(){
                           
                            if(!isEditing){
                                inputQuantity.style.display = "inline";
                                inputQuantity.value = quantitySpan.innerText;

                                quantitySpan.style.display = "none";
                                isEditing = true;
                            }
                            else{
                                let decision = confirm("Save changes?");

                                if(decision){
                                    quantitySpan.style.display = "inline";

                                    inputQuantity.style.display = "none";

                                    //also update the quantity of the product in the databse.
                                    let prod = [nameSpan.textContent, supplierSpan.textContent, priceSpan.textContent, quantitySpan.textContent, dateSpan.textContent, inputQuantity.value];
                                    quantitySpan.innerText = inputQuantity.value;
                                    fetch("./includes/editProduct.php", {
                                        "method": "POST",
                                        "headers": {
                                            "Content-Type": "applciation/json"
                                        },
                                        "body": JSON.stringify(prod)
                                    })
                                    .then(function(){
                                        quantitySpan.textContent = inputQuantity.value;
                                    })
                                    console.log(prod);
                                    
                                    isEditing = false;
                                }
                                else{
                                    quantitySpan.style.display = "inline";
                                    inputQuantity.style.display = "none";
                                    isEditing = false;
                                }
                            }

                        });
                        btnDelete.addEventListener("click", function(){
                            deleteProduct(index, row);
                        });
                    }
                    else{
                        btnBuy = document.createElement("button");
                        btnBuy.innerText = "BUY";
                        btnBuy.setAttribute("class", "btns");
                        btnBuy.addEventListener("click", function(){
                            let name = document.getElementById(`nameSpan${index}`).textContent;
                            let supplier = document.getElementById(`supplierSpan${index}`).textContent;
                            let price = document.getElementById(`priceSpan${index}`).textContent;
                            let prodQuantity = document.getElementById(`quantitySpan${index}`).textContent;
                            let date = document.getElementById(`dateSpan${index}`).textContent;
                            
                            if(prodQuantity > 0){

                                let quantity = +prompt("Input number of product/s to buy: ", 1);
                                if(quantity > prodQuantity){
                                    alert(`There is only ${prodQuantity}x of this product left.`);
                                }
                                else if(quantity > 0){
                                    let decision = confirm(`Confirm purchase of ${name} (${quantity}x)`);
                                    if(decision == 1){
                                        let newQuantity = prodQuantity - quantity;
                                        let prod = [name, supplier, price, newQuantity, date, prodQuantity];
                                        let newProduct = JSON.stringify(prod);
                                        fetch("./includes/buyProduct.php", {
                                            "method": "POST",
                                            "headers": {
                                                "Content-Type": "POST"
                                            },
                                            "body": newProduct
                                        })
                                        prodQuantity = newQuantity;
                                        document.getElementById(`quantitySpan${index}`).textContent = newQuantity;
                                    
                                        let content = `${supplier}, x${quantity} of your item ${name} has been bought by ${user_Name}!`;
                                        let message = [supplier, content, user_Name];
                                        fetch("./includes/addMessage.php", {
                                            "method": "POST",
                                            "headers": {
                                                "Content-Type": "application/json"
                                            },
                                            "body": JSON.stringify(message)
                                        })
                                        .then(function(){
                                            
                                        })

                                        alert("Purchase Complete!");
                                      
                                    }
                                }
                                
                                else{
                                    alert("Please buy atleast one product.")
                                }
                            }
                            else{
                                popup.style.display = "flex";
                                container.classList.add("blur");
                            }
                        });
                        options.appendChild(btnBuy);
                    }
                   
                }
                if(userRole === "STAFF" || userRole === "ADMIN"){
                    btnEdit = document.createElement("button");
                    btnEdit.innerText = "EDIT";
                    btnEdit.setAttribute("class", "btns");

                    btnDelete = document.createElement("button");
                    btnDelete.innerText = "DELETE";
                    btnDelete.setAttribute("class", "btns");

                    options.appendChild(btnEdit);
                    options.appendChild(btnDelete);
                    btnEdit.addEventListener("click", function(){
                        editRecord(index);
                    });
                    btnDelete.addEventListener("click", function(){
                        deleteProduct(index, row);
                    });
                }
                if(userRole === "ADMIN"){
                    if(admin){
                        document.getElementById("table3").style.display = "";
                        showAdminTable();
                        admin = false;
                    }
                }
                row.appendChild(productNumber);
                row.appendChild(nameData);
                row.appendChild(supplierData);
                row.appendChild(priceData);
                row.appendChild(nameData);
                row.appendChild(quantityData);
                row.appendChild(dateData);
                row.appendChild(options);
                table.appendChild(row);

                txtProductName.value = "";
                txtProductPrice.value = "";
                txtProductQuantity.value = "";
                txtProductName.focus();
            }
                counter++;
            }

        

        function showAdminTable(){
            <?php

                require_once "./includes/dbh.inc.php";

                $query = "SELECT * FROM users;";

                $stmt = $pdo->prepare($query);

                $stmt->execute();

                $datas = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $users = [];

                foreach($datas as $data){
                    $user = new User($data["Username"], $data["Email_Address"], $data["Password"], $data["Account_Type"]);
                    array_push($users, $user);
                }


            ?>
            document.getElementById("adminSearch").style.display = "inline";
            adminTable.replaceChildren();   
            let number = 1;
            let users = [];
            users = <?php echo json_encode($users); ?>;

            for(let index = 0; index < users.length; index++){
                //create row
                let row = document.createElement("tr");

                //for user key/uid+
                let keyData = document.createElement("td");
                let keySpan = document.createElement("span");
                keySpan.setAttribute("id", `keySpan${index}`);
                keySpan.textContent = index + 1;
                let keyInput = document.createElement("input");
                keyInput.setAttribute("id", `keyInput${index}`);
                keyInput.type = "text";
                keyInput.style.display = "none";
                keyData.appendChild(keySpan);
                keyData.appendChild(keyInput);

                let nameData = document.createElement("td");
                let nameSpan = document.createElement("span");
                nameSpan.setAttribute("id", `userNameSpan${index}`);
                nameSpan.textContent = users[index].name;
                let nameInput = document.createElement("input");
                nameInput.setAttribute("id", `userNameInput${index}`);
                nameInput.type = "text";
                nameInput.style.display = "none";
                nameData.appendChild(nameSpan);
                nameData.appendChild(nameInput);


                let emailData = document.createElement("td");
                let emailSpan = document.createElement("span");
                emailSpan.setAttribute("id", `emailSpan${index}`);
                emailSpan.textContent = users[index].email;
                let emailInput = document.createElement("input");
                emailInput.setAttribute("id", `emailInput${index}`);
                emailInput.type = "text";
                emailInput.style.display = "none";
                emailData.appendChild(emailSpan);
                emailData.appendChild(emailInput);

                let roleData = document.createElement("td");
                let roleSpan = document.createElement("span");
                roleSpan.setAttribute("id", `roleSpan${index}`);
                roleSpan.textContent = users[index].role;
                let roleInput = document.createElement("select");
                roleInput.setAttribute("id", `roleInput${index}`);
                let option1 = document.createElement("option");
                option1.value = "ADMIN";
                option1.textContent = "ADMIN";
                let option2 = document.createElement("option");
                option2.value = "STAFF";
                option2.textContent = "STAFF";
                let option3 = document.createElement("option");
                option3.value = "SUPPLIER";
                option3.textContent = "SUPPLIER";
                roleInput.style.display = "none";
                roleInput.appendChild(option1);
                roleInput.appendChild(option2);
                roleInput.appendChild(option3);
                roleData.appendChild(roleSpan);
                roleData.appendChild(roleInput);

                let optionData = document.createElement("td");
                optionData.setAttribute("class", "options");
                let btnUpdateUser = document.createElement("button");
                btnUpdateUser.textContent = "EDIT";
                btnUpdateUser.setAttribute("class", "btns");

                let btnDeleteUser = document.createElement("button");
                btnDeleteUser.textContent = "DELETE";
                btnDeleteUser.setAttribute("class", "btns");

                optionData.appendChild(btnUpdateUser);
                optionData.appendChild(btnDeleteUser);

                row.appendChild(keyData);
                row.appendChild(nameData);
                row.appendChild(emailData);
                row.appendChild(roleData);
                row.appendChild(optionData);
                adminTable.appendChild(row);

                btnUpdateUser.addEventListener("click", function(){
                    updateUser(index);
                });

                btnDeleteUser.addEventListener("click", function(){

                    let decision = confirm("Delete this user? Note that their items will also be deleted.");

                    if(decision == 1){
                        alert("User deleted.");

                        let user = [nameSpan.textContent, emailSpan.textContent, roleSpan.textContent];
                        fetch("./includes/deleteUser.php", {
                            "method": "POST",
                            "headers": {
                                "Content-Type": "application/json"
                            },
                            "body": JSON.stringify(user)
                        })
                        console.log(user);

                        //then finally, delete the user.
                        adminTable.removeChild(row);
                        for(let index = 0; index < table.children.length; index++){
                            let supplier = document.getElementById(`supplierSpan${index}`);
                            if(supplier.textContent == nameSpan.textContent){
                                let row = document.getElementById(`tableRow${index}`);
                                row.style.color = "blue";
                                row.style.display = "none";
                            }
                        }
                    }
                    else{
                        alert("Action Canceled.");
                    }
                });
            }
        }
            
            
        

        function updateUser(key){

            let userNameSpan = document.getElementById(`userNameSpan${key}`);
            let nameInput = document.getElementById(`userNameInput${key}`);

            let emailSpan = document.getElementById(`emailSpan${key}`);
            let emailInput = document.getElementById(`emailInput${key}`);

            let roleSpan = document.getElementById(`roleSpan${key}`);
            let roleInput = document.getElementById(`roleInput${key}`);

            if(userNameSpan.style.display !== "none"){

                nameInput.style.display = "inline";
                nameInput.value = userNameSpan.textContent;
                userNameSpan.style.display = "none";

                emailInput.style.display = "inline";
                emailInput.value = emailSpan.textContent;
                emailSpan.style.display = "none";

                roleInput.style.display = "inline";
                roleInput.value = roleSpan.textContent;
                roleSpan.style.display = "none";
            }
            else{
                let decision = confirm("Save Changes?");
                if(decision == 1){
                     //update account in database
                    let userDetails = [userNameSpan.textContent, emailSpan.textContent, roleSpan.textContent, nameInput.value, emailInput.value, roleInput.value];
                    fetch("./includes/editUser.php", {
                        "method": "POST",
                        "headers": {
                            "Content-Type": "application/json"
                        },
                        "body": JSON.stringify(userDetails)
                    })
                    alert("Changes saved.");

                    nameInput.style.display = "none";
                    userNameSpan.textContent = nameInput.value;
                    userNameSpan.style.display = "";

                    emailInput.style.display = "none";
                    emailSpan.textContent = emailInput.value;
                    emailSpan.style.display = "";

                    roleInput.style.display = "none";
                    roleSpan.textContent = roleInput.value;
                    roleSpan.style.display = "";

                        

                }
                else{
                    alert("Update canceled.");

                    nameInput.style.display = "none";
                    userNameSpan.style.display = "";

                    emailInput.style.display = "none";
                    emailSpan.style.display = "";

                    roleInput.style.display = "none";
                    roleSpan.style.display = "";
                }
             }
        }


       
        

        function showMessageTable(){
            table2.replaceChildren();

            <?php  
            
                require_once "./includes/dbh.inc.php";

                //take the messages from the notifications table first
                $query = "SELECT * FROM notifications;";

                $stmt = $pdo->prepare($query);
                $stmt->execute();

                $datas = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $messages = [];

                foreach($datas as $data){
                    $msg = new Message($data["Receiver"], $data["Message"], $data["Sender"]);
                    array_push($messages, $msg);
                }            
            ?>

            let notifications = [];
            notifications = <?php echo json_encode($messages); ?>;
            for(let index = 0; index < notifications.length; index++){
                if(notifications[index].receiver == user_Name){
                    let row = document.createElement("tr");

                    let messageData = document.createElement("td");
                    messageData.innerText = notifications[index].content;

                    let date = new Date().toDateString();
                    let dateData = document.createElement("td");
                    dateData.innerText = date;

                    row.appendChild(messageData);
                    row.appendChild(dateData);

                    table2.appendChild(row);
                }
               
            }
        }

        function editRecord(index){

            let supplierSpan = document.getElementById(`supplierSpan${index}`);
            let inputSupplier = document.getElementById(`inputSupplier${index}`);

            let priceSpan = document.getElementById(`priceSpan${index}`);
            let inputPrice = document.getElementById(`inputPrice${index}`);

            let nameSpan = document.getElementById(`nameSpan${index}`);
            let inputName = document.getElementById(`inputName${index}`);

            let quantitySpan = document.getElementById(`quantitySpan${index}`);
            let inputQuantity = document.getElementById(`inputQuantity${index}`);

            let dateSpan = document.getElementById(`dateSpan${index}`);
            let inputDate = document.getElementById(`inputDate${index}`);

            if(supplierSpan.style.display !== "none"){

                inputSupplier.style.display = "inline";
                inputSupplier.value = supplierSpan.textContent;
                supplierSpan.style.display = "none";

                inputPrice.style.display = "inline";
                inputPrice.value = priceSpan.textContent;
                priceSpan.style.display = "none";

                inputName.style.display = "inline";
                inputName.value = nameSpan.textContent;
                nameSpan.style.display = "none";

                inputQuantity.style.display = "inline";
                inputQuantity.value = quantitySpan.textContent;
                quantitySpan.style.display = "none";

                inputDate.style.display = "inline";
                inputDate.value = dateSpan.textContent;
                dateSpan.style.display = "none";
            }
            else{
                
                let decision = confirm("Save Changes?");

                if(decision == 1){
                    let newProduct = [nameSpan.textContent, supplierSpan.textContent, priceSpan.textContent, quantitySpan.textContent, dateSpan.textContent, inputName.value, inputSupplier.value, inputPrice.value, inputQuantity.value, inputDate.value];
                    fetch("./includes/editProduct.php", {
                        "method": "POST",
                        "headers": {
                            "Content-Type": "application/json"
                        },
                        "body": JSON.stringify(newProduct)
                    })
                    console.log(newProduct);
                    alert("Changes Saved.");
                    inputSupplier.style.display = "none";
                    supplierSpan.textContent = inputSupplier.value;
                    supplierSpan.style.display = "";

                    inputPrice.style.display = "none";
                    priceSpan.textContent = inputPrice.value;
                    priceSpan.style.display = "";

                    inputName.style.display = "none";
                    nameSpan.textContent = inputName.value;
                    nameSpan.style.display = "";

                    inputQuantity.style.display = "none";
                    quantitySpan.textContent = inputQuantity.value;
                    quantitySpan.style.display = "";

                    inputDate.style.display = "none";
                    dateSpan.textContent = inputDate.value;
                    dateSpan.style.display = "";
                   
                }
                else{

                    inputSupplier.style.display = "none";
                    supplierSpan.style.display = "";

                    inputPrice.style.display = "none";
                    priceSpan.style.display = "";

                    inputName.style.display = "none";
                    nameSpan.style.display = "";

                    inputQuantity.style.display = "none";
                    quantitySpan.style.display = "";

                    inputDate.style.display = "none";
                    dateSpan.style.display = "";

                    alert("Update Canceled.");
                }

            }

        }

        function deleteProduct(index, row){
            let decision = confirm("Are you sure you want to delete this product?");

            if(decision){
               
                let supplierSpan = document.getElementById(`supplierSpan${index}`);
                let priceSpan = document.getElementById(`priceSpan${index}`);
                let nameSpan = document.getElementById(`nameSpan${index}`);
                let quantitySpan = document.getElementById(`quantitySpan${index}`);
                let dateSpan = document.getElementById(`dateSpan${index}`);

                let deleteProduct = [nameSpan.textContent, supplierSpan.textContent, priceSpan.textContent, quantitySpan.textContent, dateSpan.textContent];
                fetch("./includes/deleteProduct.php", {
                    "method": "POST",
                    "headers": {
                        "Content-Type": "application/json"
                    },
                    "body": JSON.stringify(deleteProduct)
                })
                .then(function(){
                    row.style.display = "none";
                    row.style.color = "blue";
                })
               
            }
        }


        //for register purposes
        let user = document.getElementById("txtUser");
        let email = document.getElementById("txtEmail");
        let pass = document.getElementById("txtPass");
        let role = document.getElementById("selectRole");
        let btnRegister = document.getElementById("btnRegister");

        email.addEventListener("focus", function(){
            email.style.border = "";
        });

        pass.addEventListener("focus", function(){
            pass.style.border = "";
        });

        btnRegister.addEventListener("click", validate);


        function validate(event){
            let warningMsg = document.getElementById("credentials3");

            event.preventDefault();
            const regEx = /^\w+@[a-zA-Z_]+?.[a-zA-Z]{2,3}$/;
            let emailResult = false;
            let passResult = false;

            if(user.value === ""){
                warningMsg.style.display = "flex";
                registerForm.style.display = "none";
                user.style.border = "1px solid red";
            }
            else if(email.value === ""){
                warningMsg.style.display = "flex";
                registerForm.style.display = "none";
                email.style.border = "1px solid red";
            }
            else if(pass.value === ""){
                warningMsg.style.display = "flex";
                registerForm.style.display = "none";
                pass.style.border = "1px solid red";
            }

            if(user.value !== "" && email.value !== "" && pass.value !== ""){
                emailResult = regEx.test(email.value);
                if(pass.value.length >= 8){
                    passResult = true;
                }

                if(!emailResult){
                    warningMsg.style.display = "flex";
                    registerForm.style.display = "none";
                    email.style.border = "1px solid red";
                }
                else if(!passResult){
                    warningMsg.style.display = "flex";
                    registerForm.style.display = "none";
                    pass.style.border = "1px solid red";
                }
                else if(emailResult && passResult){
                    register();
                }
            }
        }

        function register(){
            if(registerForm.style.display === "flex"){
                //REGISTER USER HERE.
                let account = new Supplier(user.value, email.value, pass.value, "SUPPLIER");
                if(role.value === "ADMIN"){
                    account = new Admin(user.value, email.value, pass.value, "ADMIN");
                }
                else if(role.value === "STAFF"){
                    account = new Staff(user.value, email.value, pass.value, "STAFF");
                }
                else if(role.value === "SUPPLIER"){
                    account = new Supplier(user.value, email.value, pass.value, "SUPPLIER");
                }

                fetch("./includes/addUser.php", {
                    "method": "POST",
                    "headers": {
                        "Content-Type": "application/json"
                    },
                    "body": JSON.stringify(account)
                })
                .then(function(){
                    alert("Account Registered.");
                    console.log(account);
                    user.value = "";
                    email.value = "";
                    pass.value = "";
                })

            }
        }

        btnDelete.addEventListener("click", confirmDelete);
        btnCancel.addEventListener("click", cancel);

        function confirmDelete(){
            document.getElementById("profile-page").style.display = "none";
            document.getElementById("farewell").style.display = "none";
            let finalMsg = document.getElementById("deleteMsg");
            finalMsg.style.display = "flex";
            finalMsg.style.zIndex = 2000;
            let msg = document.getElementById("finalMessage");
            msg.textContent = `*Nice to meet you, ${user_Name}. Good bye.`;
            msg.style.color = "white";
            msg.style.fontFamily = "Determination";
            msg.style.fontSize = "1em";
        }

        let btnFlee = document.getElementById("btnBye");
        btnFlee.addEventListener("click", logoutAndDelete);

        function logoutAndDelete(){
            document.getElementById("profile-page").style.display = "none";
            document.getElementById("deleteMsg").style.display = "none";
            alert("Thank you for your support. Stay DETERMINED, " + user_Name + "!");
            hideProfile();
            unloadPage();

            let accountDetails = [user_Name, userEmail, userRole];
            fetch("./includes/deleteUser.php", {
                "method": "POST",
                "headers": {
                    "Content-Type": "Application/json"
                },
                "body": JSON.stringify(accountDetails)
            })
            
        }



        function cancel(){
            document.getElementById("farewell").style.display = "none";
            document.getElementById("deleteMsg").style.display = "none";
        }

    </script>
</body>
</html>