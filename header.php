<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!-- proteksi JavaScript BFCache (mengatasi gagal logout di chrome dan edge)-->
<script>
window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Sistem Informasi SMK Negeri 1 Gianyar</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
body{
    background-color: #f4f6f9;
}
.header{
    background: #ffffff;
    border-bottom: 1px solid #ddd;
}
.sidebar{
    width: 240px;
    min-height: 100vh;
    background: #343a40;
}
.sidebar a{
    color: #ddd;
    text-decoration: none;
}
.sidebar a:hover{
    background: #495057;
    color: #fff;
}
.sidebar .active{
    background: #0d6efd;
}
.footer{
    background: #ffffff;
    border-top: 1px solid #ddd;
    text-align: center;
    padding: 10px;
}
.content{
    padding: 20px;
}
.logo{
    font-weight: bold;
    font-size: 18px;
}
</style>
</head>
<body>

<div class="d-flex">
