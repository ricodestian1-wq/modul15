<?php
session_start();

echo "<h1>ini halaman pertama</h1>";
echo "<p>Anda login sebagai <b>".$_SESSION['username']."</b></p>";
echo "<p>berikut ini menu navigasi anda <p>";
echo "<p><a href='hal1.php'>Menu 1</a><br>";
echo "<a href='hal2.php'>Menu 2</a><br>";
echo "<a href='hal3.php'>Menu 3</a></p>";
echo "<p><a href='logout.php'>Logout</a></p>";
?>