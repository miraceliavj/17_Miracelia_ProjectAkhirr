<?php
include 'koneksi.php';

if (isset($_POST['Registrasi'])) {
    $Full_Name = $_POST['Full_Name'];
    $Username = $_POST['Username'];
    $Age = $_POST['Age'];
    $Email = $_POST['Email'];
    $Password = password_hash($_POST['Password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (Full_Name, Username, Age, Email, Password)
              VALUES ('$Full_Name','$Username', '$Age','$Email','$Password')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
                alert('Registrasi berhasil! Silakan login.');
                window.location.href='login.php';
              </script>";
    } else {
        echo "Registrasi gagal: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="register.css">
    <link rel="icon" href="/logofix.png" type="image/x-icon">
</head>
<body>

  <main>
    <div class="container mt-5 mb-5">
      <form action="" method="post">
        <h1 class="mb-3">Registrasi</h1>
        <p>Isi form ini untuk membuat akun baru.</p>
        <hr>
        <div class="mb-3 text-start">
          <label for="Full_Name" class="form-label">Full Name</label>
          <input type="text" class="form-control" placeholder="Enter Full Name" name="Full_Name" id="Full_Name" required>
        </div>
        <div class="mb-3 text-start">
          <label for="Username" class="form-label">Username</label>
          <input type="text" class="form-control" placeholder="Enter Username" name="Username" id="Username" required>
        </div>
        <div class="mb-3 text-start">
          <label for="Age" class="form-label">Age</label>
          <input type="number" class="form-control" placeholder="Enter Age" name="Age" id="Age" required>
        </div>
        <div class="mb-3 text-start">
          <label for="Email" class="form-label">Email</label>
          <input type="email" class="form-control" placeholder="Enter Email" name="Email" id="Email" required>
        </div>
        <div class="mb-3 text-start">
          <label for="Password" class="form-label">Password</label>
          <input type="password" class="form-control" placeholder="Enter Password" name="Password" id="Password" required>
        </div>
        <button type="submit" name="Registrasi" class="btn btn-primary w-100">Register</button>
        <div class="mt-3">
          <p>Sudah punya akun? <a href="login.php">Login</a></p>
        </div>
      </form>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>