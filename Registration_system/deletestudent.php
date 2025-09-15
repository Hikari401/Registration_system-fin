<?php
  include 'condb.php';
   $dbname = "registration_system";
  if ($conn->select_db($dbname)) {
    echo "Database ".$dbname." selected successfully! <br>";
} 
else {
    echo "Error selecting database: " . $conn->error;
}

$sid=$_REQUEST['sid'];

$sql="DELETE FROM student WHERE sid='$sid'";
if($conn->query($sql)===TRUE){
  include "show_s_all_a.php";
}
?>