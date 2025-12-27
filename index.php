<!DOCTYPE html>
<html>
<head>
	<title>Login Aplikasi Kasir</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #f0f2f5; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .kotak-login { width: 400px; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

	<div class="kotak-login">
		<h3 class="text-center mb-4">Login Kasir</h3>

        <?php 
		if(isset($_GET['pesan'])){
			if($_GET['pesan']=="gagal"){
				echo "<div class='alert alert-danger'>Username/Password Salah!</div>";
			}
		}
		?>

        <form action="cek_login.php" method="post">
			<div class="mb-3">
				<label>Username</label>
				<input type="text" name="username" class="form-control" placeholder="Masukkan username.." required="required">
			</div>
			<div class="mb-3">
				<label>Password</label>
				<input type="password" name="password" class="form-control" placeholder="Masukkan password.." required="required">
			</div>
			<input type="submit" class="btn btn-primary w-100" value="LOGIN">
		</form>
        <div class="text-center mt-3 text-muted">Login sebagai Admin</div>
	</div>

</body>
</html>