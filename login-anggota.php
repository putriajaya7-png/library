<?php
// Letakkan logic PHP di atas agar redirect header tidak error
session_start();
if(isset($_POST['tombol'])){
    include 'koneksi.php';
    
    // Keamanan dasar dari SQL Injection
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = "SELECT * FROM anggota WHERE username='$username' AND password='$password'";
    $data = mysqli_query($koneksi, $query);

    if(mysqli_num_rows($data) > 0){
        $row = mysqli_fetch_array($data);
        $_SESSION['id_anggota'] = $row['id_anggota'];
        $_SESSION['username']   = $row['username'];
        $_SESSION['nama_anggota'] = $row['nama_anggota'];
        
        header("Location:anggota/dashboard.php");
        exit();
    } else {
        echo "<script>alert('Login Gagal, Username / Password Salah'); window.location.assign('login-anggota.php');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Anggota - Perpustakaan Digital</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --navy-bg: #0a192f;
            --navy-card: #112240;
            --accent-blue: #007bff;
            --text-main: #e6f1ff;
            --text-dim: #8892b0;
        }

        body {
            background-color: var(--navy-bg);
            color: var(--text-main);
            font-family: 'Segoe UI', Tahoma, sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: var(--navy-card);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 420px;
            transition: 0.3s ease-in-out;
        }

        .login-card:hover {
            border-color: var(--accent-blue);
            transform: scale(1.01);
        }

        .icon-header {
            font-size: 3.5rem;
            text-align: center;
            display: block;
            margin-bottom: 10px;
        }

        .form-control {
            background-color: #0d1b2a;
            border: 1px solid #233554;
            color: white;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .form-control:focus {
            background-color: #0d1b2a;
            border-color: var(--accent-blue);
            color: white;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.3);
        }

        .btn-submit {
            background-color: var(--accent-blue);
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
        }

        .links-container {
            margin-top: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            text-align: center;
        }

        .custom-link {
            color: var(--text-dim);
            text-decoration: none;
            font-size: 0.85rem;
            display: block;
            margin-bottom: 8px;
            transition: 0.2s;
        }

        .custom-link:hover {
            color: var(--accent-blue);
        }

        .highlight {
            color: var(--accent-blue);
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center">
        <div class="login-card">
            <span class="icon-header">👥</span>
            <h4 class="text-center mb-1">Login Anggota</h4>
            <p class="text-center text-muted small mb-4">Aplikasi Perpustakaan Digital Sekolah</p>

            <form method="post" action="">
                <div class="mb-3">
                    <label class="form-label small">Username Anggota</label>
                    <input name="username" type="text" class="form-control" placeholder="Masukkan username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small">Password</label>
                    <input name="password" type="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" name="tombol" class="btn btn-primary btn-submit w-100">
                    LOGIN ANGGOTA
                </button>

                <div class="links-container">
                    <a href="login-admin.php" class="custom-link">
                        Portal <span class="highlight">Admin</span> Perpustakaan
                    </a>
                    <a href="pendaftaran-anggota.php" class="custom-link">
                        Belum punya akun? <span class="highlight">Daftar Sekarang</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>