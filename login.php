<?php
session_start();
include("config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $r     = $_POST['role']     ?? '';
    $email = $_POST['email']    ?? '';
    $p     = $_POST['password'] ?? '';

    if ($r == "admin") {
        $stmt = $conn->prepare("SELECT * FROM admin WHERE email=? AND password=?");
        $stmt->bind_param("ss", $email, $p);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role']    = 'admin';
            $_SESSION['name']    = $row['name'] ?? 'Admin';
            header("Location: admin/dashboard.php");
            exit;
        } else {
            $error = "Invalid admin login.";
        }
    }

    if ($r == "worker") {
        $stmt = $conn->prepare("SELECT * FROM workers WHERE email=? AND password=?");
        $stmt->bind_param("ss", $email, $p);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role']    = 'worker';
            $_SESSION['name']    = $row['name'] ?? 'Worker';
            header("Location: worker/dashboard.php");
            exit;
        } else {
            $error = "Invalid worker login.";
        }
    }

    if ($r == "client") {
        $stmt = $conn->prepare("SELECT * FROM clients WHERE email=? AND password=?");
        $stmt->bind_param("ss", $email, $p);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role']    = 'client';
            $_SESSION['name']    = $row['name'] ?? 'Client';
            header("Location: client/dashboard.php");
            exit;
        } else {
            $error = "Invalid client login.";
        }
    }
}
?>