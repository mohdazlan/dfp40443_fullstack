<?php
session_start();
$error ="";
if(isset($_POST['namapengguna'])){
	$username = $_POST['namapengguna'];
	$password = $_POST['katalaluan'];
	if($username == 'haiqal' && $password == '20DIT24F2001'){
		$_SESSION['namapengguna']=$username;
		$_SESSION['nopendaftaran']=$password;
		header('Location:welcome.php');
		exit;
	} else {
		$error = "Nilai pengguna & password x sepadan";
	}
}
?>
<html>
<head><title>Mini Portal | Login</title></head>
<body>
<?php if($error !=''){?>
 <p style="color:red"> <?php echo $error ?> </p>
<?php } ?>

<form action="login.php" method="POST">
Username<input name="namapengguna"><br>
Password<input type="password" name='katalaluan'><br>
<input type='submit' value='Login'>
</form>
</body>
</html>
