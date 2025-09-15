<?php
  include 'condb.php';
   $dbname = "registration_system";
  if ($conn->select_db($dbname)) {
    echo "Database ".$dbname." selected successfully! <br>";
} 
else {
    echo "Error selecting database: " . $conn->error;
}

$subid=$_REQUEST['subid'];

$sql="DELETE FROM registration WHERE subid='$subid'";
if($conn->query($sql)===TRUE){
  include "list_Registration_a.php";
}
?>