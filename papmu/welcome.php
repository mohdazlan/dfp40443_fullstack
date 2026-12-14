<?php
session_start();

require_once "includes/config.php";
require "includes/header.php";

if(!isset($_SESSION['namapengguna'])){
	header('Location: login.php');
	exit;
}
?>
<html>
<head> <title>Mini Portal | Welcome</title> </head>
<body bgcolor="yellow">
<h1>Welcome</h1>
<?= $_SESSION['namapengguna'] ?> !!! 
No Pendaftaran: <?php echo $_SESSION['nopendaftaran'] ?>
<a href="about.php">Klik untuk Page About</a>

<br><br><a href="logout.php">Logout</a>
</body>
</html>