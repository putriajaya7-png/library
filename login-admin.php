<?php
// Letakkan logic PHP di paling atas untuk menghindari error "headers already sent"
session_start();
if (isset($_POST['tombol'])) {
    include 'koneksi.php';

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $data = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($data) > 0) {
        $row = mysqli_fetch_array($data);
        $_SESSION['id_admin'] = $row['id_admin'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['nama_admin'] = $row['nama_admin'];

        header("Location: admin/dashboard.php");
        exit();
    } else {
        echo "<script>alert('Login Gagal, Username / Password Salah'); window.location='login-admin.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Perpustakaan Digital</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --navy-dark: #0a192f;
            --navy-light: #112240;
            --accent-blue: #007bff;
            --text-silver: #8892b0;
            --text-white: #e6f1ff;
        }

        body {
            background-color: var(--navy-dark);
            color: var(--text-white);
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: var(--navy-light);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            width: 100%;
            max-width: 400px;
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-blue);
        }

        .login-card h4 {
            font-weight: 700;
            color: var(--text-white);
            margin-bottom: 5px;
        }

        .login-card h5 {
            font-size: 0.9rem;
            color: var(--text-silver);
            margin-bottom: 30px;
            font-weight: 400;
        }

        .form-control {
            background-color: rgba(10, 25, 47, 0.7);
            border: 1px solid #233554;
            color: white;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .form-control:focus {
            background-color: #112240;
            border-color: var(--accent-blue);
            color: white;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #495670;
        }

        .btn-login {
            background-color: var(--accent-blue);
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover {
            background-color: #0056b3;
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: var(--text-silver);
            font-size: 0.85rem;
            text-decoration: none;
            transition: 0.3s;
        }

        .back-link:hover {
            color: var(--accent-blue);
        }

        .icon-shield {
            font-size: 3rem;
            display: block;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center">
        <div class="login-card">
            <span class="icon-shield">🛡️</span>
            <h4 class="text-center">Login Admin</h4>
            <h5 class="text-center">Perpustakaan Digital Sekolah</h5>

            <form method="post" action="">
                <div class="mb-3">
                    <label class="form-label small text-silver">Username</label>
                    <input name="username" class="form-control" placeholder="Masukkan username admin" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small text-silver">Password</label>
                    <input name="password" type="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" name="tombol" class="btn btn-primary btn-login w-100">
                    MASUK SEKARANG
                </button>

                <a href="login-anggota.php" class="back-link">
                    Bukan Admin? <strong>Login sebagai Anggota</strong>
                </a>
            </form>
        </div>
    </div>

</body>
</html>