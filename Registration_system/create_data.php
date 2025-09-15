<?php

include "condb.php";

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS registration_system";
if ($conn->query($sql) === TRUE) {
  echo "Database created successfully";
} else {
  echo "Error creating database: " . $conn->error;
}

//select database
if($conn -> select_db($dbname)){
        echo "Darabase".$dbname."selected successfully!<br>";
    }
    else{
        echo "Error selecting database:".$conn ->error;
    }

// Create table teacher

$sql_t = "CREATE TABLE IF NOT EXISTS teacher (
    tid INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30),
    password VARCHAR(30),
    faculty VARCHAR(30),
    major VARCHAR(50),
    email VARCHAR(50),
    tel VARCHAR(10))";

if ($conn->query($sql_t) === TRUE) {
  echo "Table teacher created successfully<br>";
}
else {
  echo "Error creating table: " . $conn->error;
}

// Create table student

$sql_s = "CREATE TABLE IF NOT EXISTS student (
    sid VARCHAR(10)  PRIMARY KEY,
    name VARCHAR(30) ,
    password VARCHAR(30),
    faculty VARCHAR(30),
    major VARCHAR(50),
    year INT(2),
    age INT(2),
    address VARCHAR(50),
    email VARCHAR(50),
    tel VARCHAR(10),
    tid INT(10) UNSIGNED,
    FOREIGN KEY (tid) REFERENCES teacher(tid) ON DELETE CASCADE)";
    

if ($conn->query($sql_s) === TRUE) {
  echo "Table student created successfully<br>";
}
else {
  echo "Error creating table: " . $conn->error;
}

// Create table subject

$sql_sub = "CREATE TABLE IF NOT EXISTS subject (
    subid INT(10) PRIMARY KEY NOT NULL,
    subname VARCHAR(50),
    sec INT(2),
    credits INT(1),
    tid INT(10) UNSIGNED,
    FOREIGN KEY (tid) REFERENCES teacher(tid) ON DELETE CASCADE
    )";

if ($conn->query($sql_sub) === TRUE) {
  echo "Table subject created successfully<br>";
}
else {
  echo "Error creating table: " . $conn->error;
}

// Create table registration

$sql_reg = "CREATE TABLE IF NOT EXISTS registration (
    rid INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sid VARCHAR(10),
    subid INT(10) NOT NULL ,
    semester ENUM('1','2'),
    year INT(4),
    FOREIGN KEY (sid) REFERENCES student(sid) ON DELETE CASCADE,
    FOREIGN KEY (subid) REFERENCES subject(subid) ON DELETE CASCADE
    )";

    if ($conn->query($sql_reg) === TRUE) {
  echo "Table registration created successfully<br>";
}
else {
  echo "Error creating table: " . $conn->error;
}



//add teacher
$sql_insert_t = "INSERT INTO teacher (name, password, faculty, major,email ,tel) VALUES
('Smith', '1234', 'Science', 'Computer Science','Smith@gmail.com', '0912345678'),
('Johnson', '1234', 'Science', 'Biology', 'johnson@gmail.com', '0998765432'),
('Williams', '1234', 'Engineering', 'Mechanical Engineering', 'williams@gmail.com', '0923456789'),
('Brown', '1234', 'Business', 'Marketing', 'brown@gmail.com', '0976543210'),
('Taylor', '1234', 'Arts', 'History', 'taylor@gmail.com', '0965432109')";
if ($conn->query($sql_insert_t) === TRUE) {
  echo "New records created successfully<br>";
} else {
  echo "Error: " . $sql_insert_t . "<br>" . $conn->error;
}

//add subject
$sql_insert_sub = "INSERT INTO subject (subid,subname, sec, credits, tid) VALUES
(1,'Introduction to Programming', 1, 3, 1),
(2,'Data Structures', 1, 3, 1),
(3,'Database Systems', 2, 3, 1),
(4,'Operating Systems', 2, 3, 1),
(5,'Computer Networks', 1, 3, 1),
(6,'Calculus I', 1, 3, 2),
(7,'Calculus II', 2, 3, 2),
(8,'Linear Algebra', 1, 3, 2),
(9,'Biology I', 1, 3, 2),
(10,'Biology II', 2, 3, 2),
(11,'Physics I', 1, 3, 3),
(12,'Physics II', 2, 3, 3),
(13,'Mechanics', 1, 3, 3),
(14,'Thermodynamics', 2, 3, 3),
(15,'Marketing Principles', 1, 3, 4),
(16,'Consumer Behavior', 2, 3, 4),
(17,'Financial Accounting', 1, 3, 4),
(18,'Managerial Accounting', 2, 3, 4),
(19,'World History', 1, 3, 5),
(20,'Modern History', 2, 3, 5),
(21,'Art History', 1, 3, 5)";
if ($conn->query($sql_insert_sub) === TRUE) {
  echo "New records created successfully<br>";
} else {
  echo "Error: " . $sql_insert_sub . "<br>" . $conn->error;
}

// add admin user
$sql_insert_admin = "INSERT INTO teacher (name, password, faculty, major, tel) VALUES
('admin', '1234', 'admin', 'admin', '0000000000')";
if ($conn->query($sql_insert_admin) === TRUE) {
  echo "Admin user created successfully<br>";
} else {
  echo "Error: " . $sql_insert_admin . "<br>" . $conn->error;
}

//add student
$sql_insert = "INSERT INTO student (sid, name, password, faculty, major, year, age, address, email, tel, tid) VALUES
('60010001', 'Alice', '1234', 'Science', 'Computer Science', 1, 19, '123 Main St','Alice@gmail.com', '0912345678', 1),
('60010002', 'Bob', '1234', 'Science', 'Biology', 2, 20, '456 Elm St', 'Bob@gmail.com', '0998765432', 2),
('60010003', 'Charlie', '1234', 'Engineering', 'Mechanical Engineering', 3, 21, '789 Oak Ave', 'Charlie@gmail.com', '0923456789', 3),
('60010004', 'David', '1234', 'Business', 'Marketing', 4, 22, '321 Maple St', 'David@gmail.com', '0976543210', 4),
('60010005', 'Eve', '1234', 'Arts', 'History', 1, 18, '987 Pine St', 'Eve@gmail.com', '0965432109', 5)";

if ($conn->query($sql_insert) === TRUE) {
  echo "New records created successfully<br>";
} else {
  echo "Error: " . $sql_insert . "<br>" . $conn->error;
}


header("location: loginR.php");


?>