<?php
	@ob_start();
	session_start();
	require 'config.php';
	if(isset($_POST['proses'])){
		if(!csrf_check()){
			die('Token CSRF tidak valid.');
		}

		$user = strip_tags($_POST['user']);
		$pass = $_POST['pass'];

		$sql = 'select member.*, login.id_login, login.user, login.pass
				from member inner join login on member.id_member = login.id_member
				where user =?';
		$row = $config->prepare($sql);
		$row -> execute(array($user));
		$hasil = $row -> fetch();

		$valid = false;
		if($hasil){
			if(password_verify($pass, $hasil['pass'])){
				$valid = true;
			}elseif(hash_equals($hasil['pass'], md5($pass))){
				// upgrade otomatis hash MD5 lama ke password_hash
				$valid = true;
				$upgrade = $config->prepare('UPDATE login SET pass=? WHERE id_login=?');
				$upgrade -> execute(array(password_hash($pass, PASSWORD_DEFAULT), $hasil['id_login']));
				$hasil['pass'] = 'password_hash';
			}
		}

		if($valid){
			session_regenerate_id(true);
			unset($hasil['pass']);
			$_SESSION['admin'] = $hasil;
			echo '<script>alert("Login Sukses");window.location="index.php"</script>';
		}else{
			echo '<script>alert("Login Gagal");history.go(-1);</script>';
		}
	}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="Dashboard">
    <meta name="keyword">

    <title>Login To Admin</title>
	<link rel="shortcut icon" href="assets/img/favicon2.ico">

    <!-- Bootstrap core CSS -->
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <!--external css-->
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />

    <!-- Custom styles for this template -->
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/style-responsive.css" rel="stylesheet">

    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>

  <body style="background:#527be3;color:#fff;">

      <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->

	  <div id="login-page" style="padding-top:3pc;" >
	  	<div class="container" >
		      <form class="form-login" method="POST" >
		        <?php echo csrf_input(); ?>
		        <h2 class="form-login-heading" style="background-color:#3399ff; color:black">Aplikasi Kasir
				<center><img src="assets/img/001-stationery.png" height="50" widht = "50" alt="Logo"></center>
</h2>

		        <div class="login-wrap">
		            <input type="text" class="form-control" name="user" placeholder="User ID" autofocus>
		            <br>
		            <input type="password" class="form-control" name="pass" placeholder="Password">
		            <br>
		            <button class="btn btn-primary btn-block" name="proses" type="submit"><i class="fa fa-lock"></i> SIGN IN</button>
		        </div>
				<center><p style="color: black;">Repost by <a href='https://stokcoding.com/' title='StokCoding.com' target='_blank'>StokCoding.com</a></p></center>
		      </form>


	  	</div>
	  </div>
    <!-- js placed at the end of the document so the pages load faster -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
  </body>
</html>

