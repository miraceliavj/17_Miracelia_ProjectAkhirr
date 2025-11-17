<?php
include 'koneksi.php';

if (isset($_POST['Login'])) {
    $Username = $_POST['Username'];
    $Password = $_POST['Password'];

    
    $query = "SELECT * FROM users WHERE username = '$Username'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

       
        if (password_verify($Password, $row['Password'])) {
            echo "<script>
                    alert('Login berhasil! Selamat datang, {$row['nama_lengkap']}');
                    window.location.href='homepage.html';
                  </script>";
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>
  <main>
    <div class="container mt-5 mb-5">
      <form action="" method="post">
        <h1 class="mb-3">Login</h1>
        <p>Masukkan username dan password Anda.</p>
        <hr>
        <div class="mb-3 text-start">
          <label for="Username" class="form-label"><b>Username</b></label>
          <input type="text" class="form-control" placeholder="Enter Username" name="Username" id="Username" required>
        </div>
        <div class="mb-3 text-start">
          <label for="Password" class="form-label"><b>Password</b></label>
          <input type="password" class="form-control" placeholder="Enter Password" name="Password" id="Password" required>
        </div>
        <button type="submit" name="Login" class="btn btn-primary w-100">Login</button>
        <div class="mt-3">
          <p>Belum punya akun? <a href="register.php">Registrasi</a></p>
        </div>
      </form>
    </div>
  </main>
</body>
</html>