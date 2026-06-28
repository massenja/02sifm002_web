<?php

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects Web</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="assets/toastr.min.css">
    <link rel="stylesheet" href="assets/DataTables-1.13.3/css/jquery.dataTables.min.css">
    <script src="assets/jquery-3.6.1.js"></script>
    <script src="assets/bootstrap.min.js"></script>
    <script src="assets/toastr.min.js"></script>
    <script src="assets/DataTables-1.13.3/js/jquery.dataTables.min.js"></script>
</head>

<style>
    html,body{
        height: 100%;
        margin: 0;
        padding: o;
        display: flex;
        flex-direction: column;
    }
    .navbar{
        z-index: 1000;
    }
    .sidebar{
        position: fixed;
        top: 56px;
        left: 0;
        width: 200px;
        height: calc(100% - 56px);
        background-color: #03182c;
        padding-top: 20px;
        box-shadow: 2px o Spx rgba(0, 0, 0, 0.1);
    }
    .sidebar a {
            display: block;
            color: #fff;
            padding: 10px 15px;
            text-decoration: none;
        }

    .sidebar a:hover {
            background-color: #495057;
        }

    .main-content {
            margin-left: 200px;
            padding: 20px;
            flex: 1;
        }
</style>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-warning fixed-top">
        <div class="container-fluid">
            <a href="index.php" class="navbar-brand">
                <img src="assets/image/logo.png" alt="" height="50px">
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-dark " href="home.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link text-dark ">Welcome Back <?php echo $_SESSION['username']; ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
<div class="sidebar py-4">
        <a href="index.php">Dashboard</a>
        <a href="mahasiswa.php">Data Mahasiswa</a>
        <a href="user.php">User</a>
        <a href="login/logout.php">Logout</a>
    </div>
