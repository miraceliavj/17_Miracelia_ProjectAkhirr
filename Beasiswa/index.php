<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Beasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="homepage.css">
    <link rel="icon" href="/logofix.png" type="image/x-icon">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
      <div class="container">
        <a class="navbar-brand" href="homepage.html">BeasiswaDunia</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="homepage.html">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="content.html">Content</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Others</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="register.php">Register</a></li>
                <li><a class="dropdown-item" href="login.php">Login</a></li>
              </ul>
            </li>
          </ul>
          <form class="d-flex" role="search">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
            <button class="btn btn-cta" type="submit">Search</button>
          </form>
        </div>
      </div>
    </nav>

<div class="container mt-4">
    <a href="tambah.php" class="btn btn-primary mb-3">+ TAMBAH DATA WEBSITE</a>
    <br>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Beasiswa</th> 
                <th>Penyelenggara</th>
                <th>Dokumen_Pendukung</th>
                <th>Periode</th>
                <th>Negara</th>
                <th>Besar_beasiswa(%)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            
            include 'koneksi.php';
            
            $no = 1;
            
           
            $query = "SELECT * FROM beasiswa";
            $query_result = mysqli_query($koneksi, $query);

            
            if (!$query_result) {
                die("Query Gagal: " . mysqli_error($koneksi));
            }
            while($d = mysqli_fetch_array($query_result)){
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['Beasiswa']; ?></td>
                <td><?php echo $d['Penyelenggara']; ?></td>
                <td><?php echo $d['Dokumen_Pendukung']; ?></td>
                <td><?php echo $d['Periode']; ?></td>
                <td><?php echo $d['Negara']; ?></td>
                <td>
                    <?php 
                        echo isset($d['Besar_beasiswa']) ? $d['Besar_beasiswa'] : 'N/A'; 
                    ?>
                </td>
                
                <td>
                    <a href="update.php?id=<?php echo $d['No']; ?>" class="btn btn-sm btn-warning">UPDATE</a>
                    <a href="delete.php?id=<?php echo $d['No']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">DELETE</a>
                </td>
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>
<br>
<div class="container mt-4">
    <a href="homepage.html" class="btn btn-primary mb-3">Kembali ke Home</a>
</div>

<footer class="footer-custom mt-5">
  <div class="container py-5">
    <div class="row">
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold">BeasiswaDunia</h5>
        <p>Empowering students with scholarship information and guidance.</p>
        <img src="/logofix.png" alt="logo" width="100" class="rounded-circle mt-2">
      </div>
      <div class="col-md-2 mb-4">
        <h6 class="fw-bold">Services</h6>
        <ul class="list-unstyled">
          <li><a href="#" class="text-reset">Consulting</a></li>
          <li><a href="#" class="text-reset">Community</a></li>
          <li><a href="#" class="text-reset">Info</a></li>
        </ul>
      </div>
      <div class="col-md-3 mb-4">
        <h6 class="fw-bold">Contact</h6>
        <p class="mb-1">Surabaya, Indonesia</p>
        <p class="mb-1">BeasiswaDunia@gmail.com</p>
        <p class="mb-0">+62 234 567 88</p>
      </div>
      <div class="col-md-3 mb-4 text-md-end">
        <h6 class="fw-bold">Follow</h6>
        <div class="socials mt-2">
          <a href="#" class="me-2 text-reset">Facebook</a>
          <a href="#" class="me-2 text-reset">Instagram</a>
          <a href="#" class="text-reset">Twitter</a>
        </div>
      </div>
    </div>
    <div class="text-center mt-4 small">© 2025 BeasiswaDunia.com</div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>