<?php
session_start();

//data username dan password
$username_admin = "admin";
$password_admin = "12345";

function cekLogin($username, $password, $userBenar, $passBenar) {
    return ($username === $userBenar && $password === $passBenar);
}

function waktuTungguHabis() {
    return time() > $_SESSION['lock_time'];
}

if (!isset($_SESSION['gagal'])) {
    $_SESSION['gagal'] = 0;
}

$pesan = "";

// Sintak untuk proses login
if (isset($_POST['login'])) {

// Kondisi jika login sedang dikunci
    if (isset($_SESSION['lock_time']) && !waktuTungguHabis()) {
        $sisa = $_SESSION['lock_time'] - time();
        $pesan = "<div class='alert alert-danger'>
                    Login dikunci! Coba lagi dalam <b>$sisa detik</b>.
                  </div>";
    } else {

// Reset login jika waktu blok sudah habis
        unset($_SESSION['lock_time']);

        $user = $_POST['username'];
        $pass = $_POST['password'];

        if (cekLogin($user, $pass, $username_admin, $password_admin)) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $user;
            $_SESSION['gagal'] = 0;

            header("Location: dashboard.php");
            exit;
        } else {
            $_SESSION['gagal']++;

            if ($_SESSION['gagal'] >= 3) {
                $_SESSION['lock_time'] = time() + 10;
                $_SESSION['gagal'] = 0;

                $pesan = "<div class='alert alert-danger'>
                            Anda salah memasukan username atau password sebanyak 3 kali. Login dikunci 10 detik!
                          </div>";
            } else {
                $pesan = "<div class='alert alert-warning'>
                            Username atau Password yang anda ketikkan salah!
                          </div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Form</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background: linear-gradient(135deg, #667eea, #764ba2);
    height: 100vh;
}
.login-card{
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,.2);
}
</style>
</head>
<body class="d-flex justify-content-center align-items-center">

<div class="card login-card p-4" style="width:380px;">
    <h4 class="text-center mb-3">Login</h4>

    <?= $pesan ?>
 
    <form method="post">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" name="login" class="btn btn-primary">Login</button>
            <button type="reset" class="btn btn-secondary">Batal</button>
        </div>
    </form>
</div>

</body>
</html>
