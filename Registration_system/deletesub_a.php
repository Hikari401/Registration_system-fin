<?php
  include 'condb.php';
   $dbname = "registration_system";
  if ($conn->select_db($dbname)) {
    
} 
else {
    echo "Error selecting database: " . $conn->error;
}

$subid=$_REQUEST['subid'];

$sql="DELETE FROM subject WHERE subid='$subid'";
if($conn->query($sql)===TRUE){
  include "show_sub_a.php";
}
?>