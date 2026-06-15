<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit();
}
include "header.php";
?>

Username <?php echo $_SESSION['username']; ?>
<br><br>

<a href="menu1.php">Link 1</a> |
<a href="menu2.php">Link 2</a> |
<a href="menu3.php">Link 3</a> |
<a href="logout.php">Logout</a>

<br><br>
<h3>Anda telah berhasil login</h3>
<?php
include "footer.php";
?>