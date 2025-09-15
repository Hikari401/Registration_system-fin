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
$year = $_POST['year'];
$age = $_POST['age'];
$address = $_POST['address'];
$email = $_POST['email'];
$tel = $_POST['tel'];
$tid = $_POST['tid'];
$before = $_POST['before'];

// อัพเดทข้อมูลนักเรียน
$sql = "UPDATE student SET 
    name='$name', 
    password='$password', 
    faculty='$faculty',
    major='$major',
    year='$year',
    age='$age',
    address='$address',
    email='$email',
    tel='$tel',
    tid='$tid'
    WHERE sid='$before'";


if($conn->query($sql)===TRUE){
     include "show_s_all_a.php";
}
else{
    echo "Error updating record: ".$conn->error;
}



?>