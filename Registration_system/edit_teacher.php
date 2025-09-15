<?php
include 'condb.php';
$dbname = "registration_system";
if($conn -> select_db($dbname)){
}
else{
    echo "Error selecting database:".$conn ->error;
}


$password = $_POST['password'];
$name = $_POST['name'];
$faculty = $_POST['faculty'];
$major = $_POST['major'];
$email = $_POST['email'];
$tel = $_POST['tel'];

$before = $_POST['before'];

// อัพเดทข้อมูลครู
$sql = "UPDATE teacher SET 
    name='$name', 
    password='$password', 
    faculty='$faculty',
    major='$major',
    email='$email',
    tel='$tel'
    WHERE tid='$before'";


if($conn->query($sql)===TRUE){
     include "show_t_all_a.php";
}
else{
    echo "Error updating record: ".$conn->error;
}



?>