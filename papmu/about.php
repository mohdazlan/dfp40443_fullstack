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
<body bgcolor="green">
<h1>Welcome</h1>
<?= $_SESSION['namapengguna'] ?> !!! 
Katalaluan Anda: <?php echo $_SESSION['nopendaftaran'] ?>
<br><br><a href="logout.php">Logout</a>
</body>
</html>