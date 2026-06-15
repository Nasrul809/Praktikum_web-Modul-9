<?php
session_start();

$users = [
    "Ali" => "password1",
    "Bona" => "password2",
    "Charlie" => "password3",
    "Dede" => "password4",
    "Emon" => "password5"
];

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (array($username, $users)) {
        if ($users[$username] == $password) {
            $_SESSION['login'] = 1;
            $_SESSION['username'] = $username;

            header("Location: home.php");
            exit();
        } else {
            $pesan = "Password yang dimasukkan salah";
        }
    } else {
        $pesan = "Username tidak terdaftar";
    }
}

include "header.php";
?>

<h3>Silahkan login</h3>
<form method="post">
    Username<br><input type="text" name="username"><br><br>
    Password<br><input type="password" name="password"><br><br>
    <input type="submit" name="submit" value="Submit">
</form>

<?php
if (isset($pesan)) {
    echo "<br>" . $pesan;
}

include "footer.php";
?>