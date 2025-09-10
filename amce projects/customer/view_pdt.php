<html>
    <head>
        <style>
        .container{
            display:flex;
            gap: 30px;
            margin: 60px;
        }
        .pdt-card{
            border:3px solid green;
            padding:10px;
            background-color:lightseagreen;

        }
        .name{
            font-size:28px;
            color:white;
            font-weight:bold;

        }
        .price{
            font-size: 24px;
            font-family: cursive;
            color:chartreuse;

        }
        .price::after{
            content:" Rs";
            font-size:16px;
        }
        .detail{
            margin-top:10px;
            background-color: bisque;
            border-radius:12px;
            width:fit-content;
            padding:5px;
        }
        .action{
        display:flex;
        margin-top:10px;
        justify-content:space-around;
        }
        .img-container{
            width:180;
            height: 200px;
        }
        img{
            width:100%;
             height: 100%;
             border: radius 16px;
        }


            </style>
</head>

    </html>


<?php

include "authguard.php";
include "menu.html";

include_once "../shared/connection.php";

$sql_result=mysqli_query($conn,"select * from product");

// $dbrows=mysqli_fetch_all($sql_result,1);
// print_r($dbrows);
// echo "<hr>";
// for($i=0;$i<count($dbrows);$i++){
//     print_r($dbrows[$i]);
//     echo "<hr>";
// }

echo "<div class='container'>";
while($dbrow=mysqli_fetch_assoc($sql_result)){
    // print_r($row);
    // echo "<hr>";
    echo "<div class='pdt-card'>
    <div class='name'>#$dbrow[pid]$dbrow[name]</div>
    <div class='price'>$dbrow[price]</div>
    <div class='img-container'>
    <img src='$dbrow[impath]'>
    </div>

    <div class='detail'>$dbrow[detail]</div>
    <div class='action'>
   <a href='addcart.php?pid$dbrow[pid]'>

    <button>Add to cart</button>
    </a>
    </div>
    </div>";
}
echo "</div>";

?>