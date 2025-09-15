<?php
session_start();
// if (!isset($_SESSION['user_id'])) {
//     header("Location: login.php");
// }
$id = $_SESSION['userid'];
if($id == ''){
    header("Location: login.php");
}else{
    echo $id;
}