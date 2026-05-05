<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Perpustakaan Digital Sekolah</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0a192f; /* Dark Navy Background */
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
        }

        .card-custom {
            background: rgba(255, 255, 255, 0.05); /* Transparan Glassmorphism */
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px 20px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            width: 280px;
        }

        .card-custom:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.1);
            border-color: #007bff;
        }

        .icon-box {
            font-size: 3rem;
            margin-bottom: 15px;
            display: block;
        }

        .title-text {
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 1px;
            margin-bottom: 25px;
            color: #e6f1ff;
        }

        .btn-navy {
            background-color: #007bff;
            border: none;
            padding: 10px 30px;
            border-radius: 50px;
            font-weight: bold;
            color: white;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .btn-navy:hover {
            background-color: #0056b3;
            box-shadow: 0 0 15px rgba(0, 123, 255, 0.5);
            color: white;
        }

        .footer-text {
            position: absolute;
            bottom: 20px;
            font-size: 0.8rem;
            color: #8892b0;
        }
    </style>
</head>
<body>

    <div class="main-container container-fluid">
        <div class="card-custom text-center">
            <span class="icon-box">🛡️</span>
            <h5 class="title-text">PORTAL ADMIN</h5>
            <a href="login-admin.php" class="btn btn-navy">Login Admin</a>
        </div>

        <div class="card-custom text-center">
            <span class="icon-box">📖</span>
            <h5 class="title-text">PORTAL ANGGOTA</h5>
            <a href="login-anggota.php" class="btn btn-navy">Login Anggota</a>
        </div>

        <div class="footer-text">
            © 2026 Perpustakaan Digital Sekolah - Dashboard System
        </div>
    </div>

</body>
</html>