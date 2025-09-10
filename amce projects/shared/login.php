<?php

SESSION_start();
$_SESSION['login_status']=false;

// $conn=new mysqli("localhost","root","","acme_project",3307);

include_once "connection.php";

$query="select * from user where username='$_POST[username]' and password='$_POST[password]'";


//echo $query."<br>";

$sql_result=mysqli_query($conn,$query);

//print_r($sql_result);

if(mysqli_num_rows($sql_result)>0){
    echo"<h1>LOGIN SUCCESS</h1>";

   $dbrow=mysqli_fetch_assoc($sql_result);
    print_r($dbrow);

    $_SESSION['login_status']=true;
    $_SESSION['usertype']=$dbrow['usertype'];
    $_SESSION['userid']=$dbrow['userid'];
    $_SESSION['username']=$dbrow['username'];

    if($dbrow['usertype']=='Vendor'){
         header('location:../vendor/home.php');
    }
    elseif($dbrow['usertype']=='Customer'){
        header('location:../customer/view_pdt.php');
    }
}
else{
    echo"<h1>LOGIN FAILED</h1>";
}

?>