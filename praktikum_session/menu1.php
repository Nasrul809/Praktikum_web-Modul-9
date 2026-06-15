<?php
session_start();

if(isset($_SESSION['login'])){
    $nama = $_SESSION['username'];

    echo "<center>";
    echo "<h1>ini halaman pertama</h1>";
    echo "<p>Selamat datang <b>".$nama."</b></p>";
    echo "<p>Berikut ini menu navigasi anda</p>";
    echo "<p>
            <a href='menu1.php'>Menu 1&nbsp;</a>
            <a href='menu2.php'>Menu 2&nbsp;</a>
            <a href='menu3.php'>Menu 3&nbsp;</a>
          </p>";
?>
<a href="submit_formlogin.php?aksi=logout">Logout</a>

<?php
}else{
    header("Location: proses_login.php");
    exit();
}
?>