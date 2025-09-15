<?php
include 'condb.php';
session_start();

$sid = $_SESSION['sid'];
$password = $_SESSION['password'];
$conn->select_db("registration_system");
// Prepare and bind
$stmt = $conn->prepare("SELECT * FROM student WHERE sid = ? AND password = ?");
$stmt->bind_param("ss", $sid, $password);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows === 1) {
    // User authenticated successfully
    $user = $result->fetch_assoc();
    $_SESSION['sid'] = $user['sid'];
    $_SESSION['name'] = $user['name'];

    if ($user['sid'] === 'admin') {
        // Redirect to admin page
        header("Location: page-admin.php");
        exit();
    }
    else {
        // Redirect to user page
        header("Location: page-user.php");
        exit();
    }
}

// Check teacher credentials if student authentication fails
// Prepare and bind
$stmt = $conn->prepare("SELECT * FROM teacher WHERE name = ? AND password = ?");
$stmt->bind_param("ss", $sid, $password);
$stmt->execute();
$result_t = $stmt->get_result();

if ($result_t->num_rows === 1) {
    $user_t = $result_t->fetch_assoc();

    $_SESSION['tid'] = $user_t['tid'];
    $_SESSION['name'] = $user_t['name'];

    if ($user_t['name'] === 'admin') {
        header("Location: page-admin.php");
    } else {
        header("Location: page-teacher.php");
    }
    exit();
}
    

// Authentication failed, redirect back to login with error
header("Location: loginR.php?error=Invalid credentials");
exit();


?>
