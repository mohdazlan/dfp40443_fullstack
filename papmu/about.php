<?php
session_start();


?>
<html>
<head> <title>Mini Portal | Welcome</title> </head>
<body>
<h1>Welcome</h1>
<?= $_SESSION['namapengguna'] ?> !!! 
Katalaluan Anda: <?php echo $_SESSION['nopendaftaran'] ?>
</body>
</html>