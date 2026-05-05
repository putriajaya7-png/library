<?php
// Logic PHP di atas untuk mencegah error header
if(isset($_POST['tombol'])){
    include 'koneksi.php';
    
    // Menggunakan escape string untuk keamanan tambahan
    $nis          = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $nama_anggota = mysqli_real_escape_string($koneksi, $_POST['nama_anggota']);
    $username     = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password     = mysqli_real_escape_string($koneksi, $_POST['password']);
    $kelas        = mysqli_real_escape_string($koneksi, $_POST['kelas']);

    $query = "INSERT INTO anggota(nis, nama_anggota, username, password, kelas) VALUES('$nis', '$nama_anggota', '$username', '$password', '$kelas')";
    $data = mysqli_query($koneksi, $query);

    if($data){
        session_start();
        $_SESSION['id_anggota'] = mysqli_insert_id($koneksi);
        $_SESSION['username']   = $username;
        $_SESSION['nama_anggota'] = $nama_anggota;
        echo "<script>alert('✅ Pendaftaran Berhasil!'); window.location.assign('anggota/dashboard.php');</script>";
    } else {
        echo "<script>alert('❌ Pendaftaran Gagal!'); window.location.assign('pendaftaran-anggota.php');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Anggota - Perpustakaan Digital</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --navy-deep: #0a192f;
            --navy-surface: #112240;
            --accent-cyan: #64ffda; /* Warna aksen cyan agar lebih segar untuk pendaftaran */
            --accent-blue: #007bff;
            --text-main: #e6f1ff;
            --text-dim: #8892b0;
        }

        body {
            background-color: var(--navy-deep);
            color: var(--text-main);
            font-family: 'Inter', 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }

        .reg-card {
            background: var(--navy-surface);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 450px;
            margin: auto;
        }

        .header-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .header-section h4 {
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 5px;
        }

        .header-section p {
            color: var(--text-dim);
            font-size: 0.9rem;
        }

        .form-label {
            font-size: 0.8rem;
            color: var(--text-dim);
            margin-left: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-control {
            background-color: rgba(2, 12, 27, 0.7);
            border: 1px solid #233554;
            color: white;
            padding: 10px 15px;
            border-radius: 12px;
            margin-bottom: 18px;
            transition: 0.3s;
        }

        .form-control:focus {
            background-color: rgba(2, 12, 27, 0.9);
            border-color: var(--accent-blue);
            color: white;
            box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.15);
        }

        .btn-register {
            background: linear-gradient(45deg, #007bff, #00d4ff);
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 700;
            color: white;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 123, 255, 0.3);
            filter: brightness(1.1);
        }

        .footer-links {
            margin-top: 25px;
            text-align: center;
            font-size: 0.85rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding-top: 20px;
        }

        .footer-links a {
            color: var(--text-dim);
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: 0.2s;
        }

        .footer-links a:hover {
            color: var(--accent-blue);
        }

        .icon-circle {
            width: 60px;
            height: 60px;
            background: rgba(0, 123, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 1.8rem;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="reg-card">
            <div class="header-section">
                <div class="icon-circle">📝</div>
                <h4>Join Member</h4>
                <p>Silahkan lengkapi data diri Anda</p>
            </div>

            <form method="post" action="">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">NIS</label>
                        <input name="nis" type="number" class="form-control" placeholder="12345" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kelas</label>
                        <input name="kelas" type="text" class="form-control" placeholder="X-RPL" required>
                    </div>
                </div>

                <label class="form-label">Nama Lengkap</label>
                <input name="nama_anggota" type="text" class="form-control" placeholder="Masukkan nama" required>

                <label class="form-label">Username</label>
                <input name="username" type="text" class="form-control" placeholder="Pilih username" required>

                <label class="form-label">Password</label>
                <input name="password" type="password" class="form-control" placeholder="••••••••" required>

                <button type="submit" name="tombol" class="btn btn-register w-100">
                    DAFTAR SEKARANG
                </button>

                <div class="footer-links">
                    <a href="login-anggota.php">Sudah punya akun? <strong>Login Anggota</strong></a>
                    <a href="login-admin.php">Masuk sebagai <strong>Administrator</strong></a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>