<?php
session_start();


?>
<html>
<head> <title>Mini Portal | Welcome</title> </head>
<body>
<h1>Welcome</h1>
<?= $_SESSION['namapengguna'] ?> !!! 
Katalaluan Anda: <?php echo $_SESSION['nopendaftaran'] ?>
<br><br><a href="logout.php">Logout</a>
</body>
</html>