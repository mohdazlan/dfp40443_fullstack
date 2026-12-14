<?php
session_start();


?>
<html>
<head> <title>Mini Portal | Welcome</title> </head>
<body>
<h1>Welcome</h1>
<?= $_SESSION['namapengguna'] ?> !!! 
No Pendaftaran: <?php echo $_SESSION['nopendaftaran'] ?>
<a href="about.php">Klik untuk Page About</a>

<br><br><a href="logout.php">Logout</a>
</body>
</html>