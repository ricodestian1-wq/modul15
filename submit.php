<?php
session_start();

$nameuser = $_POST['username'];
$password = $_POST['password'];

if ($nameuser == "admin" && $password == "123")
{
$_SESSION['username'] = $nameuser;

echo "<p>Selamat Datang <b>".$_SESSION['username']."</b></p>";
echo "<p>Berikut ini menu navigasi Anda <p>";
echo "<p>
<a href='hal1.php'>Menu 1</a><br>
<a href='hal2.php'>Menu 2</a><br>
<a href='hal3.php'>Menu 3</a>
</p>";
}
else
{
    echo "Login gagal. Silakan coba lagi.";

}